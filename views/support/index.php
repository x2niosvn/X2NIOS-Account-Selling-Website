<?php
$pageTitle = 'Dashboard';
$countOpen = $countOpen ?? 0;
$countClaimed = $countClaimed ?? 0;
$countReplied = $countReplied ?? 0;
$countClosed = $countClosed ?? 0;
$recentTickets = $recentTickets ?? [];
ob_start();
?>

<div class="support-dashboard-hero mb-4">
    <div>
        <h2 class="support-dashboard-title">Trung tâm hỗ trợ</h2>
        <p class="support-dashboard-subtitle mb-0">Xem nhanh số lượng ticket, mức độ ưu tiên và các báo lỗi cần xử lý.</p>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <a href="<?= url('support/tickets?status=' . TICKET_OPEN) ?>" class="support-stat-link">
            <div class="support-stat-card support-stat-open h-100">
                <div class="support-stat-icon"><i class="fa-solid fa-inbox"></i></div>
                <div class="support-stat-content">
                    <p class="support-stat-label">Chờ xử lý</p>
                    <div class="support-stat-value"><?= $countOpen ?></div>
                </div>
            </div>
        </a>
    </div>
    <div class="col-6 col-md-3">
        <a href="<?= url('support/tickets?status=' . TICKET_CLAIMED) ?>" class="support-stat-link">
            <div class="support-stat-card support-stat-claimed h-100">
                <div class="support-stat-icon"><i class="fa-solid fa-user-check"></i></div>
                <div class="support-stat-content">
                    <p class="support-stat-label">Đã tiếp nhận</p>
                    <div class="support-stat-value"><?= $countClaimed ?></div>
                </div>
            </div>
        </a>
    </div>
    <div class="col-6 col-md-3">
        <a href="<?= url('support/tickets?status=' . TICKET_REPLIED) ?>" class="support-stat-link">
            <div class="support-stat-card support-stat-replied h-100">
                <div class="support-stat-icon"><i class="fa-solid fa-reply"></i></div>
                <div class="support-stat-content">
                    <p class="support-stat-label">Đã trả lời</p>
                    <div class="support-stat-value"><?= $countReplied ?></div>
                </div>
            </div>
        </a>
    </div>
    <div class="col-6 col-md-3">
        <a href="<?= url('support/tickets?status=' . TICKET_CLOSED) ?>" class="support-stat-link">
            <div class="support-stat-card support-stat-closed h-100">
                <div class="support-stat-icon"><i class="fa-solid fa-check-circle"></i></div>
                <div class="support-stat-content">
                    <p class="support-stat-label">Đã đóng</p>
                    <div class="support-stat-value"><?= $countClosed ?></div>
                </div>
            </div>
        </a>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-12 col-md-4">
        <div class="support-priority-card">
            <h6 class="support-priority-title mb-2">Ticket đang mở theo mức độ</h6>
            <ul class="list-unstyled mb-0 support-priority-list">
                <li class="d-flex justify-content-between align-items-center mb-1">
                    <span><span class="badge bg-secondary me-1">Bình thường</span>Đang mở</span>
                    <span class="fw-semibold"><?= (int)($openNormal ?? 0) ?></span>
                </li>
                <li class="d-flex justify-content-between align-items-center mb-1">
                    <span><span class="badge bg-warning text-dark me-1">Cao</span>Đang mở</span>
                    <span class="fw-semibold"><?= (int)($openHigh ?? 0) ?></span>
                </li>
                <li class="d-flex justify-content-between align-items-center">
                    <span><span class="badge bg-danger me-1">Gấp</span>Đang mở</span>
                    <span class="fw-semibold text-danger"><?= (int)($openUrgent ?? 0) ?></span>
                </li>
            </ul>
        </div>
    </div>
    <div class="col-12 col-md-8">
        <div class="card shadow-sm support-urgent-card h-100">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="mb-0">Ticket gấp đang chờ xử lý</h6>
                    <small class="text-muted">Ưu tiên xử lý các ticket mức độ Gấp (priority 3).</small>
                </div>
                <a href="<?= url('support/tickets') ?>" class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-fire me-1"></i>Xem tất cả</a>
            </div>
            <div class="card-body p-0">
                <?php if (empty($urgentTickets ?? [])): ?>
                    <p class="text-muted p-3 mb-0">Hiện không có ticket gấp nào đang mở.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-sm mb-0 align-middle support-urgent-table">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Đơn / Sản phẩm</th>
                                    <th>User</th>
                                    <th>Ngày</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach (($urgentTickets ?? []) as $ut): ?>
                                    <tr>
                                        <td><?= (int)$ut['id'] ?></td>
                                        <td>
                                            <div class="fw-semibold small">#<?= (int)$ut['order_id'] ?></div>
                                            <div class="text-muted small"><?= htmlspecialchars($ut['product_name'] ?? '') ?></div>
                                        </td>
                                        <td class="small"><?= htmlspecialchars($ut['user_username'] ?? '') ?></td>
                                        <td class="small"><?= !empty($ut['created_at']) ? date('d/m/Y H:i', strtotime($ut['created_at'])) : '' ?></td>
                                        <td class="text-end"><a href="<?= url('support/ticket/' . (int)$ut['id']) ?>" class="btn btn-sm btn-outline-danger">Xem</a></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm support-recent-card">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <div>
            <h6 class="mb-0">Ticket gần đây</h6>
            <small class="text-muted">Những báo lỗi mới nhất cần xử lý</small>
        </div>
        <a href="<?= url('support/tickets') ?>" class="btn btn-sm btn-outline-primary"><i class="fa-solid fa-list me-1"></i>Xem tất cả</a>
    </div>
    <div class="card-body p-0">
        <?php if (empty($recentTickets)): ?>
        <p class="text-muted p-3 mb-0">Chưa có báo lỗi nào.</p>
        <?php else: ?>
        <div class="table-responsive">
            <table id="supportRecentTable" class="table table-hover mb-0 align-middle support-recent-table">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Đơn / Sản phẩm</th>
                        <th>User</th>
                        <th>Trạng thái</th>
                        <th>Support</th>
                        <th>Ngày</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recentTickets as $t):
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
                        <td class="small"><?= htmlspecialchars($t['user_username'] ?? '') ?></td>
                        <td>
                            <span class="badge bg-<?= $priorityClass ?> me-1"><?= $priorityLabel ?></span>
                            <span class="badge bg-<?= $statusClass ?>"><?= $statusLabel ?></span>
                        </td>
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
.support-dashboard-hero {
    padding: 0.9rem 1.1rem;
    border-radius: 14px;
    background: linear-gradient(135deg, rgba(15,52,96,0.07), rgba(15,52,96,0.02));
    border: 1px solid rgba(148,163,184,0.35);
}
.support-dashboard-title {
    font-size: 1.25rem;
    font-weight: 700;
    color: #0f172a;
}
.support-dashboard-subtitle {
    font-size: 0.9rem;
    color: #6b7280;
}
.support-stat-link { text-decoration: none; display: block; }
.support-stat-card {
    border: none;
    border-radius: 14px;
    padding: 0.9rem 1rem;
    display: flex;
    align-items: center;
    gap: 0.75rem;
    box-shadow: 0 4px 16px rgba(15,23,42,0.08);
    background: #fff;
    transition: transform 0.18s ease, box-shadow 0.18s ease;
}
.support-stat-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(15,23,42,0.14);
}
.support-stat-icon {
    width: 42px;
    height: 42px;
    border-radius: 999px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    flex-shrink: 0;
    font-size: 1.2rem;
}
.support-stat-content { flex: 1; min-width: 0; }
.support-stat-label {
    font-size: 0.78rem;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    color: #6b7280;
    margin-bottom: 0.1rem;
}
.support-stat-value { font-size: 1.4rem; font-weight: 700; color: #111827; }
.support-stat-open .support-stat-icon { background: linear-gradient(135deg,#f59e0b,#d97706); }
.support-stat-claimed .support-stat-icon { background: linear-gradient(135deg,#0ea5e9,#0369a1); }
.support-stat-replied .support-stat-icon { background: linear-gradient(135deg,#22c55e,#15803d); }
.support-stat-closed .support-stat-icon { background: linear-gradient(135deg,#6b7280,#4b5563); }
.support-priority-card {
    border-radius: 14px;
    border: 1px solid rgba(148,163,184,0.4);
    background: #fff;
    padding: 0.9rem 1rem;
}
.support-priority-title {
    font-size: 0.95rem;
    font-weight: 600;
    color: #0f172a;
}
.support-priority-list li span:last-child {
    font-size: 0.95rem;
}
.support-urgent-card { border-radius: 14px; overflow: hidden; }
.support-urgent-table td, .support-urgent-table th { font-size: 0.86rem; }
.support-recent-card { border-radius: 14px; overflow: hidden; margin-top: 0.25rem; }
.support-recent-table td, .support-recent-table th { font-size: 0.9rem; }
.support-recent-card .dt-container { padding: 0.75rem 0.75rem 0.25rem; }
.support-recent-card .dt-container .dataTables_length,
.support-recent-card .dt-container .dataTables_filter { margin-bottom: 0.5rem; }
</style>
<?php
$content = ob_get_clean();
$scripts = '
<link rel="stylesheet" href="//cdn.datatables.net/2.3.7/css/dataTables.dataTables.min.css">
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="//cdn.datatables.net/2.3.7/js/dataTables.min.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function() {
    if (document.getElementById("supportRecentTable")) {
        new DataTable("#supportRecentTable", {
            language: { url: "https://cdn.datatables.net/plug-ins/1.13.7/i18n/vi.json" },
            order: [[0, "desc"]],
            paging: true,
            pageLength: 10
        });
    }
});
</script>';
require ROOT_PATH . '/views/layout_support.php';