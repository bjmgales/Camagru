<?php
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
require_once __DIR__ . '/../bootstrap.php';

if (strpos($path, '/api/') === 0) {
    header("Content-Type: application/json");

    switch ($path) {
        case '/api/login':
            require __DIR__ . '/../api/auth/login.php';
            exit;
        case '/api/logout':
            require __DIR__ . '/../api/auth/logout.php';
            exit;
        case '/api/me':
            require __DIR__ . '/../api/auth/me.php';
            exit;
        case '/api/csrf':
            require __DIR__ . '/../api/auth/csrf.php';
            exit;
        case '/api/signup':
            require __DIR__ . '/../api/auth/signup.php';
            exit;
        case '/api/verification':
            require __DIR__ . '/../api/auth/verification.php';
            exit;
        case '/api/password-forgot':
            require __DIR__ . '/../api/auth/password_forgot.php';
            exit;
        case '/api/password-reset':
            require __DIR__ . '/../api/auth/password_reset.php';
            exit;
        case '/api/settings':
            require __DIR__ . '/../api/user/settings.php';
            exit;
        case '/api/overlays':
            require __DIR__ . '/../api/images/overlays.php';
            exit;
        case '/api/pictures':
            require __DIR__ . '/../api/images/pictures.php';
            exit;
        case '/api/gallery':
            require __DIR__ . '/../api/gallery/gallery.php';
            exit;
        case '/api/like':
            require __DIR__ . '/../api/gallery/like.php';
            exit;
        case '/api/comment':
            require __DIR__ . '/../api/gallery/comment.php';
            exit;
        default:
            error_response(404, NOT_FOUND);
            exit;
    }
}
