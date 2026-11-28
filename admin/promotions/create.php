<?php
require_once '../../config/database.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $promo_code       = strtoupper(trim($_POST['promo_code'] ?? ''));
    $promo_name       = trim($_POST['promo_name'] ?? '');
    $discount_percent = (float)($_POST['discount_percent'] ?? 0);
    $max_discount     = (float)($_POST['max_discount'] ?? 0);
    $start_date       = trim($_POST['start_date'] ?? '');
    $end_date         = trim($_POST['end_date'] ?? '');
    $status           = isset($_POST['status']) ? (int)$_POST['status'] : 1;

    // Kiểm tra tính hợp lệ của dữ liệu đầu vào
    if (empty($promo_code) || empty($promo_name) || empty($start_date) || empty($end_date)) {
        $error = "Vui lòng nhập đầy đủ mã voucher, tên chương trình và thời gian áp dụng!";
    } elseif ($discount_percent <= 0 || $discount_percent > 100) {
        $error = "Tỷ lệ giảm giá phải nằm trong khoảng từ 1% đến 100%!";
    } elseif ($max_discount < 0) {
        $error = "Mức giảm tối đa không được là số âm!";
    } elseif (strtotime($end_date) <= strtotime($start_date)) {
        $error = "Thời điểm kết thúc phải lớn hơn thời điểm bắt đầu!";
    } else {
        // Kiểm tra xem mã code đã tồn tại trong CSDL chưa
        $stmtCheck = $pdo->prepare("SELECT COUNT(*) FROM promotions WHERE promo_code = ?");
        $stmtCheck->execute([$promo_code]);
        if ($stmtCheck->fetchColumn() > 0) {
            $error = "Mã khuyến mãi '{$promo_code}' đã tồn tại trên hệ thống. Vui lòng chọn mã khác!";
        } else {
            $sql = "INSERT INTO promotions (promo_code, promo_name, discount_percent, max_discount, start_date, end_date, status) 
                    VALUES (?, ?, ?, ?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$promo_code, $promo_name, $discount_percent, $max_discount, $start_date, $end_date, $status]);

            header("Location: index.php?msg=created");
            exit;
        }
    }
}

require_once '../includes/header.php';
?>

<div class="card shadow-sm border-0 col-lg-8 mx-auto">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0 fw-bold"><i class="bi bi-plus-circle"></i> Khởi Tạo Mã Khuyến Mãi / Voucher</h5>
    </div>
    <div class="card-body p-4">
        <?php if (!empty($error)): ?>
            <div class="alert alert-danger"><i class="bi bi-exclamation-triangle-fill me-2"></i><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form action="create.php" method="POST" class="row g-3">
            <div class="col-md-5">
                <label class="form-label fw-bold">Mã Voucher (Code):</label>
                <input type="text" name="promo_code" placeholder="Ví dụ: CINEMAX20" class="form-control text-uppercase font-monospace fw-bold" required value="<?= htmlspecialchars($_POST['promo_code'] ?? '') ?>">
                <div class="form-text small">Viết liền không dấu, hệ thống tự động chuyển chữ hoa.</div>
            </div>

            <div class="col-md-7">
                <label class="form-label fw-bold">Tên Chương Trình Khuyến Mãi:</label>
                <input type="text" name="promo_name" placeholder="Ví dụ: Giảm giá 20% Chào Hè 2026" class="form-control" required value="<?= htmlspecialchars($_POST['promo_name'] ?? '') ?>">
            </div>

            <div class="col-md-4">
                <label class="form-label fw-bold">Tỷ Lệ Giảm Giá (%):</label>
                <div class="input-group">
                    <input type="number" name="discount_percent" step="0.5" min="1" max="100" placeholder="20" class="form-control" required value="<?= htmlspecialchars($_POST['discount_percent'] ?? '') ?>">
                    <span class="input-group-text">%</span>
                </div>
            </div>

            <div class="col-md-4">
                <label class="form-label fw-bold">Giảm Tối Đa (VNĐ):</label>
                <div class="input-group">
                    <input type="number" name="max_discount" step="1000" min="0" placeholder="50000" class="form-control" value="<?= htmlspecialchars($_POST['max_discount'] ?? '0') ?>">
                    <span class="input-group-text">đ</span>
                </div>
                <div class="form-text small">Nhập 0 nếu không giới hạn số tiền giảm.</div>
            </div>

            <div class="col-md-4">
                <label class="form-label fw-bold">Trạng Thái:</label>
                <select name="status" class="form-select">
                    <option value="1">Kích hoạt hiệu lực</option>
                    <option value="0">Tạm khóa mã</option>
                </select>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-bold">Thời Gian Bắt Đầu:</label>
                <input type="datetime-local" name="start_date" class="form-control" required value="<?= htmlspecialchars($_POST['start_date'] ?? date('Y-m-d\TH:i')) ?>">
            </div>

            <div class="col-md-6">
                <label class="form-label fw-bold">Thời Gian Kết Thúc:</label>
                <input type="datetime-local" name="end_date" class="form-control" required value="<?= htmlspecialchars($_POST['end_date'] ?? date('Y-m-d\TH:i', strtotime('+30 days'))) ?>">
            </div>

            <div class="col-12 mt-4 text-end">
                <a href="index.php" class="btn btn-secondary me-2">Hủy Bỏ</a>
                <button type="submit" class="btn btn-primary px-4 fw-bold">
                    <i class="bi bi-check2-circle"></i> Lưu Mã Khuyến Mãi
                </button>
            </div>
        </form>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>