<?php
require_once 'db.php';

$status_filter = trim($_GET['status'] ?? '');
$q             = trim($_GET['q'] ?? '');
$genre_filter  = filter_input(INPUT_GET, 'genre', FILTER_VALIDATE_INT) ?: 0;
$is_home       = ($status_filter === '' && $q === '' && $genre_filter === 0);

/* ---------- Lấy danh sách phim ---------- */
$sql = "SELECT DISTINCT m.* FROM movies m";
$where = [];
$types = '';
$params = [];
if ($genre_filter > 0) {
    $sql .= ' JOIN movie_genres mg ON mg.movie_id = m.movie_id';
    $where[] = 'mg.genre_id = ?';
    $types .= 'i';
    $params[] = $genre_filter;
}
if ($status_filter !== '') {
    $where[] = "m.status = ?";
    $types .= 's';
    $params[] = $status_filter;
}
if ($q !== '') {
    $where[] = "m.title LIKE ?";
    $types .= 's';
    $params[] = '%' . $q . '%';
}
if ($where) {
    $sql .= " WHERE " . implode(' AND ', $where);
}
$sql .= " ORDER BY m.movie_id";

$stmt = $conn->prepare($sql);
if ($params) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$all = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$genreOptions = $conn->query('SELECT genre_id,genre_name FROM genres ORDER BY genre_name')->fetch_all(MYSQLI_ASSOC);

/* ---------- Chia mục hiển thị ---------- */
$sections = [];
if ($is_home) {
    $coming = array_values(array_filter($all, fn($m) => ($m['status'] ?? '') === 'Sắp chiếu'));
    $now    = array_values(array_filter($all, fn($m) => ($m['status'] ?? '') !== 'Sắp chiếu'));
    if ($now)    $sections[] = ['id' => 'dang-chieu', 'title' => 'Phim Đang Chiếu', 'movies' => $now];
    if ($coming) $sections[] = ['id' => 'sap-chieu',  'title' => 'Phim Sắp Chiếu',  'movies' => $coming];
} else {
        $title = $q !== ''
        ? 'Kết quả tìm kiếm: “' . $q . '”'
        : ($genre_filter>0 ? 'Phim theo thể loại' : (['Đang chiếu' => 'Phim Đang Chiếu', 'Sắp chiếu' => 'Phim Sắp Chiếu'][$status_filter] ?? ('Phim ' . $status_filter)));
    $sections[] = ['id' => 'ket-qua', 'title' => $title, 'movies' => $all];
}

/* ---------- Phim nổi bật (điểm cao nhất; không có cột điểm thì lấy phim đầu) ---------- */
$featured = null;
if ($is_home && $all) {
    $pool = $sections ? $sections[0]['movies'] : $all;
    $featured = $pool[0];
    $best = -1;
    foreach ($pool as $m) {
        $r = (float)mf($m, MOVIE_RATING_KEYS, 0);
        if ($r > $best) {
            $best = $r;
            $featured = $m;
        }
    }
}

/* ---------- Dữ liệu cho thanh đặt vé nhanh ---------- */
$bk = ['movies' => [], 'showtimes' => []];
if ($is_home) {
    $res = $conn->query(
        "SELECT s.showtime_id, s.movie_id, c.cinema_id, c.cinema_name, s.show_date, s.start_time
         FROM showtimes s
         JOIN rooms r ON s.room_id = r.room_id
         JOIN cinemas c ON r.cinema_id = c.cinema_id
         WHERE s.status = 1 AND s.show_date >= CURDATE() AND r.status=1 AND c.status=1
         ORDER BY s.show_date, s.start_time"
    );
    if ($res) {
        while ($r = $res->fetch_assoc()) {
            $bk['showtimes'][] = [
                'id'          => (int)$r['showtime_id'],
                'movie'       => (int)$r['movie_id'],
                'cinema'      => (int)$r['cinema_id'],
                'cinema_name' => $r['cinema_name'],
                'date'        => $r['show_date'],
                'time'        => substr($r['start_time'], 0, 5),
            ];
        }
    }
    $has_show = array_unique(array_column($bk['showtimes'], 'movie'));
    foreach ($all as $m) {
        if (in_array((int)$m['movie_id'], $has_show, true)) {
            $bk['movies'][] = ['id' => (int)$m['movie_id'], 'title' => $m['title']];
        }
    }
}

$page_title = $q !== '' ? 'Tìm kiếm: ' . $q . ' - CineMax' : 'CineMax - Hệ Thống Đặt Vé Xem Phim';
include 'header.php';
?>

<?php if ($featured): ?>
    <?php
        $f_rating = mf($featured, MOVIE_RATING_KEYS, '');
        $f_format = mf($featured, MOVIE_FORMAT_KEYS, '');
        $f_desc   = mf($featured, MOVIE_DESC_KEYS, '');
        $f_link   = 'select_showtime.php?movie_id=' . (int)$featured['movie_id'];
    ?>
    <section class="hero" aria-label="Phim nổi bật">
        <div class="hero-inner">
            <div class="hero-poster"><?= poster_img($featured, 'hero-poster-img') ?></div>
            <div class="hero-text">
                <span class="hero-flag">Phim Nổi Bật</span>
                <h1 class="hero-title"><?= e($featured['title']) ?></h1>
                <div class="hero-meta">
                    <?php if (!empty($featured['age_limit'])): ?><span class="age-badge"><?= e($featured['age_limit']) ?></span><?php endif; ?>
                    <?php if (!empty($featured['duration'])): ?><span>Thời lượng: <?= e($featured['duration']) ?> phút</span><?php endif; ?>
                    <?php if ($f_rating !== ''): ?><span>Đánh giá: <?= e(number_format((float)$f_rating, 1)) ?>/10</span><?php endif; ?>
                    <?php if ($f_format !== ''): ?><span>Định dạng: <?= e($f_format) ?></span><?php endif; ?>
                </div>
                <?php if ($f_desc !== ''): ?><p class="hero-desc"><?= e($f_desc) ?></p><?php endif; ?>
                <div class="hero-actions">
                    <a href="<?= e($f_link) ?>" class="btn-red">Mua Vé Ngay</a>
                    <a href="detail.php?id=<?= (int)$featured['movie_id'] ?>" class="btn-outline">Xem Chi Tiết</a>
                </div>
            </div>
        </div>
    </section>
<?php endif; ?>

<?php if ($is_home): ?>
    <section class="container booking-wrap" id="dat-ve" aria-label="Đặt vé nhanh">
        <form class="booking-bar" id="quick-booking" onsubmit="return false;">
            <div class="field">
                <label for="bk-movie">1. Chọn Phim</label>
                <select id="bk-movie" class="select"><option value="">-- Chọn phim --</option></select>
            </div>
            <div class="field">
                <label for="bk-cinema">2. Chọn Rạp</label>
                <select id="bk-cinema" class="select" disabled><option value="">-- Chọn cụm rạp --</option></select>
            </div>
            <div class="field">
                <label for="bk-date">3. Chọn Ngày</label>
                <select id="bk-date" class="select" disabled><option value="">-- Chọn ngày xem --</option></select>
            </div>
            <div class="field">
                <label for="bk-time">4. Suất Chiếu</label>
                <select id="bk-time" class="select" disabled><option value="">-- Giờ chiếu --</option></select>
            </div>
            <div class="field field-action">
                <button type="button" id="bk-submit" class="btn-red">Đặt Vé</button>
            </div>
        </form>
        <p class="booking-error" id="bk-error" role="alert" hidden>Vui lòng chọn đủ phim, rạp, ngày và giờ chiếu.</p>
        <?php if (empty($bk['movies'])): ?>
            <p class="booking-error" role="status">Hiện chưa có suất chiếu nào từ hôm nay trở đi. Hãy import <code>update_showtimes.sql</code> (hoặc thêm suất chiếu mới) trong phpMyAdmin.</p>
        <?php endif; ?>
    </section>
<?php endif; ?>

<div class="container filter-container" id="loc-phim">
    <form action="index.php" method="get" class="movie-filter">
        <label for="filter-status">Trạng thái</label>
        <select id="filter-status" name="status" class="select">
            <option value="">Tất cả phim</option>
            <?php foreach (['Đang chiếu','Sắp chiếu'] as $s): ?><option value="<?= e($s) ?>" <?= $status_filter===$s?'selected':'' ?>><?= e($s) ?></option><?php endforeach; ?>
        </select>
        <label for="filter-genre">Thể loại</label>
        <select id="filter-genre" name="genre" class="select"><option value="0">Tất cả thể loại</option><?php foreach($genreOptions as $g): ?><option value="<?= (int)$g['genre_id'] ?>" <?= $genre_filter===(int)$g['genre_id']?'selected':'' ?>><?= e($g['genre_name']) ?></option><?php endforeach; ?></select>
        <input type="search" name="q" value="<?= e($q) ?>" placeholder="Tên phim" class="search-box">
        <button class="btn-red" type="submit">Lọc phim</button>
    </form>
</div>

<div class="container<?= $is_home ? '' : ' page-top' ?>">
    <?php if (!$sections): ?>
        <h2 class="section-title">Phim Đang Chiếu</h2>
        <div class="empty-state">Chưa có phim nào để hiển thị.</div>
    <?php endif; ?>

    <?php foreach ($sections as $sec): ?>
        <h2 class="section-title" id="<?= e($sec['id']) ?>"><?= e($sec['title']) ?></h2>

        <?php if (!$sec['movies']): ?>
            <div class="empty-state">Không tìm thấy phim phù hợp. <a href="index.php">Về trang chủ</a></div>
        <?php else: ?>
            <div class="grid-container">
                <?php foreach ($sec['movies'] as $movie):
                    $rating = mf($movie, MOVIE_RATING_KEYS, '');
                    $genre  = mf($movie, MOVIE_GENRE_KEYS, '');
                    $sub    = $genre !== '' ? $genre : (!empty($movie['duration']) ? $movie['duration'] . ' phút' : '');
                ?>
                    <article class="movie-card">
                        <div class="movie-poster-wrap">
                            <?= poster_img($movie) ?>
                            <?php if (!empty($movie['age_limit'])): ?><span class="age-badge"><?= e($movie['age_limit']) ?></span><?php endif; ?>
                        </div>
                        <div class="movie-info">
                            <div class="movie-title" title="<?= e($movie['title']) ?>"><?= e($movie['title']) ?></div>
                            <div class="movie-meta"><?= e($sub) ?></div>
                            <div class="movie-foot">
                                <?php if ($rating !== ''): ?>
                                    <span class="rating"><span class="star" aria-hidden="true">★</span><?= e(number_format((float)$rating, 1)) ?></span>
                                <?php else: ?>
                                    <span></span>
                                <?php endif; ?>
                                <div class="movie-actions"><a href="detail.php?id=<?= (int)$movie['movie_id'] ?>" class="btn-outline btn-sm">Chi tiết</a><a href="select_showtime.php?movie_id=<?= (int)$movie['movie_id'] ?>" class="btn-red btn-sm">Mua Vé</a></div>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    <?php endforeach; ?>
</div>

<?php if ($is_home): ?>
<script>
(function () {
    const DATA = <?= json_encode($bk, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
    const $ = (id) => document.getElementById(id);
    const movieSel = $('bk-movie'), cinemaSel = $('bk-cinema'), dateSel = $('bk-date'), timeSel = $('bk-time');
    const errorBox = $('bk-error');

    const fmtDate = (d) => d.split('-').reverse().join('/');

    function fill(select, placeholder, items) {
        select.innerHTML = '';
        select.add(new Option(placeholder, ''));
        items.forEach((it) => select.add(new Option(it.label, it.value)));
        select.disabled = items.length === 0;
    }

    function unique(list, keyFn) {
        const seen = new Set();
        return list.filter((x) => {
            const k = keyFn(x);
            if (seen.has(k)) return false;
            seen.add(k);
            return true;
        });
    }

    const forMovie  = () => DATA.showtimes.filter((s) => String(s.movie) === movieSel.value);
    const forCinema = () => forMovie().filter((s) => String(s.cinema) === cinemaSel.value);
    const forDate   = () => forCinema().filter((s) => s.date === dateSel.value);

    function resetFrom(level) {
        if (level <= 1) fill(cinemaSel, '-- Chọn cụm rạp --', []);
        if (level <= 2) fill(dateSel, '-- Chọn ngày xem --', []);
        if (level <= 3) fill(timeSel, '-- Giờ chiếu --', []);
    }

    fill(movieSel, DATA.movies.length ? '-- Chọn phim --' : '-- Chưa có suất chiếu --', DATA.movies.map((m) => ({ value: m.id, label: m.title })));
    movieSel.disabled = DATA.movies.length === 0;

    movieSel.addEventListener('change', () => {
        resetFrom(1);
        if (!movieSel.value) return;
        fill(cinemaSel, '-- Chọn cụm rạp --',
            unique(forMovie(), (s) => s.cinema).map((s) => ({ value: s.cinema, label: s.cinema_name })));
    });

    cinemaSel.addEventListener('change', () => {
        resetFrom(2);
        if (!cinemaSel.value) return;
        fill(dateSel, '-- Chọn ngày xem --',
            unique(forCinema(), (s) => s.date).map((s) => ({ value: s.date, label: fmtDate(s.date) })));
    });

    dateSel.addEventListener('change', () => {
        resetFrom(3);
        if (!dateSel.value) return;
        fill(timeSel, '-- Giờ chiếu --', forDate().map((s) => ({ value: s.id, label: s.time })));
    });

    timeSel.addEventListener('change', () => { errorBox.hidden = true; });

    $('bk-submit').addEventListener('click', () => {
        if (!timeSel.value) {
            errorBox.hidden = false;
            return;
        }
        window.location.href = 'select_seats.php?showtime_id=' + encodeURIComponent(timeSel.value);
    });
})();
</script>
<?php endif; ?>

<?php include 'footer.php'; ?>
