<?php

require_once ROOT_PATH . '/core/Model.php';

class CaptchaSettings extends Model
{
    protected string $table = 'captcha_settings';

    public function get(): ?array
    {
        $sql = "SELECT * FROM {$this->table} WHERE id = 1 LIMIT 1";
        $stmt = $this->db->query($sql);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public function save(array $data): void
    {
        $provider = $data['provider'] ?? 'none';
        $googleSite = trim($data['google_site_key'] ?? '');
        $googleSecret = trim($data['google_secret_key'] ?? '');
        $cfSite = trim($data['cf_site_key'] ?? '');
        $cfSecret = trim($data['cf_secret_key'] ?? '');
        $enableLogin = !empty($data['enable_login']) ? 1 : 0;
        $enableRegister = !empty($data['enable_register']) ? 1 : 0;
        $enableBuy = !empty($data['enable_buy']) ? 1 : 0;

        $sql = "INSERT INTO {$this->table} (id, provider, google_site_key, google_secret_key, cf_site_key, cf_secret_key, enable_login, enable_register, enable_buy)
                VALUES (1, :provider, :google_site_key, :google_secret_key, :cf_site_key, :cf_secret_key, :enable_login, :enable_register, :enable_buy)
                ON DUPLICATE KEY UPDATE
                  provider = VALUES(provider),
                  google_site_key = VALUES(google_site_key),
                  google_secret_key = VALUES(google_secret_key),
                  cf_site_key = VALUES(cf_site_key),
                  cf_secret_key = VALUES(cf_secret_key),
                  enable_login = VALUES(enable_login),
                  enable_register = VALUES(enable_register),
                  enable_buy = VALUES(enable_buy)";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':provider' => $provider,
            ':google_site_key' => $googleSite,
            ':google_secret_key' => $googleSecret,
            ':cf_site_key' => $cfSite,
            ':cf_secret_key' => $cfSecret,
            ':enable_login' => $enableLogin,
            ':enable_register' => $enableRegister,
            ':enable_buy' => $enableBuy,
        ]);
    }
}

