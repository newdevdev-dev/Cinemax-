<?php
require_once '../../config/database.php';

$booking_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// 1. Lấy thông tin tổng quan đơn hàng + khách hàng + mã giảm giá
$sqlBooking = "SELECT b.*, u.fullname, u.email, u.phone, p.promo_name, p.discount_percent
               FROM bookings b
               LEFT JOIN users u ON b.user_id = u.user_id
               LEFT JOIN promotions p ON b.promo_code = p.promo_code
               WHERE b.booking_id = ?";
$stmt = $pdo->prepare($sqlBooking);
$stmt->execute([$booking_id]);
$booking = $stmt->fetch();

if (!$booking) {
    header("Location: index.php");
    exit;
}

// 2. Lấy danh sách vé đã mua, ghế ngồi, phòng và suất chiếu
$sqlTickets = "SELECT t.*, s.seat_row, s.seat_number, st.seat_type_name,
                      sh.show_date, sh.start_time, sh.end_time,
                      m.title AS movie_title, m.poster_url,
                      r.room_name, c.cinema_name
               FROM tickets t
               JOIN seats s ON t.seat_id = s.seat_id
               LEFT JOIN seat_types st ON s.seat_type_id = st.seat_type_id
               JOIN showtimes sh ON t.showtime_id = sh.showtime_id
               JOIN movies m ON sh.movie_id = m.movie_id
               JOIN rooms r ON sh.room_id = r.room_id
               JOIN cinemas c ON r.cinema_id = c.cinema_id
               WHERE t.booking_id = ?";
$stmtTickets = $pdo->prepare($sqlTickets);
$stmtTickets->execute([$booking_id]);
$tickets = $stmtTickets->fetchAll();

// 3. Lấy danh sách bắp nước đã đặt kèm
$sqlFoods = "SELECT bfd.*, f.product_name, f.image
             FROM booking_food_details bfd
             JOIN foods f ON bfd.product_id = f.product_id
             WHERE bfd.booking_id = ?";
$stmtFoods = $pdo->prepare($sqlFoods);
$stmtFoods->execute([$booking_id]);
$foods = $stmtFoods->fetchAll();

require_once '../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-0">Chi Tiết Đơn Hàng #BK<?= str_pad($booking['booking_id'], 5, '0', STR_PAD_LEFT) ?></h3>
        <span class="text-muted small">Thời gian đặt: <?= date('d/m/Y H:i:s', strtotime($booking['booking_date'])) ?></span>
    </div>
    <a href="index.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Quay lại</a>
</div>

<div class="row g-4">
    <!-- Cột trái: Thông tin khách hàng và thanh toán -->
    <div class="col-lg-4">
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-dark text-white fw-bold">
                <i class="bi bi-person-circle"></i> Khách Hàng & Thanh Toán
            </div>
            <div class="card-body">
                <div class="mb-2"><strong>Họ tên:</strong> <?= htmlspecialchars($booking['fullname'] ?? 'Khách vãng lai') ?></div>
                <div class="mb-2"><strong>SĐT:</strong> <?= htmlspecialchars($booking['phone'] ?? '---') ?></div>
                <div class="mb-3"><strong>Email:</strong> <?= htmlspecialchars($booking['email'] ?? '---') ?></div>
                <hr>
                <div class="mb-2">
                    <strong>Phương thức:</strong> 
                    <span class="badge bg-light text-dark border"><?= htmlspecialchars($booking['payment_method']) ?></span>
                </div>
                <div class="mb-2">
                    <strong>Thanh toán:</strong>
                    <?php if ($booking['payment_status'] === 'Đã thanh toán'): ?>
                        <span class="badge bg-success">Đã thanh toán</span>
                    <?php elseif ($booking['payment_status'] === 'Chờ thanh toán'): ?>
                        <span class="badge bg-warning text-dark">Chờ thanh toán</span>
                    <?php else: ?>
                        <span class="badge bg-danger"><?= htmlspecialchars($booking['payment_status']) ?></span>
                    <?php endif; ?>
                </div>

                <?php if (!empty($booking['promo_code'])): ?>
                    <div class="mb-2">
                        <strong>Mã giảm giá:</strong> 
                        <span class="badge bg-warning text-dark"><?= htmlspecialchars($booking['promo_code']) ?></span>
                        <small class="text-muted">(-<?= (float)$booking['discount_percent'] ?>%)</small>
                    </div>
                <?php endif; ?>

                <div class="mt-3 p-3 bg-light rounded text-center">
                    <span class="text-muted small d-block">TỔNG TIỀN THANH TOÁN</span>
                    <strong class="text-danger fs-4"><?= number_format((float)$booking['total_amount'], 0, ',', '.') ?> VNĐ</strong>
                </div>

                <!-- Form đổi trạng thái thanh toán -->
                <form action="update_status.php" method="POST" class="mt-3">
                    <input type="hidden" name="booking_id" value="<?= $booking['booking_id'] ?>">
                    <input type="hidden" name="action" value="update_payment_status">
                    <label class="form-label small fw-bold">Đổi Trạng Thái Thanh Toán:</label>
                    <div class="input-group">
                        <select name="new_status" class="form-select form-select-sm">
                            <option value="Đã thanh toán" <?= $booking['payment_status'] === 'Đã thanh toán' ? 'selected' : '' ?>>Đã thanh toán</option>
                            <option value="Chờ thanh toán" <?= $booking['payment_status'] === 'Chờ thanh toán' ? 'selected' : '' ?>>Chờ thanh toán</option>
                            <option value="Đã hủy" <?= $booking['payment_status'] === 'Đã hủy' ? 'selected' : '' ?>>Đã hủy</option>
                        </select>
                        <button type="submit" class="btn btn-sm btn-outline-primary">Lưu</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Cột phải: Danh sách vé & Soát vé + Bắp nước -->
    <div class="col-lg-8">
        <!-- Bảng danh sách vé ghế -->
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-primary text-white fw-bold d-flex justify-content-between align-items-center">
                <span><i class="bi bi-ticket-perforated"></i> Danh Sách Vé Xem Phim (<?= count($tickets) ?> Vé)</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Ghế</th>
                                <th>Phim & Suất Chiếu</th>
                                <th>Mã Soát Vé</th>
                                <th>Giá Vé</th>
                                <th>Trạng Thái</th>
                                <th class="text-center">Soát Vé</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($tickets as $t): ?>
                                <tr>
                                    <td>
                                        <span class="badge bg-dark fs-6 px-2 py-1">
                                            <?= $t['seat_row'] . $t['seat_number'] ?>
                                        </span>
                                        <div class="small text-muted"><?= htmlspecialchars($t['seat_type_name'] ?? 'Thường') ?></div>
                                    </td>
                                    <td>
                                        <strong><?= htmlspecialchars($t['movie_title']) ?></strong>
                                        <div class="small text-muted">
                                            <?= htmlspecialchars($t['room_name']) ?> (<?= htmlspecialchars($t['cinema_name']) ?>)
                                        </div>
                                        <div class="small text-primary">
                                            <?= date('H:i', strtotime($t['start_time'])) ?> | <?= date('d/m/Y', strtotime($t['show_date'])) ?>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary font-monospace"><?= htmlspecialchars($t['checkin_code']) ?></span>
                                    </td>
                                    <td><?= number_format((float)$t['price'], 0, ',', '.') ?>đ</td>
                                    <td>
                                        <?php if ($t['use_status'] === 'Đã sử dụng'): ?>
                                            <span class="badge bg-success"><i class="bi bi-check2"></i> Đã vào rạp</span>
                                        <?php else: ?>
                                            <span class="badge bg-warning text-dark">Chưa sử dụng</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <?php if ($t['use_status'] !== 'Đã sử dụng'): ?>
                                            <a href="update_status.php?action=checkin_ticket&ticket_id=<?= $t['ticket_id'] ?>&booking_id=<?= $booking['booking_id'] ?>" 
                                               class="btn btn-sm btn-success" onclick="return confirm('Xác nhận soát vé cho ghế <?= $t['seat_row'] . $t['seat_number'] ?>?')">
                                                <i class="bi bi-qr-code-scan"></i> Check-in
                                            </a>
                                        <?php else: ?>
                                            <button class="btn btn-sm btn-secondary" disabled>Đã duyệt</button>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Bảng danh sách combo Bắp Nước F&B -->
        <div class="card shadow-sm border-0">
            <div class="card-header bg-secondary text-white fw-bold d-flex justify-content-between align-items-center">
                <span><i class="bi bi-cup-straw"></i> Bắp Nước Đi Kèm (<?= count($foods) ?> Món)</span>
                <?php if (!empty($foods)): ?>
                    <form action="update_status.php" method="POST" class="d-inline">
                        <input type="hidden" name="booking_id" value="<?= $booking['booking_id'] ?>">
                        <input type="hidden" name="action" value="update_fnb_status">
                        <?php if ($booking['fnb_status'] !== 'Đã nhận'): ?>
                            <input type="hidden" name="new_fnb" value="Đã nhận">
                            <button type="submit" class="btn btn-sm btn-warning fw-bold">
                                <i class="bi bi-check2-circle"></i> Đánh Dấu Đã Giao Bắp Nước
                            </button>
                        <?php else: ?>
                            <span class="badge bg-success">Đã giao khách</span>
                        <?php endif; ?>
                    </form>
                <?php endif; ?>
            </div>
            <div class="card-body p-0">
                <?php if (empty($foods)): ?>
                    <div class="text-center py-3 text-muted">Đơn hàng không đặt kèm bắp nước.</div>
                <?php else: ?>
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Sản Phẩm</th>
                                <th>Đơn Giá</th>
                                <th>Số Lượng</th>
                                <th>Thành Tiền</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($foods as $f): ?>
                                <tr>
                                    <td><strong><?= htmlspecialchars($f['product_name']) ?></strong></td>
                                    <td><?= number_format((float)$f['unit_price'], 0, ',', '.') ?>đ</td>
                                    <td>&times; <?= $f['quantity'] ?></td>
                                    <td><strong class="text-success"><?= number_format((float)($f['unit_price'] * $f['quantity']), 0, ',', '.') ?>đ</strong></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>