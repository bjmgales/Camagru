<?php
require_once __DIR__ . "/../../bootstrap.php";
require_once __DIR__ . "/../../controllers/UserController.php";

require_method('POST');
require_csrf();

$data = read_json_body();

$username = $data['username'] ?? null;
$email = $data['email'] ?? null;
$password = $data['password'] ?? null;

if (!is_string($username) || !is_string($password) || !is_string($email) || !$username || !$password || !$email) {
    error_response(400, INVALID_REQUEST);
    exit;
}

$user = new User($email, $password, $username);
$userController = new UserController($user);

$userController->register();
