<?php
/**
 * TopupTransaction Model - Lịch sử nạp tiền qua API
 */

require_once ROOT_PATH . '/core/Model.php';

class TopupTransaction extends Model
{
    protected string $table = 'topup_transactions';

    public function existsByTransactionId(string $transactionId): bool
    {
        $sql = "SELECT 1 FROM {$this->table} WHERE transaction_id = ? LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$transactionId]);
        return (bool) $stmt->fetch();
    }

    public function add(int $userId, string $transactionId, float $amount, string $addInfo, string $description = ''): int
    {
        return $this->insert([
            'user_id' => $userId,
            'transaction_id' => $transactionId,
            'amount' => $amount,
            'add_info' => $addInfo,
            'description' => $description
        ]);
    }

    public function getByUser(int $userId, int $limit = 20): array
    {
        $sql = "SELECT * FROM {$this->table} WHERE user_id = ? ORDER BY created_at DESC LIMIT ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$userId, $limit]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAllForAdmin(int $limit = 2000): array
    {
        $sql = "SELECT t.*, u.username FROM {$this->table} t LEFT JOIN users u ON t.user_id = u.id ORDER BY t.created_at DESC LIMIT ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$limit]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function searchAll(string $keyword): array
    {
        $term = '%' . trim($keyword) . '%';
        $sql = "SELECT t.*, u.username FROM {$this->table} t LEFT JOIN users u ON t.user_id = u.id 
                WHERE t.transaction_id LIKE ? OR t.add_info LIKE ? 
                ORDER BY t.created_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$term, $term]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function countAll(): int
    {
        $sql = "SELECT COUNT(*) FROM {$this->table}";
        return (int) $this->db->query($sql)->fetchColumn();
    }
}
