<?php
require_once '../../config/database.php';

// Truy vấn danh sách phim mới nhất
$stmt = $pdo->query("SELECT * FROM movies ORDER BY movie_id DESC");
$movies = $stmt->fetchAll();

require_once '../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold">Danh Sách Phim</h3>
    <a href="create.php" class="btn btn-primary"><i class="bi bi-plus-circle"></i> Thêm phim mới</a>
</div>

<?php if (isset($_GET['msg']) && $_GET['msg'] === 'deleted'): ?>
    <div class="alert alert-success">Đã xóa phim thành công!</div>
<?php elseif (isset($_GET['msg']) && $_GET['msg'] === 'created'): ?>
    <div class="alert alert-success">Thêm phim mới thành công!</div>
<?php elseif (isset($_GET['msg']) && $_GET['msg'] === 'updated'): ?>
    <div class="alert alert-success">Cập nhật phim thành công!</div>
<?php endif; ?>

<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-striped align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Poster</th>
                        <th>Tên phim</th>
                        <th>Đạo diễn / Diễn viên</th>
                        <th>Thời lượng</th>
                        <th>Độ tuổi</th>
                        <th>Trạng thái</th>
                        <th class="text-center">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($movies)): ?>
                        <tr><td colspan="8" class="text-center py-4">Chưa có dữ liệu phim nào.</td></tr>
                    <?php else: ?>
                        <?php foreach ($movies as $movie): ?>
                            <tr>
                                <td><?= $movie['movie_id'] ?></td>
                                <td>
                                    <?php 
                                        $posterFile = $movie['poster_url'] ?? '';
                                        $posterPath = '../../uploads/movies/' . $posterFile;
                                        $posterSrc = (!empty($posterFile) && file_exists($posterPath)) ? $posterPath : 'https://placehold.co/60x80?text=No+Img';
                                    ?>
                                    <img src="<?= $posterSrc ?>" alt="Poster" class="rounded border shadow-sm" style="width: 55px; height: 75px; object-fit: cover;">
                                </td>
                                <td>
                                    <strong><?= htmlspecialchars($movie['title']) ?></strong>
                                    <?php if (!empty($movie['release_date'])): ?>
                                        <div class="text-muted small">Khởi chiếu: <?= date('d/m/Y', strtotime($movie['release_date'])) ?></div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="small"><strong>ĐD:</strong> <?= htmlspecialchars($movie['director'] ?? 'Chưa rõ') ?></div>
                                    <div class="text-muted small text-truncate" style="max-width: 200px;"><strong>DV:</strong> <?= htmlspecialchars($movie['cast'] ?? 'Chưa rõ') ?></div>
                                </td>
                                <td><?= $movie['duration'] ?> phút</td>
                                <td><span class="badge bg-secondary"><?= htmlspecialchars($movie['age_limit']) ?></span></td>
                                <td>
                                    <?php 
                                        $st = trim($movie['status'] ?? '');
                                        if ($st === 'Dang chiếu' || $st === 'Đang chiếu' || $st === 'now_showing'): 
                                    ?>
                                        <span class="badge bg-success">Đang chiếu</span>
                                    <?php elseif ($st === 'Sắp chiếu' || $st === 'coming_soon'): ?>
                                        <span class="badge bg-warning text-dark">Sắp chiếu</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger"><?= htmlspecialchars($st ?: 'Đã ngưng') ?></span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <a href="edit.php?id=<?= $movie['movie_id'] ?>" class="btn btn-sm btn-outline-warning me-1">
                                        <i class="bi bi-pencil-square"></i> Sửa
                                    </a>
                                    <a href="delete.php?id=<?= $movie['movie_id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Bạn có chắc chắn muốn xóa phim này không?')">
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