<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/functions.php';

// Xác định mục menu đang mở để tô sáng
$__page   = basename($_SERVER['SCRIPT_NAME'] ?? '');
$__status = $_GET['status'] ?? '';
$__search = trim($_GET['q'] ?? '');
$__is_home = ($__page === 'index.php' && $__status === '' && $__search === '');
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($page_title ?? 'CineMax - Hệ Thống Đặt Vé Xem Phim') ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header class="navbar">
        <div class="nav-inner">
            <a href="index.php" class="nav-brand" aria-label="CineMax - Trang chủ"><span class="brand-cine">CINE</span><span class="brand-max">MAX</span></a>

            <nav aria-label="Menu chính">
                <ul class="nav-links">
                    <li><a href="index.php" class="<?= $__is_home ? 'active' : '' ?>">Trang Chủ</a></li>
                    <li><a href="index.php?status=<?= urlencode('Đang chiếu') ?>" class="<?= $__status === 'Đang chiếu' ? 'active' : '' ?>">Đang Chiếu</a></li>
                    <li><a href="index.php?status=<?= urlencode('Sắp chiếu') ?>" class="<?= $__status === 'Sắp chiếu' ? 'active' : '' ?>">Sắp Chiếu</a></li>
                    <li><a href="index.php#loc-phim">Thể Loại</a></li>
                    <li><a href="promotions.php" class="<?= $__page === 'promotions.php' ? 'active' : '' ?>">Khuyến Mãi</a></li>
                </ul>
            </nav>

            <div class="nav-right">
                <form class="search-form" action="index.php" method="get" role="search">
                    <input type="search" name="q" class="search-box" placeholder="Tìm tên phim..." value="<?= e($__search) ?>" aria-label="Tìm tên phim">
                </form>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="profile.php" class="btn-auth btn-user"><?= e($_SESSION['fullname'] ?? 'Tài khoản') ?></a>
                    <a href="dangxuat.php" class="btn-auth">Đăng xuất</a>
                <?php else: ?>
                    <a href="dangnhap.php" class="btn-auth">Đăng Nhập</a>
                    <a href="dangky.php" class="btn-auth">Đăng Ký</a>
                <?php endif; ?>
            </div>
        </div>
    </header>
    <main>
    <?php if (isset($_GET['logged_out'])): ?>
        <div class="container"><p class="form-success" role="status">Bạn đã đăng xuất thành công.</p></div>
    <?php endif; ?>
