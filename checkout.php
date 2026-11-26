<?php
require_once 'db.php';

if (empty($_SESSION['user_id'])) {
    header('Location: dangnhap.php'); exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' && !isset($_GET['booking_success'])) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['seats'])) {
    $_SESSION['checkout_data'] = $_POST;
}

$data = $_SESSION['checkout_data'] ?? [];
$showtime_id = intval($data['showtime_id'] ?? 0);
$selected_seats = $data['seats'] ?? [];
$food_qtys = $data['food_qty'] ?? [];
$promo_code = strtoupper(trim($_POST['promo_code'] ?? $data['promo_code'] ?? ''));
$promo_error = '';
if (isset($_POST['apply_promo'])) {
    $_SESSION['checkout_data']['promo_code'] = $promo_code;
    $data['promo_code'] = $promo_code;
}

// Lấy thông tin suất chiếu & phim
$show_stmt = $conn->prepare("SELECT s.*, m.title, m.poster_url, m.age_limit, m.duration, r.room_name, c.cinema_name FROM showtimes s JOIN movies m ON s.movie_id = m.movie_id JOIN rooms r ON s.room_id = r.room_id JOIN cinemas c ON r.cinema_id = c.cinema_id WHERE s.showtime_id = ? AND s.status=1 AND s.show_date>=CURDATE() AND r.status=1 AND c.status=1");
$show_stmt->bind_param("i", $showtime_id);
$show_stmt->execute();
$showtime = $show_stmt->get_result()->fetch_assoc();

if (!$showtime) {
    header("Location: index.php");
    exit();
}

// Tính tiền vé
$ticket_total = 0;
$seat_details = [];
$ticket_prices = [];
if (!empty($selected_seats)) {
    $placeholders = implode(',', array_fill(0, count($selected_seats), '?'));
    $types = str_repeat('i', count($selected_seats)) . 'i';
    $params = array_merge($selected_seats, [$showtime_id]);
    
    $seat_sql = "SELECT s.*, st.seat_type_name, st.surcharge 
                 FROM seats s 
                 JOIN seat_types st ON s.seat_type_id = st.seat_type_id 
                 WHERE s.seat_id IN ($placeholders) AND s.room_id = ? AND s.status=1";
    $s_stmt = $conn->prepare($seat_sql);
    $seat_params = array_map('intval', $selected_seats);
    $seat_params[] = (int)$showtime['room_id'];
    $seat_types = str_repeat('i', count($selected_seats)) . 'i';
    $s_stmt->bind_param($seat_types, ...$seat_params);
    $s_stmt->execute();
    $s_res = $s_stmt->get_result();
    while ($seat = $s_res->fetch_assoc()) {
        $price = floatval($showtime['base_price']) + floatval($seat['surcharge']);
            $ticket_total += $price;
            $ticket_prices[(int)$seat['seat_id']] = $price;
        $seat_details[] = $seat['seat_row'] . $seat['seat_number'] . " (" . $seat['seat_type_name'] . ")";
    }
}

// Tính tiền F&B
$food_total = 0;
$food_details = [];
foreach ($food_qtys as $pid => $qty) {
    $qty = intval($qty);
    if ($qty > 0) {
        $f_stmt = $conn->prepare("SELECT * FROM foods WHERE product_id = ?");
        $f_stmt->bind_param("i", $pid);
        $f_stmt->execute();
        $food = $f_stmt->get_result()->fetch_assoc();
        if ($food) {
            $sub = $food['price'] * $qty;
            $food_total += $sub;
            $food_details[] = $food['product_name'] . " x " . $qty . " (" . vnd($sub) . "đ)";
        }
    }
}

$grand_total = $ticket_total + $food_total;
$discount = 0;
$applied_promo = '';

if ($promo_code !== '') {
    $p_stmt = $conn->prepare("SELECT * FROM promotions WHERE promo_code = ? AND status = 1 AND NOW() BETWEEN start_date AND end_date");
    $p_stmt->bind_param("s", $promo_code);
    $p_stmt->execute();
    $promo = $p_stmt->get_result()->fetch_assoc();
    if ($promo) {
        $discount = ($grand_total * floatval($promo['discount_percent'])) / 100;
        if ($discount > floatval($promo['max_discount']) && floatval($promo['max_discount']) > 0) {
            $discount = floatval($promo['max_discount']);
        }
        $grand_total -= $discount;
        $applied_promo = $promo['promo_code'];
    } else { $promo_error = 'Mã ưu đãi không tồn tại, chưa đến hạn hoặc đã hết hạn.'; }
}

$checkout_error = '';
if (isset($_POST['confirm_payment'])) {
    $payment_method = trim($_POST['payment_method'] ?? 'Momo');
    $allowed_methods = ['Momo','ZaloPay','Visa','Thẻ nội địa'];
    if (!in_array($payment_method,$allowed_methods,true)) $checkout_error='Phương thức thanh toán không hợp lệ.';
    elseif (!$selected_seats) $checkout_error='Đơn hàng chưa có ghế. Hãy quay lại chọn ghế.';
    elseif (count($ticket_prices) !== count(array_unique(array_map('intval',$selected_seats)))) $checkout_error='Ghế đã chọn không hợp lệ hoặc không còn trống.';
    elseif ($promo_code !== '' && !$applied_promo) $checkout_error=$promo_error;
    else {
        $ids=array_values(array_unique(array_map('intval',$selected_seats)));
        $ph=implode(',',array_fill(0,count($ids),'?'));
        $busySql="SELECT COUNT(*) FROM tickets t JOIN bookings b ON b.booking_id=t.booking_id WHERE t.showtime_id=? AND t.seat_id IN ($ph) AND b.payment_status NOT IN ('Đã hủy','Đã hoàn tiền')";
        $busyStmt=$conn->prepare($busySql);$busyParams=array_merge([(int)$showtime_id],$ids);$busyTypes='i'.str_repeat('i',count($ids));$busyStmt->bind_param($busyTypes,...$busyParams);$busyStmt->execute();
        if((int)$busyStmt->get_result()->fetch_row()[0]>0) $checkout_error='Một ghế vừa được người khác đặt. Hãy quay lại chọn ghế khác.';
        else {
            try {
                $conn->begin_transaction();
                $promoValue=$applied_promo?:null;
                $status='Chờ thanh toán';
                $bStmt=$conn->prepare('INSERT INTO bookings(user_id,promo_code,total_amount,payment_method,payment_status,fnb_status) VALUES(?,?,?,?,?,?)');
                $fnbStatus='Chưa nhận';$bStmt->bind_param('isdsss',$user_id,$promoValue,$grand_total,$payment_method,$status,$fnbStatus);$bStmt->execute();$booking_id=$conn->insert_id;
                foreach($ids as $seat_id){
                    $checkin='CM'.$booking_id.'-'.$seat_id.'-'.bin2hex(random_bytes(4));$price=$ticket_prices[$seat_id];
                    $tStmt=$conn->prepare("INSERT INTO tickets(booking_id,showtime_id,seat_id,price,checkin_code,use_status) VALUES(?,?,?,?,?,'Chưa sử dụng')");
                    $tStmt->bind_param('iiids',$booking_id,$showtime_id,$seat_id,$price,$checkin);$tStmt->execute();
                }
                foreach($food_qtys as $pid=>$qty){$qty=max(0,(int)$qty);if(!$qty)continue;$pid=(int)$pid;$fStmt=$conn->prepare('SELECT price FROM foods WHERE product_id=? AND status=1');$fStmt->bind_param('i',$pid);$fStmt->execute();$foodRow=$fStmt->get_result()->fetch_assoc();if(!$foodRow)continue;$unit=(float)$foodRow['price'];$dStmt=$conn->prepare('INSERT INTO booking_food_details(booking_id,product_id,quantity,unit_price) VALUES(?,?,?,?)');$dStmt->bind_param('iiid',$booking_id,$pid,$qty,$unit);$dStmt->execute();}
                $conn->commit();unset($_SESSION['checkout_data']);header('Location: profile.php?booking=1');exit();
            } catch(Throwable $e) { $conn->rollback();$checkout_error='Không lưu được đơn hàng. Vui lòng thử lại.'; }
        }
    }
}

$page_title = 'Giỏ hàng & thanh toán - CineMax';
include 'header.php';
?>

<div class="container page-top">
    <h2 class="section-title">Giỏ Hàng & Thanh Toán Trực Tuyến</h2>

    <div class="checkout-grid">
        <div class="panel">
            <h3 class="accent">Tóm Tắt Đơn Hàng</h3>

            <!-- Poster nhỏ cạnh tên phim, giống màn hình thanh toán của các rạp lớn -->
            <div class="order-movie">
                <div class="order-poster"><?= poster_img($showtime, 'order-poster-img') ?></div>
                <div>
                    <div class="order-movie-title"><?= e($showtime['title']) ?></div>
                    <div class="strip-meta">
                        <?php if (!empty($showtime['age_limit'])): ?><span class="age-badge"><?= e($showtime['age_limit']) ?></span><?php endif; ?>
                        <?php if (!empty($showtime['duration'])): ?><span><?= e($showtime['duration']) ?> phút</span><?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="detail-row"><span class="k">Rạp</span><span class="v"><?= e($showtime['cinema_name']) ?> - <?= e($showtime['room_name']) ?></span></div>
            <div class="detail-row"><span class="k">Suất chiếu</span><span class="v"><?= e(vi_date($showtime['show_date'])) ?> lúc <?= e(substr($showtime['start_time'], 0, 5)) ?></span></div>
            <div class="detail-row"><span class="k">Ghế đã chọn</span><span class="v"><?= e(implode(', ', $seat_details)) ?></span></div>
            <?php if (!empty($food_details)): ?>
                <div class="detail-row"><span class="k">Bắp nước</span><span class="v"><?= e(implode(', ', $food_details)) ?></span></div>
            <?php endif; ?>

            <hr class="divider">

            <form method="POST">
                <label class="field-label" for="promo_code">Mã Giảm Giá (Khuyến Mãi):</label>
                <div class="inline-form">
                    <input type="text" id="promo_code" name="promo_code" value="<?= e($promo_code) ?>" placeholder="Nhập mã ưu đãi" class="form-control">
                    <button type="submit" name="apply_promo" class="btn-auth">Áp Dụng</button>
                </div>
                <?php if ($promo_error !== ''): ?><p class="form-error"><?= e($promo_error) ?></p><?php elseif ($applied_promo !== ''): ?><p>Mã <?= e($applied_promo) ?> đã được áp dụng.</p><?php endif; ?>
            </form>
        </div>

        <div class="panel">
            <h3>Tổng Kết Thanh Toán</h3>
            <div class="sum-row">
                <span>Tiền vé:</span>
                <span><?= vnd($ticket_total) ?> đ</span>
            </div>
            <div class="sum-row">
                <span>Tiền bắp nước:</span>
                <span><?= vnd($food_total) ?> đ</span>
            </div>
            <?php if ($discount > 0): ?>
                <div class="sum-row discount">
                    <span>Giảm giá:</span>
                    <span>-<?= vnd($discount) ?> đ</span>
                </div>
            <?php endif; ?>
            <hr class="divider" style="margin: 15px 0;">
            <div class="sum-total">
                <span>Tổng cộng:</span>
                <span class="amount"><?= vnd($grand_total) ?> đ</span>
            </div>

            <form method="POST">
                <input type="hidden" name="confirm_payment" value="1">
                <input type="hidden" name="promo_code" value="<?= e($promo_code) ?>">
                <label class="field-label" for="payment_method">Phương Thức Thanh Toán:</label>
                <select id="payment_method" name="payment_method" class="form-control">
                    <option value="Momo">Ví MoMo</option>
                    <option value="ZaloPay">ZaloPay</option>
                    <option value="Visa">Thẻ Quốc Tế (Visa/Master)</option>
                    <option value="Thẻ nội địa">Thẻ Ngân Hàng Nội Địa (ATM)</option>
                </select>
                <p>Đây là bản demo: đơn được lưu ở trạng thái “Chờ thanh toán”. Cổng thanh toán thật cần thông tin tích hợp của MoMo/ZaloPay/ngân hàng.</p>
                <?php if ($checkout_error !== ''): ?><p class="form-error"><?= e($checkout_error) ?></p><?php endif; ?>
                <button type="submit" class="btn-red btn-block" style="padding: 12px; margin-top: 10px;">Tạo đơn đặt vé</button>
            </form>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
