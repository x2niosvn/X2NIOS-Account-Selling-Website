<?php
$pageTitle = 'Quản lý sản phẩm';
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
.product-thumb { width: 40px; height: 40px; object-fit: cover; border-radius: 8px; flex-shrink: 0; }
.product-thumb-sm { width: 28px; height: 28px; object-fit: cover; border-radius: 6px; }
.desc-imgs { display: flex; gap: 4px; flex-wrap: wrap; }
.status-badge { font-size: 0.75rem; padding: 0.2rem 0.5rem; border-radius: 6px; }
@media (max-width: 576px) {
    .dash-section-header { padding: 0.9rem 1rem; font-size: 0.9rem; }
    .dash-table-wrap { padding: 0.75rem 1rem; overflow-x: auto; }
    .dash-card .card-body { padding: 1rem 1.25rem; }
    .dash-card .dash-icon { width: 42px; height: 42px; font-size: 1.1rem; }
    .btn-action { padding: 0.25rem 0.5rem; font-size: 0.75rem; }
}
</style>

<!-- Stat Cards -->
<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <a href="<?= url('admin/products') ?>" class="text-decoration-none">
            <div class="card dash-card h-100 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <p class="dash-label mb-1">Tổng sản phẩm</p>
                            <div class="dash-value text-dark"><?= number_format($productCount ?? 0) ?></div>
                        </div>
                        <div class="dash-icon" style="background:linear-gradient(135deg,#0dcaf0,#48cae4);color:#fff;box-shadow:0 4px 14px rgba(13,202,240,0.35)">
                            <i class="fa-solid fa-boxes-stacked"></i>
                        </div>
                    </div>
                </div>
            </div>
        </a>
    </div>
    <div class="col-6 col-xl-3">
        <div class="card dash-card h-100 shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <p class="dash-label mb-1">Đang hiển thị</p>
                        <div class="dash-value text-success"><?= number_format($showCount ?? 0) ?></div>
                    </div>
                    <div class="dash-icon" style="background:linear-gradient(135deg,#198754,#20c997);color:#fff;box-shadow:0 4px 14px rgba(25,135,84,0.35)">
                        <i class="fa-solid fa-eye"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bảng danh sách -->
<div class="dash-section">
    <div class="dash-section-header">
        <span><i class="fa-solid fa-boxes-stacked me-2 text-primary"></i>Danh sách sản phẩm</span>
        <a href="<?= url('admin/product/add') ?>" class="btn btn-primary"><i class="fa-solid fa-plus me-1"></i>Thêm mới</a>
    </div>
    <div class="dash-table-wrap">
        <table id="tableProducts" class="table table-hover w-100">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Ảnh</th>
                    <th>Tên</th>
                    <th>Ảnh mô tả</th>
                    <th>Loại</th>
                    <th class="text-center">Gói</th>
                    <th class="text-center">Trạng thái</th>
                    <th class="text-end">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($products as $p): ?>
                <?php
                $descImgs = !empty($p['description_image']) ? array_map('trim', explode(',', $p['description_image'])) : [];
                ?>
                <tr>
                    <td class="text-muted"><?= $p['id'] ?></td>
                    <td>
                        <?php if (!empty($p['image'])): ?>
                        <img src="<?= htmlspecialchars($p['image']) ?>" alt="" class="product-thumb" onerror="this.style.display='none'; this.nextElementSibling && (this.nextElementSibling.style.display='inline')">
                        <span class="text-muted small" style="display:none">-</span>
                        <?php else: ?>
                        <span class="text-muted small">-</span>
                        <?php endif; ?>
                    </td>
                    <td><strong><?= htmlspecialchars($p['name']) ?></strong></td>
                    <td>
                        <?php if (!empty($descImgs)): ?>
                        <div class="desc-imgs">
                            <?php foreach (array_slice($descImgs, 0, 3) as $img): ?>
                            <img src="<?= htmlspecialchars($img) ?>" alt="" class="product-thumb-sm" onerror="this.style.display='none'" title="<?= htmlspecialchars($img) ?>">
                            <?php endforeach; ?>
                            <?php if (count($descImgs) > 3): ?>
                            <span class="badge bg-light text-dark align-self-center">+<?= count($descImgs) - 3 ?></span>
                            <?php endif; ?>
                        </div>
                        <?php else: ?>
                        <span class="text-muted small">-</span>
                        <?php endif; ?>
                    </td>
                    <td><span class="badge bg-secondary"><?= htmlspecialchars($p['type_name'] ?? '-') ?></span></td>
                    <td class="text-center">
                        <?php $vn = (int)($p['variant_count'] ?? 0); ?>
                        <?php if ($vn > 0): ?>
                        <span class="badge bg-primary"><?= $vn ?> gói</span>
                        <?php else: ?>
                        <span class="badge bg-warning text-dark">Chưa có gói</span>
                        <?php endif; ?>
                    </td>
                    <td class="text-center">
                        <?php $pStatus = (int)($p['status'] ?? 1); ?>
                        <a href="<?= url('admin/product/toggle/' . $p['id']) ?>" class="btn btn-sm btn-action btn-<?= $pStatus == 1 ? 'outline-success' : 'outline-secondary' ?>" title="<?= $pStatus == 1 ? 'Đang hiển thị - Bấm để ẩn' : 'Đang ẩn - Bấm để hiển thị' ?>">
                            <i class="fa-solid fa-<?= $pStatus == 1 ? 'eye' : 'eye-slash' ?>"></i> <?= $pStatus == 1 ? 'Hiện' : 'Ẩn' ?>
                        </a>
                    </td>
                    <td class="text-end">
                        <div class="btn-actions-wrap justify-content-end">
                            <a href="<?= url('admin/product/' . $p['id'] . '/variants') ?>" class="btn btn-sm btn-action btn-outline-primary" title="Quản lý gói"><i class="fa-solid fa-layer-group"></i></a>
                            <a href="<?= url('admin/product/edit/' . $p['id']) ?>" class="btn btn-sm btn-action btn-outline-warning" title="Sửa"><i class="fa-solid fa-pen"></i></a>
                            <a href="<?= url('admin/product/delete/' . $p['id']) ?>" class="btn btn-sm btn-action btn-outline-danger" title="Xóa" onclick="return confirm('Bạn có chắc muốn xóa sản phẩm này?')"><i class="fa-solid fa-trash"></i></a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($products)): ?>
                <tr><td colspan="8" class="text-center text-muted py-4"><i class="fa-solid fa-inbox me-2"></i>Chưa có sản phẩm nào. Thêm sản phẩm rồi tạo gói cho từng sản phẩm.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php
$content = ob_get_clean();
$hasProducts = !empty($products);
$scripts = '
<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/datatables.net@1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/datatables.net-bs5@1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script>
$(function(){
    ' . ($hasProducts ? '$("#tableProducts").DataTable({pageLength:10,language:{url:"https://cdn.datatables.net/plug-ins/1.13.6/i18n/vi.json"},order:[[0,"desc"]]});' : '') . '
});
</script>';
require ROOT_PATH . '/views/layout_admin.php';
