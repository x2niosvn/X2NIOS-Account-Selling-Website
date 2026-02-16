-- Migration: Bỏ price, thêm variant_id vào product_info
-- Chạy từng lệnh nếu báo lỗi (cột đã tồn tại, v.v.)

USE account_shop;

-- 1. Thêm cột variant_id
ALTER TABLE product_info ADD COLUMN variant_id INT DEFAULT NULL COMMENT 'Gói sản phẩm' AFTER product_id;

-- 2. Thêm khóa ngoại (chạy sau khi có bảng product_variant)
ALTER TABLE product_info ADD FOREIGN KEY (variant_id) REFERENCES product_variant(id) ON DELETE SET NULL;

-- 3. Thêm index
ALTER TABLE product_info ADD INDEX idx_product_variant (product_id, variant_id, status);

-- 4. Xóa cột price
ALTER TABLE product_info DROP COLUMN price;
