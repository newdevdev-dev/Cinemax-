<?php
require_once '../../config/database.php';

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];

    try {
        $pdo->beginTransaction();

        // 1. Tự động xóa liên kết của món này trong các đơn đặt hàng cũ
        $deleteDetails = $pdo->prepare("DELETE FROM booking_food_details WHERE product_id = ?");
        $deleteDetails->execute([$id]);

        // 2. Tìm và xóa file ảnh vật lý trong thư mục uploads/foods/ nếu có
        $stmtImg = $pdo->prepare("SELECT image FROM foods WHERE product_id = ?");
        $stmtImg->execute([$id]);
        $food = $stmtImg->fetch();

        if ($food && !empty($food['image'])) {
            $filePath = '../../uploads/foods/' . $food['image'];
            if (file_exists($filePath)) {
                unlink($filePath);
            }
        }

        // 3. Xóa món ăn khỏi bảng foods
        $deleteFood = $pdo->prepare("DELETE FROM foods WHERE product_id = ?");
        $deleteFood->execute([$id]);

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