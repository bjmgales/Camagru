<?php
/**
 * Build the mock gallery pictures referenced by sql/mock.sql.
 *
 * For each entry below, the base image is src/mock/sources/<name>.(jpg|jpeg|png)
 * when such a file exists, otherwise a generated landscape. The overlays are
 * then composed exactly like a real upload, and the result is written to
 * src/public/uploads/mock/<name>.png (committed to git).
 *
 * Run with: make mock
 */

require_once __DIR__ . '/../utils/image.php';

const MOCK_W = 640;
const MOCK_H = 480;

$overlaysDir = PUBLIC_DIR . '/uploads/overlays/defaults/';
$outDir = PUBLIC_DIR . '/uploads/mock/';

// name => [top color, bottom color, overlays stacked in order]
$pictures = [
    'alice_1'   => [[255, 170, 120], [120, 60, 160], ['christmas.png']],
    'alice_2'   => [[120, 200, 255], [30, 90, 160], ['wanted.png']],
    'bob_1'     => [[60, 40, 110], [240, 120, 90], ['lego.png']],
    'bob_2'     => [[180, 240, 200], [40, 130, 90], ['christmas.png', 'wanted.png']],
    'charlie_1' => [[255, 220, 130], [220, 90, 60], ['wanted.png']],
    'charlie_2' => [[20, 30, 60], [80, 110, 180], ['lego.png']],
];

function load_source(string $name): ?GdImage
{
    foreach (['jpg', 'jpeg', 'png'] as $ext) {
        $path = __DIR__ . "/sources/$name.$ext";
        if (!is_file($path)) {
            continue;
        }
        $src = @imagecreatefromstring(file_get_contents($path));
        if ($src === false) {
            fwrite(STDERR, "Unreadable source: $path\n");
            return null;
        }
        // Resize to MOCK_W x MOCK_H, cropping to keep the aspect ratio ("cover").
        $sw = imagesx($src);
        $sh = imagesy($src);
        $ratio = max(MOCK_W / $sw, MOCK_H / $sh);
        $cropW = (int) round(MOCK_W / $ratio);
        $cropH = (int) round(MOCK_H / $ratio);
        $dst = imagecreatetruecolor(MOCK_W, MOCK_H);
        imagecopyresampled($dst, $src, 0, 0, (int) (($sw - $cropW) / 2), (int) (($sh - $cropH) / 2),
            MOCK_W, MOCK_H, $cropW, $cropH);
        imagedestroy($src);
        return $dst;
    }
    return null;
}

function generate_landscape(array $top, array $bottom): GdImage
{
    $img = imagecreatetruecolor(MOCK_W, MOCK_H);
    // Sky gradient.
    for ($y = 0; $y < MOCK_H; $y++) {
        $t = $y / (MOCK_H - 1);
        $c = imagecolorallocate($img,
            (int) ($top[0] + ($bottom[0] - $top[0]) * $t),
            (int) ($top[1] + ($bottom[1] - $top[1]) * $t),
            (int) ($top[2] + ($bottom[2] - $top[2]) * $t));
        imageline($img, 0, $y, MOCK_W, $y, $c);
    }
    // Sun.
    imagefilledellipse($img, 470, 150, 120, 120, imagecolorallocatealpha($img, 255, 245, 200, 30));
    // Two layers of hills.
    foreach ([[0.62, 70, 40], [0.75, 35, 20]] as [$base, $amp, $shade]) {
        $color = imagecolorallocate($img, $shade, $shade + 15, $shade + 25);
        $points = [0, MOCK_H];
        for ($x = 0; $x <= MOCK_W; $x += 20) {
            $points[] = $x;
            $points[] = (int) (MOCK_H * $base + sin($x / 90 + $amp) * $amp);
        }
        array_push($points, MOCK_W, MOCK_H);
        imagefilledpolygon($img, $points, $color);
    }
    return $img;
}

if (!is_dir($outDir) && !mkdir($outDir, 0775, true)) {
    fwrite(STDERR, "Cannot create $outDir\n");
    exit(1);
}

foreach ($pictures as $name => [$top, $bottom, $overlays]) {
    $base = load_source($name) ?? generate_landscape($top, $bottom);
    foreach ($overlays as $overlay) {
        if (!compose_with_overlay($base, $overlaysDir . $overlay)) {
            fwrite(STDERR, "Cannot apply overlay $overlay on $name\n");
            exit(1);
        }
    }
    imagesavealpha($base, true);
    imagepng($base, $outDir . $name . '.png');
    imagedestroy($base);
    echo "uploads/mock/$name.png\n";
}
