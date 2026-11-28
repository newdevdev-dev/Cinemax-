<?php
require_once '../../config/database.php';
require_once '../includes/header.php';

// Truy vấn toàn bộ danh sách mã khuyến mãi sắp xếp theo thời gian kết thúc gần nhất
$stmt =$pdo->query("SELECT * FROM promotions ORDER BY end_date DESC");
$promotions =$stmt->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-0">Quản Lý Mã Khuyến Mãi & Voucher</h3>
        <span class="text-muted small">Cấu hình mã giảm giá, tỷ lệ chiết khấu và thời hạn áp dụng khi đặt vé</span>
    </div>
    <a href="create.php" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Thêm Mã Khuyến Mãi Mới
    </a>
</div>

<?php if (isset($_GET['msg']) &&$_GET['msg'] === 'created'): ?>
    <div class="alert alert-success">Khởi tạo mã khuyến mãi thành công!</div>
<?php elseif (isset($_GET['msg']) &&$_GET['msg'] === 'updated'): ?>
    <div class="alert alert-success">Cập nhật mã khuyến mãi thành công!</div>
<?php elseif (isset($_GET['msg']) &&$_GET['msg'] === 'deleted'): ?>
    <div class="alert alert-success">Đã xóa mã khuyến mãi thành công!</div>
<?php elseif (isset($_GET['error']) &&$_GET['error'] === 'in_use'): ?>
    <div class="alert alert-danger">Không thể xóa! Mã này đã được khách hàng sử dụng trong các đơn đặt vé cũ. Hãy chuyển trạng thái sang "Tạm khóa".</div>
<?php endif; ?>

<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>Mã Voucher</th>
                        <th>Tên Chương Trình</th>
                        <th>Mức Giảm Giá</th>
                        <th>Giảm Tối Đa</th>
                        <th>Thời Gian Áp Dụng</th>
                        <th>Trạng Thái</th>
                        <th class="text-center" style="width: 160px;">Thao Tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($promotions)): ?>
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">
                                <i class="bi bi-ticket-perforated fs-2 d-block mb-2"></i>
                                Chưa có mã khuyến mãi nào. Bấm "Thêm Mã Khuyến Mãi Mới" để tạo!
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php 
                        $now = date('Y-m-d H:i:s');
                        foreach ($promotions as$promo): 
                            $isExpired = ($now > $promo['end_date']);$isUpcoming = ($now <$promo['start_date']);
                            $isActive = ((int)$promo['status'] === 1 && !$isExpired && !$isUpcoming);
                        ?>
                            <tr>
                                <td>
                                    <span class="badge bg-dark-subtle text-dark border font-monospace fs-6 px-2 py-1">
                                        <?= htmlspecialchars($promo['promo_code']) ?>
                                    </span>
                                </td>
                                <td>
                                    <strong><?= htmlspecialchars($promo['promo_name']) ?></strong>
                                </td>
                                <td>
                                    <span class="fw-bold text-danger fs-6">
                                        -<?= (float)$promo['discount_percent'] ?>%
                                    </span>
                                </td>
                                <td>
                                    <?php if ((float)$promo['max_discount'] > 0): ?>
                                        <span class="text-secondary fw-semibold">
                                            <?= number_format((float)$promo['max_discount'], 0, ',', '.') ?>đ
                                        </span>
                                    <?php else: ?>
                                        <span class="text-muted small">Không giới hạn</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="small">
                                        <i class="bi bi-calendar-check text-success"></i> 
                                        <?= date('d/m/Y H:i', strtotime($promo['start_date'])) ?>
                                    </div>
                                    <div class="small text-muted">
                                        <i class="bi bi-calendar-x text-danger"></i> 
                                        <?= date('d/m/Y H:i', strtotime($promo['end_date'])) ?>
                                    </div>
                                </td>
                                <td>
                                    <?php if ((int)$promo['status'] === 0): ?>
                                        <span class="badge bg-secondary">Tạm khóa</span>
                                    <?php elseif ($isExpired): ?>
                                        <span class="badge bg-danger">Đã hết hạn</span>
                                    <?php elseif ($isUpcoming): ?>
                                        <span class="badge bg-warning text-dark">Chưa tới hạn</span>
                                    <?php else: ?>
                                        <span class="badge bg-success">Đang hiệu lực</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <a href="edit.php?code=<?= urlencode($promo['promo_code']) ?>" class="btn btn-sm btn-outline-warning me-1">
                                        <i class="bi bi-pencil-square"></i> Sửa
                                    </a>
                                    <a href="delete.php?code=<?= urlencode($promo['promo_code']) ?>" class="btn btn-sm btn-outline-danger" 
                                       onclick="return confirm('Bạn chắc chắn muốn xóa mã khuyến mãi <?= htmlspecialchars($promo['promo_code']) ?>?')">
                                        <i class="bi bi-trash"></i> Xóa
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