<?php
/**
 * TicketController - User: báo lỗi sản phẩm, xem ticket của mình
 */

require_once ROOT_PATH . '/core/Controller.php';
require_once ROOT_PATH . '/models/Ticket.php';
require_once ROOT_PATH . '/models/Order.php';
require_once ROOT_PATH . '/models/TicketMessage.php';

class TicketController extends Controller
{
    private Ticket $ticketModel;
    private Order $orderModel;
    private TicketMessage $messageModel;

    private const TICKET_ORDER_DAYS = 30;

    public function __construct()
    {
        parent::__construct();
        $this->ticketModel = new Ticket();
        $this->orderModel = new Order();
        $this->messageModel = new TicketMessage();
    }

    public function index(): void
    {
        $this->requireLogin();
        $tickets = $this->ticketModel->getByUser($this->user['id']);
        $this->view('ticket.index', [
            'tickets' => $tickets,
            'user' => $this->user
        ]);
    }

    public function createForm(): void
    {
        $this->requireLogin();
        $orderId = (int)($_GET['order_id'] ?? 0);
        if ($orderId <= 0) {
            $_SESSION['error'] = 'Đơn hàng không hợp lệ.';
            $this->redirect(url('orders'));
            return;
        }
        if (!$this->orderModel->isOrderWithinDays($orderId, $this->user['id'], self::TICKET_ORDER_DAYS)) {
            $_SESSION['error'] = 'Chỉ được báo lỗi đơn hàng trong ' . self::TICKET_ORDER_DAYS . ' ngày kể từ khi mua.';
            $this->redirect(url('orders'));
            return;
        }
        if ($this->ticketModel->hasOpenTicketForOrder($orderId)) {
            $_SESSION['error'] = 'Đơn hàng này đã có yêu cầu hỗ trợ đang xử lý.';
            $this->redirect(url('tickets'));
            return;
        }
        $order = $this->orderModel->getById($orderId);
        if (!$order || (int)$order['user_id'] !== (int)$this->user['id']) {
            $_SESSION['error'] = 'Không tìm thấy đơn hàng.';
            $this->redirect(url('orders'));
            return;
        }
        $orderWithName = $this->orderModel->getByIdWithDetails($orderId);
        $this->view('ticket.create', [
            'order' => $orderWithName ?: $order,
            'orderId' => $orderId,
            'user' => $this->user
        ]);
    }

    public function create(): void
    {
        $this->requireLogin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(url('orders'));
            return;
        }
        $orderId = (int)($_POST['order_id'] ?? 0);
        $message = trim((string)($_POST['message'] ?? ''));
        $priority = (int)($_POST['priority'] ?? 1);
        if (!in_array($priority, [1, 2, 3], true)) {
            $priority = 1;
        }
        $category = trim((string)($_POST['category'] ?? ''));
        if ($category === '') {
            $category = null;
        }
        if ($orderId <= 0 || $message === '') {
            $_SESSION['error'] = 'Vui lòng chọn đơn hàng và nhập nội dung báo lỗi.';
            $this->redirect(url('ticket/create?order_id=' . $orderId));
            return;
        }
        if (!$this->orderModel->isOrderWithinDays($orderId, $this->user['id'], self::TICKET_ORDER_DAYS)) {
            $_SESSION['error'] = 'Chỉ được báo lỗi đơn hàng trong ' . self::TICKET_ORDER_DAYS . ' ngày.';
            $this->redirect(url('orders'));
            return;
        }
        if ($this->ticketModel->hasOpenTicketForOrder($orderId)) {
            $_SESSION['error'] = 'Đơn hàng này đã có yêu cầu hỗ trợ.';
            $this->redirect(url('tickets'));
            return;
        }
        $order = $this->orderModel->getById($orderId);
        if (!$order || (int)$order['user_id'] !== (int)$this->user['id']) {
            $_SESSION['error'] = 'Không tìm thấy đơn hàng.';
            $this->redirect(url('orders'));
            return;
        }
        $this->ticketModel->create($orderId, $this->user['id'], $message, $priority, $category);
        $_SESSION['success'] = 'Đã gửi báo lỗi. Support sẽ liên hệ bạn sớm.';
        $this->redirect(url('tickets'));
    }

    public function detail(): void
    {
        $this->requireLogin();
        $id = (int)($_GET['id'] ?? 0);
        if ($id <= 0) {
            $this->redirect(url('tickets'));
            return;
        }
        $ticket = $this->ticketModel->getByIdForUser($id, $this->user['id']);
        if (!$ticket) {
            $_SESSION['error'] = 'Không tìm thấy yêu cầu hỗ trợ.';
            $this->redirect(url('tickets'));
            return;
        }
        try {
            $messages = $this->messageModel->getByTicketIdForUser($id);
        } catch (Throwable $e) {
            $messages = [];
        }
        if (empty($messages)) {
            $messages = [['is_support' => 0, 'sender_username' => $this->user['username'], 'sender_name' => '', 'body' => $ticket['message'] ?? '', 'created_at' => $ticket['created_at'] ?? null]];
            if (!empty($ticket['reply_message'])) {
                $messages[] = ['is_support' => 1, 'sender_username' => $ticket['support_username'] ?? 'Support', 'sender_name' => '', 'body' => $ticket['reply_message'], 'created_at' => $ticket['replied_at'] ?? null];
            }
        }
        $canReply = $this->ticketModel->canUserReply($id, $this->user['id']);
        $this->view('ticket.detail', [
            'ticket' => $ticket,
            'messages' => $messages,
            'canReply' => $canReply,
            'user' => $this->user
        ]);
    }

    /** User gửi tin nhắn (trả lời) – chỉ khi ticket chưa đóng */
    public function reply(): void
    {
        $this->requireLogin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(url('tickets'));
            return;
        }
        $id = (int)($_GET['id'] ?? $_POST['ticket_id'] ?? 0);
        $body = trim((string)($_POST['message'] ?? ''));
        if ($id <= 0 || $body === '') {
            $_SESSION['error'] = 'Nội dung không được để trống.';
            $this->redirect($id > 0 ? url('ticket/' . $id) : url('tickets'));
            return;
        }
        if (!$this->ticketModel->canUserReply($id, $this->user['id'])) {
            $_SESSION['error'] = 'Bạn không thể trả lời ticket này hoặc ticket đã đóng.';
            $this->redirect(url('ticket/' . $id));
            return;
        }
        $this->messageModel->add($id, false, $this->user['id'], $body);
        // Sau khi user trả lời lại, đưa ticket về trạng thái chờ hỗ trợ
        $this->ticketModel->markWaitingForSupport($id);
        $_SESSION['success'] = 'Đã gửi tin nhắn.';
        $this->redirect(url('ticket/' . $id));
    }

    /** User chủ ticket được phép tự đóng ticket của mình */
    public function close(): void
    {
        $this->requireLogin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(url('tickets'));
            return;
        }
        $id = (int)($_GET['id'] ?? 0);
        if ($id <= 0) {
            $_SESSION['error'] = 'Ticket không hợp lệ.';
            $this->redirect(url('tickets'));
            return;
        }
        $ticket = $this->ticketModel->getByIdForUser($id, $this->user['id']);
        if (!$ticket) {
            $_SESSION['error'] = 'Bạn không có quyền đóng ticket này.';
            $this->redirect(url('tickets'));
            return;
        }
        if ((int)$ticket['status'] === TICKET_CLOSED) {
            $_SESSION['error'] = 'Ticket này đã được đóng trước đó.';
            $this->redirect(url('ticket/' . $id));
            return;
        }
        $this->ticketModel->close($id);
        $_SESSION['success'] = 'Đã đóng ticket. Nếu cần hỗ trợ thêm bạn hãy tạo yêu cầu mới.';
        $this->redirect(url('tickets'));
    }
}
