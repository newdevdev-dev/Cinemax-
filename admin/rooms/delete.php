<?php
require_once '../../config/database.php';

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    // Nhờ ON DELETE CASCADE ở khóa ngoại, toàn bộ ghế thuộc phòng này sẽ tự động xóa sạch
    $stmt = $pdo->prepare("DELETE FROM rooms WHERE room_id = ?");
    $stmt->execute([$id]);
}

header("Location: index.php?msg=deleted");
exit;
?>