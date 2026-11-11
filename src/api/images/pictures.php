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

    $overlayIds = $data['overlay_ids'] ?? null;
    $imageData = $data['image'] ?? null;

    if (!is_array($overlayIds) || !array_is_list($overlayIds) || !is_string($imageData)) {
        error_response(400, INVALID_REQUEST);
        exit;
    }

    // At least one overlay is required; they are stacked in the order received.
    if (!$overlayIds || count($overlayIds) > MAX_OVERLAYS || count(array_unique($overlayIds)) !== count($overlayIds)) {
        error_response(422, INVALID_OVERLAY);
        exit;
    }
    $overlayFiles = [];
    foreach ($overlayIds as $overlayId) {
        $overlays = is_int($overlayId)
            ? sql_query("SELECT file_path FROM overlays WHERE id = ? AND is_default = 1", [$overlayId])->fetchAll()
            : [];
        if (!$overlays) {
            error_response(422, INVALID_OVERLAY);
            exit;
        }
        $overlayFiles[] = PUBLIC_DIR . $overlays[0][FILE_PATH];
    }

    $base = decode_base_image($imageData);
    if (!$base) {
        error_response(422, INVALID_IMAGE);
        exit;
    }

    foreach ($overlayFiles as $overlayFile) {
        if (!compose_with_overlay($base, $overlayFile)) {
            imagedestroy($base);
            error_response(500, SERVER_ERROR);
            exit;
        }
    }

    $publicPath = save_picture($base, $userId);
    imagedestroy($base);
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
