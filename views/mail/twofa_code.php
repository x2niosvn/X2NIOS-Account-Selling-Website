<?php
/**
 * Template email mã 2FA đăng nhập
 *
 * Biến:
 * - $userForMail
 * - $codeForMail
 * - $shopNameForMail
 */

$username = htmlspecialchars($userForMail['username'] ?? '');
$shopName = htmlspecialchars($shopNameForMail ?? 'X2NIOS');
$code = htmlspecialchars($codeForMail ?? '');
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Mã đăng nhập 2FA - <?= $shopName ?></title>
</head>
<body style="margin:0;padding:0;background:#0f172a;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif;">
<table width="100%" cellpadding="0" cellspacing="0" style="background:radial-gradient(circle at top,#1d4ed8 0,#020617 55%,#000 100%);padding:28px 0;">
    <tr>
        <td align="center">
            <table cellpadding="0" cellspacing="0" width="100%" style="max-width:540px;background:rgba(15,23,42,0.96);border-radius:18px;overflow:hidden;box-shadow:0 20px 60px rgba(15,23,42,0.9);border:1px solid rgba(148,163,184,0.4);">
                <tr>
                    <td style="padding:20px 24px 16px 24px;border-bottom:1px solid rgba(148,163,184,0.3);">
                        <div style="font-size:12px;letter-spacing:0.18em;text-transform:uppercase;color:#a5b4fc;opacity:0.9;">MÃ ĐĂNG NHẬP 2 BƯỚC</div>
                        <div style="font-size:18px;font-weight:700;margin-top:6px;color:#e5e7eb;"><?= $shopName ?></div>
                    </td>
                </tr>
                <tr>
                    <td style="padding:18px 24px 10px 24px;">
                        <p style="margin:0 0 10px 0;font-size:14px;color:#e5e7eb;">
                            Xin chào <strong><?= $username ?></strong>,
                        </p>
                        <p style="margin:0 0 14px 0;font-size:13px;color:#cbd5f5;line-height:1.5;">
                            Đây là mã xác thực 2 bước để đăng nhập vào tài khoản của bạn trên <strong><?= $shopName ?></strong>. Vui lòng nhập mã này trên màn hình đăng nhập để tiếp tục.
                        </p>
                    </td>
                </tr>
                <tr>
                    <td style="padding:0 24px 16px 24px;" align="center">
                        <div style="display:inline-block;border-radius:14px;background:radial-gradient(circle at top,#22c55e 0,#15803d 45%,#052e16 100%);padding:10px 26px;border:1px solid rgba(22,163,74,0.7);box-shadow:0 12px 35px rgba(34,197,94,0.6);">
                            <div style="font-size:12px;color:rgba(226,232,240,0.9);margin-bottom:2px;text-transform:uppercase;letter-spacing:0.16em;">Mã 2FA của bạn</div>
                            <div style="font-size:26px;font-weight:800;letter-spacing:0.4em;color:#f9fafb;text-align:center;"><?= $code ?></div>
                        </div>
                        <p style="margin:10px 0 0 0;font-size:12px;color:#9ca3af;">
                            Mã có hiệu lực trong <strong>5 phút</strong>. Không chia sẻ mã này cho bất kỳ ai.
                        </p>
                    </td>
                </tr>
                <tr>
                    <td style="padding:10px 24px 18px 24px;border-top:1px solid rgba(148,163,184,0.35);">
                        <p style="margin:0;font-size:11px;color:#6b7280;line-height:1.5;">
                            Nếu bạn không thực hiện yêu cầu đăng nhập này, hãy bỏ qua email và cân nhắc đổi mật khẩu để đảm bảo an toàn.
                            <br>© <?= date('Y') ?> <?= $shopName ?>. All rights reserved.
                        </p>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>
</body>
</html>

