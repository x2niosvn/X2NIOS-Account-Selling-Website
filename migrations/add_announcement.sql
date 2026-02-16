-- Thông báo toàn màn hình ở trang chủ
ALTER TABLE `site_settings`
  ADD COLUMN `announcement_enabled` tinyint(1) NOT NULL DEFAULT 0 COMMENT '1=bật thông báo trang chủ' AFTER `banner_right_html`,
  ADD COLUMN `announcement_content` text DEFAULT NULL COMMENT 'Nội dung thông báo (HTML được)' AFTER `announcement_enabled`;
