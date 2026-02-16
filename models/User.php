<?php
/**
 * User Model
 */

require_once ROOT_PATH . '/core/Model.php';

class User extends Model
{
    protected string $table = 'users';

    public function findByUsername(string $username): ?array
    {
        $sql = "SELECT * FROM {$this->table} WHERE username = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$username]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public function findByEmail(string $email): ?array
    {
        $sql = "SELECT * FROM {$this->table} WHERE mail = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$email]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public function create(array $data): int
    {
        $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        $data['ip'] = $_SERVER['REMOTE_ADDR'] ?? null;
        if (empty($data['referral_code'])) {
            $data['referral_code'] = $this->generateReferralCode();
        }
        $allowed = ['name', 'username', 'mail', 'password', 'ip', 'referral_code', 'referred_by'];
        $data = array_intersect_key($data, array_flip($allowed));
        return $this->insert($data);
    }

    public function generateReferralCode(): string
    {
        $chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        do {
            $code = '';
            for ($i = 0; $i < 8; $i++) {
                $code .= $chars[random_int(0, strlen($chars) - 1)];
            }
        } while ($this->findByReferralCode($code));
        return $code;
    }

    public function findByReferralCode(string $code): ?array
    {
        $code = strtoupper(trim($code));
        if ($code === '') return null;
        $sql = "SELECT * FROM {$this->table} WHERE referral_code = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$code]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public function markReferralFirstDiscountUsed(int $userId): void
    {
        $this->update($userId, ['referral_first_discount_used' => 1]);
    }

    public function markReferrerBonusPaid(int $userId): void
    {
        $this->update($userId, ['referrer_bonus_paid' => 1]);
    }

    public function ensureReferralCode(int $userId): void
    {
        $user = $this->findById($userId);
        if (!$user || !empty($user['referral_code'])) return;
        $code = $this->generateReferralCode();
        $this->update($userId, ['referral_code' => $code]);
    }

    public function verifyPassword(string $password, string $hash): bool
    {
        return password_verify($password, $hash);
    }

    public function updateBalance(int $userId, float $amount): bool
    {
        $sql = "UPDATE {$this->table} SET balance = balance + ? WHERE id = ?";
        return $this->db->prepare($sql)->execute([$amount, $userId]);
    }

    public function getBalance(int $userId): float
    {
        $user = $this->findById($userId);
        return $user ? (float) $user['balance'] : 0;
    }

    public function getActiveUsers(): array
    {
        $sql = "SELECT * FROM {$this->table} WHERE status = ? ORDER BY id DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([STATUS_ACTIVE]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAllWithPagination(int $page = 1, int $perPage = 20): array
    {
        $offset = ($page - 1) * $perPage;
        $sql = "SELECT * FROM {$this->table} ORDER BY id DESC LIMIT ? OFFSET ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$perPage, $offset]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function countAll(): int
    {
        $sql = "SELECT COUNT(*) FROM {$this->table}";
        return (int) $this->db->query($sql)->fetchColumn();
    }

    public function countByStatus(int $status): int
    {
        $sql = "SELECT COUNT(*) FROM {$this->table} WHERE status = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$status]);
        return (int) $stmt->fetchColumn();
    }

    public function countNewToday(): int
    {
        $sql = "SELECT COUNT(*) FROM {$this->table} WHERE DATE(create_time) = CURDATE()";
        return (int) $this->db->query($sql)->fetchColumn();
    }

    public function updateProfile(int $userId, array $data): bool
    {
        $allowed = ['name', 'mail'];
        $update = array_intersect_key($data, array_flip($allowed));
        if (empty($update)) return false;
        return $this->update($userId, $update);
    }

    public function updatePassword(int $userId, string $newPassword): bool
    {
        return $this->update($userId, [
            'password' => password_hash($newPassword, PASSWORD_DEFAULT)
        ]);
    }

    public function validateProfileUpdate(array $data, int $excludeUserId = 0): array
    {
        $errors = [];
        if (empty(trim($data['name'] ?? ''))) {
            $errors[] = 'Họ tên không được để trống';
        }
        if (empty(trim($data['mail'] ?? ''))) {
            $errors[] = 'Email không được để trống';
        } elseif (!filter_var($data['mail'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Email không hợp lệ';
        } else {
            $stmt = $this->db->prepare("SELECT id FROM {$this->table} WHERE mail = ? AND id != ?");
            $stmt->execute([trim($data['mail']), $excludeUserId]);
            if ($stmt->fetch()) $errors[] = 'Email đã được sử dụng';
        }
        return $errors;
    }

    public function validateChangePassword(array $data, string $currentHash): array
    {
        $errors = [];
        if (empty($data['current_password'])) $errors[] = 'Vui lòng nhập mật khẩu hiện tại';
        elseif (!$this->verifyPassword($data['current_password'], $currentHash)) $errors[] = 'Mật khẩu hiện tại không đúng';
        if (strlen($data['new_password'] ?? '') < 6) $errors[] = 'Mật khẩu mới phải từ 6 ký tự';
        if (($data['new_password'] ?? '') !== ($data['confirm_password'] ?? '')) $errors[] = 'Mật khẩu xác nhận không khớp';
        return $errors;
    }

    public function validateRegister(array $data): array
    {
        $errors = $this->validateRequired($data, ['name', 'username', 'mail', 'password']);
        if (!empty($errors)) return $errors;

        if (strlen($data['username']) < 3) {
            $errors[] = 'Username phải từ 3 ký tự';
        }
        if (!filter_var($data['mail'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Email không hợp lệ';
        }
        if (strlen($data['password']) < 6) {
            $errors[] = 'Mật khẩu phải từ 6 ký tự';
        }
        if ($this->findByUsername($data['username'])) {
            $errors[] = 'Username đã tồn tại';
        }
        if ($this->findByEmail($data['mail'])) {
            $errors[] = 'Email đã tồn tại';
        }
        return $errors;
    }

    public function updateSecurity(int $userId, array $data): bool
    {
        $allowed = ['twofa_email_enabled'];
        $update = array_intersect_key($data, array_flip($allowed));
        if (empty($update)) return false;
        return $this->update($userId, $update);
    }
}
