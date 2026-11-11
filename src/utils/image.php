<?php

require_once __DIR__ . '/../bootstrap.php';

/**
 * Decode a base64 data URL (image/png or image/jpeg) into a GdImage.
 * Returns null when the payload is not a valid image.
 */
function decode_base_image(string $dataUrl): ?GdImage
{
    if (!preg_match('#^data:image/(png|jpeg);base64,#', $dataUrl, $matches)) {
        return null;
    }
    $binary = base64_decode(substr($dataUrl, strpos($dataUrl, ',') + 1), true);
    if ($binary === false || strlen($binary) > MAX_IMAGE_BYTES) {
        return null;
    }

    $info = @getimagesizefromstring($binary);
    if ($info === false || !in_array($info[2], [IMAGETYPE_PNG, IMAGETYPE_JPEG])) {
        return null;
    }
    if ($info[0] > MAX_IMAGE_SIDE || $info[1] > MAX_IMAGE_SIDE) {
        return null;
    }

    $image = @imagecreatefromstring($binary);
    if ($image === false) {
        return null;
    }
    // Palette PNGs would garble the overlay colors once composed.
    imagepalettetotruecolor($image);
    return $image;
}

/**
 * Superpose $overlayPath (a PNG with alpha channel) on top of $base,
 * scaled to fit inside the base image ("contain"), centered.
 */
function compose_with_overlay(GdImage $base, string $overlayPath): ?GdImage
{
    $overlay = @imagecreatefrompng($overlayPath);
    if ($overlay === false) {
        return null;
    }

    $baseW = imagesx($base);
    $baseH = imagesy($base);
    $overW = imagesx($overlay);
    $overH = imagesy($overlay);

    $ratio = min($baseW / $overW, $baseH / $overH);
    $newW = (int) round($overW * $ratio);
    $newH = (int) round($overH * $ratio);
    $dstX = (int) round(($baseW - $newW) / 2);
    $dstY = (int) round(($baseH - $newH) / 2);

    imagealphablending($base, true);
    imagecopyresampled($base, $overlay, $dstX, $dstY, 0, 0, $newW, $newH, $overW, $overH);
    imagedestroy($overlay);

    return $base;
}

/**
 * Save $image as PNG in the public uploads folder.
 * Returns the public path (as stored in DB) or null on failure.
 */
function save_picture(GdImage $image, int $userId): ?string
{
    $dir = PUBLIC_DIR . '/uploads/pictures';
    if (!is_dir($dir) && !@mkdir($dir, 0775, true)) {
        return null;
    }

    $name = $userId . '_' . bin2hex(random_bytes(8)) . '.png';
    $fullPath = $dir . '/' . $name;

    imagesavealpha($image, true);
    if (!imagepng($image, $fullPath)) {
        return null;
    }
    return '/uploads/pictures/' . $name;
}
