<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'Admin') ?> - X2NIOS Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/notyf@3/notyf.min.css">
    <link rel="stylesheet" href="<?= url('public/css/style.css') ?>">
    <style>
    .admin-layout { display: flex; min-height: 100vh; }
    .admin-sidebar { width: 220px; background: linear-gradient(180deg, #1a1a2e 0%, #16213e 100%); color: #fff; flex-shrink: 0; display: flex; flex-direction: column; transition: transform 0.3s ease; box-shadow: 4px 0 20px rgba(0,0,0,0.15); }
    .admin-sidebar a { color: rgba(255,255,255,0.9); text-decoration: none; display: block; padding: 0.5rem 0.9rem; margin: 0 0.4rem 0.15rem; border-radius: 8px; transition: all 0.2s; font-weight: 500; font-size: 0.875rem; }
    .admin-sidebar a:hover { background: rgba(255,255,255,0.1); color: #fff; }
    .admin-sidebar a.active { background: rgba(15, 52, 96, 0.6); color: #fff; box-shadow: 0 2px 6px rgba(15,52,96,0.3); }
    .admin-sidebar .sidebar-brand { padding: 0.9rem 0.85rem; font-weight: 700; font-size: 1rem; border-bottom: 1px solid rgba(255,255,255,0.1); }
    .admin-sidebar .sidebar-brand a { margin: 0; padding: 0; border-radius: 0; }
    .admin-sidebar .sidebar-brand a:hover { background: transparent; }
    .admin-sidebar .sidebar-nav { padding: 0.5rem 0; display: flex; flex-direction: column; gap: 0.15rem; }
    .admin-sidebar .sidebar-bottom { margin-top: auto; padding: 0.5rem 0; border-top: 1px solid rgba(255,255,255,0.1); display: flex; flex-direction: column; gap: 0.15rem; }
    .admin-sidebar .sidebar-bottom a { margin: 0 0.4rem 0.15rem; }
    .admin-sidebar .sidebar-section { font-size: 0.65rem; text-transform: uppercase; letter-spacing: 0.06em; padding: 0.5rem 0.9rem 0.25rem; color: rgba(255,255,255,0.45); font-weight: 600; margin: 0.35rem 0 0; }
    .admin-sidebar .sidebar-section:first-of-type { margin-top: 0; }
    .admin-main { flex: 1; display: flex; flex-direction: column; background: #f1f5f9; min-width: 0; }
    .admin-topbar { background: #fff; padding: 0.85rem 1.25rem; border-bottom: 1px solid #e2e8f0; display: flex; align-items: center; justify-content: space-between; gap: 0.75rem; flex-wrap: wrap; box-shadow: 0 1px 3px rgba(0,0,0,0.05); }
    .admin-topbar h1 { font-size: 1.15rem; margin: 0; flex: 1; font-weight: 600; color: #334155; }
    .admin-topbar-user { display: flex; align-items: center; gap: 0.4rem; padding: 0.35rem 0.75rem; background: linear-gradient(135deg, #0f3460, #16213e); color: #fff !important; border-radius: 8px; font-weight: 500; font-size: 0.85rem; }
    .admin-topbar-user i { opacity: 0.9; font-size: 0.8rem; }
    .admin-topbar-avatar { border-radius: 50%; object-fit: cover; flex-shrink: 0; }
    .admin-sidebar-avatar { border-radius: 50%; object-fit: cover; flex-shrink: 0; }
    .admin-content { flex: 1; padding: 1.25rem; }
    .admin-sidebar-toggle { display: none; width: 36px; height: 36px; border: none; background: #f1f5f9; border-radius: 8px; padding: 0; font-size: 1.1rem; color: #475569; align-items: center; justify-content: center; transition: all 0.2s; }
    .admin-sidebar-toggle:hover { background: #e2e8f0; color: #0f3460; }
    .admin-sidebar-overlay { display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.5); z-index: 1040; backdrop-filter: blur(2px); }
    @media (max-width: 768px) {
        .admin-sidebar { position: fixed; top: 0; left: 0; bottom: 0; width: 260px; max-width: 85vw; z-index: 1050; transform: translateX(-100%); box-shadow: 8px 0 30px rgba(0,0,0,0.3); overflow-y: auto; overflow-x: hidden; -webkit-overflow-scrolling: touch; }
        .admin-sidebar.open { transform: translateX(0); }
        .admin-sidebar .sidebar-nav { padding-bottom: 1rem; }
        .admin-sidebar .sidebar-section { padding: 0.4rem 0.9rem 0.2rem; font-size: 0.6rem; }
        .admin-sidebar a { padding: 0.45rem 0.9rem; font-size: 0.8rem; min-height: 2.5rem; display: flex; align-items: center; }
        .admin-sidebar-overlay { display: block; opacity: 0; pointer-events: none; transition: opacity 0.3s; }
        .admin-sidebar-overlay.open { opacity: 1; pointer-events: auto; }
        .admin-sidebar-toggle { display: flex; }
        .admin-topbar { padding: 0.65rem 1rem; }
        .admin-topbar h1 { font-size: 1rem; }
    .admin-topbar-user { padding: 0.3rem 0.6rem; font-size: 0.8rem; }
    }
    </style>
</head>
<body>
    <div class="admin-sidebar-overlay" id="adminSidebarOverlay"></div>
    <div class="admin-layout">
        <aside class="admin-sidebar" id="adminSidebar">
            <div class="sidebar-brand">
                <a href="<?= url('admin') ?>" class="text-white">X2NIOS Admin</a>
            </div>
            <div class="sidebar-nav">
                <?php 
                $path = trim($_GET['path'] ?? '', '/');
                $activeDashboard = ($path === 'admin' || $path === '');
                $activeTypes = (strpos($path, 'product-type') !== false);
                $activeProducts = ($path === 'admin/products' || preg_match('#admin/product/(add|edit|\d+)#', $path));
                $activeUsers = (strpos($path, 'user') !== false && strpos($path, 'topup') === false);
                $activeOrders = (strpos($path, 'orders') !== false);
                $activeTopup = (strpos($path, 'topup-settings') !== false);
                $activeTopupHistory = (strpos($path, 'topup-history') !== false);
                $activeSiteSettings = (strpos($path, 'site-settings') !== false);
                $activeCronSettings = (strpos($path, 'cron-settings') !== false);
                $activeSmtpSettings = (strpos($path, 'smtp-settings') !== false);
                $activeCaptchaSettings = (strpos($path, 'captcha-settings') !== false);
                $activeReferralSettings = (strpos($path, 'referral-settings') !== false);
                $activeCoupons = (strpos($path, 'coupons') !== false);
                ?>
                <div class="sidebar-section">Tổng quan</div>
                <a href="<?= url('admin') ?>" class="<?= $activeDashboard ? 'active' : '' ?>"><i class="fa-solid fa-gauge me-2"></i>Dashboard</a>

                <div class="sidebar-section">Sản phẩm</div>
                <a href="<?= url('admin/product-types') ?>" class="<?= $activeTypes ? 'active' : '' ?>"><i class="fa-solid fa-tags me-2"></i>Loại sản phẩm</a>
                <a href="<?= url('admin/products') ?>" class="<?= $activeProducts ? 'active' : '' ?>"><i class="fa-solid fa-boxes-stacked me-2"></i>Sản phẩm</a>

                <div class="sidebar-section">Bán hàng</div>
                <a href="<?= url('admin/orders') ?>" class="<?= $activeOrders ? 'active' : '' ?>"><i class="fa-solid fa-clock-rotate-left me-2"></i>Lịch sử đơn hàng</a>
                <a href="<?= url('admin/coupons') ?>" class="<?= $activeCoupons ? 'active' : '' ?>"><i class="fa-solid fa-ticket-simple me-2"></i>Mã giảm giá</a>

                <div class="sidebar-section">Người dùng</div>
                <a href="<?= url('admin/users') ?>" class="<?= $activeUsers ? 'active' : '' ?>"><i class="fa-solid fa-users me-2"></i>Users</a>

                <div class="sidebar-section">Nạp tiền</div>
                <a href="<?= url('admin/topup-settings') ?>" class="<?= $activeTopup ? 'active' : '' ?>"><i class="fa-solid fa-credit-card me-2"></i>API nạp tiền MBBank</a>
                <a href="<?= url('admin/topup-history') ?>" class="<?= $activeTopupHistory ? 'active' : '' ?>"><i class="fa-solid fa-wallet me-2"></i>Lịch sử nạp tiền</a>

                <div class="sidebar-section">Cài đặt</div>
                <a href="<?= url('admin/site-settings') ?>" class="<?= $activeSiteSettings ? 'active' : '' ?>"><i class="fa-solid fa-globe me-2"></i>Thông tin web</a>
                <a href="<?= url('admin/cron-settings') ?>" class="<?= $activeCronSettings ? 'active' : '' ?>"><i class="fa-solid fa-clock me-2"></i>Cài đặt Cron</a>
                <a href="<?= url('admin/smtp-settings') ?>" class="<?= $activeSmtpSettings ? 'active' : '' ?>"><i class="fa-solid fa-envelope me-2"></i>SMTP Email</a>
                <a href="<?= url('admin/email-templates') ?>" class="<?= ($pageTitle ?? '') === 'Mẫu email thông báo' ? 'active' : '' ?>"><i class="fa-solid fa-paper-plane me-2"></i>Mẫu email</a>
                <a href="<?= url('admin/captcha-settings') ?>" class="<?= $activeCaptchaSettings ? 'active' : '' ?>"><i class="fa-solid fa-robot me-2"></i>Captcha</a>
                <a href="<?= url('admin/referral-settings') ?>" class="<?= $activeReferralSettings ? 'active' : '' ?>"><i class="fa-solid fa-user-group me-2"></i>Giới thiệu</a>
            </div>
            <div class="sidebar-nav sidebar-bottom">
                <a href="<?= url() ?>"><i class="fa-solid fa-house me-2"></i>Về trang chủ</a>
                <a href="<?= url('logout') ?>"><i class="fa-solid fa-right-from-bracket me-2"></i>Đăng xuất</a>
            </div>
        </aside>
        <main class="admin-main">
            <header class="admin-topbar">
                <h1><?= htmlspecialchars($pageTitle ?? 'Admin') ?></h1>
                <span class="admin-topbar-user d-none d-sm-flex align-items-center gap-2">
                    <img src="<?= avatar_url($user['username'] ?? 'admin', 32) ?>" alt="" class="admin-topbar-avatar" width="32" height="32">
                    <span><?= htmlspecialchars($user['username'] ?? '') ?></span>
                </span>
                <button type="button" class="admin-sidebar-toggle" id="adminSidebarToggle" aria-label="Menu">
                    <i class="fa-solid fa-bars"></i>
                </button>
            </header>
            <div class="admin-content">
                <?php if (!empty($_SESSION['success'])): ?>
                <div class="alert alert-success alert-dismissible py-2"><?= htmlspecialchars($_SESSION['success']) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php unset($_SESSION['success']); endif; ?>
                <?php if (!empty($_SESSION['error'])): ?>
                <div class="alert alert-danger alert-dismissible py-2"><?= htmlspecialchars($_SESSION['error']) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php unset($_SESSION['error']); endif; ?>
                <?= $content ?? '' ?>
            </div>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/notyf@3/notyf.min.js"></script>
    <script>
    (function(){var n=new Notyf({duration:2500,position:{x:'right',y:'top'}});window.showToast=function(m,t){if(t==='danger')n.error(m||'Có lỗi');else n.success(m||'Thành công');};})();
    </script>
    <script>
    (function(){
        var sb=document.getElementById('adminSidebar'),ov=document.getElementById('adminSidebarOverlay'),tg=document.getElementById('adminSidebarToggle');
        function toggle(){sb.classList.toggle('open');ov.classList.toggle('open');}
        function close(){sb.classList.remove('open');ov.classList.remove('open');}
        if(tg){tg.onclick=toggle;}
        if(ov){ov.onclick=close;}
        document.querySelectorAll('.admin-sidebar a').forEach(function(a){a.onclick=function(){if(window.innerWidth<=768)close();};});
    })();
    </script>
    <?= $scripts ?? '' ?>
</body>
</html>
