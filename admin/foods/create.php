<?php
require_once '../../config/database.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_name = trim($_POST['product_name']);
    $price        = (float)$_POST['price'];
    $description  = trim($_POST['description']);
    $status       = (int)$_POST['status'];

    if (empty($product_name) || $price <= 0) {
        $error = "Vui lòng nhập tên sản phẩm và mức giá hợp lệ!";
    } else {
        $imageName = null;

        // Xử lý upload ảnh vào thư mục uploads/foods/
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $allowedExts = ['jpg', 'jpeg', 'png', 'webp'];
            $fileExt = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));

            if (in_array($fileExt, $allowedExts)) {
                $uploadDir = '../../uploads/foods/';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }

                $imageName = time() . '_' . uniqid() . '.' . $fileExt;
                move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $imageName);
            } else {
                $error = "Chỉ chấp nhận file ảnh định dạng JPG, JPEG, PNG, WEBP!";
            }
        }

        if (empty($error)) {
            $sql = "INSERT INTO foods (product_name, description, image, price, status) VALUES (?, ?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$product_name, $description, $imageName, $price, $status]);

            header("Location: index.php?msg=created");
            exit;
        }
    }
}

require_once '../includes/header.php';
?>

<div class="card shadow-sm border-0 col-lg-7 mx-auto">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0 fw-bold"><i class="bi bi-plus-circle"></i> Thêm Món Bắp Nước / Combo Mới</h5>
    </div>
    <div class="card-body p-4">
        <?php if ($error): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form action="create.php" method="POST" enctype="multipart/form-data" class="row g-3">
            <div class="col-md-8">
                <label class="form-label fw-bold">Tên Combo / Món:</label>
                <input type="text" name="product_name" placeholder="Ví dụ: Combo Solo Bắp Phô Mai" class="form-control" required value="<?= htmlspecialchars($_POST['product_name'] ?? '') ?>">
            </div>

            <div class="col-md-4">
                <label class="form-label fw-bold">Đơn Giá (VNĐ):</label>
                <input type="number" name="price" step="1000" min="5000" placeholder="85000" class="form-control" required value="<?= htmlspecialchars($_POST['price'] ?? '') ?>">
            </div>

            <div class="col-md-12">
                <label class="form-label fw-bold">Mô Tả Sản Phẩm:</label>
                <input type="text" name="description" placeholder="Ví dụ: 1 bắp ngọt lớn + 1 nước ngọt 32oz" class="form-control" value="<?= htmlspecialchars($_POST['description'] ?? '') ?>">
            </div>

            <div class="col-md-8">
                <label class="form-label fw-bold">Hình Ảnh Sản Phẩm:</label>
                <input type="file" name="image" class="form-control" accept="image/*">
                <div class="form-text small">Định dạng hỗ trợ: JPG, PNG, WEBP. Dung lượng tối ưu < 2MB.</div>
            </div>

            <div class="col-md-4">
                <label class="form-label fw-bold">Trạng Thái:</label>
                <select name="status" class="form-select">
                    <option value="1">Đang kinh doanh</option>
                    <option value="0">Tạm ngưng bán</option>
                </select>
            </div>

            <div class="col-12 mt-4 text-end">
                <a href="index.php" class="btn btn-secondary me-2">Hủy Bỏ</a>
                <button type="submit" class="btn btn-primary px-4 fw-bold">
                    <i class="bi bi-check2-circle"></i> Lưu Món Mới
                </button>
            </div>
        </form>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>