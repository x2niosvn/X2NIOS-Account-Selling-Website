<?php
$pageTitle = 'Lịch sử nạp tiền';
ob_start();
?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/datatables.net-bs5@1.13.6/css/dataTables.bootstrap5.min.css">
<style>
.dash-section { background: #fff; border-radius: 16px; box-shadow: 0 2px 16px rgba(0,0,0,0.06); margin-bottom: 1.5rem; overflow: visible; border: 1px solid rgba(0,0,0,0.04); }
.dash-section-header { border-radius: 16px 16px 0 0; }
.dash-table-wrap .table-responsive { overflow-x: auto; -webkit-overflow-scrolling: touch; }
.dash-section-header { padding: 1rem 1.5rem; background: linear-gradient(180deg,#fafbfc 0%,#fff 100%); border-bottom: 1px solid #e2e8f0; font-weight: 600; font-size: 0.95rem; color: #334155; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 0.5rem; }
.dash-table-wrap { padding: 1rem 1.5rem; }
.dash-table-wrap .table { font-size: 0.9rem; }
.dash-table-wrap .table thead th { background: #f1f5f9 !important; color: #475569; font-weight: 600; font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.03em; padding: 0.85rem 1rem; }
.topup-search-bar .input-group { border-radius: 10px; overflow: hidden; border: 2px solid #e2e8f0; }
.topup-search-bar .input-group-text { border: none; border-radius: 10px 0 0 10px; }
.topup-search-bar .form-control { border: none; border-radius: 0; padding: 0.6rem 1rem; font-size: 0.95rem; }
.topup-search-bar .form-control:focus { box-shadow: none; border-color: transparent; }
.topup-search-bar .input-group:focus-within { border-color: #0d6efd; box-shadow: 0 0 0 3px rgba(13,110,253,0.15); }
.topup-search-bar .btn { border-radius: 0; font-weight: 500; }
.topup-search-bar .input-group > *:last-child { border-radius: 0 8px 8px 0; }
.topup-search-bar .btn-outline-secondary { border-left: 1px solid #dee2e6; }
.dataTables_wrapper .dataTables_filter input { border-radius: 8px; border: 2px solid #e2e8f0; }
</style>

<!-- Stat -->
<div class="row g-3 mb-4">
    <div class="col-12 col-md-6 col-lg-4">
        <div class="card dash-card h-100 shadow-sm" style="border:none;border-radius:16px;">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <p class="text-muted small text-uppercase mb-1">Tổng lịch sử nạp</p>
                    <div class="fw-bold fs-4"><?= number_format($totalCount ?? 0) ?></div>
                </div>
                <div class="rounded-3 p-3" style="background:linear-gradient(135deg,#0d6efd,#4dabf7);color:#fff;">
                    <i class="fa-solid fa-wallet"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Search + Table -->
<div class="dash-section">
    <div class="dash-section-header">
        <span><i class="fa-solid fa-receipt me-2 text-primary"></i>Lịch sử nạp tiền</span>
    </div>
    <div class="dash-table-wrap">
        <form method="GET" action="<?= url('admin/topup-history') ?>" class="topup-search-bar mb-4">
            <div class="input-group">
                <span class="input-group-text bg-white border-end-0"><i class="fa-solid fa-magnifying-glass text-muted"></i></span>
                <input type="text" name="search" class="form-control border-start-0 ps-0" placeholder="Tìm theo mã giao dịch hoặc mã nạp (tìm trong toàn bộ)" value="<?= htmlspecialchars($search ?? '') ?>">
                <button type="submit" class="btn btn-primary px-4">Tìm kiếm</button>
                <?php if (!empty($search)): ?>
                <a href="<?= url('admin/topup-history') ?>" class="btn btn-outline-secondary">Xóa</a>
                <?php endif; ?>
            </div>
        </form>
        <?php if ($isSearch ?? false): ?>
        <p class="text-muted small mb-2">Tìm thấy <strong><?= count($transactions) ?></strong> kết quả (tìm trong toàn bộ <?= number_format($totalCount) ?> giao dịch)</p>
        <?php else: ?>
        <p class="text-muted small mb-2">Hiển thị <?= count($transactions) ?> giao dịch gần nhất (tổng <?= number_format($totalCount) ?>). Dùng ô tìm để tìm theo mã giao dịch/mã nạp trong toàn bộ.</p>
        <?php endif; ?>
        <div class="table-responsive">
        <table id="tableTopupHistory" class="table table-hover w-100">
            <thead>
                <tr>
                    <th>#</th>
                    <th>User</th>
                    <th class="text-end">Số tiền</th>
                    <th>Mã nạp</th>
                    <th>Mã GD</th>
                    <th>Thời gian</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($transactions as $t): ?>
                <tr>
                    <td class="text-muted"><?= $t['id'] ?></td>
                    <td><?= htmlspecialchars($t['username'] ?? '-') ?></td>
                    <td class="text-end fw-semibold text-success">+<?= number_format($t['amount']) ?>đ</td>
                    <td><code><?= htmlspecialchars($t['add_info']) ?></code></td>
                    <td><code class="small"><?= htmlspecialchars($t['transaction_id']) ?></code></td>
                    <td class="text-muted"><?= date('d/m/Y H:i', strtotime($t['created_at'])) ?></td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($transactions)): ?>
                <tr><td colspan="6" class="text-center text-muted py-4"><i class="fa-solid fa-inbox me-2"></i>Chưa có giao dịch nạp tiền nào</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
$hasData = !empty($transactions);
$scripts = '
<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/datatables.net@1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/datatables.net-bs5@1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script>
$(function(){
    ' . ($hasData ? '$("#tableTopupHistory").DataTable({pageLength:25,language:{url:"https://cdn.datatables.net/plug-ins/1.13.6/i18n/vi.json"},order:[[0,"desc"]]});' : '') . '
});
</script>';
require ROOT_PATH . '/views/layout_admin.php';
