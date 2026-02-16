<?php
/**
 * ProductController - Xem sản phẩm, mua hàng
 */

require_once ROOT_PATH . '/core/Controller.php';
require_once ROOT_PATH . '/models/Product.php';
require_once ROOT_PATH . '/models/ProductType.php';
require_once ROOT_PATH . '/models/ProductInfo.php';
require_once ROOT_PATH . '/models/ProductVariant.php';
require_once ROOT_PATH . '/models/Order.php';
require_once ROOT_PATH . '/models/User.php';
require_once ROOT_PATH . '/models/Coupon.php';
require_once ROOT_PATH . '/models/SiteSettings.php';
require_once ROOT_PATH . '/models/Favorite.php';
require_once ROOT_PATH . '/models/CaptchaSettings.php';
require_once ROOT_PATH . '/models/ReferralSettings.php';
require_once ROOT_PATH . '/models/ReferralLog.php';
require_once ROOT_PATH . '/models/ProductReview.php';
require_once ROOT_PATH . '/core/Mailer.php';
require_once ROOT_PATH . '/core/Captcha.php';

class ProductController extends Controller
{
    private Product $productModel;
    private ProductType $typeModel;
    private ProductInfo $infoModel;
    private ProductVariant $variantModel;
    private Order $orderModel;
    private User $userModel;
    private Coupon $couponModel;
    private SiteSettings $siteSettingsModel;
    private Favorite $favoriteModel;
    private CaptchaSettings $captchaSettingsModel;
    private ReferralSettings $referralSettingsModel;
    private ReferralLog $referralLogModel;
    private ProductReview $reviewModel;

    public function __construct()
    {
        parent::__construct();
        $this->productModel = new Product();
        $this->typeModel = new ProductType();
        $this->infoModel = new ProductInfo();
        $this->variantModel = new ProductVariant();
        $this->orderModel = new Order();
        $this->userModel = new User();
        $this->couponModel = new Coupon();
        $this->siteSettingsModel = new SiteSettings();
        $this->favoriteModel = new Favorite();
        $this->captchaSettingsModel = new CaptchaSettings();
        $this->referralSettingsModel = new ReferralSettings();
        $this->referralLogModel = new ReferralLog();
        $this->reviewModel = new ProductReview();
    }

    public function index(): void
    {
        $types = $this->typeModel->getActiveTypes();
        $typeId = (int) ($_GET['type'] ?? 0);

        if ($typeId > 0) {
            $products = $this->productModel->getByType($typeId);
        } else {
            $products = $this->productModel->getShowProducts();
        }
        foreach ($products as &$p) {
            $p['available_count'] = (int) ($p['available_count'] ?? 0);
        }
        unset($p);

        $featured = $this->productModel->getFeaturedProducts(8);
        foreach ($featured as &$fp) {
            $fp['available_count'] = (int) ($fp['available_count'] ?? 0);
        }
        unset($fp);

        $recentReviews = $this->reviewModel->getRecent(20);
        $totalCount = count($products);

        $this->view('product.index', [
            'products' => $products,
            'types' => $types,
            'featured' => $featured,
            'recentReviews' => $recentReviews,
            'totalCount' => $totalCount,
            'user' => $this->user
        ]);
    }

    public function detail(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $product = $this->productModel->getDetail($id);

        if (!$product) {
            $_SESSION['error'] = 'Sản phẩm không tồn tại';
            $this->redirect(url());
        }

        $product['available_count'] = $this->productModel->getAvailableCount($id);
        $variants = $this->variantModel->getByProduct($id, true);
        $product['variants'] = $variants;

        // Số lượng còn hàng theo từng gói (để mờ gói hết hàng)
        $product['variant_stock'] = [];
        if (!empty($variants)) {
            $product['variant_stock'] = $this->infoModel->getAvailableCountByVariant($id);
        }

        $isFavorite = false;
        if (!empty($this->user)) {
            $isFavorite = $this->favoriteModel->isFavorite($this->user['id'], $id);
        }

        $reviews = $this->reviewModel->getByProduct($id, 5, 0);
        $reviewStats = $this->reviewModel->getAverageStars($id);
        $reviewsTotal = (int) ($reviewStats['total'] ?? 0);
        $canReview = false;
        if (!empty($this->user)) {
            $boughtInTime = $this->orderModel->hasUserBoughtProductInLastDays($this->user['id'], $id, ProductReview::REVIEW_DAYS);
            $alreadyReviewed = $this->reviewModel->hasUserReviewed($this->user['id'], $id);
            $canReview = $boughtInTime && !$alreadyReviewed;
        }

        $captchaConfig = $this->captchaSettingsModel->get() ?? null;

        $this->view('product.detail', [
            'product' => $product,
            'user' => $this->user,
            'isFavorite' => $isFavorite,
            'reviews' => $reviews,
            'reviewsTotal' => $reviewsTotal,
            'reviewStats' => $reviewStats,
            'canReview' => $canReview,
            'captchaConfig' => $captchaConfig
        ]);
    }

    /**
     * Load thêm đánh giá (AJAX) - trả về HTML chunk + has_more
     */
    public function reviewsMore(): void
    {
        $productId = (int) ($_GET['product_id'] ?? $_POST['product_id'] ?? 0);
        $offset = (int) ($_GET['offset'] ?? $_POST['offset'] ?? 0);
        $limit = 5;

        if ($productId <= 0 || $offset < 0) {
            $this->json(['success' => false, 'html' => '', 'has_more' => false]);
            return;
        }

        $reviews = $this->reviewModel->getByProduct($productId, $limit, $offset);
        $reviewStats = $this->reviewModel->getAverageStars($productId);
        $total = (int) ($reviewStats['total'] ?? 0);
        $hasMore = ($offset + count($reviews)) < $total;

        ob_start();
        foreach ($reviews as $r) {
            $rs = (int)($r['stars'] ?? 0);
            $revUsername = $r['username'] ?? '';
            $un = $revUsername !== '' ? (mb_substr($revUsername, 0, 1) . '***') : 'Khách';
            $date = date('d/m/Y', strtotime($r['create_time'] ?? ''));
            $comment = trim($r['comment'] ?? '');
            $avatarUrl = avatar_url($revUsername !== '' ? $revUsername : 'guest', 40);
            ?>
            <div class="review-item">
                <img src="<?= $avatarUrl ?>" alt="" class="review-item-avatar" width="40" height="40">
                <div class="review-item-body">
                    <div class="review-item-head">
                        <span class="review-item-name"><?= htmlspecialchars($un) ?></span>
                        <span class="review-item-stars text-warning">
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <i class="fa-<?= $i <= $rs ? 'solid' : 'regular' ?> fa-star"></i>
                            <?php endfor; ?>
                        </span>
                        <span class="review-item-date"><?= $date ?></span>
                    </div>
                    <?php if ($comment !== ''): ?>
                    <p class="review-item-comment"><?= htmlspecialchars($comment) ?></p>
                    <?php endif; ?>
                </div>
            </div>
            <?php
        }
        $html = ob_get_clean();

        $this->json(['success' => true, 'html' => $html, 'has_more' => $hasMore]);
    }

    public function review(): void
    {
        $this->requireLogin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->json(['success' => false, 'message' => 'Invalid request']);
        }
        $productId = (int) ($_POST['product_id'] ?? 0);
        $stars = (int) ($_POST['stars'] ?? 0);
        $comment = trim((string) ($_POST['comment'] ?? ''));

        $product = $this->productModel->findById($productId);
        if (!$product || (int)$product['status'] !== PRODUCT_SHOW) {
            $this->json(['success' => false, 'message' => 'Sản phẩm không tồn tại.']);
        }

        if (!$this->orderModel->hasUserBoughtProductInLastDays($this->user['id'], $productId, ProductReview::REVIEW_DAYS)) {
            $this->json(['success' => false, 'message' => 'Chỉ có thể đánh giá trong ' . ProductReview::REVIEW_DAYS . ' ngày sau khi mua.']);
        }
        if ($this->reviewModel->hasUserReviewed($this->user['id'], $productId)) {
            $this->json(['success' => false, 'message' => 'Bạn đã đánh giá sản phẩm này rồi.']);
        }
        if ($stars < 1 || $stars > 5) {
            $this->json(['success' => false, 'message' => 'Vui lòng chọn 1–5 sao.']);
        }
        if (mb_strlen($comment) > ProductReview::COMMENT_MAX_LENGTH) {
            $this->json(['success' => false, 'message' => 'Mô tả tối đa ' . ProductReview::COMMENT_MAX_LENGTH . ' ký tự.']);
        }

        $this->reviewModel->create($productId, $this->user['id'], $stars, $comment);
        $this->json(['success' => true, 'message' => 'Cảm ơn bạn đã đánh giá!']);
    }

    public function buy(): void
    {
        $this->requireLogin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->json(['success' => false, 'message' => 'Invalid request']);
        }

        // Captcha (nếu bật cho mua hàng)
        if (Captcha::isEnabledFor('buy')) {
            if (!Captcha::verify('buy')) {
                $this->json(['success' => false, 'message' => 'Xác thực Captcha thất bại. Vui lòng thử lại.']);
            }
        }

        $productId = (int) ($_POST['product_id'] ?? 0);
        $variantId = (int) ($_POST['variant_id'] ?? 0);
        $couponCode = trim((string)($_POST['coupon_code'] ?? ''));
        $product = $this->productModel->findById($productId);

        if (!$product || (int)$product['status'] !== PRODUCT_SHOW) {
            $this->json(['success' => false, 'message' => 'Sản phẩm không tồn tại']);
        }

        $variants = $this->variantModel->getByProduct($productId, true);

        // Sản phẩm bắt buộc phải có gói
        if (empty($variants)) {
            $this->json(['success' => false, 'message' => 'Sản phẩm chưa có gói. Vui lòng thử lại sau.']);
        }
        if ($variantId <= 0) {
            $this->json(['success' => false, 'message' => 'Vui lòng chọn gói sản phẩm']);
        }
        $variant = $this->variantModel->findById($variantId);
        if (!$variant || (int)$variant['product_id'] !== $productId) {
            $this->json(['success' => false, 'message' => 'Gói sản phẩm không hợp lệ']);
        }
        if ((int)($variant['status'] ?? 1) !== 1) {
            $this->json(['success' => false, 'message' => 'Gói sản phẩm không còn được bán']);
        }
        $price = (float) $variant['price'];

        // Áp dụng mã giảm giá (nếu có) - discount trong coupons là %
        $discount = 0.0; // số tiền giảm thực tế
        $coupon = null;
        if ($couponCode !== '') {
            $coupon = $this->couponModel->findActiveByCode($couponCode);
            if (!$coupon) {
                $this->json(['success' => false, 'message' => 'Mã giảm giá không hợp lệ hoặc đã hết hạn.']);
            }
            // Nếu one_time, kiểm tra user đã từng dùng chưa
            if ((int)($coupon['one_time'] ?? 0) === 1) {
                $sql = "SELECT COUNT(*) FROM orders WHERE user_id = ? AND coupon_code = ?";
                $stmt = $this->db->prepare($sql);
                $stmt->execute([$this->user['id'], $coupon['coupon_code']]);
                if ((int)$stmt->fetchColumn() > 0) {
                    $this->json(['success' => false, 'message' => 'Bạn đã sử dụng mã giảm giá này trước đó.']);
                }
            }
            $percent = (float) $coupon['discount'];
            if ($percent < 0) $percent = 0;
            if ($percent > 100) $percent = 100;
            $discount = round($price * $percent / 100);
        }

        // Giảm giá giới thiệu: lần mua đầu của user được giới thiệu
        $buyer = $this->userModel->findById($this->user['id']);
        $referralDiscount = 0.0;
        if ($buyer && $this->referralSettingsModel->isEnabled()) {
            $refSettings = $this->referralSettingsModel->get();
            $referredBy = (int)($buyer['referred_by'] ?? 0);
            $firstUsed = (int)($buyer['referral_first_discount_used'] ?? 0);
            if ($referredBy > 0 && $firstUsed === 0 && $refSettings && (float)($refSettings['first_discount_percent'] ?? 0) > 0) {
                $refPercent = min(100, max(0, (float)$refSettings['first_discount_percent']));
                $referralDiscount = round($price * $refPercent / 100);
            }
        }
        $discount += $referralDiscount;
        $finalPrice = $price - $discount;

        $balance = $this->userModel->getBalance($this->user['id']);
        if ($balance < $finalPrice) {
            $this->json(['success' => false, 'message' => 'Số dư không đủ. Vui lòng nạp thêm.']);
        }

        try {
            $this->db->beginTransaction();

            // Lấy và khóa 1 tài khoản (FOR UPDATE) - tránh 2 request cùng lúc mua trùng
            $productInfo = $this->infoModel->getOneAvailableForUpdate(
                $productId,
                $variantId
            );
            if (!$productInfo) {
                $this->db->rollBack();
                $this->json(['success' => false, 'message' => 'Sản phẩm đã hết hàng hoặc đã có người mua trước đó.']);
            }

            $this->userModel->updateBalance($this->user['id'], -$finalPrice);
            $this->infoModel->markAsSold($productInfo['id']);
            $orderId = $this->orderModel->create(
                $this->user['id'],
                $productId,
                $productInfo['id'],
                $finalPrice,
                $productInfo['data'],
                $couponCode !== '' ? $couponCode : null,
                $discount
            );

            // Tăng bộ đếm total_used cho mọi lần dùng mã (kể cả use_limit = 0)
            if ($coupon) {
                $this->couponModel->incrementUsage((int)$coupon['id']);
            }

            // Hoa hồng giới thiệu: trả cho người giới thiệu khi người được giới thiệu mua lần đầu
            $referredBy = (int)($buyer['referred_by'] ?? 0);
            $bonusPaid = (int)($buyer['referrer_bonus_paid'] ?? 0);
            if ($referredBy > 0 && $bonusPaid === 0 && $this->referralSettingsModel->isEnabled()) {
                $refSettings = $this->referralSettingsModel->get();
                $bonusPercent = $refSettings ? min(100, max(0, (float)($refSettings['referrer_bonus_percent'] ?? 0))) : 0;
                if ($bonusPercent > 0) {
                    $bonusAmount = round($finalPrice * $bonusPercent / 100);
                    if ($bonusAmount > 0) {
                        $this->userModel->updateBalance($referredBy, $bonusAmount);
                        $this->referralLogModel->add($referredBy, (int)$this->user['id'], (int)$orderId, $bonusAmount);
                        $this->userModel->markReferrerBonusPaid((int)$this->user['id']);
                    }
                }
                $this->userModel->markReferralFirstDiscountUsed((int)$this->user['id']);
            }

            $this->db->commit();

            // Gửi email xác nhận đơn hàng (không làm fail giao dịch nếu gửi mail lỗi)
            try {
                $this->sendOrderEmail(
                    (int)$orderId,
                    $this->user,
                    $product,
                    $variant,
                    $productInfo['data'],
                    $price,
                    $discount,
                    $finalPrice,
                    $couponCode !== '' ? $couponCode : null
                );
            } catch (Throwable $e) {
                // bỏ qua lỗi gửi mail
            }

            $newBalance = $this->userModel->getBalance($this->user['id']);
            $this->json([
                'success' => true,
                'message' => 'Mua hàng thành công!',
                'content' => $productInfo['data'],
                'balance' => $newBalance
            ]);
        } catch (Exception $e) {
            $this->db->rollBack();
            $this->json(['success' => false, 'message' => 'Có lỗi xảy ra. Vui lòng thử lại.']);
        }
    }

    /**
     * Gửi email xác nhận đơn hàng cho user sau khi mua thành công.
     */
    private function sendOrderEmail(
        int $orderId,
        array $user,
        array $product,
        array $variant,
        string $content,
        float $price,
        float $discount,
        float $finalPrice,
        ?string $couponCode
    ): void {
        $email = $user['mail'] ?? '';
        if ($email === '') {
            return;
        }

        $siteSettings = $this->siteSettingsModel->get() ?? [];
        $shopName = $siteSettings['site_title'] ?? 'X2NIOS';
        $product['shop_name'] = $shopName;

        // Render template email
        ob_start();
        $userVar = $user;
        $productVar = $product;
        $variantVar = $variant;
        $contentVar = $content;
        $priceVar = $price;
        $discountVar = $discount;
        $finalPriceVar = $finalPrice;
        $couponCodeVar = $couponCode;
        $orderIdVar = $orderId;
        // Sử dụng biến ngắn trong template
        $user = $userVar;
        $product = $productVar;
        $variant = $variantVar;
        $content = $contentVar;
        $price = $priceVar;
        $discount = $discountVar;
        $finalPrice = $finalPriceVar;
        $couponCode = $couponCodeVar;
        $orderId = $orderIdVar;
        require ROOT_PATH . '/views/mail/order_confirmation.php';
        $html = ob_get_clean();

        $subject = 'Xác nhận đơn hàng #' . $orderId . ' - ' . $shopName;

        $mailer = new Mailer();
        $mailer->send($email, $user['username'] ?? '', $subject, $html);
    }

    /**
     * API áp dụng mã giảm giá (preview trong modal) - không trừ tiền, không lock hàng
     */
    public function applyCoupon(): void
    {
        $this->requireLogin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->json(['success' => false, 'message' => 'Invalid request']);
        }

        $productId = (int) ($_POST['product_id'] ?? 0);
        $variantId = (int) ($_POST['variant_id'] ?? 0);
        $couponCode = trim((string)($_POST['coupon_code'] ?? ''));

        if ($productId <= 0 || $variantId <= 0 || $couponCode === '') {
            $this->json(['success' => false, 'message' => 'Thiếu thông tin áp dụng mã giảm giá.']);
        }

        $product = $this->productModel->findById($productId);
        if (!$product || (int)$product['status'] !== PRODUCT_SHOW) {
            $this->json(['success' => false, 'message' => 'Sản phẩm không tồn tại.']);
        }

        $variant = $this->variantModel->findById($variantId);
        if (!$variant || (int)$variant['product_id'] !== $productId || (int)($variant['status'] ?? 1) !== 1) {
            $this->json(['success' => false, 'message' => 'Gói sản phẩm không hợp lệ.']);
        }

        $price = (float) $variant['price'];

        // Áp dụng logic coupon giống buy() nhưng không check số dư / không trừ tiền
        $discount = 0.0; // số tiền giảm
        $coupon = $this->couponModel->findActiveByCode($couponCode);
        if (!$coupon) {
            $this->json([
                'success' => false,
                'message' => 'Mã giảm giá không hợp lệ hoặc đã hết hạn.',
                'original_price' => $price,
                'discount' => 0,
                'final_price' => $price
            ]);
        }

        if ((int)($coupon['one_time'] ?? 0) === 1) {
            $sql = "SELECT COUNT(*) FROM orders WHERE user_id = ? AND coupon_code = ?";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$this->user['id'], $coupon['coupon_code']]);
            if ((int)$stmt->fetchColumn() > 0) {
                $this->json([
                    'success' => false,
                    'message' => 'Bạn đã sử dụng mã giảm giá này trước đó.',
                    'original_price' => $price,
                    'discount' => 0,
                    'final_price' => $price
                ]);
            }
        }

        $percent = (float) $coupon['discount'];
        if ($percent < 0) $percent = 0;
        if ($percent > 100) $percent = 100;
        $discount = round($price * $percent / 100);
        $finalPrice = $price - $discount;

        $this->json([
            'success' => true,
            'message' => $discount > 0
                ? ('Đã áp dụng mã, giảm ' . number_format($discount) . 'đ.')
                : 'Mã hợp lệ nhưng không có giảm giá.',
            'original_price' => $price,
            'discount' => $discount,
            'final_price' => $finalPrice,
            'coupon_code' => $coupon['coupon_code']
        ]);
    }
}
