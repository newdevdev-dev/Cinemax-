<?php
// Dùng chung cấu hình với db.php: đọc biến môi trường, mặc định cổng 3307.
$host = getenv('CINEMAX_DB_HOST') ?: '127.0.0.1';
$port = (int) (getenv('CINEMAX_DB_PORT') ?: 3307);
$dbname = getenv('CINEMAX_DB_NAME') ?: 'cinemax_db';
$username = getenv('CINEMAX_DB_USER') ?: 'root';
$password = getenv('CINEMAX_DB_PASSWORD') ?: '';

try {
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4", $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
} catch (PDOException $e) {
    die("Lỗi kết nối cơ sở dữ liệu: " . $e->getMessage());
}
