<?php
/**
 * ProductVariant Model - Gói sản phẩm (1 tháng, 1 tuần, 1 ngày...)
 */

require_once ROOT_PATH . '/core/Model.php';

class ProductVariant extends Model
{
    protected string $table = 'product_variant';

    /**
     * @param int $productId
     * @param bool $activeOnly Chỉ lấy gói status=1 (cho frontend)
     */
    public function getByProduct(int $productId, bool $activeOnly = false): array
    {
        $sql = "SELECT * FROM {$this->table} WHERE product_id = ?";
        if ($activeOnly) {
            $sql .= " AND (status = 1 OR status IS NULL)";
        }
        $sql .= " ORDER BY price ASC, sort_order ASC, id ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$productId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findById(int $id): ?array
    {
        $sql = "SELECT * FROM {$this->table} WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    /** Đếm số gói theo từng product_id (1 query thay vì N lần getByProduct) */
    public function getVariantCountByProductIds(array $productIds): array
    {
        if (empty($productIds)) {
            return [];
        }
        $ids = array_values(array_unique(array_map('intval', $productIds)));
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $sql = "SELECT product_id, COUNT(*) as cnt FROM {$this->table} WHERE product_id IN ($placeholders) GROUP BY product_id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($ids);
        $map = [];
        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $map[(int)$row['product_id']] = (int)$row['cnt'];
        }
        return $map;
    }
}
