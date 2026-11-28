<?php
require_once '../../config/database.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// 1. Lấy thông tin phòng chiếu và kích thước Hàng x Cột hiện tại
$sqlRoom = "SELECT r.*, 
                   COUNT(DISTINCT s.seat_row) AS current_rows,
                   IFNULL(MAX(s.seat_number), 0) AS current_cols
            FROM rooms r
            LEFT JOIN seats s ON r.room_id = s.room_id
            WHERE r.room_id = ?
            GROUP BY r.room_id";
$stmt = $pdo->prepare($sqlRoom);
$stmt->execute([$id]);
$room = $stmt->fetch();

if (!$room) {
    header("Location: index.php");
    exit;
}

// 2. Lấy danh sách Cụm rạp và Loại màn hình để đổ vào menu chọn
$cinemas   = $pdo->query("SELECT * FROM cinemas ORDER BY cinema_id ASC")->fetchAll();
$roomTypes = $pdo->query("SELECT * FROM room_types ORDER BY room_type_id ASC")->fetchAll();

// Tự động lấy mã loại ghế thực tế trong bảng seat_types
$seatTypesRaw = $pdo->query("SELECT seat_type_id FROM seat_types")->fetchAll(PDO::FETCH_COLUMN);
$stdType   = $seatTypesRaw[0] ?? 'STANDARD';
$vipType   = $stdType;
$sweetType = $stdType;

foreach ($seatTypesRaw as $stId) {
    $upper = strtoupper(trim((string)$stId));
    if (in_array($upper, ['STANDARD', 'NORMAL', 'REGULAR', 'THUONG'])) {
        $stdType = $stId;
    } elseif ($upper === 'VIP') {
        $vipType = $stId;
    } elseif (in_array($upper, ['SWEETBOX', 'SOFA', 'COUPLE'])) {
        $sweetType = $stId;
    }
}

$error = '';

// 3. Xử lý khi nhấn "Cập Nhật Phòng Chiếu"
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $room_name    = trim($_POST['room_name']);
    $cinema_id    = $_POST['cinema_id'];
    $room_type_id = $_POST['room_type_id'];
    $status       = (int)$_POST['status']; // 1: Hoạt động, 0: Bảo trì
    $new_rows     = (int)$_POST['rows_count'];
    $new_cols     = (int)$_POST['cols_count'];
    $new_total    = $new_rows * $new_cols;

    $old_rows = (int)$room['current_rows'];
    $old_cols = (int)$room['current_cols'];

    try {
        $pdo->beginTransaction();

        // Kiểm tra xem người dùng có thay đổi kích thước Hàng x Cột không
        $isSizeChanged = ($new_rows !== $old_rows || $new_cols !== $old_cols);

        if ($isSizeChanged) {
            // Xóa sơ đồ ghế cũ của phòng để tạo lại theo số lượng mới
            $delSeats = $pdo->prepare("DELETE FROM seats WHERE room_id = ?");
            $delSeats->execute([$id]);

            // Sinh lại ma trận ghế mới theo Số Hàng x Số Cột mới
            $alphabet = range('A', 'Z');
            $insSeat = $pdo->prepare("INSERT INTO seats (room_id, seat_row, seat_number, seat_type_id, status) VALUES (?, ?, ?, ?, 1)");

            for ($r = 0; $r < $new_rows; $r++) {
                $rowLabel = $alphabet[$r];

                // Quy chuẩn phân loại ghế tự động theo hàng
                if ($r < 2) {
                    $typeId = $stdType; // 2 hàng đầu (A, B): Ghế Thường
                } elseif ($r === $new_rows - 1 && $new_rows >= 5) {
                    $typeId = $sweetType; // Hàng cuối: Ghế đôi Sweetbox
                } else {
                    $typeId = $vipType; // Các hàng trung tâm: Ghế VIP
                }

                for ($c = 1; $c <= $new_cols; $c++) {
                    $insSeat->execute([$id, $rowLabel, $c, $typeId]);
                }
            }
        }

        // Cập nhật thông tin phòng và trạng thái vào bảng rooms
        $updateSql = "UPDATE rooms SET 
                        cinema_id = ?, 
                        room_name = ?, 
                        room_type_id = ?, 
                        total_seats = ?, 
                        status = ? 
                      WHERE room_id = ?";
        $updateStmt = $pdo->prepare($updateSql);
        $updateStmt->execute([$cinema_id, $room_name, $room_type_id, $new_total, $status, $id]);

        $pdo->commit();
        header("Location: index.php?msg=updated");
        exit;

    } catch (PDOException $e) {
        $pdo->rollBack();
        if ($e->getCode() == '23000') {
            $error = "Không thể tạo lại số lượng ghế vì phòng này đang có vé đã đặt! Bạn vẫn có thể giữ nguyên số Hàng/Cột cũ để đổi trạng thái Bảo trì/Hoạt động.";
        } else {
            $error = "Lỗi cập nhật: " . $e->getMessage();
        }
    }
}

require_once '../includes/header.php';
?>

<div class="card shadow-sm border-0 col-lg-8 mx-auto">
    <div class="card-header bg-warning text-dark d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold">Chỉnh Sửa Phòng Chiếu #<?= $room['room_id'] ?></h5>
        <a href="index.php" class="btn btn-sm btn-outline-dark">Quay lại</a>
    </div>
    <div class="card-body">
        <?php if ($error): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form action="edit.php?id=<?= $room['room_id'] ?>" method="POST" class="row g-3">
            <div class="col-md-6">
                <label class="form-label fw-bold">Tên phòng chiếu:</label>
                <input type="text" name="room_name" class="form-control" value="<?= htmlspecialchars($room['room_name']) ?>" required>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-bold">Trạng thái hoạt động:</label>
                <select name="status" class="form-select fw-semibold">
                    <option value="1" <?= (int)$room['status'] === 1 ? 'selected' : '' ?>>🟢 Đang hoạt động</option>
                    <option value="0" <?= (int)$room['status'] === 0 ? 'selected' : '' ?>>🔴 Đang bảo trì (Tạm ngưng)</option>
                </select>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-bold">Thuộc Cụm Rạp:</label>
                <select name="cinema_id" class="form-select" required>
                    <?php foreach ($cinemas as $c): ?>
                        <option value="<?= $c['cinema_id'] ?>" <?= $room['cinema_id'] == $c['cinema_id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($c['cinema_name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-bold">Loại Màn Hình:</label>
                <select name="room_type_id" class="form-select" required>
                    <?php foreach ($roomTypes as $rt): ?>
                        <option value="<?= $rt['room_type_id'] ?>" <?= $room['room_type_id'] == $rt['room_type_id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($rt['type_name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-12 mt-4">
                <div class="p-3 border rounded bg-light">
                    <h6 class="fw-bold text-primary mb-2">
                        <i class="bi bi-grid-3x3-gap-fill me-1"></i> Tùy Chỉnh Quy Mô Sơ Đồ Ghế
                    </h6>
                    <p class="text-muted small mb-3">
                        Hiện tại phòng có <strong><?= (int)$room['current_rows'] ?> hàng &times; <?= (int)$room['current_cols'] ?> ghế</strong> (Tổng: <?= (int)$room['total_seats'] ?> ghế). 
                        Nếu bạn thay đổi số Hàng hoặc số Cột bên dưới, hệ thống sẽ tự động thiết lập lại sơ đồ ghế theo kích thước mới.
                    </p>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Số hàng ghế (Từ A &rarr; Z, tối đa 26):</label>
                            <input type="number" name="rows_count" id="rows_count" min="1" max="26" class="form-control" 
                                   value="<?= (int)$room['current_rows'] ?: 8 ?>" required oninput="calcTotal()">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Số ghế mỗi hàng (Cột):</label>
                            <input type="number" name="cols_count" id="cols_count" min="1" max="30" class="form-control" 
                                   value="<?= (int)$room['current_cols'] ?: 10 ?>" required oninput="calcTotal()">
                        </div>
                        <div class="col-12">
                            <span class="badge bg-primary fs-6" id="total_preview">
                                Tổng số ghế sau khi lưu: <?= ((int)$room['current_rows'] ?: 8) * ((int)$room['current_cols'] ?: 10) ?> ghế
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 text-end mt-4">
                <a href="index.php" class="btn btn-secondary me-2">Hủy</a>
                <button type="submit" class="btn btn-warning px-4 fw-bold">
                    <i class="bi bi-save me-1"></i> Cập Nhật Phòng Chiếu
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function calcTotal() {
    const r = parseInt(document.getElementById('rows_count').value) || 0;
    const c = parseInt(document.getElementById('cols_count').value) || 0;
    document.getElementById('total_preview').innerText = 'Tổng số ghế sau khi lưu: ' + (r * c) + ' ghế';
}
</script>

<?php require_once '../includes/footer.php'; ?>