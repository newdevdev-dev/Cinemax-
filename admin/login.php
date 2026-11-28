<?php
session_start();
require_once '../config/database.php';

// 1. Nếu đã có session ROLE_ADMIN hợp lệ thì mới tự chuyển trang
if (isset($_SESSION['admin_user']) && $_SESSION['admin_user']['role'] === 'ROLE_ADMIN') {
    header("Location: movies/index.php");
    exit;
}

$error = '';

// 2. Xử lý khi nhấn nút Đăng Nhập
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (empty($email) || empty($password)) {
        $error = "Vui lòng nhập đầy đủ email và mật khẩu!";
    } else {
        // Tìm tài khoản theo đúng email
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        // Kiểm tra tài khoản tồn tại và so khớp mật khẩu chính xác
        if ($user && ($password === $user['password'] || password_verify($password, $user['password']))) {
            
            // Khớp chính xác giá trị ROLE_ADMIN từ database
            if ($user['role_id'] === 'ROLE_ADMIN') {
                
                // Khởi tạo phiên làm việc mới an toàn
                $_SESSION['admin_user'] = [
                    'user_id'  => $user['user_id'],
                    'fullname' => $user['fullname'],
                    'email'    => $user['email'],
                    'role'     => $user['role_id']
                ];

                header("Location: movies/index.php");
                exit;
            } else {
                $error = "Tài khoản của bạn không có quyền ROLE_ADMIN!";
            }
        } else {
            $error = "Email hoặc mật khẩu không chính xác!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng Nhập Quản Trị - CineMax</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body class="bg-dark d-flex align-items-center justify-content-center" style="min-height: 100vh;">

<div class="col-md-4 col-sm-8 px-3">
    <div class="card shadow-lg border-0 rounded-3">
        <div class="card-body p-4 p-md-5">
            <div class="text-center mb-4">
                <i class="bi bi-shield-lock-fill text-danger fs-1"></i>
                <h3 class="fw-bold text-dark mt-2">CINEMAX ADMIN</h3>
                <p class="text-muted small">Vui lòng đăng nhập quyền quản trị để tiếp tục</p>
            </div>

            <?php if (isset($_GET['error']) && $_GET['error'] === 'unauthorized'): ?>
                <div class="alert alert-warning py-2 small">Bạn cần đăng nhập để truy cập trang này!</div>
            <?php endif; ?>

            <?php if (isset($_GET['msg']) && $_GET['msg'] === 'logged_out'): ?>
                <div class="alert alert-info py-2 small">Đã đăng xuất tài khoản an toàn!</div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="alert alert-danger py-2 small"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form action="login.php" method="POST">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Địa chỉ Email:</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                        <input type="email" name="email" class="form-control" placeholder="admin@cinemax.com" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Mật khẩu:</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-key"></i></span>
                        <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">
                    <i class="bi bi-box-arrow-in-right"></i> Đăng Nhập
                </button>
            </form>
        </div>
    </div>
</div>

</body>
</html>