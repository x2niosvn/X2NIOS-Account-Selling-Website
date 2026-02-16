<?php
$pageTitle = !empty($coupon) ? 'Sửa mã giảm giá' : 'Thêm mã giảm giá';
ob_start();
?>
<style>
.dash-section { background: #fff; border-radius: 16px; box-shadow: 0 2px 16px rgba(0,0,0,0.06); margin-bottom: 1.5rem; overflow: hidden; border: 1px solid rgba(0,0,0,0.04); }
.dash-section-header { padding: 1rem 1.5rem; background: linear-gradient(180deg,#fafbfc 0%,#fff 100%); border-bottom: 1px solid #e2e8f0; font-weight: 600; font-size: 0.95rem; color: #334155; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 0.5rem; }
.dash-table-wrap { padding: 1rem 1.5rem; }
@media (max-width: 576px) {
    .dash-section-header { padding: 0.9rem 1rem; font-size: 0.9rem; }
    .dash-table-wrap { padding: 0.75rem 1rem; }
}
</style>

<div class="dash-section">
    <div class="dash-section-header">
        <span><i class="fa-solid fa-ticket-simple me-2 text-primary"></i><?= $pageTitle ?></span>
    </div>
    <div class="dash-table-wrap">
        <form method="POST" action="<?= url('admin/coupons/save') ?>" class="row g-3">
            <input type="hidden" name="id" value="<?= (int)($coupon['id'] ?? 0) ?>">

            <div class="col-md-4">
                <label class="form-label">Mã giảm giá</label>
                <div class="input-group">
                    <input type="text" name="coupon_code" id="coupon_code" class="form-control" required value="<?= htmlspecialchars($coupon['coupon_code'] ?? '') ?>">
                    <button class="btn btn-outline-secondary" type="button" id="btnGenerateCoupon"><i class="fa-solid fa-wand-magic-sparkles me-1"></i>Gen</button>
                </div>
                <small class="text-muted">Gồm 10 ký tự in hoa (A-Z, 0-9).</small>
            </div>

            <div class="col-md-3">
                <label class="form-label">Giảm (%)</label>
                <input type="number" name="discount" class="form-control" min="1" max="100" step="1" value="<?= htmlspecialchars($coupon['discount'] ?? 0) ?>">
            </div>

            <div class="col-md-3">
                <label class="form-label">Giới hạn lượt dùng</label>
                <input type="number" name="use_limit" class="form-control" min="0" value="<?= htmlspecialchars($coupon['use_limit'] ?? 0) ?>">
                <small class="text-muted">0 = không giới hạn</small>
            </div>

            <div class="col-md-4">
                <label class="form-label">Bắt đầu từ</label>
                <input type="datetime-local" name="start_time" class="form-control" value="<?= !empty($coupon['start_time']) ? date('Y-m-d\TH:i', strtotime($coupon['start_time'])) : '' ?>">
            </div>

            <div class="col-md-4">
                <label class="form-label">Kết thúc lúc</label>
                <input type="datetime-local" name="end_time" class="form-control" value="<?= !empty($coupon['end_time']) ? date('Y-m-d\TH:i', strtotime($coupon['end_time'])) : '' ?>">
            </div>

            <div class="col-md-4">
                <label class="form-label">Đã dùng</label>
                <input type="number" class="form-control" value="<?= (int)($coupon['total_used'] ?? 0) ?>" disabled>
            </div>

            <div class="col-12">
                <div class="form-check mt-1">
                    <input class="form-check-input" type="checkbox" name="one_time" id="one_time" <?= !empty($coupon['one_time']) ? 'checked' : '' ?>>
                    <label class="form-check-label" for="one_time">Mỗi user chỉ sử dụng được <strong>1 lần</strong></label>
                </div>
            </div>

            <div class="col-12 mt-2">
                <button type="submit" class="btn btn-primary">
                    <i class="fa-solid fa-save me-1"></i>Lưu
                </button>
                <a href="<?= url('admin/coupons') ?>" class="btn btn-outline-secondary ms-2">Hủy</a>
            </div>
        </form>
    </div>
</div>
<?php
$content = ob_get_clean();
$content .= '
<script>
document.addEventListener("DOMContentLoaded", function() {
    var btnGen = document.getElementById("btnGenerateCoupon");
    var input = document.getElementById("coupon_code");
    if (btnGen && input) {
        btnGen.addEventListener("click", function() {
            var chars = "ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789";
            var code = "";
            for (var i = 0; i < 10; i++) {
                code += chars.charAt(Math.floor(Math.random() * chars.length));
            }
            input.value = code;
        });
    }
});
</script>';
require ROOT_PATH . '/views/layout_admin.php';
?>

