<?php

require_once __DIR__ . "/../../bootstrap.php";
require_once __DIR__ . "/../../controllers/UserController.php";

require_method('POST');
require_csrf();

$data = read_json_body();

$user_id = $data['id'] ?? null;
$password = $data['password'] ?? null;

if (!$password || !$user_id || !is_string($user_id) || !is_string($password)) {
    error_response(400, INVALID_REQUEST);
    exit;
}

$user = new User($user_id, $password, $user_id);

$user_controller = new UserController($user);

$user_controller->retrieve();
