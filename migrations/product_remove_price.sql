-- Migration: Xóa cột price khỏi bảng products
-- Sản phẩm bắt buộc phải có gói (product_variant), giá lấy từ gói

-- Chạy: mysql -u root account_shop < migrations/product_remove_price.sql
-- Hoặc chạy lệnh sau trong phpMyAdmin/MySQL:

ALTER TABLE products DROP COLUMN price;
