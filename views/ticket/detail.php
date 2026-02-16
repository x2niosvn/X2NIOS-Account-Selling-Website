<?php
$pageTitle = 'Chi tiết yêu cầu hỗ trợ';
$t = $ticket ?? [];
$messages = $messages ?? [];
$canReply = $canReply ?? false;
$status = (int)($t['status'] ?? 1);
$statusLabel = $status === 1 ? 'Chờ xử lý' : ($status === 2 ? 'Đã tiếp nhận' : ($status === 3 ? 'Đã trả lời' : 'Đã đóng'));
$priority = (int)($t['priority'] ?? 1);
$priorityLabel = $priority === 3 ? 'Gấp' : ($priority === 2 ? 'Cao' : 'Bình thường');
$canCloseTicket = $status !== 4;
ob_start();
?>
<!-- Hero Banner -->
<div class="hero-banner hero-banner-sm mb-4">
    <div class="hero-content">
        <h1 class="hero-title">Yêu cầu #<?= (int)($t['id'] ?? 0) ?></h1>
        <p class="hero-subtitle">
            <?= htmlspecialchars($t['product_name'] ?? '') ?>
            – <span class="badge bg-light text-dark"><?= $statusLabel ?></span>
            – <span class="badge bg-<?= $priority === 3 ? 'danger' : ($priority === 2 ? 'warning' : 'secondary') ?>"><?= $priorityLabel ?></span>
        </p>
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

<!-- Khung chat -->
<div class="product-detail-card ticket-chat-card">
    <div class="ticket-chat-header">
        <div class="ticket-chat-header-inner">
            <span class="ticket-chat-title"><i class="fa-solid fa-headset me-2"></i>Hỗ trợ – Đơn #<?= (int)($t['order_id'] ?? 0) ?></span>
            <span class="badge bg-light text-dark"><?= $statusLabel ?></span>
        </div>
        <?php if (!empty($t['support_username'])): ?>
        <div class="ticket-chat-support-info text-muted small">Support: <?= htmlspecialchars($t['support_name'] ?? $t['support_username']) ?></div>
        <?php endif; ?>
    </div>

    <div class="ticket-chat-body" id="ticketChatBody">
        <?php foreach ($messages as $msg):
            $isSupport = (int)($msg['is_support'] ?? 0) === 1;
            $senderName = $isSupport ? (htmlspecialchars($msg['sender_name'] ?? $msg['sender_username'] ?? 'Support')) : 'Bạn';
        ?>
        <div class="ticket-chat-message <?= $isSupport ? 'ticket-chat-message-support' : 'ticket-chat-message-user' ?>">
            <div class="ticket-chat-bubble">
                <div class="ticket-chat-bubble-meta">
                    <span class="ticket-chat-sender"><?= $senderName ?></span>
                    <span class="ticket-chat-time"><?= !empty($msg['created_at']) ? date('d/m/Y H:i', strtotime($msg['created_at'])) : '' ?></span>
                </div>
                <div class="ticket-chat-bubble-body"><?= nl2br(htmlspecialchars($msg['body'] ?? '')) ?></div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <?php if ($canReply): ?>
    <div class="ticket-chat-footer">
        <form method="POST" action="<?= url('ticket/reply/' . (int)$t['id']) ?>" class="ticket-chat-form">
            <div class="ticket-chat-form-row">
                <input type="text" name="message" class="ticket-chat-input" required placeholder="Nhập tin nhắn..." maxlength="2000">
                <button type="submit" class="ticket-chat-send-btn">
                    <i class="fa-solid fa-paper-plane me-1"></i>
                    <span>Gửi</span>
                </button>
            </div>
        </form>
    </div>
    <?php else: ?>
    <div class="ticket-chat-footer ticket-chat-closed">
        <p class="text-muted small mb-0">Ticket đã đóng. Bạn không thể gửi thêm tin nhắn.</p>
    </div>
    <?php endif; ?>
</div>

<div class="ticket-detail-actions">
    <a href="<?= url('tickets') ?>" class="ticket-btn-back"><i class="fa-solid fa-arrow-left"></i><span>Quay lại danh sách</span></a>
    <?php if ($canCloseTicket): ?>
    <button type="button" class="ticket-btn-close" data-bs-toggle="modal" data-bs-target="#closeTicketModal">
        <i class="fa-solid fa-circle-xmark"></i><span>Đóng ticket</span>
    </button>
    <?php endif; ?>
    <a href="<?= url('orders') ?>" class="ticket-btn-orders"><i class="fa-solid fa-clock-rotate-left"></i><span>Lịch sử đơn hàng</span></a>
</div>

<?php if ($canCloseTicket): ?>
<div class="modal fade" id="closeTicketModal" tabindex="-1" aria-labelledby="closeTicketModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="closeTicketModalLabel">Đóng yêu cầu hỗ trợ</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
      </div>
      <div class="modal-body">
        <p class="mb-2">Bạn chắc chắn muốn <strong>đóng ticket này</strong>?</p>
        <p class="mb-0 text-muted small">Sau khi đóng, bạn <strong>không thể mở lại</strong> ticket này. Nếu cần hỗ trợ thêm, bạn chỉ có thể tạo <strong>yêu cầu mới</strong> cho đơn phù hợp.</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Hủy</button>
        <form method="POST" action="<?= url('ticket/close/' . (int)($t['id'] ?? 0)) ?>">
            <button type="submit" class="btn btn-danger">Đồng ý đóng</button>
        </form>
      </div>
    </div>
  </div>
</div>
<?php endif; ?>

<style>
.ticket-chat-card { padding: 0; overflow: hidden; display: flex; flex-direction: column; max-width: 800px; margin: 0 auto; }
.ticket-chat-header { background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%); color: #fff; padding: 1rem 1.25rem; }
.ticket-chat-header-inner { display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 0.5rem; }
.ticket-chat-title { font-weight: 600; font-size: 1rem; }
.ticket-chat-support-info { margin-top: 0.35rem; opacity: 0.9; }
.ticket-chat-body { padding: 1.25rem; min-height: 280px; max-height: 480px; overflow-y: auto; background: #f8f9fa; }
.ticket-chat-message { margin-bottom: 1rem; display: flex; }
.ticket-chat-message-user { justify-content: flex-end; }
.ticket-chat-message-support { justify-content: flex-start; }
.ticket-chat-bubble { max-width: 75%; padding: 0.75rem 1rem; border-radius: 14px; }
.ticket-chat-message-user .ticket-chat-bubble { background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%); color: #fff; border-bottom-right-radius: 4px; }
.ticket-chat-message-support .ticket-chat-bubble { background: #fff; border: 2px solid #e9ecef; color: #212529; border-bottom-left-radius: 4px; box-shadow: 0 1px 3px rgba(0,0,0,0.06); }
.ticket-chat-bubble-meta { display: flex; align-items: center; justify-content: space-between; gap: 0.5rem; margin-bottom: 0.35rem; }
.ticket-chat-sender { font-weight: 600; font-size: 0.8rem; }
.ticket-chat-message-support .ticket-chat-sender { color: var(--primary); }
.ticket-chat-message-user .ticket-chat-sender { color: rgba(255,255,255,0.95); }
.ticket-chat-time { font-size: 0.75rem; opacity: 0.85; }
.ticket-chat-bubble-body { font-size: 0.95rem; line-height: 1.5; white-space: pre-wrap; word-break: break-word; }
.ticket-chat-footer { padding: 1rem 1.25rem; background: #fff; border-top: 2px solid #e9ecef; }
.ticket-chat-form-row { display: flex; align-items: stretch; gap: 0.75rem; }
.ticket-chat-input { flex: 1; border-radius: 12px; border: 2px solid #e9ecef; padding: 0.55rem 1rem; font-size: 0.95rem; line-height: 1.4; box-sizing: border-box; height: 48px; }
.ticket-chat-input:focus { border-color: var(--primary); box-shadow: 0 0 0 3px rgba(15,52,96,0.15); outline: none; }
.ticket-chat-send-btn { display: inline-flex; align-items: center; justify-content: center; gap: 0.5rem; padding: 0 1.5rem; background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%); color: #fff; border: none; border-radius: 12px; font-weight: 600; font-size: 0.95rem; text-decoration: none; cursor: pointer; transition: all 0.2s; height: 48px; }
.ticket-chat-send-btn:hover { background: linear-gradient(135deg, #16213e 0%, #1a1a2e 100%); color: #fff; transform: translateY(-1px); }
.ticket-chat-closed { text-align: center; }
.ticket-detail-actions { display: flex; flex-wrap: wrap; gap: 0.75rem; margin-top: 1.5rem; }
.ticket-btn-back, .ticket-btn-orders, .ticket-btn-close { display: inline-flex; align-items: center; justify-content: center; gap: 0.5rem; padding: 0.65rem 1.35rem; border-radius: 10px; font-weight: 600; font-size: 0.9rem; text-decoration: none; transition: all 0.2s; line-height: 1.2; }
.ticket-btn-back { background: #fff; color: #495057; border: 2px solid #dee2e6; }
.ticket-btn-back:hover { background: #f8f9fa; border-color: #adb5bd; color: #212529; }
.ticket-btn-close { background: #fff; color: #dc3545; border: 2px solid rgba(220,53,69,0.35); cursor: pointer; }
.ticket-btn-close:hover { background: rgba(220,53,69,0.06); border-color: #dc3545; color: #b02a37; }
.ticket-btn-orders { background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%); color: #fff; border: none; margin-left: auto; }
.ticket-btn-orders:hover { background: linear-gradient(135deg, #16213e 0%, #1a1a2e 100%); color: #fff; transform: translateY(-1px); }
</style>
<script>
document.addEventListener('DOMContentLoaded', function() {
    var body = document.getElementById('ticketChatBody');
    if (body) body.scrollTop = body.scrollHeight;
});
</script>
<?php
$content = ob_get_clean();
require ROOT_PATH . '/views/layout.php';