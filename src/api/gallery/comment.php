<?php
require_once __DIR__ . "/../../bootstrap.php";
require_once __DIR__ . "/../../mailing/mail.php";

require_method('POST');
$userId = require_auth();
require_csrf();

$data = read_json_body();
$imageId = $data['image_id'] ?? null;
$content = $data['content'] ?? null;

if (!is_numeric($imageId) || !is_string($content)) {
    error_response(400, INVALID_REQUEST);
    exit;
}
$imageId = (int) $imageId;
$content = trim($content);

if ($content === '' || mb_strlen($content) > MAX_COMMENT_LENGTH) {
    error_response(422, COMMENT_INVALID);
    exit;
}

$authors = sql_query(
    "SELECT u.id, u.username, u.email, u.notify_on_comment
    FROM images i JOIN users u ON u.id = i.user_id
    WHERE i.id = ?",
    [$imageId]
)->fetchAll();

if (!$authors) {
    error_response(404, NOT_FOUND);
    exit;
}
$author = $authors[0];

sql_insert(COMMENTS_TABLE, [USER_ID => $userId, IMAGE_ID => $imageId, CONTENT => $content]);

// Notify the image's author by email, unless they opted out or commented themselves.
if ($author[NOTIFY_ON_COMMENT] && (int) $author[ID] !== $userId) {
    send_comment_notification($author[USERNAME], $author[EMAIL], $_SESSION[USERNAME]);
}

success_response([
    SUCCESS => true,
    'comment' => [
        'username' => $_SESSION[USERNAME],
        'content' => $content,
        'created_at' => date('Y-m-d H:i:s')
    ]
]);
