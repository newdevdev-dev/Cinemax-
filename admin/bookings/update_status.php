<?php
require_once '../../config/database.php';

$action     = $_REQUEST['action'] ?? '';
$booking_id = (int)($_REQUEST['booking_id'] ?? 0);

if ($action === 'checkin_ticket') {
    // 1. Soát vé lẻ: Cập nhật vé sang trạng thái 'Đã sử dụng'
    $ticket_id = (int)($_GET['ticket_id'] ?? 0);
    if ($ticket_id > 0) {
        $stmt = $pdo->prepare("UPDATE tickets SET use_status = 'Đã sử dụng' WHERE ticket_id = ?");
        $stmt->execute([$ticket_id]);
    }
    header("Location: detail.php?id={$booking_id}&msg=checked_in");
    exit;
} elseif ($action === 'update_payment_status') {
    // 2. Cập nhật trạng thái thanh toán của đơn đặt vé
    $new_status = trim($_POST['new_status'] ?? '');
    if ($booking_id > 0 && !empty($new_status)) {
        $stmt = $pdo->prepare("UPDATE bookings SET payment_status = ? WHERE booking_id = ?");
        $stmt->execute([$new_status, $booking_id]);
    }
    header("Location: detail.php?id={$booking_id}&msg=status_updated");
    exit;
} elseif ($action === 'update_fnb_status') {
    // 3. Cập nhật trạng thái giao bắp nước
    $new_fnb = trim($_POST['new_fnb'] ?? 'Đã nhận');
    if ($booking_id > 0) {
        $stmt = $pdo->prepare("UPDATE bookings SET fnb_status = ? WHERE booking_id = ?");
        $stmt->execute([$new_fnb, $booking_id]);
    }
    header("Location: detail.php?id={$booking_id}&msg=status_updated");
    exit;
}

header("Location: index.php");
exit;
?>