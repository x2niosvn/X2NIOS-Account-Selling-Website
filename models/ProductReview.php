<?php
/**
 * ProductReview - Đánh giá sản phẩm (chỉ user đã mua, trong 15 ngày)
 */

require_once ROOT_PATH . '/core/Model.php';

class ProductReview extends Model
{
    protected string $table = 'product_reviews';

    public const REVIEW_DAYS = 15;
    public const COMMENT_MAX_LENGTH = 50;

    public function create(int $productId, int $userId, int $stars, string $comment): int
    {
        return $this->insert([
            'product_id' => $productId,
            'user_id' => $userId,
            'stars' => max(1, min(5, $stars)),
            'comment' => mb_substr(trim($comment), 0, self::COMMENT_MAX_LENGTH)
        ]);
    }

    public function getByProduct(int $productId, int $limit = 50, int $offset = 0): array
    {
        $sql = "SELECT r.*, u.username 
                FROM {$this->table} r 
                JOIN users u ON r.user_id = u.id 
                WHERE r.product_id = ? 
                ORDER BY r.create_time DESC 
                LIMIT ? OFFSET ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$productId, $limit, $offset]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getRecent(int $limit = 15): array
    {
        $sql = "SELECT r.*, p.name as product_name, u.username 
                FROM {$this->table} r 
                JOIN products p ON r.product_id = p.id 
                JOIN users u ON r.user_id = u.id 
                ORDER BY r.create_time DESC 
                LIMIT ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$limit]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function hasUserReviewed(int $userId, int $productId): bool
    {
        $sql = "SELECT 1 FROM {$this->table} WHERE user_id = ? AND product_id = ? LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$userId, $productId]);
        return (bool) $stmt->fetchColumn();
    }

    /** Lấy danh sách product_id mà user đã đánh giá (1 query thay vì N lần hasUserReviewed) */
    public function getReviewedProductIdsByUser(int $userId, array $productIds): array
    {
        if (empty($productIds)) {
            return [];
        }
        $productIds = array_values(array_unique(array_map('intval', $productIds)));
        $placeholders = implode(',', array_fill(0, count($productIds), '?'));
        $sql = "SELECT product_id FROM {$this->table} WHERE user_id = ? AND product_id IN ($placeholders)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(array_merge([$userId], $productIds));
        return array_column($stmt->fetchAll(PDO::FETCH_ASSOC), 'product_id');
    }

    public function getAverageStars(int $productId): ?array
    {
        $sql = "SELECT COUNT(*) as total, COALESCE(AVG(stars), 0) as avg_stars FROM {$this->table} WHERE product_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$productId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
