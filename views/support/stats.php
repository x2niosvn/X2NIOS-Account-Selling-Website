<?php
$pageTitle = 'Thống kê hỗ trợ';
$totalTickets = (int)($totalTickets ?? 0);
$countOpen = (int)($countOpen ?? 0);
$countClaimed = (int)($countClaimed ?? 0);
$countReplied = (int)($countReplied ?? 0);
$countClosed = (int)($countClosed ?? 0);
$supportStats = $supportStats ?? [];
$categoryStats = $categoryStats ?? [];
ob_start();
?>

<div class="support-dashboard-hero mb-4">
    <div>
        <h2 class="support-dashboard-title">Thống kê hỗ trợ</h2>
        <p class="support-dashboard-subtitle mb-0">Chỉ Admin xem được. Theo dõi hiệu suất xử lý ticket của từng support.</p>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="support-stat-card h-100">
            <div class="support-stat-icon" style="background: linear-gradient(135deg,#0ea5e9,#0369a1);">
                <i class="fa-solid fa-ticket"></i>
            </div>
            <div class="support-stat-content">
                <p class="support-stat-label">Tổng ticket</p>
                <div class="support-stat-value"><?= $totalTickets ?></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="support-stat-card h-100">
            <div class="support-stat-icon" style="background: linear-gradient(135deg,#f59e0b,#d97706);">
                <i class="fa-solid fa-inbox"></i>
            </div>
            <div class="support-stat-content">
                <p class="support-stat-label">Đang chờ / đã nhận</p>
                <div class="support-stat-value"><?= $countOpen + $countClaimed ?></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="support-stat-card h-100">
            <div class="support-stat-icon" style="background: linear-gradient(135deg,#22c55e,#15803d);">
                <i class="fa-solid fa-reply"></i>
            </div>
            <div class="support-stat-content">
                <p class="support-stat-label">Đã trả lời</p>
                <div class="support-stat-value"><?= $countReplied ?></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="support-stat-card h-100">
            <div class="support-stat-icon" style="background: linear-gradient(135deg,#6b7280,#4b5563);">
                <i class="fa-solid fa-check-circle"></i>
            </div>
            <div class="support-stat-content">
                <p class="support-stat-label">Đã đóng</p>
                <div class="support-stat-value"><?= $countClosed ?></div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-12 col-xl-7">
        <div class="card shadow-sm support-recent-card">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="mb-0">Hiệu suất theo Support</h6>
                    <small class="text-muted">Tổng số ticket, tỉ lệ trả lời và tỉ lệ đóng ticket.</small>
                </div>
            </div>
            <div class="card-body p-0">
                <?php if (empty($supportStats)): ?>
                    <p class="text-muted p-3 mb-0">Chưa có ticket nào để thống kê.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table id="supportStatsTable" class="table table-hover mb-0 align-middle support-recent-table">
                            <thead class="table-light">
                                <tr>
                                    <th>Support</th>
                                    <th class="text-end">Tổng ticket</th>
                                    <th class="text-end">Đang mở</th>
                                    <th class="text-end">Đã trả lời / đóng</th>
                                    <th class="text-end">% trả lời</th>
                                    <th class="text-end">% đóng</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($supportStats as $row):
                                    $total = (int)$row['total_tickets'];
                                    $open = (int)$row['open_tickets'];
                                    $replied = (int)$row['replied_tickets'];
                                    $closed = (int)$row['closed_tickets'];
                                    $replyRate = $total > 0 ? round($replied * 100 / $total) : 0;
                                    $closeRate = $total > 0 ? round($closed * 100 / $total) : 0;
                                ?>
                                    <tr>
                                        <td class="small fw-semibold"><?= htmlspecialchars($row['username'] ?? '') ?></td>
                                        <td class="text-end"><?= $total ?></td>
                                        <td class="text-end"><?= $open ?></td>
                                        <td class="text-end"><?= $replied ?></td>
                                        <td class="text-end">
                                            <span class="badge bg-<?= $replyRate >= 80 ? 'success' : ($replyRate >= 50 ? 'warning' : 'secondary') ?>">
                                                <?= $replyRate ?>%
                                            </span>
                                        </td>
                                        <td class="text-end">
                                            <span class="badge bg-<?= $closeRate >= 70 ? 'success' : ($closeRate >= 40 ? 'warning' : 'secondary') ?>">
                                                <?= $closeRate ?>%
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <div class="col-12 col-xl-5">
        <div class="card shadow-sm support-recent-card">
            <div class="card-header bg-white">
                <h6 class="mb-0">Top loại lỗi (category)</h6>
                <small class="text-muted">Dựa trên số lượng ticket nhiều nhất.</small>
            </div>
            <div class="card-body p-0">
                <?php if (empty($categoryStats)): ?>
                    <p class="text-muted mb-0 p-3">Chưa có dữ liệu về loại lỗi.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table id="supportCategoryTable" class="table table-hover mb-0 align-middle support-recent-table">
                            <thead class="table-light">
                                <tr>
                                    <th>Loại lỗi</th>
                                    <th class="text-end">Số ticket</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($categoryStats as $cat): ?>
                                    <tr>
                                        <td class="small"><?= htmlspecialchars($cat['category'] ?? '') ?></td>
                                        <td class="text-end"><?= (int)$cat['total'] ?></td>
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
    if (document.getElementById("supportStatsTable")) {
        new DataTable("#supportStatsTable", {
            language: { url: "https://cdn.datatables.net/plug-ins/1.13.7/i18n/vi.json" },
            order: [[1, "desc"]],
            pageLength: 25
        });
    }
    if (document.getElementById("supportCategoryTable")) {
        new DataTable("#supportCategoryTable", {
            language: { url: "https://cdn.datatables.net/plug-ins/1.13.7/i18n/vi.json" },
            paging: false,
            searching: false,
            info: false,
            order: [[1, "desc"]]
        });
    }
});
</script>';
require ROOT_PATH . '/views/layout_support.php';

