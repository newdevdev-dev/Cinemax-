
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Chặn truy cập nếu chưa đăng nhập hoặc role không phải ROLE_ADMIN
if (!isset($_SESSION['admin_user']) || $_SESSION['admin_user']['role'] !== 'ROLE_ADMIN') {
    header("Location: /cinemax/admin/login.php?error=unauthorized");
    exit;
}
?>