<?php
/**
 * Cấu hình chung cho ứng dụng
 */
date_default_timezone_set('Asia/Ho_Chi_Minh');

// ROOT_PATH được định nghĩa trong index.php trước khi load config
if (!defined('ROOT_PATH')) {
    define('ROOT_PATH', __DIR__);
}
define('BASE_URL', 'http://localhost/');

/**
 * Tạo URL sạch
 * url('product/1') -> http://localhost/product/1
 * url('login') -> http://localhost/login
 */
function url(string $path = ''): string {
    $path = trim($path, '/');
    return rtrim(BASE_URL, '/') . ($path ? '/' . $path : '');
}

/**
 * Avatar auto-gen kiểu GitHub (identicon) từ seed (username hoặc id)
 * DiceBear API - không cần key, dùng seed để mỗi user có avatar cố định
 */
function avatar_url(string $seed, int $size = 64): string {
    if ($seed === '') $seed = 'guest';
    return 'https://api.dicebear.com/7.x/identicon/svg?seed=' . rawurlencode($seed) . '&size=' . max(16, min(256, (int) $size));
}

// Database
define('DB_HOST', 'localhost');
define('DB_NAME', 'account_shop');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// Session (giây) - thời gian duy trì đăng nhập
define('SESSION_LIFETIME', 3600); // 1 giờ

// Roles
define('ROLE_USER', 1);
define('ROLE_SUPPORT', 2);
define('ROLE_ADMIN', 9);

// User status
define('STATUS_UNACTIVE', 0);
define('STATUS_ACTIVE', 1);
define('STATUS_BAN', 2);

// Product status
define('PRODUCT_HIDE', 0);
define('PRODUCT_SHOW', 1);

// Product variant status
define('VARIANT_HIDE', 0);
define('VARIANT_SHOW', 1);

// Product info status
define('INFO_SOLD', 0);
define('INFO_AVAILABLE', 1);

// Order status (đơn hàng)
define('ORDER_STATUS_COMPLETED', 1);       // Hoàn thành
define('ORDER_STATUS_AWAITING_SUPPORT', 2); // Chờ hỗ trợ
define('ORDER_STATUS_SUPPORT_REPLIED', 3);  // Đã trả lời (support)

// Ticket status (báo lỗi)
define('TICKET_OPEN', 1);     // Chờ xử lý
define('TICKET_CLAIMED', 2);  // Support đã tiếp nhận
define('TICKET_REPLIED', 3);  // Đã trả lời
define('TICKET_CLOSED', 4);   // Đã đóng

// Cron - đổi key này khi deploy
define('CRON_TOPUP_SECRET', 'x2nios_topup_cron_' . md5('change_me'));
