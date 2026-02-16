<?php

require_once ROOT_PATH . '/models/CaptchaSettings.php';

class Captcha
{
    public static function isEnabledFor(string $context): bool
    {
        // $context: 'login', 'register', 'buy'
        $settingsModel = new CaptchaSettings();
        $config = $settingsModel->get();
        if (!$config || ($config['provider'] ?? 'none') === 'none') {
            return false;
        }

        switch ($context) {
            case 'login':
                return !empty($config['enable_login']);
            case 'register':
                return !empty($config['enable_register']);
            case 'buy':
                return !empty($config['enable_buy']);
            default:
                return false;
        }
    }

    public static function getConfig(): ?array
    {
        $settingsModel = new CaptchaSettings();
        return $settingsModel->get();
    }

    public static function verify(string $context): bool
    {
        $settingsModel = new CaptchaSettings();
        $config = $settingsModel->get();
        if (!$config) {
            return false;
        }

        $provider = $config['provider'] ?? 'none';
        if ($provider === 'none') {
            return true;
        }

        $remoteIp = $_SERVER['REMOTE_ADDR'] ?? '';

        if ($provider === 'google') {
            $secret = trim($config['google_secret_key'] ?? '');
            if ($secret === '') {
                return false;
            }
            $token = $_POST['g-recaptcha-response'] ?? '';
            if ($token === '') {
                return false;
            }

            $url = 'https://www.google.com/recaptcha/api/siteverify';
            $data = http_build_query([
                'secret' => $secret,
                'response' => $token,
                'remoteip' => $remoteIp,
            ]);

            $options = [
                'http' => [
                    'header'  => "Content-type: application/x-www-form-urlencoded\r\n",
                    'method'  => 'POST',
                    'content' => $data,
                    'timeout' => 5,
                ],
            ];

            $contextStream = stream_context_create($options);
            $result = @file_get_contents($url, false, $contextStream);
            if ($result === false) {
                return false;
            }

            $json = json_decode($result, true);
            return !empty($json['success']);
        }

        if ($provider === 'cloudflare') {
            $secret = trim($config['cf_secret_key'] ?? '');
            if ($secret === '') {
                return false;
            }
            $token = $_POST['cf-turnstile-response'] ?? '';
            if ($token === '') {
                return false;
            }

            $url = 'https://challenges.cloudflare.com/turnstile/v0/siteverify';
            $data = http_build_query([
                'secret' => $secret,
                'response' => $token,
                'remoteip' => $remoteIp,
            ]);

            $options = [
                'http' => [
                    'header'  => "Content-type: application/x-www-form-urlencoded\r\n",
                    'method'  => 'POST',
                    'content' => $data,
                    'timeout' => 5,
                ],
            ];

            $contextStream = stream_context_create($options);
            $result = @file_get_contents($url, false, $contextStream);
            if ($result === false) {
                return false;
            }

            $json = json_decode($result, true);
            return !empty($json['success']);
        }

        return false;
    }
}

