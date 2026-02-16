<?php
/**
 * Chạy 1 lần để tạo admin: admin / admin123
 * Sau khi chạy xong, xóa file này
 */
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/core/Database.php';

$db = Database::getInstance();
$stmt = $db->query("SELECT id FROM users WHERE username = 'admin'");

if ($stmt->rowCount() === 0) {
    $hash = password_hash('admin123', PASSWORD_DEFAULT);
    $db->prepare("INSERT INTO users (name, username, mail, password, role, status) VALUES (?,?,?,?,?,?)")
       ->execute(['Administrator', 'admin', 'admin@example.com', $hash, 9, 1]);
    echo "Admin đã được tạo: admin / admin123";
} else {
    $db->prepare("UPDATE users SET password = ? WHERE username = 'admin'")
       ->execute([password_hash('admin123', PASSWORD_DEFAULT)]);
    echo "Đã reset mật khẩu admin: admin / admin123";
}
