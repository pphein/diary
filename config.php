<?php

$databaseHost = 'localhost';
$databaseName = 'diary';
$databaseUsername = 'root';
$databasePassword = '';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$conn = mysqli_connect($databaseHost, $databaseUsername, $databasePassword, $databaseName);
mysqli_set_charset($conn, 'utf8mb4');
