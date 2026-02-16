-- Thêm cột footer_about, footer_contact cho site_settings (chạy 1 lần)
ALTER TABLE site_settings 
ADD COLUMN footer_about TEXT DEFAULT NULL COMMENT 'Giới thiệu ngắn footer' AFTER footer_text,
ADD COLUMN footer_contact VARCHAR(500) DEFAULT '' COMMENT 'Thông tin liên hệ' AFTER footer_about;
