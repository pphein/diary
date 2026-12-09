<?php

require_once __DIR__ . '/inc/helpers.php';
load_env(__DIR__ . '/.env');

$databaseHost = getenv('DB_HOST') ?: 'localhost';
$databaseName = getenv('DB_NAME') ?: 'diary';
$databaseUsername = getenv('DB_USERNAME') ?: 'root';
$databasePassword = getenv('DB_PASSWORD') ?: '';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$conn = mysqli_connect($databaseHost, $databaseUsername, $databasePassword, $databaseName);
mysqli_set_charset($conn, 'utf8mb4');
