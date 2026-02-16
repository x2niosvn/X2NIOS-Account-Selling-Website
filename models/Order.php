<?php
/**
 * Order Model - Lịch sử mua hàng
 */

require_once ROOT_PATH . '/core/Model.php';

class Order extends Model
{
    protected string $table = 'orders';

    public function create(int $userId, int $productId, int $productInfoId, float $price, string $content, ?string $couponCode = null, float $discount = 0.0): int
    {
        return $this->insert([
            'user_id' => $userId,
            'product_id' => $productId,
            'product_info_id' => $productInfoId,
            'price' => $price,
            'coupon_code' => $couponCode,
            'discount' => $discount,
            'content' => $content
        ]);
    }

    public function getById(int $id): ?array
    {
        $sql = "SELECT * FROM {$this->table} WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    /** Chi tiết đơn hàng kèm tên sản phẩm, user (cho support) */
    public function getByIdWithDetails(int $id): ?array
    {
        $sql = "SELECT o.*, p.name as product_name, u.username, u.mail, u.name as user_name,
                pi.variant_id, pv.name as variant_name, pv.description_after_buy
                FROM {$this->table} o
                JOIN products p ON o.product_id = p.id
                JOIN users u ON o.user_id = u.id
                LEFT JOIN product_info pi ON o.product_info_id = pi.id
                LEFT JOIN product_variant pv ON pi.variant_id = pv.id
                WHERE o.id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public function updateContent(int $id, string $content): bool
    {
        return $this->update($id, ['content' => $content]);
    }

    public function updateStatus(int $id, int $status): bool
    {
        return $this->update($id, ['status' => $status]);
    }

    /** Đơn hàng có trong vòng N ngày (để cho phép báo lỗi) */
    public function isOrderWithinDays(int $orderId, int $userId, int $days = 30): bool
    {
        $sql = "SELECT 1 FROM {$this->table} WHERE id = ? AND user_id = ? AND create_time >= DATE_SUB(NOW(), INTERVAL ? DAY) LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$orderId, $userId, $days]);
        return (bool) $stmt->fetchColumn();
    }

    /** User đã mua sản phẩm này trong N ngày gần đây (để cho phép đánh giá) */
    public function hasUserBoughtProductInLastDays(int $userId, int $productId, int $days = 15): bool
    {
        $sql = "SELECT 1 FROM {$this->table} WHERE user_id = ? AND product_id = ? AND create_time >= DATE_SUB(NOW(), INTERVAL ? DAY) LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$userId, $productId, $days]);
        return (bool) $stmt->fetchColumn();
    }

    public function getByUser(int $userId, int $limit = 50): array
    {
        $sql = "SELECT o.*, p.name as product_name, pi.variant_id, pv.description_after_buy
                FROM {$this->table} o 
                JOIN products p ON o.product_id = p.id 
                JOIN product_info pi ON o.product_info_id = pi.id
                LEFT JOIN product_variant pv ON pi.variant_id = pv.id
                WHERE o.user_id = ? 
                ORDER BY o.create_time DESC 
                LIMIT ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$userId, $limit]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAllOrders(int $page = 1, int $perPage = 20): array
    {
        $offset = ($page - 1) * $perPage;
        $sql = "SELECT o.*, p.name as product_name, u.username, u.mail, pi.variant_id, pv.name as variant_name 
                FROM {$this->table} o 
                JOIN products p ON o.product_id = p.id 
                JOIN users u ON o.user_id = u.id 
                LEFT JOIN product_info pi ON o.product_info_id = pi.id 
                LEFT JOIN product_variant pv ON pi.variant_id = pv.id 
                ORDER BY o.create_time DESC 
                LIMIT ? OFFSET ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$perPage, $offset]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAllForAdmin(int $limit = 2000): array
    {
        $sql = "SELECT o.*, p.name as product_name, u.username, u.mail, pi.variant_id, pv.name as variant_name 
                FROM {$this->table} o 
                JOIN products p ON o.product_id = p.id 
                JOIN users u ON o.user_id = u.id 
                LEFT JOIN product_info pi ON o.product_info_id = pi.id 
                LEFT JOIN product_variant pv ON pi.variant_id = pv.id 
                ORDER BY o.create_time DESC 
                LIMIT ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$limit]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function searchAll(string $keyword, int $limit = 500): array
    {
        $term = '%' . trim($keyword) . '%';
        $id = (int) $keyword;
        $sql = "SELECT o.*, p.name as product_name, u.username, u.mail, pi.variant_id, pv.name as variant_name 
                FROM {$this->table} o 
                JOIN products p ON o.product_id = p.id 
                JOIN users u ON o.user_id = u.id 
                LEFT JOIN product_info pi ON o.product_info_id = pi.id 
                LEFT JOIN product_variant pv ON pi.variant_id = pv.id 
                WHERE (? > 0 AND o.id = ?) OR u.username LIKE ? OR u.mail LIKE ? OR p.name LIKE ? OR o.content LIKE ? 
                ORDER BY o.create_time DESC 
                LIMIT ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id, $id, $term, $term, $term, $term, $limit]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function countAll(): int
    {
        $sql = "SELECT COUNT(*) FROM {$this->table}";
        return (int) $this->db->query($sql)->fetchColumn();
    }

    /** Tổng chi tiêu của một user (tối ưu: dùng SUM trong SQL) */
    public function getTotalSpentByUser(int $userId): float
    {
        $sql = "SELECT COALESCE(SUM(price), 0) FROM {$this->table} WHERE user_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$userId]);
        return (float) $stmt->fetchColumn();
    }

    public function getTotalRevenue(): float
    {
        $sql = "SELECT COALESCE(SUM(price), 0) FROM {$this->table}";
        return (float) $this->db->query($sql)->fetchColumn();
    }

    public function getRevenueToday(): float
    {
        $sql = "SELECT COALESCE(SUM(price), 0) FROM {$this->table} WHERE DATE(create_time) = CURDATE()";
        return (float) $this->db->query($sql)->fetchColumn();
    }

    public function getRevenueThisMonth(): float
    {
        $sql = "SELECT COALESCE(SUM(price), 0) FROM {$this->table} WHERE YEAR(create_time) = YEAR(CURDATE()) AND MONTH(create_time) = MONTH(CURDATE())";
        return (float) $this->db->query($sql)->fetchColumn();
    }

    public function getOrdersToday(): int
    {
        $sql = "SELECT COUNT(*) FROM {$this->table} WHERE DATE(create_time) = CURDATE()";
        return (int) $this->db->query($sql)->fetchColumn();
    }

    public function getOrdersThisMonth(): int
    {
        $sql = "SELECT COUNT(*) FROM {$this->table} WHERE YEAR(create_time) = YEAR(CURDATE()) AND MONTH(create_time) = MONTH(CURDATE())";
        return (int) $this->db->query($sql)->fetchColumn();
    }

    public function getRevenueByMonth(int $months = 12): array
    {
        $sql = "SELECT DATE_FORMAT(create_time, '%Y-%m') as month, COALESCE(SUM(price), 0) as revenue, COUNT(*) as orders
                FROM {$this->table}
                WHERE create_time >= DATE_SUB(CURDATE(), INTERVAL ? MONTH)
                GROUP BY DATE_FORMAT(create_time, '%Y-%m')
                ORDER BY month ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$months]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getRevenueByYear(int $years = 5): array
    {
        $sql = "SELECT YEAR(create_time) as year, COALESCE(SUM(price), 0) as revenue, COUNT(*) as orders
                FROM {$this->table}
                WHERE create_time >= DATE_SUB(CURDATE(), INTERVAL ? YEAR)
                GROUP BY YEAR(create_time)
                ORDER BY year ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$years]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Đơn hàng theo khoảng ngày để export (giới hạn 10000 dòng)
     */
    public function getForExport(?string $dateFrom, ?string $dateTo, int $limit = 10000): array
    {
        $params = [];
        $sql = "SELECT o.id, o.create_time, u.username, u.mail, p.name as product_name, pv.name as variant_name, 
                o.price, o.coupon_code, o.discount, o.content
                FROM {$this->table} o
                JOIN products p ON o.product_id = p.id
                JOIN users u ON o.user_id = u.id
                LEFT JOIN product_info pi ON o.product_info_id = pi.id
                LEFT JOIN product_variant pv ON pi.variant_id = pv.id
                WHERE 1=1";
        if ($dateFrom !== null && $dateFrom !== '') {
            $sql .= " AND DATE(o.create_time) >= ?";
            $params[] = $dateFrom;
        }
        if ($dateTo !== null && $dateTo !== '') {
            $sql .= " AND DATE(o.create_time) <= ?";
            $params[] = $dateTo;
        }
        $sql .= " ORDER BY o.create_time DESC LIMIT ?";
        $params[] = $limit;
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getTopProducts(int $limit = 10): array
    {
        $sql = "SELECT p.name as product_name, COUNT(o.id) as sales_count, COALESCE(SUM(o.price), 0) as revenue
                FROM {$this->table} o
                JOIN products p ON o.product_id = p.id
                GROUP BY o.product_id
                ORDER BY sales_count DESC, revenue DESC
                LIMIT ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$limit]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Doanh thu theo ngày (aggregate only, tối ưu cho dữ liệu lớn)
     * @param int $days Số ngày gần nhất (tối đa 31 để tránh query nặng)
     */
    public function getRevenueByDay(int $days = 14): array
    {
        $days = min(max(1, $days), 31);
        $sql = "SELECT DATE(create_time) as day, COALESCE(SUM(price), 0) as revenue, COUNT(*) as orders
                FROM {$this->table}
                WHERE create_time >= DATE_SUB(CURDATE(), INTERVAL ? DAY)
                GROUP BY DATE(create_time)
                ORDER BY day ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$days]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Doanh thu theo tuần (aggregate only)
     * @param int $weeks Số tuần gần nhất (tối đa 24)
     */
    public function getRevenueByWeek(int $weeks = 12): array
    {
        $weeks = min(max(1, $weeks), 24);
        $sql = "SELECT YEARWEEK(create_time, 3) as yw, 
                       MIN(DATE(create_time)) as week_start,
                       COALESCE(SUM(price), 0) as revenue, 
                       COUNT(*) as orders
                FROM {$this->table}
                WHERE create_time >= DATE_SUB(CURDATE(), INTERVAL ? WEEK)
                GROUP BY YEARWEEK(create_time, 3)
                ORDER BY yw ASC
                LIMIT ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$weeks, $weeks]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Thống kê coupon: tổng đơn, đơn dùng mã, tổng giảm giá (1 query aggregate)
     */
    public function getCouponStats(): array
    {
        $sql = "SELECT 
                COUNT(*) as total_orders,
                COALESCE(SUM(CASE WHEN coupon_code IS NOT NULL AND TRIM(IFNULL(coupon_code,'')) != '' THEN 1 ELSE 0 END), 0) as orders_with_coupon,
                COALESCE(SUM(discount), 0) as total_discount
                FROM {$this->table}";
        $row = $this->db->query($sql)->fetch(PDO::FETCH_ASSOC);
        $total = (int) ($row['total_orders'] ?? 0);
        $withCoupon = (int) ($row['orders_with_coupon'] ?? 0);
        return [
            'total_orders' => $total,
            'orders_with_coupon' => $withCoupon,
            'total_discount' => (float) ($row['total_discount'] ?? 0),
            'coupon_percent' => $total > 0 ? round($withCoupon / $total * 100, 1) : 0,
        ];
    }
}
