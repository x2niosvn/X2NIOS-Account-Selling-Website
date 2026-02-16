<?php
$pageTitle = 'Chi tiết báo lỗi #' . (int)($ticket['id'] ?? 0);
$t = $ticket ?? [];
$isMyTicket = $isMyTicket ?? false;
$canClaim = $canClaim ?? false;
$canReply = $canReply ?? false;
$canClose = $canClose ?? false;
$messages = $messages ?? [];
$cannedReplies = $cannedReplies ?? [];
$st = (int)($t['status'] ?? 1);
$statusLabel = $st === 1 ? 'Chờ xử lý' : ($st === 2 ? 'Đã tiếp nhận' : ($st === 3 ? 'Đã trả lời' : 'Đã đóng'));
ob_start();
?>
<div class="support-ticket-wrapper">

<div class="card shadow-sm mb-3">
    <div class="card-header bg-white d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <div class="fw-semibold">Ticket #<?= (int)$t['id'] ?> <span class="badge bg-secondary"><?= $statusLabel ?></span></div>
            <small class="text-muted">Đơn #<?= (int)($t['order_id'] ?? 0) ?> · <?= htmlspecialchars($t['product_name'] ?? '') ?></small>
        </div>
        <a href="<?= url('support/tickets') ?>" class="btn btn-sm btn-outline-secondary"><i class="fa-solid fa-arrow-left me-1"></i>Quay lại danh sách</a>
    </div>
    <div class="card-body">
        <h6 class="text-muted mb-2">Thông tin user</h6>
        <p class="mb-1"><strong>Username:</strong> <?= htmlspecialchars($t['user_username'] ?? '') ?></p>
        <p class="mb-1"><strong>Email:</strong> <?= htmlspecialchars($t['user_mail'] ?? '') ?></p>
        <p class="mb-0"><strong>Tên:</strong> <?= htmlspecialchars($t['user_name'] ?? '') ?></p>
    </div>
</div>

<div class="card shadow-sm mb-3">
    <div class="card-header bg-white">Cuộc hội thoại</div>
    <div class="card-body p-0">
        <div class="support-chat-thread p-3" style="max-height:320px;overflow-y:auto;background:#f8f9fa;">
            <?php foreach ($messages as $msg):
                $isSupport = (int)($msg['is_support'] ?? 0) === 1;
                $isInternal = (int)($msg['is_internal'] ?? 0) === 1;
                $senderName = htmlspecialchars($msg['sender_name'] ?? $msg['sender_username'] ?? ($isSupport ? 'Support' : 'User'));
            ?>
            <div class="d-flex mb-2 <?= $isSupport ? 'justify-content-end' : '' ?>">
                <div class="rounded p-2 <?= $isInternal ? 'support-note-bubble' : ($isSupport ? 'bg-primary text-white' : 'bg-light border') ?>" style="max-width:80%;">
                    <small class="d-block opacity-75">
                        <?= $senderName ?>
                        &middot; <?= !empty($msg['created_at']) ? date('d/m H:i', strtotime($msg['created_at'])) : '' ?>
                        <?php if ($isInternal): ?>
                            <span class="badge bg-warning text-dark ms-1">Nội bộ</span>
                        <?php endif; ?>
                    </small>
                    <div class="mt-1"><?= nl2br(htmlspecialchars($msg['body'] ?? '')) ?></div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<?php if (!empty($t['support_username'])): ?>
<div class="card shadow-sm mb-3 border-info">
    <div class="card-body py-2">
        <strong>Support đang xử lý:</strong> <?= htmlspecialchars($t['support_username']) ?>
    </div>
</div>
<?php endif; ?>

<div class="card shadow-sm mb-3">
    <div class="card-header bg-white">Chi tiết đơn hàng #<?= (int)($t['order_id'] ?? 0) ?></div>
    <div class="card-body">
        <p class="mb-2"><strong>Sản phẩm:</strong> <?= htmlspecialchars($t['product_name'] ?? '') ?> <?= !empty($t['variant_name']) ? '(' . htmlspecialchars($t['variant_name']) . ')' : '' ?></p>
        <p class="mb-2"><strong>Giá:</strong> <?= number_format((float)($t['price'] ?? 0)) ?> d</p>
        <p class="mb-2"><strong>Trạng thái đơn:</strong> <?= (int)($t['order_status'] ?? 1) === ORDER_STATUS_AWAITING_SUPPORT ? 'Chờ hỗ trợ' : ((int)($t['order_status'] ?? 1) === ORDER_STATUS_SUPPORT_REPLIED ? 'Đã trả lời' : 'Hoàn thành') ?></p>
        <?php if ($isMyTicket): ?>
        <form method="POST" action="<?= url('support/ticket/update-order-content') ?>" class="mt-3">
            <label class="form-label"><strong>Nội dung tài khoản (cập nhật)</strong></label>
            <textarea name="content" class="form-control" rows="4"><?= htmlspecialchars($t['order_content'] ?? '') ?></textarea>
            <input type="hidden" name="order_id" value="<?= (int)($t['order_id'] ?? 0) ?>">
            <button type="submit" class="btn btn-primary btn-sm mt-2">Cập nhật nội dung đơn hàng</button>
        </form>
        <?php else: ?>
        <div class="bg-light rounded p-3"><pre class="mb-0 small"><?= htmlspecialchars($t['order_content'] ?? '') ?></pre></div>
        <?php endif; ?>
    </div>
</div>

<?php if ($canClaim): ?>
<form method="POST" action="<?= url('support/ticket/claim/' . (int)$t['id']) ?>" class="mb-3">
    <button type="submit" class="btn btn-warning">Tiếp nhận báo lỗi này</button>
</form>
<?php endif; ?>

<?php if ($canReply): ?>
<div class="card shadow-sm mb-3">
    <div class="card-header bg-white">Trả lời user</div>
    <div class="card-body">
        <form method="POST" action="<?= url('support/ticket/reply/' . (int)$t['id']) ?>">
            <div class="mb-2 d-flex align-items-center flex-wrap gap-2">
                <label class="small text-muted mb-0" for="cannedReplySelect">Mẫu trả lời nhanh:</label>
                <select id="cannedReplySelect" class="form-select form-select-sm" style="max-width: 260px;">
                    <?php if (empty($cannedReplies)): ?>
                        <option value="">Chưa có mẫu. Thêm trong bảng ticket_canned_replies.</option>
                    <?php else: ?>
                        <option value="">Chọn mẫu...</option>
                        <?php foreach ($cannedReplies as $cr): ?>
                            <option value="<?= htmlspecialchars($cr['body']) ?>"><?= htmlspecialchars($cr['title']) ?></option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select>
                <button type="button" class="btn btn-sm btn-outline-secondary" id="btnInsertCannedReply">
                    <i class="fa-solid fa-plus me-1"></i>Chèn vào ô trả lời
                </button>
            </div>
            <textarea name="reply_message" id="replyMessageTextarea" class="form-control" rows="4" required placeholder="Nội dung trả lời..."></textarea>
            <button type="submit" class="btn btn-success mt-2">Gửi trả lời</button>
        </form>
    </div>
</div>
<?php endif; ?>

<?php if ($isMyTicket): ?>
<div class="card shadow-sm mb-3">
    <div class="card-header bg-white">Ghi chú nội bộ</div>
    <div class="card-body">
        <form method="POST" action="<?= url('support/ticket/note/' . (int)$t['id']) ?>">
            <textarea name="note" class="form-control" rows="3" placeholder="Ghi chú nội bộ, chỉ support nhìn thấy..."></textarea>
            <button type="submit" class="btn btn-outline-secondary btn-sm mt-2">
                <i class="fa-solid fa-note-sticky me-1"></i>Lưu ghi chú
            </button>
        </form>
    </div>
</div>
<?php endif; ?>
<?php if ($canClose): ?>
<div class="card shadow-sm">
    <div class="card-body">
        <form method="POST" action="<?= url('support/ticket/close/' . (int)$t['id']) ?>">
            <label class="form-label">Sau khi đóng hỗ trợ, trạng thái đơn hàng:</label>
            <div class="d-flex gap-2 flex-wrap">
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="order_status" value="<?= ORDER_STATUS_COMPLETED ?>" id="ordCompleted" checked>
                    <label class="form-check-label" for="ordCompleted">Hoàn thành</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="order_status" value="<?= ORDER_STATUS_SUPPORT_REPLIED ?>" id="ordReplied">
                    <label class="form-check-label" for="ordReplied">Giữ trạng thái Đã trả lời</label>
                </div>
            </div>
            <button type="submit" class="btn btn-secondary mt-2">Đóng hỗ trợ</button>
        </form>
    </div>
</div>
<?php endif; ?>

<style>
.support-ticket-wrapper .card {
    border-radius: 14px;
}
.support-ticket-wrapper .card-header {
    border-bottom: 1px solid #e5e7eb;
}
.support-ticket-wrapper .card:not(:last-child) {
    margin-bottom: 0.9rem;
}
.support-chat-thread {
    max-height: 360px;
    overflow-y: auto;
    background: #f8fafc;
}
.support-chat-thread .rounded {
    border-radius: 14px !important;
    padding: 0.6rem 0.85rem !important;
    font-size: 0.9rem;
}
.support-chat-thread small {
    font-size: 0.75rem;
}
.support-ticket-wrapper textarea.form-control {
    font-size: 0.9rem;
}
.support-note-bubble {
    background: #fff7e6 !important;
    border: 1px dashed #f59e0b;
    color: #92400e;
}
</style>
</div>
<?php
$content = ob_get_clean();
$scripts = '<script>
document.addEventListener("DOMContentLoaded", function() {
    var select = document.getElementById("cannedReplySelect");
    var btn = document.getElementById("btnInsertCannedReply");
    var textarea = document.getElementById("replyMessageTextarea");
    if (select && btn && textarea) {
        btn.addEventListener("click", function() {
            var val = select.value;
            if (!val) return;
            if (textarea.value) {
                textarea.value = textarea.value.trim() + "\\n\\n" + val;
            } else {
                textarea.value = val;
            }
            textarea.focus();
        });
    }
});
</script>';
require ROOT_PATH . '/views/layout_support.php';