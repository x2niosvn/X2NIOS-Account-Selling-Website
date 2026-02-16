<?php

require_once ROOT_PATH . '/models/SmtpSettings.php';
require_once ROOT_PATH . '/models/SmtpAccount.php';
require_once ROOT_PATH . '/core/SMTP/class.phpmailer.php';
require_once ROOT_PATH . '/core/SMTP/class.smtp.php';

class Mailer
{
    private SmtpSettings $settingsModel;
    private SmtpAccount $accountModel;

    public function __construct()
    {
        $this->settingsModel = new SmtpSettings();
        $this->accountModel = new SmtpAccount();
    }

    /**
     * Gửi email đơn giản bằng SMTP cấu hình trong admin.
     *
     * @param string $toEmail
     * @param string $toName
     * @param string $subject
     * @param string $htmlBody
     * @param string|null $altBody
     * @return bool
     */
    public function send(string $toEmail, string $toName, string $subject, string $htmlBody, ?string $altBody = null): bool
    {
        $config = $this->settingsModel->get() ?? [];

        if (empty($config['host'])) {
            return false;
        }

        // Thử lấy 1 tài khoản SMTP trong pool (xoay vòng, giới hạn 290 mail/ngày)
        $account = $this->accountModel->getAvailableAccount(290);

        // Nếu có account riêng, override username/password/from theo account.
        if ($account) {
            $config['username'] = $account['username'];
            $config['password'] = $account['password'];
            $config['from_email'] = $account['from_email'];
            $config['from_name'] = $account['from_name'];
            $config['auth'] = 1; // luôn bật auth cho account
        }

        if (empty($config['from_email'])) {
            return false;
        }

        // Thư viện PHPMailer đang dùng là bản cũ (không namespace)
        $mail = new PHPMailer(true);

        try {
            $mail->isSMTP();
            $mail->Host = $config['host'];
            $mail->Port = (int)($config['port'] ?? 587);

            $enc = $config['encryption'] ?? 'tls';
            if ($enc === 'ssl') {
                $mail->SMTPSecure = 'ssl';
            } elseif ($enc === 'tls') {
                $mail->SMTPSecure = 'tls';
            } else {
                $mail->SMTPSecure = '';
            }

            $mail->SMTPAuth = !empty($config['auth']);
            if ($mail->SMTPAuth) {
                $mail->Username = $config['username'] ?? '';
                $mail->Password = $config['password'] ?? '';
            }

            $fromEmail = $config['from_email'] ?? '';
            $fromName = $config['from_name'] ?? '';

            $mail->CharSet = 'UTF-8';
            $mail->setFrom($fromEmail, $fromName !== '' ? $fromName : $fromEmail);
            $mail->addAddress($toEmail, $toName);

            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body = $htmlBody;
            $mail->AltBody = $altBody ?: strip_tags($htmlBody);

            $mail->send();

            // Nếu gửi bằng account trong pool, tăng bộ đếm daily_sent
            if (!empty($account['id'])) {
                $this->accountModel->incrementDailySent((int)$account['id']);
            }

            return true;
        } catch (\Exception $e) {
            // Có thể log $e->getMessage() nếu cần
            return false;
        }
    }
}

