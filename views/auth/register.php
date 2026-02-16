<?php
$pageTitle = 'Đăng ký';
ob_start();
?>
<!-- Hero Banner -->
<div class="hero-banner hero-banner-sm mb-4">
    <div class="hero-content">
        <h1 class="hero-title">Đăng ký tài khoản</h1>
        <p class="hero-subtitle">Tạo tài khoản để mua tài khoản với giá ưu đãi</p>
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
                    <label class="form-label">Họ tên</label>
                    <input type="text" name="name" class="form-control form-control-auth" required value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" placeholder="Nhập họ tên">
                </div>
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" class="form-control form-control-auth" required minlength="3" value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" placeholder="Tối thiểu 3 ký tự">
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="mail" class="form-control form-control-auth" required value="<?= htmlspecialchars($_POST['mail'] ?? '') ?>" placeholder="Nhập email">
                </div>
                <div class="mb-3">
                    <label class="form-label">Mật khẩu</label>
                    <input type="password" name="password" class="form-control form-control-auth" required minlength="6" placeholder="Tối thiểu 6 ký tự">
                </div>
                <?php if (!empty($referralEnabled)): ?>
                <div class="mb-3">
                    <label class="form-label">Mã giới thiệu <span class="text-muted">(không bắt buộc)</span></label>
                    <input type="text" name="referral_code" class="form-control form-control-auth" value="<?= htmlspecialchars($_POST['referral_code'] ?? ($refFromUrl ?? '')) ?>" placeholder="Nhập mã để được giảm giá lần mua đầu" maxlength="20" style="text-transform: uppercase;">
                    <small class="text-muted">Bạn sẽ được giảm giá cho đơn mua đầu tiên khi dùng mã hợp lệ.</small>
                </div>
                <?php endif; ?>
                <?php if (!empty($captchaConfig) && ($captchaConfig['provider'] ?? 'none') !== 'none' && !empty($captchaConfig['enable_register'])): ?>
                <div class="mb-3 d-flex justify-content-center">
                    <?php if (($captchaConfig['provider'] ?? '') === 'google' && !empty($captchaConfig['google_site_key'])): ?>
                        <div class="g-recaptcha" data-sitekey="<?= htmlspecialchars($captchaConfig['google_site_key']) ?>"></div>
                    <?php elseif (($captchaConfig['provider'] ?? '') === 'cloudflare' && !empty($captchaConfig['cf_site_key'])): ?>
                        <div class="cf-turnstile" data-sitekey="<?= htmlspecialchars($captchaConfig['cf_site_key']) ?>" data-theme="light"></div>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
                <button type="submit" class="btn btn-view-detail btn-auth-submit w-100">
                    <i class="fa-solid fa-user-plus me-2"></i>Đăng ký
                </button>
            </form>
            <p class="auth-footer-link">Đã có tài khoản? <a href="<?= url('login') ?>">Đăng nhập</a></p>
        </div>
    </div>
</div>
<?php
$content = ob_get_clean();
require ROOT_PATH . '/views/layout.php';
