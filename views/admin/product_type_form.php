<?php
$pageTitle = $type ? 'Sửa loại sản phẩm' : 'Thêm loại sản phẩm';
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
@media (max-width: 576px) { .form-section-body { padding: 1rem; } }
</style>

<div class="form-section">
    <div class="form-section-header">
        <i class="fa-solid fa-<?= $type ? 'pen' : 'plus' ?> text-primary"></i>
        <?= $pageTitle ?>
    </div>
    <div class="form-section-body">
        <form method="POST" action="<?= url('admin/product-type/save') ?>">
            <input type="hidden" name="id" value="<?= $type['id'] ?? 0 ?>">
            <div class="mb-4">
                <label class="form-label">Tên loại sản phẩm <span class="text-danger">*</span></label>
                <input type="text" name="name" class="form-control" required placeholder="VD: Game, Streaming" value="<?= htmlspecialchars($type['name'] ?? '') ?>">
            </div>
            <div class="mb-4">
                <label class="form-label">Mô tả</label>
                <textarea name="description" class="form-control" rows="3" placeholder="Mô tả ngắn về loại sản phẩm"><?= htmlspecialchars($type['description'] ?? '') ?></textarea>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <button type="submit" class="btn btn-primary"><i class="fa-solid fa-save me-1"></i>Lưu</button>
                <a href="<?= url('admin/product-types') ?>" class="btn btn-outline-secondary"><i class="fa-solid fa-arrow-left me-1"></i>Quay lại</a>
            </div>
        </form>
    </div>
</div>

<?php
$content = ob_get_clean();
require ROOT_PATH . '/views/layout_admin.php';
