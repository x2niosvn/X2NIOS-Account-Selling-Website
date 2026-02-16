-- Bảng cài đặt giới thiệu (1 dòng, id=1)
CREATE TABLE IF NOT EXISTS `referral_settings` (
  `id` int(11) NOT NULL DEFAULT 1,
  `enabled` tinyint(1) NOT NULL DEFAULT 1 COMMENT '1=bật chương trình giới thiệu',
  `first_discount_percent` decimal(5,2) NOT NULL DEFAULT 10.00 COMMENT '% giảm cho người dùng mã lần đầu (0-100)',
  `referrer_bonus_percent` decimal(5,2) NOT NULL DEFAULT 5.00 COMMENT '% hoa hồng cho người giới thiệu (theo đơn đầu của người được giới thiệu)',
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `referral_settings` (`id`, `enabled`, `first_discount_percent`, `referrer_bonus_percent`) VALUES (1, 1, 10.00, 5.00)
ON DUPLICATE KEY UPDATE `id` = `id`;

-- Cột bảng users cho referral
ALTER TABLE `users`
  ADD COLUMN `referral_code` varchar(20) DEFAULT NULL COMMENT 'Mã giới thiệu của user (unique)' AFTER `twofa_email_enabled`,
  ADD COLUMN `referred_by` int(11) DEFAULT NULL COMMENT 'user_id của người giới thiệu' AFTER `referral_code`,
  ADD COLUMN `referral_first_discount_used` tinyint(1) NOT NULL DEFAULT 0 COMMENT '1=đã dùng giảm giá lần đầu' AFTER `referred_by`,
  ADD COLUMN `referrer_bonus_paid` tinyint(1) NOT NULL DEFAULT 0 COMMENT '1=đã trả hoa hồng cho người giới thiệu' AFTER `referral_first_discount_used`;

ALTER TABLE `users` ADD UNIQUE KEY `uk_referral_code` (`referral_code`);
ALTER TABLE `users` ADD KEY `idx_referred_by` (`referred_by`);

-- Bảng log hoa hồng giới thiệu (để hiển thị lịch sử)
CREATE TABLE IF NOT EXISTS `referral_log` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `referrer_id` int(11) NOT NULL COMMENT 'user nhận hoa hồng',
  `referred_user_id` int(11) NOT NULL COMMENT 'user được giới thiệu vừa mua lần đầu',
  `order_id` int(11) NOT NULL,
  `amount` decimal(12,2) NOT NULL COMMENT 'Số tiền hoa hồng',
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_referrer` (`referrer_id`),
  KEY `idx_referred` (`referred_user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
