<?php
$pageTitle = 'Danh sách báo lỗi';
$tickets = $tickets ?? [];
$statusFilter = $statusFilter ?? null;
ob_start();
?>

<div class="support-tickets-header d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <div>
        <h2 class="support-tickets-title mb-1">Danh sách báo lỗi</h2>
        <p class="text-muted small mb-0">Lọc và xử lý các ticket theo trạng thái.</p>
    </div>
    <div class="btn-group support-tickets-filter">
        <a href="<?= url('support/tickets') ?>" class="btn btn-sm <?= $statusFilter === null ? 'btn-primary' : 'btn-outline-secondary' ?>">Tất cả</a>
        <a href="<?= url('support/tickets?status=' . TICKET_OPEN) ?>" class="btn btn-sm <?= $statusFilter === TICKET_OPEN ? 'btn-warning' : 'btn-outline-warning' ?>">Chờ xử lý</a>
        <a href="<?= url('support/tickets?status=' . TICKET_CLAIMED) ?>" class="btn btn-sm <?= $statusFilter === TICKET_CLAIMED ? 'btn-info' : 'btn-outline-info' ?>">Đã tiếp nhận</a>
        <a href="<?= url('support/tickets?status=' . TICKET_REPLIED) ?>" class="btn btn-sm <?= $statusFilter === TICKET_REPLIED ? 'btn-success' : 'btn-outline-success' ?>">Đã trả lời</a>
        <a href="<?= url('support/tickets?status=' . TICKET_CLOSED) ?>" class="btn btn-sm <?= $statusFilter === TICKET_CLOSED ? 'btn-secondary' : 'btn-outline-secondary' ?>">Đã đóng</a>
    </div>
    <div class="d-flex align-items-center gap-2">
        <label for="supportPriorityFilter" class="small text-muted mb-0">Mức độ:</label>
        <select id="supportPriorityFilter" class="form-select form-select-sm" style="min-width: 140px;">
            <option value="">Tất cả</option>
            <option value="Bình thường">Bình thường</option>
            <option value="Cao">Cao</option>
            <option value="Gấp">Gấp</option>
        </select>
    </div>
</div>

<div class="card shadow-sm support-tickets-card">
    <div class="card-body p-0">
        <?php if (empty($tickets)): ?>
        <p class="text-muted p-4 mb-0">Không có ticket nào.</p>
        <?php else: ?>
        <div class="table-responsive">
            <table id="supportTicketsTable" class="table table-hover mb-0 align-middle support-tickets-table">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Đơn / Sản phẩm</th>
                        <th>User</th>
                        <th>Mức độ</th>
                        <th>Trạng thái</th>
                        <th>Support</th>
                        <th>Ngày</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($tickets as $t):
                        $st = (int)($t['status'] ?? 1);
                        $statusLabel = $st === 1 ? 'Chờ xử lý' : ($st === 2 ? 'Đã tiếp nhận' : ($st === 3 ? 'Đã trả lời' : 'Đã đóng'));
                        $statusClass = $st === 1 ? 'warning' : ($st === 2 ? 'info' : ($st === 3 ? 'success' : 'secondary'));
                        $priority = (int)($t['priority'] ?? 1);
                        $priorityLabel = $priority === 3 ? 'Gấp' : ($priority === 2 ? 'Cao' : 'Bình thường');
                        $priorityClass = $priority === 3 ? 'danger' : ($priority === 2 ? 'warning' : 'secondary');
                    ?>
                    <tr>
                        <td><?= (int)$t['id'] ?></td>
                        <td>
                            <div class="fw-semibold small">#<?= (int)$t['order_id'] ?></div>
                            <div class="text-muted small"><?= htmlspecialchars($t['product_name'] ?? '') ?></div>
                        </td>
                        <td class="small">
                            <?= htmlspecialchars($t['user_username'] ?? '') ?><br>
                            <span class="text-muted"><?= htmlspecialchars($t['user_mail'] ?? '') ?></span>
                        </td>
                        <td><span class="badge bg-<?= $priorityClass ?>"><?= $priorityLabel ?></span></td>
                        <td><span class="badge bg-<?= $statusClass ?>"><?= $statusLabel ?></span></td>
                        <td class="small"><?= htmlspecialchars($t['support_username'] ?? '—') ?></td>
                        <td class="small"><?= !empty($t['created_at']) ? date('d/m/Y H:i', strtotime($t['created_at'])) : '' ?></td>
                        <td class="text-end"><a href="<?= url('support/ticket/' . (int)$t['id']) ?>" class="btn btn-sm btn-outline-primary">Xem</a></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</div>

<style>
.support-tickets-header .support-tickets-title { font-size: 1.1rem; font-weight: 600; color: #0f172a; }
.support-tickets-filter .btn { font-size: 0.78rem; }
.support-tickets-card { border-radius: 14px; overflow: hidden; }
.support-tickets-table td, .support-tickets-table th { font-size: 0.9rem; }
.support-tickets-card .dt-container { padding: 0.75rem 0.75rem 0.25rem; }
.support-tickets-card .dt-container .dataTables_length,
.support-tickets-card .dt-container .dataTables_filter { margin-bottom: 0.5rem; }
</style>
<?php
$content = ob_get_clean();
$scripts = '
<link rel="stylesheet" href="//cdn.datatables.net/2.3.7/css/dataTables.dataTables.min.css">
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="//cdn.datatables.net/2.3.7/js/dataTables.min.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function() {
    if (document.getElementById("supportTicketsTable")) {
        var table = new DataTable("#supportTicketsTable", {
            language: { url: "https://cdn.datatables.net/plug-ins/1.13.7/i18n/vi.json" },
            order: [[0, "desc"]],
            columnDefs: [{ orderable: false, targets: 7 }],
            pageLength: 25
        });

        var priorityFilter = document.getElementById("supportPriorityFilter");
        if (priorityFilter) {
            priorityFilter.addEventListener("change", function() {
                var val = this.value;
                if (!val) {
                    table.column(3).search("").draw();
                } else {
                    table.column(3).search(val, true, false).draw();
                }
            });
        }
    }
});
</script>';
require ROOT_PATH . '/views/layout_support.php';