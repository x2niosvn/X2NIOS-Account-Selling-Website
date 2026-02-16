-- Thêm cột status vào orders: 1=hoàn thành, 2=chờ hỗ trợ, 3=đã trả lời
-- Bảng tickets: báo lỗi sản phẩm (user tạo, support xử lý)

ALTER TABLE orders
  ADD COLUMN status TINYINT NOT NULL DEFAULT 1
  COMMENT '1=hoàn thành, 2=chờ hỗ trợ, 3=đã trả lời'
  AFTER content;

CREATE TABLE IF NOT EXISTS tickets (
  id INT NOT NULL AUTO_INCREMENT,
  order_id INT NOT NULL,
  user_id INT NOT NULL,
  message TEXT NOT NULL COMMENT 'Nội dung báo lỗi từ user',
  status TINYINT NOT NULL DEFAULT 1 COMMENT '1=open, 2=claimed, 3=replied, 4=closed',
  support_id INT NULL COMMENT 'user_id support đang xử lý',
  reply_message TEXT NULL COMMENT 'Nội dung trả lời từ support',
  replied_at DATETIME NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_order_id (order_id),
  KEY idx_user_id (user_id),
  KEY idx_support_id (support_id),
  KEY idx_status (status),
  KEY idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
