<?php
/**
 * Seed the demo accounts and their pictures, comments and likes.
 *
 * Runs from the backend entrypoint before Apache starts, and only does
 * something on an empty `users` table (i.e. a fresh database volume).
 * The accounts' credentials come from the environment (.env):
 *   <NAME>_USERNAME, <NAME>_MAIL, <NAME>_PASSWORD for NAME in ALICE, BOB, CHARLIE.
 * If one of them is missing, nothing is seeded.
 * Pictures live in src/public/uploads/mock/ (regenerate with `make mock`).
 */

const ACCOUNTS = ['ALICE', 'BOB', 'CHARLIE'];

// [account, file, days ago]
const PICTURES = [
    ['ALICE',   '/uploads/mock/alice_1.png',   7],
    ['BOB',     '/uploads/mock/bob_1.png',     6],
    ['CHARLIE', '/uploads/mock/charlie_1.png', 5],
    ['ALICE',   '/uploads/mock/alice_2.png',   4],
    ['BOB',     '/uploads/mock/bob_2.png',     3],
    ['CHARLIE', '/uploads/mock/charlie_2.png', 2],
];

// [author, picture index, content, minutes ago]
const COMMENTS = [
    ['BOB',     0, 'Christmas already? It is barely autumn 🎄',    10080 - 120],
    ['CHARLIE', 0, 'Love the colors on this one!',                 8640 - 300],
    ['ALICE',   0, 'Thanks! Took me three tries to get it right.', 8640 - 360],
    ['ALICE',   1, 'Everything is awesome 🧱',                      8640 - 180],
    ['CHARLIE', 1, 'Stepped on one of those this morning. Ouch.',  7200 - 60],
    ['ALICE',   2, 'What did you do this time?',                   7200 - 240],
    ['BOB',     2, 'The reward better be worth it 💰',             5760 - 120],
    ['CHARLIE', 2, 'Ate the last croissant. No regrets.',          5760 - 180],
    ['BOB',     3, 'Wanted for being too photogenic',              4320 - 480],
    ['CHARLIE', 4, 'Double overlay, bold move.',                   2880 - 360],
    ['ALICE',   4, 'Festive outlaw vibes, I like it',              2880 - 420],
    ['ALICE',   5, 'That night sky though ✨',                      1440],
    ['BOB',     5, 'Lego in space, next level.',                   1440 - 60],
];

// [account, picture index]
const LIKES = [
    ['BOB', 0], ['CHARLIE', 0],
    ['ALICE', 1], ['CHARLIE', 1],
    ['ALICE', 2], ['BOB', 2],
    ['BOB', 3],
    ['ALICE', 4], ['CHARLIE', 4],
    ['ALICE', 5], ['BOB', 5], ['CHARLIE', 5],
];

function read_accounts(): ?array
{
    $accounts = [];
    foreach (ACCOUNTS as $name) {
        $username = getenv("{$name}_USERNAME");
        $mail = getenv("{$name}_MAIL");
        $password = getenv("{$name}_PASSWORD");
        if (!$username || !$mail || !$password) {
            return null;
        }
        $accounts[$name] = [$username, $mail, $password];
    }
    return $accounts;
}

// The database may still be running its init scripts: wait until the schema is there.
function connect(): PDO
{
    $dsn = 'mysql:host=database;dbname=' . getenv('MYSQL_DATABASE') . ';charset=utf8mb4';
    for ($attempt = 0; ; $attempt++) {
        try {
            $pdo = new PDO($dsn, getenv('MYSQL_USER'), getenv('MYSQL_PASSWORD'), [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            ]);
            $pdo->query('SELECT 1 FROM users LIMIT 1');
            return $pdo;
        } catch (PDOException $e) {
            if ($attempt >= 60) {
                throw $e;
            }
            sleep(1);
        }
    }
}

$accounts = read_accounts();
if ($accounts === null) {
    exit(0);
}

try {
    $pdo = connect();
    if ((int) $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn() > 0) {
        exit(0);
    }

    $pdo->beginTransaction();

    $userIds = [];
    $insertUser = $pdo->prepare(
        'INSERT INTO users (username, email, password_hash, is_verified, notify_on_comment, created_at)
        VALUES (?, ?, ?, 1, 0, NOW() - INTERVAL ? DAY)'
    );
    $daysAgo = 10;
    foreach ($accounts as $name => [$username, $mail, $password]) {
        $insertUser->execute([$username, $mail, password_hash($password, PASSWORD_BCRYPT), $daysAgo--]);
        $userIds[$name] = (int) $pdo->lastInsertId();
    }

    $pictureIds = [];
    $insertPicture = $pdo->prepare(
        'INSERT INTO images (user_id, file_path, created_at) VALUES (?, ?, NOW() - INTERVAL ? DAY)'
    );
    foreach (PICTURES as [$name, $file, $days]) {
        $insertPicture->execute([$userIds[$name], $file, $days]);
        $pictureIds[] = (int) $pdo->lastInsertId();
    }

    $insertComment = $pdo->prepare(
        'INSERT INTO comments (user_id, image_id, content, created_at) VALUES (?, ?, ?, NOW() - INTERVAL ? MINUTE)'
    );
    foreach (COMMENTS as [$name, $picture, $content, $minutes]) {
        $insertComment->execute([$userIds[$name], $pictureIds[$picture], $content, $minutes]);
    }

    $insertLike = $pdo->prepare('INSERT INTO likes (user_id, image_id) VALUES (?, ?)');
    foreach (LIKES as [$name, $picture]) {
        $insertLike->execute([$userIds[$name], $pictureIds[$picture]]);
    }

    $pdo->commit();
} catch (Throwable $e) {
    // Never prevent the web server from starting because of the demo data.
    fwrite(STDERR, 'Mock seeding failed: ' . $e->getMessage() . "\n");
}
