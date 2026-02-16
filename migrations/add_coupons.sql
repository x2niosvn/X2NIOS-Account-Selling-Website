CREATE TABLE `coupons` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `coupon_code` varchar(50) NOT NULL,
  `discount` decimal(5,2) NOT NULL DEFAULT 0 COMMENT 'Phần trăm giảm giá (1-100)',
  `use_limit` int(11) NOT NULL DEFAULT 0 COMMENT '0 = không giới hạn, >0 = số lượt dùng tối đa',
  `one_time` tinyint(1) NOT NULL DEFAULT 0 COMMENT '1 = mỗi user chỉ dùng được 1 lần',
  `start_time` datetime DEFAULT NULL,
  `end_time` datetime DEFAULT NULL,
  `total_used` int(11) NOT NULL DEFAULT 0 COMMENT 'Đếm số lượt đã dùng',
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_coupon_code` (`coupon_code`),
  KEY `idx_time` (`start_time`,`end_time`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

ALTER TABLE `orders`
  ADD COLUMN `coupon_code` varchar(50) DEFAULT NULL AFTER `price`,
  ADD COLUMN `discount` decimal(12,2) NOT NULL DEFAULT 0 AFTER `coupon_code`;

