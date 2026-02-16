<?php
/**
 * TopupPending Model - Mã chờ nạp tiền
 */

require_once ROOT_PATH . '/core/Model.php';

class TopupPending extends Model
{
    protected string $table = 'topup_pending';

    public function create(int $userId, string $addInfo, int $expireHours = 1): int
    {
        $expiresAt = date('Y-m-d H:i:s', strtotime("+{$expireHours} hours"));
        return $this->insert([
            'user_id' => $userId,
            'add_info' => $addInfo,
            'expires_at' => $expiresAt
        ]);
    }

    public function findByAddInfo(string $addInfo): ?array
    {
        $sql = "SELECT * FROM {$this->table} WHERE add_info = ? AND expires_at > NOW()";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$addInfo]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public function deleteByAddInfo(string $addInfo): bool
    {
        $sql = "DELETE FROM {$this->table} WHERE add_info = ?";
        return $this->db->prepare($sql)->execute([$addInfo]);
    }

    public function cleanupExpired(): int
    {
        $sql = "DELETE FROM {$this->table} WHERE expires_at <= NOW()";
        return $this->db->exec($sql);
    }

    public function findAllActive(): array
    {
        $sql = "SELECT * FROM {$this->table} WHERE expires_at > NOW()";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getByUser(int $userId): array
    {
        $sql = "SELECT * FROM {$this->table} WHERE user_id = ? AND expires_at > NOW() ORDER BY created_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function countByUser(int $userId): int
    {
        $sql = "SELECT COUNT(*) FROM {$this->table} WHERE user_id = ? AND expires_at > NOW()";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$userId]);
        return (int) $stmt->fetchColumn();
    }

    public function deleteAllByUser(int $userId): bool
    {
        $sql = "DELETE FROM {$this->table} WHERE user_id = ?";
        return $this->db->prepare($sql)->execute([$userId]);
    }

    public function deleteOldestByUser(int $userId): bool
    {
        $sql = "DELETE FROM {$this->table} WHERE id = (SELECT id FROM (SELECT id FROM {$this->table} WHERE user_id = ? AND expires_at > NOW() ORDER BY created_at ASC LIMIT 1) t)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$userId]);
    }

    public function deleteById(int $id): bool
    {
        $sql = "DELETE FROM {$this->table} WHERE id = ?";
        return $this->db->prepare($sql)->execute([$id]);
    }

    public static function generateAddInfo(): string
    {
        $chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        $len = 8;
        $code = '';
        for ($i = 0; $i < $len; $i++) {
            $code .= $chars[random_int(0, strlen($chars) - 1)];
        }
        return $code;
    }
}
