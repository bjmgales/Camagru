<?php
require_once __DIR__ . "/../../bootstrap.php";

success_response(['csrf' => csrf_token()]);
