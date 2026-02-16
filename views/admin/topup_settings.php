<?php
$pageTitle = 'API nạp tiền MBBank';
ob_start();
?>
<style>
.form-section { background: #fff; border-radius: 16px; box-shadow: 0 2px 16px rgba(0,0,0,0.06); overflow: hidden; border: 1px solid rgba(0,0,0,0.04); margin-bottom: 1.5rem; }
.form-section-header { padding: 1rem 1.5rem; background: linear-gradient(180deg,#fafbfc 0%,#fff 100%); border-bottom: 1px solid #e2e8f0; font-weight: 600; font-size: 0.95rem; color: #334155; display: flex; align-items: center; gap: 0.5rem; }
.form-section-body { padding: 1.5rem; }
.form-section-body .form-label { font-weight: 500; color: #475569; }
.form-section-body .form-control, .form-section-body .form-select { border-radius: 10px; border: 2px solid #e2e8f0; padding: 0.5rem 0.75rem; }
.form-section-body .form-control:focus { border-color: #0d6efd; box-shadow: 0 0 0 3px rgba(13,110,253,0.15); }
.form-section-body .btn { border-radius: 10px; font-weight: 500; padding: 0.5rem 1.25rem; }
.info-box { background: #f8fafc; border-radius: 10px; padding: 1rem; font-size: 0.9rem; color: #475569; }
.info-box code { background: #e2e8f0; padding: 0.15rem 0.4rem; border-radius: 4px; font-size: 0.85rem; }
</style>

<div class="form-section">
    <div class="form-section-header">
        <i class="fa-solid fa-credit-card text-primary"></i>
        API nạp tiền MBBank - Sieuthicode
    </div>
    <div class="form-section-body">
        <div class="info-box mb-4">
            <i class="fa-solid fa-circle-info me-2"></i>
            API: <code>https://api.sieuthicode.net/historyapimbbankv2/{token}</code>
        </div>
        <form method="POST" class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Số tài khoản nhận tiền <span class="text-danger">*</span></label>
                <input type="text" name="account_number" class="form-control" required placeholder="VD: 1234567890" value="<?= htmlspecialchars($settings['account_number'] ?? '') ?>">
                <small class="text-muted">Dùng cho VietQR</small>
            </div>
            <div class="col-md-6">
                <label class="form-label">Token API <span class="text-danger">*</span></label>
                <input type="text" name="api_token" class="form-control" required placeholder="Token từ sieuthicode.net" value="<?= htmlspecialchars($settings['api_token'] ?? '') ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label">Mã ngân hàng VietQR</label>
                <input type="text" name="bank_code" class="form-control" placeholder="MB (mặc định)" value="<?= htmlspecialchars($settings['bank_code'] ?? 'MB') ?>">
                <small class="text-muted">VD: MB</small>
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-primary"><i class="fa-solid fa-save me-1"></i>Lưu cấu hình</button>
            </div>
        </form>
    </div>
</div>

<div class="form-section">
    <div class="form-section-header">
        <i class="fa-solid fa-clock text-primary"></i>
        URL Cron nạp tiền
    </div>
    <div class="form-section-body">
        <p class="text-muted mb-2">Thêm vào Crontab (chạy mỗi 5 phút):</p>
        <div class="info-box">
            <code><?= url('cron/topup') ?>?key=<?= CRON_TOPUP_SECRET ?></code>
        </div>
        <p class="text-muted small mt-2 mb-0"><i class="fa-solid fa-shield-halved me-1"></i>Đổi <code>CRON_TOPUP_SECRET</code> trong config.php khi deploy production.</p>
    </div>
</div>

<?php
$content = ob_get_clean();
require ROOT_PATH . '/views/layout_admin.php';
