-- ============================================================
-- Seed đánh giá ảo để test "Xem thêm" (product_id = 1)
-- Chạy file này trong phpMyAdmin / MySQL.
-- Lưu ý: Bảng product_reviews có UNIQUE (user_id, product_id)
--        nên cần nhiều user khác nhau cho cùng 1 sản phẩm.
-- ============================================================

-- 1) Tạo user ảo (id 3 -> 25). Bỏ qua nếu đã có đủ user hoặc bị trùng id.
-- Password cho tất cả: pass123 (bcrypt)
INSERT IGNORE INTO `users` (`id`, `name`, `username`, `mail`, `password`, `balance`, `role`, `status`, `twofa_email_enabled`, `referral_first_discount_used`, `referrer_bonus_paid`) VALUES
(3, 'User Test 3', 'user3', 'user3@test.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 0, 1, 1, 0, 0, 0),
(4, 'User Test 4', 'user4', 'user4@test.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 0, 1, 1, 0, 0, 0),
(5, 'User Test 5', 'user5', 'user5@test.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 0, 1, 1, 0, 0, 0),
(6, 'User Test 6', 'user6', 'user6@test.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 0, 1, 1, 0, 0, 0),
(7, 'User Test 7', 'user7', 'user7@test.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 0, 1, 1, 0, 0, 0),
(8, 'User Test 8', 'user8', 'user8@test.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 0, 1, 1, 0, 0, 0),
(9, 'User Test 9', 'user9', 'user9@test.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 0, 1, 1, 0, 0, 0),
(10, 'User Test 10', 'user10', 'user10@test.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 0, 1, 1, 0, 0, 0),
(11, 'User Test 11', 'user11', 'user11@test.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 0, 1, 1, 0, 0, 0),
(12, 'User Test 12', 'user12', 'user12@test.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 0, 1, 1, 0, 0, 0),
(13, 'User Test 13', 'user13', 'user13@test.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 0, 1, 1, 0, 0, 0),
(14, 'User Test 14', 'user14', 'user14@test.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 0, 1, 1, 0, 0, 0),
(15, 'User Test 15', 'user15', 'user15@test.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 0, 1, 1, 0, 0, 0),
(16, 'User Test 16', 'user16', 'user16@test.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 0, 1, 1, 0, 0, 0),
(17, 'User Test 17', 'user17', 'user17@test.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 0, 1, 1, 0, 0, 0),
(18, 'User Test 18', 'user18', 'user18@test.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 0, 1, 1, 0, 0, 0),
(19, 'User Test 19', 'user19', 'user19@test.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 0, 1, 1, 0, 0, 0),
(20, 'User Test 20', 'user20', 'user20@test.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 0, 1, 1, 0, 0, 0),
(21, 'User Test 21', 'user21', 'user21@test.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 0, 1, 1, 0, 0, 0),
(22, 'User Test 22', 'user22', 'user22@test.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 0, 1, 1, 0, 0, 0),
(23, 'User Test 23', 'user23', 'user23@test.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 0, 1, 1, 0, 0, 0),
(24, 'User Test 24', 'user24', 'user24@test.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 0, 1, 1, 0, 0, 0),
(25, 'User Test 25', 'user25', 'user25@test.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 0, 1, 1, 0, 0, 0);

-- 2) Đánh giá ảo cho product_id = 1 (nhiều user -> nhiều dòng, test "Xem thêm")
-- Bỏ qua nếu (user_id, product_id) đã tồn tại. Đổi product_id nếu muốn test sản phẩm khác.
INSERT IGNORE INTO `product_reviews` (`product_id`, `user_id`, `stars`, `comment`, `create_time`) VALUES
(1, 2, 5, 'Mua ổn, giao nhanh', NOW() - INTERVAL 1 DAY),
(1, 3, 4, 'Tốt', NOW() - INTERVAL 2 DAY),
(1, 4, 5, 'Rất hài lòng', NOW() - INTERVAL 3 DAY),
(1, 5, 3, 'Bình thường', NOW() - INTERVAL 4 DAY),
(1, 6, 5, 'Ngon', NOW() - INTERVAL 5 DAY),
(1, 7, 4, 'Được', NOW() - INTERVAL 6 DAY),
(1, 8, 5, 'Ok', NOW() - INTERVAL 7 DAY),
(1, 9, 2, 'Chưa ổn lắm', NOW() - INTERVAL 8 DAY),
(1, 10, 5, 'Hài lòng', NOW() - INTERVAL 9 DAY),
(1, 11, 4, 'Tạm được', NOW() - INTERVAL 10 DAY),
(1, 12, 5, 'Good', NOW() - INTERVAL 11 DAY),
(1, 13, 5, 'Dùng ổn', NOW() - INTERVAL 12 DAY),
(1, 14, 4, 'Khá tốt', NOW() - INTERVAL 13 DAY),
(1, 15, 5, 'Đúng mô tả', NOW() - INTERVAL 14 DAY),
(1, 16, 3, 'Bình thường', NOW() - INTERVAL 15 DAY),
(1, 17, 5, 'Nên mua', NOW() - INTERVAL 16 DAY),
(1, 18, 4, 'Ok', NOW() - INTERVAL 17 DAY),
(1, 19, 5, 'Rất tốt', NOW() - INTERVAL 18 DAY),
(1, 20, 5, 'Giao dịch nhanh', NOW() - INTERVAL 19 DAY),
(1, 21, 4, 'Hài lòng', NOW() - INTERVAL 20 DAY),
(1, 22, 5, 'Tốt', NOW() - INTERVAL 21 DAY),
(1, 23, 5, 'Đáng tiền', NOW() - INTERVAL 22 DAY),
(1, 24, 4, 'Ổn', NOW() - INTERVAL 23 DAY),
(1, 25, 5, 'Sẽ mua lại', NOW() - INTERVAL 24 DAY);

-- Sau khi chạy: mở sản phẩm id=1 trên web, sẽ thấy 5 đánh giá đầu + nút "Xem thêm đánh giá".
