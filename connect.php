<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$host = getenv('DB_HOST') ?: '127.0.0.1';
$user = getenv('DB_USER');
$pass = getenv('DB_PASSWORD');
$db   = getenv('DB_NAME') ?: 'supermarketdb';

if ($user === false || $pass === false) {
    http_response_code(500);
    exit('Database configuration is missing. Set DB_USER and DB_PASSWORD in the server environment.');
}

$conn = new mysqli($host, $user, $pass, $db);
$conn->set_charset('utf8mb4');
