<?php
require_once __DIR__ . '/auth.php';

// Nhận diện đường dẫn trang hiện tại để tự động sáng menu (active)
$current_page = $_SERVER['REQUEST_URI'];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hệ Thống Quản Trị - CineMax</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body {
            overflow-x: hidden;
        }
        /* Cấu hình khung Sidebar dọc cố định */
        .admin-sidebar {
            width: 250px;
            min-height: 100vh;
            background-color: #1e2125;
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        .admin-sidebar .nav-link {
            color: #adb5bd;
            font-size: 0.95rem;
            padding: 0.75rem 1rem;
            border-radius: 0.375rem;
            margin-bottom: 0.35rem;
            display: flex;
            align-items: center;
            gap: 0.65rem;
            transition: all 0.2s ease-in-out;
        }
        .admin-sidebar .nav-link:hover {
            color: #ffffff;
            background-color: rgba(255, 255, 255, 0.08);
        }
        .admin-sidebar .nav-link.active {
            color: #ffffff;
            background-color: #0d6efd;
            font-weight: 600;
        }
        .admin-sidebar .nav-link i {
            font-size: 1.15rem;
        }
        /* Khu vực nội dung bên phải */
        .admin-content-area {
            flex-grow: 1;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background-color: #f8f9fa;
        }
    </style>
</head>
<body class="bg-light">

<div class="d-flex">
    <!-- CỘT 1: THANH SIDEBAR DỌC BÊN TRÁI -->
    <aside class="admin-sidebar text-white p-3 d-flex flex-column flex-shrink-0 shadow">
        <!-- Logo / Thương hiệu CineMax -->
        <a href="/cinemax/admin/movies/index.php" class="d-flex align-items-center mb-3 text-white text-decoration-none px-2 pt-2">
            <i class="bi bi-camera-reels-fill text-danger fs-3 me-2"></i>
            <span class="fs-5 fw-bold tracking-wide">CINEMAX ADMIN</span>
        </a>
        <hr class="text-secondary my-3">

        <!-- Danh sách chức năng dọc -->
        <ul class="nav nav-pills flex-column mb-auto">
            <li class="nav-item">
                <a href="/cinemax/admin/movies/index.php" class="nav-link <?= strpos($current_page, '/movies/') !== false ? 'active' : '' ?>">
                    <i class="bi bi-film"></i> Quản lý Phim
                </a>
            </li>
            <li class="nav-item">
                <a href="/cinemax/admin/rooms/index.php" class="nav-link <?= strpos($current_page, '/rooms/') !== false ? 'active' : '' ?>">
                    <i class="bi bi-display"></i> Phòng & Ghế
                </a>
            </li>
            <li class="nav-item">
                <a href="/cinemax/admin/showtimes/index.php" class="nav-link <?= strpos($current_page, '/showtimes/') !== false ? 'active' : '' ?>">
                    <i class="bi bi-calendar3"></i> Lịch Chiếu
                </a>
            </li>
            <li class="nav-item">
                <a href="/cinemax/admin/foods/index.php" class="nav-link <?= strpos($current_page, '/foods/') !== false ? 'active' : '' ?>">
                    <i class="bi bi-cup-straw"></i> Bắp Nước
                </a>
            </li>
            <!-- Sửa từ /cinemax/admin/coupons/index.php thành: -->
<li class="nav-item">
    <a class="nav-link" href="/cinemax/admin/promotions/index.php">
        <i class="bi bi-ticket-perforated"></i> Khuyến Mãi & Voucher
    </a>
</li>
            <li class="nav-item">
                <a href="/cinemax/admin/bookings/index.php" class="nav-link <?= strpos($current_page, '/bookings/') !== false ? 'active' : '' ?>">
                    <i class="bi bi-receipt"></i> Đơn Đặt Vé
                </a>
            </li>
        </ul>

        <hr class="text-secondary my-3">

        <!-- Thông tin Quản trị viên & Nút Đăng xuất đặt ở góc dưới cùng -->
        <div class="px-2 pb-2">
            <div class="d-flex align-items-center mb-2">
                <i class="bi bi-person-circle fs-4 me-2 text-info"></i>
                <div class="text-truncate">
                    <small class="text-secondary d-block" style="font-size: 0.75rem;">Quản trị viên</small>
                    <strong class="small"><?= htmlspecialchars($_SESSION['admin_user']['fullname'] ?? 'Admin') ?></strong>
                </div>
            </div>
            <a href="/cinemax/admin/logout.php" class="btn btn-outline-danger btn-sm w-100 mt-2" onclick="return confirm('Bạn có muốn đăng xuất?')">
                <i class="bi bi-box-arrow-right me-1"></i> Đăng xuất
            </a>
        </div>
    </aside>

    <!-- CỘT 2: KHU VỰC HIỂN THỊ NỘI DUNG (BÊN PHẢI) -->
    <div class="admin-content-area">
        <main class="container-fluid px-4 py-4 flex-grow-1">