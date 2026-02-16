<?php
/**
 * SupportNotificationSettings Model - Cài đặt thông báo cho từng support
 */

require_once ROOT_PATH . '/core/Model.php';

class SupportNotificationSettings extends Model
{
    protected string $table = 'support_notification_settings';

    public function getByUserId(int $userId): ?array
    {
        $sql = "SELECT s.*, u.username, u.mail
                FROM {$this->table} s
                JOIN users u ON s.user_id = u.id
                WHERE s.user_id = ? AND u.status = ?
                LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$userId, STATUS_ACTIVE]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public function saveForUser(int $userId, int $channel, ?string $discordWebhookUrl): bool
    {
        $existing = $this->getByUserId($userId);
        $data = [
            'user_id' => $userId,
            'channel' => $channel,
            'discord_webhook_url' => $discordWebhookUrl,
        ];
        if ($existing) {
            return $this->update((int)$existing['id'], $data);
        }
        return $this->insert($data) > 0;
    }

    /**
     * Lấy danh sách support có bật thông báo (dùng cho broadcast ticket mới / ticket chưa claim)
     *
     * @return array<int, array<string,mixed>>
     */
    public function getActiveSupportUsers(): array
    {
        $sql = "SELECT s.*, u.username, u.mail
                FROM {$this->table} s
                JOIN users u ON s.user_id = u.id
                WHERE s.channel > 0 AND u.role >= ? AND u.status = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([ROLE_SUPPORT, STATUS_ACTIVE]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}

