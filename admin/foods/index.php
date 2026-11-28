<?php
require_once '../../config/database.php';
require_once '../includes/header.php';

// Truy vấn toàn bộ danh mục bắp nước & combo
$stmt = $pdo->query("SELECT * FROM foods ORDER BY product_id DESC");
$foods = $stmt->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-0">Quản Lý Bắp Nước & Combo</h3>
        <span class="text-muted small">Quản lý danh mục đồ ăn, nước uống và combo F&B bán kèm vé</span>
    </div>
    <a href="create.php" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Thêm Món Mới
    </a>
</div>

<?php if (isset($_GET['msg']) && $_GET['msg'] === 'created'): ?>
    <div class="alert alert-success">Thêm món mới thành công!</div>
<?php elseif (isset($_GET['msg']) && $_GET['msg'] === 'updated'): ?>
    <div class="alert alert-success">Cập nhật thông tin món thành công!</div>
<?php elseif (isset($_GET['msg']) && $_GET['msg'] === 'deleted'): ?>
    <div class="alert alert-success">Đã xóa món thành công!</div>
<?php elseif (isset($_GET['error']) && $_GET['error'] === 'in_use'): ?>
    <div class="alert alert-danger">Không thể xóa! Món này đã có trong đơn đặt hàng của khách. Hãy chuyển trạng thái sang "Ngưng bán".</div>
<?php endif; ?>

<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th style="width: 60px;">ID</th>
                        <th style="width: 100px;">Hình Ảnh</th>
                        <th>Tên Combo / Sản Phẩm</th>
                        <th>Mô Tả Chi Tiết</th>
                        <th>Đơn Giá</th>
                        <th>Trạng Thái</th>
                        <th class="text-center" style="width: 160px;">Thao Tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($foods)): ?>
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">
                                <i class="bi bi-cup-straw fs-2 d-block mb-2"></i>
                                Chưa có món bắp nước nào. Bấm "Thêm Món Mới" để tạo!
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($foods as $food): ?>
                            <tr>
                                <td><?= $food['product_id'] ?></td>
                                <td>
                                    <?php 
                                        $imgName = $food['image'] ?? '';
                                        $imgPath = '../../uploads/foods/' . $imgName;
                                        $imgSrc = (!empty($imgName) && file_exists($imgPath)) ? $imgPath : 'https://placehold.co/80x80?text=Food';
                                    ?>
                                    <img src="<?= $imgSrc ?>" alt="<?= htmlspecialchars($food['product_name']) ?>" class="rounded border shadow-sm" style="width: 70px; height: 70px; object-fit: cover;">
                                </td>
                                <td>
                                    <strong><?= htmlspecialchars($food['product_name']) ?></strong>
                                </td>
                                <td>
                                    <span class="text-muted small"><?= htmlspecialchars($food['description'] ?? 'Không có mô tả') ?></span>
                                </td>
                                <td>
                                    <span class="fw-bold text-success fs-6">
                                        <?= number_format((float)$food['price'], 0, ',', '.') ?>đ
                                    </span>
                                </td>
                                <td>
                                    <?php if ((int)$food['status'] === 1): ?>
                                        <span class="badge bg-success">Đang bán</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Ngưng bán</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <a href="edit.php?id=<?= $food['product_id'] ?>" class="btn btn-sm btn-outline-warning me-1">
                                        <i class="bi bi-pencil-square"></i> Sửa
                                    </a>
                                    <a href="delete.php?id=<?= $food['product_id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Bạn chắc chắn muốn xóa món này?')">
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