<?php

require_once ROOT_PATH . '/core/Model.php';

class ReferralLog extends Model
{
    protected string $table = 'referral_log';

    public function add(int $referrerId, int $referredUserId, int $orderId, float $amount): void
    {
        $this->insert([
            'referrer_id' => $referrerId,
            'referred_user_id' => $referredUserId,
            'order_id' => $orderId,
            'amount' => $amount,
        ]);
    }

    public function getByReferrer(int $referrerId, int $limit = 20): array
    {
        $sql = "SELECT r.*, u.username as referred_username 
                FROM {$this->table} r 
                JOIN users u ON u.id = r.referred_user_id 
                WHERE r.referrer_id = ? 
                ORDER BY r.created_at DESC 
                LIMIT ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$referrerId, $limit]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getTotalEarnedByReferrer(int $referrerId): float
    {
        $sql = "SELECT COALESCE(SUM(amount), 0) FROM {$this->table} WHERE referrer_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$referrerId]);
        return (float) $stmt->fetchColumn();
    }

    public function countReferredUsers(int $referrerId): int
    {
        $sql = "SELECT COUNT(DISTINCT referred_user_id) FROM {$this->table} WHERE referrer_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$referrerId]);
        return (int) $stmt->fetchColumn();
    }
}
