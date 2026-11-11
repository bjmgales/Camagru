<?php
require_once __DIR__ . "/../../bootstrap.php";

$userId = require_auth();

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $users = sql_select(USER_TABLE, [ID => $userId], 'username, email, notify_on_comment');
    if (!$users) {
        error_response(404, NOT_FOUND);
        exit;
    }
    success_response([
        USERNAME => $users[0][USERNAME],
        EMAIL => $users[0][EMAIL],
        NOTIFY_ON_COMMENT => (bool) $users[0][NOTIFY_ON_COMMENT]
    ]);
    exit;
}

require_method('POST');
require_csrf();

$data = read_json_body();
$users = sql_select(USER_TABLE, [ID => $userId]);
if (!$users) {
    error_response(404, NOT_FOUND);
    exit;
}
$current = $users[0];
$updates = [];

if (array_key_exists('username', $data) && $data['username'] !== $current[USERNAME]) {
    $username = $data['username'];
    if (!is_string($username) || !preg_match(USERNAME_REGEXP, $username)) {
        error_response(422, USERNAME_INVALID);
        exit;
    }
    if (sql_exists(USER_TABLE, [USERNAME => $username], 'OR', 'AND id != ' . $userId)) {
        error_response(409, DUPLICATE_USER);
        exit;
    }
    $updates[USERNAME] = $username;
}

if (array_key_exists('email', $data) && $data['email'] !== $current[EMAIL]) {
    $email = $data['email'];
    if (!is_string($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        error_response(422, EMAIL_INVALID);
        exit;
    }
    if (sql_exists(USER_TABLE, [EMAIL => $email], 'OR', 'AND id != ' . $userId)) {
        error_response(409, DUPLICATE_USER);
        exit;
    }
    $updates[EMAIL] = $email;
}

if (!empty($data['password'])) {
    $password = $data['password'];
    $currentPassword = $data['current_password'] ?? '';
    if (!is_string($currentPassword) || !password_verify($currentPassword, $current[PASSWORD_HASH])) {
        error_response(401, WRONG_PASSWORD);
        exit;
    }
    if (!is_string($password) || !preg_match(PASSWORD_REGEXP, $password)) {
        error_response(422, PASSWORD_INVALID);
        exit;
    }
    $updates[PASSWORD_HASH] = password_hash($password, PASSWORD_BCRYPT);
}

if (array_key_exists('notify_on_comment', $data)) {
    $updates[NOTIFY_ON_COMMENT] = $data['notify_on_comment'] ? 1 : 0;
}

if ($updates) {
    sql_update(USER_TABLE, $updates, ID, $userId);
    if (isset($updates[USERNAME])) $_SESSION[USERNAME] = $updates[USERNAME];
    if (isset($updates[EMAIL])) $_SESSION[EMAIL] = $updates[EMAIL];
}

success_response([SUCCESS => true, USERNAME => $_SESSION[USERNAME], EMAIL => $_SESSION[EMAIL]]);
