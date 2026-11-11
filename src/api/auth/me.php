<?php
require_once __DIR__ . "/../../bootstrap.php";

if (isset($_SESSION[USER_ID])) {
    success_response([
        AUTHENTICATED => true,
        EMAIL => $_SESSION[EMAIL],
        USERNAME => $_SESSION[USERNAME],
        'csrf' => csrf_token()
    ]);
} else {
    success_response([AUTHENTICATED => false]);
}
