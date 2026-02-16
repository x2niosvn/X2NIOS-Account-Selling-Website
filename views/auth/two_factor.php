<?php
$pageTitle = 'Xác thực 2 bước';
ob_start();
?>
<!-- Hero Banner -->
<div class="hero-banner hero-banner-sm mb-4">
    <div class="hero-content">
        <h1 class="hero-title">Xác thực 2 bước</h1>
        <p class="hero-subtitle">Nhập mã 2FA đã được gửi tới email của bạn để hoàn tất đăng nhập</p>
    </div>
</div>

<!-- Auth Card -->
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="auth-card">
            <?php if (!empty($error)): ?>
            <script>document.addEventListener('DOMContentLoaded',function(){showToast(<?= json_encode($error) ?>,'danger');});</script>
            <?php endif; ?>
            <form method="POST" class="auth-form">
                <div class="mb-3">
                    <label class="form-label">Mã 2FA</label>
                    <input type="text" name="code" class="form-control form-control-auth" required minlength="6" maxlength="6" placeholder="Nhập mã 6 số trong email">
                </div>
                <button type="submit" class="btn btn-view-detail btn-auth-submit w-100">
                    <i class="fa-solid fa-shield-halved me-2"></i>Xác nhận
                </button>
            </form>
            <p class="auth-footer-link">
                <a href="<?= url('login') ?>">Đăng nhập lại</a>
            </p>
        </div>
    </div>
</div>
<?php
$content = ob_get_clean();
require ROOT_PATH . '/views/layout.php';

