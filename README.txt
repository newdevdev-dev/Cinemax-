CineMax – chức năng 1 đến 12

Cài đặt trên XAMPP
1. Chép toàn bộ thư mục này vào C:\xampp\htdocs\chucnang1-12 (đổi tên thư mục khác cũng được, khu admin tự nhận đường dẫn).
2. Mở phpMyAdmin tại localhost/phpmyadmin, tạo database tên cinemax_db, chọn collation utf8mb4_general_ci.
3. Import cinemax_db.sql trong thư mục này. Nếu đã có database cinemax_db với dữ liệu cần giữ, hãy sao lưu trước khi import.
4. Chạy thêm update_showtimes.sql (phpMyAdmin > chọn cinemax_db > tab SQL) để tạo suất chiếu cho 7 ngày tới tính từ hôm nay.
5. Bật Apache và MySQL trong XAMPP. MySQL phải nghe cổng 3307 (nếu MySQL của bạn dùng cổng khác, đặt biến môi trường CINEMAX_DB_PORT).
6. Mở http://localhost/chucnang1-12/ (trang khách) hoặc http://localhost/chucnang1-12/admin/login.php (trang quản trị).

Cấu hình mặc định trong db.php và config/database.php: host 127.0.0.1, user root, mật khẩu trống, database cinemax_db, cổng 3307. Có thể đặt biến môi trường CINEMAX_DB_HOST, CINEMAX_DB_USER, CINEMAX_DB_PASSWORD, CINEMAX_DB_NAME, CINEMAX_DB_PORT để đổi cấu hình.

Phần thanh toán hiện là bản demo: tạo đơn ở trạng thái “Chờ thanh toán”; chưa kết nối MoMo/ZaloPay/thẻ thật vì cần thông tin merchant/API từ đơn vị thanh toán. Lịch chiếu trong cinemax_db.sql chỉ có 03–06/11/2026 nên đã qua; lịch đã qua sẽ không hiện để đặt vé. Hãy chạy update_showtimes.sql (bước 4) hoặc thêm suất chiếu tương lai trong trang admin để dùng chức năng 7–11.

Tài khoản mẫu trong SQL: dat.nvt@email.com (admin), luc.lk@email.com, thanh.vt@email.com hoặc vana@email.com; mật khẩu ban đầu 123456. Đổi mật khẩu sau khi đăng nhập để bảo mật.
