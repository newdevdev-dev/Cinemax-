<?php
require_once '../../config/database.php';

$code = trim($_GET['code'] ?? '');

if (!empty($code)) {
    try {
        $pdo->beginTransaction();

        // 1. Tự động ngắt liên kết trong các đơn đặt vé cũ (giữ nguyên đơn hàng và doanh thu)
        $updateBooking = $pdo->prepare("UPDATE bookings SET promo_code = NULL WHERE promo_code = ?");
        $updateBooking->execute([$code]);

        // 2. Xóa mã khuyến mãi trong bảng promotions
        $deleteStmt = $pdo->prepare("DELETE FROM promotions WHERE promo_code = ?");
        $deleteStmt->execute([$code]);

        $pdo->commit();
        header("Location: index.php?msg=deleted");
        exit;
    } catch (Exception $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        header("Location: index.php?error=" . urlencode($e->getMessage()));
        exit;
    }
}

header("Location: index.php");
exit;
?>