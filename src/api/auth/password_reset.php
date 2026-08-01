<?php
require_once __DIR__ . "/../../bootstrap.php";

require_method('POST');
require_csrf();

$data = read_json_body();
$token = $data['token'] ?? null;
$password = $data['password'] ?? null;

if (!is_string($token) || !is_string($password) || !$token) {
    error_response(400, INVALID_REQUEST);
    exit;
}

if (!preg_match(PASSWORD_REGEXP, $password)) {
    error_response(422, PASSWORD_INVALID);
    exit;
}

$tokenHash = hash('sha256', $token);
$users = sql_query(
    "SELECT id FROM users WHERE reset_token_hash = ? AND reset_token_expires_at > NOW()",
    [$tokenHash]
)->fetchAll();

if (!$users) {
    error_response(422, EXPIRED_TOKEN);
    exit;
}

sql_update(USER_TABLE, [
    PASSWORD_HASH => password_hash($password, PASSWORD_BCRYPT),
    RESET_TOKEN_HASH => null,
    RESET_TOKEN_EXPIRES_AT => null
], ID, $users[0][ID]);

success_response([SUCCESS => true]);
