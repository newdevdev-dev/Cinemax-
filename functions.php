<?php
/**
 * Hàm dùng chung cho toàn bộ giao diện CineMax.
 * Được nạp tự động từ db.php và header.php (require_once nên không bị nạp trùng).
 */

/* Tên các cột "tùy chọn" của bảng movies. Nếu bảng của bạn đặt tên khác,
   chỉ cần thêm tên cột vào mảng tương ứng. Cột nào không có thì phần đó
   trên giao diện tự ẩn đi (không hiển thị dữ liệu giả). */
const MOVIE_RATING_KEYS = ['rating', 'imdb_rating', 'score', 'avg_rating'];
const MOVIE_GENRE_KEYS  = ['genre', 'genres', 'category', 'movie_type'];
const MOVIE_DESC_KEYS   = ['description', 'synopsis', 'summary', 'plot', 'overview'];
const MOVIE_FORMAT_KEYS = ['format', 'movie_format', 'screen_format'];

/** Escape HTML ngắn gọn. */
function e($value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

/** Lấy giá trị đầu tiên không rỗng trong danh sách cột; không có thì trả về $default. */
function mf(array $row, array $keys, $default = '')
{
    foreach ($keys as $k) {
        if (isset($row[$k]) && trim((string)$row[$k]) !== '') {
            return $row[$k];
        }
    }
    return $default;
}

/** Định dạng tiền Việt: 90.000 */
function vnd($amount): string
{
    return number_format((float)$amount, 0, ',', '.');
}

/** Thứ trong tuần bằng tiếng Việt, từ chuỗi ngày Y-m-d. */
function vi_weekday(string $date): string
{
    $names = ['Chủ Nhật', 'Thứ Hai', 'Thứ Ba', 'Thứ Tư', 'Thứ Năm', 'Thứ Sáu', 'Thứ Bảy'];
    $ts = strtotime($date);
    return $ts ? $names[(int)date('w', $ts)] : '';
}

/** Ngày dạng dd/mm/YYYY. */
function vi_date(string $date): string
{
    $ts = strtotime($date);
    return $ts ? date('d/m/Y', $ts) : $date;
}

/** Độ dài chuỗi UTF-8 (không cần extension mbstring). */
function ulen(string $s): int
{
    return (int)preg_match_all('/./us', $s);
}

/** Ngắt tiêu đề phim thành nhiều dòng ngắn để vẽ lên poster dự phòng. */
function poster_wrap_title(string $title, int $maxChars = 14, int $maxLines = 5): array
{
    $words = preg_split('/\s+/u', trim($title), -1, PREG_SPLIT_NO_EMPTY) ?: [];
    $lines = [];
    $current = '';
    foreach ($words as $w) {
        $try = $current === '' ? $w : $current . ' ' . $w;
        if ($current !== '' && ulen($try) > $maxChars) {
            $lines[] = $current;
            $current = $w;
        } else {
            $current = $try;
        }
    }
    if ($current !== '') {
        $lines[] = $current;
    }
    if (count($lines) > $maxLines) {
        $lines = array_slice($lines, 0, $maxLines);
        $lines[$maxLines - 1] = rtrim($lines[$maxLines - 1], '.,: ') . '…';
    }
    return $lines ?: ['CINEMAX'];
}

/**
 * Poster dự phòng: ảnh SVG (data URI) có nền gradient tối + tên phim.
 * Dùng khi phim chưa có poster_url hoặc đường dẫn ảnh bị lỗi,
 * nên giao diện không bao giờ hiện ô ảnh trống / icon ảnh vỡ.
 */
function poster_fallback(array $movie): string
{
    $title = trim((string)($movie['title'] ?? '')) ?: 'CINEMAX';
    $id = (int)($movie['movie_id'] ?? 0);

    // Các cặp màu tối, hợp với nền xanh navy của giao diện.
    $palettes = [
        ['#2b3170', '#0e1130'],
        ['#5c1828', '#19070f'],
        ['#124d57', '#061c21'],
        ['#4f3b12', '#1a1305'],
        ['#40215f', '#150a24'],
        ['#1f3f66', '#09152a'],
    ];
    [$c1, $c2] = $palettes[$id % count($palettes)];

    $lines = poster_wrap_title($title);
    $longest = max(array_map('ulen', $lines));
    $size = (int)max(20, min(34, floor(236 / max(1, $longest * 0.6))));
    $lh = (int)round($size * 1.22);
    $total = $lh * count($lines);
    $startY = (int)round(225 - $total / 2 + $size * 0.82);

    $text = '';
    foreach ($lines as $i => $line) {
        $text .= sprintf(
            '<text x="150" y="%d" text-anchor="middle" font-size="%d" font-weight="700" fill="#ffffff">%s</text>',
            $startY + $i * $lh,
            $size,
            htmlspecialchars($line, ENT_XML1 | ENT_QUOTES, 'UTF-8')
        );
    }
    $barY = $startY - $size - 18;

    $svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 300 450" width="300" height="450" '
        . 'font-family="Segoe UI, Roboto, Helvetica, Arial, sans-serif">'
        . '<defs><linearGradient id="g" x1="0" y1="0" x2="1" y2="1">'
        . '<stop offset="0" stop-color="' . $c1 . '"/><stop offset="1" stop-color="' . $c2 . '"/>'
        . '</linearGradient></defs>'
        . '<rect width="300" height="450" fill="url(#g)"/>'
        . '<circle cx="265" cy="60" r="130" fill="#ffffff" fill-opacity="0.05"/>'
        . '<circle cx="10" cy="430" r="160" fill="#000000" fill-opacity="0.22"/>'
        . '<rect x="132" y="' . $barY . '" width="36" height="4" rx="2" fill="#e50914"/>'
        . $text
        . '<text x="150" y="402" text-anchor="middle" font-size="11" font-weight="700" '
        . 'letter-spacing="3" fill="#ffffff" fill-opacity="0.45">CINEMAX</text>'
        . '</svg>';

    return 'data:image/svg+xml;charset=utf-8,' . rawurlencode($svg);
}

/**
 * Đường dẫn poster của một phim, theo thứ tự ưu tiên:
 *  1. Cột poster_url trong database (đường dẫn tương đối hoặc URL đầy đủ)
 *  2. File assets/images/posters/<movie_id>.jpg|jpeg|png|webp
 *  3. Poster dự phòng tự vẽ (SVG)
 */
function poster_src(array $movie): string
{
    $url = trim((string)($movie['poster_url'] ?? ''));
    if ($url !== '') {
        if (preg_match('#^(https?:)?//#i', $url)) {
            return $url;
        }
        // Thử đúng đường dẫn ghi trong DB, rồi thử trong thư mục posters theo tên file
        foreach ([$url, 'assets/images/posters/' . basename($url)] as $rel) {
            if (is_file(__DIR__ . '/' . $rel)) {
                return $rel;
            }
        }
    }
    $id = (int)($movie['movie_id'] ?? 0);
    if ($id > 0) {
        foreach (['jpg', 'jpeg', 'png', 'webp'] as $ext) {
            $rel = "assets/images/posters/{$id}.{$ext}";
            if (is_file(__DIR__ . '/' . $rel)) {
                return $rel;
            }
        }
    }
    return poster_fallback($movie);
}

/**
 * Ảnh món ăn (cột foods.image). Ưu tiên uploads/foods/ (nơi admin upload),
 * rồi đến assets/images/foods/; không có file thì trả về chuỗi rỗng.
 */
function food_src(array $food): string
{
    $img = basename(trim((string)($food['image'] ?? '')));
    if ($img === '') {
        return '';
    }
    foreach (['uploads/foods/', 'assets/images/foods/'] as $dir) {
        if (is_file(__DIR__ . '/' . $dir . $img)) {
            return $dir . rawurlencode($img);
        }
    }
    return '';
}

/** Thẻ <img> poster; nếu ảnh lỗi (sai đường dẫn, mất file) sẽ tự chuyển sang poster dự phòng. */
function poster_img(array $movie, string $class = 'movie-poster'): string
{
    $src = poster_src($movie);
    $alt = 'Poster phim ' . ($movie['title'] ?? '');
    $onerror = '';
    if (strpos($src, 'data:image/svg+xml') !== 0) {
        $onerror = ' onerror="this.onerror=null;this.src=\'' . poster_fallback($movie) . '\'"';
    }
    return '<img src="' . e($src) . '" alt="' . e($alt) . '" class="' . e($class) . '" loading="lazy"' . $onerror . '>';
}
