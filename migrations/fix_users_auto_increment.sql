-- Sửa lỗi AUTO_INCREMENT bảng users (khi bị mất sau ALTER TABLE hoặc lỗi duplicate '1')
-- Chạy file này trong phpMyAdmin hoặc MySQL client.

-- Bước 1: Xóa dòng id = 0 nếu có (do insert lỗi khi mất AUTO_INCREMENT)
DELETE FROM users WHERE id = 0;

-- Bước 2: Đặt AUTO_INCREMENT tiếp theo cao hơn max(id) hiện tại rồi bật lại AUTO_INCREMENT cho cột id
-- (Dùng giá trị an toàn 1000; nếu bảng có ít user thì sau khi chạy xong có thể chạy thêm:
--    SELECT MAX(id)+1 FROM users;
--    ALTER TABLE users AUTO_INCREMENT = <số_vừa_chọn>;   để tránh nhảy id quá xa)
ALTER TABLE users MODIFY id INT(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT = 1000;

-- Nếu muốn đặt AUTO_INCREMENT đúng bằng MAX(id)+1 ngay (không dùng 1000), chạy thủ công:
-- 1. Chạy: SELECT COALESCE(MAX(id), 0) + 1 AS next_id FROM users;
-- 2. Lấy giá trị next_id (ví dụ 4), rồi chạy: ALTER TABLE users AUTO_INCREMENT = 4;
