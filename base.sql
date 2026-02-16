-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th2 14, 2026 lúc 04:00 PM
-- Phiên bản máy phục vụ: 10.4.32-MariaDB
-- Phiên bản PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `account_shop`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `captcha_settings`
--

CREATE TABLE `captcha_settings` (
  `id` int(11) NOT NULL DEFAULT 1,
  `provider` varchar(20) NOT NULL DEFAULT 'none' COMMENT 'none, google, cloudflare',
  `google_site_key` varchar(255) DEFAULT '',
  `google_secret_key` varchar(255) DEFAULT '',
  `cf_site_key` varchar(255) DEFAULT '',
  `cf_secret_key` varchar(255) DEFAULT '',
  `enable_login` tinyint(1) NOT NULL DEFAULT 0,
  `enable_register` tinyint(1) NOT NULL DEFAULT 0,
  `enable_buy` tinyint(1) NOT NULL DEFAULT 0,
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `coupons`
--

CREATE TABLE `coupons` (
  `id` int(11) NOT NULL,
  `coupon_code` varchar(50) NOT NULL,
  `discount` decimal(5,2) NOT NULL DEFAULT 0.00 COMMENT 'Phần trăm giảm giá (1-100)',
  `use_limit` int(11) NOT NULL DEFAULT 0 COMMENT '0 = không giới hạn, >0 = số lượt dùng tối đa',
  `one_time` tinyint(1) NOT NULL DEFAULT 0 COMMENT '1 = mỗi user chỉ dùng được 1 lần',
  `start_time` datetime DEFAULT NULL,
  `end_time` datetime DEFAULT NULL,
  `total_used` int(11) NOT NULL DEFAULT 0 COMMENT 'Đếm số lượt đã dùng',
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `referral_settings`
--

CREATE TABLE `referral_settings` (
  `id` int(11) NOT NULL DEFAULT 1,
  `enabled` tinyint(1) NOT NULL DEFAULT 1 COMMENT '1=bật chương trình giới thiệu',
  `first_discount_percent` decimal(5,2) NOT NULL DEFAULT 10.00 COMMENT '% giảm cho người dùng mã lần đầu (0-100)',
  `referrer_bonus_percent` decimal(5,2) NOT NULL DEFAULT 5.00 COMMENT '% hoa hồng cho người giới thiệu',
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `referral_settings` (`id`, `enabled`, `first_discount_percent`, `referrer_bonus_percent`) VALUES (1, 1, 10.00, 5.00);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `referral_log`
--

CREATE TABLE `referral_log` (
  `id` int(11) NOT NULL,
  `referrer_id` int(11) NOT NULL,
  `referred_user_id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `amount` decimal(12,2) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_referrer` (`referrer_id`),
  KEY `idx_referred` (`referred_user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `favorites`
--

CREATE TABLE `favorites` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `login_history`
--

CREATE TABLE `login_history` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `ip` varchar(45) DEFAULT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `login_time` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `login_history`
--

INSERT INTO `login_history` (`id`, `user_id`, `ip`, `user_agent`, `login_time`) VALUES
(1, 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-02-09 03:09:04'),
(2, 1, '::1', 'Mozilla/5.0 (Linux; Android 6.0; Nexus 5 Build/MRA58N) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Mobile Safari/537.36 Edg/144.0.0.0', '2026-02-09 03:18:01'),
(3, 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-02-09 03:20:07'),
(4, 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-02-09 03:57:36'),
(5, 1, '::1', 'Mozilla/5.0 (Linux; Android 6.0; Nexus 5 Build/MRA58N) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Mobile Safari/537.36 Edg/144.0.0.0', '2026-02-09 05:15:21');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `product_info_id` int(11) NOT NULL,
  `price` decimal(12,2) NOT NULL,
  `coupon_code` varchar(50) DEFAULT NULL,
  `discount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `content` text DEFAULT NULL COMMENT 'nội dung tài khoản đã mua',
  `status` tinyint(4) NOT NULL DEFAULT 1 COMMENT '1=hoàn thành, 2=chờ hỗ trợ, 3=đã trả lời',
  `create_time` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `product_id`, `product_info_id`, `price`, `coupon_code`, `discount`, `content`, `status`, `create_time`) VALUES
(1, 1, 2, 4, 15000.00, NULL, 0.00, 'user:spotify|pass:xyz', 1, '2026-02-09 02:46:39'),
(2, 1, 1, 3, 10000.00, NULL, 0.00, 'netflix_week@test.com|pass789', 1, '2026-02-09 02:50:58'),
(3, 1, 3, 5, 30000.00, NULL, 0.00, 'disney@mail.com|disney123', 1, '2026-02-09 03:16:04'),
(4, 1, 3, 7, 12000.00, NULL, 0.00, 'disney_week@mail.com|pass111', 1, '2026-02-14 21:58:50');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `tickets`
--

CREATE TABLE `tickets` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `message` text NOT NULL COMMENT 'Nội dung báo lỗi từ user',
  `status` tinyint(4) NOT NULL DEFAULT 1 COMMENT '1=open, 2=claimed, 3=replied, 4=closed',
  `priority` tinyint(4) NOT NULL DEFAULT 1 COMMENT '1=bình thường, 2=cao, 3=gấp',
  `category` varchar(100) DEFAULT NULL COMMENT 'Loại lỗi (VD: Không đăng nhập được, Tài khoản bị khóa...)',
  `support_id` int(11) DEFAULT NULL COMMENT 'user_id support đang xử lý',
  `reply_message` text DEFAULT NULL COMMENT 'Nội dung trả lời từ support',
  `replied_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `ticket_messages`
--

CREATE TABLE `ticket_messages` (
  `id` int(11) NOT NULL,
  `ticket_id` int(11) NOT NULL,
  `is_support` tinyint(4) NOT NULL DEFAULT 0 COMMENT '0=user, 1=support',
  `is_internal` tinyint(4) NOT NULL DEFAULT 0 COMMENT '1=ghi chú nội bộ, user không nhìn thấy',
  `sender_id` int(11) NOT NULL,
  `body` text NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `ticket_canned_replies`
--

CREATE TABLE `ticket_canned_replies` (
  `id` int(11) NOT NULL,
  `title` varchar(150) NOT NULL,
  `body` text NOT NULL,
  `is_active` tinyint(4) NOT NULL DEFAULT 1,
  `sort_order` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `password_resets`
--

CREATE TABLE `password_resets` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `token` varchar(100) NOT NULL,
  `expires_at` datetime NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(200) NOT NULL,
  `product_type_id` int(11) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `description_image` text DEFAULT NULL COMMENT 'dạng: link,link,link',
  `status` tinyint(4) DEFAULT 1 COMMENT '0=hide, 1=show',
  `create_time` datetime DEFAULT current_timestamp(),
  `update_time` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `products`
--

INSERT INTO `products` (`id`, `name`, `product_type_id`, `image`, `description`, `description_image`, `status`, `create_time`, `update_time`) VALUES
(1, 'Netflix', 2, 'https://static1.moviewebimages.com/wordpress/wp-content/uploads/2024/08/netflix-logo.jpeg', 'Tài khoản Netflix Premium 1 tháng', '', 1, '2026-02-09 02:42:16', '2026-02-09 05:27:47'),
(2, 'Spotify Premium', 2, 'https://1.bp.blogspot.com/-tjEIXFEZQH4/X27qKRkgF0I/AAAAAAAARbg/_FdY209_4lQAJ-E8Y10KaWAtox0Jrs8hQCLcBGAsYHQ/s1600/Sportify%2BPremium.jpg', 'Tài khoản Spotify Premium 3 tháng', '', 1, '2026-02-09 02:42:16', '2026-02-09 05:34:15'),
(3, 'Disney+', 2, 'https://cdn.alza.cz/Foto/ImgGalery/Image/disney-plus-logo_1.jpg', 'Tài khoản Disney+ Premium', '', 1, '2026-02-09 02:42:16', '2026-02-09 05:27:31'),
(4, 'YouTube Premium', 2, 'https://static1.anpoimages.com/wordpress/wp-content/uploads/2024/06/youtube-2-ap24-hero.jpg', 'Tài khoản YouTube Premium 1 tháng', '', 1, '2026-02-09 02:42:16', '2026-02-09 05:33:56'),
(5, 'Genshin Impact', 1, NULL, 'Tài khoản Genshin Impact có sẵn nhân vật', NULL, 1, '2026-02-09 02:42:16', '2026-02-09 02:42:16'),
(6, 'Valorant', 1, NULL, 'Tài khoản Valorant rank', NULL, 1, '2026-02-09 02:42:16', '2026-02-09 02:42:16'),
(7, 'PUBG Mobile', 1, NULL, 'Tài khoản PUBG Mobile skin', NULL, 1, '2026-02-09 02:42:16', '2026-02-09 02:42:16'),
(8, 'Minecraft Java', 1, NULL, 'Tài khoản Minecraft Java Edition', NULL, 1, '2026-02-09 02:42:16', '2026-02-09 02:42:16');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `product_info`
--

CREATE TABLE `product_info` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `variant_id` int(11) DEFAULT NULL COMMENT 'Gói: 1 tháng, 1 tuần... (NULL nếu sản phẩm không có gói)',
  `data` text DEFAULT NULL COMMENT 'nội dung tài khoản/đơn hàng',
  `buytime` datetime DEFAULT NULL,
  `status` tinyint(4) DEFAULT 1 COMMENT '0=sold, 1=available',
  `create_time` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `product_info`
--

INSERT INTO `product_info` (`id`, `product_id`, `variant_id`, `data`, `buytime`, `status`, `create_time`) VALUES
(1, 1, 1, 'email@test.com|password123', NULL, 1, '2026-02-09 02:42:16'),
(2, 1, 1, 'email2@test.com|pass456', NULL, 1, '2026-02-09 02:42:16'),
(3, 1, 2, 'netflix_week@test.com|pass789', '2026-02-09 02:50:58', 0, '2026-02-09 02:42:16'),
(4, 2, NULL, 'user:spotify|pass:xyz', '2026-02-09 02:46:39', 0, '2026-02-09 02:42:16'),
(5, 3, 4, 'disney@mail.com|disney123', '2026-02-09 03:16:04', 0, '2026-02-09 02:42:16'),
(6, 3, 4, 'disney2@mail.com|pass789', NULL, 1, '2026-02-09 02:42:16'),
(7, 3, 5, 'disney_week@mail.com|pass111', '2026-02-14 21:58:50', 0, '2026-02-09 02:42:16'),
(8, 4, NULL, 'yt@email.com|ytpass', NULL, 1, '2026-02-09 02:42:16'),
(9, 5, NULL, 'genshin_user|pass123', NULL, 1, '2026-02-09 02:42:16'),
(10, 5, NULL, 'genshin2|pass456', NULL, 1, '2026-02-09 02:42:16'),
(11, 6, NULL, 'valorant123|valpass', NULL, 1, '2026-02-09 02:42:16'),
(12, 7, NULL, 'pubg_user|pubgpass', NULL, 1, '2026-02-09 02:42:16'),
(13, 8, NULL, 'minecraft@mail.com|mcpass', NULL, 1, '2026-02-09 02:42:16'),
(14, 3, 5, 'dsfsdfsdfdsf\r\nsdfsdfsd\r\nsdfsdfsfsdf', NULL, 1, '2026-02-09 05:28:09'),
(15, 3, 5, 'dfgdfgfd\r\nsdfgdsfsd\r\nsdgsdgs\r\nsdgs', NULL, 1, '2026-02-09 05:28:35'),
(16, 3, 5, '2026-02-09  1:42:10 0 [Note] InnoDB: Mutexes and rw_locks use Windows interlocked functions\r\n2026-02-09  1:42:10 0 [Note] InnoDB: Uses event mutexes\r\n2026-02-09  1:42:10 0 [Note] InnoDB: Compressed tables use zlib 1.3', NULL, 1, '2026-02-09 05:28:48');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `product_type`
--

CREATE TABLE `product_type` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `product_type`
--

INSERT INTO `product_type` (`id`, `name`, `description`) VALUES
(1, 'Game', 'Tài khoản game'),
(2, 'Streaming', 'Tài khoản Netflix, Spotify...');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `product_variant`
--

CREATE TABLE `product_variant` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL COMMENT 'VD: 1 tháng, 1 tuần, 1 ngày',
  `price` decimal(12,2) NOT NULL,
  `sort_order` int(11) DEFAULT 0,
  `description_after_buy` text DEFAULT NULL COMMENT 'Mô tả/hướng dẫn hiển thị sau khi mua',
  `status` tinyint(4) DEFAULT 1 COMMENT '0=hide, 1=show'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `product_variant`
--

INSERT INTO `product_variant` (`id`, `product_id`, `name`, `price`, `sort_order`, `description_after_buy`, `status`) VALUES
(1, 1, '1 tháng', 25000.00, 1, 'Hướng dẫn sử dụng:\n• Đăng nhập tại: netflix.com\n• Email và mật khẩu đã gửi ở phần Nội dung tài khoản phía trên\n• Nên đổi mật khẩu sau khi đăng nhập\n• Gói có hiệu lực theo thời gian đã chọn (1 tháng/1 tuần/1 ngày)\n\nLưu ý: Không chia sẻ tài khoản với người khác. Mọi thắc mắc vui lòng liên hệ Support.', 1),
(2, 1, '1 tuần', 10000.00, 2, 'Hướng dẫn sử dụng:\n• Đăng nhập tại: netflix.com\n• Email và mật khẩu đã gửi ở phần Nội dung tài khoản phía trên\n• Nên đổi mật khẩu sau khi đăng nhập\n• Gói có hiệu lực theo thời gian đã chọn (1 tháng/1 tuần/1 ngày)\n\nLưu ý: Không chia sẻ tài khoản với người khác. Mọi thắc mắc vui lòng liên hệ Support.', 1),
(3, 1, '1 ngày', 5000.00, 3, 'Hướng dẫn sử dụng:\n• Đăng nhập tại: netflix.com\n• Email và mật khẩu đã gửi ở phần Nội dung tài khoản phía trên\n• Nên đổi mật khẩu sau khi đăng nhập\n• Gói có hiệu lực theo thời gian đã chọn (1 tháng/1 tuần/1 ngày)\n\nLưu ý: Không chia sẻ tài khoản với người khác. Mọi thắc mắc vui lòng liên hệ Support.', 1),
(4, 3, '1 tháng', 30000.00, 1, 'Hướng dẫn sử dụng:\n• Đăng nhập tại: netflix.com\n• Email và mật khẩu đã gửi ở phần Nội dung tài khoản phía trên\n• Nên đổi mật khẩu sau khi đăng nhập\n• Gói có hiệu lực theo thời gian đã chọn (1 tháng/1 tuần/1 ngày)\n\nLưu ý: Không chia sẻ tài khoản với người khác. Mọi thắc mắc vui lòng liên hệ Support.', 1),
(5, 3, '1 tuần', 12000.00, 2, 'Hướng dẫn sử dụng:\n• Đăng nhập tại: netflix.com\n• Email và mật khẩu đã gửi ở phần Nội dung tài khoản phía trên\n• Nên đổi mật khẩu sau khi đăng nhập\n• Gói có hiệu lực theo thời gian đã chọn (1 tháng/1 tuần/1 ngày)\n\nLưu ý: Không chia sẻ tài khoản với người khác. Mọi thắc mắc vui lòng liên hệ Support.', 1),
(6, 4, '1 tháng', 15000.00, 0, 'ok', 1),
(7, 2, '1 tháng', 15000.00, 0, 'ok', 1);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `product_reviews`
--

CREATE TABLE `product_reviews` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `product_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `stars` tinyint(1) NOT NULL DEFAULT 5 COMMENT '1-5',
  `comment` varchar(50) NOT NULL DEFAULT '',
  `create_time` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_product` (`user_id`,`product_id`),
  KEY `product_id` (`product_id`),
  KEY `create_time` (`create_time`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `site_settings`
--

CREATE TABLE `site_settings` (
  `id` int(11) NOT NULL DEFAULT 1,
  `site_title` varchar(100) NOT NULL DEFAULT 'X2NIOS' COMMENT 'Title trang web',
  `site_description` text DEFAULT NULL COMMENT 'Meta description SEO',
  `site_keywords` varchar(255) DEFAULT '' COMMENT 'Meta keywords SEO',
  `home_title` varchar(200) NOT NULL COMMENT 'Tiêu đề hero trang chủ',
  `home_subtitle` varchar(500) DEFAULT NULL COMMENT 'Mô tả phụ trang chủ',
  `social_facebook` varchar(255) DEFAULT '',
  `social_telegram` varchar(255) DEFAULT '',
  `social_zalo` varchar(255) DEFAULT '',
  `social_discord` varchar(255) DEFAULT '',
  `social_twitter` varchar(255) DEFAULT '',
  `social_youtube` varchar(255) DEFAULT '',
  `social_tiktok` varchar(255) DEFAULT '',
  `logo_url` varchar(500) DEFAULT '' COMMENT 'URL logo header',
  `favicon_url` varchar(500) DEFAULT '' COMMENT 'URL favicon',
  `banner_enabled` tinyint(1) NOT NULL DEFAULT 0 COMMENT '1=bật banner 2 bên',
  `banner_left_type` varchar(10) NOT NULL DEFAULT 'image' COMMENT 'image hoặc html',
  `banner_left_image_url` varchar(500) DEFAULT '',
  `banner_left_link` varchar(500) DEFAULT '',
  `banner_left_html` text DEFAULT NULL,
  `banner_right_type` varchar(10) NOT NULL DEFAULT 'image',
  `banner_right_image_url` varchar(500) DEFAULT '',
  `banner_right_link` varchar(500) DEFAULT '',
  `banner_right_html` text DEFAULT NULL,
  `announcement_enabled` tinyint(1) NOT NULL DEFAULT 0 COMMENT '1=bật thông báo trang chủ',
  `announcement_content` text DEFAULT NULL COMMENT 'Nội dung thông báo (HTML được)',
  `low_stock_threshold` int(11) NOT NULL DEFAULT 2 COMMENT 'Cảnh báo khi số lượng còn <= giá trị này',
  `discord_webhook_url` varchar(500) DEFAULT NULL COMMENT 'Webhook Discord gửi thông báo',
  `cron_stock_token` varchar(64) DEFAULT NULL COMMENT 'Token bí mật cho URL cron check hàng',
  `cron_topup_secret` varchar(64) DEFAULT NULL COMMENT 'Key bí mật cho URL cron nạp tiền',
  `cron_support_token` varchar(64) DEFAULT NULL COMMENT 'Token bí mật cho URL cron xử lý ticket hỗ trợ',
  `ticket_auto_close_days` int(11) NOT NULL DEFAULT 1 COMMENT 'Số ngày auto đóng ticket đã trả lời nếu user không phản hồi',
  `cron_support_notify_token` varchar(64) DEFAULT NULL COMMENT 'Token bí mật cho URL cron thông báo support',
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `site_settings`
--

INSERT INTO `site_settings` (`id`, `site_title`, `site_description`, `site_keywords`, `home_title`, `home_subtitle`, `social_facebook`, `social_telegram`, `social_zalo`, `social_discord`, `social_twitter`, `social_youtube`, `social_tiktok`, `logo_url`, `favicon_url`, `banner_enabled`, `banner_left_type`, `banner_left_image_url`, `banner_left_link`, `banner_left_html`, `banner_right_type`, `banner_right_image_url`, `banner_right_link`, `banner_right_html`, `announcement_enabled`, `announcement_content`, `low_stock_threshold`, `discord_webhook_url`, `cron_stock_token`, `cron_topup_secret`, `cron_support_token`, `ticket_auto_close_days`, `cron_support_notify_token`, `updated_at`) VALUES
(1, 'X2NIOS', '', '', 'Mua tài khoản giá rẻ', 'Netflix, Spotify, Game và nhiều tài khoản khác với giá ưu đãi', 'https://web.facebook.com/AnhNamDen.IT/', 'https://web.telegram.org/k/#@x2nios', '', '', '', '', '', '', '', 0, 'image', '', '', NULL, 'image', '', '', NULL, 0, NULL, 2, NULL, NULL, NULL, NULL, 1, NULL, '2026-02-09 05:27:04');
-- Cấu trúc bảng cho bảng `email_templates`
--

CREATE TABLE `email_templates` (
  `id` int(11) NOT NULL,
  `template_key` varchar(100) NOT NULL,
  `name` varchar(150) NOT NULL,
  `subject` varchar(200) NOT NULL,
  `body_html` text NOT NULL,
  `is_active` tinyint(4) NOT NULL DEFAULT 1,
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `support_notification_settings`
--

CREATE TABLE `support_notification_settings` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `channel` tinyint(4) NOT NULL DEFAULT 0 COMMENT '0=none,1=email,2=discord,3=both',
  `discord_webhook_url` varchar(500) DEFAULT NULL,
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `smtp_accounts`
--

CREATE TABLE `smtp_accounts` (
  `id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `from_email` varchar(255) NOT NULL,
  `from_name` varchar(255) NOT NULL,
  `daily_sent` int(11) NOT NULL DEFAULT 0,
  `last_sent_date` date DEFAULT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `smtp_settings`
--

CREATE TABLE `smtp_settings` (
  `id` int(11) NOT NULL DEFAULT 1,
  `host` varchar(255) NOT NULL DEFAULT '',
  `port` int(11) NOT NULL DEFAULT 587,
  `username` varchar(255) NOT NULL DEFAULT '',
  `password` varchar(255) NOT NULL DEFAULT '',
  `encryption` varchar(20) NOT NULL DEFAULT 'tls' COMMENT 'none, ssl, tls',
  `from_email` varchar(255) NOT NULL DEFAULT '',
  `from_name` varchar(255) NOT NULL DEFAULT '',
  `auth` tinyint(1) NOT NULL DEFAULT 1,
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `topup_pending`
--

CREATE TABLE `topup_pending` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `add_info` varchar(50) NOT NULL COMMENT 'Mã random để check trong description',
  `created_at` datetime DEFAULT current_timestamp(),
  `expires_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `topup_pending`
--

INSERT INTO `topup_pending` (`id`, `user_id`, `add_info`, `created_at`, `expires_at`) VALUES
(12, 1, 'NE45DCCX', '2026-02-09 04:44:26', '2026-02-09 05:44:26');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `topup_settings`
--

CREATE TABLE `topup_settings` (
  `id` int(11) NOT NULL DEFAULT 1,
  `account_number` varchar(20) NOT NULL DEFAULT '',
  `bank_password` varchar(255) NOT NULL DEFAULT '',
  `api_token` varchar(255) NOT NULL DEFAULT '',
  `api_version` varchar(5) DEFAULT 'v1',
  `bank_code` varchar(10) DEFAULT 'MB' COMMENT 'Mã ngân hàng VietQR: MB, VCB, TCB...',
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `topup_settings`
--

INSERT INTO `topup_settings` (`id`, `account_number`, `bank_password`, `api_token`, `api_version`, `bank_code`, `updated_at`) VALUES
(1, '67866866866', 'Hackerx2nios2004', 'ad826ec30d1ef7b5c148c0ae4686ac79', 'v1', 'MB', '2026-02-09 04:20:44');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `topup_transactions`
--

CREATE TABLE `topup_transactions` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `transaction_id` varchar(50) NOT NULL COMMENT 'transactionID từ API',
  `amount` decimal(12,2) NOT NULL,
  `add_info` varchar(50) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `topup_transactions`
--

INSERT INTO `topup_transactions` (`id`, `user_id`, `transaction_id`, `amount`, `add_info`, `description`, `created_at`) VALUES
(1, 1, 'FT26040060185100', 10000.00, '6QQRY6NY', 'CTCP DICH VU DI DONG TRUC TUYEN 117642820502-6QQRY6NY-CHUYEN TIEN-O QCH00075QqN-MOMO117642820502MOMO. TU: M SERVICE JSC', '2026-02-09 04:34:58');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `mail` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `balance` decimal(12,2) DEFAULT 0.00,
  `ip` varchar(45) DEFAULT NULL,
  `create_time` datetime DEFAULT current_timestamp(),
  `update_time` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `role` tinyint(4) DEFAULT 1 COMMENT '1=user, 2=support, 9=admin',
  `status` tinyint(4) DEFAULT 1 COMMENT '0=unactive, 1=active, 2=ban',
  `twofa_email_enabled` tinyint(1) NOT NULL DEFAULT 0 COMMENT '1 = bật 2FA qua email',
  `referral_code` varchar(20) DEFAULT NULL COMMENT 'Mã giới thiệu của user',
  `referred_by` int(11) DEFAULT NULL COMMENT 'user_id người giới thiệu',
  `referral_first_discount_used` tinyint(1) NOT NULL DEFAULT 0,
  `referrer_bonus_paid` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `users`
--

INSERT INTO `users` (`id`, `name`, `username`, `mail`, `password`, `balance`, `ip`, `create_time`, `update_time`, `role`, `status`, `twofa_email_enabled`, `referral_code`, `referred_by`, `referral_first_discount_used`, `referrer_bonus_paid`) VALUES
(1, 'Administrator', 'admin', 'admin@example.com', '$2y$10$BFpxd37KBaM.erwVgUAPPOHitH4fZ8uy4gyYitcYn5w0uzba3eQiu', 943000.00, NULL, '2026-02-09 02:42:16', '2026-02-14 21:58:50', 9, 1, 0, NULL, NULL, 0, 0),
(2, 'Nguyen Xuan Nam', 'x2niosvn', 'nnnonjb@gmail.com', '$2y$10$x0VQWPZYSMqmHCKelsJTiucrW/edMku9fFgeWQDRQrAKxk5EHKLAC', 0.00, '::1', '2026-02-09 03:57:31', '2026-02-09 04:05:35', 1, 1, 0, NULL, NULL, 0, 0);

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `captcha_settings`
--
ALTER TABLE `captcha_settings`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `coupons`
--
ALTER TABLE `coupons`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_coupon_code` (`coupon_code`),
  ADD KEY `idx_time` (`start_time`,`end_time`);

--
-- Chỉ mục cho bảng `favorites`
--
ALTER TABLE `favorites`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `login_history`
--
ALTER TABLE `login_history`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_user` (`user_id`),
  ADD KEY `idx_login_time` (`login_time`);

--
-- Chỉ mục cho bảng `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`),
  ADD KEY `product_info_id` (`product_info_id`),
  ADD KEY `idx_user` (`user_id`),
  ADD KEY `idx_create_time` (`create_time`);

--
-- Chỉ mục cho bảng `tickets`
--
ALTER TABLE `tickets`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_order_id` (`order_id`),
  ADD KEY `idx_user_id` (`user_id`),
  ADD KEY `idx_support_id` (`support_id`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_created_at` (`created_at`);

--
-- Chỉ mục cho bảng `ticket_messages`
--
ALTER TABLE `ticket_messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_ticket_id` (`ticket_id`),
  ADD KEY `idx_created_at` (`created_at`);

--
-- Chỉ mục cho bảng `ticket_canned_replies`
--
ALTER TABLE `ticket_canned_replies`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_active_sort` (`is_active`,`sort_order`);

--
-- Chỉ mục cho bảng `password_resets`
--
ALTER TABLE `password_resets`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_product_type` (`product_type_id`),
  ADD KEY `idx_status` (`status`);

--
-- Chỉ mục cho bảng `product_info`
--
ALTER TABLE `product_info`
  ADD PRIMARY KEY (`id`),
  ADD KEY `variant_id` (`variant_id`),
  ADD KEY `idx_product_status` (`product_id`,`status`),
  ADD KEY `idx_product_variant` (`product_id`,`variant_id`,`status`);

--
-- Chỉ mục cho bảng `product_type`
--
ALTER TABLE `product_type`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_name` (`name`);

--
-- Chỉ mục cho bảng `product_variant`
--
ALTER TABLE `product_variant`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_product` (`product_id`);

--
-- Chỉ mục cho bảng `site_settings`
--
ALTER TABLE `site_settings`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `email_templates`
--
ALTER TABLE `email_templates`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_template_key` (`template_key`);

--
-- Chỉ mục cho bảng `support_notification_settings`
--
ALTER TABLE `support_notification_settings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_user` (`user_id`),
  ADD KEY `idx_channel` (`channel`);

--
-- Chỉ mục cho bảng `smtp_accounts`
--
ALTER TABLE `smtp_accounts`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `smtp_settings`
--
ALTER TABLE `smtp_settings`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `topup_pending`
--
ALTER TABLE `topup_pending`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `idx_add_info` (`add_info`),
  ADD KEY `idx_expires` (`expires_at`);

--
-- Chỉ mục cho bảng `topup_settings`
--
ALTER TABLE `topup_settings`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `topup_transactions`
--
ALTER TABLE `topup_transactions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `transaction_id` (`transaction_id`),
  ADD UNIQUE KEY `uk_transaction_id` (`transaction_id`),
  ADD KEY `idx_user` (`user_id`),
  ADD KEY `idx_created` (`created_at`);

--
-- Chỉ mục cho bảng `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `uk_referral_code` (`referral_code`),
  ADD KEY `idx_username` (`username`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_role` (`role`),
  ADD KEY `idx_referred_by` (`referred_by`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `coupons`
--
ALTER TABLE `coupons`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `favorites`
--
ALTER TABLE `favorites`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `referral_log`
--
ALTER TABLE `referral_log`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `login_history`
--
ALTER TABLE `login_history`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT cho bảng `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT cho bảng `tickets`
--
ALTER TABLE `tickets`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `ticket_messages`
--
ALTER TABLE `ticket_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT cho bảng `ticket_canned_replies`
--
ALTER TABLE `ticket_canned_replies`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `password_resets`
--
ALTER TABLE `password_resets`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT cho bảng `product_info`
--
ALTER TABLE `product_info`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT cho bảng `product_type`
--
ALTER TABLE `product_type`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT cho bảng `product_variant`
--
ALTER TABLE `product_variant`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT cho bảng `product_reviews`
--
ALTER TABLE `product_reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT cho bảng `topup_pending`
--
ALTER TABLE `topup_pending`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT cho bảng `topup_transactions`
--
ALTER TABLE `topup_transactions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT cho bảng `smtp_accounts`
--
ALTER TABLE `smtp_accounts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `email_templates`
--
ALTER TABLE `email_templates`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `support_notification_settings`
--
ALTER TABLE `support_notification_settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
