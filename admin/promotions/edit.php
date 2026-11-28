<?php
// Bật hiển thị lỗi trực tiếp để không bao giờ bị trắng màn hình
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once '../../config/database.php';

$code = trim($_GET['code'] ?? '');

if (empty($code)) {
    header("Location: index.php");
    exit;
}

// Lấy thông tin mã khuyến mãi theo khóa chính promo_code
$stmt = $pdo->prepare("SELECT * FROM promotions WHERE promo_code = ?");
$stmt->execute([$code]);
$promo = $stmt->fetch();

if (!$promo) {
    header("Location: index.php");
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $promo_name       = trim($_POST['promo_name'] ?? '');
    $discount_percent = (float)($_POST['discount_percent'] ?? 0);
    $max_discount     = (float)($_POST['max_discount'] ?? 0);
    $start_date       = trim($_POST['start_date'] ?? '');
    $end_date         = trim($_POST['end_date'] ?? '');
    $status           = isset($_POST['status']) ? (int)$_POST['status'] : 1;

    if (empty($promo_name) || empty($start_date) || empty($end_date)) {
        $error = "Vui lòng nhập đầy đủ tên chương trình và thời gian áp dụng!";
    } elseif ($discount_percent <= 0 || $discount_percent > 100) {
        $error = "Tỷ lệ giảm giá phải nằm trong khoảng từ 1% đến 100%!";
    } elseif ($max_discount < 0) {
        $error = "Mức giảm tối đa không được là số âm!";
    } elseif (strtotime($end_date) <= strtotime($start_date)) {
        $error = "Thời điểm kết thúc phải lớn hơn thời điểm bắt đầu!";
    } else {
        $sql = "UPDATE promotions 
                SET promo_name = ?, discount_percent = ?, max_discount = ?, start_date = ?, end_date = ?, status = ? 
                WHERE promo_code = ?";
        $stmtUpdate = $pdo->prepare($sql);
        $stmtUpdate->execute([$promo_name, $discount_percent, $max_discount, $start_date, $end_date, $status, $code]);

        header("Location: index.php?msg=updated");
        exit;
    }
}

require_once '../includes/header.php';
?>

<div class="card shadow-sm border-0 col-lg-8 mx-auto">
    <div class="card-header bg-warning text-dark">
        <h5 class="mb-0 fw-bold"><i class="bi bi-pencil-square"></i> Cập Nhật Mã Khuyến Mãi: <?= htmlspecialchars($promo['promo_code']) ?></h5>
    </div>
    <div class="card-body p-4">
        <?php if (!empty($error)): ?>
            <div class="alert alert-danger"><i class="bi bi-exclamation-triangle-fill me-2"></i><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form action="edit.php?code=<?= urlencode($code) ?>" method="POST" class="row g-3">
            <div class="col-md-5">
                <label class="form-label fw-bold">Mã Voucher (Khóa chính):</label>
                <input type="text" class="form-control font-monospace fw-bold bg-light" value="<?= htmlspecialchars($promo['promo_code']) ?>" readonly>
                <div class="form-text small">Mã voucher cố định, không thay đổi sau khi phát hành.</div>
            </div>

            <div class="col-md-7">
                <label class="form-label fw-bold">Tên Chương Trình Khuyến Mãi:</label>
                <input type="text" name="promo_name" class="form-control" required value="<?= htmlspecialchars($promo['promo_name']) ?>">
            </div>

            <div class="col-md-4">
                <label class="form-label fw-bold">Tỷ Lệ Giảm Giá (%):</label>
                <div class="input-group">
                    <input type="number" name="discount_percent" step="0.5" min="1" max="100" class="form-control" required value="<?= (float)$promo['discount_percent'] ?>">
                    <span class="input-group-text">%</span>
                </div>
            </div>

            <div class="col-md-4">
                <label class="form-label fw-bold">Giảm Tối Đa (VNĐ):</label>
                <div class="input-group">
                    <input type="number" name="max_discount" step="1000" min="0" class="form-control" value="<?= (float)$promo['max_discount'] ?>">
                    <span class="input-group-text">đ</span>
                </div>
            </div>

            <div class="col-md-4">
                <label class="form-label fw-bold">Trạng Thái:</label>
                <select name="status" class="form-select">
                    <option value="1" <?= (int)$promo['status'] === 1 ? 'selected' : '' ?>>Kích hoạt hiệu lực</option>
                    <option value="0" <?= (int)$promo['status'] === 0 ? 'selected' : '' ?>>Tạm khóa mã</option>
                </select>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-bold">Thời Gian Bắt Đầu:</label>
                <input type="datetime-local" name="start_date" class="form-control" required value="<?= date('Y-m-d\TH:i', strtotime($promo['start_date'])) ?>">
            </div>

            <div class="col-md-6">
                <label class="form-label fw-bold">Thời Gian Kết Thúc:</label>
                <input type="datetime-local" name="end_date" class="form-control" required value="<?= date('Y-m-d\TH:i', strtotime($promo['end_date'])) ?>">
            </div>

            <div class="col-12 mt-4 text-end">
                <a href="index.php" class="btn btn-secondary me-2">Quay Lại</a>
                <button type="submit" class="btn btn-warning px-4 fw-bold">
                    <i class="bi bi-save"></i> Cập Nhật Thay Đổi
                </button>
            </div>
        </form>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>