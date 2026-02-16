<?php
/** @var array $settings */
$pageTitle = 'Cấu hình giới thiệu';
ob_start();
?>
<style>
.form-section { background: #fff; border-radius: 16px; box-shadow: 0 2px 16px rgba(0,0,0,0.06); overflow: hidden; border: 1px solid rgba(0,0,0,0.04); margin-bottom: 1.5rem; }
.form-section-header { padding: 1rem 1.5rem; background: linear-gradient(180deg,#fafbfc 0%,#fff 100%); border-bottom: 1px solid #e2e8f0; font-weight: 600; font-size: 0.95rem; color: #334155; display: flex; align-items: center; gap: 0.5rem; }
.form-section-body { padding: 1.5rem; }
.form-section-body .form-label { font-weight: 500; color: #475569; }
.form-section-body .form-control { border-radius: 10px; border: 2px solid #e2e8f0; padding: 0.5rem 0.75rem; }
.info-box { background: #f8fafc; border-radius: 10px; padding: 1rem; font-size: 0.9rem; color: #475569; margin-bottom: 1rem; }
</style>

<form method="POST" autocomplete="off">
    <div class="form-section">
        <div class="form-section-header">
            <i class="fa-solid fa-user-group text-primary"></i>
            Chương trình giới thiệu
        </div>
        <div class="form-section-body">
            <div class="form-check form-switch mb-3">
                <input class="form-check-input" type="checkbox" name="enabled" id="ref_enabled" <?= !empty($settings['enabled']) ? 'checked' : '' ?>>
                <label class="form-check-label" for="ref_enabled">Bật chương trình giới thiệu</label>
            </div>
            <div class="info-box">
                <p class="mb-1"><strong>Cách hoạt động:</strong></p>
                <ul class="mb-0 ps-3 small">
                    <li>Mỗi user có một <strong>mã giới thiệu</strong> (xem tại Hồ sơ).</li>
                    <li>Khi người khác <strong>đăng ký</strong> và nhập mã của bạn, họ trở thành "người được giới thiệu".</li>
                    <li><strong>Người được giới thiệu</strong> được giảm giá <strong>lần mua đầu tiên</strong> (theo % bên dưới).</li>
                    <li><strong>Người giới thiệu</strong> nhận hoa hồng (theo % bên dưới) khi người được giới thiệu <strong>hoàn thành đơn mua đầu tiên</strong>.</li>
                </ul>
            </div>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">% giảm giá cho người dùng mã (lần mua đầu)</label>
                    <input type="number" name="first_discount_percent" class="form-control" min="0" max="100" step="0.01" value="<?= htmlspecialchars($settings['first_discount_percent'] ?? 10) ?>">
                    <small class="text-muted">Ví dụ: 10 = giảm 10% đơn đầu tiên cho người được giới thiệu.</small>
                </div>
                <div class="col-md-6">
                    <label class="form-label">% hoa hồng cho người giới thiệu</label>
                    <input type="number" name="referrer_bonus_percent" class="form-control" min="0" max="100" step="0.01" value="<?= htmlspecialchars($settings['referrer_bonus_percent'] ?? 5) ?>">
                    <small class="text-muted">Tính theo giá trị đơn đầu của người được giới thiệu (sau giảm giá).</small>
                </div>
            </div>
        </div>
    </div>
    <div class="d-flex justify-content-end gap-2">
        <button type="submit" class="btn btn-primary">
            <i class="fa-solid fa-floppy-disk me-1"></i>Lưu cấu hình
        </button>
    </div>
</form>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layout_admin.php';
