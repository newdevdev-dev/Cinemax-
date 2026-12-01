-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th10 04, 2026 lúc 03:43 AM
-- Phiên bản máy phục vụ: 10.4.32-MariaDB
-- Phiên bản PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `cinemax_db`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `bookings`
--

CREATE TABLE `bookings` (
  `booking_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `promo_code` varchar(50) DEFAULT NULL,
  `booking_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `total_amount` decimal(10,2) NOT NULL,
  `payment_method` varchar(50) NOT NULL,
  `payment_status` varchar(50) DEFAULT 'Chờ thanh toán',
  `fnb_status` varchar(50) DEFAULT 'Chưa nhận'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `bookings`
--

INSERT INTO `bookings` (`booking_id`, `user_id`, `promo_code`, `booking_date`, `total_amount`, `payment_method`, `payment_status`, `fnb_status`) VALUES
(1, 2, 'CHAOBANMOI', '2026-10-12 04:23:16', 190000.00, 'Momo', 'Đã thanh toán', 'Đã nhận'),
(2, 3, NULL, '2026-10-12 04:23:16', 200000.00, 'Visa', 'Đã thanh toán', 'Chưa nhận'),
(3, 4, NULL, '2026-10-12 04:23:16', 220000.00, 'Thẻ nội địa', 'Chờ thanh toán', 'Chưa nhận'),
(4, 5, 'MOMO30', '2026-10-12 04:23:16', 90000.00, 'Momo', 'Đã thanh toán', 'Đã nhận'),
(5, 3, NULL, '2026-10-12 04:23:16', 150000.00, 'ShopeePay', 'Chờ thanh toán', 'Chưa nhận');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `booking_food_details`
--

CREATE TABLE `booking_food_details` (
  `detail_id` int(11) NOT NULL,
  `booking_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `unit_price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `booking_food_details`
--

INSERT INTO `booking_food_details` (`detail_id`, `booking_id`, `product_id`, `quantity`, `unit_price`) VALUES
(1, 1, 1, 1, 65000.00),
(2, 2, 2, 1, 85000.00),
(4, 4, 4, 1, 30000.00);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `cinemas`
--

CREATE TABLE `cinemas` (
  `cinema_id` int(11) NOT NULL,
  `cinema_name` varchar(150) NOT NULL,
  `address` varchar(255) NOT NULL,
  `city` varchar(50) NOT NULL,
  `status` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `cinemas`
--

INSERT INTO `cinemas` (`cinema_id`, `cinema_name`, `address`, `city`, `status`) VALUES
(1, 'CineMax Landmark 81', 'Tầng B1, Vincom Center Landmark 81', 'TP.HCM', 1),
(2, 'CineMax Vạn Hạnh Mall', 'Tầng 5, Vạn Hạnh Mall, Quận 10', 'TP.HCM', 1),
(3, 'CineMax Saigon Centre', 'Tầng 4, Saigon Centre, Quận 1', 'TP.HCM', 1),
(4, 'CineMax Thảo Điền', 'Tầng 3, Vincom Mega Mall Thảo Điền', 'TP.HCM', 1),
(5, 'CineMax Gò Vấp', 'Tầng 4, Emart Gò Vấp', 'TP.HCM', 1);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `foods`
--

CREATE TABLE `foods` (
  `product_id` int(11) NOT NULL,
  `product_name` varchar(150) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `status` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `foods`
--

INSERT INTO `foods` (`product_id`, `product_name`, `description`, `image`, `price`, `status`) VALUES
(1, 'Combo 1 Bắp 1 Nước', '1 Bắp lớn vị phô mai + 1 Coca cỡ lớn', '1793691986_6ae99152927e1.jpg', 65000.00, 1),
(2, 'Combo 1 Bắp 2 Nước', '1 Bắp lớn vị caramel + 2 Coca cỡ lớn', '1793691977_6ae99149b11ca.jpg', 85000.00, 1),
(4, 'Nước ngọt Coca Cola', '1 Ly Coca Cola size L', '1793692037_6ae9918538ed2.jpg', 30000.00, 1),
(6, 'sting', 'sting', '1793692152_6ae991f87ec47.jpg', 20000.00, 1);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `genres`
--

CREATE TABLE `genres` (
  `genre_id` int(11) NOT NULL,
  `genre_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `genres`
--

INSERT INTO `genres` (`genre_id`, `genre_name`) VALUES
(1, 'Hành động'),
(2, 'Viễn tưởng'),
(3, 'Phiêu lưu'),
(4, 'Tâm lý'),
(5, 'Hoạt hình');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `movies`
--

CREATE TABLE `movies` (
  `movie_id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `duration` int(11) NOT NULL,
  `director` varchar(100) DEFAULT NULL,
  `cast` text DEFAULT NULL,
  `age_limit` varchar(10) NOT NULL,
  `release_date` date DEFAULT NULL,
  `trailer_url` varchar(255) DEFAULT NULL,
  `poster_url` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `status` varchar(20) DEFAULT 'Đang chiếu'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `movies`
--

INSERT INTO `movies` (`movie_id`, `title`, `duration`, `director`, `cast`, `age_limit`, `release_date`, `trailer_url`, `poster_url`, `description`, `status`) VALUES
(1, 'Dune: Part Two', 166, 'Denis Villeneuve', 'Timothée Chalamet, Zendaya', 'T18', '2026-03-01', 'https://youtube.com/trailer1', 'poster1.jpg', 'Tiếp tục hành trình của Paul Atreides...', 'Đang chiếu'),
(2, 'Avatar: Lửa Và Tro Tàn', 190, 'James Cameron', 'Sam Worthington, Zoe Saldana', 'T16', '2026-05-10', 'https://youtube.com/trailer2', 'assets/images/posters/2.jpg', 'Khám phá bộ tộc mới trên hành tinh Pandora...', 'Đang chiếu'),
(3, 'Mai', 131, 'Trấn Thành', 'Phương Anh Đào, Tuấn Trần', 'T18', '2024-02-10', 'https://youtube.com/trailer3', 'poster3.jpg', 'Câu chuyện tình đầy cảm xúc...', 'Đang chiếu'),
(4, 'Kung Fu Panda 4', 94, 'Mike Mitchell', 'Jack Black, Awkwafina', 'P', '2024-03-08', 'https://youtube.com/trailer4', 'poster4.jpg', 'Hành trình mới của Thần Long Đại Hiệp...', 'Đang chiếu'),
(5, 'Lật Mặt 7', 138, 'Lý Hải', 'Thanh Hiền, Trương Minh Cường', 'T16', '2024-04-26', 'https://youtube.com/trailer5', 'poster5.jpg', 'Thông điệp sâu sắc về tình cảm gia đình...', 'Đang chiếu');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `movies_backup`
--

CREATE TABLE `movies_backup` (
  `movie_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `poster` varchar(255) DEFAULT 'default_poster.jpg',
  `trailer_url` varchar(255) DEFAULT NULL,
  `genre` varchar(150) NOT NULL,
  `duration` int(11) NOT NULL,
  `release_date` date NOT NULL,
  `rating` decimal(3,1) DEFAULT 0.0,
  `age_limit` varchar(10) DEFAULT 'P',
  `description` text DEFAULT NULL,
  `status` enum('coming_soon','now_showing','ended') DEFAULT 'coming_soon',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `movies_backup`
--

INSERT INTO `movies_backup` (`movie_id`, `title`, `poster`, `trailer_url`, `genre`, `duration`, `release_date`, `rating`, `age_limit`, `description`, `status`, `created_at`) VALUES
(2, 'Mai', '1793624534_6ae889d61cd27.jpg', '', 'Tâm lý, Tình cảm', 131, '2026-02-10', 8.5, 'T18', 'Câu chuyện về cuộc đời và tình yêu của một phụ nữ tên Mai.', 'coming_soon', '2026-11-02 10:24:48'),
(3, 'chi chi em em 3', '1793624482_6ae889a234d47.png', 'https://www.youtube.com/watch?v=glPE--w_NbM', 'Hành Động', 216, '2026-11-20', 8.0, 'P', '', 'now_showing', '2026-11-02 10:34:06');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `movie_genres`
--

CREATE TABLE `movie_genres` (
  `movie_id` int(11) NOT NULL,
  `genre_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `movie_genres`
--

INSERT INTO `movie_genres` (`movie_id`, `genre_id`) VALUES
(1, 1),
(1, 2),
(2, 2),
(3, 4),
(4, 5);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `promotions`
--

CREATE TABLE `promotions` (
  `promo_code` varchar(50) NOT NULL,
  `promo_name` varchar(150) NOT NULL,
  `discount_percent` decimal(5,2) DEFAULT 0.00,
  `max_discount` decimal(10,2) DEFAULT 0.00,
  `start_date` datetime NOT NULL,
  `end_date` datetime NOT NULL,
  `status` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `promotions`
--

INSERT INTO `promotions` (`promo_code`, `promo_name`, `discount_percent`, `max_discount`, `start_date`, `end_date`, `status`) VALUES
('CHAOBANMOI', 'Giảm giá chào thành viên mới', 15.00, 50000.00, '2026-01-01 00:00:00', '2026-12-31 23:59:59', 1),
('CINEMAX10', 'Ưu đãi tháng 12 giảm 10%', 10.00, 30000.00, '2026-12-01 00:00:00', '2027-01-31 23:59:59', 1),
('MOMO30', 'Ưu đãi thanh toán qua Ví MoMo', 20.00, 40000.00, '2026-05-01 00:00:00', '2026-07-31 23:59:59', 1),
('VIETCOMBANK', 'Ưu đãi thẻ ngân hàng VCB', 10.00, 25000.00, '2026-06-10 00:00:00', '2026-12-31 23:59:59', 1),
('VIP50', 'Mã độc quyền cho khách hàng VIP', 25.00, 100000.00, '2026-01-01 00:00:00', '2026-12-31 23:59:59', 1);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `roles`
--

CREATE TABLE `roles` (
  `role_id` varchar(20) NOT NULL,
  `role_name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `roles`
--

INSERT INTO `roles` (`role_id`, `role_name`) VALUES
('ROLE_ADMIN', 'Quản trị viên hệ thống'),
('ROLE_CUSTOMER', 'Khách hàng thành viên'),
('ROLE_MANAGER', 'Quản lý cụm rạp'),
('ROLE_STAFF', 'Nhân viên rạp chiếu'),
('ROLE_VIP', 'Khách hàng VIP');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `rooms`
--

CREATE TABLE `rooms` (
  `room_id` int(11) NOT NULL,
  `cinema_id` int(11) NOT NULL,
  `room_type_id` varchar(20) NOT NULL,
  `room_name` varchar(50) NOT NULL,
  `screen_type` varchar(50) DEFAULT '2D Standard',
  `total_rows` int(11) DEFAULT 6,
  `total_cols` int(11) DEFAULT 8,
  `total_seats` int(11) NOT NULL,
  `status` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `rooms`
--

INSERT INTO `rooms` (`room_id`, `cinema_id`, `room_type_id`, `room_name`, `screen_type`, `total_rows`, `total_cols`, `total_seats`, `status`) VALUES
(3, 2, '3D', 'Phòng 01 - 3D', '3D Digital', 6, 10, 72, 0),
(4, 3, '4DX', 'Phòng 01 - 4DX', '4DX', 4, 6, 60, 0),
(9, 1, '2D', 'Cinemax-A', '2D Standard', 6, 8, 48, 1);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `room_types`
--

CREATE TABLE `room_types` (
  `room_type_id` varchar(20) NOT NULL,
  `type_name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `room_types`
--

INSERT INTO `room_types` (`room_type_id`, `type_name`) VALUES
('2D', 'Phòng chiếu tiêu chuẩn 2D'),
('3D', 'Phòng chiếu hiệu ứng 3D'),
('4DX', 'Phòng chiếu hiệu ứng chuyển động 4DX'),
('GOLDCLASS', 'Phòng chiếu hạng ghế thượng gia Gold Class'),
('IMAX', 'Phòng chiếu màn hình lớn IMAX');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `seats`
--

CREATE TABLE `seats` (
  `seat_id` int(11) NOT NULL,
  `room_id` int(11) NOT NULL,
  `seat_type_id` varchar(20) NOT NULL,
  `seat_row` char(2) NOT NULL,
  `seat_number` int(11) NOT NULL,
  `status` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `seats`
--

INSERT INTO `seats` (`seat_id`, `room_id`, `seat_type_id`, `seat_row`, `seat_number`, `status`) VALUES
(150, 9, 'STANDARD', 'A', 1, 1),
(151, 9, 'STANDARD', 'A', 2, 1),
(152, 9, 'STANDARD', 'A', 3, 1),
(153, 9, 'STANDARD', 'A', 4, 1),
(154, 9, 'STANDARD', 'A', 5, 1),
(155, 9, 'STANDARD', 'A', 6, 1),
(156, 9, 'STANDARD', 'A', 7, 1),
(157, 9, 'STANDARD', 'A', 8, 1),
(158, 9, 'STANDARD', 'B', 1, 1),
(159, 9, 'STANDARD', 'B', 2, 1),
(160, 9, 'STANDARD', 'B', 3, 1),
(161, 9, 'STANDARD', 'B', 4, 1),
(162, 9, 'STANDARD', 'B', 5, 1),
(163, 9, 'STANDARD', 'B', 6, 1),
(164, 9, 'STANDARD', 'B', 7, 1),
(165, 9, 'STANDARD', 'B', 8, 1),
(166, 9, 'VIP', 'C', 1, 1),
(167, 9, 'VIP', 'C', 2, 1),
(168, 9, 'VIP', 'C', 3, 1),
(169, 9, 'VIP', 'C', 4, 1),
(170, 9, 'VIP', 'C', 5, 1),
(171, 9, 'VIP', 'C', 6, 1),
(172, 9, 'VIP', 'C', 7, 1),
(173, 9, 'VIP', 'C', 8, 1),
(174, 9, 'VIP', 'D', 1, 1),
(175, 9, 'VIP', 'D', 2, 1),
(176, 9, 'VIP', 'D', 3, 1),
(177, 9, 'VIP', 'D', 4, 1),
(178, 9, 'VIP', 'D', 5, 1),
(179, 9, 'VIP', 'D', 6, 1),
(180, 9, 'VIP', 'D', 7, 1),
(181, 9, 'VIP', 'D', 8, 1),
(182, 9, 'VIP', 'E', 1, 1),
(183, 9, 'VIP', 'E', 2, 1),
(184, 9, 'VIP', 'E', 3, 1),
(185, 9, 'VIP', 'E', 4, 1),
(186, 9, 'VIP', 'E', 5, 1),
(187, 9, 'VIP', 'E', 6, 1),
(188, 9, 'VIP', 'E', 7, 1),
(189, 9, 'VIP', 'E', 8, 1),
(190, 9, 'SWEETBOX', 'F', 1, 1),
(191, 9, 'SWEETBOX', 'F', 2, 1),
(192, 9, 'SWEETBOX', 'F', 3, 1),
(193, 9, 'SWEETBOX', 'F', 4, 1),
(194, 9, 'SWEETBOX', 'F', 5, 1),
(195, 9, 'SWEETBOX', 'F', 6, 1),
(196, 9, 'SWEETBOX', 'F', 7, 1),
(197, 9, 'SWEETBOX', 'F', 8, 1);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `seat_types`
--

CREATE TABLE `seat_types` (
  `seat_type_id` varchar(20) NOT NULL,
  `seat_type_name` varchar(50) NOT NULL,
  `surcharge` decimal(10,2) DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `seat_types`
--

INSERT INTO `seat_types` (`seat_type_id`, `seat_type_name`, `surcharge`) VALUES
('DELUXE', 'Ghế Deluxe cao cấp', 30000.00),
('SOFA', 'Ghế sofa đôi', 120000.00),
('STANDARD', 'Ghế thường', 0.00),
('SWEETBOX', 'Ghế đôi Sweetbox', 100000.00),
('VIP', 'Ghế VIP', 50000.00);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `showtimes`
--

CREATE TABLE `showtimes` (
  `showtime_id` int(11) NOT NULL,
  `movie_id` int(11) NOT NULL,
  `room_id` int(11) NOT NULL,
  `show_date` date NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `base_price` decimal(10,2) NOT NULL,
  `status` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `showtimes`
--

INSERT INTO `showtimes` (`showtime_id`, `movie_id`, `room_id`, `show_date`, `start_time`, `end_time`, `base_price`, `status`) VALUES
(6, 5, 9, DATE_ADD(CURDATE(), INTERVAL 0 DAY), '18:30:00', '21:03:00', 75000.00, 1),
(7, 2, 9, DATE_ADD(CURDATE(), INTERVAL 0 DAY), '09:00:00', '12:10:00', 75000.00, 1),
(8, 2, 9, DATE_ADD(CURDATE(), INTERVAL 0 DAY), '14:00:00', '17:10:00', 75000.00, 1),
(9, 2, 9, DATE_ADD(CURDATE(), INTERVAL 0 DAY), '19:30:00', '22:40:00', 75000.00, 1),
(10, 1, 9, DATE_ADD(CURDATE(), INTERVAL 0 DAY), '20:00:00', '22:46:00', 75000.00, 1),
(11, 5, 9, DATE_ADD(CURDATE(), INTERVAL 1 DAY), '18:30:00', '21:03:00', 75000.00, 1),
(12, 2, 9, DATE_ADD(CURDATE(), INTERVAL 1 DAY), '09:00:00', '12:10:00', 75000.00, 1),
(13, 2, 9, DATE_ADD(CURDATE(), INTERVAL 1 DAY), '14:00:00', '17:10:00', 75000.00, 1),
(14, 2, 9, DATE_ADD(CURDATE(), INTERVAL 1 DAY), '19:30:00', '22:40:00', 75000.00, 1),
(15, 1, 9, DATE_ADD(CURDATE(), INTERVAL 1 DAY), '20:00:00', '22:46:00', 75000.00, 1),
(16, 5, 9, DATE_ADD(CURDATE(), INTERVAL 2 DAY), '18:30:00', '21:03:00', 75000.00, 1),
(17, 2, 9, DATE_ADD(CURDATE(), INTERVAL 2 DAY), '09:00:00', '12:10:00', 75000.00, 1),
(18, 2, 9, DATE_ADD(CURDATE(), INTERVAL 2 DAY), '14:00:00', '17:10:00', 75000.00, 1),
(19, 2, 9, DATE_ADD(CURDATE(), INTERVAL 2 DAY), '19:30:00', '22:40:00', 75000.00, 1),
(20, 1, 9, DATE_ADD(CURDATE(), INTERVAL 2 DAY), '20:00:00', '22:46:00', 75000.00, 1),
(21, 5, 9, DATE_ADD(CURDATE(), INTERVAL 3 DAY), '18:30:00', '21:03:00', 75000.00, 1),
(22, 2, 9, DATE_ADD(CURDATE(), INTERVAL 3 DAY), '09:00:00', '12:10:00', 75000.00, 1),
(23, 2, 9, DATE_ADD(CURDATE(), INTERVAL 3 DAY), '14:00:00', '17:10:00', 75000.00, 1),
(24, 2, 9, DATE_ADD(CURDATE(), INTERVAL 3 DAY), '19:30:00', '22:40:00', 75000.00, 1),
(25, 1, 9, DATE_ADD(CURDATE(), INTERVAL 3 DAY), '20:00:00', '22:46:00', 75000.00, 1),
(26, 5, 9, DATE_ADD(CURDATE(), INTERVAL 4 DAY), '18:30:00', '21:03:00', 75000.00, 1),
(27, 2, 9, DATE_ADD(CURDATE(), INTERVAL 4 DAY), '09:00:00', '12:10:00', 75000.00, 1),
(28, 2, 9, DATE_ADD(CURDATE(), INTERVAL 4 DAY), '14:00:00', '17:10:00', 75000.00, 1),
(29, 2, 9, DATE_ADD(CURDATE(), INTERVAL 4 DAY), '19:30:00', '22:40:00', 75000.00, 1),
(30, 1, 9, DATE_ADD(CURDATE(), INTERVAL 4 DAY), '20:00:00', '22:46:00', 75000.00, 1),
(31, 5, 9, DATE_ADD(CURDATE(), INTERVAL 5 DAY), '18:30:00', '21:03:00', 75000.00, 1),
(32, 2, 9, DATE_ADD(CURDATE(), INTERVAL 5 DAY), '09:00:00', '12:10:00', 75000.00, 1),
(33, 2, 9, DATE_ADD(CURDATE(), INTERVAL 5 DAY), '14:00:00', '17:10:00', 75000.00, 1),
(34, 2, 9, DATE_ADD(CURDATE(), INTERVAL 5 DAY), '19:30:00', '22:40:00', 75000.00, 1),
(35, 1, 9, DATE_ADD(CURDATE(), INTERVAL 5 DAY), '20:00:00', '22:46:00', 75000.00, 1),
(36, 5, 9, DATE_ADD(CURDATE(), INTERVAL 6 DAY), '18:30:00', '21:03:00', 75000.00, 1),
(37, 2, 9, DATE_ADD(CURDATE(), INTERVAL 6 DAY), '09:00:00', '12:10:00', 75000.00, 1),
(38, 2, 9, DATE_ADD(CURDATE(), INTERVAL 6 DAY), '14:00:00', '17:10:00', 75000.00, 1),
(39, 2, 9, DATE_ADD(CURDATE(), INTERVAL 6 DAY), '19:30:00', '22:40:00', 75000.00, 1),
(40, 1, 9, DATE_ADD(CURDATE(), INTERVAL 6 DAY), '20:00:00', '22:46:00', 75000.00, 1);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `tickets`
--

CREATE TABLE `tickets` (
  `ticket_id` int(11) NOT NULL,
  `booking_id` int(11) NOT NULL,
  `showtime_id` int(11) NOT NULL,
  `seat_id` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `checkin_code` varchar(100) NOT NULL,
  `use_status` varchar(30) DEFAULT 'Chưa sử dụng'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `role_id` varchar(20) NOT NULL,
  `fullname` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(15) NOT NULL,
  `dob` date DEFAULT NULL,
  `gender` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `users`
--

INSERT INTO `users` (`user_id`, `role_id`, `fullname`, `email`, `password`, `phone`, `dob`, `gender`) VALUES
(1, 'ROLE_ADMIN', 'Nguyễn Vũ Thành Đạt', 'dat.nvt@email.com', '123456', '0901111222', '2007-08-07', 'Nam'),
(2, 'ROLE_STAFF', 'Phạm Anh Huy', 'huy.pa@email.com', '123456', '0902222333', '2005-05-15', 'Nam'),
(3, 'ROLE_CUSTOMER', 'Lắc Kí Lúc', 'luc.lk@email.com', '123456', '0903333444', '2004-10-20', 'Nam'),
(4, 'ROLE_CUSTOMER', 'Võ Trí Thanh', 'thanh.vt@email.com', '123456', '0904444555', '2006-12-01', 'Nam'),
(5, 'ROLE_CUSTOMER', 'Nguyễn Văn A', 'vana@email.com', '123456', '0905555666', '2000-01-01', 'Nam');

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`booking_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `promo_code` (`promo_code`);

--
-- Chỉ mục cho bảng `booking_food_details`
--
ALTER TABLE `booking_food_details`
  ADD PRIMARY KEY (`detail_id`),
  ADD KEY `booking_id` (`booking_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Chỉ mục cho bảng `cinemas`
--
ALTER TABLE `cinemas`
  ADD PRIMARY KEY (`cinema_id`);

--
-- Chỉ mục cho bảng `foods`
--
ALTER TABLE `foods`
  ADD PRIMARY KEY (`product_id`);

--
-- Chỉ mục cho bảng `genres`
--
ALTER TABLE `genres`
  ADD PRIMARY KEY (`genre_id`);

--
-- Chỉ mục cho bảng `movies`
--
ALTER TABLE `movies`
  ADD PRIMARY KEY (`movie_id`);

--
-- Chỉ mục cho bảng `movies_backup`
--
ALTER TABLE `movies_backup`
  ADD PRIMARY KEY (`movie_id`);

--
-- Chỉ mục cho bảng `movie_genres`
--
ALTER TABLE `movie_genres`
  ADD PRIMARY KEY (`movie_id`,`genre_id`),
  ADD KEY `genre_id` (`genre_id`);

--
-- Chỉ mục cho bảng `promotions`
--
ALTER TABLE `promotions`
  ADD PRIMARY KEY (`promo_code`);

--
-- Chỉ mục cho bảng `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`role_id`);

--
-- Chỉ mục cho bảng `rooms`
--
ALTER TABLE `rooms`
  ADD PRIMARY KEY (`room_id`),
  ADD KEY `cinema_id` (`cinema_id`),
  ADD KEY `room_type_id` (`room_type_id`);

--
-- Chỉ mục cho bảng `room_types`
--
ALTER TABLE `room_types`
  ADD PRIMARY KEY (`room_type_id`);

--
-- Chỉ mục cho bảng `seats`
--
ALTER TABLE `seats`
  ADD PRIMARY KEY (`seat_id`),
  ADD UNIQUE KEY `uk_room_seat` (`room_id`,`seat_row`,`seat_number`),
  ADD KEY `seat_type_id` (`seat_type_id`);

--
-- Chỉ mục cho bảng `seat_types`
--
ALTER TABLE `seat_types`
  ADD PRIMARY KEY (`seat_type_id`);

--
-- Chỉ mục cho bảng `showtimes`
--
ALTER TABLE `showtimes`
  ADD PRIMARY KEY (`showtime_id`),
  ADD KEY `movie_id` (`movie_id`),
  ADD KEY `room_id` (`room_id`);

--
-- Chỉ mục cho bảng `tickets`
--
ALTER TABLE `tickets`
  ADD PRIMARY KEY (`ticket_id`),
  ADD UNIQUE KEY `checkin_code` (`checkin_code`),
  ADD UNIQUE KEY `uk_showtime_seat` (`showtime_id`,`seat_id`),
  ADD KEY `booking_id` (`booking_id`),
  ADD KEY `seat_id` (`seat_id`);

--
-- Chỉ mục cho bảng `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `phone` (`phone`),
  ADD KEY `role_id` (`role_id`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `bookings`
--
ALTER TABLE `bookings`
  MODIFY `booking_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT cho bảng `booking_food_details`
--
ALTER TABLE `booking_food_details`
  MODIFY `detail_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT cho bảng `cinemas`
--
ALTER TABLE `cinemas`
  MODIFY `cinema_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT cho bảng `foods`
--
ALTER TABLE `foods`
  MODIFY `product_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT cho bảng `genres`
--
ALTER TABLE `genres`
  MODIFY `genre_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT cho bảng `movies`
--
ALTER TABLE `movies`
  MODIFY `movie_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT cho bảng `movies_backup`
--
ALTER TABLE `movies_backup`
  MODIFY `movie_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT cho bảng `rooms`
--
ALTER TABLE `rooms`
  MODIFY `room_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT cho bảng `seats`
--
ALTER TABLE `seats`
  MODIFY `seat_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=198;

--
-- AUTO_INCREMENT cho bảng `showtimes`
--
ALTER TABLE `showtimes`
  MODIFY `showtime_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT cho bảng `tickets`
--
ALTER TABLE `tickets`
  MODIFY `ticket_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT cho bảng `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Các ràng buộc cho các bảng đã đổ
--

--
-- Các ràng buộc cho bảng `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`),
  ADD CONSTRAINT `bookings_ibfk_2` FOREIGN KEY (`promo_code`) REFERENCES `promotions` (`promo_code`);

--
-- Các ràng buộc cho bảng `booking_food_details`
--
ALTER TABLE `booking_food_details`
  ADD CONSTRAINT `booking_food_details_ibfk_1` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`booking_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `booking_food_details_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `foods` (`product_id`);

--
-- Các ràng buộc cho bảng `movie_genres`
--
ALTER TABLE `movie_genres`
  ADD CONSTRAINT `movie_genres_ibfk_1` FOREIGN KEY (`movie_id`) REFERENCES `movies` (`movie_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `movie_genres_ibfk_2` FOREIGN KEY (`genre_id`) REFERENCES `genres` (`genre_id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `rooms`
--
ALTER TABLE `rooms`
  ADD CONSTRAINT `rooms_ibfk_1` FOREIGN KEY (`cinema_id`) REFERENCES `cinemas` (`cinema_id`),
  ADD CONSTRAINT `rooms_ibfk_2` FOREIGN KEY (`room_type_id`) REFERENCES `room_types` (`room_type_id`);

--
-- Các ràng buộc cho bảng `seats`
--
ALTER TABLE `seats`
  ADD CONSTRAINT `seats_ibfk_1` FOREIGN KEY (`room_id`) REFERENCES `rooms` (`room_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `seats_ibfk_2` FOREIGN KEY (`seat_type_id`) REFERENCES `seat_types` (`seat_type_id`);

--
-- Các ràng buộc cho bảng `showtimes`
--
ALTER TABLE `showtimes`
  ADD CONSTRAINT `showtimes_ibfk_1` FOREIGN KEY (`movie_id`) REFERENCES `movies` (`movie_id`),
  ADD CONSTRAINT `showtimes_ibfk_2` FOREIGN KEY (`room_id`) REFERENCES `rooms` (`room_id`);

--
-- Các ràng buộc cho bảng `tickets`
--
ALTER TABLE `tickets`
  ADD CONSTRAINT `tickets_ibfk_1` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`booking_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `tickets_ibfk_2` FOREIGN KEY (`showtime_id`) REFERENCES `showtimes` (`showtime_id`),
  ADD CONSTRAINT `tickets_ibfk_3` FOREIGN KEY (`seat_id`) REFERENCES `seats` (`seat_id`);

--
-- Các ràng buộc cho bảng `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_ibfk_1` FOREIGN KEY (`role_id`) REFERENCES `roles` (`role_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
