<?php
require_once __DIR__ . "/../../bootstrap.php";
require_once __DIR__ . "/../../mailing/mail.php";

require_method('POST');
require_csrf();

$data = read_json_body();
$email = $data['email'] ?? null;

if (!is_string($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    error_response(422, EMAIL_INVALID);
    exit;
}

$users = sql_select(USER_TABLE, [EMAIL => $email]);
// Always answer the same thing: do not leak which emails are registered.
if ($users && $users[0][IS_VERIFIED]) {
    $token_hash = send_reset_email($users[0][USERNAME], $email);
    $expires_at = date('Y-m-d H:i:s', time() + 30 * 60);
    sql_update(USER_TABLE, [RESET_TOKEN_HASH => $token_hash, RESET_TOKEN_EXPIRES_AT => $expires_at], EMAIL, $email);
}

success_response([SUCCESS => true, MESSAGE => RESET_SENT]);
