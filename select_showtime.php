<?php
require_once 'db.php';

$movie_id = intval($_GET['movie_id'] ?? 1);

// Lấy thông tin phim
$movie_stmt = $conn->prepare("SELECT * FROM movies WHERE movie_id = ?");
$movie_stmt->bind_param("i", $movie_id);
$movie_stmt->execute();
$movie = $movie_stmt->get_result()->fetch_assoc();

// Lấy danh sách rạp và suất chiếu
$sql = "SELECT DISTINCT c.cinema_id, c.cinema_name, c.address, s.show_date, s.start_time, s.showtime_id, s.base_price
        FROM cinemas c
        JOIN rooms r ON c.cinema_id = r.cinema_id
        JOIN showtimes s ON r.room_id = s.room_id
        WHERE s.movie_id = ? AND s.status = 1 AND s.show_date >= CURDATE() AND r.status=1 AND c.status=1
        ORDER BY s.show_date, s.start_time";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $movie_id);
$stmt->execute();
$result = $stmt->get_result();

// Gom theo rạp → theo ngày → danh sách giờ chiếu
$cinemas = [];
while ($row = $result->fetch_assoc()) {
    $cid = $row['cinema_id'];
    $cinemas[$cid]['name'] = $row['cinema_name'];
    $cinemas[$cid]['address'] = $row['address'];
    $cinemas[$cid]['dates'][$row['show_date']][] = [
        'id'    => $row['showtime_id'],
        'time'  => $row['start_time'],
        'price' => $row['base_price'],
    ];
}

$page_title = ($movie['title'] ?? 'Chọn suất chiếu') . ' - Chọn suất chiếu | CineMax';
include 'header.php';
?>

<div class="container page-top">
    <a href="index.php" class="back-link">&larr; Về trang chủ</a>

    <?php if (!$movie): ?>
        <div class="empty-state">Không tìm thấy phim này. <a href="index.php">Về trang chủ</a></div>
    <?php else: ?>
        <?php
            $genre = mf($movie, MOVIE_GENRE_KEYS, '');
            $rating = mf($movie, MOVIE_RATING_KEYS, '');
            $desc = mf($movie, MOVIE_DESC_KEYS, '');
        ?>
        <!-- Poster thu nhỏ + tên phim để khách xác nhận đúng phim đang chọn suất chiếu -->
        <section class="movie-strip" aria-label="Phim đang chọn suất chiếu">
            <div class="strip-poster"><?= poster_img($movie, 'strip-poster-img') ?></div>
            <div class="strip-body">
                <div class="strip-label">Bạn đang chọn suất chiếu cho phim</div>
                <h1 class="strip-title"><?= e($movie['title']) ?></h1>
                <div class="strip-meta">
                    <?php if (!empty($movie['age_limit'])): ?><span class="age-badge"><?= e($movie['age_limit']) ?></span><?php endif; ?>
                    <?php if (!empty($movie['duration'])): ?><span><?= e($movie['duration']) ?> phút</span><?php endif; ?>
                    <?php if ($genre !== ''): ?><span><?= e($genre) ?></span><?php endif; ?>
                    <?php if ($rating !== ''): ?><span><span style="color: var(--yellow);">★</span> <?= e(number_format((float)$rating, 1)) ?>/10</span><?php endif; ?>
                </div>
                <?php if ($desc !== ''): ?><p class="strip-desc"><?= e($desc) ?></p><?php endif; ?>
            </div>
        </section>

        <h2 class="section-title" style="margin-top: 32px;">Chọn Suất Chiếu & Cụm Rạp</h2>

        <?php if (empty($cinemas)): ?>
            <div class="empty-state">Hiện chưa có suất chiếu nào cho phim này.</div>
        <?php else: ?>
            <?php foreach ($cinemas as $cinema): ?>
                <section class="cinema-card">
                    <h3><?= e($cinema['name']) ?></h3>
                    <p class="cinema-addr"><?= e($cinema['address']) ?></p>

                    <?php foreach ($cinema['dates'] as $date => $showtimes): ?>
                        <div class="date-row">
                            <div class="date-label">
                                <?= e(vi_weekday($date)) ?>
                                <small><?= e(vi_date($date)) ?></small>
                            </div>
                            <div class="time-chips">
                                <?php foreach ($showtimes as $st): ?>
                                    <a class="time-chip" href="select_seats.php?showtime_id=<?= (int)$st['id'] ?>">
                                        <strong><?= e(substr($st['time'], 0, 5)) ?></strong>
                                        <small><?= e(vnd($st['price'])) ?>đ</small>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </section>
            <?php endforeach; ?>
        <?php endif; ?>
    <?php endif; ?>
</div>

<?php include 'footer.php'; ?>
