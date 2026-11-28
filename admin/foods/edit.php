<?php
require_once '../../config/database.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = $pdo->prepare("SELECT * FROM foods WHERE product_id = ?");
$stmt->execute([$id]);
$food = $stmt->fetch();

if (!$food) {
    header("Location: index.php");
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_name = trim($_POST['product_name']);
    $price        = (float)$_POST['price'];
    $description  = trim($_POST['description']);
    $status       = (int)$_POST['status'];
    $imageName    = $food['image']; // Giữ ảnh cũ mặc định

    if (empty($product_name) || $price <= 0) {
        $error = "Vui lòng nhập tên món và giá tiền hợp lệ!";
    } else {
        // Nếu có tải ảnh mới lên
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $allowedExts = ['jpg', 'jpeg', 'png', 'webp'];
            $fileExt = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));

            if (in_array($fileExt, $allowedExts)) {
                $uploadDir = '../../uploads/foods/';
                $newImageName = time() . '_' . uniqid() . '.' . $fileExt;

                if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $newImageName)) {
                    // Xóa file ảnh cũ khỏi server nếu có
                    if (!empty($imageName) && file_exists($uploadDir . $imageName)) {
                        unlink($uploadDir . $imageName);
                    }
                    $imageName = $newImageName;
                }
            } else {
                $error = "Định dạng file không hỗ trợ!";
            }
        }

        if (empty($error)) {
            $sql = "UPDATE foods SET product_name = ?, price = ?, description = ?, image = ?, status = ? WHERE product_id = ?";
            $stmtUpdate = $pdo->prepare($sql);
            $stmtUpdate->execute([$product_name, $price, $description, $imageName, $status, $id]);

            header("Location: index.php?msg=updated");
            exit;
        }
    }
}

require_once '../includes/header.php';
?>

<div class="card shadow-sm border-0 col-lg-7 mx-auto">
    <div class="card-header bg-warning text-dark">
        <h5 class="mb-0 fw-bold"><i class="bi bi-pencil-square"></i> Cập Nhật Món Bắp Nước / Combo</h5>
    </div>
    <div class="card-body p-4">
        <?php if ($error): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form action="edit.php?id=<?= $id ?>" method="POST" enctype="multipart/form-data" class="row g-3">
            <div class="col-md-8">
                <label class="form-label fw-bold">Tên Combo / Món:</label>
                <input type="text" name="product_name" class="form-control" required value="<?= htmlspecialchars($food['product_name']) ?>">
            </div>

            <div class="col-md-4">
                <label class="form-label fw-bold">Đơn Giá (VNĐ):</label>
                <input type="number" name="price" step="1000" min="5000" class="form-control" required value="<?= (float)$food['price'] ?>">
            </div>

            <div class="col-md-12">
                <label class="form-label fw-bold">Mô Tả Sản Phẩm:</label>
                <input type="text" name="description" class="form-control" value="<?= htmlspecialchars($food['description'] ?? '') ?>">
            </div>

            <div class="col-md-8">
                <label class="form-label fw-bold">Đổi Hình Ảnh (Để trống nếu giữ nguyên):</label>
                <input type="file" name="image" class="form-control" accept="image/*">
            </div>

            <div class="col-md-4">
                <label class="form-label fw-bold">Trạng Thái:</label>
                <select name="status" class="form-select">
                    <option value="1" <?= (int)$food['status'] === 1 ? 'selected' : '' ?>>Đang kinh doanh</option>
                    <option value="0" <?= (int)$food['status'] === 0 ? 'selected' : '' ?>>Tạm ngưng bán</option>
                </select>
            </div>

            <?php if (!empty($food['image']) && file_exists('../../uploads/foods/' . $food['image'])): ?>
                <div class="col-12 mt-2">
                    <label class="form-label fw-bold d-block">Ảnh hiện tại:</label>
                    <img src="../../uploads/foods/<?= $food['image'] ?>" alt="Preview" class="rounded border p-1" style="width: 100px; height: 100px; object-fit: cover;">
                </div>
            <?php endif; ?>

            <div class="col-12 mt-4 text-end">
                <a href="index.php" class="btn btn-secondary me-2">Quay Lại</a>
                <button type="submit" class="btn btn-warning px-4 fw-bold">
                    <i class="bi bi-save"></i> Cập Nhật Thông Tin
                </button>
            </div>
        </form>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>