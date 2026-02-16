<?php
$pageTitle = 'Nạp tiền';
ob_start();
?>
<style>
.topup-qr-wrap { text-align: center; padding: 1.5rem; background: #f8f9fa; border-radius: 10px; }
.topup-qr-wrap img { max-width: 200px; border-radius: 8px; }
.add-info-code { font-size: 1.2rem; font-weight: 700; letter-spacing: 0.15em; padding: 0.5rem 0.75rem; background: #f8f9fa; border: 2px dashed var(--primary); border-radius: 8px; color: var(--primary); user-select: all; }
.topup-steps { list-style: none; padding: 0; margin: 0; }
.topup-steps li { padding: 0.5rem 0; padding-left: 2rem; position: relative; }
.topup-steps .step-num { position: absolute; left: 0; width: 1.4rem; height: 1.4rem; background: var(--primary); color: #fff; border-radius: 50%; font-size: 0.7rem; font-weight: 600; display: inline-flex; align-items: center; justify-content: center; }
.pending-item { border: 2px solid #e9ecef; border-radius: 10px; padding: 1rem; margin-bottom: 1rem; background: #f8f9fa; }
.pending-item:last-child { margin-bottom: 0; }
</style>

<!-- Hero Banner -->
<div class="hero-banner hero-banner-sm mb-4">
    <div class="hero-content">
        <h1 class="hero-title">Nạp tiền</h1>
        <p class="hero-subtitle">Chuyển khoản qua QR - Tiền sẽ được cộng tự động trong vài phút</p>
    </div>
</div>

<?php $topupConfigured = $settings && !empty($settings['account_number']) && !empty($settings['api_token']); ?>
<?php if (!$topupConfigured): ?>
<div class="alert alert-warning">
    <i class="fa-solid fa-exclamation-triangle me-2"></i>
    Chưa cấu hình API nạp tiền. Vui lòng liên hệ quản trị viên.
</div>
<?php else: ?>

<div class="row g-4">
    <!-- Mã nạp tiền -->
    <div class="col-lg-6">
        <div class="auth-card profile-section">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="profile-section-title mb-0"><span class="title-bar"></span>Mã nạp tiền</h5>
                <form method="POST" action="<?= url('topup/create-code') ?>" class="d-inline">
                    <button type="submit" class="btn btn-view-detail btn-auth-submit" style="margin-top:0;padding:0.4rem 1rem;">
                        <i class="fa-solid fa-plus me-1"></i>Tạo mã mới
                    </button>
                </form>
            </div>
            <div class="alert alert-secondary balance-alert mb-3">
                <i class="fa-solid fa-coins me-2"></i>Số dư hiện tại: <strong><?= number_format($user['balance']) ?> đ</strong>
            </div>
            <?php if (empty($pendingList)): ?>
            <div class="text-center py-4">
                <p class="text-muted mb-3">Chưa có mã nạp tiền nào. Bấm "Tạo mã mới" để tạo.</p>
                <form method="POST" action="<?= url('topup/create-code') ?>">
                    <button type="submit" class="btn btn-view-detail btn-auth-submit"><i class="fa-solid fa-plus me-1"></i>Tạo mã nạp tiền</button>
                </form>
            </div>
            <?php else: ?>
            <?php foreach ($pendingList as $p): 
                $qrUrl = "https://img.vietqr.io/image/{$bankCode}-{$account}-qr_only.png?addInfo=" . urlencode($p['add_info']);
            ?>
            <div class="pending-item">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div>
                        <span class="text-muted small">Mã: </span>
                        <code class="add-info-code"><?= htmlspecialchars($p['add_info']) ?></code>
                    </div>
                    <a href="<?= url('topup/delete/' . $p['id']) ?>" class="btn btn-sm btn-outline-danger" title="Xóa mã" onclick="return confirm('Xóa mã này?')"><i class="fa-solid fa-trash"></i></a>
                </div>
                <div class="topup-qr-wrap">
                    <img src="<?= htmlspecialchars($qrUrl) ?>" alt="QR" onerror="this.style.display='none'">
                </div>
                <p class="text-muted small text-center mb-0 mt-2">Hết hạn: <?= date('d/m/Y H:i', strtotime($p['expires_at'])) ?></p>
            </div>
            <?php endforeach; ?>
            <form method="POST" action="<?= url('topup/create-code') ?>" class="mt-3">
                <button type="submit" class="btn btn-outline-primary w-100"><i class="fa-solid fa-plus me-1"></i>Tạo mã mới</button>
            </form>
            <?php endif; ?>
        </div>
    </div>

    <!-- Hướng dẫn nạp tiền -->
    <div class="col-lg-6">
        <div class="auth-card profile-section">
            <h5 class="profile-section-title"><span class="title-bar"></span>Hướng dẫn nạp tiền</h5>
            <ol class="topup-steps">
                <li><span class="step-num">1</span> Bấm "Tạo mã mới" và ghi mã vào giấy/screenshot</li>
                <li><span class="step-num">2</span> Mở app ngân hàng, quét mã QR tương ứng</li>
                <li><span class="step-num">3</span> Ghi chính xác mã vào nội dung chuyển khoản</li>
                <li><span class="step-num">4</span> Hoàn tất chuyển khoản — Tiền sẽ được cộng tự động trong 5–10 phút</li>
            </ol>
            <div class="alert alert-info mb-0">
                <i class="fa-solid fa-info-circle me-2"></i>
                <strong>Lưu ý:</strong> Mỗi lần chỉ có 1 mã, hiệu lực 1 giờ. Tạo mã mới sẽ thay thế mã cũ.
            </div>
        </div>
    </div>
</div>

<!-- Lịch sử nạp tiền -->
<div class="profile-section mt-4">
    <div class="auth-card">
        <h5 class="profile-section-title"><span class="title-bar"></span>Lịch sử nạp tiền</h5>
        <?php if (empty($history)): ?>
        <p class="text-muted mb-0">Chưa có giao dịch nạp tiền nào. Nạp tiền qua QR để xem lịch sử tại đây.</p>
        <?php else: ?>
        <div class="table-responsive">
            <table id="topupHistoryTable" class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Thời gian</th>
                        <th>Số tiền</th>
                        <th>Mã GD</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($history as $i => $h): ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td><?= date('d/m/Y H:i', strtotime($h['created_at'])) ?></td>
                        <td><span class="order-price text-success">+<?= number_format($h['amount']) ?> đ</span></td>
                        <td><code class="small"><?= htmlspecialchars($h['transaction_id']) ?></code></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php endif; ?>

<?php
$content = ob_get_clean();
$scripts = !empty($history) ? '
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
<script>
$(document).ready(function() {
    $("#topupHistoryTable").DataTable({
        language: {
            url: "https://cdn.datatables.net/plug-ins/1.13.7/i18n/vi.json",
            search: "Tìm kiếm:",
            lengthMenu: "Hiển thị _MENU_ đơn",
            info: "Hiển thị _START_ đến _END_ của _TOTAL_ đơn",
            paginate: { first: "Đầu", last: "Cuối", next: "Sau", previous: "Trước" }
        },
        order: [[1, "desc"]],
        pageLength: 10
    });
});
</script>' : '';
require ROOT_PATH . '/views/layout.php';
