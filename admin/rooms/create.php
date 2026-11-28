<?php
require_once '../../config/database.php';

// 1. Lấy danh sách rạp chiếu
$cinemas = $pdo->query("SELECT cinema_id, cinema_name FROM cinemas ORDER BY cinema_id ASC")->fetchAll();

// 2. Lấy danh sách loại phòng chiếu (màn hình)
$roomTypes = $pdo->query("SELECT room_type_id, type_name FROM room_types ORDER BY room_type_id ASC")->fetchAll();

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cinema_id    = (int)$_POST['cinema_id'];
    $room_name    = trim($_POST['room_name']);
    $room_type_id = $_POST['room_type_id'];
    $total_rows   = (int)$_POST['total_rows'];
    $total_cols   = (int)$_POST['total_cols'];
    $status       = (int)$_POST['status'];
    $total_seats  = $total_rows * $total_cols;

    if (empty($room_name) || $total_rows <= 0 || $total_cols <= 0) {
        $error = "Vui lòng nhập đầy đủ thông tin số hàng và số ghế!";
    } elseif ($total_rows > 26) {
        $error = "Hệ thống hỗ trợ tối đa 26 hàng ghế (A đến Z)!";
    } else {
        try {
            $pdo->beginTransaction();

            // 1. Thêm phòng chiếu vào bảng rooms
            $sqlRoom = "INSERT INTO rooms (cinema_id, room_type_id, room_name, total_seats, status) 
                        VALUES (?, ?, ?, ?, ?)";
            $stmt = $pdo->prepare($sqlRoom);
            $stmt->execute([$cinema_id, $room_type_id, $room_name, $total_seats, $status]);
            $room_id = $pdo->lastInsertId();

            // 2. Tự động khởi tạo danh sách ghế vào bảng seats
            $sqlSeat = "INSERT INTO seats (room_id, seat_type_id, seat_row, seat_number, status) 
                        VALUES (?, ?, ?, ?, 1)";
            $stmtSeat = $pdo->prepare($sqlSeat);

            $alphabet = range('A', 'Z');

            for ($r = 0; $r < $total_rows; $r++) {
                $rowLabel = $alphabet[$r];

                // Phân loại ghế chuẩn theo dữ liệu seat_types:
                // - Hàng cuối cùng: SWEETBOX (Ghế đôi)
                // - Hàng giữa (từ hàng thứ 3 trở đi): VIP
                // - Các hàng đầu: STANDARD (Ghế thường)
                $seatType = 'STANDARD';
                if ($r === $total_rows - 1) {
                    $seatType = 'SWEETBOX';
                } elseif ($r >= 2 && $r < $total_rows - 1) {
                    $seatType = 'VIP';
                }

                for ($c = 1; $c <= $total_cols; $c++) {
                    $stmtSeat->execute([$room_id, $seatType, $rowLabel, $c]);
                }
            }

            $pdo->commit();
            header("Location: index.php?msg=created");
            exit;
        } catch (Exception $e) {
            $pdo->rollBack();
            $error = "Lỗi khi tạo phòng chiếu: " . $e->getMessage();
        }
    }
}

require_once '../includes/header.php';
?>

<div class="card shadow-sm border-0 col-lg-8 mx-auto">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0 fw-bold"><i class="bi bi-plus-circle"></i> Khởi Tạo Phòng Chiếu & Sơ Đồ Ghế</h5>
    </div>
    <div class="card-body p-4">
        <?php if ($error): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form action="create.php" method="POST" class="row g-3">
            <div class="col-md-6">
                <label class="form-label fw-bold">Thuộc Cụm Rạp:</label>
                <select name="cinema_id" class="form-select" required>
                    <?php foreach ($cinemas as $c): ?>
                        <option value="<?= $c['cinema_id'] ?>">
                            <?= htmlspecialchars($c['cinema_name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-bold">Tên phòng chiếu:</label>
                <input type="text" name="room_name" placeholder="Ví dụ: Cinema 01" class="form-control" required>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-bold">Định dạng màn hình:</label>
                <select name="room_type_id" class="form-select" required>
                    <?php foreach ($roomTypes as $rt): ?>
                        <option value="<?= htmlspecialchars($rt['room_type_id']) ?>">
                            <?= htmlspecialchars($rt['type_name'] ?? $rt['room_type_id']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-bold">Trạng thái phòng:</label>
                <select name="status" class="form-select">
                    <option value="1">Đang hoạt động</option>
                    <option value="0">Đang bảo trì</option>
                </select>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-bold">Số hàng ghế (Rows):</label>
                <input type="number" name="total_rows" min="1" max="15" value="6" class="form-control" required>
                <div class="form-text">Ví dụ 6 hàng ứng với các ký hiệu A, B, C, D, E, F.</div>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-bold">Số ghế mỗi hàng (Cols):</label>
                <input type="number" name="total_cols" min="1" max="20" value="8" class="form-control" required>
                <div class="form-text">Ví dụ 8 ghế ứng với các số từ 1 đến 8.</div>
            </div>

            <div class="col-12 mt-4 text-end">
                <a href="index.php" class="btn btn-secondary me-2">Hủy Bỏ</a>
                <button type="submit" class="btn btn-primary px-4 fw-bold">
                    <i class="bi bi-check2-circle"></i> Khởi Tạo Phòng & Tạo Ghế
                </button>
            </div>
        </form>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>