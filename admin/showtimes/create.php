<?php
require_once '../../config/database.php';

// 1. Lấy danh sách phim đang hoạt động
$movies = $pdo->query("SELECT movie_id, title, duration FROM movies ORDER BY movie_id DESC")->fetchAll();

// 2. Lấy danh sách phòng chiếu kèm cụm rạp
$sqlRooms = "SELECT r.room_id, r.room_name, c.cinema_name, rt.type_name 
             FROM rooms r 
             JOIN cinemas c ON r.cinema_id = c.cinema_id 
             LEFT JOIN room_types rt ON r.room_type_id = rt.room_type_id 
             WHERE r.status = 1 
             ORDER BY c.cinema_id ASC, r.room_id ASC";
$rooms = $pdo->query($sqlRooms)->fetchAll();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $movie_id   = (int)$_POST['movie_id'];
    $room_id    = (int)$_POST['room_id'];
    $show_date  = trim($_POST['show_date']);
    $start_time = trim($_POST['start_time']); // Định dạng H:i
    $base_price = (float)$_POST['base_price'];

    if (empty($movie_id) || empty($room_id) || empty($show_date) || empty($start_time) || $base_price <= 0) {
        $error = "Vui lòng điền đầy đủ và chính xác tất cả các thông tin!";
    } else {
        // 1. Lấy thời lượng phim để tự động tính giờ kết thúc (+ 15 phút dọn dẹp phòng)
        $stmtM = $pdo->prepare("SELECT duration, title FROM movies WHERE movie_id = ?");
        $stmtM->execute([$movie_id]);
        $movieData = $stmtM->fetch();

        $durationMinutes = (int)($movieData['duration'] ?? 120);
        $totalBufferMinutes = $durationMinutes + 15; // Nghỉ giải lao/dọn vệ sinh phòng 15 phút

        $startTimeFull = $start_time . ':00';
        $endTimeFull   = date('H:i:s', strtotime("$startTimeFull + $totalBufferMinutes minutes"));

        // 2. THUẬT TOÁN KIỂM TRA TRÙNG LỊCH CHIẾU (Overlapping Conflict Check)
        // Điều kiện trùng: Trong cùng 1 ngày và cùng 1 phòng chiếu,
        // Suất mới bắt đầu trước khi suất cũ kết thúc VÀ kết thúc sau khi suất cũ bắt đầu
        $sqlCheck = "SELECT st.*, m.title 
                     FROM showtimes st 
                     JOIN movies m ON st.movie_id = m.movie_id 
                     WHERE st.room_id = ? 
                       AND st.show_date = ? 
                       AND (st.start_time < ? AND st.end_time > ?)";
        
        $stmtCheck = $pdo->prepare($sqlCheck);
        $stmtCheck->execute([$room_id, $show_date, $endTimeFull, $startTimeFull]);
        $conflict = $stmtCheck->fetch();

        if ($conflict) {
            $conflictStart = substr($conflict['start_time'], 0, 5);
            $conflictEnd   = substr($conflict['end_time'], 0, 5);
            $error = "Trùng lịch! Phòng này đã có phim '{$conflict['title']}' chiếu từ {$conflictStart} đến {$conflictEnd}.";
        } else {
            // 3. Thêm suất chiếu vào bảng showtimes
            $sqlInsert = "INSERT INTO showtimes (movie_id, room_id, show_date, start_time, end_time, base_price, status) 
                          VALUES (?, ?, ?, ?, ?, ?, 1)";
            $stmtInsert = $pdo->prepare($sqlInsert);
            $stmtInsert->execute([$movie_id, $room_id, $show_date, $startTimeFull, $endTimeFull, $base_price]);

            header("Location: index.php?date={$show_date}&msg=created");
            exit;
        }
    }
}

require_once '../includes/header.php';
?>

<div class="card shadow-sm border-0 col-lg-8 mx-auto">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0 fw-bold"><i class="bi bi-calendar-plus"></i> Thêm Suất Chiếu Phim Mới</h5>
    </div>
    <div class="card-body p-4">
        <?php if ($error): ?>
            <div class="alert alert-danger"><i class="bi bi-exclamation-octagon-fill me-2"></i><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form action="create.php" method="POST" class="row g-3">
            <div class="col-md-6">
                <label class="form-label fw-bold">Chọn Phim Chiếu:</label>
                <select name="movie_id" class="form-select" required>
                    <option value="">-- Chọn phim --</option>
                    <?php foreach ($movies as $m): ?>
                        <option value="<?= $m['movie_id'] ?>" <?= (isset($_POST['movie_id']) && (int)$_POST['movie_id'] === (int)$m['movie_id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($m['title']) ?> (<?= $m['duration'] ?> phút)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-bold">Chọn Phòng Chiếu:</label>
                <select name="room_id" class="form-select" required>
                    <option value="">-- Chọn phòng chiếu --</option>
                    <?php foreach ($rooms as $r): ?>
                        <option value="<?= $r['room_id'] ?>" <?= (isset($_POST['room_id']) && (int)$_POST['room_id'] === (int)$r['room_id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($r['cinema_name']) ?> - <?= htmlspecialchars($r['room_name']) ?> (<?= htmlspecialchars($r['type_name'] ?? '2D') ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-4">
                <label class="form-label fw-bold">Ngày Chiếu:</label>
                <input type="date" name="show_date" class="form-control" value="<?= htmlspecialchars($_POST['show_date'] ?? date('Y-m-d')) ?>" required>
            </div>

            <div class="col-md-4">
                <label class="form-label fw-bold">Giờ Bắt Đầu:</label>
                <input type="time" name="start_time" class="form-control" value="<?= htmlspecialchars($_POST['start_time'] ?? '18:30') ?>" required>
                <div class="form-text small">Giờ kết thúc sẽ tự động tính theo thời lượng phim + 15 phút vệ sinh.</div>
            </div>

            <div class="col-md-4">
                <label class="form-label fw-bold">Giá Vé Cơ Bản (VNĐ):</label>
                <input type="number" name="base_price" step="5000" min="40000" class="form-control" value="<?= htmlspecialchars($_POST['base_price'] ?? '75000') ?>" required>
            </div>

            <div class="col-12 mt-4 text-end">
                <a href="index.php" class="btn btn-secondary me-2">Hủy Bỏ</a>
                <button type="submit" class="btn btn-primary px-4 fw-bold">
                    <i class="bi bi-check2-circle"></i> Lưu Suất Chiếu
                </button>
            </div>
        </form>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>