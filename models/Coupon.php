<?php
/**
 * Coupon Model
 */

require_once ROOT_PATH . '/core/Model.php';

class Coupon extends Model
{
    protected string $table = 'coupons';

    /**
     * Lấy coupon còn hiệu lực theo mã (đã trim, không phân biệt hoa thường)
     */
    public function findActiveByCode(string $code): ?array
    {
        $now = date('Y-m-d H:i:s');
        $sql = "SELECT * FROM {$this->table}
                WHERE LOWER(coupon_code) = LOWER(?)
                  AND (start_time IS NULL OR start_time <= ?)
                  AND (end_time IS NULL OR end_time >= ?)
                  AND (use_limit = 0 OR total_used < use_limit)
                LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([trim($code), $now, $now]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    /**
     * Tăng bộ đếm total_used sau khi áp dụng coupon thành công
     */
    public function incrementUsage(int $id): void
    {
        $sql = "UPDATE {$this->table} SET total_used = total_used + 1 WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
    }
}

