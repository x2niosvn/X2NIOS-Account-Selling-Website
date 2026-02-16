-- Cảnh báo sắp hết hàng + Discord webhook + URL cron
ALTER TABLE `site_settings`
  ADD COLUMN `low_stock_threshold` int(11) NOT NULL DEFAULT 2 COMMENT 'Cảnh báo khi số lượng còn <= giá trị này' AFTER `announcement_content`,
  ADD COLUMN `discord_webhook_url` varchar(500) DEFAULT NULL COMMENT 'Webhook Discord để gửi thông báo' AFTER `low_stock_threshold`,
  ADD COLUMN `cron_stock_token` varchar(64) DEFAULT NULL COMMENT 'Token bí mật cho URL cron check hàng' AFTER `discord_webhook_url`,
  ADD COLUMN `cron_topup_secret` varchar(64) DEFAULT NULL COMMENT 'Key bí mật cho URL cron nạp tiền' AFTER `cron_stock_token`;
