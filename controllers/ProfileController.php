<?php
/**
 * ProfileController - Hồ sơ cá nhân, đổi mật khẩu, lịch sử đăng nhập
 */

require_once ROOT_PATH . '/core/Controller.php';
require_once ROOT_PATH . '/models/User.php';
require_once ROOT_PATH . '/models/LoginHistory.php';
require_once ROOT_PATH . '/models/Favorite.php';
require_once ROOT_PATH . '/models/ReferralSettings.php';
require_once ROOT_PATH . '/models/ReferralLog.php';
require_once ROOT_PATH . '/models/Order.php';

class ProfileController extends Controller
{
    private User $userModel;
    private LoginHistory $loginHistoryModel;
    private Favorite $favoriteModel;
    private ReferralSettings $referralSettingsModel;
    private ReferralLog $referralLogModel;
    private Order $orderModel;

    public function __construct()
    {
        parent::__construct();
        $this->userModel = new User();
        $this->loginHistoryModel = new LoginHistory();
        $this->favoriteModel = new Favorite();
        $this->referralSettingsModel = new ReferralSettings();
        $this->referralLogModel = new ReferralLog();
        $this->orderModel = new Order();
    }

    public function index(): void
    {
        $this->requireLogin();
        $this->userModel->ensureReferralCode($this->user['id']);
        $user = $this->userModel->findById($this->user['id']);
        $loginHistory = $this->loginHistoryModel->getRecentByUser($this->user['id'], 5);
        $favorites = $this->favoriteModel->getByUserWithProduct($this->user['id']);

        $referralEnabled = $this->referralSettingsModel->isEnabled();
        $referralCode = $user['referral_code'] ?? '';
        $referralLink = $referralCode ? (url('register') . '?ref=' . urlencode($referralCode)) : '';
        $referralTotalEarned = $referralEnabled ? $this->referralLogModel->getTotalEarnedByReferrer($this->user['id']) : 0;
        $referralCount = $referralEnabled ? $this->referralLogModel->countReferredUsers($this->user['id']) : 0;
        $referralLogList = $referralEnabled ? $this->referralLogModel->getByReferrer($this->user['id'], 10) : [];
        $totalSpent = $this->orderModel->getTotalSpentByUser($this->user['id']);

        $errorProfile = '';
        $errorPassword = '';
        $successProfile = '';
        $successPassword = '';

        // Cập nhật thông tin cá nhân / bảo mật
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
            if ($_POST['action'] === 'profile') {
                $data = [
                    'name' => trim($_POST['name'] ?? ''),
                    'mail' => trim($_POST['mail'] ?? '')
                ];
                $errors = $this->userModel->validateProfileUpdate($data, $this->user['id']);
                if (!empty($errors)) {
                    $errorProfile = implode('<br>', $errors);
                } else {
                    $this->userModel->updateProfile($this->user['id'], $data);
                    $_SESSION['success'] = 'Cập nhật thông tin thành công!';
                    $this->redirect(url('profile'));
                }
            }
            if ($_POST['action'] === 'password') {
                $data = [
                    'current_password' => $_POST['current_password'] ?? '',
                    'new_password' => $_POST['new_password'] ?? '',
                    'confirm_password' => $_POST['confirm_password'] ?? ''
                ];
                $errors = $this->userModel->validateChangePassword($data, $user['password']);
                if (!empty($errors)) {
                    $errorPassword = implode('<br>', $errors);
                } else {
                    $this->userModel->updatePassword($this->user['id'], $data['new_password']);
                    $_SESSION['success'] = 'Đổi mật khẩu thành công!';
                    $this->redirect(url('profile'));
                }
            }
            if ($_POST['action'] === 'security') {
                $twofaEnabled = !empty($_POST['twofa_email_enabled']) ? 1 : 0;
                $this->userModel->updateSecurity($this->user['id'], ['twofa_email_enabled' => $twofaEnabled]);
                $_SESSION['success'] = 'Đã cập nhật cài đặt bảo mật.';
                $this->redirect(url('profile'));
            }
        }

        $this->view('profile.index', [
            'user' => $user,
            'loginHistory' => $loginHistory,
            'favorites' => $favorites,
            'errorProfile' => $errorProfile,
            'errorPassword' => $errorPassword,
            'referralEnabled' => $referralEnabled,
            'referralCode' => $referralCode,
            'referralLink' => $referralLink,
            'referralTotalEarned' => $referralTotalEarned,
            'referralCount' => $referralCount,
            'referralLogList' => $referralLogList,
            'totalSpent' => $totalSpent,
        ]);
    }
}
