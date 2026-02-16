-- Migration: Xóa cột description khỏi product_info
-- Mô tả sau khi mua nằm ở product_variant.description_after_buy

ALTER TABLE product_info DROP COLUMN description;
