<?php
$pageTitle = 'Quản lý đơn hàng';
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
.dash-section { background: #fff; border-radius: 16px; box-shadow: 0 2px 16px rgba(0,0,0,0.06); margin-bottom: 1.5rem; overflow: visible; border: 1px solid rgba(0,0,0,0.04); }
.dash-section-header { padding: 1rem 1.5rem; background: linear-gradient(180deg,#fafbfc 0%,#fff 100%); border-bottom: 1px solid #e2e8f0; font-weight: 600; font-size: 0.95rem; color: #334155; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 0.5rem; }
.dash-table-wrap { padding: 1rem 1.5rem; }
.dash-table-wrap .table-responsive { overflow-x: auto; -webkit-overflow-scrolling: touch; }
.orders-search-bar .input-group { border-radius: 10px; overflow: hidden; border: 2px solid #e2e8f0; }
.orders-search-bar .input-group-text { border: none; border-radius: 10px 0 0 10px; }
.orders-search-bar .form-control { border: none; border-radius: 0; padding: 0.6rem 1rem; font-size: 0.95rem; }
.orders-search-bar .form-control:focus { box-shadow: none; border-color: transparent; }
.orders-search-bar .input-group:focus-within { border-color: #0d6efd; box-shadow: 0 0 0 3px rgba(13,110,253,0.15); }
.orders-search-bar .btn { border-radius: 0; font-weight: 500; }
.orders-search-bar .input-group > *:last-child { border-radius: 0 8px 8px 0; }
.orders-search-bar .btn-outline-secondary { border-left: 1px solid #dee2e6; }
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
.pagination-wrap { display: flex; justify-content: center; gap: 0.25rem; flex-wrap: wrap; margin-top: 1rem; }
.pagination-wrap .page-link { border-radius: 8px; padding: 0.4rem 0.75rem; font-weight: 500; }
.pagination-wrap .page-item.active .page-link { background: #0d6efd; border-color: #0d6efd; }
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
        <a href="<?= url('admin/orders') ?>" class="text-decoration-none">
            <div class="card dash-card h-100 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <p class="dash-label mb-1">Tổng đơn</p>
                            <div class="dash-value text-dark"><?= number_format($total ?? 0) ?></div>
                        </div>
                        <div class="dash-icon" style="background:linear-gradient(135deg,#0d6efd,#4dabf7);color:#fff;box-shadow:0 4px 14px rgba(13,110,253,0.35)">
                            <i class="fa-solid fa-receipt"></i>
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
                        <p class="dash-label mb-1">Đơn hôm nay</p>
                        <div class="dash-value text-primary"><?= number_format($ordersToday ?? 0) ?></div>
                    </div>
                    <div class="dash-icon" style="background:linear-gradient(135deg,#0dcaf0,#48cae4);color:#fff;box-shadow:0 4px 14px rgba(13,202,240,0.35)">
                        <i class="fa-solid fa-calendar-day"></i>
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
                        <p class="dash-label mb-1">Tổng doanh thu</p>
                        <div class="dash-value text-success"><?= number_format($totalRevenue ?? 0) ?>đ</div>
                    </div>
                    <div class="dash-icon" style="background:linear-gradient(135deg,#198754,#20c997);color:#fff;box-shadow:0 4px 14px rgba(25,135,84,0.35)">
                        <i class="fa-solid fa-coins"></i>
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
                        <p class="dash-label mb-1">Doanh thu hôm nay</p>
                        <div class="dash-value text-info"><?= number_format($revenueToday ?? 0) ?>đ</div>
                    </div>
                    <div class="dash-icon" style="background:linear-gradient(135deg,#6f42c1,#9b6bcc);color:#fff;box-shadow:0 4px 14px rgba(111,66,193,0.35)">
                        <i class="fa-solid fa-chart-line"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bảng danh sách -->
<div class="dash-section">
    <div class="dash-section-header">
        <span><i class="fa-solid fa-receipt me-2 text-primary"></i>Danh sách đơn hàng</span>
        <a href="<?= url('admin/orders') ?>#export" class="btn btn-sm btn-success"><i class="fa-solid fa-file-export me-1"></i>Export CSV</a>
    </div>
    <div class="dash-table-wrap">
        <form method="GET" action="<?= url('admin/orders') ?>" class="orders-search-bar mb-4">
            <div class="input-group">
                <span class="input-group-text bg-white border-end-0"><i class="fa-solid fa-magnifying-glass text-muted"></i></span>
                <input type="text" name="search" class="form-control border-start-0 ps-0" placeholder="Tìm theo ID, username, email, sản phẩm hoặc nội dung (tìm trong toàn bộ)" value="<?= htmlspecialchars($search ?? '') ?>">
                <button type="submit" class="btn btn-primary px-4">Tìm kiếm</button>
                <?php if (!empty($search)): ?>
                <a href="<?= url('admin/orders') ?>" class="btn btn-outline-secondary">Xóa</a>
                <?php endif; ?>
            </div>
        </form>
        <div id="export" class="mb-4 p-3 bg-light rounded">
            <h6 class="mb-2"><i class="fa-solid fa-file-csv me-1"></i>Export đơn hàng theo ngày</h6>
            <form method="GET" action="<?= url('admin/orders/export') ?>" class="row g-2 align-items-end" target="_blank">
                <div class="col-auto">
                    <label class="form-label small mb-0">Từ ngày</label>
                    <input type="date" name="from" class="form-control form-control-sm" required value="<?= date('Y-m-d', strtotime('-30 days')) ?>">
                </div>
                <div class="col-auto">
                    <label class="form-label small mb-0">Đến ngày</label>
                    <input type="date" name="to" class="form-control form-control-sm" required value="<?= date('Y-m-d') ?>">
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-sm btn-success"><i class="fa-solid fa-download me-1"></i>Tải CSV</button>
                </div>
            </form>
        </div>
        <?php if ($isSearch ?? false): ?>
        <p class="text-muted small mb-2">Tìm thấy <strong><?= count($orders) ?></strong> kết quả (tìm trong toàn bộ <?= number_format($total) ?> đơn)</p>
        <?php else: ?>
        <p class="text-muted small mb-2">Hiển thị <?= count($orders) ?> đơn gần nhất (tổng <?= number_format($total) ?>). Dùng ô tìm để tìm trong toàn bộ.</p>
        <?php endif; ?>
        <div class="table-responsive">
        <table id="tableOrders" class="table table-hover w-100">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Khách hàng</th>
                    <th>Sản phẩm</th>
                    <th>Mã giảm giá</th>
                    <th class="text-end">Giá</th>
                    <th>Nội dung</th>
                    <th>Thời gian</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($orders as $o): ?>
                <tr>
                    <td class="text-muted"><?= $o['id'] ?></td>
                    <td>
                        <div><strong><?= htmlspecialchars($o['username']) ?></strong></div>
                        <small class="text-muted"><?= htmlspecialchars($o['mail']) ?></small>
                    </td>
                    <td>
                        <div><?= htmlspecialchars($o['product_name']) ?></div>
                        <?php if (!empty($o['variant_name'])): ?>
                        <small class="badge bg-light text-dark"><?= htmlspecialchars($o['variant_name']) ?></small>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if (!empty($o['coupon_code'])): ?>
                            <div><span class="badge bg-primary-subtle text-primary"><?= htmlspecialchars($o['coupon_code']) ?></span></div>
                            <?php if (!empty($o['discount']) && $o['discount'] > 0): ?>
                            <small class="text-success">-<?= number_format($o['discount']) ?> đ</small>
                            <?php endif; ?>
                        <?php else: ?>
                            <span class="text-muted">—</span>
                        <?php endif; ?>
                    </td>
                    <td class="text-end fw-semibold"><?= number_format($o['price']) ?>đ</td>
                    <td>
                        <?php $content = $o['content'] ?? ''; ?>
                        <?php if (!empty($content)): ?>
                        <button type="button" class="btn btn-sm btn-action btn-outline-secondary" title="Xem chi tiết" data-bs-toggle="modal" data-bs-target="#modalContent<?= $o['id'] ?>"><i class="fa-solid fa-eye"></i></button>
                        <?php else: ?>
                        <span class="text-muted">—</span>
                        <?php endif; ?>
                    </td>
                    <td class="text-muted"><?= date('d/m/Y H:i', strtotime($o['create_time'])) ?></td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($orders)): ?>
                <tr><td colspan="6" class="text-center text-muted py-4"><i class="fa-solid fa-inbox me-2"></i>Chưa có đơn hàng nào</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
        </div>
        <!-- Modals đặt ngoài bảng để hiển thị trên cùng (tránh bị kẹt trong overflow của table-responsive) -->
        <?php foreach ($orders as $o): ?>
            <?php $content = $o['content'] ?? ''; if (empty($content)) continue; ?>
            <div class="modal fade" id="modalContent<?= $o['id'] ?>" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Nội dung đơn #<?= $o['id'] ?></h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
                        </div>
                        <div class="modal-body">
                            <pre class="mb-0 p-3 bg-light rounded" style="white-space: pre-wrap; font-size: 0.9rem;"><?= htmlspecialchars($content) ?></pre>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
                            <button type="button" class="btn btn-primary" onclick="navigator.clipboard.writeText(document.querySelector('#modalContent<?= (int)$o['id'] ?> pre').textContent); if(typeof showToast==='function')showToast('Đã copy!'); else alert('Đã copy!');"><i class="fa-solid fa-copy me-1"></i>Copy</button>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php
$content = ob_get_clean();
$hasOrders = !empty($orders);
$scripts = '
<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/datatables.net@1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/datatables.net-bs5@1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script>
$(function(){
    ' . ($hasOrders ? '$("#tableOrders").DataTable({pageLength:25,language:{url:"https://cdn.datatables.net/plug-ins/1.13.6/i18n/vi.json"},order:[[0,"desc"]]});' : '') . '
});
</script>';
require ROOT_PATH . '/views/layout_admin.php';
