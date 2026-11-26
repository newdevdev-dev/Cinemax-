<?php
require_once 'db.php';

$promos = $conn->query("SELECT * FROM promotions WHERE status = 1 AND end_date >= CURDATE() ORDER BY start_date ASC, end_date ASC");

$page_title = 'Khuyến mãi - CineMax';
include 'header.php';
?>

<div class="container page-top">
    <h2 class="section-title">Chương Trình Khuyến Mãi & Ưu Đãi</h2>

            <div class="grid-container">
        <?php if ($promos->num_rows === 0): ?><p class="empty-state">Hiện không có chương trình khuyến mãi còn hạn.</p><?php endif; ?>
        <?php while($promo = $promos->fetch_assoc()): ?>
            <div class="movie-card promo-card">
                <div>
                    <div class="promo-code"><?= e($promo['promo_code']) ?></div>
                    <h3><?= e($promo['promo_name']) ?></h3>
                    <p class="desc">Giảm <?= floatval($promo['discount_percent']) ?>% (Tối đa <?= vnd($promo['max_discount']) ?>đ)</p>
                </div>
                <div class="expire">Hạn sử dụng: <?= e(vi_date($promo['end_date'])) ?></div>
            </div>
        <?php endwhile; ?>
    </div>
</div>

<?php include 'footer.php'; ?>
