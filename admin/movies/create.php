<?php
require_once '../../config/database.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title        = trim($_POST['title']);
    $duration     = (int)$_POST['duration'];
    $director     = trim($_POST['director']);
    $cast         = trim($_POST['cast']);
    $age_limit    = $_POST['age_limit'];
    $release_date = $_POST['release_date'];
    $trailer_url  = trim($_POST['trailer_url']);
    $description  = trim($_POST['description']);
    $status       = $_POST['status'];

    // Xử lý upload ảnh
    $poster_name = 'default_poster.jpg';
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
                $poster_name = $newFileName;
            }
        }
    }

    // Thứ tự 10 cột khớp 1-1 với 10 biến trong execute()
    $sql = "INSERT INTO movies (title, duration, director, cast, age_limit, release_date, trailer_url, poster_url, description, status) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    
    if ($stmt->execute([
        $title,        // 1. title
        $duration,     // 2. duration
        $director,     // 3. director
        $cast,         // 4. cast
        $age_limit,    // 5. age_limit
        $release_date, // 6. release_date
        $trailer_url,  // 7. trailer_url
        $poster_name,  // 8. poster_url
        $description,  // 9. description
        $status        // 10. status
    ])) {
        header("Location: index.php?msg=created");
        exit;
    } else {
        $error = "Thêm phim thất bại, vui lòng kiểm tra lại!";
    }
}

require_once '../includes/header.php';
?>

<div class="card shadow-sm border-0 col-lg-8 mx-auto">
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold">Thêm Phim Mới</h5>
        <a href="index.php" class="btn btn-sm btn-outline-light">Quay lại</a>
    </div>
    <div class="card-body">
        <?php if ($error): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form action="create.php" method="POST" enctype="multipart/form-data" class="row g-3">
            <div class="col-md-8">
                <label class="form-label fw-bold">Tên phim:</label>
                <input type="text" name="title" class="form-control" placeholder="Nhập tên phim..." required>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold">Độ tuổi:</label>
                <select name="age_limit" class="form-select">
                    <option value="P">P (Mọi lứa tuổi)</option>
                    <option value="K">K (Dưới 13 tuổi có kèm người lớn)</option>
                    <option value="T13">T13 (Từ 13 tuổi)</option>
                    <option value="T16">T16 (Từ 16 tuổi)</option>
                    <option value="T18">T18 (Từ 18 tuổi)</option>
                </select>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-bold">Đạo diễn:</label>
                <input type="text" name="director" placeholder="Ví dụ: Lý Hải, Trấn Thành..." class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-bold">Dàn diễn viên:</label>
                <input type="text" name="cast" placeholder="Ví dụ: Tuấn Trần, Phương Anh Đào..." class="form-control" required>
            </div>

            <div class="col-md-4">
                <label class="form-label fw-bold">Thời lượng (phút):</label>
                <input type="number" name="duration" min="1" placeholder="Ví dụ: 120" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold">Ngày khởi chiếu:</label>
                <input type="date" name="release_date" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold">Trạng thái:</label>
                <select name="status" class="form-select">
                    <option value="Đang chiếu">Đang chiếu</option>
                    <option value="Sắp chiếu">Sắp chiếu</option>
                    <option value="Đã ngưng">Đã ngưng</option>
                </select>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-bold">Ảnh Poster:</label>
                <input type="file" name="poster" accept="image/*" class="form-control" required>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-bold">Link Trailer YouTube:</label>
                <input type="url" name="trailer_url" placeholder="https://www.youtube.com/watch?v=..." class="form-control">
            </div>

            <div class="col-12">
                <label class="form-label fw-bold">Tóm tắt nội dung:</label>
                <textarea name="description" rows="3" class="form-control"></textarea>
            </div>

            <div class="col-12 text-end">
                <a href="index.php" class="btn btn-secondary">Hủy bỏ</a>
                <button type="submit" class="btn btn-primary px-4 fw-bold">Lưu Phim</button>
            </div>
        </form>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>