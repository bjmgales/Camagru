<?php
require_once __DIR__ . "/../../bootstrap.php";

require_method('POST');
$userId = require_auth();
require_csrf();

$data = read_json_body();
$imageId = $data['image_id'] ?? null;

if (!is_numeric($imageId)) {
    error_response(400, INVALID_REQUEST);
    exit;
}
$imageId = (int) $imageId;

if (!sql_exists(IMAGES_TABLE, [ID => $imageId])) {
    error_response(404, NOT_FOUND);
    exit;
}

// Toggle: unlike when already liked, like otherwise.
if (sql_exists(LIKES_TABLE, [IMAGE_ID => $imageId, USER_ID => $userId], "AND")) {
    sql_query("DELETE FROM likes WHERE image_id = ? AND user_id = ?", [$imageId, $userId]);
    $liked = false;
} else {
    sql_insert(LIKES_TABLE, [IMAGE_ID => $imageId, USER_ID => $userId]);
    $liked = true;
}

$likes = (int) sql_query("SELECT COUNT(*) FROM likes WHERE image_id = ?", [$imageId])->fetchColumn();
success_response([SUCCESS => true, 'liked' => $liked, 'likes' => $likes]);
