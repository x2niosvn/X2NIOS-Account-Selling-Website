<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'Support') ?> - X2NIOS Support</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" crossorigin="anonymous">
    <link rel="stylesheet" href="<?= url('public/css/style.css') ?>">
    <style>
    .support-layout { display: flex; min-height: 100vh; }
    .support-sidebar { width: 220px; background: linear-gradient(180deg, #1a2d4a 0%, #1e3a5a 100%); color: #fff; flex-shrink: 0; display: flex; flex-direction: column; transition: transform 0.3s ease; box-shadow: 4px 0 20px rgba(0,0,0,0.15); }
    .support-sidebar a { color: rgba(255,255,255,0.9); text-decoration: none; display: block; padding: 0.5rem 0.9rem; margin: 0 0.4rem 0.15rem; border-radius: 0; transition: all 0.2s; font-weight: 500; font-size: 0.875rem; }
    .support-sidebar a:hover { background: rgba(255,255,255,0.1); color: #fff; }
    .support-sidebar a.active { background: rgba(255,255,255,0.2); color: #fff; box-shadow: 0 2px 6px rgba(0,0,0,0.2); }
    .support-sidebar .sidebar-brand { padding: 0.9rem 0.85rem; font-weight: 700; font-size: 1rem; border-bottom: 1px solid rgba(255,255,255,0.1); }
    .support-sidebar .sidebar-brand a { margin: 0; padding: 0; border-radius: 0; }
    .support-sidebar .sidebar-nav { padding: 0.5rem 0; display: flex; flex-direction: column; gap: 0.15rem; }
    .support-sidebar .sidebar-bottom { margin-top: auto; padding: 0.5rem 0; border-top: 1px solid rgba(255,255,255,0.1); }
    .support-sidebar .sidebar-bottom a { margin: 0 0.4rem 0.15rem; }
    .support-sidebar .sidebar-section { font-size: 0.65rem; text-transform: uppercase; letter-spacing: 0.06em; padding: 0.5rem 0.9rem 0.25rem; color: rgba(255,255,255,0.5); font-weight: 600; }
    .support-main { flex: 1; display: flex; flex-direction: column; background: #f1f5f9; min-width: 0; }
    .support-topbar { background: #fff; padding: 0.85rem 1.25rem; border-bottom: 1px solid #e2e8f0; display: flex; align-items: center; justify-content: space-between; gap: 0.75rem; flex-wrap: wrap; box-shadow: 0 1px 3px rgba(0,0,0,0.05); }
    .support-topbar h1 { font-size: 1.15rem; margin: 0; flex: 1; font-weight: 600; color: #334155; }
    .support-topbar-user { display: flex; align-items: center; gap: 0.4rem; padding: 0.35rem 0.75rem; background: linear-gradient(135deg, #1e3a5a, #1a2d4a); color: #fff !important; border-radius: 0; font-weight: 500; font-size: 0.85rem; position: relative; }
    .support-content { flex: 1; padding: 1.25rem; }
    .support-sidebar-toggle { display: none; width: 36px; height: 36px; border: none; background: #f1f5f9; border-radius: 0; padding: 0; font-size: 1.1rem; color: #475569; align-items: center; justify-content: center; }
    .support-badge { margin-left: auto; background: #ef4444; color: #fff; border-radius: 0; padding: 0 0.45rem; font-size: 0.7rem; font-weight: 600; }
    .support-topbar-badge { background: #ef4444; color: #fff; border-radius: 0; padding: 0 0.4rem; font-size: 0.7rem; font-weight: 600; min-width: 18px; text-align: center; }
    .support-main .card { border-radius: 0 !important; }
    .support-main .badge { border-radius: 0 !important; }
    .support-main .btn { border-radius: 0 !important; }
    .support-main .form-control, .support-main .form-select { border-radius: 0 !important; }
    .support-sidebar-overlay { display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.5); z-index: 1040; }
    @media (max-width: 768px) {
        .support-sidebar { position: fixed; top: 0; left: 0; bottom: 0; width: 260px; max-width: 85vw; z-index: 1050; transform: translateX(-100%); }
        .support-sidebar.open { transform: translateX(0); }
        .support-sidebar-overlay { display: block; opacity: 0; pointer-events: none; transition: opacity 0.3s; }
        .support-sidebar-overlay.open { opacity: 1; pointer-events: auto; }
        .support-sidebar-toggle { display: flex; }
    }
    </style>
</head>
<body>
    <div class="support-sidebar-overlay" id="supportSidebarOverlay"></div>
    <div class="support-layout">
        <aside class="support-sidebar" id="supportSidebar">
            <div class="sidebar-brand">
                <a href="<?= url('support') ?>" class="text-white">X2NIOS Support</a>
            </div>
            <div class="sidebar-nav">
                <?php
                $path = trim($_GET['path'] ?? '', '/');
                $activeDashboard = ($path === 'support' || $path === '');
                $activeTickets = (strpos($path, 'support/ticket') !== false || $path === 'support/tickets');
                $activeNotify = ($path === 'support/notifications');
                $activeCanned = ($path === 'support/canned-replies');
                $activeStats = ($path === 'support/stats');
                ?>
                <div class="sidebar-section">Tổng quan</div>
                <a href="<?= url('support') ?>" class="<?= $activeDashboard ? 'active' : '' ?>"><i class="fa-solid fa-gauge me-2"></i>Dashboard</a>
                <div class="sidebar-section">Hỗ trợ</div>
                <a href="<?= url('support/tickets') ?>" class="<?= $activeTickets ? 'active' : '' ?>">
                    <i class="fa-solid fa-ticket me-2"></i>Danh sách báo lỗi
                    <?php if (!empty($openTicketCount ?? 0)): ?>
                        <span class="support-badge"><?= ($openTicketCount ?? 0) > 99 ? '99+' : (int)$openTicketCount ?></span>
                    <?php endif; ?>
                </a>
                <a href="<?= url('support/notifications') ?>" class="<?= $activeNotify ? 'active' : '' ?>">
                    <i class="fa-solid fa-bell me-2"></i>Cài đặt thông báo
                </a>
                <?php if ((int)($user['role'] ?? 0) >= ROLE_ADMIN): ?>
                <div class="sidebar-section">Cài đặt hỗ trợ</div>
                <a href="<?= url('support/canned-replies') ?>" class="<?= $activeCanned ? 'active' : '' ?>">
                    <i class="fa-solid fa-message me-2"></i>Mẫu trả lời nhanh
                </a>
                <a href="<?= url('support/stats') ?>" class="<?= $activeStats ? 'active' : '' ?>">
                    <i class="fa-solid fa-chart-line me-2"></i>Thống kê hỗ trợ
                </a>
                <?php endif; ?>
            </div>
            <div class="sidebar-nav sidebar-bottom">
                <a href="<?= url() ?>"><i class="fa-solid fa-house me-2"></i>Về trang chủ</a>
                <?php if ((int)($user['role'] ?? 0) >= ROLE_ADMIN): ?>
                <a href="<?= url('admin') ?>"><i class="fa-solid fa-gear me-2"></i>Admin</a>
                <?php endif; ?>
                <a href="<?= url('logout') ?>"><i class="fa-solid fa-right-from-bracket me-2"></i>Đăng xuất</a>
            </div>
        </aside>
        <main class="support-main">
            <header class="support-topbar">
                <h1><?= htmlspecialchars($pageTitle ?? 'Support') ?></h1>
                <span class="support-topbar-user d-none d-sm-flex align-items-center gap-2">
                    <img src="<?= avatar_url($user['username'] ?? '', 32) ?>" alt="" width="32" height="32" style="border-radius:0;">
                    <span><?= htmlspecialchars($user['username'] ?? '') ?></span>
                    <?php if (!empty($openTicketCount ?? 0)): ?>
                        <span class="support-topbar-badge"><?= ($openTicketCount ?? 0) > 9 ? '9+' : (int)$openTicketCount ?></span>
                    <?php endif; ?>
                </span>
                <button type="button" class="support-sidebar-toggle" id="supportSidebarToggle" aria-label="Menu"><i class="fa-solid fa-bars"></i></button>
            </header>
            <div class="support-content">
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
    <script>
    (function(){
        var sb=document.getElementById('supportSidebar'),ov=document.getElementById('supportSidebarOverlay'),tg=document.getElementById('supportSidebarToggle');
        function toggle(){sb.classList.toggle('open');ov.classList.toggle('open');}
        if(tg) tg.onclick=toggle;
        if(ov) ov.onclick=function(){sb.classList.remove('open');ov.classList.remove('open');};
    })();
    </script>
    <?= $scripts ?? '' ?>
</body>
</html>