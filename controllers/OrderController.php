<?php
/**
 * OrderController - Lịch sử mua hàng
 */

require_once ROOT_PATH . '/core/Controller.php';
require_once ROOT_PATH . '/models/Order.php';
require_once ROOT_PATH . '/models/ProductReview.php';
require_once ROOT_PATH . '/models/Ticket.php';

class OrderController extends Controller
{
    private Order $orderModel;
    private ProductReview $reviewModel;
    private Ticket $ticketModel;

    public function __construct()
    {
        parent::__construct();
        $this->orderModel = new Order();
        $this->reviewModel = new ProductReview();
        $this->ticketModel = new Ticket();
    }

    private const TICKET_ORDER_DAYS = 30;

    public function history(): void
    {
        $this->requireLogin();

        $orders = $this->orderModel->getByUser($this->user['id']);

        $cutoff = date('Y-m-d H:i:s', strtotime('-' . ProductReview::REVIEW_DAYS . ' days'));
        $productIdsInWindow = [];
        foreach ($orders as $o) {
            if (($o['create_time'] ?? '') >= $cutoff) {
                $productIdsInWindow[(int)$o['product_id']] = true;
            }
        }
        $productIdsInWindow = array_keys($productIdsInWindow);
        $reviewedIds = $this->reviewModel->getReviewedProductIdsByUser($this->user['id'], $productIdsInWindow);
        $reviewedIds = array_flip($reviewedIds);
        $reviewableProductIds = [];
        foreach ($productIdsInWindow as $pid) {
            if (!isset($reviewedIds[$pid])) {
                $reviewableProductIds[$pid] = true;
            }
        }

        $canReportOrderIds = [];
        foreach ($orders as $o) {
            $orderId = (int)$o['id'];
            if ($this->orderModel->isOrderWithinDays($orderId, $this->user['id'], self::TICKET_ORDER_DAYS)
                && !$this->ticketModel->hasOpenTicketForOrder($orderId)) {
                $canReportOrderIds[$orderId] = true;
            }
        }

        $this->view('order.history', [
            'orders' => $orders,
            'reviewableProductIds' => $reviewableProductIds,
            'reviewDays' => ProductReview::REVIEW_DAYS,
            'canReportOrderIds' => $canReportOrderIds,
            'ticketOrderDays' => self::TICKET_ORDER_DAYS,
            'user' => $this->user
        ]);
    }
}
