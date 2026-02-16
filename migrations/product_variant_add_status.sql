-- Thêm cột status vào product_variant để bật/tắt hiển thị gói
-- 0 = ẩn, 1 = hiển thị
ALTER TABLE product_variant ADD COLUMN status TINYINT DEFAULT 1 COMMENT '0=hide, 1=show' AFTER description_after_buy;
UPDATE product_variant SET status = 1 WHERE status IS NULL;
