<?php
/**
 * ProductInfo Model - Quản lý tài khoản/đơn hàng bán
 * Giá lấy từ product_variant hoặc products, không lưu ở product_info
 */

require_once ROOT_PATH . '/core/Model.php';

class ProductInfo extends Model
{
    protected string $table = 'product_info';

    public function getAvailableByProduct(int $productId, ?int $variantId = null, int $limit = 1): array
    {
        if ($variantId !== null) {
            $sql = "SELECT * FROM {$this->table} 
                    WHERE product_id = ? AND variant_id = ? AND status = ? 
                    ORDER BY id ASC LIMIT ?";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$productId, $variantId, INFO_AVAILABLE, $limit]);
        } else {
            $sql = "SELECT * FROM {$this->table} 
                    WHERE product_id = ? AND (variant_id IS NULL OR variant_id = 0) AND status = ? 
                    ORDER BY id ASC LIMIT ?";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$productId, INFO_AVAILABLE, $limit]);
        }
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getByProduct(int $productId, ?int $variantId = null): array
    {
        $sql = "SELECT pi.*, pv.name as variant_name 
                FROM {$this->table} pi 
                LEFT JOIN product_variant pv ON pi.variant_id = pv.id 
                WHERE pi.product_id = ?";
        $params = [$productId];
        if ($variantId !== null) {
            $sql .= " AND pi.variant_id = ?";
            $params[] = $variantId;
        }
        $sql .= " ORDER BY pi.status, pi.id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function markAsSold(int $id): bool
    {
        $sql = "UPDATE {$this->table} SET status = ?, buytime = NOW() WHERE id = ?";
        return $this->db->prepare($sql)->execute([INFO_SOLD, $id]);
    }

    public function getOneAvailable(int $productId, ?int $variantId = null): ?array
    {
        $items = $this->getAvailableByProduct($productId, $variantId, 1);
        return $items[0] ?? null;
    }

    /**
     * Lấy 1 tài khoản còn hàng và khóa để tránh trùng - PHẢI gọi trong transaction
     */
    public function getOneAvailableForUpdate(int $productId, ?int $variantId = null): ?array
    {
        if ($variantId !== null) {
            $sql = "SELECT * FROM {$this->table} 
                    WHERE product_id = ? AND variant_id = ? AND status = ? 
                    ORDER BY id ASC LIMIT 1 FOR UPDATE";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$productId, $variantId, INFO_AVAILABLE]);
        } else {
            $sql = "SELECT * FROM {$this->table} 
                    WHERE product_id = ? AND (variant_id IS NULL OR variant_id = 0) AND status = ? 
                    ORDER BY id ASC LIMIT 1 FOR UPDATE";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$productId, INFO_AVAILABLE]);
        }
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public function countAvailable(): int
    {
        $sql = "SELECT COUNT(*) FROM {$this->table} WHERE status = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([INFO_AVAILABLE]);
        return (int) $stmt->fetchColumn();
    }

    public function countSold(): int
    {
        $sql = "SELECT COUNT(*) FROM {$this->table} WHERE status = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([INFO_SOLD]);
        return (int) $stmt->fetchColumn();
    }

    /** Số lượng còn hàng theo từng variant (variant_id => count) */
    public function getAvailableCountByVariant(int $productId): array
    {
        $sql = "SELECT variant_id, COUNT(*) as cnt FROM {$this->table} 
                WHERE product_id = ? AND status = ? 
                GROUP BY variant_id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$productId, INFO_AVAILABLE]);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $result = [];
        foreach ($rows as $r) {
            $result[(int)($r['variant_id'] ?? 0)] = (int) $r['cnt'];
        }
        return $result;
    }

    /**
     * Sản phẩm sắp hết hàng (tổng số tin còn <= ngưỡng). Dùng cho cảnh báo + cron.
     * @param int $threshold Ngưỡng (còn <= threshold thì coi là sắp hết)
     * @return array [['product_id','product_name','available_count'], ...]
     */
    public function getLowStockProducts(int $threshold): array
    {
        $sql = "SELECT p.id as product_id, p.name as product_name, COUNT(pi.id) as available_count
                FROM {$this->table} pi
                JOIN products p ON p.id = pi.product_id AND p.status = ?
                WHERE pi.status = ?
                GROUP BY p.id, p.name
                HAVING available_count <= ?
                ORDER BY available_count ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([PRODUCT_SHOW, INFO_AVAILABLE, $threshold]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
