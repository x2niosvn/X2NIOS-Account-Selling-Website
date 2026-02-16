<?php
$pageTitle = 'Dashboard';
ob_start();
?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/datatables.net-bs5@1.13.6/css/dataTables.bootstrap5.min.css">
<style>
.dash-card { border: none; border-radius: 16px; overflow: hidden; transition: all 0.25s ease; }
.dash-card:hover { transform: translateY(-4px); box-shadow: 0 12px 40px rgba(0,0,0,0.12); }
.dash-card .card-body { padding: 1.25rem 1.5rem; }
.dash-card .dash-icon { width: 52px; height: 52px; border-radius: 14px; display: flex; align-items: center; justify-content: center; font-size: 1.4rem; flex-shrink: 0; }
.dash-card .dash-icon i { display: inline-block; }
.dash-card .dash-value { font-size: clamp(1.35rem, 4vw, 1.9rem); font-weight: 700; margin: 0.35rem 0; letter-spacing: -0.02em; line-height: 1.2; }
.dash-card .dash-label { font-size: 0.8rem; font-weight: 500; color: #64748b; margin: 0; text-transform: uppercase; letter-spacing: 0.03em; }
.dash-card .dash-badge { font-size: 0.7rem; padding: 0.25rem 0.6rem; border-radius: 8px; font-weight: 600; }
.dash-section { background: #fff; border-radius: 16px; box-shadow: 0 2px 16px rgba(0,0,0,0.06); margin-bottom: 1.5rem; overflow: hidden; border: 1px solid rgba(0,0,0,0.04); }
.dash-section-header { padding: 1rem 1.5rem; background: linear-gradient(180deg,#fafbfc 0%,#fff 100%); border-bottom: 1px solid #e2e8f0; font-weight: 600; font-size: 0.95rem; color: #334155; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 0.5rem; }
.dash-section-header .btn { border-radius: 10px; font-weight: 500; padding: 0.4rem 0.9rem; font-size: 0.8rem; }
.dash-chart-wrap { height: 280px; padding: 1.25rem 1.5rem; background: #fafbfc; }
.dash-table-wrap { padding: 1rem 1.5rem; }
.dash-table-wrap .table { font-size: 0.9rem; }
.dash-table-wrap .table thead th { background: #f1f5f9 !important; color: #475569; font-weight: 600; font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.03em; padding: 0.85rem 1rem; border: none; border-bottom: 2px solid #e2e8f0; }
.dash-table-wrap .table tbody td { padding: 0.75rem 1rem; vertical-align: middle; border-color: #f1f5f9; }
.dash-table-wrap .table tbody tr:hover { background: #f8fafc !important; }
.dash-table-wrap .table tbody tr { transition: background 0.2s; }
.dash-quick-actions { padding: 1.25rem 1.5rem; }
.dash-quick-actions .btn { border-radius: 10px; font-weight: 500; padding: 0.5rem 1rem; font-size: 0.88rem; transition: all 0.2s; }
.dash-quick-actions .btn-outline-primary:hover { transform: translateY(-1px); box-shadow: 0 4px 12px rgba(13,110,253,0.25); }
.dash-quick-actions .btn-outline-secondary:hover { transform: translateY(-1px); background: #f1f5f9; }
.dataTables_wrapper { font-size: 0.9rem; }
.dataTables_wrapper .dataTables_filter input { border-radius: 8px; border: 2px solid #e2e8f0; padding: 0.4rem 0.75rem; }
.dataTables_wrapper .dataTables_length select { border-radius: 8px; border: 2px solid #e2e8f0; padding: 0.35rem 1.5rem; }
.dataTables_wrapper .dataTables_paginate .paginate_button { border-radius: 8px !important; margin: 0 2px; }
.dataTables_wrapper .dataTables_info { color: #64748b; font-size: 0.85rem; }
.dash-table-wrap .dataTables_wrapper { padding: 0; }
.dash-table-wrap .dataTables_filter { margin-bottom: 1rem; }
.dash-table-wrap .dataTables_length { margin-bottom: 1rem; }
.dash-table-wrap .dataTables_paginate { margin-top: 1rem; }
@media (max-width: 576px) {
    .dash-section-header { padding: 0.9rem 1rem; font-size: 0.9rem; }
    .dash-chart-wrap { height: 240px; padding: 1rem; }
    .dash-table-wrap { padding: 0.75rem 1rem; overflow-x: auto; }
    .dash-quick-actions { padding: 1rem; }
    .dash-quick-actions .btn { width: 100%; justify-content: center; }
}
.dash-card-inner { display: flex; align-items: flex-start; justify-content: space-between; gap: 1rem; }
.dash-card-inner .dash-card-content { flex: 1; min-width: 0; }
.low-stock-card { border: 1px solid rgba(245, 158, 11, 0.35); border-left: 4px solid #f59e0b; background: linear-gradient(135deg, #fffbeb 0%, #fef3c7 100%); }
.low-stock-card:hover { box-shadow: 0 8px 24px rgba(245, 158, 11, 0.2); }
.low-stock-card .low-stock-icon { background: linear-gradient(135deg, #f59e0b, #d97706); color: #fff; box-shadow: 0 4px 14px rgba(245, 158, 11, 0.4); }
.low-stock-card .low-stock-list { list-style: none; padding: 0; margin: 0; }
.low-stock-card .low-stock-list li { padding: 0.5rem 0; border-bottom: 1px solid rgba(245, 158, 11, 0.2); display: flex; align-items: center; justify-content: space-between; gap: 0.75rem; flex-wrap: wrap; }
.low-stock-card .low-stock-list li:last-child { border-bottom: none; }
.low-stock-card .low-stock-list a { color: #92400e; font-weight: 500; text-decoration: none; }
.low-stock-card .low-stock-list a:hover { color: #b45309; text-decoration: underline; }
.low-stock-card .low-stock-qty { font-size: 0.8rem; font-weight: 600; color: #b45309; background: rgba(255,255,255,0.7); padding: 0.2rem 0.5rem; border-radius: 6px; }
.low-stock-card .low-stock-footer { margin-top: 1rem; padding-top: 0.75rem; border-top: 1px solid rgba(245, 158, 11, 0.25); }
.low-stock-card .low-stock-footer a { font-size: 0.85rem; color: #92400e; font-weight: 500; }
@media (max-width: 576px) {
    .dash-card .card-body { padding: 1rem 1.25rem; }
    .dash-card .dash-icon { width: 42px; height: 42px; font-size: 1.1rem; }
    .dash-card .dash-value { font-size: 1.35rem; }
    .dash-card .dash-label { font-size: 0.7rem; }
    .dash-card-stock .d-flex.gap-4 { flex-direction: row; flex-wrap: wrap; gap: 0.75rem !important; }
    .dash-card-stock .vr { display: none; }
    .dash-card-stock .d-flex.align-items-center.gap-2 { flex: 1; min-width: 120px; }
}
</style>

<?php $lowStockProducts = $lowStockProducts ?? []; $lowStockThreshold = $lowStockThreshold ?? 2; ?>
<?php if (!empty($lowStockProducts)): ?>
<div class="card dash-card low-stock-card shadow-sm mb-4" role="alert">
    <div class="card-body">
        <div class="dash-card-inner">
            <div class="dash-card-content">
                <p class="dash-label mb-1">Cảnh báo sắp hết hàng</p>
                <div class="dash-value text-dark mb-2" style="font-size: 1.25rem;"><?= count($lowStockProducts) ?> sản phẩm còn ≤ <?= $lowStockThreshold ?> tin</div>
                <ul class="low-stock-list">
                    <?php foreach ($lowStockProducts as $lp): ?>
                    <li>
                        <a href="<?= url('admin/product/' . $lp['product_id'] . '/variants') ?>"><?= htmlspecialchars($lp['product_name']) ?></a>
                        <span class="low-stock-qty"><?= (int)$lp['available_count'] ?> tin</span>
                    </li>
                    <?php endforeach; ?>
                </ul>
                <div class="low-stock-footer">
                    <a href="<?= url('admin/cron-settings') ?>#alert"><i class="fa-solid fa-cog me-1"></i>Cài đặt Discord webhook & URL cron</a>
                </div>
            </div>
            <div class="dash-icon low-stock-icon"><i class="fa-solid fa-box-open"></i></div>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Stat Cards Row 1 -->
<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <a href="<?= url('admin/users') ?>" class="text-decoration-none">
            <div class="card dash-card h-100 shadow-sm">
                <div class="card-body">
                    <div class="dash-card-inner">
                        <div class="dash-card-content">
                            <p class="dash-label mb-1">Tổng users</p>
                            <div class="dash-value text-dark"><?= number_format($userCount) ?></div>
                            <?php if ($userNewToday > 0): ?>
                            <span class="dash-badge badge bg-success mt-1">+<?= $userNewToday ?> hôm nay</span>
                            <?php endif; ?>
                        </div>
                        <div class="dash-icon" style="background:linear-gradient(135deg,#0d6efd,#4dabf7);color:#fff;box-shadow:0 4px 14px rgba(13,110,253,0.35)"><i class="fa-solid fa-users"></i></div>
                    </div>
                </div>
            </div>
        </a>
    </div>
    <div class="col-6 col-xl-3">
        <a href="<?= url('admin/orders') ?>" class="text-decoration-none">
            <div class="card dash-card h-100 shadow-sm">
                <div class="card-body">
                    <div class="dash-card-inner">
                        <div class="dash-card-content">
                            <p class="dash-label mb-1">Tổng đơn hàng</p>
                            <div class="dash-value text-dark"><?= number_format($orderCount) ?></div>
                            <span class="dash-badge badge bg-secondary mt-1"><?= $ordersToday ?> hôm nay</span>
                        </div>
                        <div class="dash-icon" style="background:linear-gradient(135deg,#198754,#20c997);color:#fff;box-shadow:0 4px 14px rgba(25,135,84,0.35)"><i class="fa-solid fa-receipt"></i></div>
                    </div>
                </div>
            </div>
        </a>
    </div>
    <div class="col-6 col-xl-3">
        <div class="card dash-card h-100 shadow-sm border-start border-4 border-primary">
            <div class="card-body">
                <div class="dash-card-inner">
                    <div class="dash-card-content">
                        <p class="dash-label mb-1">Doanh thu tổng</p>
                        <div class="dash-value text-primary"><?= number_format($totalRevenue) ?>đ</div>
                        <span class="dash-badge badge bg-primary mt-1"><?= number_format($revenueThisMonth) ?>đ tháng này</span>
                    </div>
                    <div class="dash-icon" style="background:linear-gradient(135deg,#0d6efd,#4dabf7);color:#fff;box-shadow:0 4px 14px rgba(13,110,253,0.35)"><i class="fa-solid fa-coins"></i></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <a href="<?= url('admin/products') ?>" class="text-decoration-none">
            <div class="card dash-card h-100 shadow-sm">
                <div class="card-body">
                    <div class="dash-card-inner">
                        <div class="dash-card-content">
                            <p class="dash-label mb-1">Sản phẩm</p>
                            <div class="dash-value text-dark"><?= number_format($productCount) ?></div>
                            <span class="dash-badge badge bg-info mt-1"><?= $typeCount ?> loại</span>
                        </div>
                        <div class="dash-icon" style="background:linear-gradient(135deg,#0dcaf0,#48cae4);color:#fff;box-shadow:0 4px 14px rgba(13,202,240,0.35)"><i class="fa-solid fa-boxes-stacked"></i></div>
                    </div>
                </div>
            </div>
        </a>
    </div>
</div>

<?php 
$couponStats = $couponStats ?? ['total_orders' => 0, 'orders_with_coupon' => 0, 'total_discount' => 0, 'coupon_percent' => 0]; 
?>

<!-- Biểu đồ doanh thu + tab Ngày/Tuần/Tháng -->
<div class="row g-4 mb-4">
    <div class="col-lg-8">
        <div class="dash-section">
            <div class="dash-section-header d-flex flex-wrap align-items-center gap-2">
                <span><i class="fa-solid fa-chart-line me-2 text-primary"></i>Doanh thu</span>
                <div class="btn-group btn-group-sm dash-chart-tabs" role="group">
                    <input type="radio" class="btn-check" name="chartPeriod" id="chartDay" value="day" autocomplete="off">
                    <label class="btn btn-outline-primary" for="chartDay">14 ngày</label>
                    <input type="radio" class="btn-check" name="chartPeriod" id="chartWeek" value="week" autocomplete="off">
                    <label class="btn btn-outline-primary" for="chartWeek">12 tuần</label>
                    <input type="radio" class="btn-check" name="chartPeriod" id="chartMonth" value="month" autocomplete="off" checked>
                    <label class="btn btn-outline-primary" for="chartMonth">12 tháng</label>
                </div>
            </div>
            <div class="dash-chart-wrap">
                <canvas id="chartRevenue"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="dash-section">
            <div class="dash-section-header">
                <span><i class="fa-solid fa-chart-pie me-2 text-primary"></i>Doanh thu theo năm</span>
            </div>
            <div class="dash-chart-wrap">
                <canvas id="chartYear"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Stat Cards Row 2 -->
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="card dash-card h-100 shadow-sm">
            <div class="card-body">
                <p class="dash-label mb-1">Doanh thu hôm nay</p>
                <div class="dash-value text-success"><?= number_format($revenueToday) ?>đ</div>
                <small class="text-muted" style="font-size:0.8rem"><?= $ordersToday ?> đơn</small>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card dash-card h-100 shadow-sm">
            <div class="card-body">
                <p class="dash-label mb-1">Doanh thu tháng này</p>
                <div class="dash-value text-dark"><?= number_format($revenueThisMonth) ?>đ</div>
                <small class="text-muted" style="font-size:0.8rem"><?= $ordersThisMonth ?> đơn</small>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <a href="<?= url('admin/coupons') ?>" class="text-decoration-none">
            <div class="card dash-card h-100 shadow-sm">
                <div class="card-body">
                    <p class="dash-label mb-1">Tỉ lệ dùng coupon</p>
                    <div class="dash-value text-warning"><?= number_format($couponStats['coupon_percent'], 1) ?>%</div>
                    <small class="text-muted" style="font-size:0.8rem"><?= number_format($couponStats['orders_with_coupon']) ?>/<?= number_format($couponStats['total_orders']) ?> đơn · Giảm <?= number_format($couponStats['total_discount']) ?>đ</small>
                </div>
            </div>
        </a>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card dash-card dash-card-stock h-100 shadow-sm">
            <div class="card-body">
                <p class="dash-label mb-2">Kho hàng</p>
                <div class="d-flex align-items-center gap-4">
                    <div class="d-flex align-items-center gap-2">
                        <span class="rounded-circle d-inline-block" style="width:10px;height:10px;background:#22c55e"></span>
                        <div>
                            <div class="dash-value text-success mb-0" style="font-size:1.4rem"><?= number_format($infoAvailable) ?></div>
                            <small class="text-muted" style="font-size:0.75rem">Đang còn</small>
                        </div>
                    </div>
                    <div class="vr"></div>
                    <div class="d-flex align-items-center gap-2">
                        <span class="rounded-circle d-inline-block" style="width:10px;height:10px;background:#94a3b8"></span>
                        <div>
                            <div class="dash-value text-secondary mb-0" style="font-size:1.4rem"><?= number_format($infoSold) ?></div>
                            <small class="text-muted" style="font-size:0.75rem">Đã bán</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="dash-section">
            <div class="dash-section-header">
                <span><i class="fa-solid fa-trophy me-2 text-warning"></i>Top sản phẩm bán chạy</span>
                <a href="<?= url('admin/products') ?>" class="btn btn-sm btn-outline-primary">Xem tất cả</a>
            </div>
            <div class="dash-table-wrap">
                <table id="tableTopProducts" class="table table-hover w-100">
                    <thead>
                        <tr><th>#</th><th>Sản phẩm</th><th class="text-end">Đã bán</th><th class="text-end">Doanh thu</th></tr>
                    </thead>
                    <tbody>
                        <?php 
                        $rank = 1; 
                        foreach ($topProducts as $tp): ?>
                        <tr>
                            <td class="text-muted"><?= $rank++ ?></td>
                            <td><?= htmlspecialchars($tp['product_name']) ?></td>
                            <td class="text-end"><?= number_format($tp['sales_count']) ?></td>
                            <td class="text-end fw-semibold"><?= number_format($tp['revenue']) ?>đ</td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if (empty($topProducts)): ?>
                        <tr><td colspan="4" class="text-center text-muted py-3">Chưa có dữ liệu</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="dash-section">
            <div class="dash-section-header">
                <span><i class="fa-solid fa-clock-rotate-left me-2 text-info"></i>Đơn hàng gần đây</span>
                <a href="<?= url('admin/orders') ?>" class="btn btn-sm btn-outline-primary">Xem tất cả</a>
            </div>
            <div class="dash-table-wrap">
                <table id="tableRecentOrders" class="table table-hover w-100">
                    <thead>
                        <tr><th>#</th><th>User</th><th>Sản phẩm</th><th class="text-end">Giá</th><th>Thời gian</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recentOrders as $o): ?>
                        <tr>
                            <td class="text-muted"><?= $o['id'] ?></td>
                            <td><?= htmlspecialchars($o['username']) ?></td>
                            <td title="<?= htmlspecialchars($o['product_name']) ?>"><?= htmlspecialchars(mb_substr($o['product_name'], 0, 25)) ?><?= mb_strlen($o['product_name']) > 25 ? '...' : '' ?></td>
                            <td class="text-end"><?= number_format($o['price']) ?>đ</td>
                            <td><?= date('d/m H:i', strtotime($o['create_time'])) ?></td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if (empty($recentOrders)): ?>
                        <tr><td colspan="5" class="text-center text-muted py-3">Chưa có đơn hàng</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row g-3 mt-2">
    <div class="col-12">
        <div class="dash-section">
            <div class="dash-section-header">
                <span><i class="fa-solid fa-bolt me-2 text-warning"></i>Thao tác nhanh</span>
            </div>
            <div class="dash-quick-actions">
                <div class="row g-2">
                    <div class="col-6 col-md-4 col-lg-2">
                        <a href="<?= url('admin/product-type/add') ?>" class="btn btn-outline-primary w-100"><i class="fa-solid fa-plus me-1"></i>Thêm loại SP</a>
                    </div>
                    <div class="col-6 col-md-4 col-lg-2">
                        <a href="<?= url('admin/product/add') ?>" class="btn btn-outline-primary w-100"><i class="fa-solid fa-box me-1"></i>Thêm sản phẩm</a>
                    </div>
                    <div class="col-6 col-md-4 col-lg-2">
                        <a href="<?= url('admin/product-types') ?>" class="btn btn-outline-secondary w-100"><i class="fa-solid fa-tags me-1"></i>Loại sản phẩm</a>
                    </div>
                    <div class="col-6 col-md-4 col-lg-2">
                        <a href="<?= url('admin/products') ?>" class="btn btn-outline-secondary w-100"><i class="fa-solid fa-boxes-stacked me-1"></i>Sản phẩm</a>
                    </div>
                    <div class="col-6 col-md-4 col-lg-2">
                        <a href="<?= url('admin/users') ?>" class="btn btn-outline-secondary w-100"><i class="fa-solid fa-users me-1"></i>Users</a>
                    </div>
                    <div class="col-6 col-md-4 col-lg-2">
                        <a href="<?= url('admin/orders') ?>" class="btn btn-outline-secondary w-100"><i class="fa-solid fa-list me-1"></i>Đơn hàng</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php
$content = ob_get_clean();

// Chuẩn bị dữ liệu biểu đồ (chỉ labels + số, không load raw data -> xử lý dữ liệu lớn không lag)
$revenueDayLabels = !empty($revenueByDay) ? array_map(function($r){ return date('d/m', strtotime($r['day'])); }, $revenueByDay) : ['Chưa có'];
$revenueDayData = !empty($revenueByDay) ? array_map(function($r){ return (float)$r['revenue']; }, $revenueByDay) : [0];
$revenueWeekLabels = !empty($revenueByWeek) ? array_map(function($r){ return 'Tuần '.date('W', strtotime($r['week_start'])); }, $revenueByWeek) : ['Chưa có'];
$revenueWeekData = !empty($revenueByWeek) ? array_map(function($r){ return (float)$r['revenue']; }, $revenueByWeek) : [0];
$revenueMonthLabels = !empty($revenueByMonth) ? array_map(function($r){ return $r['month']; }, $revenueByMonth) : ['Chưa có'];
$revenueMonthData = !empty($revenueByMonth) ? array_map(function($r){ return (float)$r['revenue']; }, $revenueByMonth) : [0];
$revenueYearLabels = !empty($revenueByYear) ? array_map(function($r){ return (string)$r['year']; }, $revenueByYear) : ['Chưa có'];
$revenueYearData = !empty($revenueByYear) ? array_map(function($r){ return (float)$r['revenue']; }, $revenueByYear) : [0];

$scripts = '
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/datatables.net@1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/datatables.net-bs5@1.13.6/js/dataTables.bootstrap5.min.js"></script>
<style>.dash-chart-tabs .btn { border-radius: 8px; font-size: 0.8rem; }</style>
<script>
$(function(){
    $("#tableTopProducts").DataTable({pageLength:10,language:{url:"https://cdn.datatables.net/plug-ins/1.13.6/i18n/vi.json"},order:[[2,"desc"]]});
    $("#tableRecentOrders").DataTable({pageLength:10,language:{url:"https://cdn.datatables.net/plug-ins/1.13.6/i18n/vi.json"},order:[[0,"desc"]]});
});
</script>
<script>
(function(){
    var revenueChart = null;
    var datasets = {
        day:  { labels: '.json_encode($revenueDayLabels).',   data: '.json_encode($revenueDayData).' },
        week: { labels: '.json_encode($revenueWeekLabels).',  data: '.json_encode($revenueWeekData).' },
        month:{ labels: '.json_encode($revenueMonthLabels).', data: '.json_encode($revenueMonthData).' }
    };
    var ctx = document.getElementById("chartRevenue");
    if (ctx) {
        function render(period) {
            var d = datasets[period] || datasets.month;
            if (revenueChart) revenueChart.destroy();
            revenueChart = new Chart(ctx, {
                type: "bar",
                data: {
                    labels: d.labels,
                    datasets: [{ label: "Doanh thu (đ)", data: d.data, backgroundColor: "rgba(13,110,253,0.6)", borderColor: "#0d6efd", borderWidth: 1 }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: { beginAtZero: true, ticks: { callback: function(v) { return v >= 1e6 ? (v/1e6)+"M" : v >= 1e3 ? (v/1e3)+"k" : v; } } },
                        x: { grid: { display: false } }
                    }
                }
            });
        }
        render("month");
        document.querySelectorAll("input[name=chartPeriod]").forEach(function(radio) {
            radio.addEventListener("change", function() { render(this.value); });
        });
    }
    var ctxYear = document.getElementById("chartYear");
    if (ctxYear) {
        new Chart(ctxYear, {
            type: "doughnut",
            data: {
                labels: '.json_encode($revenueYearLabels).',
                datasets: [{ data: '.json_encode($revenueYearData).', backgroundColor: ["#0d6efd","#198754","#ffc107","#dc3545","#6f42c1"], borderWidth: 2 }]
            },
            options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: "bottom" } } }
        });
    }
})();
</script>';
require ROOT_PATH . '/views/layout_admin.php';