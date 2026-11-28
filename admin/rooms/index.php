<?php
require_once '../../config/database.php';
require_once '../includes/header.php';

$sql = "SELECT r.*, c.cinema_name, rt.type_name, 
               COUNT(s.seat_id) AS total_seats_created,
               COUNT(DISTINCT s.seat_row) AS count_rows,
               MAX(s.seat_number) AS count_cols
        FROM rooms r 
        LEFT JOIN cinemas c ON r.cinema_id = c.cinema_id
        LEFT JOIN room_types rt ON r.room_type_id = rt.room_type_id
        LEFT JOIN seats s ON r.room_id = s.room_id 
        GROUP BY r.room_id 
        ORDER BY r.room_id ASC";
$rooms = $pdo->query($sql)->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold">Quản Lý Phòng Chiếu & Sơ Đồ Ghế</h3>
    <a href="create.php" class="btn btn-primary"><i class="bi bi-plus-circle"></i> Thêm phòng chiếu mới</a>
</div>

<?php if (isset($_GET['msg']) && $_GET['msg'] === 'created'): ?>
    <div class="alert alert-success alert-dismissible fade show">
        Khởi tạo phòng chiếu và sơ đồ ghế thành công!
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php elseif (isset($_GET['msg']) && $_GET['msg'] === 'updated'): ?>
    <div class="alert alert-success alert-dismissible fade show">
        Cập nhật thông tin phòng chiếu và số lượng ghế thành công!
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php elseif (isset($_GET['msg']) && $_GET['msg'] === 'deleted'): ?>
    <div class="alert alert-success alert-dismissible fade show">
        Đã xóa phòng chiếu thành công!
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Cụm Rạp</th>
                        <th>Tên Phòng</th>
                        <th>Loại Màn Hình</th>
                        <th>Kích Thước Ma Trận</th>
                        <th>Số Ghế</th>
                        <th>Trạng Thái</th>
                        <th class="text-center">Thao Tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($rooms)): ?>
                        <tr><td colspan="8" class="text-center py-4">Chưa có phòng chiếu nào.</td></tr>
                    <?php else: ?>
                        <?php foreach ($rooms as $room): ?>
                            <tr>
                                <td><?= $room['room_id'] ?></td>
                                <td><span class="badge bg-secondary"><?= htmlspecialchars($room['cinema_name'] ?? 'CineMax') ?></span></td>
                                <td><strong><?= htmlspecialchars($room['room_name']) ?></strong></td>
                                <td><span class="badge bg-info text-dark"><?= htmlspecialchars($room['type_name'] ?? $room['room_type_id']) ?></span></td>
                                <td>
                                    <?php if ($room['total_seats_created'] > 0): ?>
                                        <?= $room['count_rows'] ?> Hàng &times; <?= $room['count_cols'] ?> Ghế
                                    <?php else: ?>
                                        <span class="text-muted small">Chưa tạo ghế</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge bg-primary">
                                        <?= $room['total_seats_created'] ?> / <?= $room['total_seats'] ?> ghế
                                    </span>
                                </td>
                                <td>
                                    <?php if ((int)$room['status'] === 1): ?>
                                        <span class="badge bg-success">Hoạt động</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger">Bảo trì</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <a href="seats.php?room_id=<?= $room['room_id'] ?>" class="btn btn-sm btn-outline-primary me-1">
                                        <i class="bi bi-grid-3x3"></i> Sơ Đồ
                                    </a>
                                    <a href="edit.php?id=<?= $room['room_id'] ?>" class="btn btn-sm btn-outline-warning me-1">
                                        <i class="bi bi-pencil-square"></i> Sửa
                                    </a>
                                    <a href="delete.php?id=<?= $room['room_id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Bạn chắc chắn muốn xóa phòng này?')">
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