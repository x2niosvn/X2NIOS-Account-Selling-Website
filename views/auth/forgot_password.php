<?php
$pageTitle = 'Quên mật khẩu';
ob_start();
?>
<!-- Hero Banner -->
<div class="hero-banner hero-banner-sm mb-4">
    <div class="hero-content">
        <h1 class="hero-title">Quên mật khẩu</h1>
        <p class="hero-subtitle">Nhập email để nhận link đặt lại mật khẩu</p>
    </div>
</div>

<!-- Auth Card -->
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="auth-card">
            <?php if (!empty($error)): ?>
            <script>document.addEventListener('DOMContentLoaded',function(){showToast(<?= json_encode($error) ?>,'danger');});</script>
            <?php endif; ?>
            <form method="POST" class="auth-form" id="forgotPasswordForm">
                <div class="mb-3">
                    <label class="form-label">Email đã đăng ký</label>
                    <input type="email" name="email" class="form-control form-control-auth" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" placeholder="Nhập email của bạn">
                </div>
                <button type="submit" class="btn btn-view-detail btn-auth-submit w-100" id="forgotSubmitBtn">
                    <span class="btn-text"><i class="fa-solid fa-paper-plane me-2"></i>Gửi link đặt lại mật khẩu</span>
                    <span class="btn-loading d-none">
                        <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Đang gửi...
                    </span>
                </button>
            </form>
            <p class="auth-footer-link">
                <a href="<?= url('login') ?>">Quay lại đăng nhập</a> ·
                <a href="<?= url('register') ?>">Đăng ký tài khoản mới</a>
            </p>
        </div>
    </div>
</div>
<?php
$content = ob_get_clean();
require ROOT_PATH . '/views/layout.php';
?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var form = document.getElementById('forgotPasswordForm');
    if (!form) return;
    var btn = document.getElementById('forgotSubmitBtn');
    if (!btn) return;
    var btnText = btn.querySelector('.btn-text');
    var btnLoading = btn.querySelector('.btn-loading');

    form.addEventListener('submit', function () {
        if (btnText) btnText.classList.add('d-none');
        if (btnLoading) btnLoading.classList.remove('d-none');
        btn.disabled = true;
        var inputs = form.querySelectorAll('input, button');
        inputs.forEach(function (el) { el.readOnly = true; });
    });
});
</script>
