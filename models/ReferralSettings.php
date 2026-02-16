<?php

require_once ROOT_PATH . '/core/Model.php';

class ReferralSettings extends Model
{
    protected string $table = 'referral_settings';

    public function get(): ?array
    {
        $row = $this->findById(1);
        return $row ?: null;
    }

    public function save(array $data): bool
    {
        $enabled = !empty($data['enabled']) ? 1 : 0;
        $firstPercent = min(100, max(0, (float)($data['first_discount_percent'] ?? 10)));
        $bonusPercent = min(100, max(0, (float)($data['referrer_bonus_percent'] ?? 5)));

        $sql = "INSERT INTO {$this->table} (id, enabled, first_discount_percent, referrer_bonus_percent)
                VALUES (1, ?, ?, ?)
                ON DUPLICATE KEY UPDATE enabled = VALUES(enabled), first_discount_percent = VALUES(first_discount_percent), referrer_bonus_percent = VALUES(referrer_bonus_percent)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$enabled, $firstPercent, $bonusPercent]);
    }

    public function isEnabled(): bool
    {
        $row = $this->get();
        return $row && !empty($row['enabled']);
    }
}
