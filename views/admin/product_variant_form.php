<?php
$pageTitle = $variant ? 'Sửa gói' : 'Thêm gói';
ob_start();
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
        <i class="fa-solid fa-<?= $variant ? 'pen' : 'plus' ?> text-primary"></i>
        <?= $pageTitle ?> - <?= htmlspecialchars($product['name']) ?>
    </div>
    <div class="form-section-body">
        <form method="POST" action="<?= url('admin/product/variant/save') ?>">
            <input type="hidden" name="id" value="<?= $variant['id'] ?? 0 ?>">
            <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="mb-4">
                        <label class="form-label">Tên gói <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" required placeholder="VD: 1 tháng, 1 tuần, 1 ngày" value="<?= htmlspecialchars($variant['name'] ?? '') ?>">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-4">
                        <label class="form-label">Giá (VNĐ) <span class="text-danger">*</span></label>
                        <input type="number" name="price" class="form-control" step="1000" required placeholder="VD: 25000" value="<?= $variant['price'] ?? '' ?>">
                    </div>
                </div>
            </div>
            <div class="mb-4">
                <label class="form-label">Thứ tự hiển thị</label>
                <input type="number" name="sort_order" class="form-control" placeholder="0" value="<?= $variant['sort_order'] ?? 0 ?>">
                <small class="text-muted">Số nhỏ hiển thị trước. Gói giá thấp thường đặt trước.</small>
            </div>
            <div class="mb-4">
                <label class="form-label">Mô tả sau khi mua</label>
                <textarea name="description_after_buy" class="form-control" rows="4" placeholder="Hướng dẫn sử dụng, lưu ý... hiển thị cho khách sau khi mua"><?= htmlspecialchars($variant['description_after_buy'] ?? '') ?></textarea>
                <small class="text-muted">Hiển thị trong modal xem chi tiết đơn hàng</small>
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
