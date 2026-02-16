<?php
/**
 * TopupSettings Model - Cấu hình API nạp tiền
 */

require_once ROOT_PATH . '/core/Model.php';

class TopupSettings extends Model
{
    protected string $table = 'topup_settings';

    public function get(): ?array
    {
        $row = $this->findById(1);
        return $row ?: null;
    }

    public function save(array $data): bool
    {
        $exists = $this->get();
        $data = [
            'account_number' => trim($data['account_number'] ?? ''),
            'api_token' => trim($data['api_token'] ?? ''),
            'bank_code' => trim($data['bank_code'] ?? 'MB') ?: 'MB'
        ];
        if ($exists) {
            return $this->update(1, $data);
        }
        $this->insert(array_merge($data, ['id' => 1]));
        return true;
    }

    public function isConfigured(): bool
    {
        $s = $this->get();
        return $s && !empty($s['account_number']) && !empty($s['api_token']);
    }
}
