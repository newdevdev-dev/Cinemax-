<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Đường dẫn gốc của khu admin, tự tính theo vị trí thư mục thật trong htdocs
// (ví dụ /chucnang1-12/admin hoặc /cinemax/admin) nên không phụ thuộc tên thư mục.
if (!defined('ADMIN_BASE')) {
    $docRoot  = rtrim(str_replace('\\', '/', (string)realpath($_SERVER['DOCUMENT_ROOT'] ?? '')), '/');
    $adminDir = str_replace('\\', '/', (string)realpath(dirname(__DIR__)));
    $base     = ($docRoot !== '' && strpos($adminDir, $docRoot) === 0) ? substr($adminDir, strlen($docRoot)) : '/admin';
    define('ADMIN_BASE', rtrim($base, '/'));
}

// Chặn truy cập nếu chưa đăng nhập hoặc role không phải ROLE_ADMIN
if (!isset($_SESSION['admin_user']) || $_SESSION['admin_user']['role'] !== 'ROLE_ADMIN') {
    header('Location: ' . ADMIN_BASE . '/login.php?error=unauthorized');
    exit;
}
