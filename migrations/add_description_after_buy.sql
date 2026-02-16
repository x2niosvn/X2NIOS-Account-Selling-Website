-- Thêm cột description_after_buy vào product_variant
USE account_shop;

ALTER TABLE product_variant ADD COLUMN description_after_buy TEXT NULL COMMENT 'Mô tả/hướng dẫn hiển thị sau khi mua' AFTER sort_order;
