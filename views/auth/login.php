<?php
$pageTitle = 'Đăng nhập';
ob_start();
?>
<!-- Hero Banner -->
<div class="hero-banner hero-banner-sm mb-4">
    <div class="hero-content">
        <h1 class="hero-title">Đăng nhập</h1>
        <p class="hero-subtitle">Đăng nhập để mua tài khoản với giá ưu đãi</p>
    </div>
</div>

<!-- Auth Card -->
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="auth-card">
            <?php if (!empty($error)): ?>
            <script>document.addEventListener('DOMContentLoaded',function(){showToast(<?= json_encode($error) ?>, <?= json_encode($errorType ?? 'danger') ?>);});</script>
            <?php endif; ?>
            <form method="POST" class="auth-form" id="loginForm">
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" class="form-control form-control-auth" required value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" placeholder="Nhập username">
                </div>
                <div class="mb-3">
                    <label class="form-label">Mật khẩu</label>
                    <input type="password" name="password" class="form-control form-control-auth" required placeholder="Nhập mật khẩu">
                </div>
                <?php if (!empty($captchaConfig) && ($captchaConfig['provider'] ?? 'none') !== 'none' && !empty($captchaConfig['enable_login'])): ?>
                <div class="mb-3 d-flex justify-content-center">
                    <?php if (($captchaConfig['provider'] ?? '') === 'google' && !empty($captchaConfig['google_site_key'])): ?>
                        <div class="g-recaptcha" data-sitekey="<?= htmlspecialchars($captchaConfig['google_site_key']) ?>"></div>
                    <?php elseif (($captchaConfig['provider'] ?? '') === 'cloudflare' && !empty($captchaConfig['cf_site_key'])): ?>
                        <div class="cf-turnstile" data-sitekey="<?= htmlspecialchars($captchaConfig['cf_site_key']) ?>" data-theme="light"></div>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <a href="<?= url('forgot-password') ?>" class="small" style="color:#0f3460;text-decoration:none;">Quên mật khẩu?</a>
                </div>
                <button type="submit" class="btn btn-view-detail btn-auth-submit w-100" id="loginSubmitBtn">
                    <span class="btn-text"><i class="fa-solid fa-right-to-bracket me-2"></i>Đăng nhập</span>
                    <span class="btn-loading d-none">
                        <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Đang đăng nhập...
                    </span>
                </button>
            </form>
            <p class="auth-footer-link">Chưa có tài khoản? <a href="<?= url('register') ?>">Đăng ký ngay</a></p>
        </div>
    </div>
</div>
<?php
$content = ob_get_clean();
require ROOT_PATH . '/views/layout.php';
