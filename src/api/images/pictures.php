<?php
require_once __DIR__ . "/../../bootstrap.php";
require_once __DIR__ . "/../../utils/image.php";

$userId = require_auth();
$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    $pictures = sql_query(
        "SELECT id, file_path, created_at FROM images WHERE user_id = ? ORDER BY created_at DESC, id DESC",
        [$userId]
    )->fetchAll();
    success_response(['pictures' => $pictures]);
    exit;
}

if ($method === 'POST') {
    require_csrf();
    $data = read_json_body();

    $overlayId = $data['overlay_id'] ?? null;
    $imageData = $data['image'] ?? null;

    if (!is_numeric($overlayId) || !is_string($imageData)) {
        error_response(400, INVALID_REQUEST);
        exit;
    }

    $overlays = sql_select(OVERLAYS_TABLE, [ID => (int) $overlayId]);
    if (!$overlays) {
        error_response(422, INVALID_OVERLAY);
        exit;
    }
    $overlayFile = PUBLIC_DIR . $overlays[0][FILE_PATH];

    $base = decode_base_image($imageData);
    if (!$base) {
        error_response(422, INVALID_IMAGE);
        exit;
    }

    $composed = compose_with_overlay($base, $overlayFile);
    if (!$composed) {
        imagedestroy($base);
        error_response(500, SERVER_ERROR);
        exit;
    }

    $publicPath = save_picture($composed, $userId);
    imagedestroy($composed);
    if (!$publicPath) {
        error_response(500, SERVER_ERROR);
        exit;
    }

    sql_insert(IMAGES_TABLE, [USER_ID => $userId, FILE_PATH => $publicPath]);
    $picture = sql_query("SELECT id, file_path, created_at FROM images WHERE id = LAST_INSERT_ID()")->fetch();

    success_response([SUCCESS => true, 'picture' => $picture]);
    exit;
}

if ($method === 'DELETE') {
    require_csrf();
    $data = read_json_body();
    $pictureId = $data['id'] ?? null;

    if (!is_numeric($pictureId)) {
        error_response(400, INVALID_REQUEST);
        exit;
    }

    // Only the owner may delete their own creations.
    $pictures = sql_query("SELECT id, file_path FROM images WHERE id = ? AND user_id = ?", [(int) $pictureId, $userId])->fetchAll();
    if (!$pictures) {
        error_response(404, NOT_FOUND);
        exit;
    }

    sql_query("DELETE FROM images WHERE id = ? AND user_id = ?", [(int) $pictureId, $userId]);

    $file = realpath(PUBLIC_DIR . $pictures[0][FILE_PATH]);
    $picturesDir = realpath(PUBLIC_DIR . '/uploads/pictures');
    if ($file && $picturesDir && strpos($file, $picturesDir . '/') === 0) {
        @unlink($file);
    }

    success_response([SUCCESS => true]);
    exit;
}

error_response(405, INVALID_REQUEST);
