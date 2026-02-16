<?php
/**
 * Product Model
 */

require_once ROOT_PATH . '/core/Model.php';

class Product extends Model
{
    protected string $table = 'products';

    public function getByType(int $typeId): array
    {
        $sql = "SELECT p.*, pt.name as type_name,
                (SELECT COUNT(*) FROM product_info pi WHERE pi.product_id = p.id AND pi.status = 1) as available_count,
                (SELECT COUNT(*) FROM orders o WHERE o.product_id = p.id) as sales_count,
                (SELECT MIN(price) FROM product_variant WHERE product_id = p.id AND (status = 1 OR status IS NULL)) as min_price,
                (SELECT MAX(price) FROM product_variant WHERE product_id = p.id AND (status = 1 OR status IS NULL)) as max_price
                FROM {$this->table} p 
                JOIN product_type pt ON p.product_type_id = pt.id 
                WHERE p.product_type_id = ? AND p.status = ?
                AND (SELECT COUNT(*) FROM product_variant WHERE product_id = p.id AND (status = 1 OR status IS NULL)) > 0
                ORDER BY (SELECT COUNT(*) FROM product_info pi WHERE pi.product_id = p.id AND pi.status = 1) > 0 DESC, sales_count DESC, p.create_time DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$typeId, PRODUCT_SHOW]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /** Sản phẩm được mua nhiều nhất - dùng LIMIT trong SQL, không load hết rồi cắt */
    public function getFeaturedProducts(int $limit = 8): array
    {
        $sql = "SELECT p.*, pt.name as type_name,
                (SELECT COUNT(*) FROM product_info pi WHERE pi.product_id = p.id AND pi.status = 1) as available_count,
                (SELECT COUNT(*) FROM orders o WHERE o.product_id = p.id) as sales_count,
                (SELECT MIN(price) FROM product_variant WHERE product_id = p.id AND (status = 1 OR status IS NULL)) as min_price,
                (SELECT MAX(price) FROM product_variant WHERE product_id = p.id AND (status = 1 OR status IS NULL)) as max_price
                FROM {$this->table} p 
                JOIN product_type pt ON p.product_type_id = pt.id 
                WHERE p.status = ?
                AND (SELECT COUNT(*) FROM product_variant WHERE product_id = p.id AND (status = 1 OR status IS NULL)) > 0
                ORDER BY (SELECT COUNT(*) FROM product_info pi WHERE pi.product_id = p.id AND pi.status = 1) > 0 DESC, sales_count DESC, p.create_time DESC
                LIMIT ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([PRODUCT_SHOW, $limit]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getShowProducts(): array
    {
        $sql = "SELECT p.*, pt.name as type_name,
                (SELECT COUNT(*) FROM product_info pi WHERE pi.product_id = p.id AND pi.status = 1) as available_count,
                (SELECT COUNT(*) FROM orders o WHERE o.product_id = p.id) as sales_count,
                (SELECT MIN(price) FROM product_variant WHERE product_id = p.id AND (status = 1 OR status IS NULL)) as min_price,
                (SELECT MAX(price) FROM product_variant WHERE product_id = p.id AND (status = 1 OR status IS NULL)) as max_price
                FROM {$this->table} p 
                JOIN product_type pt ON p.product_type_id = pt.id 
                WHERE p.status = ?
                AND (SELECT COUNT(*) FROM product_variant WHERE product_id = p.id AND (status = 1 OR status IS NULL)) > 0
                ORDER BY (SELECT COUNT(*) FROM product_info pi WHERE pi.product_id = p.id AND pi.status = 1) > 0 DESC, sales_count DESC, p.create_time DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([PRODUCT_SHOW]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getDetail(int $id): ?array
    {
        $sql = "SELECT p.*, pt.name as type_name 
                FROM {$this->table} p 
                JOIN product_type pt ON p.product_type_id = pt.id 
                WHERE p.id = ? AND p.status = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id, PRODUCT_SHOW]);
        $product = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($product && !empty($product['description_image'])) {
            $product['description_images'] = array_map('trim', explode(',', $product['description_image']));
        }
        return $product ?: null;
    }

    public function getAvailableCount(int $productId): int
    {
        $sql = "SELECT COUNT(*) FROM product_info WHERE product_id = ? AND status = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$productId, INFO_AVAILABLE]);
        return (int) $stmt->fetchColumn();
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
}
