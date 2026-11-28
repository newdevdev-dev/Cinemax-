<?php
require_once '../../config/database.php';

// 1. Lấy ID phim từ URL và kiểm tra dữ liệu
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $pdo->prepare("SELECT * FROM movies WHERE movie_id = ?");
$stmt->execute([$id]);
$movie = $stmt->fetch();

if (!$movie) {
    header("Location: index.php");
    exit;
}

$error = '';

// 2. Xử lý khi nhấn nút "Cập Nhật Phim" (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title        = trim($_POST['title']);
    $director     = trim($_POST['director']);
    $cast         = trim($_POST['cast']);
    $duration     = (int)$_POST['duration'];
    $release_date = $_POST['release_date'];
    $age_limit    = $_POST['age_limit'];
    $trailer_url  = trim($_POST['trailer_url']);
    $status       = $_POST['status'];
    $description  = trim($_POST['description']);
    $poster_name  = $movie['poster_url']; // Giữ tên poster cũ mặc định

    // Xử lý khi người dùng tải lên ảnh mới
    if (isset($_FILES['poster']) && $_FILES['poster']['error'] === UPLOAD_ERR_OK) {
        $fileTmpPath   = $_FILES['poster']['tmp_name'];
        $fileName      = $_FILES['poster']['name'];
        $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];
        if (in_array($fileExtension, $allowedExtensions)) {
            $newFileName = time() . '_' . uniqid() . '.' . $fileExtension;
            $uploadFileDir = '../../uploads/movies/';

            if (!is_dir($uploadFileDir)) {
                mkdir($uploadFileDir, 0777, true);
            }

            if (move_uploaded_file($fileTmpPath, $uploadFileDir . $newFileName)) {
                // Xóa file ảnh cũ nếu tồn tại và khác ảnh mặc định
                if (!empty($poster_name) && $poster_name !== 'default_poster.jpg' && file_exists($uploadFileDir . $poster_name)) {
                    unlink($uploadFileDir . $poster_name);
                }
                $poster_name = $newFileName;
            }
        }
    }

    // 3. Cập nhật vào CSDL đúng 100% tên cột thực tế
    $sql = "UPDATE movies SET 
                title = ?, director = ?, cast = ?, duration = ?, 
                release_date = ?, age_limit = ?, trailer_url = ?, 
                status = ?, description = ?, poster_url = ? 
            WHERE movie_id = ?";
    $updateStmt = $pdo->prepare($sql);
    
    if ($updateStmt->execute([$title, $director, $cast, $duration, $release_date, $age_limit, $trailer_url, $status, $description, $poster_name, $id])) {
        header("Location: index.php?msg=updated");
        exit;
    } else {
        $error = "Cập nhật dữ liệu phim thất bại!";
    }
}

require_once '../includes/header.php';
?>

<div class="card shadow-sm border-0 col-lg-10 mx-auto">
    <div class="card-header bg-warning text-dark d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold">Chỉnh Sửa Thông Tin Phim #<?= $movie['movie_id'] ?></h5>
        <a href="index.php" class="btn btn-sm btn-outline-dark">Quay lại</a>
    </div>
    <div class="card-body">
        <?php if ($error): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form action="edit.php?id=<?= $movie['movie_id'] ?>" method="POST" enctype="multipart/form-data" class="row g-3">
            <div class="col-md-8">
                <label class="form-label fw-bold">Tên phim:</label>
                <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($movie['title'] ?? '') ?>" required>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold">Độ tuổi:</label>
                <select name="age_limit" class="form-select">
                    <option value="P" <?= ($movie['age_limit'] ?? '') === 'P' ? 'selected' : '' ?>>P (Phổ biến)</option>
                    <option value="K" <?= ($movie['age_limit'] ?? '') === 'K' ? 'selected' : '' ?>>K (Dưới 13 tuổi có kèm)</option>
                    <option value="T13" <?= ($movie['age_limit'] ?? '') === 'T13' ? 'selected' : '' ?>>T13 (Từ 13 tuổi)</option>
                    <option value="T16" <?= ($movie['age_limit'] ?? '') === 'T16' ? 'selected' : '' ?>>T16 (Từ 16 tuổi)</option>
                    <option value="T18" <?= ($movie['age_limit'] ?? '') === 'T18' ? 'selected' : '' ?>>T18 (Từ 18 tuổi)</option>
                </select>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-bold">Đạo diễn:</label>
                <input type="text" name="director" class="form-control" value="<?= htmlspecialchars($movie['director'] ?? '') ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-bold">Dàn diễn viên:</label>
                <input type="text" name="cast" class="form-control" value="<?= htmlspecialchars($movie['cast'] ?? '') ?>" required>
            </div>

            <div class="col-md-4">
                <label class="form-label fw-bold">Thời lượng (phút):</label>
                <input type="number" name="duration" min="1" class="form-control" value="<?= (int)($movie['duration'] ?? 0) ?>" required>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold">Ngày khởi chiếu:</label>
                <input type="date" name="release_date" class="form-control" value="<?= htmlspecialchars($movie['release_date'] ?? '') ?>" required>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold">Trạng thái:</label>
                <select name="status" class="form-select">
                    <?php $st = $movie['status'] ?? ''; ?>
                    <option value="Đang chiếu" <?= ($st === 'Đang chiếu' || $st === 'now_showing') ? 'selected' : '' ?>>Đang chiếu</option>
                    <option value="Sắp chiếu" <?= ($st === 'Sắp chiếu' || $st === 'coming_soon') ? 'selected' : '' ?>>Sắp chiếu</option>
                    <option value="Đã ngưng" <?= ($st === 'Đã ngưng' || $st === 'ended') ? 'selected' : '' ?>>Đã ngưng</option>
                </select>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-bold">Đổi ảnh Poster (nếu có):</label>
                <input type="file" name="poster" accept="image/*" class="form-control">
                <div class="form-text">Bỏ trống nếu muốn giữ nguyên poster hiện tại.</div>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-bold">Poster hiện tại:</label>
                <div class="d-flex align-items-center gap-3 p-2 border rounded bg-white">
                    <?php 
                        $posterPath = '../../uploads/movies/' . ($movie['poster_url'] ?? '');
                        $posterSrc = (!empty($movie['poster_url']) && file_exists($posterPath)) ? $posterPath : 'https://placehold.co/60x80?text=No+Img';
                    ?>
                    <img src="<?= $posterSrc ?>" alt="Poster" class="rounded border" style="width: 45px; height: 60px; object-fit: cover;">
                    <span class="text-muted small text-truncate"><?= htmlspecialchars($movie['poster_url'] ?? 'Chưa có ảnh') ?></span>
                </div>
            </div>

            <div class="col-12">
                <label class="form-label fw-bold">Link Trailer YouTube:</label>
                <input type="url" name="trailer_url" class="form-control" value="<?= htmlspecialchars($movie['trailer_url'] ?? '') ?>">
            </div>

            <div class="col-12">
                <label class="form-label fw-bold">Tóm tắt nội dung:</label>
                <textarea name="description" rows="3" class="form-control"><?= htmlspecialchars($movie['description'] ?? '') ?></textarea>
            </div>

            <div class="col-12 text-end mt-4">
                <a href="index.php" class="btn btn-secondary me-2">Hủy</a>
                <button type="submit" class="btn btn-warning px-4 fw-bold">
                    <i class="bi bi-save me-1"></i> Cập Nhật Phim
                </button>
            </div>
        </form>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>