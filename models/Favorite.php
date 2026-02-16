<?php
/**
 * Favorite Model - Sản phẩm yêu thích của user
 */

require_once ROOT_PATH . '/core/Model.php';

class Favorite extends Model
{
    protected string $table = 'favorites';

    public function isFavorite(int $userId, int $productId): bool
    {
        $sql = "SELECT COUNT(*) FROM {$this->table} WHERE user_id = ? AND product_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$userId, $productId]);
        return (int)$stmt->fetchColumn() > 0;
    }

    public function add(int $userId, int $productId): void
    {
        if ($this->isFavorite($userId, $productId)) {
            return;
        }
        $this->insert([
            'user_id' => $userId,
            'product_id' => $productId,
        ]);
    }

    public function countByUser(int $userId): int
    {
        $sql = "SELECT COUNT(*) FROM {$this->table} WHERE user_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$userId]);
        return (int)$stmt->fetchColumn();
    }

    public function remove(int $userId, int $productId): void
    {
        $sql = "DELETE FROM {$this->table} WHERE user_id = ? AND product_id = ?";
        $this->db->prepare($sql)->execute([$userId, $productId]);
    }

    /**
     * Toggle trạng thái yêu thích, trả về true nếu sau khi toggle là yêu thích.
     */
    public function toggle(int $userId, int $productId): bool
    {
        if ($this->isFavorite($userId, $productId)) {
            $this->remove($userId, $productId);
            return false;
        }
        $this->add($userId, $productId);
        return true;
    }

    public function getByUserWithProduct(int $userId): array
    {
        $sql = "SELECT f.*, p.name as product_name, p.image, pt.name as type_name
                FROM {$this->table} f
                JOIN products p ON f.product_id = p.id
                JOIN product_type pt ON p.product_type_id = pt.id
                WHERE f.user_id = ?
                ORDER BY f.created_at DESC
                LIMIT 10";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}

