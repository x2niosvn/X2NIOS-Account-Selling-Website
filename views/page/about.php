<?php
$pageTitle = 'Giới thiệu';
ob_start();
?>

<div class="hero-banner hero-banner-sm mb-4">
    <div class="hero-content">
        <h1 class="hero-title">Giới thiệu về X2NIOS</h1>
        <p class="hero-subtitle">Nền tảng mua bán tài khoản số nhanh, an toàn và minh bạch.</p>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="product-detail-card mb-3">
            <h5 class="mb-3">X2NIOS là gì?</h5>
            <p>X2NIOS là website chuyên cung cấp các loại tài khoản số như Netflix, Spotify, game, và nhiều dịch vụ online khác với mức giá hợp lý, thao tác tự động, hỗ trợ nhanh chóng.</p>
            <p>Chúng tôi tập trung vào trải nghiệm <strong>mua - nhận tài khoản</strong> đơn giản, minh bạch lịch sử đơn hàng, dễ dàng xem lại nội dung tài khoản và được hỗ trợ khi có vấn đề.</p>
        </div>
        <div class="product-detail-card mb-3">
            <h5 class="mb-3">Cam kết của chúng tôi</h5>
            <ul>
                <li>Tài khoản đúng mô tả trong phần thông tin sản phẩm.</li>
                <li>Hệ thống tự động giao dịch, hiển thị đầy đủ lịch sử mua.</li>
                <li>Cơ chế <strong>ticket hỗ trợ</strong> rõ ràng: dễ báo lỗi, dễ theo dõi, có log hội thoại.</li>
                <li>Ưu tiên bảo mật dữ liệu tài khoản và thông tin khách hàng.</li>
            </ul>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="product-detail-card">
            <h6 class="mb-2">Thông tin liên hệ</h6>
            <p class="mb-1"><strong>Website:</strong> <?= htmlspecialchars($siteTitle ?? 'X2NIOS') ?></p>
            <p class="mb-1"><strong>Facebook:</strong> <?= !empty($siteSettings['social_facebook']) ? '<a href="' . htmlspecialchars($siteSettings['social_facebook']) . '" target="_blank" rel="noopener">Fanpage</a>' : 'Đang cập nhật' ?></p>
            <p class="mb-0"><strong>Discord / Telegram:</strong> Xem ở phần mạng xã hội dưới footer.</p>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require ROOT_PATH . '/views/layout.php';

