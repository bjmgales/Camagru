<?php
require_once __DIR__ . "/../../bootstrap.php";

require_method('GET');
require_auth();

$overlays = sql_query("SELECT id, file_path FROM overlays WHERE is_default = 1 ORDER BY id")->fetchAll();

success_response(['overlays' => $overlays]);
