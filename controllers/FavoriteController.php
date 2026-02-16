<?php
/**
 * FavoriteController - Thêm / bỏ sản phẩm yêu thích (AJAX)
 */

require_once ROOT_PATH . '/core/Controller.php';
require_once ROOT_PATH . '/models/Favorite.php';
require_once ROOT_PATH . '/models/Product.php';

class FavoriteController extends Controller
{
    private Favorite $favoriteModel;
    private Product $productModel;

    public function __construct()
    {
        parent::__construct();
        $this->favoriteModel = new Favorite();
        $this->productModel = new Product();
    }

    public function toggle(): void
    {
        $this->requireLogin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->json(['success' => false, 'message' => 'Invalid request']);
        }

        $productId = (int)($_POST['product_id'] ?? 0);
        if ($productId <= 0) {
            $this->json(['success' => false, 'message' => 'Sản phẩm không hợp lệ']);
        }

        $product = $this->productModel->findById($productId);
        if (!$product || (int)$product['status'] !== PRODUCT_SHOW) {
            $this->json(['success' => false, 'message' => 'Sản phẩm không tồn tại hoặc đã bị ẩn']);
        }

        $alreadyFavorite = $this->favoriteModel->isFavorite($this->user['id'], $productId);

        // Nếu đang thêm mới mà đã đủ 10, không cho thêm nữa
        if (!$alreadyFavorite) {
            $count = $this->favoriteModel->countByUser($this->user['id']);
            if ($count >= 10) {
                $this->json([
                    'success' => false,
                    'is_favorite' => false,
                    'message' => 'Bạn chỉ được lưu tối đa 10 sản phẩm yêu thích.'
                ]);
            }
        }

        $isFavorite = $this->favoriteModel->toggle($this->user['id'], $productId);

        $this->json([
            'success' => true,
            'is_favorite' => $isFavorite,
            'message' => $isFavorite ? 'Đã thêm vào sản phẩm yêu thích' : 'Đã bỏ khỏi sản phẩm yêu thích'
        ]);
    }
}

