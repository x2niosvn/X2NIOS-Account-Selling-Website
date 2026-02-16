<?php
/** @var array $settings */
$pageTitle = 'Cấu hình Captcha';
ob_start();
?>
<style>
.form-section { background: #fff; border-radius: 16px; box-shadow: 0 2px 16px rgba(0,0,0,0.06); overflow: hidden; border: 1px solid rgba(0,0,0,0.04); margin-bottom: 1.5rem; }
.form-section-header { padding: 1rem 1.5rem; background: linear-gradient(180deg,#fafbfc 0%,#fff 100%); border-bottom: 1px solid #e2e8f0; font-weight: 600; font-size: 0.95rem; color: #334155; display: flex; align-items: center; gap: 0.5rem; }
.form-section-body { padding: 1.5rem; }
.form-section-body .form-label { font-weight: 500; color: #475569; }
.form-section-body .form-control, .form-section-body .form-select { border-radius: 10px; border: 2px solid #e2e8f0; padding: 0.5rem 0.75rem; }
.form-section-body .form-control:focus { border-color: #0d6efd; box-shadow: 0 0 0 3px rgba(13,110,253,0.15); }
.form-section-body .form-check-label { font-weight: 500; color: #475569; }
.form-section-body .badge-pill { border-radius: 999px; padding: 0.25rem 0.6rem; font-size: 0.75rem; }
.info-box { background: #f8fafc; border-radius: 10px; padding: 1rem; font-size: 0.9rem; color: #475569; margin-bottom: 1.25rem; }
.info-box code { background: #e2e8f0; padding: 0.15rem 0.4rem; border-radius: 4px; font-size: 0.85rem; }
</style>

<form method="POST" autocomplete="off">
    <div class="form-section">
        <div class="form-section-header">
            <i class="fa-solid fa-robot text-primary"></i>
            Cấu hình nhà cung cấp Captcha
        </div>
        <div class="form-section-body">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label d-flex align-items-center justify-content-between">
                        Nhà cung cấp
                        <span class="badge bg-light text-dark badge-pill">Google / Cloudflare</span>
                    </label>
                    <div class="small text-muted mb-2">Chọn 1 trong 2 nhà cung cấp (hoặc tắt Captcha).</div>
                    <div class="d-flex flex-column gap-1">
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="provider" id="provider_none" value="none" <?= ($settings['provider'] ?? 'none') === 'none' ? 'checked' : '' ?>>
                            <label class="form-check-label" for="provider_none">
                                Tắt Captcha
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="provider" id="provider_google" value="google" <?= ($settings['provider'] ?? '') === 'google' ? 'checked' : '' ?>>
                            <label class="form-check-label" for="provider_google">
                                Google reCAPTCHA
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="provider" id="provider_cloudflare" value="cloudflare" <?= ($settings['provider'] ?? '') === 'cloudflare' ? 'checked' : '' ?>>
                            <label class="form-check-label" for="provider_cloudflare">
                                Cloudflare Turnstile
                            </label>
                        </div>
                    </div>
                    <small class="text-muted d-block mt-2">
                        Chỉ nên bật <strong>một</strong> nhà cung cấp tại một thời điểm.
                    </small>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Bật Captcha cho</label>
                    <div class="info-box mb-2">
                        <p class="mb-1 small text-muted">
                            Nên bật Captcha cho các hành động nhạy cảm để tránh spam/bruteforce:
                        </p>
                        <ul class="mb-0 ps-3 small">
                            <li>Đăng nhập: chống dò mật khẩu.</li>
                            <li>Đăng ký: tránh spam tài khoản ảo.</li>
                            <li>Mua hàng: hạn chế bot spam request.</li>
                        </ul>
                    </div>
                    <div class="form-check form-switch mb-2">
                        <input class="form-check-input" type="checkbox" id="enable_login" name="enable_login" <?= !empty($settings['enable_login']) ? 'checked' : '' ?>>
                        <label class="form-check-label" for="enable_login">Đăng nhập</label>
                    </div>
                    <div class="form-check form-switch mb-2">
                        <input class="form-check-input" type="checkbox" id="enable_register" name="enable_register" <?= !empty($settings['enable_register']) ? 'checked' : '' ?>>
                        <label class="form-check-label" for="enable_register">Đăng ký</label>
                    </div>
                    <div class="form-check form-switch mb-0">
                        <input class="form-check-input" type="checkbox" id="enable_buy" name="enable_buy" <?= !empty($settings['enable_buy']) ? 'checked' : '' ?>>
                        <label class="form-check-label" for="enable_buy">Mua hàng</label>
                    </div>
                    <small class="text-muted d-block mt-2">Nếu chọn <strong>Tắt Captcha</strong>, các switch này sẽ không có hiệu lực.</small>
                </div>
            </div>
        </div>
    </div>

    <div class="form-section">
        <div class="form-section-header">
            <i class="fa-brands fa-google text-danger"></i>
            Google reCAPTCHA
        </div>
        <div class="form-section-body">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Site key</label>
                    <input type="text" name="google_site_key" class="form-control" value="<?= htmlspecialchars($settings['google_site_key'] ?? '') ?>" placeholder="reCAPTCHA site key">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Secret key</label>
                    <input type="text" name="google_secret_key" class="form-control" value="<?= htmlspecialchars($settings['google_secret_key'] ?? '') ?>" placeholder="reCAPTCHA secret key">
                </div>
                <div class="col-12">
                    <small class="text-muted">
                        Tạo site key & secret key tại trang quản lý <strong>Google reCAPTCHA</strong>, chọn loại v2/v3 phù hợp.
                    </small>
                </div>
            </div>
        </div>
    </div>

    <div class="form-section">
        <div class="form-section-header">
            <i class="fa-solid fa-cloud text-primary"></i>
            Cloudflare Turnstile
        </div>
        <div class="form-section-body">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Site key</label>
                    <input type="text" name="cf_site_key" class="form-control" value="<?= htmlspecialchars($settings['cf_site_key'] ?? '') ?>" placeholder="Turnstile site key">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Secret key</label>
                    <input type="text" name="cf_secret_key" class="form-control" value="<?= htmlspecialchars($settings['cf_secret_key'] ?? '') ?>" placeholder="Turnstile secret key">
                </div>
                <div class="col-12">
                    <small class="text-muted">
                        Tạo site key & secret key tại mục <strong>Turnstile</strong> trong Cloudflare dashboard.
                    </small>
                </div>
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-end gap-2 mt-3">
        <button type="submit" class="btn btn-primary">
            <i class="fa-solid fa-floppy-disk me-1"></i>Lưu cấu hình
        </button>
    </div>
</form>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layout_admin.php';

