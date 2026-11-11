<?php
require_once __DIR__ . "/../../bootstrap.php";

require_method('POST');
require_csrf();

$_SESSION = [];

session_destroy();
success_response([SUCCESS => true]);
