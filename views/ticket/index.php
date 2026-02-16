<?php
$pageTitle = 'Yêu cầu hỗ trợ';
$tickets = $tickets ?? [];
ob_start();
?>
<!-- Hero Banner -->
<div class="hero-banner hero-banner-sm mb-4">
    <div class="hero-content">
        <h1 class="hero-title">Yêu cầu hỗ trợ</h1>
        <p class="hero-subtitle">Danh sách báo lỗi sản phẩm của bạn</p>
    </div>
</div>

<?php if (!empty($_SESSION['success'])): ?>
<div class="alert alert-success alert-dismissible rounded-3"><?= htmlspecialchars($_SESSION['success']) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php unset($_SESSION['success']); endif; ?>
<?php if (!empty($_SESSION['error'])): ?>
<div class="alert alert-danger alert-dismissible rounded-3"><?= htmlspecialchars($_SESSION['error']) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php unset($_SESSION['error']); endif; ?>

<!-- Page Section -->
<div class="page-section-title mb-3">
    <h2><span class="title-bar"></span>Báo lỗi đã gửi</h2>
</div>

<?php if (empty($tickets)): ?>
<div class="empty-state product-detail-card">
    <i class="fa-solid fa-ticket"></i>
    <h4>Chưa có yêu cầu hỗ trợ nào</h4>
    <p class="text-muted">Bạn có thể báo lỗi từ trang <a href="<?= url('orders') ?>" class="fw-semibold">Lịch sử mua hàng</a> (đơn trong 30 ngày).</p>
</div>
<?php else: ?>
<div class="product-detail-card table-order-history">
    <div class="ticket-list-header">
        <span class="text-muted small"><?= count($tickets) ?> yêu cầu</span>
        <a href="<?= url('orders') ?>" class="ticket-list-btn-orders"><i class="fa-solid fa-clock-rotate-left me-2"></i>Lịch sử đơn hàng</a>
    </div>
    <div class="table-responsive">
        <table id="ticketListTable" class="table table-x2nios">
            <thead>
                <tr>
                    <th>#</th>
                <th>Đơn hàng / Sản phẩm</th>
                <th>Mức độ</th>
                <th>Trạng thái</th>
                    <th>Ngày tạo</th>
                    <th>Thao tác</th>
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
                        <span class="text-muted">#<?= (int)$t['order_id'] ?></span>
                        <?= htmlspecialchars($t['product_name'] ?? '') ?>
                    </td>
                <td><span class="badge bg-<?= $priorityClass ?>"><?= $priorityLabel ?></span></td>
                    <td><span class="badge bg-<?= $statusClass ?>"><?= $statusLabel ?></span></td>
                    <td><?= !empty($t['created_at']) ? date('d/m/Y H:i', strtotime($t['created_at'])) : '-' ?></td>
                    <td><a href="<?= url('ticket/' . (int)$t['id']) ?>" class="btn btn-order-view btn-sm"><i class="fa-solid fa-eye me-1"></i>Xem</a></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>
<style>
.ticket-list-header { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.75rem; margin-bottom: 1rem; }
.ticket-list-btn-orders { display: inline-flex; align-items: center; padding: 0.5rem 1rem; border-radius: 10px; font-weight: 600; font-size: 0.9rem; text-decoration: none; background: #fff; color: var(--primary); border: 2px solid var(--primary); transition: all 0.2s; }
.ticket-list-btn-orders:hover { background: var(--primary); color: #fff; }
</style>
<?php
$content = ob_get_clean();
$scripts = !empty($tickets) ? '
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
<script>
$(document).ready(function() {
    $("#ticketListTable").DataTable({
        language: {
            url: "https://cdn.datatables.net/plug-ins/1.13.7/i18n/vi.json",
            search: "Tìm kiếm:",
            lengthMenu: "Hiển thị _MENU_",
            info: "Hiển thị _START_ đến _END_ của _TOTAL_ yêu cầu",
            paginate: { first: "Đầu", last: "Cuối", next: "Sau", previous: "Trước" }
        },
        // Sắp xếp mặc định theo ID ticket (cột 0) giảm dần
        order: [[0, "desc"]],
        // Cột thao tác (index 5) không cho sort
        columnDefs: [{ orderable: false, targets: 5 }],
        pageLength: 10
    });
});
</script>' : '';
require ROOT_PATH . '/views/layout.php';