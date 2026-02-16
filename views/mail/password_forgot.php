<?php
/**
 * Template email quên mật khẩu
 *
 * Biến:
 * - $userForMail       : user array
 * - $resetLinkForMail  : link đặt lại mật khẩu
 * - $shopNameForMail   : tên shop
 */

$username = htmlspecialchars($userForMail['username'] ?? '');
$shopName = htmlspecialchars($shopNameForMail ?? 'X2NIOS');
$resetLink = htmlspecialchars($resetLinkForMail ?? '#');
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đặt lại mật khẩu - <?= $shopName ?></title>
</head>
<body style="margin:0;padding:0;background:#f3f4f6;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif;">
<table width="100%" cellpadding="0" cellspacing="0" style="background:#f3f4f6;padding:24px 0;">
    <tr>
        <td align="center">
            <table cellpadding="0" cellspacing="0" width="100%" style="max-width:620px;background:#ffffff;border-radius:16px;overflow:hidden;box-shadow:0 10px 40px rgba(15,23,42,0.12);border:1px solid #e2e8f0;">
                <tr>
                    <td style="background:linear-gradient(135deg,#0f172a,#1d4ed8);padding:20px 26px;color:#e5e7eb;">
                        <div style="font-size:13px;letter-spacing:0.12em;text-transform:uppercase;opacity:0.85;">ĐẶT LẠI MẬT KHẨU</div>
                        <div style="font-size:20px;font-weight:700;margin-top:4px;color:#ffffff;"><?= $shopName ?></div>
                    </td>
                </tr>
                <tr>
                    <td style="padding:20px 26px 6px 26px;">
                        <p style="margin:0 0 10px 0;font-size:14px;color:#0f172a;">
                            Xin chào <strong><?= $username ?></strong>,
                        </p>
                        <p style="margin:0 0 14px 0;font-size:14px;color:#334155;line-height:1.5;">
                            Bạn vừa yêu cầu đặt lại mật khẩu cho tài khoản tại <strong><?= $shopName ?></strong>. Nếu đó là bạn, vui lòng bấm vào nút bên dưới để đặt lại mật khẩu.
                        </p>
                    </td>
                </tr>
                <tr>
                    <td style="padding:0 26px 18px 26px;" align="center">
                        <a href="<?= $resetLink ?>" style="display:inline-block;padding:10px 22px;border-radius:999px;background:linear-gradient(135deg,#1d4ed8,#2563eb);color:#ffffff;font-weight:600;font-size:14px;text-decoration:none;box-shadow:0 10px 25px rgba(37,99,235,0.4);">
                            Đặt lại mật khẩu
                        </a>
                        <p style="margin:14px 0 0 0;font-size:12px;color:#64748b;line-height:1.4;">
                            Link có hiệu lực trong <strong>30 phút</strong>. Nếu nút không bấm được, hãy copy đường link bên dưới và dán vào trình duyệt:
                        </p>
                        <p style="margin:8px 0 0 0;font-size:12px;color:#0f172a;word-break:break-all;">
                            <a href="<?= $resetLink ?>" style="color:#2563eb;text-decoration:none;"><?= $resetLink ?></a>
                        </p>
                    </td>
                </tr>
                <tr>
                    <td style="padding:10px 26px 18px 26px;border-top:1px solid #e2e8f0;background:#f9fafb;">
                        <p style="margin:0;font-size:12px;color:#94a3b8;line-height:1.4;">
                            Nếu bạn không yêu cầu đặt lại mật khẩu, vui lòng bỏ qua email này. Mật khẩu của bạn vẫn an toàn.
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

