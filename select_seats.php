<?php
require_once 'db.php';

$showtime_id = intval($_GET['showtime_id'] ?? 1);

// Lấy thông tin suất chiếu, phim, phòng
$sql = "SELECT s.*, m.title, m.poster_url, m.age_limit, m.duration, r.room_name, c.cinema_name 
        FROM showtimes s
        JOIN movies m ON s.movie_id = m.movie_id
        JOIN rooms r ON s.room_id = r.room_id
        JOIN cinemas c ON r.cinema_id = c.cinema_id
        WHERE s.showtime_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $showtime_id);
$stmt->execute();
$showtime = $stmt->get_result()->fetch_assoc();

if (!$showtime || $showtime['show_date'] < date('Y-m-d') || !(int)$showtime['status']) {
    header("Location: index.php");
    exit();
}

if (empty($_SESSION['user_id'])) {
    header('Location: dangnhap.php?next=' . rawurlencode('select_seats.php?showtime_id=' . $showtime_id));
    exit();
}

// Lấy danh sách ghế và trạng thái đã đặt
$seat_sql = "SELECT s.*, st.seat_type_name, st.surcharge,
             (SELECT COUNT(*) FROM tickets t JOIN bookings b ON b.booking_id=t.booking_id WHERE t.showtime_id = ? AND t.seat_id = s.seat_id AND b.payment_status NOT IN ('Đã hủy','Đã hoàn tiền')) as is_booked
             FROM seats s
             JOIN seat_types st ON s.seat_type_id = st.seat_type_id
             WHERE s.room_id = ? AND s.status=1
             ORDER BY s.seat_row, s.seat_number";
$seat_stmt = $conn->prepare($seat_sql);
$seat_stmt->bind_param("ii", $showtime_id, $showtime['room_id']);
$seat_stmt->execute();
$seats_result = $seat_stmt->get_result();

$rows = [];
while ($seat = $seats_result->fetch_assoc()) {
    $rows[$seat['seat_row']][] = $seat;
}

$page_title = 'Chọn ghế - ' . $showtime['title'] . ' | CineMax';
include 'header.php';
?>

<div class="container page-top">
    <a href="select_showtime.php?movie_id=<?= (int)$showtime['movie_id'] ?>" class="back-link">&larr; Quay lại chọn suất chiếu</a>

    <section class="movie-strip compact" aria-label="Phim đang chọn ghế">
        <div class="strip-poster"><?= poster_img($showtime, 'strip-poster-img') ?></div>
        <div class="strip-body">
            <h1 class="strip-title"><?= e($showtime['title']) ?></h1>
            <div class="strip-meta">
                <span><?= e($showtime['cinema_name']) ?> - <?= e($showtime['room_name']) ?></span>
                <span><?= e(vi_date($showtime['show_date'])) ?> lúc <?= e(substr($showtime['start_time'], 0, 5)) ?></span>
            </div>
        </div>
    </section>

    <h2 class="section-title" style="margin-top: 32px;">Chọn Ghế</h2>

    <form action="select_food.php" method="POST">
        <input type="hidden" name="showtime_id" value="<?= $showtime_id ?>">
        <input type="hidden" name="base_price" value="<?= e($showtime['base_price']) ?>">

        <div class="panel" style="padding: 30px;">
            <div class="screen-screen">MÀN HÌNH CHIẾU</div>

            <div class="seat-legend">
                <div class="legend-item"><div class="legend-box" style="background: #1e293b; border: 1px solid #64748b;"></div> Thường</div>
                <div class="legend-item"><div class="legend-box" style="background: #1e293b; border: 1px solid #f59e0b;"></div> VIP (+50k)</div>
                <div class="legend-item"><div class="legend-box" style="background: #1e293b; border: 1px solid #ec4899;"></div> Sweetbox (+100k)</div>
                <div class="legend-item"><div class="legend-box" style="background: var(--primary-red);"></div> Đang chọn</div>
                <div class="legend-item"><div class="legend-box" style="background: #334155;"></div> Đã đặt</div>
            </div>

            <div class="seat-map-scroll">
                <div class="seat-grid">
                    <?php foreach ($rows as $row_name => $seat_list): ?>
                        <div class="seat-row">
                            <div class="row-label"><?= e($row_name) ?></div>
                            <?php foreach ($seat_list as $seat): 
                                $type_class = strtolower($seat['seat_type_id']);
                                $is_booked = $seat['is_booked'] > 0;
                            ?>
                                <label class="seat <?= e($type_class) ?> <?= $is_booked ? 'booked' : '' ?>" id="seat_lbl_<?= $seat['seat_id'] ?>">
                                    <input type="checkbox" name="seats[]" value="<?= $seat['seat_id'] ?>" 
                                        data-surcharge="<?= e($seat['surcharge']) ?>" 
                                        data-name="<?= e($seat['seat_row'] . $seat['seat_number']) ?>"
                                        <?= $is_booked ? 'disabled' : '' ?>
                                        onchange="updateSeatSelection(this)">
                                    <?= e($seat['seat_number']) ?>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="seat-summary">
                <div>
                    <span class="muted">Ghế đã chọn: </span>
                    <strong id="selected-seats-text">Chưa chọn ghế</strong>
                </div>
                <div>
                    <span class="muted">Tổng tiền vé: </span>
                    <strong id="total-ticket-price">0 đ</strong>
                </div>
                <button type="submit" class="btn-red" id="btn-next" disabled style="opacity: 0.5;">Tiếp Tục: Chọn Bắp Nước</button>
            </div>
        </div>
    </form>
</div>

<script>
const basePrice = parseFloat(<?= json_encode((float)$showtime['base_price']) ?>);

function updateSeatSelection(checkbox) {
    const label = checkbox.closest('.seat');
    if (checkbox.checked) {
        label.classList.add('selected');
    } else {
        label.classList.remove('selected');
    }

    const checkedBoxes = document.querySelectorAll('input[name="seats[]"]:checked');
    const nextBtn = document.getElementById('btn-next');
    const seatsText = document.getElementById('selected-seats-text');
    const priceText = document.getElementById('total-ticket-price');

    if (checkedBoxes.length > 0) {
        nextBtn.disabled = false;
        nextBtn.style.opacity = '1';
        
        let seatNames = [];
        let totalPrice = 0;
        checkedBoxes.forEach(box => {
            seatNames.push(box.getAttribute('data-name'));
            totalPrice += basePrice + parseFloat(box.getAttribute('data-surcharge'));
        });

        seatsText.innerText = seatNames.join(', ');
        priceText.innerText = totalPrice.toLocaleString('vi-VN') + ' đ';
    } else {
        nextBtn.disabled = true;
        nextBtn.style.opacity = '0.5';
        seatsText.innerText = 'Chưa chọn ghế';
        priceText.innerText = '0 đ';
    }
}
</script>

<?php include 'footer.php'; ?>
