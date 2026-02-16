-- Thêm cấu hình cron hỗ trợ + email template + cài đặt thông báo support

ALTER TABLE site_settings
  ADD COLUMN cron_support_token VARCHAR(64) DEFAULT NULL COMMENT 'Token bí mật cho URL cron xử lý ticket hỗ trợ' AFTER cron_topup_secret,
  ADD COLUMN ticket_auto_close_days INT NOT NULL DEFAULT 1 COMMENT 'Số ngày auto đóng ticket đã trả lời nếu user không phản hồi' AFTER cron_support_token,
  ADD COLUMN cron_support_notify_token VARCHAR(64) DEFAULT NULL COMMENT 'Token bí mật cho URL cron thông báo support' AFTER ticket_auto_close_days;

CREATE TABLE IF NOT EXISTS email_templates (
  id INT NOT NULL AUTO_INCREMENT,
  template_key VARCHAR(100) NOT NULL,
  name VARCHAR(150) NOT NULL,
  subject VARCHAR(200) NOT NULL,
  body_html TEXT NOT NULL,
  is_active TINYINT NOT NULL DEFAULT 1,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uk_template_key (template_key)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS support_notification_settings (
  id INT NOT NULL AUTO_INCREMENT,
  user_id INT NOT NULL,
  channel TINYINT NOT NULL DEFAULT 0 COMMENT '0=none,1=email,2=discord,3=both',
  discord_webhook_url VARCHAR(500) DEFAULT NULL,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_user (user_id),
  KEY idx_channel (channel)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

