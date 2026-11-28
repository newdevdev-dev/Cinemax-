<?php
require_once '../../config/database.php';

$date = $_GET['date'] ?? date('Y-m-d');

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];

    // Kiểm tra xem suất chiếu này đã bán vé hay chưa
    $checkTicket = $pdo->prepare("SELECT COUNT(*) FROM tickets WHERE showtime_id = ?");
    $checkTicket->execute([$id]);

    if ($checkTicket->fetchColumn() > 0) {
        header("Location: index.php?date={$date}&error=has_tickets");
        exit;
    }

    $deleteStmt = $pdo->prepare("DELETE FROM showtimes WHERE showtime_id = ?");
    $deleteStmt->execute([$id]);
}

header("Location: index.php?date={$date}&msg=deleted");
exit;
?>