<?php
/**
 * PasswordReset Model - Token đặt lại mật khẩu
 */

require_once ROOT_PATH . '/core/Model.php';

class PasswordReset extends Model
{
    protected string $table = 'password_resets';

    public function createToken(int $userId, string $email, string $token, string $expiresAt): void
    {
        // Xóa token cũ của user/email này
        $sql = "DELETE FROM {$this->table} WHERE user_id = ? OR email = ?";
        $this->db->prepare($sql)->execute([$userId, $email]);

        $this->insert([
            'user_id' => $userId,
            'email' => $email,
            'token' => $token,
            'expires_at' => $expiresAt,
        ]);
    }

    public function findValidByToken(string $token): ?array
    {
        $now = date('Y-m-d H:i:s');
        $sql = "SELECT * FROM {$this->table} WHERE token = ? AND expires_at >= ? LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$token, $now]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public function deleteById(int $id): void
    {
        $sql = "DELETE FROM {$this->table} WHERE id = ?";
        $this->db->prepare($sql)->execute([$id]);
    }
}

