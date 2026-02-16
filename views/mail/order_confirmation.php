<?php
/**
 * Template email xác nhận đơn hàng
 *
 * Biến dùng:
 * - $user      : thông tin user (username, mail)
 * - $product   : thông tin sản phẩm
 * - $variant   : thông tin gói
 * - $content   : nội dung tài khoản / data đã mua
 * - $price     : giá gốc
 * - $discount  : số tiền giảm (có thể = 0)
 * - $finalPrice: số tiền thanh toán cuối
 * - $couponCode: mã giảm giá (string|null)
 * - $orderId   : ID đơn hàng (nếu có)
 */

$username = htmlspecialchars($user['username'] ?? '');
$productName = htmlspecialchars($product['name'] ?? '');
$variantName = htmlspecialchars($variant['name'] ?? '');
$couponText = $couponCode ? htmlspecialchars($couponCode) : 'Không sử dụng';

?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Xác nhận đơn hàng #<?= (int)($orderId ?? 0) ?></title>
</head>
<body style="margin:0;padding:0;background:#f3f4f6;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif;">
<table width="100%" cellpadding="0" cellspacing="0" style="background:#f3f4f6;padding:24px 0;">
    <tr>
        <td align="center">
            <table cellpadding="0" cellspacing="0" width="100%" style="max-width:640px;background:#ffffff;border-radius:16px;overflow:hidden;box-shadow:0 10px 40px rgba(15,23,42,0.12);border:1px solid #e2e8f0;">
                <tr>
                    <td style="background:linear-gradient(135deg,#0f172a,#1d4ed8);padding:20px 28px;color:#e5e7eb;">
                        <div style="font-size:13px;letter-spacing:0.12em;text-transform:uppercase;opacity:0.85;">XÁC NHẬN ĐƠN HÀNG</div>
                        <div style="font-size:20px;font-weight:700;margin-top:4px;color:#ffffff;">Cảm ơn <?= $username ?> đã mua hàng!</div>
                        <div style="font-size:13px;margin-top:6px;opacity:0.85;">Mã đơn: #<?= (int)($orderId ?? 0) ?></div>
                    </td>
                </tr>
                <tr>
                    <td style="padding:20px 28px 4px 28px;">
                        <p style="margin:0 0 10px 0;font-size:14px;color:#0f172a;">
                            Xin chào <strong><?= $username ?></strong>,
                        </p>
                        <p style="margin:0 0 14px 0;font-size:14px;color:#334155;line-height:1.5;">
                            Bạn vừa thanh toán thành công đơn hàng bên <strong><?= htmlspecialchars($product['shop_name'] ?? 'X2NIOS') ?></strong>. Thông tin chi tiết đơn hàng như bên dưới.
                        </p>
                    </td>
                </tr>
                <tr>
                    <td style="padding:0 28px 16px 28px;">
                        <table width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;background:#f8fafc;border-radius:12px;border:1px solid #e2e8f0;overflow:hidden;">
                            <tr>
                                <td colspan="2" style="padding:12px 16px;border-bottom:1px solid #e2e8f0;background:#eef2ff;">
                                    <div style="font-size:13px;font-weight:600;color:#1e293b;text-transform:uppercase;letter-spacing:0.06em;">
                                        Thông tin đơn hàng
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td style="padding:10px 16px;font-size:13px;color:#64748b;width:38%;">Sản phẩm</td>
                                <td style="padding:10px 16px;font-size:13px;color:#0f172a;font-weight:500;"><?= $productName ?></td>
                            </tr>
                            <tr>
                                <td style="padding:10px 16px;font-size:13px;color:#64748b;">Gói</td>
                                <td style="padding:10px 16px;font-size:13px;color:#0f172a;"><?= $variantName !== '' ? $variantName : 'Mặc định' ?></td>
                            </tr>
                            <tr>
                                <td style="padding:10px 16px;font-size:13px;color:#64748b;">Mã giảm giá</td>
                                <td style="padding:10px 16px;font-size:13px;color:#0f172a;"><?= $couponText ?></td>
                            </tr>
                            <tr>
                                <td style="padding:10px 16px;font-size:13px;color:#64748b;">Giá gốc</td>
                                <td style="padding:10px 16px;font-size:13px;color:#0f172a;"><?= number_format($price) ?> đ</td>
                            </tr>
                            <tr>
                                <td style="padding:10px 16px;font-size:13px;color:#64748b;">Giảm giá</td>
                                <td style="padding:10px 16px;font-size:13px;color:#16a34a;"><?= $discount > 0 ? ('- ' . number_format($discount) . ' đ') : '0 đ' ?></td>
                            </tr>
                            <tr>
                                <td style="padding:10px 16px;font-size:13px;color:#64748b;border-top:1px dashed #e2e8f0;">Thành tiền</td>
                                <td style="padding:10px 16px;font-size:14px;color:#0f172a;font-weight:700;border-top:1px dashed #e2e8f0;"><?= number_format($finalPrice) ?> đ</td>
                            </tr>
                        </table>
                    </td>
                </tr>
                <tr>
                    <td style="padding:4px 28px 20px 28px;">
                        <div style="font-size:13px;font-weight:600;color:#1e293b;margin-bottom:6px;">Thông tin tài khoản / nội dung đã mua</div>
                        <pre style="background:#0f172a;color:#e5e7eb;border-radius:12px;padding:14px 16px;font-family:'SF Mono','JetBrains Mono',Menlo,Consolas,monospace;font-size:13px;white-space:pre-wrap;word-break:break-word;margin:0;">
<?= htmlspecialchars($content ?? '') ?>
                        </pre>
                        <p style="margin:10px 0 0 0;font-size:12px;color:#64748b;line-height:1.4;">
                            Vui lòng bảo mật thông tin trên, không chia sẻ cho bất kỳ ai. Nếu có vấn đề với tài khoản, hãy liên hệ hỗ trợ kèm theo mã đơn <strong>#<?= (int)($orderId ?? 0) ?></strong>.
                        </p>
                    </td>
                </tr>
                <tr>
                    <td style="padding:12px 28px 18px 28px;border-top:1px solid #e2e8f0;background:#f9fafb;">
                        <div style="font-size:12px;color:#94a3b8;line-height:1.4;">
                            Email này được gửi tự động từ hệ thống, vui lòng không trả lời trực tiếp.
                            <br>© <?= date('Y') ?> <?= htmlspecialchars($product['shop_name'] ?? 'X2NIOS') ?>. All rights reserved.
                        </div>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>
</body>
</html>

