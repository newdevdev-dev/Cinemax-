<?php
require_once '../../config/database.php';

$room_id = isset($_GET['room_id']) ? (int)$_GET['room_id'] : 0;

// 1. Lấy thông tin chi tiết phòng, tên cụm rạp và loại màn hình
$sqlRoom = "SELECT r.*, c.cinema_name, rt.type_name 
            FROM rooms r 
            LEFT JOIN cinemas c ON r.cinema_id = c.cinema_id
            LEFT JOIN room_types rt ON r.room_type_id = rt.room_type_id 
            WHERE r.room_id = ?";
$stmt = $pdo->prepare($sqlRoom);
$stmt->execute([$room_id]);
$room = $stmt->fetch();

if (!$room) {
    header("Location: index.php");
    exit;
}

// 2. Lấy danh sách ghế của phòng này kết hợp bảng seat_types để lấy giá phụ thu
$sqlSeats = "SELECT s.*, st.seat_type_name, st.surcharge 
             FROM seats s 
             LEFT JOIN seat_types st ON s.room_id = ? AND s.seat_type_id = st.seat_type_id 
             WHERE s.room_id = ? 
             ORDER BY s.seat_row ASC, s.seat_number ASC";
$stmtSeats = $pdo->prepare("SELECT s.*, st.seat_type_name, st.surcharge 
                            FROM seats s 
                            LEFT JOIN seat_types st ON s.seat_type_id = st.seat_type_id 
                            WHERE s.room_id = ? 
                            ORDER BY s.seat_row ASC, s.seat_number ASC");
$stmtSeats->execute([$room_id]);
$allSeats = $stmtSeats->fetchAll();

// Gom nhóm ghế theo từng hàng
$seatsByRow = [];
foreach ($allSeats as $seat) {
    $seatsByRow[$seat['seat_row']][] = $seat;
}

$countRows = count($seatsByRow);
$countCols = 0;
foreach ($seatsByRow as $rowSeats) {
    if (count($rowSeats) > $countCols) {
        $countCols = count($rowSeats);
    }
}

require_once '../includes/header.php';
?>

<style>
    .screen-area {
        height: 16px;
        background: #adb5bd;
        border-radius: 50% 50% 0 0 / 100% 100% 0 0;
        box-shadow: 0 4px 10px rgba(0,0,0,0.15);
    }
    .seat-box {
        width: 38px;
        height: 34px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 11px;
        font-weight: bold;
        border-radius: 5px;
        margin: 3px;
        user-select: none;
        transition: transform 0.15s ease;
        cursor: default;
        flex-shrink: 0;
    }
    .seat-box:hover {
        transform: scale(1.15);
        z-index: 2;
    }
    .seat-standard { background-color: #6c757d; color: #fff; }
    .seat-vip { background-color: #ffc107; color: #000; font-weight: 800; }
    .seat-sweetbox, .seat-sofa { background-color: #e83e8c; color: #fff; width: 62px; }
    .seat-deluxe { background-color: #17a2b8; color: #fff; }
    .seat-blocked { background-color: #dc3545; color: #fff; text-decoration: line-through; opacity: 0.6; }
</style>

<!-- Thanh tiêu đề duy nhất (Đã gộp trạng thái và cụm nút điều hướng) -->
<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
    <div>
        <div class="d-flex align-items-center gap-2 mb-1">
            <h3 class="fw-bold mb-0">Sơ Đồ Ghế: <?= htmlspecialchars($room['room_name']) ?></h3>
            <?php if ((int)$room['status'] === 1): ?>
                <span class="badge bg-success">Hoạt động</span>
            <?php else: ?>
                <span class="badge bg-danger">Bảo trì</span>
            <?php endif; ?>
        </div>
        <span class="text-muted small">
            Cụm rạp: <strong><?= htmlspecialchars($room['cinema_name'] ?? 'CineMax') ?></strong> 
            | Màn hình: <strong><?= htmlspecialchars($room['type_name'] ?? $room['room_type_id']) ?></strong> 
            | Quy mô: <?= $countRows ?> Hàng &times; <?= $countCols ?> Cột (<?= count($allSeats) ?> Ghế)
        </span>
    </div>
    <div class="d-flex gap-2">
        <a href="edit.php?id=<?= $room['room_id'] ?>" class="btn btn-warning fw-semibold">
            <i class="bi bi-pencil-square me-1"></i> Sửa Phòng & Số Ghế
        </a>
        <a href="index.php" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-1"></i> Quay lại
        </a>
    </div>
</div>

<!-- Chú thích phân loại ghế -->
<div class="card p-3 mb-4 shadow-sm border-0">
    <div class="d-flex justify-content-center gap-4 flex-wrap align-items-center">
        <div><span class="seat-box seat-standard me-1" style="width:24px;height:24px;"></span> Thường (+0đ)</div>
        <div><span class="seat-box seat-vip me-1" style="width:24px;height:24px;"></span> VIP (+50.000đ)</div>
        <div><span class="seat-box seat-sweetbox me-1" style="width:40px;height:24px;"></span> Sweetbox Đôi (+100.000đ)</div>
        <div><span class="seat-box seat-blocked me-1" style="width:24px;height:24px;"></span> Ghế Hỏng/Khóa</div>
    </div>
</div>

<div class="card p-4 shadow-sm border-0 text-center overflow-hidden">
    <!-- Màn hình chiếu cong -->
    <div class="w-75 mx-auto mb-5">
        <div class="screen-area mb-2"></div>
        <small class="fw-bold text-muted text-uppercase tracking-wider">MÀN HÌNH (SCREEN)</small>
    </div>

    <!-- Render ma trận ghế (Có thanh cuộn ngang mượt mà nếu phòng quá nhiều cột) -->
    <?php if (empty($allSeats)): ?>
        <div class="alert alert-warning py-4 my-3">
            <i class="bi bi-exclamation-triangle fs-3 d-block mb-2"></i>
            Phòng này chưa có ghế nào được tạo trong cơ sở dữ liệu.
        </div>
    <?php else: ?>
        <div class="table-responsive pb-3">
            <div class="d-inline-block mx-auto">
                <?php foreach ($seatsByRow as $rowLabel => $seats): ?>
                    <div class="d-flex align-items-center justify-content-center mb-1">
                        <span class="fw-bold me-3 text-muted" style="width: 20px;"><?= $rowLabel ?></span>
                        
                        <div class="d-flex">
                            <?php foreach ($seats as $seat): ?>
                                <?php 
                                    $seatCode = $seat['seat_row'] . $seat['seat_number'];
                                    $typeId = strtoupper(trim((string)$seat['seat_type_id']));
                                    
                                    $typeClass = 'seat-standard';
                                    if ($typeId === 'VIP') $typeClass = 'seat-vip';
                                    elseif ($typeId === 'SWEETBOX' || $typeId === 'SOFA') $typeClass = 'seat-sweetbox';
                                    elseif ($typeId === 'DELUXE') $typeClass = 'seat-deluxe';

                                    if ((int)$seat['status'] === 0) {
                                        $typeClass = 'seat-blocked';
                                    }

                                    $surchargeFormatted = number_format((float)($seat['surcharge'] ?? 0), 0, ',', '.') . 'đ';
                                ?>
                                <div class="seat-box <?= $typeClass ?>" 
                                     title="Ghế: <?= $seatCode ?> | <?= htmlspecialchars($seat['seat_type_name'] ?? $typeId) ?> | Phụ thu: <?= $surchargeFormatted ?>">
                                    <?= $seatCode ?>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <span class="fw-bold ms-3 text-muted" style="width: 20px;"><?= $rowLabel ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php require_once '../includes/footer.php'; ?>