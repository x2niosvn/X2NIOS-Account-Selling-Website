<?php
/**
 * ProductType Model
 */

require_once ROOT_PATH . '/core/Model.php';

class ProductType extends Model
{
    protected string $table = 'product_type';

    public function countAll(): int
    {
        $sql = "SELECT COUNT(*) FROM {$this->table}";
        return (int) $this->db->query($sql)->fetchColumn();
    }

    public function getActiveTypes(): array
    {
        $sql = "SELECT pt.*, COUNT(p.id) as product_count 
                FROM {$this->table} pt 
                LEFT JOIN products p ON p.product_type_id = pt.id AND p.status = ?
                GROUP BY pt.id 
                ORDER BY pt.name";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([PRODUCT_SHOW]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAllWithProductCount(): array
    {
        $sql = "SELECT pt.*, COUNT(p.id) as product_count 
                FROM {$this->table} pt 
                LEFT JOIN products p ON p.product_type_id = pt.id 
                GROUP BY pt.id 
                ORDER BY pt.name";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }
}
