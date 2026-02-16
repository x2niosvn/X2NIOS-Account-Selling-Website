<?php
/**
 * SmtpAccount Model - Danh sách tài khoản SMTP xoay vòng
 */

require_once ROOT_PATH . '/core/Model.php';

class SmtpAccount extends Model
{
    protected string $table = 'smtp_accounts';

    public function resetDailyIfNeeded(): void
    {
        $sql = "UPDATE {$this->table}
                SET daily_sent = 0, last_sent_date = CURDATE()
                WHERE last_sent_date IS NULL OR last_sent_date < CURDATE()";
        $this->db->exec($sql);
    }

    /**
     * Lấy 1 tài khoản còn slot gửi (daily_sent < $limit), ưu tiên tài khoản gửi ít trước.
     */
    public function getAvailableAccount(int $dailyLimit = 290): ?array
    {
        $this->resetDailyIfNeeded();
        $sql = "SELECT * FROM {$this->table}
                WHERE active = 1 AND daily_sent < ?
                ORDER BY daily_sent ASC, id ASC
                LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$dailyLimit]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public function incrementDailySent(int $id): void
    {
        $sql = "UPDATE {$this->table}
                SET daily_sent = daily_sent + 1, last_sent_date = CURDATE()
                WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
    }

    /**
     * Ghi đè danh sách tài khoản từ input (xóa cũ, thêm mới).
     * Mỗi phần tử $rows[] = ['username' => .., 'password' => .., 'from_email' => .., 'from_name' => ..]
     */
    public function replaceAccounts(array $rows): void
    {
        $this->db->exec("DELETE FROM {$this->table}");
        if (empty($rows)) {
            return;
        }
        foreach ($rows as $row) {
            $this->insert([
                'username' => trim($row['username'] ?? ''),
                'password' => trim($row['password'] ?? ''),
                'from_email' => trim($row['from_email'] ?? ''),
                'from_name' => trim($row['from_name'] ?? ''),
                'daily_sent' => 0,
                'last_sent_date' => null,
                'active' => 1,
            ]);
        }
    }

    /**
     * Lấy tất cả tài khoản kèm thống kê hôm nay (đã reset).
     */
    public function getAllWithTodayStats(): array
    {
        $this->resetDailyIfNeeded();
        $sql = "SELECT * FROM {$this->table} ORDER BY id ASC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}

