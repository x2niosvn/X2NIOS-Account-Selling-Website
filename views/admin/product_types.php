<?php
$pageTitle = 'Quản lý loại sản phẩm';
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
@media (max-width: 576px) {
    .dash-section-header { padding: 0.9rem 1rem; font-size: 0.9rem; }
    .dash-table-wrap { padding: 0.75rem 1rem; overflow-x: auto; }
    .dash-card .card-body { padding: 1rem 1.25rem; }
    .dash-card .dash-icon { width: 42px; height: 42px; font-size: 1.1rem; }
    .btn-action { padding: 0.25rem 0.5rem; font-size: 0.75rem; }
}
</style>

<!-- Stat Card -->
<div class="row g-3 mb-4">
    <div class="col-12 col-md-6 col-lg-4">
        <div class="card dash-card h-100 shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <p class="dash-label mb-1">Tổng loại sản phẩm</p>
                        <div class="dash-value text-dark"><?= number_format($typeCount ?? count($types)) ?></div>
                    </div>
                    <div class="dash-icon" style="background:linear-gradient(135deg,#0dcaf0,#48cae4);color:#fff;box-shadow:0 4px 14px rgba(13,202,240,0.35)">
                        <i class="fa-solid fa-tags"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bảng danh sách -->
<div class="dash-section">
    <div class="dash-section-header">
        <span><i class="fa-solid fa-tags me-2 text-primary"></i>Danh sách loại sản phẩm</span>
        <a href="<?= url('admin/product-type/add') ?>" class="btn btn-primary"><i class="fa-solid fa-plus me-1"></i>Thêm mới</a>
    </div>
    <div class="dash-table-wrap">
        <table id="tableProductTypes" class="table table-hover w-100">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Tên</th>
                    <th>Mô tả</th>
                    <th class="text-center">Số sản phẩm</th>
                    <th class="text-end">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($types as $t): ?>
                <tr>
                    <td class="text-muted"><?= $t['id'] ?></td>
                    <td><strong><?= htmlspecialchars($t['name']) ?></strong></td>
                    <td title="<?= htmlspecialchars($t['description'] ?? '') ?>"><?= htmlspecialchars(mb_substr($t['description'] ?? '', 0, 50)) ?><?= mb_strlen($t['description'] ?? '') > 50 ? '...' : '' ?></td>
                    <td class="text-center">
                        <span class="badge bg-secondary"><?= (int)($t['product_count'] ?? 0) ?></span>
                    </td>
                    <td class="text-end">
                        <div class="btn-actions-wrap justify-content-end">
                            <a href="<?= url('admin/product-type/edit/' . $t['id']) ?>" class="btn btn-sm btn-action btn-outline-warning"><i class="fa-solid fa-pen me-1"></i>Sửa</a>
                            <a href="<?= url('admin/product-type/delete/' . $t['id']) ?>" class="btn btn-sm btn-action btn-outline-danger" onclick="return confirm('Bạn có chắc muốn xóa loại sản phẩm này?')"><i class="fa-solid fa-trash me-1"></i>Xóa</a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($types)): ?>
                <tr><td colspan="5" class="text-center text-muted py-4"><i class="fa-solid fa-inbox me-2"></i>Chưa có loại sản phẩm nào</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php
$content = ob_get_clean();
$hasTypes = !empty($types);
$scripts = '
<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/datatables.net@1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/datatables.net-bs5@1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script>
$(function(){
    ' . ($hasTypes ? '$("#tableProductTypes").DataTable({pageLength:10,language:{url:"https://cdn.datatables.net/plug-ins/1.13.6/i18n/vi.json"},order:[[1,"asc"]]});' : '') . '
});
</script>';
require ROOT_PATH . '/views/layout_admin.php';
