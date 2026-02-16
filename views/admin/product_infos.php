<?php
$pageTitle = $product ? 'Tài khoản: ' . $product['name'] : 'Quản lý tài khoản';
ob_start();
$availCount = 0;
$soldCount = 0;
foreach ($infos ?? [] as $i) {
    if (($i['status'] ?? 0) == 1) $availCount++; else $soldCount++;
}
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
.info-data { font-family: monospace; font-size: 0.85rem; max-width: 250px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
@media (max-width: 576px) {
    .dash-section-header { padding: 0.9rem 1rem; font-size: 0.9rem; }
    .dash-table-wrap { padding: 0.75rem 1rem; overflow-x: auto; }
    .dash-card .card-body { padding: 1rem 1.25rem; }
    .dash-card .dash-icon { width: 42px; height: 42px; font-size: 1.1rem; }
    .btn-action { padding: 0.25rem 0.5rem; font-size: 0.75rem; }
}
</style>

<?php if ($product && $variant): ?>
<div class="page-breadcrumb">
    <a href="<?= url('admin/products') ?>"><i class="fa-solid fa-boxes-stacked me-1"></i>Sản phẩm</a>
    <span class="mx-2 text-muted">/</span>
    <a href="<?= url('admin/product/' . $product['id'] . '/variants') ?>"><?= htmlspecialchars($product['name']) ?></a>
    <span class="mx-2 text-muted">/</span>
    <span class="fw-semibold"><?= htmlspecialchars($variant['name']) ?></span>
</div>

<!-- Stat Cards -->
<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="card dash-card h-100 shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <p class="dash-label mb-1">Tổng tài khoản</p>
                        <div class="dash-value text-dark"><?= count($infos ?? []) ?></div>
                    </div>
                    <div class="dash-icon" style="background:linear-gradient(135deg,#0dcaf0,#48cae4);color:#fff;box-shadow:0 4px 14px rgba(13,202,240,0.35)">
                        <i class="fa-solid fa-key"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="card dash-card h-100 shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <p class="dash-label mb-1">Còn hàng</p>
                        <div class="dash-value text-success"><?= $availCount ?></div>
                    </div>
                    <div class="dash-icon" style="background:linear-gradient(135deg,#198754,#20c997);color:#fff;box-shadow:0 4px 14px rgba(25,135,84,0.35)">
                        <i class="fa-solid fa-check"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="card dash-card h-100 shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <p class="dash-label mb-1">Đã bán</p>
                        <div class="dash-value text-secondary"><?= $soldCount ?></div>
                    </div>
                    <div class="dash-icon" style="background:linear-gradient(135deg,#6c757d,#94a3b8);color:#fff;box-shadow:0 4px 14px rgba(108,117,125,0.35)">
                        <i class="fa-solid fa-shopping-cart"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bảng danh sách tài khoản -->
<div class="dash-section">
    <div class="dash-section-header">
        <span><i class="fa-solid fa-key me-2 text-primary"></i>Danh sách tài khoản - <?= htmlspecialchars($variant['name']) ?></span>
        <a href="<?= url('admin/product/' . $product['id'] . '/info/add') ?>?variant_id=<?= $variantId ?>" class="btn btn-primary"><i class="fa-solid fa-plus me-1"></i>Thêm tài khoản</a>
    </div>
    <div class="dash-table-wrap">
        <table id="tableInfos" class="table table-hover w-100">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nội dung</th>
                    <th class="text-center">Trạng thái</th>
                    <th class="text-end">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($infos ?? [] as $i): ?>
                <tr>
                    <td class="text-muted"><?= $i['id'] ?></td>
                    <td><span class="info-data" title="<?= htmlspecialchars($i['data']) ?>"><?= htmlspecialchars(mb_substr($i['data'], 0, 80)) ?><?= mb_strlen($i['data']) > 80 ? '...' : '' ?></span></td>
                    <td class="text-center">
                        <span class="badge <?= ($i['status'] ?? 0) == 1 ? 'bg-success' : 'bg-secondary' ?>"><?= ($i['status'] ?? 0) == 1 ? 'Còn' : 'Đã bán' ?></span>
                    </td>
                    <td class="text-end">
                        <div class="btn-actions-wrap justify-content-end">
                            <a href="<?= url('admin/product/' . $product['id'] . '/info/edit/' . $i['id']) ?>" class="btn btn-sm btn-action btn-outline-warning" title="Sửa"><i class="fa-solid fa-pen"></i></a>
                            <a href="<?= url('admin/product/' . $product['id'] . '/info/delete/' . $i['id']) ?>?variant_id=<?= $variantId ?>" class="btn btn-sm btn-action btn-outline-danger" title="Xóa" onclick="return confirm('Bạn có chắc muốn xóa tài khoản này?')"><i class="fa-solid fa-trash"></i></a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($infos)): ?>
                <tr><td colspan="4" class="text-center text-muted py-4"><i class="fa-solid fa-inbox me-2"></i>Chưa có tài khoản nào. Bấm "Thêm tài khoản" phía trên.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php
$hasInfos = !empty($infos);
$scripts = '
<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/datatables.net@1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/datatables.net-bs5@1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script>
$(function(){
    ' . ($hasInfos ? '$("#tableInfos").DataTable({pageLength:10,language:{url:"https://cdn.datatables.net/plug-ins/1.13.6/i18n/vi.json"},order:[[0,"desc"]]});' : '') . '
});
</script>';
?>
<?php else: ?>
<div class="alert alert-warning">
    <i class="fa-solid fa-exclamation-triangle me-2"></i>
    Vào <a href="<?= url('admin/products') ?>" class="alert-link">danh sách sản phẩm</a> → chọn sản phẩm → Quản lý gói → bấm nút tài khoản ở cột thao tác của từng gói.
</div>
<?php $scripts = ''; ?>
<?php endif; ?>

<?php
$content = ob_get_clean();
require ROOT_PATH . '/views/layout_admin.php';
