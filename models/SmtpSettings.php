<?php
/**
 * SmtpSettings Model - Cấu hình SMTP gửi mail
 */

require_once ROOT_PATH . '/core/Model.php';

class SmtpSettings extends Model
{
    protected string $table = 'smtp_settings';

    public function get(): ?array
    {
        $row = $this->findById(1);
        return $row ?: null;
    }

    public function save(array $data): bool
    {
        $defaults = [
            'host'        => '',
            'port'        => 587,
            'username'    => '',
            'password'    => '',
            'encryption'  => 'tls', // none|ssl|tls
            'from_email'  => '',
            'from_name'   => '',
            'auth'        => 1,
        ];

        $data = array_merge($defaults, $data);

        $clean = [
            'host'       => trim($data['host'] ?? ''),
            'port'       => (int) ($data['port'] ?? 587),
            'username'   => trim($data['username'] ?? ''),
            'password'   => trim($data['password'] ?? ''),
            'encryption' => in_array($data['encryption'], ['none', 'ssl', 'tls'], true) ? $data['encryption'] : 'tls',
            'from_email' => trim($data['from_email'] ?? ''),
            'from_name'  => trim($data['from_name'] ?? ''),
            'auth'       => !empty($data['auth']) ? 1 : 0,
        ];

        $exists = $this->get();
        if ($exists) {
            return $this->update(1, $clean);
        }

        $this->insert(array_merge($clean, ['id' => 1]));
        return true;
    }
}

