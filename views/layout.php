<?php
if (!isset($siteSettings)) {
    require_once ROOT_PATH . '/models/SiteSettings.php';
    try { $siteSettings = (new SiteSettings())->get() ?: []; } catch (Throwable $e) { $siteSettings = []; }
}
$siteTitle = $siteSettings['site_title'] ?? 'X2NIOS';
$siteDesc = $siteSettings['site_description'] ?? '';
$siteKeywords = $siteSettings['site_keywords'] ?? '';
$logoUrl = $siteSettings['logo_url'] ?? '';
$faviconUrl = $siteSettings['favicon_url'] ?? '';
$hasSocial = !empty($siteSettings['social_facebook']) || !empty($siteSettings['social_telegram']) || !empty($siteSettings['social_zalo']) || !empty($siteSettings['social_discord']) || !empty($siteSettings['social_twitter']) || !empty($siteSettings['social_youtube']) || !empty($siteSettings['social_tiktok']);
$bannerEnabled = !empty($siteSettings['banner_enabled']);
if ($bannerEnabled) {
    $bannerLeft = '';
    if (($siteSettings['banner_left_type'] ?? 'image') === 'html' && trim($siteSettings['banner_left_html'] ?? '') !== '') {
        $bannerLeft = $siteSettings['banner_left_html'];
    } elseif (!empty($siteSettings['banner_left_image_url'])) {
        $imgUrl = htmlspecialchars(trim($siteSettings['banner_left_image_url']));
        $link = trim($siteSettings['banner_left_link'] ?? '');
        $bannerLeft = $link !== '' ? '<a href="' . htmlspecialchars($link) . '" target="_blank" rel="noopener"><img src="' . $imgUrl . '" alt="Banner" class="banner-side-img"></a>' : '<img src="' . $imgUrl . '" alt="Banner" class="banner-side-img">';
    }
    if ($bannerLeft === '') $bannerLeft = '<div class="banner-placeholder">Banner trái<br><small>160×600</small></div>';
    $bannerRight = '';
    if (($siteSettings['banner_right_type'] ?? 'image') === 'html' && trim($siteSettings['banner_right_html'] ?? '') !== '') {
        $bannerRight = $siteSettings['banner_right_html'];
    } elseif (!empty($siteSettings['banner_right_image_url'])) {
        $imgUrl = htmlspecialchars(trim($siteSettings['banner_right_image_url']));
        $link = trim($siteSettings['banner_right_link'] ?? '');
        $bannerRight = $link !== '' ? '<a href="' . htmlspecialchars($link) . '" target="_blank" rel="noopener"><img src="' . $imgUrl . '" alt="Banner" class="banner-side-img"></a>' : '<img src="' . $imgUrl . '" alt="Banner" class="banner-side-img">';
    }
    if ($bannerRight === '') $bannerRight = '<div class="banner-placeholder">Banner phải<br><small>160×600</small></div>';
}
$requestPath = trim($_GET['path'] ?? '', '/');
$isHomePage = ($requestPath === '' || $requestPath === 'product');
$showAnnouncement = $isHomePage && !empty($siteSettings['announcement_enabled']) && trim($siteSettings['announcement_content'] ?? '') !== '';

// Badge thông báo: có ticket đã được support trả lời
$hasSupportRepliedTicket = false;
if (!empty($user)) {
    try {
        require_once ROOT_PATH . '/models/Ticket.php';
        $ticketModelNavbar = new Ticket();
        $hasSupportRepliedTicket = $ticketModelNavbar->countRepliedForUser((int)$user['id']) > 0;
    } catch (Throwable $e) {
        $hasSupportRepliedTicket = false;
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars(($pageTitle ?? '') ? $pageTitle . ' - ' . $siteTitle : $siteTitle) ?></title>
    <?php if ($siteDesc): ?><meta name="description" content="<?= htmlspecialchars($siteDesc) ?>"><?php endif; ?>
    <?php if ($siteKeywords): ?><meta name="keywords" content="<?= htmlspecialchars($siteKeywords) ?>"><?php endif; ?>
    <?php if ($faviconUrl): ?><link rel="icon" href="<?= htmlspecialchars($faviconUrl) ?>"><?php endif; ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/notyf@3/notyf.min.css">
    <link rel="stylesheet" href="<?= url('public/css/style.css') ?>">
</head>
<body>
<?php if ($showAnnouncement): ?>
    <div id="homeAnnouncement" class="announcement-fullscreen" role="dialog" aria-modal="true" aria-label="Thông báo">
        <div class="announcement-backdrop"></div>
        <div class="announcement-box">
            <div class="announcement-head">
                <span class="announcement-label">Thông báo</span>
                <button type="button" class="announcement-x" id="announcementCloseX" aria-label="Đóng"><i class="fa-solid fa-times"></i></button>
            </div>
            <div class="announcement-content">
                <?= $siteSettings['announcement_content'] ?>
            </div>
            <div class="announcement-actions">
                <button type="button" class="announcement-btn announcement-btn-secondary" id="announcementHide1h" aria-label="Ẩn trong 1 giờ">
                    <i class="fa-regular fa-clock me-1"></i>Ẩn trong 1 giờ
                </button>
                <button type="button" class="announcement-btn announcement-btn-primary" id="announcementCloseBtn" aria-label="Đã hiểu">
                    Đã hiểu
                </button>
            </div>
        </div>
    </div>
<?php endif; ?>
    <div class="navbar-wrapper">
        <nav class="navbar navbar-expand-lg navbar-custom">
            <div class="container navbar-container">
                <a class="navbar-brand" href="<?= url() ?>"><?php if ($logoUrl): ?><img src="<?= htmlspecialchars($logoUrl) ?>" alt="<?= htmlspecialchars($siteTitle) ?>" height="32" class="d-inline-block align-text-top"><?php else: ?><?= htmlspecialchars($siteTitle) ?><?php endif; ?></a>
                <button class="navbar-toggler navbar-toggler-custom" type="button" id="navbarToggler" aria-label="Menu" aria-expanded="false" aria-controls="navbarNav">
                    <span class="navbar-toggler-bar"></span>
                    <span class="navbar-toggler-bar"></span>
                    <span class="navbar-toggler-bar"></span>
                </button>
                <?php
                $currentPath = trim($_GET['path'] ?? '', '/');
                $reqUri = $_SERVER['REQUEST_URI'] ?? '';
                $reqUri = preg_replace('#\?.*$#', '', $reqUri);
                $reqUri = trim($reqUri, '/');
                if ($currentPath === '' && $reqUri !== '') $currentPath = $reqUri;
                $activeHome = ($currentPath === '' || $currentPath === 'product' || strpos($currentPath, 'product') === 0);
                $activeOrders = (strpos($currentPath, 'orders') !== false);
                $activeTickets = (strpos($currentPath, 'ticket') !== false);
                $activeTopup = (strpos($currentPath, 'topup') !== false);
                $activeLogin = ($currentPath === 'login');
                $activeRegister = ($currentPath === 'register');
                ?>
                <div class="navbar-collapse" id="navbarNav">
                    <div class="navbar-pill-wrap">
                        <ul class="navbar-nav navbar-pill"><?php if (!empty($user)): ?>
                            <li class="nav-item"><a class="nav-link <?= $activeHome ? 'active' : '' ?>" href="<?= url() ?>"><i class="fa-solid fa-house me-1"></i>Trang chủ</a></li>
                            <li class="nav-item"><a class="nav-link <?= $activeOrders ? 'active' : '' ?>" href="<?= url('orders') ?>"><i class="fa-solid fa-clock-rotate-left me-1"></i>Lịch sử mua</a></li>
                            <li class="nav-item nav-item-ticket position-relative">
                                <a class="nav-link <?= $activeTickets ? 'active' : '' ?>" href="<?= url('tickets') ?>"><i class="fa-solid fa-ticket me-1"></i>Yêu cầu hỗ trợ</a>
                                <?php if ($hasSupportRepliedTicket): ?>
                                    <span class="nav-ticket-dot" aria-hidden="true"></span>
                                <?php endif; ?>
                            </li>
                            <li class="nav-item"><a class="nav-link <?= $activeTopup ? 'active' : '' ?>" href="<?= url('topup') ?>"><i class="fa-solid fa-wallet me-1"></i>Nạp tiền</a></li>
                        <?php endif; ?></ul>
                    </div>
                    <ul class="navbar-nav navbar-right">
                        <?php if (empty($user)): ?>
                        <li class="nav-item"><a class="nav-link nav-btn <?= $activeLogin ? 'active' : '' ?>" href="<?= url('login') ?>"><i class="fa-solid fa-right-to-bracket me-1"></i>Đăng nhập</a></li>
                        <li class="nav-item"><a class="nav-link nav-btn nav-btn-primary <?= $activeRegister ? 'active' : '' ?>" href="<?= url('register') ?>"><i class="fa-solid fa-user-plus me-1"></i>Đăng ký</a></li>
                        <?php else: ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link nav-user-badge dropdown-toggle d-flex align-items-center" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <span class="nav-user-left">
                                    <span class="nav-user-avatar"><img src="<?= avatar_url($user['username'] ?? 'guest', 64) ?>" alt="" width="32" height="32" class="nav-user-avatar-img"></span>
                                    <span class="nav-user-info">
                                        <span class="nav-user-name"><?= htmlspecialchars($user['username']) ?></span>
                                        <span class="nav-user-sep"> - </span>
                                        <span class="nav-user-balance"><?= number_format($user['balance']) ?>đ</span>
                                    </span>
                                </span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end dropdown-menu-custom">
                                <li><a class="dropdown-item" href="<?= url('profile') ?>"><i class="fa-solid fa-user me-2"></i>Hồ sơ</a></li>
                                <?php if ((int)($user['role'] ?? 0) >= ROLE_SUPPORT): ?>
                                <li><a class="dropdown-item" href="<?= url('support') ?>"><i class="fa-solid fa-headset me-2"></i>Khu vực Support</a></li>
                                <?php endif; ?>
                                <?php if ((int)($user['role'] ?? 0) >= ROLE_ADMIN): ?>
                                <li><a class="dropdown-item" href="<?= url('admin') ?>"><i class="fa-solid fa-gear me-2"></i>Truy cập Admin</a></li>
                                <?php endif; ?>
                                <li><a class="dropdown-item text-danger" href="<?= url('logout') ?>"><i class="fa-solid fa-right-from-bracket me-2"></i>Đăng xuất</a></li>
                            </ul>
                        </li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
        </nav>
    </div>

    <!-- Mobile sidebar (chỉ hiện trên màn hình nhỏ) -->
    <div class="mobile-sidebar-backdrop" id="mobileSidebarBackdrop" aria-hidden="true"></div>
    <aside class="mobile-sidebar" id="mobileSidebar" aria-label="Menu điều hướng">
        <div class="mobile-sidebar-inner">
            <nav class="mobile-sidebar-nav">
                <?php if (!empty($user)): ?>
                    <a class="mobile-sidebar-link <?= $activeHome ? 'active' : '' ?>" href="<?= url() ?>"><i class="fa-solid fa-house me-2"></i>Trang chủ</a>
                    <a class="mobile-sidebar-link <?= $activeOrders ? 'active' : '' ?>" href="<?= url('orders') ?>"><i class="fa-solid fa-clock-rotate-left me-2"></i>Lịch sử mua</a>
                    <a class="mobile-sidebar-link <?= $activeTickets ? 'active' : '' ?>" href="<?= url('tickets') ?>"><i class="fa-solid fa-ticket me-2"></i>Yêu cầu hỗ trợ<?php if ($hasSupportRepliedTicket): ?><span class="mobile-sidebar-dot"></span><?php endif; ?></a>
                    <a class="mobile-sidebar-link <?= $activeTopup ? 'active' : '' ?>" href="<?= url('topup') ?>"><i class="fa-solid fa-wallet me-2"></i>Nạp tiền</a>
                    <div class="mobile-sidebar-divider"></div>
                    <div class="mobile-sidebar-user">
                        <div class="mobile-sidebar-user-info">
                            <img src="<?= avatar_url($user['username'] ?? 'guest', 64) ?>" alt="" class="mobile-sidebar-avatar" width="44" height="44">
                            <div>
                                <div class="mobile-sidebar-user-name"><?= htmlspecialchars($user['username']) ?></div>
                                <div class="mobile-sidebar-user-balance"><?= number_format($user['balance']) ?>đ</div>
                            </div>
                        </div>
                    </div>
                    <a class="mobile-sidebar-link" href="<?= url('profile') ?>"><i class="fa-solid fa-user me-2"></i>Hồ sơ</a>
                    <?php if ((int)($user['role'] ?? 0) >= ROLE_SUPPORT): ?>
                    <a class="mobile-sidebar-link" href="<?= url('support') ?>"><i class="fa-solid fa-headset me-2"></i>Khu vực Support</a>
                    <?php endif; ?>
                    <?php if ((int)($user['role'] ?? 0) >= ROLE_ADMIN): ?>
                    <a class="mobile-sidebar-link" href="<?= url('admin') ?>"><i class="fa-solid fa-gear me-2"></i>Truy cập Admin</a>
                    <?php endif; ?>
                    <a class="mobile-sidebar-link mobile-sidebar-link-danger" href="<?= url('logout') ?>"><i class="fa-solid fa-right-from-bracket me-2"></i>Đăng xuất</a>
                <?php else: ?>
                    <a class="mobile-sidebar-link <?= $activeLogin ? 'active' : '' ?>" href="<?= url('login') ?>"><i class="fa-solid fa-right-to-bracket me-2"></i>Đăng nhập</a>
                    <a class="mobile-sidebar-link mobile-sidebar-link-primary <?= $activeRegister ? 'active' : '' ?>" href="<?= url('register') ?>"><i class="fa-solid fa-user-plus me-2"></i>Đăng ký</a>
                <?php endif; ?>
            </nav>
        </div>
    </aside>

    <?php if ($bannerEnabled): ?>
    <div class="main-with-banners">
        <aside class="banner-side banner-left d-none d-lg-block" aria-label="Banner trái">
            <div class="banner-side-inner"><?= $bannerLeft ?></div>
        </aside>
        <div class="main-center">
            <main class="container py-4 main-content">
                <?= $content ?? '' ?>
            </main>
        </div>
        <aside class="banner-side banner-right d-none d-lg-block" aria-label="Banner phải">
            <div class="banner-side-inner"><?= $bannerRight ?></div>
        </aside>
    </div>
    <?php else: ?>
    <main class="container py-4 main-content">
        <?= $content ?? '' ?>
    </main>
    <?php endif; ?>

    <div class="footer-wrapper">
        <footer class="site-footer">
            <div class="container">
                <div class="footer-top">
                    <div class="footer-brand">
                        <div class="footer-logo-circle">
                            <?php if (!empty($logoUrl)): ?>
                                <img src="<?= htmlspecialchars($logoUrl) ?>" alt="<?= htmlspecialchars($siteTitle) ?>" class="footer-logo-img">
                            <?php else: ?>
                                <span class="footer-logo-text"><?= mb_strtoupper(mb_substr($siteTitle, 0, 1, 'UTF-8'), 'UTF-8') ?></span>
                            <?php endif; ?>
                        </div>
                        <div class="footer-brand-text">
                            <div class="footer-brand-name"><?= htmlspecialchars($siteTitle) ?></div>
                            <div class="footer-brand-desc"><?= $siteDesc ? htmlspecialchars($siteDesc) : 'Nền tảng dịch vụ số an toàn &amp; nhanh chóng.' ?></div>
                        </div>
                    </div>
                    <div class="footer-links">
                        <a href="<?= url('about') ?>" class="footer-link">Giới thiệu</a>
                        <span class="footer-link-separator">/</span>
                        <a href="<?= url('terms') ?>" class="footer-link">Điều khoản &amp; Chính sách</a>
                    </div>
                    <?php if ($hasSocial): ?>
                    <div class="footer-social">
                        <?php if (!empty($siteSettings['social_facebook'])): ?><a href="<?= htmlspecialchars($siteSettings['social_facebook']) ?>" target="_blank" rel="noopener" title="Facebook"><i class="fa-brands fa-facebook-f"></i></a><?php endif; ?>
                        <?php if (!empty($siteSettings['social_telegram'])): ?><a href="<?= htmlspecialchars($siteSettings['social_telegram']) ?>" target="_blank" rel="noopener" title="Telegram"><i class="fa-brands fa-telegram"></i></a><?php endif; ?>
                        <?php if (!empty($siteSettings['social_zalo'])): ?><?php $z = $siteSettings['social_zalo']; $zHref = (strpos($z, 'http') === 0) ? $z : 'https://zalo.me/' . preg_replace('/\D/', '', $z); ?><a href="<?= htmlspecialchars($zHref) ?>" target="_blank" rel="noopener" title="Zalo"><i class="fa-solid fa-phone"></i></a><?php endif; ?>
                        <?php if (!empty($siteSettings['social_discord'])): ?><a href="<?= htmlspecialchars($siteSettings['social_discord']) ?>" target="_blank" rel="noopener" title="Discord"><i class="fa-brands fa-discord"></i></a><?php endif; ?>
                        <?php if (!empty($siteSettings['social_twitter'])): ?><a href="<?= htmlspecialchars($siteSettings['social_twitter']) ?>" target="_blank" rel="noopener" title="Twitter"><i class="fa-brands fa-x-twitter"></i></a><?php endif; ?>
                        <?php if (!empty($siteSettings['social_youtube'])): ?><a href="<?= htmlspecialchars($siteSettings['social_youtube']) ?>" target="_blank" rel="noopener" title="YouTube"><i class="fa-brands fa-youtube"></i></a><?php endif; ?>
                        <?php if (!empty($siteSettings['social_tiktok'])): ?><a href="<?= htmlspecialchars($siteSettings['social_tiktok']) ?>" target="_blank" rel="noopener" title="TikTok"><i class="fa-brands fa-tiktok"></i></a><?php endif; ?>
                    </div>
                    <?php endif; ?>
                </div>
                <div class="footer-bottom">
                    <div class="footer-meta">
                        <span>© <?= date('Y') ?> <?= htmlspecialchars($siteTitle) ?></span>
                        <span class="footer-meta-dot">•</span>
                        <span>Tất cả các quyền được bảo lưu.</span>
                    </div>
                </div>
            </div>
        </footer>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/notyf@3/notyf.min.js"></script>
    <?php if (!empty($captchaConfig) && ($captchaConfig['provider'] ?? 'none') === 'google' && !empty($captchaConfig['google_site_key'])): ?>
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    <?php elseif (!empty($captchaConfig) && ($captchaConfig['provider'] ?? 'none') === 'cloudflare' && !empty($captchaConfig['cf_site_key'])): ?>
    <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
    <?php endif; ?>
    <script>
    (function(){
        var notyf = new Notyf({
            duration: 2500,
            position: { x: 'right', y: 'top' },
            types: [
                {
                    type: 'warning',
                    background: '#facc15',
                    icon: {
                        className: 'fa-solid fa-circle-exclamation',
                        tagName: 'i',
                        color: '#92400e'
                    }
                }
            ]
        });
        window.showToast = function(message, type) {
            var msg = message || '';
            if (type === 'danger') {
                notyf.error(msg || 'Có lỗi');
            } else if (type === 'warning') {
                notyf.open({ type: 'warning', message: msg || 'Thông báo' });
            } else {
                notyf.success(msg || 'Thành công');
            }
        };
    })();
    </script>
    <script>
    (function(){
        var t = document.getElementById('navbarToggler');
        var n = document.getElementById('navbarNav');
        var backdrop = document.getElementById('mobileSidebarBackdrop');
        var sidebar = document.getElementById('mobileSidebar');
        function isMobile() { return window.innerWidth <= 991; }
        function openSidebar() {
            document.body.classList.add('mobile-sidebar-open');
            if (t) t.setAttribute('aria-expanded', 'true');
        }
        function closeSidebar() {
            document.body.classList.remove('mobile-sidebar-open');
            if (t) t.setAttribute('aria-expanded', 'false');
            if (n) n.classList.remove('show');
        }
        if (t) {
            t.addEventListener('click', function() {
                if (isMobile()) {
                    if (document.body.classList.contains('mobile-sidebar-open')) closeSidebar();
                    else openSidebar();
                } else if (n) {
                    n.classList.toggle('show');
                    t.setAttribute('aria-expanded', n.classList.contains('show'));
                }
            });
        }
        if (backdrop) backdrop.addEventListener('click', closeSidebar);
        if (sidebar) {
            sidebar.querySelectorAll('a.mobile-sidebar-link').forEach(function(l) {
                l.addEventListener('click', closeSidebar);
            });
        }
        if (n && n.querySelectorAll) {
            n.querySelectorAll('.nav-link[href], .dropdown-item[href]').forEach(function(l) {
                if (l.getAttribute('href') !== '#') l.addEventListener('click', closeSidebar);
            });
        }
    })();
    </script>
    <script src="<?= url('public/js/app.js') ?>"></script>
    <?php if ($showAnnouncement): ?>
    <script>
    (function(){
        var el = document.getElementById('homeAnnouncement');
        if (!el) return;
        var key = 'announcement_hide_until';
        var until = parseInt(localStorage.getItem(key), 10);
        if (until && Date.now() < until) {
            el.classList.add('announcement-hidden');
            return;
        }
        function hide(save1h) {
            if (save1h) localStorage.setItem(key, String(Date.now() + 3600000));
            el.classList.add('announcement-hidden');
        }
        document.getElementById('announcementCloseBtn') && document.getElementById('announcementCloseBtn').addEventListener('click', function() { hide(false); });
        document.getElementById('announcementHide1h') && document.getElementById('announcementHide1h').addEventListener('click', function() { hide(true); });
        document.getElementById('announcementCloseX') && document.getElementById('announcementCloseX').addEventListener('click', function() { hide(false); });
        el.querySelector('.announcement-backdrop') && el.querySelector('.announcement-backdrop').addEventListener('click', function() { hide(false); });
    })();
    </script>
    <?php endif; ?>
    <?php if (!empty($_SESSION['success'])): ?>
    <script>document.addEventListener('DOMContentLoaded', function() { showToast(<?= json_encode($_SESSION['success']) ?>, 'success'); });</script>
    <?php unset($_SESSION['success']); endif; ?>
    <?php if (!empty($_SESSION['error'])): ?>
    <script>document.addEventListener('DOMContentLoaded', function() { showToast(<?= json_encode($_SESSION['error']) ?>, 'danger'); });</script>
    <?php unset($_SESSION['error']); endif; ?>
    <?= $scripts ?? '' ?>
</body>
</html>
