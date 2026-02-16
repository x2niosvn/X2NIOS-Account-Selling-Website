<?php
/**
 * TicketMessage Model - Tin nhắn trong ticket (thread chat)
 */

require_once ROOT_PATH . '/core/Model.php';

class TicketMessage extends Model
{
    protected string $table = 'ticket_messages';

    public function add(int $ticketId, bool $isSupport, int $senderId, string $body): int
    {
        return $this->insert([
            'ticket_id' => $ticketId,
            'is_support' => $isSupport ? 1 : 0,
            'sender_id' => $senderId,
            'body' => $body
        ]);
    }

    /** Lấy toàn bộ tin nhắn trong ticket, có tên người gửi */
    public function getByTicketId(int $ticketId): array
    {
        $sql = "SELECT m.*, u.username as sender_username, u.name as sender_name
                FROM {$this->table} m
                JOIN users u ON m.sender_id = u.id
                WHERE m.ticket_id = ?
                ORDER BY m.created_at ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$ticketId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
