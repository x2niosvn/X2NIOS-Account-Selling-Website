<?php
/**
 * AuthController - Đăng ký, đăng nhập
 */

require_once ROOT_PATH . '/core/Controller.php';
require_once ROOT_PATH . '/models/User.php';
require_once ROOT_PATH . '/models/LoginHistory.php';
require_once ROOT_PATH . '/models/TopupSettings.php';
require_once ROOT_PATH . '/models/TopupPending.php';
require_once ROOT_PATH . '/models/TopupTransaction.php';
require_once ROOT_PATH . '/models/PasswordReset.php';
require_once ROOT_PATH . '/models/SiteSettings.php';
require_once ROOT_PATH . '/models/CaptchaSettings.php';
require_once ROOT_PATH . '/models/ReferralSettings.php';
require_once ROOT_PATH . '/core/Mailer.php';
require_once ROOT_PATH . '/core/Captcha.php';

class AuthController extends Controller
{
    private User $userModel;
    private LoginHistory $loginHistoryModel;
    private TopupSettings $topupSettingsModel;
    private TopupPending $topupPendingModel;
    private TopupTransaction $topupTransactionModel;
    private PasswordReset $passwordResetModel;
    private SiteSettings $siteSettingsModel;
    private CaptchaSettings $captchaSettingsModel;
    private ReferralSettings $referralSettingsModel;

    public function __construct()
    {
        parent::__construct();
        $this->userModel = new User();
        $this->loginHistoryModel = new LoginHistory();
        $this->topupSettingsModel = new TopupSettings();
        $this->topupPendingModel = new TopupPending();
        $this->topupTransactionModel = new TopupTransaction();
        $this->passwordResetModel = new PasswordReset();
        $this->siteSettingsModel = new SiteSettings();
        $this->captchaSettingsModel = new CaptchaSettings();
        $this->referralSettingsModel = new ReferralSettings();
    }

    public function login(): void
    {
        if (!empty($this->user)) {
            $this->redirect(url());
        }

        $error = '';
        $errorType = 'danger';
        $captchaConfig = $this->captchaSettingsModel->get() ?? null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Captcha (nếu bật cho login)
            if (Captcha::isEnabledFor('login')) {
                if (!Captcha::verify('login')) {
                    $error = 'Xác thực Captcha thất bại. Vui lòng thử lại.';
                }
            }

            $username = trim($_POST['username'] ?? '');
            $password = $_POST['password'] ?? '';

            if ($error === '' && (empty($username) || empty($password))) {
                $error = 'Vui lòng nhập đầy đủ thông tin';
            } elseif ($error === '') {
                $user = $this->userModel->findByUsername($username);
                if (!$user) {
                    $error = 'Tài khoản không tồn tại';
                } elseif ((int)$user['status'] === STATUS_UNACTIVE) {
                    $error = 'Tài khoản của bạn chưa được kích hoạt.';
                    $errorType = 'warning';
                } elseif ((int)$user['status'] !== STATUS_ACTIVE) {
                    $error = 'Tài khoản đã bị khóa';
                    $errorType = 'danger';
                } elseif (!$this->userModel->verifyPassword($password, $user['password'])) {
                    $error = 'Mật khẩu sai';
                    $errorType = 'danger';
                } else {
                    // Nếu bật 2FA qua email thì yêu cầu mã xác thực
                    if (!empty($user['twofa_email_enabled'])) {
                        $code = random_int(100000, 999999);
                        $_SESSION['2fa_user_id'] = (int)$user['id'];
                        $_SESSION['2fa_code'] = (string)$code;
                        $_SESSION['2fa_expires'] = time() + 5 * 60; // 5 phút

                        $site = $this->siteSettingsModel->get() ?? [];
                        $shopName = $site['site_title'] ?? 'X2NIOS';

                        // Render email template 2FA
                        ob_start();
                        $userForMail = $user;
                        $codeForMail = $code;
                        $shopNameForMail = $shopName;
                        require ROOT_PATH . '/views/mail/twofa_code.php';
                        $html = ob_get_clean();

                        $mailer = new Mailer();
                        $mailer->send($user['mail'], $user['username'] ?? '', 'Mã đăng nhập 2FA - ' . $shopName, $html);

                        $_SESSION['success'] = 'Đã gửi mã 2FA tới email của bạn. Vui lòng kiểm tra và nhập mã để tiếp tục.';
                        $this->redirect(url('two-factor'));
                    } else {
                        $this->loginHistoryModel->log($user['id']);
                        $_SESSION['user_id'] = $user['id'];
                        $_SESSION['user_role'] = $user['role'];
                        $this->redirect(url());
                    }
                }
            }
        }

        $this->view('auth.login', [
            'error' => $error,
            'errorType' => $errorType,
            'captchaConfig' => $captchaConfig,
        ]);
    }

    public function register(): void
    {
        if (!empty($this->user)) {
            $this->redirect(url());
        }

        $error = '';
        $captchaConfig = $this->captchaSettingsModel->get() ?? null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Captcha (nếu bật cho register)
            if (Captcha::isEnabledFor('register')) {
                if (!Captcha::verify('register')) {
                    $error = 'Xác thực Captcha thất bại. Vui lòng thử lại.';
                }
            }

            $data = [
                'name' => trim($_POST['name'] ?? ''),
                'username' => trim($_POST['username'] ?? ''),
                'mail' => trim($_POST['mail'] ?? ''),
                'password' => $_POST['password'] ?? ''
            ];

            if ($this->referralSettingsModel->isEnabled()) {
                $referralCode = strtoupper(trim($_POST['referral_code'] ?? ''));
                if ($referralCode !== '') {
                    $referrer = $this->userModel->findByReferralCode($referralCode);
                    if ($referrer && (int)$referrer['status'] === STATUS_ACTIVE) {
                        $data['referred_by'] = (int) $referrer['id'];
                    }
                }
            }

            if ($error === '') {
                // Bắt buộc đồng ý điều khoản
                if (empty($_POST['accept_terms'])) {
                    $error = 'Bạn phải đồng ý với điều khoản & chính sách trước khi đăng ký.';
                }
            }

            if ($error === '') {
                $errors = $this->userModel->validateRegister($data);
                if (!empty($errors)) {
                    $error = implode('<br>', $errors);
                } else {
                    $this->userModel->create($data);
                    $_SESSION['success'] = 'Đăng ký thành công! Vui lòng đăng nhập.';
                    $this->redirect(url('login'));
                }
            }
        }

        $referralEnabled = $this->referralSettingsModel->isEnabled();
        $refFromUrl = trim($_GET['ref'] ?? '');
        if ($refFromUrl !== '' && !isset($_POST['referral_code'])) {
            $_POST['referral_code'] = $refFromUrl;
        }

        $this->view('auth.register', [
            'error' => $error,
            'captchaConfig' => $captchaConfig,
            'referralEnabled' => $referralEnabled,
            'refFromUrl' => $refFromUrl,
        ]);
    }

    public function logout(): void
    {
        session_destroy();
        $this->redirect(url(''));
    }

    public function topup(): void
    {
        $this->requireLogin();
        $user = $this->userModel->findById($this->user['id']);
        $settings = $this->topupSettingsModel->get();
        $pendingList = [];
        $account = '';
        $bankCode = 'MB';

        if ($settings && $this->topupSettingsModel->isConfigured()) {
            $pendingList = $this->topupPendingModel->getByUser($this->user['id']);
            $account = $settings['account_number'];
            $bankCode = $settings['bank_code'] ?? 'MB';
        }

        $history = $this->topupTransactionModel->getByUser($this->user['id'], 20);

        $this->view('auth.topup', [
            'user' => $user,
            'settings' => $settings,
            'pendingList' => $pendingList,
            'account' => $account,
            'bankCode' => $bankCode,
            'history' => $history
        ]);
    }

    public function createTopupCode(): void
    {
        $this->requireLogin();
        $settings = $this->topupSettingsModel->get();
        if (!$settings || !$this->topupSettingsModel->isConfigured()) {
            $_SESSION['error'] = 'Chưa cấu hình API nạp tiền';
            $this->redirect(url('topup'));
        }

        $userId = $this->user['id'];
        $this->topupPendingModel->deleteAllByUser($userId);

        $addInfo = TopupPending::generateAddInfo();
        $this->topupPendingModel->create($userId, $addInfo, 1);
        $_SESSION['success'] = 'Đã tạo mã nạp tiền mới: ' . $addInfo;
        $this->redirect(url('topup'));
    }

    public function deleteTopupCode(): void
    {
        $this->requireLogin();
        $id = (int) ($_GET['id'] ?? 0);
        if ($id) {
            $list = $this->topupPendingModel->getByUser($this->user['id']);
            foreach ($list as $p) {
                if ((int)$p['id'] === $id) {
                    $this->topupPendingModel->deleteById($id);
                    $_SESSION['success'] = 'Đã xóa mã nạp tiền';
                    break;
                }
            }
        }
        $this->redirect(url('topup'));
    }

    // ========== Quên mật khẩu ==========

    public function forgotPassword(): void
    {
        if (!empty($this->user)) {
            $this->redirect(url());
        }

        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email'] ?? '');
            if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = 'Vui lòng nhập email hợp lệ';
            } else {
                $user = $this->userModel->findByEmail($email);

                // Luôn hiển thị thông báo thành công để tránh lộ tồn tại tài khoản
                $msg = 'Nếu email tồn tại trong hệ thống, chúng tôi đã gửi link đặt lại mật khẩu.';

                if ($user) {
                    $token = bin2hex(random_bytes(32));
                    $expiresAt = date('Y-m-d H:i:s', time() + 30 * 60); // 30 phút

                    $this->passwordResetModel->createToken((int)$user['id'], $email, $token, $expiresAt);

                    $site = $this->siteSettingsModel->get() ?? [];
                    $shopName = $site['site_title'] ?? 'X2NIOS';
                    $resetLink = url('reset-password') . '?token=' . urlencode($token);

                    // Render email template
                    ob_start();
                    $userForMail = $user;
                    $resetLinkForMail = $resetLink;
                    $shopNameForMail = $shopName;
                    require ROOT_PATH . '/views/mail/password_forgot.php';
                    $html = ob_get_clean();

                    $mailer = new Mailer();
                    $mailer->send($email, $user['username'] ?? '', 'Đặt lại mật khẩu - ' . $shopName, $html);
                }

                $_SESSION['success'] = $msg;
                $this->redirect(url('forgot-password'));
            }
        }

        $this->view('auth.forgot_password', ['error' => $error]);
    }

    public function resetPassword(): void
    {
        if (!empty($this->user)) {
            $this->redirect(url());
        }

        $token = trim($_GET['token'] ?? ($_POST['token'] ?? ''));
        if ($token === '') {
            $_SESSION['error'] = 'Link đặt lại mật khẩu không hợp lệ.';
            $this->redirect(url('forgot-password'));
        }

        $record = $this->passwordResetModel->findValidByToken($token);
        if (!$record) {
            $_SESSION['error'] = 'Link đặt lại mật khẩu đã hết hạn hoặc không hợp lệ.';
            $this->redirect(url('forgot-password'));
        }

        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $password = $_POST['password'] ?? '';
            $confirm = $_POST['password_confirmation'] ?? '';

            if (strlen($password) < 6) {
                $error = 'Mật khẩu mới phải từ 6 ký tự.';
            } elseif ($password !== $confirm) {
                $error = 'Mật khẩu xác nhận không khớp.';
            } else {
                $this->userModel->updatePassword((int)$record['user_id'], $password);
                $this->passwordResetModel->deleteById((int)$record['id']);
                $_SESSION['success'] = 'Đổi mật khẩu thành công. Vui lòng đăng nhập lại.';
                $this->redirect(url('login'));
            }
        }

        $this->view('auth.reset_password', [
            'error' => $error,
            'token' => $token
        ]);
    }

    public function twoFactor(): void
    {
        if (!empty($this->user)) {
            $this->redirect(url());
        }

        $pendingUserId = (int)($_SESSION['2fa_user_id'] ?? 0);
        $sessionCode = $_SESSION['2fa_code'] ?? null;
        $expires = $_SESSION['2fa_expires'] ?? 0;

        if ($pendingUserId <= 0 || !$sessionCode || $expires < time()) {
            $_SESSION['error'] = 'Phiên 2FA đã hết hạn hoặc không hợp lệ. Vui lòng đăng nhập lại.';
            unset($_SESSION['2fa_user_id'], $_SESSION['2fa_code'], $_SESSION['2fa_expires']);
            $this->redirect(url('login'));
        }

        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $code = trim($_POST['code'] ?? '');
            if ($code === '') {
                $error = 'Vui lòng nhập mã 2FA.';
            } elseif ($code !== (string)$sessionCode) {
                $error = 'Mã 2FA không đúng.';
            } else {
                $user = $this->userModel->findById($pendingUserId);
                if (!$user || (int)$user['status'] !== STATUS_ACTIVE) {
                    $_SESSION['error'] = 'Tài khoản không hợp lệ.';
                    unset($_SESSION['2fa_user_id'], $_SESSION['2fa_code'], $_SESSION['2fa_expires']);
                    $this->redirect(url('login'));
                }

                // Đăng nhập thành công
                unset($_SESSION['2fa_user_id'], $_SESSION['2fa_code'], $_SESSION['2fa_expires']);
                $this->loginHistoryModel->log($user['id']);
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_role'] = $user['role'];
                $this->redirect(url());
            }
        }

        $this->view('auth.two_factor', ['error' => $error]);
    }
}
