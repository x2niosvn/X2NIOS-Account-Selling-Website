-- Chạy file này nếu đã có database - thêm bảng product_variant
USE account_shop;

CREATE TABLE IF NOT EXISTS product_variant (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT NOT NULL,
    name VARCHAR(100) NOT NULL COMMENT 'VD: 1 tháng, 1 tuần, 1 ngày',
    price DECIMAL(12,2) NOT NULL,
    sort_order INT DEFAULT 0,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    INDEX idx_product (product_id)
) ENGINE=InnoDB;

-- Dữ liệu mẫu (tùy chọn)
INSERT IGNORE INTO product_variant (product_id, name, price, sort_order) VALUES 
(1, '1 tháng', 25000, 1),
(1, '1 tuần', 10000, 2),
(1, '1 ngày', 5000, 3),
(3, '1 tháng', 30000, 1),
(3, '1 tuần', 12000, 2);
