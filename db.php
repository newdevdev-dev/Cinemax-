<?php
require_once __DIR__ . '/functions.php';

$host = getenv('CINEMAX_DB_HOST') ?: '127.0.0.1';
$username = getenv('CINEMAX_DB_USER') ?: 'root';
$password = getenv('CINEMAX_DB_PASSWORD') ?: '';
$database = getenv('CINEMAX_DB_NAME') ?: 'cinemax_db';
$port = (int) (getenv('CINEMAX_DB_PORT') ?: 3307);

$conn = new mysqli($host, $username, $password, $database, $port);
if ($conn->connect_error) {
    http_response_code(500);
    exit('Không kết nối được cinemax_db. Hãy kiểm tra MySQL đang chạy ở cổng ' . $port . ' và import file cinemax_db.sql.');
}
$conn->set_charset('utf8mb4');

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
