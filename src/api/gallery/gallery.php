<?php
require_once __DIR__ . "/../../bootstrap.php";

require_method('GET');

$page = max(1, (int) ($_GET['page'] ?? 1));
$viewerId = $_SESSION[USER_ID] ?? 0;
$offset = ($page - 1) * GALLERY_PAGE_SIZE;

$total = (int) sql_query("SELECT COUNT(*) FROM images")->fetchColumn();
$totalPages = max(1, (int) ceil($total / GALLERY_PAGE_SIZE));

$images = sql_query(
    "SELECT i.id, i.file_path, i.created_at, u.username,
        (SELECT COUNT(*) FROM likes l WHERE l.image_id = i.id) AS likes,
        EXISTS(SELECT 1 FROM likes l WHERE l.image_id = i.id AND l.user_id = ?) AS liked,
        (i.user_id = ?) AS mine
    FROM images i
    JOIN users u ON u.id = i.user_id
    ORDER BY i.created_at DESC, i.id DESC
    LIMIT " . GALLERY_PAGE_SIZE . " OFFSET " . (int) $offset,
    [(int) $viewerId, (int) $viewerId]
)->fetchAll();

$commentsByImage = [];
if ($images) {
    $ids = array_column($images, 'id');
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $comments = sql_query(
        "SELECT c.image_id, c.content, c.created_at, u.username
        FROM comments c
        LEFT JOIN users u ON u.id = c.user_id
        WHERE c.image_id IN ($placeholders)
        ORDER BY c.created_at ASC, c.id ASC",
        $ids
    )->fetchAll();
    foreach ($comments as $comment) {
        $commentsByImage[$comment[IMAGE_ID]][] = [
            'username' => $comment[USERNAME] ?? '[deleted]',
            'content' => $comment[CONTENT],
            'created_at' => $comment[CREATED_AT]
        ];
    }
}

foreach ($images as &$image) {
    $image['likes'] = (int) $image['likes'];
    $image['liked'] = (bool) $image['liked'];
    $image['mine'] = (bool) $image['mine'];
    $image['comments'] = $commentsByImage[$image[ID]] ?? [];
}
unset($image);

success_response([
    'images' => $images,
    'page' => $page,
    'total_pages' => $totalPages,
    'authenticated' => isset($_SESSION[USER_ID])
]);
