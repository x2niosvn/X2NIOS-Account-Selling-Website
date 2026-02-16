<?php
/**
 * LoginHistory Model - Lịch sử đăng nhập
 */

require_once ROOT_PATH . '/core/Model.php';

class LoginHistory extends Model
{
    protected string $table = 'login_history';

    public function log(int $userId): void
    {
        $this->insert([
            'user_id' => $userId,
            'ip' => $_SERVER['REMOTE_ADDR'] ?? null,
            'user_agent' => substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 255)
        ]);
        $this->pruneOldLogs($userId, 5);
    }

    public function pruneOldLogs(int $userId, int $keep = 5): void
    {
        $sql = "DELETE FROM {$this->table} WHERE user_id = ? AND id NOT IN (
            SELECT id FROM (SELECT id FROM {$this->table} WHERE user_id = ? ORDER BY login_time DESC LIMIT ?
        ) t)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$userId, $userId, $keep]);
    }

    public function getRecentByUser(int $userId, int $limit = 5): array
    {
        $sql = "SELECT * FROM {$this->table} WHERE user_id = ? ORDER BY login_time DESC LIMIT ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$userId, $limit]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
