<?php
$pageTitle = $info ? 'Sửa tài khoản' : 'Thêm tài khoản';
ob_start();
$variants = $variants ?? [];
$selectedVariant = $info['variant_id'] ?? $presetVariantId ?? '';
?>
<style>
.form-section { background: #fff; border-radius: 16px; box-shadow: 0 2px 16px rgba(0,0,0,0.06); overflow: hidden; border: 1px solid rgba(0,0,0,0.04); margin-bottom: 1.5rem; }
.form-section-header { padding: 1rem 1.5rem; background: linear-gradient(180deg,#fafbfc 0%,#fff 100%); border-bottom: 1px solid #e2e8f0; font-weight: 600; font-size: 0.95rem; color: #334155; display: flex; align-items: center; gap: 0.5rem; }
.form-section-body { padding: 1.5rem; }
.form-section-body .form-label { font-weight: 500; color: #475569; }
.form-section-body .form-control, .form-section-body .form-select { border-radius: 10px; border: 2px solid #e2e8f0; padding: 0.5rem 0.75rem; }
.form-section-body .form-control:focus, .form-section-body .form-select:focus { border-color: #0d6efd; box-shadow: 0 0 0 3px rgba(13,110,253,0.15); }
.form-section-body .btn { border-radius: 10px; font-weight: 500; padding: 0.5rem 1.25rem; transition: all 0.2s; }
.form-section-body .btn:hover { transform: translateY(-1px); }
.page-breadcrumb { font-size: 0.9rem; margin-bottom: 1rem; }
.page-breadcrumb a { color: #64748b; text-decoration: none; }
.page-breadcrumb a:hover { color: #0d6efd; }
@media (max-width: 576px) { .form-section-body { padding: 1rem; } }
</style>

<div class="page-breadcrumb">
    <a href="<?= url('admin/products') ?>"><i class="fa-solid fa-boxes-stacked me-1"></i>Sản phẩm</a>
    <span class="mx-2 text-muted">/</span>
    <a href="<?= url('admin/product/' . $product['id'] . '/variants') ?>"><?= htmlspecialchars($product['name']) ?></a>
    <span class="mx-2 text-muted">/</span>
    <span class="fw-semibold"><?= $pageTitle ?></span>
</div>

<div class="form-section">
    <div class="form-section-header">
        <i class="fa-solid fa-<?= $info ? 'pen' : 'plus' ?> text-primary"></i>
        <?= $pageTitle ?> - <?= htmlspecialchars($product['name']) ?>
    </div>
    <div class="form-section-body">
        <form method="POST" action="<?= url('admin/product/info/save') ?>">
            <input type="hidden" name="id" value="<?= $info['id'] ?? '' ?>">
            <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
            <?php if (!empty($variants)): ?>
            <div class="mb-4">
                <label class="form-label">Gói <span class="text-danger">*</span></label>
                <select name="variant_id" class="form-select" required>
                    <option value="">-- Chọn gói --</option>
                    <?php foreach ($variants as $v): ?>
                    <option value="<?= $v['id'] ?>" <?= (string)$selectedVariant === (string)$v['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($v['name']) ?> - <?= number_format($v['price']) ?> đ
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <?php else: ?>
            <input type="hidden" name="variant_id" value="">
            <?php endif; ?>
            <div class="mb-4">
                <label class="form-label">Nội dung tài khoản <span class="text-danger">*</span></label>
                <textarea name="data" class="form-control" rows="6" required placeholder="username|password hoặc nội dung đơn hàng (mỗi dòng 1 tài khoản nếu nhập nhiều)"><?= htmlspecialchars($info['data'] ?? '') ?></textarea>
                <small class="text-muted">VD: email@test.com|password123 hoặc user:xxx|pass:yyy</small>
            </div>
            <div class="mb-4">
                <label class="form-label">Trạng thái</label>
                <select name="status" class="form-select">
                    <option value="1" <?= ($info['status'] ?? 1) == 1 ? 'selected' : '' ?>>Còn hàng</option>
                    <option value="0" <?= ($info['status'] ?? 1) == 0 ? 'selected' : '' ?>>Đã bán</option>
                </select>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <button type="submit" class="btn btn-primary"><i class="fa-solid fa-save me-1"></i>Lưu</button>
                <a href="<?= url('admin/product/' . $product['id'] . '/variants') ?>" class="btn btn-outline-secondary"><i class="fa-solid fa-arrow-left me-1"></i>Quay lại</a>
            </div>
        </form>
    </div>
</div>

<?php
$content = ob_get_clean();
require ROOT_PATH . '/views/layout_admin.php';
