-- Chạy file này trong phpMyAdmin (tab SQL, chọn database cinemax_db) nếu KHÔNG muốn import lại cả cinemax_db.sql.
-- Xóa các suất chiếu đã qua chưa có vé, rồi tạo suất chiếu mới cho 7 ngày tới (tính từ hôm nay).
DELETE FROM showtimes
 WHERE show_date < CURDATE()
   AND showtime_id NOT IN (SELECT showtime_id FROM tickets);

INSERT INTO showtimes (movie_id, room_id, show_date, start_time, end_time, base_price, status)
SELECT m.movie_id, 9, DATE_ADD(CURDATE(), INTERVAL d.n DAY), t.st, t.en, 75000.00, 1
FROM (SELECT 0 n UNION SELECT 1 UNION SELECT 2 UNION SELECT 3 UNION SELECT 4 UNION SELECT 5 UNION SELECT 6) d
JOIN (SELECT 2 movie_id UNION SELECT 5) m
JOIN (SELECT '09:00:00' st, '12:10:00' en UNION SELECT '14:00:00','17:10:00' UNION SELECT '19:30:00','22:40:00') t
WHERE NOT EXISTS (
  SELECT 1 FROM showtimes s
  WHERE s.movie_id=m.movie_id AND s.room_id=9
    AND s.show_date=DATE_ADD(CURDATE(), INTERVAL d.n DAY) AND s.start_time=t.st
);

UPDATE movies SET poster_url='assets/images/posters/2.jpg' WHERE movie_id=2;
