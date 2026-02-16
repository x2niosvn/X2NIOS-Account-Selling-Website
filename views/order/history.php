<?php
$pageTitle = 'Lịch sử mua hàng';
ob_start();
?>
<!-- Hero Banner -->
<div class="hero-banner hero-banner-sm mb-4">
    <div class="hero-content">
        <h1 class="hero-title">Lịch sử mua hàng</h1>
        <p class="hero-subtitle">Xem lại các đơn hàng đã mua</p>
    </div>
</div>

<!-- Page Section -->
<div class="page-section-title mb-3">
    <h2><span class="title-bar"></span>Đơn hàng của bạn</h2>
</div>

<?php if (empty($orders)): ?>
<div class="empty-state product-detail-card">
    <i class="fa-solid fa-inbox"></i>
    <h4>Chưa có đơn hàng nào</h4>
    <p class="text-muted">Hãy mua sắm để xem lịch sử tại đây!</p>
</div>
<?php else: ?>
<div class="product-detail-card table-order-history">
    <div class="table-responsive">
        <table id="orderHistoryTable" class="table table-x2nios">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Sản phẩm</th>
                    <th>Mã giảm giá</th>
                    <th>Giá</th>
                    <th>Thời gian</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($orders as $o): ?>
                    <tr>
                        <td><?= $o['id'] ?></td>
                        <td><?= htmlspecialchars($o['product_name']) ?></td>
                        <td>
                            <?php if (!empty($o['coupon_code'])): ?>
                                <span class="badge bg-primary-subtle text-primary"><?= htmlspecialchars($o['coupon_code']) ?></span>
                                <?php if (!empty($o['discount']) && $o['discount'] > 0): ?>
                                    <small class="text-success d-block">-<?= number_format($o['discount']) ?> đ</small>
                                <?php endif; ?>
                            <?php else: ?>
                                <span class="text-muted">—</span>
                            <?php endif; ?>
                        </td>
                        <td><span class="order-price"><?= number_format($o['price']) ?> đ</span></td>
                        <td><?= date('d/m/Y H:i', strtotime($o['create_time'])) ?></td>
                        <td>
                            <div class="d-flex flex-wrap gap-1">
                                <button type="button" class="btn btn-order-view btn-sm" data-order-id="<?= $o['id'] ?>" data-product-name="<?= htmlspecialchars($o['product_name'], ENT_QUOTES) ?>" data-content="<?= htmlspecialchars($o['content'] ?? '', ENT_QUOTES) ?>" data-description="<?= htmlspecialchars($o['description_after_buy'] ?? '', ENT_QUOTES) ?>">
                                    <i class="fa-solid fa-eye me-1"></i>Xem
                                </button>
                                <?php
                                $canReportOrderIds = $canReportOrderIds ?? [];
                                $canReport = !empty($canReportOrderIds[(int)($o['id'] ?? 0)]);
                                if ($canReport): ?>
                                    <a href="<?= url('ticket/create?order_id=' . (int)$o['id']) ?>" class="btn btn-order-report btn-sm" title="Báo lỗi sản phẩm (trong <?= (int)($ticketOrderDays ?? 30) ?> ngày)">
                                        <i class="fa-solid fa-triangle-exclamation me-1"></i>Báo lỗi
                                    </a>
                                <?php endif; ?>
                                <?php
                                $reviewableProductIds = $reviewableProductIds ?? [];
                                $canReview = !empty($reviewableProductIds[(int)($o['product_id'] ?? 0)]);
                                if ($canReview): ?>
                                    <a href="<?= url('product/' . (int)$o['product_id']) ?>#formReview" class="btn btn-order-review btn-sm">
                                        <i class="fa-solid fa-star me-1"></i>Đánh giá
                                    </a>
                                <?php elseif (strtotime($o['create_time'] ?? '') >= strtotime('-' . (int)($reviewDays ?? 15) . ' days')): ?>
                                    <span class="order-review-badge order-review-done">
                                        <i class="fa-solid fa-check me-1"></i>Đã đánh giá
                                    </span>
                                <?php else: ?>
                                    <span class="order-review-badge order-review-expired" title="Chỉ đánh giá trong <?= (int)($reviewDays ?? 15) ?> ngày sau khi mua">
                                        <i class="fa-solid fa-clock me-1"></i>Hết hạn
                                    </span>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal chi tiết đơn hàng -->
<div class="modal fade" id="orderDetailModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content modal-x2nios">
            <div class="modal-header modal-x2nios-header">
                <h5 class="modal-title">Chi tiết đơn hàng</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body modal-x2nios-body">
                <p class="order-detail-product mb-3"><strong id="orderDetailProduct">—</strong></p>
                <div class="order-detail-content mb-3">
                    <h6 class="order-detail-label"><span class="title-bar"></span>Nội dung tài khoản</h6>
                    <textarea id="orderDetailContent" class="form-control" rows="5" readonly></textarea>
                </div>
                <div class="order-detail-description" id="orderDetailDescriptionWrap" style="display:none;">
                    <h6 class="order-detail-label"><span class="title-bar"></span>Hướng dẫn / Mô tả</h6>
                    <div id="orderDetailDescription" class="order-detail-description-box"></div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>
<?php
$content = ob_get_clean();
$scripts = !empty($orders) ? '
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
<script>
$(document).ready(function() {
    $("#orderHistoryTable").DataTable({
        language: {
            url: "https://cdn.datatables.net/plug-ins/1.13.7/i18n/vi.json",
            search: "Tìm kiếm:",
            lengthMenu: "Hiển thị _MENU_ đơn",
            info: "Hiển thị _START_ đến _END_ của _TOTAL_ đơn",
            paginate: { first: "Đầu", last: "Cuối", next: "Sau", previous: "Trước" }
        },
        // Sắp xếp mặc định theo cột "Thời gian" (index 4) mới nhất lên đầu
        order: [[4, "desc"]],
        // Cột "Thao tác" (index 5) không cho sắp xếp
        columnDefs: [{ orderable: false, targets: 5 }],
        pageLength: 10
    });
});
</script>
<script>
document.addEventListener("DOMContentLoaded", function() {
    var modal = document.getElementById("orderDetailModal");
    var productEl = document.getElementById("orderDetailProduct");
    var contentEl = document.getElementById("orderDetailContent");
    var descWrap = document.getElementById("orderDetailDescriptionWrap");
    var descEl = document.getElementById("orderDetailDescription");
    document.querySelectorAll(".btn-order-view").forEach(function(btn) {
        btn.addEventListener("click", function() {
            productEl.textContent = this.dataset.productName || "—";
            contentEl.value = this.dataset.content || "";
            var desc = this.dataset.description || "";
            if (desc) {
                descWrap.style.display = "block";
                descEl.textContent = desc;
            } else {
                descWrap.style.display = "none";
            }
            new bootstrap.Modal(modal).show();
        });
    });
});
</script>' : '';
require ROOT_PATH . '/views/layout.php';
