<?php
/**
 * SupportController - Khu vực Support: xem và xử lý báo lỗi (ticket)
 */

require_once ROOT_PATH . '/core/Controller.php';
require_once ROOT_PATH . '/models/Ticket.php';
require_once ROOT_PATH . '/models/Order.php';
require_once ROOT_PATH . '/models/User.php';
require_once ROOT_PATH . '/models/TicketMessage.php';
require_once ROOT_PATH . '/models/TicketCannedReply.php';
require_once ROOT_PATH . '/models/EmailTemplate.php';
require_once ROOT_PATH . '/models/SupportNotificationSettings.php';
require_once ROOT_PATH . '/core/Mailer.php';

class SupportController extends Controller
{
    private Ticket $ticketModel;
    private Order $orderModel;
    private User $userModel;
    private TicketMessage $messageModel;
    private TicketCannedReply $cannedReplyModel;
    private EmailTemplate $emailTemplateModel;
    private SupportNotificationSettings $notifySettingsModel;
    private int $openTicketCount = 0;

    public function __construct()
    {
        parent::__construct();
        $this->ticketModel = new Ticket();
        $this->orderModel = new Order();
        $this->userModel = new User();
        $this->messageModel = new TicketMessage();
        $this->cannedReplyModel = new TicketCannedReply();
        $this->emailTemplateModel = new EmailTemplate();
        $this->notifySettingsModel = new SupportNotificationSettings();
        if (!empty($this->user) && (int)$this->user['role'] >= ROLE_SUPPORT) {
            $this->openTicketCount = $this->ticketModel->countByStatus(TICKET_OPEN);
        }
    }

    public function index(): void
    {
        $this->requireSupport();
        $countOpen = $this->ticketModel->countByStatus(TICKET_OPEN);
        $countClaimed = $this->ticketModel->countByStatus(TICKET_CLAIMED);
        $countReplied = $this->ticketModel->countByStatus(TICKET_REPLIED);
        $countClosed = $this->ticketModel->countByStatus(TICKET_CLOSED);
        $openNormal = $this->ticketModel->countOpenByPriority(1);
        $openHigh = $this->ticketModel->countOpenByPriority(2);
        $openUrgent = $this->ticketModel->countOpenByPriority(3);
        $urgentTickets = $this->ticketModel->getUrgentOpen(10);
        $recentTickets = $this->ticketModel->getForSupport(null, 15);
        $this->view('support.index', [
            'countOpen' => $countOpen,
            'countClaimed' => $countClaimed,
            'countReplied' => $countReplied,
            'countClosed' => $countClosed,
            'recentTickets' => $recentTickets,
            'openNormal' => $openNormal,
            'openHigh' => $openHigh,
            'openUrgent' => $openUrgent,
            'urgentTickets' => $urgentTickets,
            'user' => $this->user,
            'openTicketCount' => $this->openTicketCount
        ]);
    }

    /** Trang thống kê hỗ trợ - chỉ admin xem được */
    public function stats(): void
    {
        $this->requireAdmin();
        $countOpen = $this->ticketModel->countByStatus(TICKET_OPEN);
        $countClaimed = $this->ticketModel->countByStatus(TICKET_CLAIMED);
        $countReplied = $this->ticketModel->countByStatus(TICKET_REPLIED);
        $countClosed = $this->ticketModel->countByStatus(TICKET_CLOSED);
        $totalTickets = $countOpen + $countClaimed + $countReplied + $countClosed;

        $supportStats = $this->ticketModel->getSupportStats();
        $categoryStats = $this->ticketModel->getCategoryStats(10);

        $this->view('support.stats', [
            'totalTickets' => $totalTickets,
            'countOpen' => $countOpen,
            'countClaimed' => $countClaimed,
            'countReplied' => $countReplied,
            'countClosed' => $countClosed,
            'supportStats' => $supportStats,
            'categoryStats' => $categoryStats,
            'user' => $this->user,
            'openTicketCount' => $this->openTicketCount,
        ]);
    }

    /** Cài đặt thông báo cho từng support */
    public function notifications(): void
    {
        $this->requireSupport();
        $userId = (int)($this->user['id'] ?? 0);
        if ($userId <= 0) {
            $this->redirect(url('login'));
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $channel = (int)($_POST['channel'] ?? 0);
            if (!in_array($channel, [0, 1, 2, 3], true)) {
                $channel = 0;
            }
            $webhook = trim((string)($_POST['discord_webhook_url'] ?? ''));
            if (in_array($channel, [2, 3], true) && $webhook === '') {
                $_SESSION['error'] = 'Vui lòng nhập Discord Webhook URL khi bật thông báo Discord.';
                $this->redirect(url('support/notifications'));
                return;
            }
            $this->notifySettingsModel->saveForUser($userId, $channel, $webhook ?: null);
            $_SESSION['success'] = 'Đã lưu cài đặt thông báo.';
            $this->redirect(url('support/notifications'));
            return;
        }

        $settings = $this->notifySettingsModel->getByUserId($userId) ?? ['channel' => 0, 'discord_webhook_url' => ''];

        $this->view('support.notifications', [
            'notifySettings' => $settings,
            'user' => $this->user,
            'openTicketCount' => $this->openTicketCount,
        ]);
    }

    public function tickets(): void
    {
        $this->requireSupport();
        $statusFilter = isset($_GET['status']) ? (int)$_GET['status'] : null;
        if ($statusFilter !== null && !in_array($statusFilter, [TICKET_OPEN, TICKET_CLAIMED, TICKET_REPLIED, TICKET_CLOSED], true)) {
            $statusFilter = null;
        }
        $tickets = $this->ticketModel->getForSupport($statusFilter, 300);
        $this->view('support.tickets', [
            'tickets' => $tickets,
            'statusFilter' => $statusFilter,
            'user' => $this->user,
            'openTicketCount' => $this->openTicketCount
        ]);
    }

    /** Trang quản lý mẫu trả lời nhanh cho ticket */
    public function cannedReplies(): void
    {
        $this->requireAdmin();
        $items = $this->cannedReplyModel->getAll();
        $this->view('support.canned_replies', [
            'items' => $items,
            'user' => $this->user,
            'openTicketCount' => $this->openTicketCount
        ]);
    }

    public function ticketDetail(): void
    {
        $this->requireSupport();
        $id = (int)($_GET['id'] ?? 0);
        if ($id <= 0) {
            $_SESSION['error'] = 'Ticket không hợp lệ.';
            $this->redirect(url('support/tickets'));
            return;
        }
        $ticket = $this->ticketModel->getByIdWithDetails($id);
        if (!$ticket) {
            $_SESSION['error'] = 'Không tìm thấy ticket.';
            $this->redirect(url('support/tickets'));
            return;
        }
        $isMyTicket = (int)($ticket['support_id'] ?? 0) === (int)$this->user['id'];
        $canClaim = (int)($ticket['status']) === TICKET_OPEN && empty($ticket['support_id']);
        $canReply = $isMyTicket && (int)$ticket['status'] !== TICKET_CLOSED;
        $canClose = $isMyTicket && (int)$ticket['status'] === TICKET_REPLIED;
        try {
            $messages = $this->messageModel->getByTicketId($id);
        } catch (Throwable $e) {
            $messages = [];
        }
        $cannedReplies = [];
        try {
            $cannedReplies = $this->cannedReplyModel->getActive();
        } catch (Throwable $e) {
            $cannedReplies = [];
        }
        if (empty($messages)) {
            $messages = [['is_support' => 0, 'sender_username' => $ticket['user_username'] ?? '', 'sender_name' => $ticket['user_name'] ?? '', 'body' => $ticket['message'] ?? '', 'created_at' => $ticket['created_at'] ?? null]];
            if (!empty($ticket['reply_message'])) {
                $messages[] = ['is_support' => 1, 'sender_username' => $ticket['support_username'] ?? '', 'sender_name' => '', 'body' => $ticket['reply_message'], 'created_at' => $ticket['replied_at'] ?? null];
            }
        }
        $this->view('support.ticket_detail', [
            'ticket' => $ticket,
            'messages' => $messages,
            'isMyTicket' => $isMyTicket,
            'canClaim' => $canClaim,
            'canReply' => $canReply,
            'canClose' => $canClose,
            'user' => $this->user,
            'openTicketCount' => $this->openTicketCount,
            'cannedReplies' => $cannedReplies
        ]);
    }

    public function claim(): void
    {
        $this->requireSupport();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(url('support'));
            return;
        }
        $id = (int)($_GET['id'] ?? 0);
        if ($id <= 0) {
            $_SESSION['error'] = 'Ticket không hợp lệ.';
            $this->redirect(url('support/tickets'));
            return;
        }
        $ticket = $this->ticketModel->getById($id);
        if (!$ticket || (int)$ticket['status'] !== TICKET_OPEN || !empty($ticket['support_id'])) {
            $_SESSION['error'] = 'Không thể tiếp nhận ticket này.';
            $this->redirect(url('support/ticket/' . $id));
            return;
        }
        $this->ticketModel->claim($id, $this->user['id']);
        $this->orderModel->updateStatus((int)$ticket['order_id'], ORDER_STATUS_AWAITING_SUPPORT);
        $_SESSION['success'] = 'Đã tiếp nhận. Đơn hàng chuyển sang trạng thái chờ hỗ trợ.';
        $this->redirect(url('support/ticket/' . $id));
    }

    public function reply(): void
    {
        $this->requireSupport();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(url('support'));
            return;
        }
        $id = (int)($_GET['id'] ?? 0);
        $replyMessage = trim((string)($_POST['reply_message'] ?? ''));
        if ($id <= 0 || $replyMessage === '') {
            $_SESSION['error'] = 'Vui lòng nhập nội dung trả lời.';
            $this->redirect(url('support/ticket/' . $id));
            return;
        }
        $ticket = $this->ticketModel->getById($id);
        if (!$ticket || (int)$ticket['support_id'] !== (int)$this->user['id']) {
            $_SESSION['error'] = 'Bạn không có quyền trả lời ticket này.';
            $this->redirect(url('support/tickets'));
            return;
        }
        if ((int)$ticket['status'] === TICKET_CLOSED) {
            $_SESSION['error'] = 'Ticket đã đóng.';
            $this->redirect(url('support/ticket/' . $id));
            return;
        }
        $this->messageModel->add($id, true, $this->user['id'], $replyMessage);
        $this->ticketModel->reply($id, $replyMessage);
        $this->orderModel->updateStatus((int)$ticket['order_id'], ORDER_STATUS_SUPPORT_REPLIED);

        // Gửi email cho user nếu có template và cấu hình SMTP
        try {
            $ticketFull = $this->ticketModel->getByIdWithDetails($id);
            if ($ticketFull && !empty($ticketFull['user_mail'])) {
                $tpl = $this->emailTemplateModel->getByKey('ticket_reply_user');
                if ($tpl && (int)($tpl['is_active'] ?? 1) === 1) {
                    $vars = [
                        'username' => $ticketFull['user_username'] ?? '',
                        'ticket_id' => $ticketFull['id'] ?? $id,
                        'product_name' => $ticketFull['product_name'] ?? '',
                        'reply_message' => $replyMessage,
                        'ticket_url' => rtrim(BASE_URL, '/') . '/ticket/' . $id,
                    ];
                    $subject = $this->emailTemplateModel->renderBody($tpl['subject'], $vars);
                    $body = $this->emailTemplateModel->renderBody($tpl['body_html'], $vars);
                    $mailer = new Mailer();
                    $mailer->send($ticketFull['user_mail'], $ticketFull['user_username'] ?? '', $subject, $body);
                }
            }
        } catch (Throwable $e) {
            // bỏ qua lỗi gửi mail
        }

        $_SESSION['success'] = 'Đã gửi trả lời. Trạng thái đơn: Đã trả lời.';
        $this->redirect(url('support/ticket/' . $id));
    }

    public function updateOrderContent(): void
    {
        $this->requireSupport();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(url('support'));
            return;
        }
        $orderId = (int)($_POST['order_id'] ?? 0);
        $content = trim((string)($_POST['content'] ?? ''));
        if ($orderId <= 0) {
            $_SESSION['error'] = 'Đơn hàng không hợp lệ.';
            $this->redirect(url('support/tickets'));
            return;
        }
        $order = $this->orderModel->getById($orderId);
        if (!$order) {
            $_SESSION['error'] = 'Không tìm thấy đơn hàng.';
            $this->redirect(url('support/tickets'));
            return;
        }
        if (!$this->ticketModel->getByOrderAndSupport($orderId, (int)$this->user['id'])) {
            $_SESSION['error'] = 'Bạn chỉ được cập nhật nội dung đơn hàng đang do bạn xử lý.';
            $this->redirect(url('support/tickets'));
            return;
        }
        $this->orderModel->updateContent($orderId, $content);
        $_SESSION['success'] = 'Đã cập nhật nội dung tài khoản đơn hàng.';
        $t = $this->ticketModel->getByOrderAndSupport($orderId, (int)$this->user['id']);
        if ($t) {
            $this->redirect(url('support/ticket/' . (int)$t['id']));
        } else {
            $this->redirect(url('support/tickets'));
        }
    }

    public function close(): void
    {
        $this->requireSupport();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(url('support'));
            return;
        }
        $id = (int)($_GET['id'] ?? 0);
        $orderStatus = (int)($_POST['order_status'] ?? ORDER_STATUS_COMPLETED);
        if (!in_array($orderStatus, [ORDER_STATUS_COMPLETED, ORDER_STATUS_SUPPORT_REPLIED], true)) {
            $orderStatus = ORDER_STATUS_COMPLETED;
        }
        if ($id <= 0) {
            $_SESSION['error'] = 'Ticket không hợp lệ.';
            $this->redirect(url('support/tickets'));
            return;
        }
        $ticket = $this->ticketModel->getById($id);
        if (!$ticket || (int)$ticket['support_id'] !== (int)$this->user['id']) {
            $_SESSION['error'] = 'Bạn không có quyền đóng ticket này.';
            $this->redirect(url('support/tickets'));
            return;
        }
        if ((int)$ticket['status'] !== TICKET_REPLIED) {
            $_SESSION['error'] = 'Chỉ đóng được ticket đã trả lời.';
            $this->redirect(url('support/ticket/' . $id));
            return;
        }
        $this->ticketModel->close($id);
        $this->orderModel->updateStatus((int)$ticket['order_id'], $orderStatus);
        $_SESSION['success'] = $orderStatus === ORDER_STATUS_COMPLETED ? 'Đã đóng hỗ trợ và chuyển đơn sang Hoàn thành.' : 'Đã đóng hỗ trợ. Đơn giữ trạng thái Đã trả lời.';
        $this->redirect(url('support/tickets'));
    }

    /** Ghi chú nội bộ cho ticket (user không nhìn thấy) */
    public function addNote(): void
    {
        $this->requireSupport();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(url('support'));
            return;
        }
        $id = (int)($_GET['id'] ?? 0);
        $note = trim((string)($_POST['note'] ?? ''));
        if ($id <= 0 || $note === '') {
            $_SESSION['error'] = 'Vui lòng nhập nội dung ghi chú.';
            $this->redirect(url('support/ticket/' . $id));
            return;
        }
        $ticket = $this->ticketModel->getById($id);
        if (!$ticket || (int)$ticket['support_id'] !== (int)$this->user['id']) {
            $_SESSION['error'] = 'Bạn chỉ có thể ghi chú cho ticket đang do bạn xử lý.';
            $this->redirect(url('support/tickets'));
            return;
        }
        $this->messageModel->add($id, true, $this->user['id'], $note, true);
        $_SESSION['success'] = 'Đã thêm ghi chú nội bộ.';
        $this->redirect(url('support/ticket/' . $id));
    }

    /** Lưu mẫu trả lời nhanh (thêm mới hoặc cập nhật) */
    public function saveCannedReply(): void
    {
        $this->requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(url('support/canned-replies'));
            return;
        }
        $id = (int)($_POST['id'] ?? 0);
        $title = trim((string)($_POST['title'] ?? ''));
        $body = trim((string)($_POST['body'] ?? ''));
        $sortOrder = (int)($_POST['sort_order'] ?? 0);
        $isActive = isset($_POST['is_active']) ? 1 : 0;

        if ($title === '' || $body === '') {
            $_SESSION['error'] = 'Tiêu đề và nội dung mẫu không được để trống.';
            $this->redirect(url('support/canned-replies'));
            return;
        }

        if ($id > 0) {
            $this->cannedReplyModel->update($id, [
                'title' => $title,
                'body' => $body,
                'sort_order' => $sortOrder,
                'is_active' => $isActive,
            ]);
            $_SESSION['success'] = 'Đã cập nhật mẫu trả lời.';
        } else {
            $this->cannedReplyModel->insert([
                'title' => $title,
                'body' => $body,
                'sort_order' => $sortOrder,
                'is_active' => $isActive,
            ]);
            $_SESSION['success'] = 'Đã thêm mẫu trả lời mới.';
        }

        $this->redirect(url('support/canned-replies'));
    }

    /** Bật / tắt mẫu nhanh */
    public function toggleCannedReply(): void
    {
        $this->requireAdmin();
        $id = (int)($_GET['id'] ?? 0);
        if ($id <= 0) {
            $this->redirect(url('support/canned-replies'));
            return;
        }
        $item = $this->cannedReplyModel->findById($id);
        if (!$item) {
            $this->redirect(url('support/canned-replies'));
            return;
        }
        $newStatus = (int)($item['is_active'] ?? 1) === 1 ? 0 : 1;
        $this->cannedReplyModel->update($id, ['is_active' => $newStatus]);
        $_SESSION['success'] = $newStatus ? 'Đã bật mẫu trả lời.' : 'Đã tắt mẫu trả lời.';
        $this->redirect(url('support/canned-replies'));
    }

    /** Xóa mẫu nhanh */
    public function deleteCannedReply(): void
    {
        $this->requireAdmin();
        $id = (int)($_GET['id'] ?? 0);
        if ($id <= 0) {
            $this->redirect(url('support/canned-replies'));
            return;
        }
        $this->cannedReplyModel->delete($id);
        $_SESSION['success'] = 'Đã xóa mẫu trả lời.';
        $this->redirect(url('support/canned-replies'));
    }
}
