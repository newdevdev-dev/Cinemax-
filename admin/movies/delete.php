<?php
require_once '../../config/database.php';
require_once '../includes/auth.php';

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];

    try {
        // 1. Lấy tên ảnh poster_url để chuẩn bị xóa file vật lý
        $stmt = $pdo->prepare("SELECT poster_url FROM movies WHERE movie_id = ?");
        $stmt->execute([$id]);
        $movie = $stmt->fetch();

        // 2. Thử thực hiện lệnh xóa phim trong CSDL
        $deleteStmt = $pdo->prepare("DELETE FROM movies WHERE movie_id = ?");
        $deleteStmt->execute([$id]);

        // 3. Nếu xóa CSDL thành công thì mới xóa file ảnh vật lý trên ổ cứng
        if ($movie && !empty($movie['poster_url']) && $movie['poster_url'] !== 'default_poster.jpg') {
            $filePath = '../../uploads/movies/' . $movie['poster_url'];
            if (file_exists($filePath)) {
                unlink($filePath);
            }
        }

        header("Location: index.php?msg=deleted");
        exit;

    } catch (PDOException $e) {
        // Mã lỗi 23000: Vi phạm ràng buộc khóa ngoại (phim đã có suất chiếu/vé)
        if ($e->getCode() == '23000') {
            header("Location: index.php?error=has_relations");
            exit;
        } else {
            // Các lỗi CSDL khác
            die("Lỗi hệ thống: " . $e->getMessage());
        }
    }
}

header("Location: index.php");
exit;
?>