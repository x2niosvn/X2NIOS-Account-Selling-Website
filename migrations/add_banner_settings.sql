-- Banner 2 bên: bật/tắt và nội dung (ảnh + link hoặc HTML tùy chỉnh)
ALTER TABLE `site_settings`
  ADD COLUMN `banner_enabled` tinyint(1) NOT NULL DEFAULT 0 COMMENT '1=bật banner 2 bên' AFTER `favicon_url`,
  ADD COLUMN `banner_left_type` varchar(10) NOT NULL DEFAULT 'image' COMMENT 'image hoặc html' AFTER `banner_enabled`,
  ADD COLUMN `banner_left_image_url` varchar(500) DEFAULT '' AFTER `banner_left_type`,
  ADD COLUMN `banner_left_link` varchar(500) DEFAULT '' AFTER `banner_left_image_url`,
  ADD COLUMN `banner_left_html` text DEFAULT NULL AFTER `banner_left_link`,
  ADD COLUMN `banner_right_type` varchar(10) NOT NULL DEFAULT 'image' AFTER `banner_left_html`,
  ADD COLUMN `banner_right_image_url` varchar(500) DEFAULT '' AFTER `banner_right_type`,
  ADD COLUMN `banner_right_link` varchar(500) DEFAULT '' AFTER `banner_right_image_url`,
  ADD COLUMN `banner_right_html` text DEFAULT NULL AFTER `banner_right_link`;
