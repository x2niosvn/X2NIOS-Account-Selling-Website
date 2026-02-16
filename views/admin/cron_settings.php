<?php
$pageTitle = 'Cài đặt Cron';
ob_start();
$s = $settings ?? [];
?>
<style>
.form-section { background: #fff; border-radius: 16px; box-shadow: 0 2px 16px rgba(0,0,0,0.06); overflow: hidden; border: 1px solid rgba(0,0,0,0.04); margin-bottom: 1.5rem; }
.form-section-header { padding: 1rem 1.5rem; background: linear-gradient(180deg,#fafbfc 0%,#fff 100%); border-bottom: 1px solid #e2e8f0; font-weight: 600; font-size: 0.95rem; color: #334155; display: flex; align-items: center; gap: 0.5rem; }
.form-section-body { padding: 1.5rem; }
.form-section-body .form-label { font-weight: 500; color: #475569; }
.form-section-body .form-control { border-radius: 10px; border: 2px solid #e2e8f0; padding: 0.5rem 0.75rem; }
.cron-url-wrap { display: flex; gap: 0.5rem; align-items: center; }
.cron-url-wrap .form-control { font-family: monospace; font-size: 0.85rem; }
</style>

<form method="POST">
    <!-- Cron nạp tiền (API MBBank) -->
    <div class="form-section">
        <div class="form-section-header">
            <i class="fa-solid fa-credit-card text-primary"></i>
            Cron nạp tiền (API)
        </div>
        <div class="form-section-body">
            <p class="text-muted small mb-3">Gọi định kỳ để kiểm tra giao dịch nạp tiền qua MBBank và tự động cộng tiền vào ví user.</p>
            <div class="mb-3">
                <label class="form-label">Key bí mật (token)</label>
                <input type="text" name="cron_topup_secret" class="form-control" placeholder="Để trống sẽ tạo tự động khi lưu" value="<?= htmlspecialchars($s['cron_topup_secret'] ?? '') ?>">
                <small class="text-muted">Dùng trong URL: <code>?key=...</code>. Đổi key khi cần bảo mật lại.</small>
            </div>
            <?php
            $topupKey = $s['cron_topup_secret'] ?? '';
            $topupUrl = $topupKey ? (rtrim(BASE_URL, '/') . '/cron/topup?key=' . $topupKey) : '';
            ?>
            <div class="mb-0">
                <label class="form-label">URL Cron nạp tiền</label>
                <div class="cron-url-wrap">
                    <input type="text" class="form-control bg-light flex-grow-1" id="cronTopupUrl" value="<?= htmlspecialchars($topupUrl) ?>" readonly>
                    <?php if ($topupUrl): ?>
                    <button type="button" class="btn btn-outline-secondary" onclick="var u=document.getElementById('cronTopupUrl'); u.select(); navigator.clipboard.writeText(u.value); if(typeof showToast==='function') showToast('Đã copy!'); else alert('Đã copy!');"><i class="fa-solid fa-copy"></i></button>
                    <?php endif; ?>
                </div>
                <small class="text-muted">Ví dụ crontab: <code>*/5 * * * *</code> (mỗi 5 phút) gọi URL này.</small>
            </div>
        </div>
    </div>

    <!-- Cron kiểm tra hàng + Discord -->
    <div class="form-section" id="alert">
        <div class="form-section-header">
            <i class="fa-solid fa-bell text-warning"></i>
            Cron kiểm tra hàng sắp hết + Discord
        </div>
        <div class="form-section-body">
            <p class="text-muted small mb-3">Gọi định kỳ để kiểm tra sản phẩm sắp hết hàng; nếu có và đã cấu hình Discord thì gửi thông báo vào kênh.</p>
            <div class="row g-3 mb-3">
                <div class="col-md-4">
                    <label class="form-label">Ngưỡng cảnh báo (số tin còn ≤)</label>
                    <input type="number" name="low_stock_threshold" class="form-control" min="1" max="100" value="<?= (int)($s['low_stock_threshold'] ?? 2) ?>">
                </div>
                <div class="col-md-8">
                    <label class="form-label">Discord Webhook URL</label>
                    <input type="url" name="discord_webhook_url" class="form-control" placeholder="https://discord.com/api/webhooks/..." value="<?= htmlspecialchars($s['discord_webhook_url'] ?? '') ?>">
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Token bí mật (URL cron kiểm tra hàng)</label>
                <input type="hidden" name="cron_stock_token" id="cronStockToken" value="<?= htmlspecialchars($s['cron_stock_token'] ?? '') ?>">
                <input type="text" class="form-control bg-light" value="<?= !empty($s['cron_stock_token']) ? '••••••••' : 'Chưa có (lưu để tạo)' ?>" readonly>
                <div class="form-check mt-2">
                    <input class="form-check-input" type="checkbox" id="regenerateCronToken" name="regenerate_cron_token" value="1">
                    <label class="form-check-label" for="regenerateCronToken">Tạo token mới (URL cron sẽ đổi)</label>
                </div>
            </div>
            <?php
            $cronToken = $s['cron_stock_token'] ?? '';
            $cronUrl = $cronToken ? (rtrim(BASE_URL, '/') . '/cron/check-stock?token=' . $cronToken) : '';
            ?>
            <div class="mb-0">
                <label class="form-label">URL Cron kiểm tra hàng</label>
                <div class="cron-url-wrap">
                    <input type="text" class="form-control bg-light flex-grow-1" id="cronStockUrl" value="<?= htmlspecialchars($cronUrl) ?>" readonly>
                    <?php if ($cronUrl): ?>
                    <button type="button" class="btn btn-outline-secondary" onclick="var u=document.getElementById('cronStockUrl'); u.select(); navigator.clipboard.writeText(u.value); if(typeof showToast==='function') showToast('Đã copy!'); else alert('Đã copy!');"><i class="fa-solid fa-copy"></i></button>
                    <?php endif; ?>
                </div>
                <small class="text-muted">Ví dụ crontab: <code>0 * * * *</code> (mỗi giờ).</small>
            </div>
        </div>
    </div>
    <script>
    document.getElementById('regenerateCronToken') && document.getElementById('regenerateCronToken').addEventListener('change', function(){
        document.getElementById('cronStockToken').value = this.checked ? '' : '<?= htmlspecialchars($s['cron_stock_token'] ?? '', ENT_QUOTES) ?>';
    });
    </script>

    <div class="mb-4">
        <button type="submit" class="btn btn-primary btn-lg"><i class="fa-solid fa-save me-1"></i>Lưu cài đặt Cron</button>
    </div>
</form>

<?php
$content = ob_get_clean();
require ROOT_PATH . '/views/layout_admin.php';
