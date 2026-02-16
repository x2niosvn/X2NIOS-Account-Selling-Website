<?php
/**
 * AdminController - Quản trị
 */

require_once ROOT_PATH . '/core/Controller.php';
require_once ROOT_PATH . '/models/User.php';
require_once ROOT_PATH . '/models/Product.php';
require_once ROOT_PATH . '/models/ProductType.php';
require_once ROOT_PATH . '/models/ProductInfo.php';
require_once ROOT_PATH . '/models/ProductVariant.php';
require_once ROOT_PATH . '/models/Order.php';
require_once ROOT_PATH . '/models/TopupSettings.php';
require_once ROOT_PATH . '/models/TopupTransaction.php';
require_once ROOT_PATH . '/models/SiteSettings.php';
require_once ROOT_PATH . '/models/SmtpSettings.php';
require_once ROOT_PATH . '/models/SmtpAccount.php';
require_once ROOT_PATH . '/models/Coupon.php';
require_once ROOT_PATH . '/models/CaptchaSettings.php';
require_once ROOT_PATH . '/models/ReferralSettings.php';
require_once ROOT_PATH . '/models/EmailTemplate.php';

class AdminController extends Controller
{
    private User $userModel;
    private Product $productModel;
    private ProductType $typeModel;
    private ProductInfo $infoModel;
    private ProductVariant $variantModel;
    private Order $orderModel;
    private TopupSettings $topupSettingsModel;
    private TopupTransaction $topupTransactionModel;
    private SiteSettings $siteSettingsModel;
    private SmtpSettings $smtpSettingsModel;
    private SmtpAccount $smtpAccountModel;
    private Coupon $couponModel;
    private CaptchaSettings $captchaSettingsModel;
    private EmailTemplate $emailTemplateModel;
    private ReferralSettings $referralSettingsModel;

    public function __construct()
    {
        parent::__construct();
        $this->requireAdmin();
        $this->userModel = new User();
        $this->productModel = new Product();
        $this->typeModel = new ProductType();
        $this->infoModel = new ProductInfo();
        $this->variantModel = new ProductVariant();
        $this->orderModel = new Order();
        $this->topupSettingsModel = new TopupSettings();
        $this->topupTransactionModel = new TopupTransaction();
        $this->siteSettingsModel = new SiteSettings();
        $this->smtpSettingsModel = new SmtpSettings();
        $this->smtpAccountModel = new SmtpAccount();
        $this->couponModel = new Coupon();
        $this->captchaSettingsModel = new CaptchaSettings();
        $this->emailTemplateModel = new EmailTemplate();
        $this->referralSettingsModel = new ReferralSettings();
    }

    public function index(): void
    {
        $userCount = $this->userModel->countAll();
        $userActiveCount = $this->userModel->countByStatus(STATUS_ACTIVE);
        $userNewToday = $this->userModel->countNewToday();

        $orderCount = $this->orderModel->countAll();
        $ordersToday = $this->orderModel->getOrdersToday();
        $ordersThisMonth = $this->orderModel->getOrdersThisMonth();
        $totalRevenue = $this->orderModel->getTotalRevenue();
        $revenueToday = $this->orderModel->getRevenueToday();
        $revenueThisMonth = $this->orderModel->getRevenueThisMonth();

        $productCount = $this->productModel->countAll();
        $productShowCount = $this->productModel->countByStatus(PRODUCT_SHOW);
        $typeCount = $this->typeModel->countAll();

        $infoAvailable = $this->infoModel->countAvailable();
        $infoSold = $this->infoModel->countSold();

        $topProducts = $this->orderModel->getTopProducts(10);
        $recentOrders = $this->orderModel->getAllOrders(1, 20);
        $revenueByDay = $this->orderModel->getRevenueByDay(14);
        $revenueByWeek = $this->orderModel->getRevenueByWeek(12);
        $revenueByMonth = $this->orderModel->getRevenueByMonth(12);
        $revenueByYear = $this->orderModel->getRevenueByYear(5);
        $couponStats = $this->orderModel->getCouponStats();

        $siteSettings = $this->siteSettingsModel->get() ?? [];
        $lowStockThreshold = max(1, min(100, (int)($siteSettings['low_stock_threshold'] ?? 2)));
        $lowStockProducts = $this->infoModel->getLowStockProducts($lowStockThreshold);

        $this->view('admin.index', [
            'user' => $this->user,
            'userCount' => $userCount,
            'userActiveCount' => $userActiveCount,
            'userNewToday' => $userNewToday,
            'orderCount' => $orderCount,
            'ordersToday' => $ordersToday,
            'ordersThisMonth' => $ordersThisMonth,
            'totalRevenue' => $totalRevenue,
            'revenueToday' => $revenueToday,
            'revenueThisMonth' => $revenueThisMonth,
            'productCount' => $productCount,
            'productShowCount' => $productShowCount,
            'typeCount' => $typeCount,
            'infoAvailable' => $infoAvailable,
            'infoSold' => $infoSold,
            'topProducts' => $topProducts,
            'recentOrders' => $recentOrders,
            'revenueByDay' => $revenueByDay,
            'revenueByWeek' => $revenueByWeek,
            'revenueByMonth' => $revenueByMonth,
            'revenueByYear' => $revenueByYear,
            'couponStats' => $couponStats,
            'lowStockProducts' => $lowStockProducts,
            'lowStockThreshold' => $lowStockThreshold,
        ]);
    }

    // ========== Product Type ==========
    public function productTypes(): void
    {
        $types = $this->typeModel->getAllWithProductCount();
        $typeCount = count($types);
        $this->view('admin.product_types', ['types' => $types, 'typeCount' => $typeCount, 'user' => $this->user]);
    }

    public function productTypeForm(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $type = $id ? $this->typeModel->findById($id) : null;
        $this->view('admin.product_type_form', ['type' => $type, 'user' => $this->user]);
    }

    public function productTypeSave(): void
    {
        $id = (int) ($_POST['id'] ?? 0);
        $name = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');

        if (empty($name)) {
            $_SESSION['error'] = 'Tên không được để trống';
            $this->redirect(url($id ? 'admin/product-type/edit/' . $id : 'admin/product-type/add'));
        }

        if ($id) {
            $this->typeModel->update($id, ['name' => $name, 'description' => $description]);
            $_SESSION['success'] = 'Cập nhật thành công';
        } else {
            $this->typeModel->insert(['name' => $name, 'description' => $description]);
            $_SESSION['success'] = 'Thêm mới thành công';
        }
        $this->redirect(url('admin/product-types'));
    }

    // ========== Coupons ==========
    public function coupons(): void
    {
        $coupons = $this->couponModel->findAll();
        $this->view('admin.coupons', ['coupons' => $coupons, 'user' => $this->user]);
    }

    public function couponForm(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $coupon = $id ? $this->couponModel->findById($id) : null;
        $this->view('admin.coupon_form', ['coupon' => $coupon, 'user' => $this->user]);
    }

    public function couponSave(): void
    {
        $id = (int) ($_POST['id'] ?? 0);
        $data = [
            'coupon_code' => trim($_POST['coupon_code'] ?? ''),
            'discount'    => (float) ($_POST['discount'] ?? 0),
            'use_limit'   => (int) ($_POST['use_limit'] ?? 0),
            'one_time'    => isset($_POST['one_time']) ? 1 : 0,
            'start_time'  => $_POST['start_time'] !== '' ? $_POST['start_time'] : null,
            'end_time'    => $_POST['end_time'] !== '' ? $_POST['end_time'] : null,
        ];

        if ($data['coupon_code'] === '') {
            $_SESSION['error'] = 'Mã giảm giá không được để trống.';
            $this->redirect(url($id ? 'admin/coupons/edit/' . $id : 'admin/coupons/add'));
        }

        if ($id) {
            $this->couponModel->update($id, $data);
            $_SESSION['success'] = 'Cập nhật mã giảm giá thành công.';
        } else {
            $this->couponModel->insert($data);
            $_SESSION['success'] = 'Thêm mã giảm giá thành công.';
        }

        $this->redirect(url('admin/coupons'));
    }

    public function couponDelete(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        if ($id) {
            $this->couponModel->delete($id);
            $_SESSION['success'] = 'Đã xóa mã giảm giá.';
        }
        $this->redirect(url('admin/coupons'));
    }

    public function productTypeDelete(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        if ($id) {
            $this->typeModel->delete($id);
            $_SESSION['success'] = 'Xóa thành công';
        }
        $this->redirect(url('admin/product-types'));
    }

    // ========== Products ==========
    public function products(): void
    {
        $products = $this->productModel->findAll();
        $types = $this->typeModel->findAll();
        $typeMap = [];
        foreach ($types as $t) $typeMap[$t['id']] = $t['name'];

        $productIds = array_column($products, 'id');
        $variantCounts = $this->variantModel->getVariantCountByProductIds($productIds);
        foreach ($products as &$p) {
            $p['type_name'] = $typeMap[$p['product_type_id']] ?? '-';
            $p['variant_count'] = $variantCounts[(int)$p['id']] ?? 0;
        }
        unset($p);
        $productCount = count($products);
        $showCount = $this->productModel->countByStatus(1);
        $this->view('admin.products', ['products' => $products, 'productCount' => $productCount, 'showCount' => $showCount, 'user' => $this->user]);
    }

    public function productForm(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $product = $id ? $this->productModel->findById($id) : null;
        $types = $this->typeModel->findAll();
        $this->view('admin.product_form', ['product' => $product, 'types' => $types, 'user' => $this->user]);
    }

    public function productSave(): void
    {
        $id = (int) ($_POST['id'] ?? 0);
        $data = [
            'name' => trim($_POST['name'] ?? ''),
            'product_type_id' => (int) ($_POST['product_type_id'] ?? 0),
            'image' => trim($_POST['image'] ?? ''),
            'description' => trim($_POST['description'] ?? ''),
            'description_image' => trim($_POST['description_image'] ?? ''),
            'status' => (int) ($_POST['status'] ?? 1)
        ];

        if (empty($data['name']) || $data['product_type_id'] <= 0) {
            $_SESSION['error'] = 'Tên và loại sản phẩm không được để trống';
            $this->redirect(url($id ? 'admin/product/edit/' . $id : 'admin/product/add'));
        }

        if ($id) {
            $this->productModel->update($id, $data);
            $_SESSION['success'] = 'Cập nhật thành công';
        } else {
            $this->productModel->insert($data);
            $_SESSION['success'] = 'Thêm mới thành công';
        }
        $this->redirect(url('admin/products'));
    }

    public function productDelete(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        if ($id) {
            $this->productModel->delete($id);
            $_SESSION['success'] = 'Xóa thành công';
        }
        $this->redirect(url('admin/products'));
    }

    public function productToggleStatus(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        if ($id) {
            $p = $this->productModel->findById($id);
            if ($p) {
                $cur = (int)($p['status'] ?? 1);
                $newStatus = $cur === PRODUCT_SHOW ? PRODUCT_HIDE : PRODUCT_SHOW;
                $this->productModel->update($id, ['status' => $newStatus]);
                $_SESSION['success'] = $newStatus === PRODUCT_SHOW ? 'Đã bật hiển thị sản phẩm' : 'Đã ẩn sản phẩm';
            }
        }
        $this->redirect(url('admin/products'));
    }

    // ========== Product Info ==========
    public function productInfos(): void
    {
        $productId = (int) ($_GET['product_id'] ?? 0);
        $variantId = !empty($_GET['variant_id']) ? (int) $_GET['variant_id'] : null;
        $product = $productId ? $this->productModel->findById($productId) : null;

        if (!$product) {
            $_SESSION['error'] = 'Sản phẩm không tồn tại';
            $this->redirect(url('admin/products'));
        }

        // Bắt buộc chọn gói - quản lý tài khoản riêng từng gói
        if (!$variantId) {
            $this->redirect(url('admin/product/' . $productId . '/variants'));
        }

        $variant = $this->variantModel->findById($variantId);
        if (!$variant || (int)$variant['product_id'] !== $productId) {
            $_SESSION['error'] = 'Gói không hợp lệ';
            $this->redirect(url('admin/product/' . $productId . '/variants'));
        }

        $infos = $this->infoModel->getByProduct($productId, $variantId);

        $this->view('admin.product_infos', [
            'product' => $product,
            'infos' => $infos,
            'variant' => $variant,
            'variantId' => $variantId,
            'user' => $this->user
        ]);
    }

    public function productInfoForm(): void
    {
        $productId = (int) ($_GET['product_id'] ?? 0);
        $id = (int) ($_GET['id'] ?? 0);
        $presetVariantId = (int) ($_GET['variant_id'] ?? 0);
        $product = $productId ? $this->productModel->findById($productId) : null;
        $info = $id ? $this->infoModel->findById($id) : null;

        if (!$product) {
            $_SESSION['error'] = 'Sản phẩm không tồn tại';
            $this->redirect(url('admin/products'));
        }

        $variants = $this->variantModel->getByProduct($productId);

        $this->view('admin.product_info_form', [
            'product' => $product,
            'info' => $info,
            'variants' => $variants,
            'presetVariantId' => $presetVariantId,
            'user' => $this->user
        ]);
    }

    public function productInfoSave(): void
    {
        $productId = (int) ($_POST['product_id'] ?? 0);
        $id = (int) ($_POST['id'] ?? 0);
        $variantId = trim($_POST['variant_id'] ?? '');
        $variants = $this->variantModel->getByProduct($productId);

        $rawData = trim($_POST['data'] ?? '');
        $status = (int) ($_POST['status'] ?? 1);
        $variantIdValue = $variantId !== '' ? (int) $variantId : null;

        if ($productId <= 0 || $rawData === '') {
            $_SESSION['error'] = 'Dữ liệu không hợp lệ';
            $this->redirect(url('admin/product/' . $productId . '/variants'));
        }
        if (!empty($variants) && $variantIdValue === null) {
            $_SESSION['error'] = 'Vui lòng chọn gói sản phẩm';
            $this->redirect(url($id ? 'admin/product/' . $productId . '/info/edit/' . $id : 'admin/product/' . $productId . '/info/add'));
        }

        if ($id) {
            // Khi sửa thì giữ nguyên nội dung (có thể là 1 dòng hoặc nhiều dòng)
            $data = [
                'data' => $rawData,
                'variant_id' => $variantIdValue,
                'status' => $status,
            ];
            $this->infoModel->update($id, $data);
            $_SESSION['success'] = 'Cập nhật thành công';
        } else {
            // Khi thêm mới: mỗi dòng trong textarea sẽ là 1 tài khoản riêng
            $lines = preg_split("/\r\n|\r|\n/", $rawData);
            $lines = array_map('trim', $lines);
            $lines = array_filter($lines, function ($line) {
                return $line !== '';
            });

            if (empty($lines)) {
                $_SESSION['error'] = 'Dữ liệu không hợp lệ';
                $this->redirect(url('admin/product/' . $productId . '/variants'));
            }

            foreach ($lines as $line) {
                $data = [
                    'product_id' => $productId,
                    'data' => $line,
                    'variant_id' => $variantIdValue,
                    'status' => $status,
                ];
                $this->infoModel->insert($data);
            }

            $_SESSION['success'] = 'Đã thêm ' . count($lines) . ' tài khoản thành công';
        }
        $redirectUrl = $variantIdValue ? url('admin/product/' . $productId . '/infos') . '?variant_id=' . $variantIdValue : url('admin/product/' . $productId . '/variants');
        $this->redirect($redirectUrl);
    }

    public function productInfoDelete(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $productId = (int) ($_GET['product_id'] ?? 0);
        $variantId = !empty($_GET['variant_id']) ? (int) $_GET['variant_id'] : null;
        if ($id) {
            $this->infoModel->delete($id);
            $_SESSION['success'] = 'Xóa thành công';
        }
        $redirectUrl = $variantId ? url('admin/product/' . $productId . '/infos') . '?variant_id=' . $variantId : url('admin/product/' . $productId . '/variants');
        $this->redirect($redirectUrl);
    }

    // ========== Product Variant (gói: 1 tháng, 1 tuần, 1 ngày...) ==========
    public function productVariants(): void
    {
        $productId = (int) ($_GET['product_id'] ?? 0);
        $product = $productId ? $this->productModel->findById($productId) : null;
        $variants = $product ? $this->variantModel->getByProduct($productId, false) : [];
        $variantStock = $product ? $this->infoModel->getAvailableCountByVariant($productId) : [];

        foreach ($variants as &$v) {
            $v['available_count'] = (int) ($variantStock[$v['id']] ?? 0);
        }

        $this->view('admin.product_variants', [
            'product' => $product,
            'variants' => $variants,
            'user' => $this->user
        ]);
    }

    public function productVariantForm(): void
    {
        $productId = (int) ($_GET['product_id'] ?? 0);
        $id = (int) ($_GET['id'] ?? 0);
        $product = $productId ? $this->productModel->findById($productId) : null;
        $variant = $id ? $this->variantModel->findById($id) : null;

        if (!$product) {
            $_SESSION['error'] = 'Sản phẩm không tồn tại';
            $this->redirect(url('admin/products'));
        }

        $this->view('admin.product_variant_form', [
            'product' => $product,
            'variant' => $variant,
            'user' => $this->user
        ]);
    }

    public function productVariantSave(): void
    {
        $productId = (int) ($_POST['product_id'] ?? 0);
        $id = (int) ($_POST['id'] ?? 0);
        $data = [
            'product_id' => $productId,
            'name' => trim($_POST['name'] ?? ''),
            'price' => (float) ($_POST['price'] ?? 0),
            'sort_order' => (int) ($_POST['sort_order'] ?? 0),
            'description_after_buy' => trim($_POST['description_after_buy'] ?? '')
        ];

        if ($productId <= 0 || empty($data['name'])) {
            $_SESSION['error'] = 'Dữ liệu không hợp lệ';
            $this->redirect(url('admin/product/' . $productId . '/variants'));
        }

        if ($id) {
            unset($data['product_id']);
            $this->variantModel->update($id, $data);
            $_SESSION['success'] = 'Cập nhật thành công';
        } else {
            $this->variantModel->insert($data);
            $_SESSION['success'] = 'Thêm mới thành công';
        }
        $this->redirect(url('admin/product/' . $productId . '/variants'));
    }

    public function productVariantDelete(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $productId = (int) ($_GET['product_id'] ?? 0);
        if ($id) {
            $this->variantModel->delete($id);
            $_SESSION['success'] = 'Xóa thành công';
        }
        $this->redirect(url('admin/product/' . $productId . '/variants'));
    }

    public function productVariantToggleStatus(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $productId = (int) ($_GET['product_id'] ?? 0);
        if ($id && $productId) {
            $v = $this->variantModel->findById($id);
            if ($v && (int)$v['product_id'] === $productId) {
                $cur = (int)($v['status'] ?? 1);
                $newStatus = $cur === VARIANT_SHOW ? VARIANT_HIDE : VARIANT_SHOW;
                $this->variantModel->update($id, ['status' => $newStatus]);
                $_SESSION['success'] = $newStatus === VARIANT_SHOW ? 'Đã bật hiển thị gói' : 'Đã ẩn gói';
            }
        }
        $this->redirect(url('admin/product/' . $productId . '/variants'));
    }

    // ========== Users ==========
    public function users(): void
    {
        $users = $this->userModel->findAll();
        $userCount = count($users);
        $activeCount = $this->userModel->countByStatus(STATUS_ACTIVE);
        $bannedCount = $this->userModel->countByStatus(STATUS_BAN);
        $this->view('admin.users', ['users' => $users, 'userCount' => $userCount, 'activeCount' => $activeCount, 'bannedCount' => $bannedCount, 'user' => $this->user]);
    }

    public function userToggleStatus(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        if ($id && $id != $this->user['id']) {
            $u = $this->userModel->findById($id);
            if ($u) {
                $newStatus = (int)$u['status'] === STATUS_ACTIVE ? STATUS_BAN : STATUS_ACTIVE;
                $this->userModel->update($id, ['status' => $newStatus]);
                $_SESSION['success'] = $newStatus === STATUS_BAN ? 'Đã khóa tài khoản' : 'Đã kích hoạt tài khoản';
            }
        }
        $this->redirect(url('admin/users'));
    }

    public function userUpdateRole(): void
    {
        $id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
        $role = (int) ($_POST['role'] ?? 0);
        if ($id && $id != $this->user['id'] && in_array($role, [ROLE_USER, ROLE_SUPPORT, ROLE_ADMIN])) {
            $u = $this->userModel->findById($id);
            if ($u) {
                $this->userModel->update($id, ['role' => $role]);
                $_SESSION['success'] = 'Đã cập nhật role';
            }
        }
        $this->redirect(url('admin/users'));
    }

    public function userAddBalance(): void
    {
        $id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
        $amount = (float) ($_POST['amount'] ?? 0);
        if ($id && $amount != 0) {
            $u = $this->userModel->findById($id);
            if ($u) {
                $this->userModel->updateBalance($id, $amount);
                $_SESSION['success'] = $amount > 0 ? 'Đã cộng ' . number_format($amount) . 'đ' : 'Đã trừ ' . number_format(abs($amount)) . 'đ';
            }
        }
        $this->redirect(url('admin/users'));
    }

    // ========== Orders ==========
    public function orders(): void
    {
        $search = trim($_GET['search'] ?? '');
        if ($search !== '') {
            $orders = $this->orderModel->searchAll($search);
            $isSearch = true;
        } else {
            $orders = $this->orderModel->getAllForAdmin(2000);
            $isSearch = false;
        }
        $total = $this->orderModel->countAll();
        $totalRevenue = $this->orderModel->getTotalRevenue();
        $revenueToday = $this->orderModel->getRevenueToday();
        $ordersToday = $this->orderModel->getOrdersToday();

        $this->view('admin.orders', [
            'orders' => $orders,
            'total' => $total,
            'totalRevenue' => $totalRevenue,
            'revenueToday' => $revenueToday,
            'ordersToday' => $ordersToday,
            'search' => $search,
            'isSearch' => $isSearch,
            'user' => $this->user
        ]);
    }

    /**
     * Export đơn hàng ra CSV (lọc theo từ ngày - đến ngày)
     */
    public function exportOrders(): void
    {
        $from = trim($_GET['from'] ?? '');
        $to = trim($_GET['to'] ?? '');
        if ($from === '' || $to === '') {
            $_SESSION['error'] = 'Chọn khoảng ngày (Từ ngày - Đến ngày)';
            $this->redirect(url('admin/orders'));
        }
        $fromDate = date('Y-m-d', strtotime($from));
        $toDate = date('Y-m-d', strtotime($to));
        if ($fromDate !== $from || $toDate !== $to) {
            $_SESSION['error'] = 'Ngày không hợp lệ';
            $this->redirect(url('admin/orders'));
        }
        $orders = $this->orderModel->getForExport($fromDate, $toDate);
        $filename = 'don-hang-' . $fromDate . '_' . $toDate . '.csv';
        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Pragma: no-cache');
        header('Expires: 0');
        $out = fopen('php://output', 'w');
        fprintf($out, "\xEF\xBB\xBF");
        fputcsv($out, ['ID', 'Ngày', 'Username', 'Email', 'Sản phẩm', 'Gói', 'Giá', 'Mã GG', 'Giảm', 'Nội dung'], ';');
        foreach ($orders as $o) {
            fputcsv($out, [
                $o['id'],
                date('d/m/Y H:i', strtotime($o['create_time'])),
                $o['username'] ?? '',
                $o['mail'] ?? '',
                $o['product_name'] ?? '',
                $o['variant_name'] ?? '',
                $o['price'] ?? 0,
                $o['coupon_code'] ?? '',
                $o['discount'] ?? 0,
                str_replace(["\r", "\n"], ' ', $o['content'] ?? ''),
            ], ';');
        }
        fclose($out);
        exit;
    }

    // ========== Cài đặt web ==========
    public function siteSettings(): void
    {
        $settings = $this->siteSettingsModel->get() ?? [];
        $defaults = [
            'site_title' => 'X2NIOS',
            'site_description' => '',
            'site_keywords' => '',
            'home_title' => 'Mua tài khoản giá rẻ',
            'home_subtitle' => 'Netflix, Spotify, Game và nhiều tài khoản khác với giá ưu đãi',
            'social_facebook' => '',
            'social_telegram' => '',
            'social_zalo' => '',
            'social_discord' => '',
            'social_twitter' => '',
            'social_youtube' => '',
            'social_tiktok' => '',
            'logo_url' => '',
            'favicon_url' => '',
            'banner_enabled' => 0,
            'banner_left_type' => 'image',
            'banner_left_image_url' => '',
            'banner_left_link' => '',
            'banner_left_html' => '',
            'banner_right_type' => 'image',
            'banner_right_image_url' => '',
            'banner_right_link' => '',
            'banner_right_html' => '',
            'announcement_enabled' => 0,
            'announcement_content' => '',
        ];
        $settings = array_merge($defaults, $settings);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->siteSettingsModel->save([
                'site_title' => trim($_POST['site_title'] ?? ''),
                'site_description' => trim($_POST['site_description'] ?? ''),
                'site_keywords' => trim($_POST['site_keywords'] ?? ''),
                'home_title' => trim($_POST['home_title'] ?? ''),
                'home_subtitle' => trim($_POST['home_subtitle'] ?? ''),
                'social_facebook' => trim($_POST['social_facebook'] ?? ''),
                'social_telegram' => trim($_POST['social_telegram'] ?? ''),
                'social_zalo' => trim($_POST['social_zalo'] ?? ''),
                'social_discord' => trim($_POST['social_discord'] ?? ''),
                'social_twitter' => trim($_POST['social_twitter'] ?? ''),
                'social_youtube' => trim($_POST['social_youtube'] ?? ''),
                'social_tiktok' => trim($_POST['social_tiktok'] ?? ''),
                'logo_url' => trim($_POST['logo_url'] ?? ''),
                'favicon_url' => trim($_POST['favicon_url'] ?? ''),
                'banner_enabled' => !empty($_POST['banner_enabled']) ? 1 : 0,
                'banner_left_type' => ($_POST['banner_left_type'] ?? 'image') === 'html' ? 'html' : 'image',
                'banner_left_image_url' => trim($_POST['banner_left_image_url'] ?? ''),
                'banner_left_link' => trim($_POST['banner_left_link'] ?? ''),
                'banner_left_html' => trim($_POST['banner_left_html'] ?? ''),
                'banner_right_type' => ($_POST['banner_right_type'] ?? 'image') === 'html' ? 'html' : 'image',
                'banner_right_image_url' => trim($_POST['banner_right_image_url'] ?? ''),
                'banner_right_link' => trim($_POST['banner_right_link'] ?? ''),
                'banner_right_html' => trim($_POST['banner_right_html'] ?? ''),
                'announcement_enabled' => !empty($_POST['announcement_enabled']) ? 1 : 0,
                'announcement_content' => trim($_POST['announcement_content'] ?? ''),
            ]);
            $_SESSION['success'] = 'Đã lưu cài đặt web';
            $this->redirect(url('admin/site-settings'));
        }

        $this->view('admin.site_settings', [
            'settings' => $settings,
            'user' => $this->user
        ]);
    }

    // ========== Cài đặt Cron ==========
    public function cronSettings(): void
    {
        $settings = $this->siteSettingsModel->get() ?? [];
        $defaults = [
            'low_stock_threshold' => 2,
            'discord_webhook_url' => '',
            'cron_stock_token' => '',
            'cron_topup_secret' => '',
            'cron_support_token' => '',
            'ticket_auto_close_days' => 1,
            'cron_support_notify_token' => '',
        ];
        $settings = array_merge($defaults, $settings);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Token cron kiểm tra hàng
            $cronToken = trim($_POST['cron_stock_token'] ?? '');
            if (!empty($_POST['regenerate_cron_token'])) $cronToken = '';
            if ($cronToken === '' && !empty($settings['cron_stock_token']) && empty($_POST['regenerate_cron_token'])) $cronToken = $settings['cron_stock_token'];
            if ($cronToken === '') $cronToken = bin2hex(random_bytes(16));

            // Key cron nạp tiền
            $topupSecret = trim($_POST['cron_topup_secret'] ?? '');
            if ($topupSecret === '' && !empty($settings['cron_topup_secret'])) $topupSecret = $settings['cron_topup_secret'];
            if ($topupSecret === '') $topupSecret = bin2hex(random_bytes(16));

            // Token cron auto close ticket
            $supportToken = trim($_POST['cron_support_token'] ?? '');
            if ($supportToken === '' && !empty($settings['cron_support_token'])) $supportToken = $settings['cron_support_token'];
            if ($supportToken === '') $supportToken = bin2hex(random_bytes(16));

            // Token cron thông báo support
            $supportNotifyToken = trim($_POST['cron_support_notify_token'] ?? '');
            if ($supportNotifyToken === '' && !empty($settings['cron_support_notify_token'])) $supportNotifyToken = $settings['cron_support_notify_token'];
            if ($supportNotifyToken === '') $supportNotifyToken = bin2hex(random_bytes(16));

            $this->siteSettingsModel->updateCron([
                'low_stock_threshold' => max(1, min(100, (int) ($_POST['low_stock_threshold'] ?? 2))),
                'discord_webhook_url' => trim($_POST['discord_webhook_url'] ?? ''),
                'cron_stock_token' => $cronToken,
                'cron_topup_secret' => $topupSecret,
                'cron_support_token' => $supportToken,
                'ticket_auto_close_days' => max(1, min(30, (int)($_POST['ticket_auto_close_days'] ?? 1))),
                'cron_support_notify_token' => $supportNotifyToken,
            ]);
            $_SESSION['success'] = 'Đã lưu cài đặt Cron';
            $this->redirect(url('admin/cron-settings'));
        }

        $this->view('admin.cron_settings', [
            'settings' => $settings,
            'user' => $this->user
        ]);
    }

    // ========== Topup API ==========
    public function topupSettings(): void
    {
        $settings = $this->topupSettingsModel->get() ?? [];
        $settings = array_merge(['account_number' => '', 'api_token' => '', 'bank_code' => 'MB'], $settings);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'account_number' => trim($_POST['account_number'] ?? ''),
                'api_token' => trim($_POST['api_token'] ?? ''),
                'bank_code' => trim($_POST['bank_code'] ?? 'MB') ?: 'MB'
            ];
            $this->topupSettingsModel->save($data);
            $_SESSION['success'] = 'Đã lưu cấu hình API nạp tiền';
            $this->redirect(url('admin/topup-settings'));
        }

        $this->view('admin.topup_settings', [
            'settings' => $settings,
            'user' => $this->user
        ]);
    }

    // ========== SMTP ==========
    public function smtpSettings(): void
    {
        $settings = $this->smtpSettingsModel->get() ?? [];
        $defaults = [
            'host' => '',
            'port' => 587,
            'username' => '',
            'password' => '',
            'encryption' => 'tls',
            'from_email' => '',
            'from_name' => '',
            'auth' => 1,
        ];
        $settings = array_merge($defaults, $settings);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'host' => trim($_POST['host'] ?? ''),
                'port' => (int) ($_POST['port'] ?? 587),
                'username' => trim($_POST['username'] ?? ''),
                'password' => trim($_POST['password'] ?? ''),
                'encryption' => trim($_POST['encryption'] ?? 'tls'),
                'from_email' => trim($_POST['from_email'] ?? ''),
                'from_name' => trim($_POST['from_name'] ?? ''),
                'auth' => isset($_POST['auth']) ? 1 : 0,
            ];

            // Lưu cấu hình trước
            $this->smtpSettingsModel->save($data);

            // Xử lý list SMTP accounts (mỗi dòng: username|apppassword|fromemail|fromname)
            $rawList = trim($_POST['smtp_accounts'] ?? '');
            $rows = [];
            if ($rawList !== '') {
                $lines = preg_split('/\r\n|\r|\n/', $rawList);
                foreach ($lines as $line) {
                    $line = trim($line);
                    if ($line === '') continue;
                    $parts = explode('|', $line);
                    if (count($parts) < 4) continue;
                    $rows[] = [
                        'username' => $parts[0],
                        'password' => $parts[1],
                        'from_email' => $parts[2],
                        'from_name' => $parts[3],
                    ];
                }
            }
            $this->smtpAccountModel->replaceAccounts($rows);

            // Nếu bấm nút test, gửi mail test luôn
            if (!empty($_POST['test_smtp'])) {
                $testEmail = trim($_POST['test_email'] ?? '');
                if ($testEmail === '') {
                    $_SESSION['error'] = 'Vui lòng nhập email nhận mail test.';
                } else {
                    require_once ROOT_PATH . '/core/Mailer.php';
                    $mailer = new Mailer();
                    $ok = $mailer->send(
                        $testEmail,
                        $this->user['username'] ?? 'Admin',
                        'Test SMTP từ hệ thống',
                        '<p>Đây là email test SMTP từ hệ thống <strong>X2NIOS</strong>.</p><p>Nếu bạn nhận được email này, cấu hình SMTP đang hoạt động bình thường.</p>'
                    );
                    if ($ok) {
                        $_SESSION['success'] = 'Đã lưu cấu hình và gửi mail test thành công.';
                    } else {
                        $_SESSION['error'] = 'Không gửi được mail test. Vui lòng kiểm tra lại cấu hình SMTP.';
                    }
                }
            } else {
                $_SESSION['success'] = 'Đã lưu cấu hình SMTP';
            }

            $this->redirect(url('admin/smtp-settings'));
        }

        $accounts = $this->smtpAccountModel->getAllWithTodayStats();

        $this->view('admin.smtp_settings', [
            'settings' => $settings,
            'accounts' => $accounts,
            'user' => $this->user
        ]);
    }

    // ========== CAPTCHA ==========
    public function captchaSettings(): void
    {
        $settings = $this->captchaSettingsModel->get() ?? [];
        $defaults = [
            'provider' => 'none',
            'google_site_key' => '',
            'google_secret_key' => '',
            'cf_site_key' => '',
            'cf_secret_key' => '',
            'enable_login' => 0,
            'enable_register' => 0,
            'enable_buy' => 0,
        ];
        $settings = array_merge($defaults, $settings);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'provider' => $_POST['provider'] ?? 'none',
                'google_site_key' => $_POST['google_site_key'] ?? '',
                'google_secret_key' => $_POST['google_secret_key'] ?? '',
                'cf_site_key' => $_POST['cf_site_key'] ?? '',
                'cf_secret_key' => $_POST['cf_secret_key'] ?? '',
                'enable_login' => isset($_POST['enable_login']) ? 1 : 0,
                'enable_register' => isset($_POST['enable_register']) ? 1 : 0,
                'enable_buy' => isset($_POST['enable_buy']) ? 1 : 0,
            ];

            $this->captchaSettingsModel->save($data);
            $_SESSION['success'] = 'Đã lưu cấu hình Captcha';
            $this->redirect(url('admin/captcha-settings'));
        }

        $this->view('admin.captcha_settings', [
            'settings' => $settings,
            'user' => $this->user
        ]);
    }

    // ========== Email templates ==========
    public function emailTemplates(): void
    {
        $items = $this->emailTemplateModel->findAll();

        // Nếu chưa có mẫu nào, seed mặc định
        if (empty($items)) {
            $now = date('Y-m-d H:i:s');
            $this->emailTemplateModel->insert([
                'template_key' => 'ticket_reply_user',
                'name' => 'Thông báo support trả lời ticket',
                'subject' => '[X2NIOS] Support đã trả lời ticket #{{ticket_id}}',
                'body_html' => '<p>Xin chào {{username}},</p><p>Support đã trả lời ticket <strong>#{{ticket_id}}</strong> cho sản phẩm <strong>{{product_name}}</strong>.</p><p>Nội dung trả lời:</p><blockquote>{{reply_message}}</blockquote><p>Bạn có thể xem chi tiết và phản hồi lại tại đây: <a href="{{ticket_url}}">{{ticket_url}}</a></p><p>Trân trọng,<br>X2NIOS</p>',
                'is_active' => 1,
                'updated_at' => $now,
            ]);
            $this->emailTemplateModel->insert([
                'template_key' => 'order_status_changed_user',
                'name' => 'Thông báo đổi trạng thái đơn hàng',
                'subject' => '[X2NIOS] Đơn hàng #{{order_id}} đã chuyển sang trạng thái {{status_label}}',
                'body_html' => '<p>Xin chào {{username}},</p><p>Đơn hàng <strong>#{{order_id}}</strong> của bạn cho sản phẩm <strong>{{product_name}}</strong> đã được cập nhật trạng thái: <strong>{{status_label}}</strong>.</p><p>Bạn có thể xem chi tiết đơn hàng tại đây: <a href="{{orders_url}}">{{orders_url}}</a></p><p>Trân trọng,<br>X2NIOS</p>',
                'is_active' => 0,
                'updated_at' => $now,
            ]);
            $items = $this->emailTemplateModel->findAll();
        }

        $tpl = null;
        $editId = (int)($_GET['edit'] ?? 0);
        if ($editId > 0) {
            $tpl = $this->emailTemplateModel->findById($editId);
        } elseif (!empty($items)) {
            // Mặc định chọn mẫu đầu tiên để chỉnh sửa
            $tpl = $items[0];
            $editId = (int)$tpl['id'];
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = (int)($_POST['id'] ?? 0);
            $name = trim((string)($_POST['name'] ?? ''));
            $subject = trim((string)($_POST['subject'] ?? ''));
            $bodyHtml = (string)($_POST['body_html'] ?? '');
            $isActive = isset($_POST['is_active']) ? 1 : 0;

            if ($id <= 0 || $name === '' || $subject === '' || $bodyHtml === '') {
                $_SESSION['error'] = 'Vui lòng chọn mẫu và không để trống tên, tiêu đề, nội dung.';
                $this->redirect(url('admin/email-templates'));
            }

            $this->emailTemplateModel->update($id, [
                'name' => $name,
                'subject' => $subject,
                'body_html' => $bodyHtml,
                'is_active' => $isActive,
            ]);
            $_SESSION['success'] = 'Đã cập nhật mẫu email.';
            $this->redirect(url('admin/email-templates?edit=' . $id));
        }

        $this->view('admin.email_templates', [
            'items' => $items,
            'template' => $tpl,
            'user' => $this->user,
        ]);
    }

    public function referralSettings(): void
    {
        $settings = $this->referralSettingsModel->get() ?? [];
        $defaults = [
            'enabled' => 1,
            'first_discount_percent' => 10,
            'referrer_bonus_percent' => 5,
        ];
        $settings = array_merge($defaults, $settings);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'enabled' => isset($_POST['enabled']) ? 1 : 0,
                'first_discount_percent' => (float)($_POST['first_discount_percent'] ?? 10),
                'referrer_bonus_percent' => (float)($_POST['referrer_bonus_percent'] ?? 5),
            ];
            $this->referralSettingsModel->save($data);
            $_SESSION['success'] = 'Đã lưu cấu hình giới thiệu';
            $this->redirect(url('admin/referral-settings'));
        }

        $this->view('admin.referral_settings', [
            'settings' => $settings,
            'user' => $this->user
        ]);
    }

    public function topupHistory(): void
    {
        $search = trim($_GET['search'] ?? '');
        if ($search !== '') {
            $transactions = $this->topupTransactionModel->searchAll($search);
            $isSearch = true;
        } else {
            $transactions = $this->topupTransactionModel->getAllForAdmin(2000);
            $isSearch = false;
        }
        $totalCount = $this->topupTransactionModel->countAll();

        $this->view('admin.topup_history', [
            'transactions' => $transactions,
            'totalCount' => $totalCount,
            'search' => $search,
            'isSearch' => $isSearch,
            'user' => $this->user
        ]);
    }
}
