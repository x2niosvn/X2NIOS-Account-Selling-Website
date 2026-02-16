<?php
/**
 * SupportController - Khu vực Support: xem và xử lý báo lỗi (ticket)
 */

require_once ROOT_PATH . '/core/Controller.php';
require_once ROOT_PATH . '/models/Ticket.php';
require_once ROOT_PATH . '/models/Order.php';
require_once ROOT_PATH . '/models/User.php';
require_once ROOT_PATH . '/models/TicketMessage.php';

class SupportController extends Controller
{
    private Ticket $ticketModel;
    private Order $orderModel;
    private User $userModel;
    private TicketMessage $messageModel;
    private int $openTicketCount = 0;

    public function __construct()
    {
        parent::__construct();
        $this->ticketModel = new Ticket();
        $this->orderModel = new Order();
        $this->userModel = new User();
        $this->messageModel = new TicketMessage();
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
        $recentTickets = $this->ticketModel->getForSupport(null, 15);
        $this->view('support.index', [
            'countOpen' => $countOpen,
            'countClaimed' => $countClaimed,
            'countReplied' => $countReplied,
            'countClosed' => $countClosed,
            'recentTickets' => $recentTickets,
            'user' => $this->user,
            'openTicketCount' => $this->openTicketCount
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
            'openTicketCount' => $this->openTicketCount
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
}
