<?php
session_start();

require_once __DIR__ . '/utils/sql_queries.php';
require_once __DIR__ . '/utils/utils.php';
require_once __DIR__ . '/config/config.php';

set_exception_handler(function (Throwable $e) {
    error_response(500, SERVER_ERROR);
});

function getPDO(): PDO
{
    static $pdo = null;
    if ($pdo !== null) {
        return $pdo;
    }

    $dsn = "mysql:host=database;dbname=" . getenv('MYSQL_DATABASE') . ";charset=utf8mb4";
    $user = getenv('MYSQL_USER');
    $password = getenv('MYSQL_PASSWORD');

    try {
        $pdo = new PDO($dsn, $user, $password, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]);
        return $pdo;
    } catch (PDOException $e) {
        error_response(500, SERVER_ERROR);
        exit;
    }
}
