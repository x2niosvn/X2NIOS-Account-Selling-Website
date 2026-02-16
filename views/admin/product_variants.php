<?php
$pageTitle = $product ? 'Gói sản phẩm: ' . $product['name'] : 'Quản lý gói';
ob_start();
?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/datatables.net-bs5@1.13.6/css/dataTables.bootstrap5.min.css">
<style>
.dash-card { border: none; border-radius: 16px; overflow: hidden; transition: all 0.25s ease; }
.dash-card:hover { transform: translateY(-4px); box-shadow: 0 12px 40px rgba(0,0,0,0.12); }
.dash-card .card-body { padding: 1.25rem 1.5rem; }
.dash-card .dash-icon { width: 52px; height: 52px; border-radius: 14px; display: flex; align-items: center; justify-content: center; font-size: 1.4rem; flex-shrink: 0; }
.dash-card .dash-value { font-size: clamp(1.35rem, 4vw, 1.9rem); font-weight: 700; margin: 0.35rem 0; letter-spacing: -0.02em; line-height: 1.2; }
.dash-card .dash-label { font-size: 0.8rem; font-weight: 500; color: #64748b; margin: 0; text-transform: uppercase; letter-spacing: 0.03em; }
.dash-section { background: #fff; border-radius: 16px; box-shadow: 0 2px 16px rgba(0,0,0,0.06); margin-bottom: 1.5rem; overflow: hidden; border: 1px solid rgba(0,0,0,0.04); }
.dash-section-header { padding: 1rem 1.5rem; background: linear-gradient(180deg,#fafbfc 0%,#fff 100%); border-bottom: 1px solid #e2e8f0; font-weight: 600; font-size: 0.95rem; color: #334155; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 0.5rem; }
.dash-section-header .btn { border-radius: 10px; font-weight: 500; padding: 0.4rem 0.9rem; font-size: 0.8rem; }
.dash-table-wrap { padding: 1rem 1.5rem; }
.dash-table-wrap .table { font-size: 0.9rem; }
.dash-table-wrap .table thead th { background: #f1f5f9 !important; color: #475569; font-weight: 600; font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.03em; padding: 0.85rem 1rem; border: none; border-bottom: 2px solid #e2e8f0; }
.dash-table-wrap .table tbody td { padding: 0.75rem 1rem; vertical-align: middle; border-color: #f1f5f9; }
.dash-table-wrap .table tbody tr:hover { background: #f8fafc !important; }
.dash-table-wrap .table tbody tr { transition: background 0.2s; }
.dataTables_wrapper { font-size: 0.9rem; }
.dataTables_wrapper .dataTables_filter input { border-radius: 8px; border: 2px solid #e2e8f0; padding: 0.4rem 0.75rem; }
.dataTables_wrapper .dataTables_length select { border-radius: 8px; border: 2px solid #e2e8f0; padding: 0.35rem 1.5rem; }
.dataTables_wrapper .dataTables_paginate .paginate_button { border-radius: 8px !important; margin: 0 2px; }
.dataTables_wrapper .dataTables_info { color: #64748b; font-size: 0.85rem; }
.btn-action { border-radius: 8px; padding: 0.35rem 0.65rem; font-size: 0.8rem; transition: all 0.2s; }
.btn-action:hover { transform: translateY(-1px); }
.btn-actions-wrap { display: flex; flex-wrap: nowrap; gap: 0.35rem; white-space: nowrap; }
.page-breadcrumb { font-size: 0.9rem; margin-bottom: 1rem; }
.page-breadcrumb a { color: #64748b; text-decoration: none; }
.page-breadcrumb a:hover { color: #0d6efd; }
@media (max-width: 576px) {
    .dash-section-header { padding: 0.9rem 1rem; font-size: 0.9rem; }
    .dash-table-wrap { padding: 0.75rem 1rem; overflow-x: auto; }
    .dash-card .card-body { padding: 1rem 1.25rem; }
    .dash-card .dash-icon { width: 42px; height: 42px; font-size: 1.1rem; }
    .btn-action { padding: 0.25rem 0.5rem; font-size: 0.75rem; }
}
</style>

<?php if ($product): ?>
<div class="page-breadcrumb">
    <a href="<?= url('admin/products') ?>"><i class="fa-solid fa-boxes-stacked me-1"></i>Sản phẩm</a>
    <span class="mx-2 text-muted">/</span>
    <span class="fw-semibold"><?= htmlspecialchars($product['name']) ?></span>
</div>

<!-- Stat Card -->
<div class="row g-3 mb-4">
    <div class="col-12 col-md-6 col-lg-4">
        <div class="card dash-card h-100 shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <p class="dash-label mb-1">Tổng gói</p>
                        <div class="dash-value text-dark"><?= count($variants) ?></div>
                    </div>
                    <div class="dash-icon" style="background:linear-gradient(135deg,#0dcaf0,#48cae4);color:#fff;box-shadow:0 4px 14px rgba(13,202,240,0.35)">
                        <i class="fa-solid fa-layer-group"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bảng danh sách gói -->
<div class="dash-section">
    <div class="dash-section-header">
        <span><i class="fa-solid fa-layer-group me-2 text-primary"></i>Danh sách gói</span>
        <a href="<?= url('admin/product/' . $product['id'] . '/variant/add') ?>" class="btn btn-primary"><i class="fa-solid fa-plus me-1"></i>Thêm gói</a>
    </div>
    <div class="dash-table-wrap">
        <table id="tableVariants" class="table table-hover w-100">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Tên gói</th>
                    <th class="text-end">Giá</th>
                    <th class="text-center">Tài khoản còn</th>
                    <th>Thứ tự</th>
                    <th class="text-center">Trạng thái</th>
                    <th>Mô tả sau khi mua</th>
                    <th class="text-end">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($variants as $v): ?>
                <tr>
                    <td class="text-muted"><?= $v['id'] ?></td>
                    <td><strong><?= htmlspecialchars($v['name']) ?></strong></td>
                    <td class="text-end fw-semibold"><?= number_format($v['price']) ?> đ</td>
                    <td class="text-center">
                        <?php $avail = (int)($v['available_count'] ?? 0); ?>
                        <span class="badge <?= $avail > 0 ? 'bg-success' : 'bg-secondary' ?>"><?= $avail ?></span>
                    </td>
                    <td><?= $v['sort_order'] ?? 0 ?></td>
                    <td class="text-center">
                        <?php $vStatus = (int)($v['status'] ?? 1); ?>
                        <a href="<?= url('admin/product/' . $product['id'] . '/variant/toggle/' . $v['id']) ?>" class="btn btn-sm btn-action btn-<?= $vStatus == 1 ? 'outline-success' : 'outline-secondary' ?>" title="<?= $vStatus == 1 ? 'Đang hiển thị - Bấm để ẩn' : 'Đang ẩn - Bấm để hiển thị' ?>">
                            <i class="fa-solid fa-<?= $vStatus == 1 ? 'eye' : 'eye-slash' ?>"></i> <?= $vStatus == 1 ? 'Hiển thị' : 'Ẩn' ?>
                        </a>
                    </td>
                    <td>
                        <?php $descAfter = $v['description_after_buy'] ?? ''; ?>
                        <?php if (!empty($descAfter)): ?>
                        <span class="text-muted small" title="<?= htmlspecialchars($descAfter) ?>"><?= htmlspecialchars(mb_substr($descAfter, 0, 40)) ?><?= mb_strlen($descAfter) > 40 ? '...' : '' ?></span>
                        <?php else: ?>
                        <span class="text-muted">—</span>
                        <?php endif; ?>
                    </td>
                    <td class="text-end">
                        <div class="btn-actions-wrap justify-content-end">
                            <a href="<?= url('admin/product/' . $product['id'] . '/info/add') ?>?variant_id=<?= $v['id'] ?>" class="btn btn-sm btn-action btn-outline-info" title="Thêm tài khoản"><i class="fa-solid fa-plus"></i></a>
                            <a href="<?= url('admin/product/' . $product['id'] . '/infos') ?>?variant_id=<?= $v['id'] ?>" class="btn btn-sm btn-action btn-outline-secondary" title="Quản lý tài khoản"><i class="fa-solid fa-key"></i></a>
                            <a href="<?= url('admin/product/' . $product['id'] . '/variant/edit/' . $v['id']) ?>" class="btn btn-sm btn-action btn-outline-warning" title="Sửa"><i class="fa-solid fa-pen"></i></a>
                            <a href="<?= url('admin/product/' . $product['id'] . '/variant/delete/' . $v['id']) ?>" class="btn btn-sm btn-action btn-outline-danger" title="Xóa" onclick="return confirm('Bạn có chắc muốn xóa gói này?')"><i class="fa-solid fa-trash"></i></a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($variants)): ?>
                <tr><td colspan="8" class="text-center text-muted py-4"><i class="fa-solid fa-inbox me-2"></i>Chưa có gói nào. Thêm gói như 1 tháng, 1 tuần, 1 ngày...</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php
$hasVariants = !empty($variants);
$scripts = '
<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/datatables.net@1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/datatables.net-bs5@1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script>
$(function(){
    ' . ($hasVariants ? '$("#tableVariants").DataTable({pageLength:10,language:{url:"https://cdn.datatables.net/plug-ins/1.13.6/i18n/vi.json"},order:[[2,"asc"]]});' : '') . '
});
</script>';
?>
<?php else: ?>
<div class="alert alert-warning">
    <i class="fa-solid fa-exclamation-triangle me-2"></i>
    Chọn sản phẩm từ <a href="<?= url('admin/products') ?>" class="alert-link">danh sách sản phẩm</a> để quản lý gói.
</div>
<?php $scripts = ''; ?>
<?php endif; ?>

<?php
$content = ob_get_clean();
require ROOT_PATH . '/views/layout_admin.php';
