<?php
/**
 * TicketCannedReply Model - Mẫu trả lời nhanh cho support
 */

require_once ROOT_PATH . '/core/Model.php';

class TicketCannedReply extends Model
{
    protected string $table = 'ticket_canned_replies';

    /**
     * Lấy toàn bộ mẫu trả lời đang bật, sắp xếp theo sort_order, id
     *
     * @return array<int, array<string, mixed>>
     */
    public function getActive(): array
    {
        $sql = "SELECT * FROM {$this->table} WHERE is_active = 1 ORDER BY sort_order ASC, id ASC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Lấy tất cả mẫu (kể cả tắt), dùng cho trang quản lý
     *
     * @return array<int, array<string, mixed>>
     */
    public function getAll(): array
    {
        $sql = "SELECT * FROM {$this->table} ORDER BY is_active DESC, sort_order ASC, id ASC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}

