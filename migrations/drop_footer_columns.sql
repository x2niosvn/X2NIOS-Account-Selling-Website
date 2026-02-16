-- Xóa 3 cột footer không dùng nữa
ALTER TABLE site_settings DROP COLUMN footer_text;
ALTER TABLE site_settings DROP COLUMN footer_about;
ALTER TABLE site_settings DROP COLUMN footer_contact;
