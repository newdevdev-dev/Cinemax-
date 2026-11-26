CineMax – chức năng 1 đến 12

Cài đặt trên XAMPP
1. Chép toàn bộ thư mục này vào C:\xampp\htdocs\chucnang1-12.
2. Mở phpMyAdmin tại localhost/phpmyadmin, tạo database tên cinemax_db, chọn collation utf8mb4_general_ci.
3. Import cinemax_db.sql trong thư mục này. Nếu đã có database cinemax_db với dữ liệu cần giữ, hãy sao lưu trước khi import.
4. Bật Apache và MySQL trong XAMPP. MySQL phải nghe cổng 3307.
5. Mở http://localhost/chucnang1-12/.

Cấu hình mặc định trong db.php: host 127.0.0.1, user root, mật khẩu trống, database cinemax_db, cổng 3307. Có thể đặt biến môi trường CINEMAX_DB_HOST, CINEMAX_DB_USER, CINEMAX_DB_PASSWORD, CINEMAX_DB_NAME, CINEMAX_DB_PORT để đổi cấu hình.

Phần thanh toán hiện là bản demo: tạo đơn ở trạng thái “Chờ thanh toán”; chưa kết nối MoMo/ZaloPay/thẻ thật vì cần thông tin merchant/API từ đơn vị thanh toán. SQL hiện có lịch chiếu 03–06/11/2026; lịch đã qua sẽ không hiện để đặt vé. Thêm suất chiếu tương lai trong database để dùng chức năng 7–11.

Tài khoản mẫu trong SQL: dat.nvt@email.com, luc.lk@email.com, thanh.vt@email.com hoặc vana@email.com; mật khẩu ban đầu 123456. Đổi mật khẩu sau khi đăng nhập để bảo mật.
