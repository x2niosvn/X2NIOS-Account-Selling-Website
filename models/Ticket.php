<?php
/**
 * Ticket Model - Báo lỗi sản phẩm (user tạo, support xử lý)
 */

require_once ROOT_PATH . '/core/Model.php';

class Ticket extends Model
{
    protected string $table = 'tickets';

    public function create(int $orderId, int $userId, string $message, int $priority = 1, ?string $category = null): int
    {
        if (!in_array($priority, [1, 2, 3], true)) {
            $priority = 1;
        }
        $id = $this->insert([
            'order_id' => $orderId,
            'user_id' => $userId,
            'message' => $message,
            'status' => TICKET_OPEN,
            'priority' => $priority,
            'category' => $category
        ]);
        if ($id && $this->tableExists('ticket_messages')) {
            $this->db->prepare("INSERT INTO ticket_messages (ticket_id, is_support, sender_id, body) VALUES (?, 0, ?, ?)")
                ->execute([$id, $userId, $message]);
        }
        return $id;
    }

    private function tableExists(string $table): bool
    {
        $stmt = $this->db->query("SHOW TABLES LIKE " . $this->db->quote($table));
        return $stmt->rowCount() > 0;
    }

    public function getById(int $id): ?array
    {
        return $this->findById($id);
    }

    /** Chi tiết ticket kèm order, user, support (cho support panel) */
    public function getByIdWithDetails(int $id): ?array
    {
        $sql = "SELECT t.*, o.product_id, o.product_info_id, o.price, o.content as order_content, o.status as order_status, o.create_time as order_time,
                p.name as product_name, pv.name as variant_name, pv.description_after_buy,
                u.username as user_username, u.mail as user_mail, u.name as user_name,
                su.username as support_username, su.name as support_name
                FROM {$this->table} t
                JOIN orders o ON t.order_id = o.id
                JOIN products p ON o.product_id = p.id
                JOIN users u ON t.user_id = u.id
                LEFT JOIN product_info pi ON o.product_info_id = pi.id
                LEFT JOIN product_variant pv ON pi.variant_id = pv.id
                LEFT JOIN users su ON t.support_id = su.id
                WHERE t.id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    /** Danh sách ticket của user */
    public function getByUser(int $userId, int $limit = 50): array
    {
        $sql = "SELECT t.*, o.id as order_id, p.name as product_name, o.create_time as order_time
                FROM {$this->table} t
                JOIN orders o ON t.order_id = o.id
                JOIN products p ON o.product_id = p.id
                WHERE t.user_id = ?
                ORDER BY t.updated_at DESC, t.id DESC
                LIMIT ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$userId, $limit]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /** Ticket theo id, kiểm tra thuộc user */
    public function getByIdForUser(int $id, int $userId): ?array
    {
        $sql = "SELECT t.*, o.product_id, o.content as order_content, o.status as order_status, o.create_time as order_time,
                p.name as product_name, pv.name as variant_name, pv.description_after_buy,
                su.username as support_username, su.name as support_name
                FROM {$this->table} t
                JOIN orders o ON t.order_id = o.id
                JOIN products p ON o.product_id = p.id
                LEFT JOIN product_info pi ON o.product_info_id = pi.id
                LEFT JOIN product_variant pv ON pi.variant_id = pv.id
                LEFT JOIN users su ON t.support_id = su.id
                WHERE t.id = ? AND t.user_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id, $userId]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    /** Danh sách ticket cho support (tất cả, có lọc status) */
    public function getForSupport(?int $status = null, int $limit = 200): array
    {
        $sql = "SELECT t.*, o.id as order_id, o.create_time as order_time, p.name as product_name,
                u.username as user_username, u.mail as user_mail,
                su.username as support_username
                FROM {$this->table} t
                JOIN orders o ON t.order_id = o.id
                JOIN products p ON o.product_id = p.id
                JOIN users u ON t.user_id = u.id
                LEFT JOIN users su ON t.support_id = su.id
                WHERE 1=1";
        $params = [];
        if ($status !== null) {
            $sql .= " AND t.status = ?";
            $params[] = $status;
        }
        $sql .= " ORDER BY (CASE WHEN t.status = 1 THEN 0 ELSE 1 END), t.updated_at DESC, t.id DESC LIMIT ?";
        $params[] = $limit;
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /** Đếm theo status (cho dashboard support) */
    public function countByStatus(int $status): int
    {
        $sql = "SELECT COUNT(*) FROM {$this->table} WHERE status = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$status]);
        return (int) $stmt->fetchColumn();
    }

    public function countOpen(): int
    {
        return $this->countByStatus(TICKET_OPEN);
    }

    /** Đếm số ticket đang mở theo mức độ ưu tiên */
    public function countOpenByPriority(int $priority): int
    {
        if (!in_array($priority, [1, 2, 3], true)) {
            return 0;
        }
        $sql = "SELECT COUNT(*) FROM {$this->table} WHERE status = ? AND priority = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([TICKET_OPEN, $priority]);
        return (int) $stmt->fetchColumn();
    }

    /** Lấy các ticket gấp đang chờ xử lý */
    public function getUrgentOpen(int $limit = 10): array
    {
        $sql = "SELECT t.*, o.id as order_id, o.create_time as order_time, p.name as product_name,
                u.username as user_username, u.mail as user_mail,
                su.username as support_username
                FROM {$this->table} t
                JOIN orders o ON t.order_id = o.id
                JOIN products p ON o.product_id = p.id
                JOIN users u ON t.user_id = u.id
                LEFT JOIN users su ON t.support_id = su.id
                WHERE t.status = ? AND t.priority = 3
                ORDER BY t.created_at DESC
                LIMIT ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([TICKET_OPEN, $limit]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /** Thống kê theo support: tổng ticket, đã trả lời, đã đóng, đang mở */
    public function getSupportStats(): array
    {
        $sql = "SELECT su.id AS support_id, su.username,
                COUNT(*) AS total_tickets,
                SUM(CASE WHEN t.status IN (" . TICKET_REPLIED . ", " . TICKET_CLOSED . ") THEN 1 ELSE 0 END) AS replied_tickets,
                SUM(CASE WHEN t.status = " . TICKET_CLOSED . " THEN 1 ELSE 0 END) AS closed_tickets,
                SUM(CASE WHEN t.status IN (" . TICKET_OPEN . ", " . TICKET_CLAIMED . ") THEN 1 ELSE 0 END) AS open_tickets
                FROM {$this->table} t
                JOIN users su ON t.support_id = su.id
                GROUP BY su.id, su.username
                ORDER BY total_tickets DESC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /** Thống kê top loại lỗi (category) */
    public function getCategoryStats(int $limit = 10): array
    {
        $sql = "SELECT category, COUNT(*) AS total
                FROM {$this->table}
                WHERE category IS NOT NULL AND category <> ''
                GROUP BY category
                ORDER BY total DESC
                LIMIT ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$limit]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /** Số ticket ở trạng thái ĐÃ TRẢ LỜI cho 1 user (dùng để hiện badge navbar) */
    public function countRepliedForUser(int $userId): int
    {
        $sql = "SELECT COUNT(*) FROM {$this->table} WHERE user_id = ? AND status = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$userId, TICKET_REPLIED]);
        return (int) $stmt->fetchColumn();
    }

    /** Đã có ticket mở cho đơn này chưa (user không tạo trùng) */
    public function hasOpenTicketForOrder(int $orderId): bool
    {
        $sql = "SELECT 1 FROM {$this->table} WHERE order_id = ? AND status IN (1, 2, 3) LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$orderId]);
        return (bool) $stmt->fetchColumn();
    }

    public function claim(int $id, int $supportId): bool
    {
        return $this->update($id, ['status' => TICKET_CLAIMED, 'support_id' => $supportId]);
    }

    public function reply(int $id, string $replyMessage): bool
    {
        return $this->update($id, [
            'status' => TICKET_REPLIED,
            'reply_message' => $replyMessage,
            'replied_at' => date('Y-m-d H:i:s')
        ]);
    }

    /** Khi user trả lời lại, chuyển ticket về trạng thái chờ hỗ trợ */
    public function markWaitingForSupport(int $id): bool
    {
        return $this->update($id, ['status' => TICKET_OPEN]);
    }

    /** User có thể trả lời khi ticket chưa đóng */
    public function canUserReply(int $id, int $userId): bool
    {
        $t = $this->getById($id);
        return $t && (int)$t['user_id'] === $userId && (int)$t['status'] !== TICKET_CLOSED;
    }

    public function close(int $id): bool
    {
        return $this->update($id, ['status' => TICKET_CLOSED]);
    }

    /** Ticket do support_id đang xử lý cho order_id (để kiểm tra quyền cập nhật nội dung đơn) */
    public function getByOrderAndSupport(int $orderId, int $supportId): ?array
    {
        $sql = "SELECT * FROM {$this->table} WHERE order_id = ? AND support_id = ? LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$orderId, $supportId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }
}
