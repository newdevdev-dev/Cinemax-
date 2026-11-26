<?php
require_once 'db.php';

if (empty($_SESSION['user_id'])) {
    header('Location: dangnhap.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit();
}

$showtime_id = intval($_POST['showtime_id']);
$selected_seats = $_POST['seats'] ?? [];

$showStmt = $conn->prepare("SELECT s.showtime_id FROM showtimes s JOIN rooms r ON r.room_id=s.room_id JOIN cinemas c ON c.cinema_id=r.cinema_id WHERE s.showtime_id=? AND s.status=1 AND s.show_date>=CURDATE() AND r.status=1 AND c.status=1");
$showStmt->bind_param('i', $showtime_id);
$showStmt->execute();
if (!$showStmt->get_result()->fetch_assoc()) {
    header('Location: index.php');
    exit();
}

if (empty($selected_seats)) {
    header("Location: select_showtime.php");
    exit();
}

$foods = $conn->query("SELECT * FROM foods WHERE status = 1");

$page_title = 'Chọn bắp nước - CineMax';
include 'header.php';
?>

<div class="container page-top">
    <h2 class="section-title">Chọn Bắp Nước & Combo (F&B)</h2>

    <form action="checkout.php" method="POST">
        <input type="hidden" name="showtime_id" value="<?= $showtime_id ?>">
        <?php foreach ($selected_seats as $seat_id): ?>
            <input type="hidden" name="seats[]" value="<?= e($seat_id) ?>">
        <?php endforeach; ?>

        <div class="grid-container" style="margin-bottom: 30px;">
            <?php while($food = $foods->fetch_assoc()): ?>
                <div class="movie-card card-pad">
                    <?php $fsrc = food_src($food); if ($fsrc !== ''): ?>
                        <img src="<?= e($fsrc) ?>" alt="<?= e($food['product_name']) ?>" class="food-img" loading="lazy">
                    <?php endif; ?>
                    <h3><?= e($food['product_name']) ?></h3>
                    <p class="desc"><?= e($food['description']) ?></p>
                    <div class="price"><?= vnd($food['price']) ?> đ</div>
                    <input type="number" name="food_qty[<?= (int)$food['product_id'] ?>]" value="0" min="0" class="form-control" style="text-align: center; margin-bottom: 0;" aria-label="Số lượng <?= e($food['product_name']) ?>">
                </div>
            <?php endwhile; ?>
        </div>

        <div class="action-bar">
            <a href="javascript:history.back()" class="back-link">&larr; Quay lại chọn ghế</a>
            <button type="submit" class="btn-red" style="padding: 12px 30px;">Tiếp Tục: Thanh Toán</button>
        </div>
    </form>
</div>

<?php include 'footer.php'; ?>
