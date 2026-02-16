<?php
$pageTitle = 'Đặt lại mật khẩu';
ob_start();
?>
<!-- Hero Banner -->
<div class="hero-banner hero-banner-sm mb-4">
    <div class="hero-content">
        <h1 class="hero-title">Đặt lại mật khẩu</h1>
        <p class="hero-subtitle">Nhập mật khẩu mới cho tài khoản của bạn</p>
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
                <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">
                <div class="mb-3">
                    <label class="form-label">Mật khẩu mới</label>
                    <input type="password" name="password" class="form-control form-control-auth" required minlength="6" placeholder="Ít nhất 6 ký tự">
                </div>
                <div class="mb-3">
                    <label class="form-label">Nhập lại mật khẩu mới</label>
                    <input type="password" name="password_confirmation" class="form-control form-control-auth" required minlength="6" placeholder="Nhập lại mật khẩu mới">
                </div>
                <button type="submit" class="btn btn-view-detail btn-auth-submit w-100">
                    <i class="fa-solid fa-lock me-2"></i>Đổi mật khẩu
                </button>
            </form>
            <p class="auth-footer-link">
                <a href="<?= url('login') ?>">Quay lại đăng nhập</a>
            </p>
        </div>
    </div>
</div>
<?php
$content = ob_get_clean();
require ROOT_PATH . '/views/layout.php';

