<?php
/**
 * CronController - Các tác vụ định kỳ (không cần đăng nhập)
 */

require_once ROOT_PATH . '/core/Controller.php';
require_once ROOT_PATH . '/models/TopupSettings.php';
require_once ROOT_PATH . '/models/TopupPending.php';
require_once ROOT_PATH . '/models/TopupTransaction.php';
require_once ROOT_PATH . '/models/User.php';
require_once ROOT_PATH . '/models/SiteSettings.php';
require_once ROOT_PATH . '/models/ProductInfo.php';
require_once ROOT_PATH . '/models/Ticket.php';
require_once ROOT_PATH . '/models/TicketMessage.php';

class CronController extends Controller
{
    private TopupSettings $settingsModel;
    private TopupPending $pendingModel;
    private TopupTransaction $transactionModel;
    private User $userModel;
    private Ticket $ticketModel;
    private TicketMessage $ticketMessageModel;

    public function __construct()
    {
        parent::__construct();
        $this->settingsModel = new TopupSettings();
        $this->pendingModel = new TopupPending();
        $this->transactionModel = new TopupTransaction();
        $this->userModel = new User();
        $this->ticketModel = new Ticket();
        $this->ticketMessageModel = new TicketMessage();
    }

    /**
     * Cron nạp tiền - kiểm tra API và cộng tiền
     * URL: /cron/topup?key=xxx
     */
    public function topup(): void
    {
        $key = $_GET['key'] ?? '';
        $siteSettings = (new \SiteSettings())->get();
        $expectedKey = $siteSettings['cron_topup_secret'] ?? '';
        if ($expectedKey === '') $expectedKey = (defined('CRON_TOPUP_SECRET') ? CRON_TOPUP_SECRET : '');
        if ($key === '' || $key !== $expectedKey) {
            http_response_code(403);
            echo json_encode(['status' => 'error', 'msg' => 'Invalid key']);
            return;
        }

        $this->pendingModel->cleanupExpired();

        $settings = $this->settingsModel->get();
        if (!$settings || empty($settings['account_number']) || empty($settings['api_token'])) {
            echo json_encode(['status' => 'error', 'msg' => 'Chưa cấu hình API']);
            return;
        }

        $url = 'https://api.sieuthicode.net/historyapimbbankv2/' . rawurlencode($settings['api_token']);

        $response = @file_get_contents($url);
        if ($response === false) {
            echo json_encode(['status' => 'error', 'msg' => 'Không thể gọi API']);
            return;
        }

        if (!empty($_GET['raw'])) {
            header('Content-Type: application/json; charset=utf-8');
            echo $response;
            return;
        }

        $data = json_decode($response, true);
        if (!$data || ($data['status'] ?? '') !== 'success' || empty($data['transactions'])) {
            echo json_encode(['status' => 'ok', 'msg' => 'Không có giao dịch mới', 'processed' => 0]);
            return;
        }

        $transactions = $data['transactions'] ?? [];

        $processed = 0;
        $errors = [];

        foreach ($transactions as $tx) {
            $type = $tx['type'] ?? '';
            if ($type !== 'IN') continue;

            $transactionId = $tx['transactionID'] ?? '';
            if (empty($transactionId)) continue;

            if ($this->transactionModel->existsByTransactionId($transactionId)) continue;

            $amount = (float) ($tx['amount'] ?? 0);
            if ($amount <= 0) continue;

            $description = (string) ($tx['description'] ?? '');

            $pending = $this->findMatchingPending($description);
            if (!$pending) continue;

            try {
                $this->db->beginTransaction();
                $this->userModel->updateBalance($pending['user_id'], $amount);
                $this->transactionModel->add(
                    $pending['user_id'],
                    $transactionId,
                    $amount,
                    $pending['add_info'],
                    $description
                );
                $this->pendingModel->deleteByAddInfo($pending['add_info']);
                $this->db->commit();
                $processed++;
            } catch (Exception $e) {
                $this->db->rollBack();
                $errors[] = $e->getMessage();
            }
        }

        echo json_encode([
            'status' => 'ok',
            'msg' => "Đã xử lý {$processed} giao dịch",
            'processed' => $processed,
            'errors' => $errors
        ]);
    }

    /**
     * Tìm pending có add_info xuất hiện trong description
     */
    private function findMatchingPending(string $description): ?array
    {
        $pendings = $this->pendingModel->findAllActive();
        foreach ($pendings as $p) {
            $addInfo = $p['add_info'] ?? '';
            if (!empty($addInfo) && stripos($description, $addInfo) !== false) {
                return $p;
            }
        }
        return null;
    }

    /**
     * Cron kiểm tra hàng sắp hết -> gửi Discord webhook nếu có.
     * URL: /cron/check-stock?token=xxx  (token lấy từ Admin -> Cài đặt web -> Cảnh báo hết hàng)
     */
    public function checkStock(): void
    {
        header('Content-Type: application/json; charset=utf-8');
        $token = trim($_GET['token'] ?? '');
        $siteSettings = (new SiteSettings())->get();
        $expectedToken = $siteSettings['cron_stock_token'] ?? '';
        if ($expectedToken === '' || $token !== $expectedToken) {
            http_response_code(403);
            echo json_encode(['status' => 'error', 'msg' => 'Invalid token']);
            return;
        }
        $threshold = (int) ($siteSettings['low_stock_threshold'] ?? 2);
        $threshold = max(1, min(100, $threshold));
        $webhookUrl = trim($siteSettings['discord_webhook_url'] ?? '');
        $infoModel = new ProductInfo();
        $lowStock = $infoModel->getLowStockProducts($threshold);
        if (empty($lowStock)) {
            echo json_encode(['status' => 'ok', 'msg' => 'Không có sản phẩm nào sắp hết hàng', 'count' => 0]);
            return;
        }
        $count = count($lowStock);
        if ($webhookUrl !== '' && strpos($webhookUrl, 'http') === 0) {
            $fields = [];
            foreach (array_slice($lowStock, 0, 25) as $i => $row) {
                $name = mb_substr($row['product_name'], 0, 256);
                $fields[] = [
                    'name' => ($i + 1) . '. ' . $name,
                    'value' => 'Còn **' . (int)$row['available_count'] . '** tin',
                    'inline' => false,
                ];
            }
            $embed = [
                'title' => '⚠️ Cảnh báo sắp hết hàng',
                'description' => "Có **{$count}** sản phẩm có số lượng còn ≤ **{$threshold}** tin. Vui lòng bổ sung hàng.",
                'color' => 16105547, // #F59E0B (amber)
                'fields' => $fields,
                'footer' => [
                    'text' => 'Cron kiểm tra kho • ' . date('d/m/Y H:i'),
                ],
            ];
            if ($count > 25) {
                $embed['description'] .= "\n_(Hiển thị 25/{$count} sản phẩm)_";
            }
            $payload = json_encode(['embeds' => [$embed]]);
            $ctx = stream_context_create([
                'http' => [
                    'method' => 'POST',
                    'header' => 'Content-Type: application/json',
                    'content' => $payload,
                    'timeout' => 10,
                ]
            ]);
            @file_get_contents($webhookUrl, false, $ctx);
        }
        echo json_encode(['status' => 'ok', 'msg' => "Có {$count} sản phẩm sắp hết hàng", 'count' => $count, 'discord_sent' => $webhookUrl !== '']);
    }

    /**
     * Cron xử lý ticket hỗ trợ:
     * - Tự động đóng ticket ở trạng thái ĐÃ TRẢ LỜI nếu user không phản hồi sau X ngày.
     * URL: /cron/support-tickets?token=xxx (token lấy trong Admin -> Cài đặt Cron)
     */
    public function supportTickets(): void
    {
        header('Content-Type: application/json; charset=utf-8');
        $token = trim($_GET['token'] ?? '');
        $siteSettings = (new SiteSettings())->get();
        $expectedToken = $siteSettings['cron_support_token'] ?? '';
        if ($expectedToken === '' || $token !== $expectedToken) {
            http_response_code(403);
            echo json_encode(['status' => 'error', 'msg' => 'Invalid token']);
            return;
        }

        $days = (int)($siteSettings['ticket_auto_close_days'] ?? 1);
        if ($days < 1) $days = 1;
        if ($days > 30) $days = 30;
        $cutoff = new DateTimeImmutable("-{$days} days");

        // Lấy danh sách ticket đang ở trạng thái ĐÃ TRẢ LỜI
        $sql = "SELECT id, support_id FROM tickets WHERE status = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([TICKET_REPLIED]);
        $tickets = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $closed = 0;
        foreach ($tickets as $t) {
            $ticketId = (int)$t['id'];
            if ($ticketId <= 0) continue;

            // Lấy toàn bộ tin nhắn trong ticket
            $messages = $this->ticketMessageModel->getByTicketId($ticketId);
            if (empty($messages)) continue;

            // Tìm tin nhắn cuối cùng không phải ghi chú nội bộ
            $last = null;
            foreach ($messages as $msg) {
                if ((int)($msg['is_internal'] ?? 0) === 1) continue;
                $last = $msg;
            }
            if (!$last) continue;

            $lastTimeStr = $last['created_at'] ?? null;
            if (!$lastTimeStr) continue;
            $lastTime = new DateTimeImmutable($lastTimeStr);

            // Chỉ auto close nếu tin cuối cùng là của support và quá cutoff
            $isSupport = (int)($last['is_support'] ?? 0) === 1;
            if (!$isSupport) continue;
            if ($lastTime > $cutoff) continue;

            // Ghi log vào ticket_messages (ghi chú nội bộ)
            $supportId = (int)($t['support_id'] ?? 0) ?: (int)($last['sender_id'] ?? 0) ?: 1;
            $body = "Hệ thống tự động đóng ticket do sau {$days} ngày kể từ khi support trả lời không nhận được phản hồi từ user.";
            $this->ticketMessageModel->add($ticketId, true, $supportId, $body, true);

            // Đóng ticket
            $this->ticketModel->close($ticketId);
            $closed++;
        }

        echo json_encode([
            'status' => 'ok',
            'msg' => "Đã auto đóng {$closed} ticket",
            'closed' => $closed,
            'days' => $days,
        ]);
    }

    /**
     * Cron thông báo support (dành cho các job tương lai).
     * Hiện tại chỉ check token và phản hồi OK để bạn cấu hình crontab sẵn.
     * URL: /cron/support-notify?token=xxx
     */
    public function supportNotify(): void
    {
        header('Content-Type: application/json; charset=utf-8');
        $token = trim($_GET['token'] ?? '');
        $siteSettings = (new SiteSettings())->get();
        $expectedToken = $siteSettings['cron_support_notify_token'] ?? '';
        if ($expectedToken === '' || $token !== $expectedToken) {
            http_response_code(403);
            echo json_encode(['status' => 'error', 'msg' => 'Invalid token']);
            return;
        }
        echo json_encode(['status' => 'ok', 'msg' => 'Cron thông báo support hiện chưa có nội dung xử lý (placeholder).']);
    }
}
