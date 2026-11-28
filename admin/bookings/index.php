<?php
require_once '../../config/database.php';
require_once '../includes/header.php';

// Tiếp nhận tham số tìm kiếm & bộ lọc
$statusFilter = $_GET['payment_status'] ?? '';
$dateFilter   = $_GET['booking_date'] ?? '';
$keyword      = trim($_GET['keyword'] ?? '');

$query = "SELECT b.*, u.fullname, u.phone,
                 COUNT(DISTINCT t.ticket_id) AS total_tickets,
                 COUNT(DISTINCT bfd.detail_id) AS total_foods
          FROM bookings b
          LEFT JOIN users u ON b.user_id = u.user_id
          LEFT JOIN tickets t ON b.booking_id = t.booking_id
          LEFT JOIN booking_food_details bfd ON b.booking_id = bfd.booking_id
          WHERE 1=1";

$params = [];

if (!empty($statusFilter)) {
    $query .= " AND b.payment_status = ?";
    $params[] = $statusFilter;
}

if (!empty($dateFilter)) {
    $query .= " AND DATE(b.booking_date) = ?";
    $params[] = $dateFilter;
}

if (!empty($keyword)) {
    $query .= " AND (b.booking_id = ? OR t.checkin_code = ? OR u.fullname LIKE ? OR u.phone LIKE ?)";
    $params[] = $keyword;
    $params[] = $keyword;
    $params[] = "%$keyword%";
    $params[] = "%$keyword%";
}

$query .= " GROUP BY b.booking_id ORDER BY b.booking_id DESC";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$bookings = $stmt->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h3 class="fw-bold mb-0">Quản Lý Đơn Đặt Vé & Soát Vé</h3>
        <span class="text-muted small">Tra cứu hóa đơn, đối soát vé xem phim và trạng thái nhận combo F&B</span>
    </div>
</div>

<?php if (isset($_GET['msg']) && $_GET['msg'] === 'status_updated'): ?>
    <div class="alert alert-success">Cập nhật trạng thái đơn đặt vé thành công!</div>
<?php elseif (isset($_GET['msg']) && $_GET['msg'] === 'checked_in'): ?>
    <div class="alert alert-success">Soát vé thành công! Đã xác nhận vé vào rạp.</div>
<?php endif; ?>

<!-- Thanh lọc dữ liệu và tìm kiếm -->
<div class="card p-3 mb-4 shadow-sm border-0">
    <form method="GET" action="index.php" class="row g-2 align-items-center">
        <div class="col-md-3">
            <input type="text" name="keyword" class="form-control" placeholder="Mã đơn / Mã vé / Tên / SĐT..." value="<?= htmlspecialchars($keyword) ?>">
        </div>
        <div class="col-md-3">
            <select name="payment_status" class="form-select" onchange="this.form.submit()">
                <option value="">-- Tất cả trạng thái --</option>
                <option value="Đã thanh toán" <?= $statusFilter === 'Đã thanh toán' ? 'selected' : '' ?>>Đã thanh toán</option>
                <option value="Chờ thanh toán" <?= $statusFilter === 'Chờ thanh toán' ? 'selected' : '' ?>>Chờ thanh toán</option>
                <option value="Đã hủy" <?= $statusFilter === 'Đã hủy' ? 'selected' : '' ?>>Đã hủy</option>
            </select>
        </div>
        <div class="col-md-3">
            <input type="date" name="booking_date" class="form-control" value="<?= htmlspecialchars($dateFilter) ?>" onchange="this.form.submit()">
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-primary flex-grow-1"><i class="bi bi-search"></i> Tìm kiếm</button>
            <a href="index.php" class="btn btn-outline-secondary"><i class="bi bi-arrow-clockwise"></i></a>
        </div>
    </form>
</div>

<!-- Bảng hiển thị danh sách hóa đơn -->
<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>Mã Đơn</th>
                        <th>Khách Hàng</th>
                        <th>Thời Gian Đặt</th>
                        <th>Số Lượng</th>
                        <th>Tổng Tiền</th>
                        <th>Phương Thức</th>
                        <th>Thanh Toán</th>
                        <th>Bắp Nước (F&B)</th>
                        <th class="text-center">Thao Tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($bookings)): ?>
                        <tr>
                            <td colspan="9" class="text-center py-4 text-muted">
                                <i class="bi bi-receipt fs-2 d-block mb-2"></i>
                                Không tìm thấy đơn đặt vé nào phù hợp.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($bookings as $b): ?>
                            <tr>
                                <td>
                                    <span class="badge bg-dark-subtle text-dark border font-monospace fs-6">
                                        #BK<?= str_pad($b['booking_id'], 5, '0', STR_PAD_LEFT) ?>
                                    </span>
                                    <?php if (!empty($b['promo_code'])): ?>
                                        <div class="small mt-1"><span class="badge bg-warning text-dark"><i class="bi bi-tag-fill"></i> <?= htmlspecialchars($b['promo_code']) ?></span></div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <strong><?= htmlspecialchars($b['fullname'] ?? 'Khách vãng lai') ?></strong>
                                    <div class="small text-muted"><?= htmlspecialchars($b['phone'] ?? '---') ?></div>
                                </td>
                                <td>
                                    <div class="small"><?= date('H:i', strtotime($b['booking_date'])) ?></div>
                                    <div class="small text-muted"><?= date('d/m/Y', strtotime($b['booking_date'])) ?></div>
                                </td>
                                <td>
                                    <span class="badge bg-info text-dark"><?= $b['total_tickets'] ?> Vé</span>
                                    <?php if ($b['total_foods'] > 0): ?>
                                        <span class="badge bg-secondary"><?= $b['total_foods'] ?> Món</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <strong class="text-success fs-6">
                                        <?= number_format((float)$b['total_amount'], 0, ',', '.') ?>đ
                                    </strong>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border">
                                        <?= htmlspecialchars($b['payment_method'] ?? 'Tiền mặt') ?>
                                    </span>
                                </td>
                                <td>
                                    <?php 
                                        $pStatus = trim($b['payment_status'] ?? '');
                                        if ($pStatus === 'Đã thanh toán'): 
                                    ?>
                                        <span class="badge bg-success">Đã thanh toán</span>
                                    <?php elseif ($pStatus === 'Chờ thanh toán'): ?>
                                        <span class="badge bg-warning text-dark">Chờ thanh toán</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger"><?= htmlspecialchars($pStatus ?: 'Đã hủy') ?></span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php 
                                        $fnbStatus = trim($b['fnb_status'] ?? '');
                                        if ((int)$b['total_foods'] === 0): 
                                    ?>
                                        <span class="text-muted small">Không mua</span>
                                    <?php elseif ($fnbStatus === 'Đã nhận'): ?>
                                        <span class="badge bg-success"><i class="bi bi-check-circle"></i> Đã nhận</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary"><i class="bi bi-hourglass-split"></i> Chưa nhận</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <a href="detail.php?id=<?= $b['booking_id'] ?>" class="btn btn-sm btn-primary">
                                        <i class="bi bi-eye"></i> Chi Tiết
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>