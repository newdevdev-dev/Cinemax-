<?php
require_once '../../config/database.php';
require_once '../includes/header.php';

// Mặc định lấy ngày hiện tại nếu chưa chọn ngày lọc
$filterDate = $_GET['date'] ?? date('Y-m-d');

// Truy vấn JOIN 4 bảng: showtimes, movies, rooms, cinemas, room_types
$sql = "SELECT st.*, 
               m.title AS movie_title, m.duration, m.poster_url, m.age_limit,
               r.room_name,
               c.cinema_name,
               rt.type_name
        FROM showtimes st
        JOIN movies m ON st.movie_id = m.movie_id
        JOIN rooms r ON st.room_id = r.room_id
        JOIN cinemas c ON r.cinema_id = c.cinema_id
        LEFT JOIN room_types rt ON r.room_type_id = rt.room_type_id
        WHERE st.show_date = ?
        ORDER BY st.start_time ASC";

$stmt = $pdo->prepare($sql);
$stmt->execute([$filterDate]);
$showtimes = $stmt->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h3 class="fw-bold mb-0">Quản Lý Lịch Chiếu Phim</h3>
        <span class="text-muted small">Điều phối và sắp xếp suất chiếu theo từng phòng và khung giờ</span>
    </div>
    <a href="create.php" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Thêm Suất Chiếu Mới
    </a>
</div>

<?php if (isset($_GET['msg']) && $_GET['msg'] === 'created'): ?>
    <div class="alert alert-success">Đã tạo suất chiếu mới thành công!</div>
<?php elseif (isset($_GET['msg']) && $_GET['msg'] === 'deleted'): ?>
    <div class="alert alert-success">Đã xóa suất chiếu thành công!</div>
<?php elseif (isset($_GET['error']) && $_GET['error'] === 'has_tickets'): ?>
    <div class="alert alert-danger">Không thể xóa! Suất chiếu này đã có khách đặt vé.</div>
<?php endif; ?>

<!-- Bộ lọc theo ngày chiếu -->
<div class="card p-3 mb-4 shadow-sm border-0">
    <form method="GET" action="index.php" class="row align-items-center g-3">
        <div class="col-auto">
            <label class="col-form-label fw-bold"><i class="bi bi-funnel"></i> Chọn Ngày Chiếu:</label>
        </div>
        <div class="col-auto">
            <input type="date" name="date" class="form-control" value="<?= htmlspecialchars($filterDate) ?>" onchange="this.form.submit()">
        </div>
        <div class="col-auto">
            <a href="index.php?date=<?= date('Y-m-d') ?>" class="btn btn-outline-secondary">Hôm Nay</a>
        </div>
        <div class="col-auto text-muted small">
            (Có <strong><?= count($showtimes) ?></strong> suất chiếu trong ngày <?= date('d/m/Y', strtotime($filterDate)) ?>)
        </div>
    </form>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Poster</th>
                        <th>Tên Phim</th>
                        <th>Cụm Rạp & Phòng Chiếu</th>
                        <th>Khung Giờ Chiếu</th>
                        <th>Giá Vé Cơ Bản</th>
                        <th>Trạng Thái</th>
                        <th class="text-center">Thao Tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($showtimes)): ?>
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">
                                <i class="bi bi-calendar-x fs-2 d-block mb-2"></i>
                                Không có suất chiếu nào trong ngày <?= date('d/m/Y', strtotime($filterDate)) ?>.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($showtimes as $st): ?>
                            <tr>
                                <td><?= $st['showtime_id'] ?></td>
                                <td>
                                    <?php 
                                        $posterFile = $st['poster_url'] ?? '';
                                        $posterPath = '../../uploads/movies/' . $posterFile;
                                        $posterSrc = (!empty($posterFile) && file_exists($posterPath)) ? $posterPath : 'https://placehold.co/45x60?text=No+Img';
                                    ?>
                                    <img src="<?= $posterSrc ?>" alt="Poster" class="rounded border shadow-sm" style="width: 45px; height: 60px; object-fit: cover;">
                                </td>
                                <td>
                                    <strong><?= htmlspecialchars($st['movie_title']) ?></strong>
                                    <div class="small text-muted">
                                        <?= $st['duration'] ?> phút | <span class="badge bg-secondary"><?= htmlspecialchars($st['age_limit']) ?></span>
                                    </div>
                                </td>
                                <td>
                                    <div><strong><?= htmlspecialchars($st['cinema_name']) ?></strong></div>
                                    <span class="badge bg-info text-dark"><?= htmlspecialchars($st['room_name']) ?></span>
                                    <small class="text-muted">(<?= htmlspecialchars($st['type_name'] ?? '2D') ?>)</small>
                                </td>
                                <td>
                                    <span class="badge bg-primary fs-6">
                                        <?= substr($st['start_time'], 0, 5) ?>
                                    </span>
                                    &rarr;
                                    <span class="badge bg-light text-dark border">
                                        <?= substr($st['end_time'], 0, 5) ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="fw-bold text-success">
                                        <?= number_format((float)$st['base_price'], 0, ',', '.') ?>đ
                                    </span>
                                </td>
                                <td>
                                    <?php 
                                        $nowDateTime = date('Y-m-d H:i:s');
                                        $startDateTime = $st['show_date'] . ' ' . $st['start_time'];
                                        $endDateTime = $st['show_date'] . ' ' . $st['end_time'];

                                        if ($endDateTime < $nowDateTime) {
                                            echo '<span class="badge bg-secondary">Đã chiếu</span>';
                                        } elseif ($startDateTime <= $nowDateTime && $endDateTime >= $nowDateTime) {
                                            echo '<span class="badge bg-success">Đang chiếu</span>';
                                        } else {
                                            echo '<span class="badge bg-warning text-dark">Sắp chiếu</span>';
                                        }
                                    ?>
                                </td>
                                <td class="text-center">
                                    <a href="delete.php?id=<?= $st['showtime_id'] ?>&date=<?= $filterDate ?>" 
                                       class="btn btn-sm btn-outline-danger" 
                                       onclick="return confirm('Bạn có chắc chắn muốn hủy suất chiếu này?')">
                                        <i class="bi bi-trash"></i> Hủy Suất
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