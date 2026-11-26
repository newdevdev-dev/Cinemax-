<?php
require_once 'db.php';
$movieId=filter_input(INPUT_GET,'id',FILTER_VALIDATE_INT)?:0;
$stmt=$conn->prepare('SELECT * FROM movies WHERE movie_id=?');$stmt->bind_param('i',$movieId);$stmt->execute();$movie=$stmt->get_result()->fetch_assoc();
if(!$movie){http_response_code(404);$page_title='Không tìm thấy phim';include 'header.php';echo '<div class="container page-top"><div class="empty-state">Không tìm thấy phim. <a href="index.php">Về trang chủ</a></div></div>';include 'footer.php';exit;}
$stmt=$conn->prepare('SELECT g.genre_name FROM genres g JOIN movie_genres mg ON mg.genre_id=g.genre_id WHERE mg.movie_id=? ORDER BY g.genre_name');$stmt->bind_param('i',$movieId);$stmt->execute();$genres=$stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$sql="SELECT s.showtime_id,s.show_date,s.start_time,s.end_time,s.base_price,r.room_name,c.cinema_name,c.address FROM showtimes s JOIN rooms r ON r.room_id=s.room_id JOIN cinemas c ON c.cinema_id=r.cinema_id WHERE s.movie_id=? AND s.status=1 AND r.status=1 AND c.status=1 AND s.show_date>=CURDATE() ORDER BY s.show_date,s.start_time";
$stmt=$conn->prepare($sql);$stmt->bind_param('i',$movieId);$stmt->execute();$showtimes=$stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$trailer=trim((string)($movie['trailer_url']??''));$trailerId=null;
if(preg_match('~(?:youtube\.com/(?:watch\?[^#]*?v=|embed/)|youtu\.be/)([A-Za-z0-9_-]{11})~',$trailer,$m))$trailerId=$m[1];
$page_title=$movie['title'].' - CineMax';include 'header.php';
?>
<section class="container page-top">
    <a class="back-link" href="index.php">&larr; Về danh sách phim</a>
    <div class="detail-layout panel">
        <div class="detail-poster"><?= poster_img($movie,'detail-poster-img') ?></div>
        <div class="detail-content"><span class="hero-flag"><?= e($movie['status']) ?></span><h1 class="detail-title"><?= e($movie['title']) ?></h1>
            <div class="detail-facts"><span><?= (int)$movie['duration'] ?> phút</span><span><?= e($movie['age_limit']) ?></span><span><?= $movie['release_date']?e(vi_date($movie['release_date'])):'Ngày chiếu chưa cập nhật' ?></span></div>
            <p><strong>Thể loại:</strong> <?= e($genres?implode(', ',array_column($genres,'genre_name')):'Chưa cập nhật') ?></p>
            <p><strong>Đạo diễn:</strong> <?= e($movie['director']?:'Chưa cập nhật') ?></p><p><strong>Diễn viên:</strong> <?= nl2br(e($movie['cast']?:'Chưa cập nhật')) ?></p>
            <div class="detail-description"><h2>Nội dung phim</h2><p><?= nl2br(e($movie['description']?:'Nội dung phim chưa cập nhật.')) ?></p></div>
            <?php if($showtimes): ?><a class="btn-red" href="select_showtime.php?movie_id=<?= (int)$movieId ?>">Chọn suất chiếu</a><?php endif; ?>
        </div>
    </div>
    <section class="panel detail-section"><h2 class="section-title">Trailer</h2><?php if($trailerId): ?><div class="video-wrap"><iframe src="https://www.youtube-nocookie.com/embed/<?= e($trailerId) ?>" title="Trailer <?= e($movie['title']) ?>" loading="lazy" allowfullscreen></iframe></div><?php elseif($trailer!==''): ?><p class="empty-state">Liên kết trailer trong dữ liệu không đúng định dạng YouTube nên chưa phát được.</p><?php else: ?><p class="empty-state">Phim chưa có trailer.</p><?php endif; ?></section>
    <section class="panel detail-section"><h2 class="section-title">Lịch chiếu</h2><?php if(!$showtimes): ?><p class="empty-state">Chưa có lịch chiếu sắp tới cho phim này.</p><?php else: ?><div class="showtime-grid"><?php foreach($showtimes as $s): ?><a class="time-chip" href="select_seats.php?showtime_id=<?= (int)$s['showtime_id'] ?>"><strong><?= e(vi_date($s['show_date'])) ?> · <?= e(substr($s['start_time'],0,5)) ?></strong><small><?= e($s['cinema_name']) ?> — <?= e($s['room_name']) ?> · <?= vnd($s['base_price']) ?>đ</small></a><?php endforeach; ?></div><?php endif; ?></section>
</section>
<?php include 'footer.php'; ?>
