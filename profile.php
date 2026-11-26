<?php
require_once 'db.php';

if (empty($_SESSION['user_id'])) {
    header('Location: dangnhap.php?next=profile.php');
    exit();
}

$user_id = $_SESSION['user_id'];

// Lấy thông tin user
$u_stmt = $conn->prepare("SELECT * FROM users WHERE user_id = ?");
$u_stmt->bind_param("i", $user_id);
$u_stmt->execute();
$user = $u_stmt->get_result()->fetch_assoc();

// Cập nhật thông tin nếu có submit
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $fullname = trim($_POST['fullname']);
    $phone = trim($_POST['phone']);
    $up_stmt = $conn->prepare("UPDATE users SET fullname = ?, phone = ? WHERE user_id = ?");
    $up_stmt->bind_param("ssi", $fullname, $phone, $user_id);
    $up_stmt->execute();
    $_SESSION['fullname'] = $fullname;
    echo "<script>alert('Cập nhật thông tin thành công!'); window.location.href='profile.php';</script>";
    exit();
}

// Lịch sử đặt vé (lấy thêm poster_url, movie_id để hiển thị ảnh poster nhỏ)
$b_sql = "SELECT b.*, m.movie_id, m.title, m.poster_url, s.show_date, s.start_time, c.cinema_name 
          FROM bookings b
          LEFT JOIN tickets t ON b.booking_id = t.booking_id
          LEFT JOIN showtimes s ON t.showtime_id = s.showtime_id
          LEFT JOIN movies m ON s.movie_id = m.movie_id
          LEFT JOIN rooms r ON s.room_id = r.room_id
          LEFT JOIN cinemas c ON r.cinema_id = c.cinema_id
          WHERE b.user_id = ?
          GROUP BY b.booking_id
          ORDER BY b.booking_date DESC";
$b_stmt = $conn->prepare($b_sql);
$b_stmt->bind_param("i", $user_id);
$b_stmt->execute();
$bookings = $b_stmt->get_result();

$page_title = 'Tài khoản & lịch sử đặt vé - CineMax';
include 'header.php';
?>

<div class="container page-top">
    <h2 class="section-title">Quản Lý Tài Khoản & Lịch Sử Đặt Vé</h2>

    <div class="profile-grid">
        <div class="panel">
            <h3 class="accent">Thông Tin Cá Nhân</h3>
            <form method="POST">
                <label class="form-label" for="fullname">Họ và Tên:</label>
                <input type="text" id="fullname" name="fullname" value="<?= e($user['fullname']) ?>" class="form-control" required>

                <label class="form-label" for="email">Email (Không đổi):</label>
                <input type="email" id="email" value="<?= e($user['email']) ?>" class="form-control" disabled style="opacity: 0.7;">

                <label class="form-label" for="phone">Số Điện Thoại:</label>
                <input type="text" id="phone" name="phone" value="<?= e($user['phone']) ?>" class="form-control" required>

                <button type="submit" name="update_profile" class="btn-red btn-block" style="margin-top: 10px;">Cập Nhật Thông Tin</button>
            </form>
        </div>

        <div class="panel">
            <h3 class="accent">Lịch Sử Đặt Vé Của Bạn</h3>
            <?php if ($bookings->num_rows === 0): ?>
                <p style="color: var(--text-muted);">Bạn chưa có giao dịch đặt vé nào.</p>
            <?php else: ?>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Mã ĐH</th>
                                <th>Poster</th>
                                <th>Phim & Rạp</th>
                                <th>Suất Chiếu</th>
                                <th>Tổng Tiền</th>
                                <th>Trạng Thái</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($b = $bookings->fetch_assoc()): ?>
                                <tr>
                                    <td>#<?= (int)$b['booking_id'] ?></td>
                                    <td><?php if (!empty($b['title'])): ?><?= poster_img($b, 'poster-thumb') ?><?php else: ?>—<?php endif; ?></td>
                                    <td>
                                        <strong><?= e($b['title'] ?: 'Đơn hàng') ?></strong><br>
                                        <small style="color: var(--text-muted);"><?= e($b['cinema_name'] ?: 'Chưa có thông tin suất chiếu') ?></small>
                                    </td>
                                    <td><?= $b['show_date'] ? e(vi_date($b['show_date'])) . '<br>' . e(substr($b['start_time'], 0, 5)) : '—' ?></td>
                                    <td><?= vnd($b['total_amount']) ?> đ</td>
                                    <td><span class="status-ok"><?= e($b['payment_status']) ?></span></td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
