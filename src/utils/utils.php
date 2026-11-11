<?php

// Expected (client-side) errors are answered with a 200 status: browsers log every
// 4xx response in the console, and the subject forbids any console output.
// The real status is still sent in the payload.
function error_response($code, $message)
{
    http_response_code($code >= 500 ? $code : 200);
    echo json_encode(['error' => $message, 'status' => $code]);
}

function success_response($payload)
{
    http_response_code(200);
    echo json_encode($payload);
}

function sanitize_user_inputs(array|string $input)
{
    if (is_array(($input))) {
        return array_map(fn($elem) => htmlspecialchars($elem, ENT_QUOTES, 'UTF-8'), $input);
    }
    return htmlspecialchars($input, ENT_QUOTES, "UTF-8");
}

function read_json_body(): array
{
    $input = file_get_contents("php://input");
    $data = json_decode($input, true);
    if (!is_array($data)) {
        error_response(400, INVALID_REQUEST);
        exit;
    }
    return $data;
}

function require_method(string $method)
{
    if ($_SERVER['REQUEST_METHOD'] !== $method) {
        error_response(405, INVALID_REQUEST);
        exit;
    }
}

function require_auth(): int
{
    if (!isset($_SESSION[USER_ID])) {
        error_response(401, NOT_AUTHENTICATED);
        exit;
    }
    return (int) $_SESSION[USER_ID];
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function require_csrf()
{
    $sent = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    if (empty($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], $sent)) {
        error_response(403, INVALID_CSRF);
        exit;
    }
}
