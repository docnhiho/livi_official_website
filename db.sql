-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th1 08, 2024 lúc 03:31 PM
-- Phiên bản máy phục vụ: 10.4.28-MariaDB
-- Phiên bản PHP: 8.0.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `db`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `contact_form`
--

CREATE TABLE `contact_form` (
  `id` bigint(20) NOT NULL,
  `m_email` varchar(100) DEFAULT NULL,
  `m_content` longtext NOT NULL,
  `m_time` bigint(20) DEFAULT NULL,
  `m_id_user` bigint(20) DEFAULT NULL,
  `m_fromlink` varchar(300) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `contact_form`
--

INSERT INTO `contact_form` (`id`, `m_email`, `m_content`, `m_time`, `m_id_user`, `m_fromlink`) VALUES
(4, 'dinhnam2901@gmail.com', 'Mình thấy website hoạt động rất tốt', 1676362733, 1, 'http://websomot.local/admin/contactForm'),
(5, 'dinhnam2901@gmail.com', 'hehe', 1676422863, 1, 'http://websomot.local/admin/postManagement'),
(6, 'dinhnam2901@gmail.com', 'hehehe', 1676436439, 1, 'http://websomot.local/admin/shopProduct');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `param`
--

CREATE TABLE `param` (
  `m_name` varchar(100) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `m_id_group` bigint(20) DEFAULT -1,
  `m_value` text CHARACTER SET utf8 COLLATE utf8_unicode_ci DEFAULT NULL,
  `m_comment` varchar(200) CHARACTER SET utf8 COLLATE utf8_unicode_ci DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `param`
--

INSERT INTO `param` (`m_name`, `m_id_group`, `m_value`, `m_comment`) VALUES
('site_name', 3, 'ten website mới', 'Name of your website'),
('param mới', 3, 'ten website mới', ''),
('website.domain', 5, 'livi.local', 'Domain of website, is only for display purpose.'),
('company.phone', 6, '0967.123.456', ''),
('company.address', 6, 'Số 123, đường Nguyễn Thị Minh Khai, quận 1, TP. Hồ Chí Minh', ''),
('company.name', 6, 'Công ty TNHH Truyền Thông ABC', ''),
('company.email', 6, 'info@mycompany.com', ''),
('website.gaID', 5, '', 'Code of Google Analytics, Ex: G-123456789');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `param_group`
--

CREATE TABLE `param_group` (
  `id` bigint(20) NOT NULL,
  `m_name` varchar(255) NOT NULL,
  `m_note` text DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Đang đổ dữ liệu cho bảng `param_group`
--

INSERT INTO `param_group` (`id`, `m_name`, `m_note`) VALUES
(6, 'Thông tin công ty', ''),
(5, 'Thông tin website', '');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `province_code`
--

CREATE TABLE `province_code` (
  `m_code` int(11) NOT NULL,
  `m_title` varchar(100) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `province_code`
--

INSERT INTO `province_code` (`m_code`, `m_title`) VALUES
(0, ''),
(1, 'Hà Nội'),
(2, 'Thành Phố Hồ Chí Minh'),
(3, 'Hải Phòng'),
(4, 'Đà Nẵng'),
(5, 'Cần thơ'),
(6, 'An Giang'),
(7, 'Bà Rịa vũng Tàu'),
(8, 'Bắc Giang'),
(9, 'Bắc Cạn'),
(10, 'Bạc Liêu'),
(11, 'Bắc Ninh'),
(12, 'Bến Tre'),
(13, 'Bình Định'),
(14, 'Bình Dương'),
(15, 'Bình Phước'),
(16, 'Bình Thuận'),
(17, 'Cà Mau'),
(18, 'Cao Bằng'),
(19, 'Đắc Nông '),
(20, 'ĐắkLắk'),
(21, 'Điện Biên'),
(22, 'Đồng Nai'),
(23, 'Đồng Tháp'),
(24, 'Gia Lai'),
(25, 'Hà Giang'),
(26, 'Hà Nam'),
(27, 'Hà Tĩnh'),
(28, 'Hải Dương'),
(29, 'Hậu Giang  '),
(30, 'Hoà Bình'),
(31, 'Hưng Yên'),
(32, 'Khánh Hoà'),
(33, 'Kiên Giang'),
(34, 'Kon Tum'),
(35, 'Lai Châu'),
(36, 'Lâm Đồng'),
(37, 'Lạng Sơn'),
(38, 'Lào Cai'),
(39, 'Long An'),
(40, 'Nam Định'),
(41, 'Nghệ An'),
(42, 'Ninh Bình'),
(43, 'Ninh Thuận'),
(44, 'Phú Thọ'),
(45, 'Phú Yên'),
(46, 'Quảng Bình'),
(47, 'Quảng Nam'),
(48, 'Quảng Ngãi'),
(49, 'Quảng Ninh'),
(50, 'Quảng Trị'),
(51, 'Sóc Trăng'),
(52, 'Sơn La'),
(53, 'Tây Ninh'),
(54, 'Thái Bình'),
(55, 'Thái Nguyên'),
(56, 'Thanh Hoá'),
(57, 'Thừa Thiên Huế'),
(58, 'Tiền Giang'),
(59, 'Trà Vinh'),
(60, 'Tuyên Quang'),
(61, 'Vĩnh Long'),
(62, 'Vĩnh Phúc'),
(63, 'Yên Bái');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `reset_pass`
--

CREATE TABLE `reset_pass` (
  `id` bigint(20) NOT NULL,
  `m_id_user` bigint(20) NOT NULL,
  `m_token` varchar(256) NOT NULL,
  `m_time` bigint(20) NOT NULL,
  `m_numcheck` tinyint(4) NOT NULL DEFAULT 0
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `sessions`
--

CREATE TABLE `sessions` (
  `recid` bigint(20) NOT NULL,
  `id` varchar(128) NOT NULL,
  `data` text NOT NULL,
  `expires` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `sessions`
--

INSERT INTO `sessions` (`recid`, `id`, `data`, `expires`) VALUES
(10, 'kbvogt3lnlv4sf2pvvp1nvsbd3', 'user-info|a:5:{s:2:\"id\";i:1;s:8:\"username\";s:2:\"u1\";s:4:\"name\";s:12:\"User test 01\";s:4:\"role\";i:2;s:6:\"gender\";i:1;}', 1704810633);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `statistic_access`
--

CREATE TABLE `statistic_access` (
  `id` bigint(20) NOT NULL,
  `m_year` smallint(11) NOT NULL,
  `m_month` tinyint(11) NOT NULL,
  `m_date` tinyint(11) NOT NULL,
  `m_hour` tinyint(11) NOT NULL,
  `m_total` mediumint(11) NOT NULL DEFAULT 0
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `user`
--

CREATE TABLE `user` (
  `id` bigint(20) NOT NULL,
  `m_fb_token` varchar(100) DEFAULT NULL,
  `m_username` varchar(50) DEFAULT NULL,
  `m_password` varchar(200) DEFAULT NULL,
  `m_name` varchar(200) NOT NULL,
  `m_name_search` varchar(100) DEFAULT NULL,
  `m_role` int(11) NOT NULL DEFAULT 1,
  `m_gender` int(11) NOT NULL DEFAULT 1,
  `m_phone` varchar(20) DEFAULT NULL,
  `m_email` varchar(50) DEFAULT NULL,
  `m_birthday` varchar(30) DEFAULT NULL,
  `m_province_code` int(11) DEFAULT NULL,
  `m_address` varchar(100) DEFAULT NULL,
  `m_lock` int(11) DEFAULT 0,
  `m_time_online` int(11) DEFAULT NULL,
  `m_time_create` int(20) DEFAULT NULL,
  `m_file_type` varchar(10) DEFAULT 'gif',
  `m_avata_hide` int(11) NOT NULL DEFAULT 0
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `user`
--

INSERT INTO `user` (`id`, `m_fb_token`, `m_username`, `m_password`, `m_name`, `m_name_search`, `m_role`, `m_gender`, `m_phone`, `m_email`, `m_birthday`, `m_province_code`, `m_address`, `m_lock`, `m_time_online`, `m_time_create`, `m_file_type`, `m_avata_hide`) VALUES
(1, NULL, 'u1', '7c222fb2927d828af22f592134e8932480637c0d', 'Trần Thị Kim Ngân', 'Trầnsss Thịsss Kimsss Ngânsss', 2, 2, '', 'kymngan1003@gmail.com', '1998-03-10', 2, '', 0, 1704721086, NULL, 'jpg', 0);

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `contact_form`
--
ALTER TABLE `contact_form`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `param`
--
ALTER TABLE `param`
  ADD PRIMARY KEY (`m_name`);

--
-- Chỉ mục cho bảng `param_group`
--
ALTER TABLE `param_group`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `province_code`
--
ALTER TABLE `province_code`
  ADD PRIMARY KEY (`m_code`);

--
-- Chỉ mục cho bảng `reset_pass`
--
ALTER TABLE `reset_pass`
  ADD PRIMARY KEY (`id`),
  ADD KEY `m_id_user` (`m_id_user`);

--
-- Chỉ mục cho bảng `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`recid`),
  ADD UNIQUE KEY `id` (`id`);

--
-- Chỉ mục cho bảng `statistic_access`
--
ALTER TABLE `statistic_access`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`);
ALTER TABLE `user` ADD FULLTEXT KEY `m_name_search` (`m_name_search`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `contact_form`
--
ALTER TABLE `contact_form`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT cho bảng `param_group`
--
ALTER TABLE `param_group`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT cho bảng `reset_pass`
--
ALTER TABLE `reset_pass`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT cho bảng `sessions`
--
ALTER TABLE `sessions`
  MODIFY `recid` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT cho bảng `statistic_access`
--
ALTER TABLE `statistic_access`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `user`
--
ALTER TABLE `user`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
