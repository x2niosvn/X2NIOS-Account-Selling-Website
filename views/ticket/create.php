<?php
$pageTitle = 'Báo lỗi sản phẩm';
$order = $order ?? [];
$orderId = (int)($orderId ?? 0);
ob_start();
?>
<!-- Hero Banner -->
<div class="hero-banner hero-banner-sm mb-4">
    <div class="hero-content">
        <h1 class="hero-title">Báo lỗi sản phẩm</h1>
        <p class="hero-subtitle">Gửi yêu cầu hỗ trợ cho đơn hàng trong 30 ngày</p>
    </div>
</div>

<?php if (!empty($_SESSION['error'])): ?>
<div class="alert alert-danger alert-dismissible rounded-3"><?= htmlspecialchars($_SESSION['error']) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php unset($_SESSION['error']); endif; ?>

<div class="auth-card profile-section product-detail-card">
    <h5 class="profile-section-title mb-3"><span class="title-bar"></span>Đơn hàng cần báo lỗi</h5>
    <p class="mb-4"><span class="text-muted">Đơn #<?= $orderId ?></span> – <strong><?= htmlspecialchars($order['product_name'] ?? '') ?></strong><?= !empty($order['variant_name']) ? ' <span class="text-muted">(' . htmlspecialchars($order['variant_name']) . ')</span>' : '' ?></p>

    <form method="POST" action="<?= url('ticket/create') ?>">
        <input type="hidden" name="order_id" value="<?= $orderId ?>">
        <div class="mb-3">
            <label class="form-label fw-semibold">Mức độ ưu tiên</label>
            <select name="priority" class="form-select form-control-auth">
                <option value="1">Bình thường</option>
                <option value="2">Cao</option>
                <option value="3">Gấp</option>
            </select>
        </div>
        <div class="mb-4">
            <label class="form-label fw-semibold">Loại lỗi</label>
            <select name="category" class="form-select form-control-auth">
                <option value="">Chọn loại lỗi</option>
                <option value="Không đăng nhập được">Không đăng nhập được</option>
                <option value="Tài khoản bị khóa">Tài khoản bị khóa</option>
                <option value="Sai thông tin tài khoản">Sai thông tin tài khoản</option>
                <option value="Chậm nhận tài khoản">Chậm nhận tài khoản</option>
                <option value="Khác">Khác</option>
            </select>
        </div>
        <div class="mb-4">
            <label class="form-label fw-semibold">Nội dung báo lỗi <span class="text-danger">*</span></label>
            <textarea name="message" class="form-control form-control-auth" rows="5" required placeholder="Mô tả lỗi gặp phải (tài khoản không đăng nhập được, sai thông tin, v.v.)"></textarea>
        </div>
        <div class="ticket-create-actions">
            <button type="submit" class="ticket-create-btn-submit"><i class="fa-solid fa-paper-plane me-2"></i>Gửi báo lỗi</button>
            <a href="<?= url('orders') ?>" class="ticket-create-btn-cancel"><i class="fa-solid fa-times me-2"></i>Hủy</a>
        </div>
    </form>
</div>
<style>
.ticket-create-actions { display: flex; flex-wrap: wrap; gap: 0.75rem; align-items: center; margin-top: 0.5rem; }
.ticket-create-btn-submit, .ticket-create-btn-cancel { display: inline-flex; align-items: center; justify-content: center; padding: 0.65rem 1.35rem; border-radius: 10px; font-weight: 600; font-size: 0.95rem; text-decoration: none; line-height: 1.2; transition: all 0.2s; border: none; cursor: pointer; }
.ticket-create-btn-submit { background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%); color: #fff; }
.ticket-create-btn-submit:hover { background: linear-gradient(135deg, #16213e 0%, #1a1a2e 100%); color: #fff; transform: translateY(-1px); }
.ticket-create-btn-cancel { background: #fff; color: #495057; border: 2px solid #dee2e6; }
.ticket-create-btn-cancel:hover { background: #f8f9fa; border-color: #adb5bd; color: #212529; }
</style>
<?php
$content = ob_get_clean();
require ROOT_PATH . '/views/layout.php';