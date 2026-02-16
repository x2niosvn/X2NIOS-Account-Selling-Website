-- Thêm ưu tiên, phân loại, ghi chú nội bộ và mẫu trả lời nhanh cho ticket

-- Ưu tiên + phân loại ticket
ALTER TABLE tickets
  ADD COLUMN priority TINYINT NOT NULL DEFAULT 1 COMMENT '1=bình thường, 2=cao, 3=gấp' AFTER status,
  ADD COLUMN category VARCHAR(100) DEFAULT NULL COMMENT 'Loại lỗi (VD: Không đăng nhập được, Tài khoản bị khóa...)' AFTER priority;

-- Ghi chú nội bộ cho thread tin nhắn
ALTER TABLE ticket_messages
  ADD COLUMN is_internal TINYINT NOT NULL DEFAULT 0 COMMENT '1=ghi chú nội bộ, user không nhìn thấy' AFTER is_support;

-- Bảng mẫu trả lời nhanh cho support
CREATE TABLE IF NOT EXISTS ticket_canned_replies (
  id INT NOT NULL AUTO_INCREMENT,
  title VARCHAR(150) NOT NULL,
  body TEXT NOT NULL,
  is_active TINYINT NOT NULL DEFAULT 1,
  sort_order INT NOT NULL DEFAULT 0,
  PRIMARY KEY (id),
  KEY idx_active_sort (is_active, sort_order)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

