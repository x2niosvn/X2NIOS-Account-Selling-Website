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

class CronController extends Controller
{
    private TopupSettings $settingsModel;
    private TopupPending $pendingModel;
    private TopupTransaction $transactionModel;
    private User $userModel;

    public function __construct()
    {
        parent::__construct();
        $this->settingsModel = new TopupSettings();
        $this->pendingModel = new TopupPending();
        $this->transactionModel = new TopupTransaction();
        $this->userModel = new User();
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
}
