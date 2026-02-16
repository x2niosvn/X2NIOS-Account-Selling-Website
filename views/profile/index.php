<?php
$pageTitle = 'Hồ sơ cá nhân';
ob_start();
?>
<!-- Hero Banner -->
<div class="hero-banner hero-banner-sm mb-4">
    <div class="hero-content">
        <h1 class="hero-title">Hồ sơ cá nhân</h1>
        <p class="hero-subtitle">Quản lý thông tin và bảo mật tài khoản</p>
    </div>
</div>

<div class="row g-4">
    <!-- Thông tin cá nhân -->
    <div class="col-lg-6">
        <div class="auth-card profile-section">
            <div class="profile-avatar-wrap mb-3">
                <img src="<?= avatar_url($user['username'] ?? 'guest', 80) ?>" alt="Avatar" class="profile-avatar" width="80" height="80">
            </div>
            <h5 class="profile-section-title"><span class="title-bar"></span>Thông tin cá nhân</h5>
            <?php if (!empty($errorProfile)): ?>
                <div class="alert alert-danger"><i class="fa-solid fa-circle-exclamation me-2"></i><?= $errorProfile ?></div>
            <?php endif; ?>
            <form method="POST">
                <input type="hidden" name="action" value="profile">
                <div class="mb-3">
                    <label class="form-label">Họ tên</label>
                    <input type="text" name="name" class="form-control form-control-auth" required value="<?= htmlspecialchars($user['name'] ?? '') ?>" placeholder="Nhập họ tên">
                </div>
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" class="form-control form-control-auth bg-light" value="<?= htmlspecialchars($user['username'] ?? '') ?>" readonly disabled>
                    <small class="text-muted">Username không thể thay đổi</small>
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="mail" class="form-control form-control-auth" required value="<?= htmlspecialchars($user['mail'] ?? '') ?>" placeholder="Nhập email">
                </div>
                <div class="mb-3">
                    <label class="form-label">Số dư</label>
                    <input type="text" class="form-control form-control-auth bg-light" value="<?= number_format($user['balance'] ?? 0) ?> đ" readonly disabled>
                </div>
                <div class="mb-3">
                    <label class="form-label">Tổng chi tiêu</label>
                    <input type="text" class="form-control form-control-auth bg-light" value="<?= number_format($totalSpent ?? 0) ?> đ" readonly disabled>
                    <small class="text-muted">Tổng số tiền đã mua hàng</small>
                </div>
                <button type="submit" class="btn btn-view-detail btn-auth-submit">
                    <i class="fa-solid fa-floppy-disk me-2"></i>Cập nhật
                </button>
            </form>
        </div>
    </div>

    <!-- Đổi mật khẩu -->
    <div class="col-lg-6">
        <div class="auth-card profile-section">
            <h5 class="profile-section-title"><span class="title-bar"></span>Đổi mật khẩu</h5>
            <?php if (!empty($errorPassword)): ?>
                <div class="alert alert-danger"><i class="fa-solid fa-circle-exclamation me-2"></i><?= $errorPassword ?></div>
            <?php endif; ?>
            <form method="POST">
                <input type="hidden" name="action" value="password">
                <div class="mb-3">
                    <label class="form-label">Mật khẩu hiện tại</label>
                    <input type="password" name="current_password" class="form-control form-control-auth" required placeholder="Nhập mật khẩu hiện tại">
                </div>
                <div class="mb-3">
                    <label class="form-label">Mật khẩu mới</label>
                    <input type="password" name="new_password" class="form-control form-control-auth" required minlength="6" placeholder="Tối thiểu 6 ký tự">
                </div>
                <div class="mb-3">
                    <label class="form-label">Xác nhận mật khẩu mới</label>
                    <input type="password" name="confirm_password" class="form-control form-control-auth" required minlength="6" placeholder="Nhập lại mật khẩu mới">
                </div>
                <button type="submit" class="btn btn-view-detail btn-auth-submit">
                    <i class="fa-solid fa-lock me-2"></i>Đổi mật khẩu
                </button>
            </form>
        </div>
    </div>
</div>

<div class="row g-4 mt-1">
    <!-- Sản phẩm yêu thích -->
    <div class="col-lg-6">
        <div class="auth-card profile-section">
            <h5 class="profile-section-title"><span class="title-bar"></span>Sản phẩm yêu thích</h5>
            <?php if (empty($favorites)): ?>
                <p class="text-muted mb-0">Bạn chưa thêm sản phẩm nào vào danh sách yêu thích.</p>
            <?php else: ?>
                <p class="text-muted small mb-2">Tối đa lưu <strong>10</strong> sản phẩm. Bỏ bớt để thêm sản phẩm khác.</p>
                <div class="favorite-grid">
                    <?php foreach ($favorites as $fav): ?>
                    <div class="favorite-card">
                        <a href="<?= url('product/' . $fav['product_id']) ?>" class="favorite-link">
                            <div class="favorite-thumb">
                                <?php if (!empty($fav['image'])): ?>
                                    <img src="<?= htmlspecialchars($fav['image']) ?>" alt="<?= htmlspecialchars($fav['product_name']) ?>">
                                <?php else: ?>
                                    <div class="favorite-thumb-placeholder"><i class="fa-solid fa-image"></i></div>
                                <?php endif; ?>
                            </div>
                            <div class="favorite-info">
                                <div class="favorite-name"><?= htmlspecialchars($fav['product_name']) ?></div>
                                <div class="favorite-type text-muted small"><?= htmlspecialchars($fav['type_name'] ?? '') ?></div>
                            </div>
                        </a>
                        <button
                            type="button"
                            class="btn btn-sm btn-favorite-toggle active favorite-remove-btn"
                            data-product-id="<?= $fav['product_id'] ?>"
                            data-url="<?= url('favorite/toggle') ?>"
                            title="Bỏ khỏi yêu thích"
                        >
                            <i class="fa-solid fa-heart"></i>
                        </button>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Mã giới thiệu -->
    <?php if (!empty($referralEnabled)): ?>
    <div class="col-lg-6">
        <div class="auth-card profile-section">
            <h5 class="profile-section-title"><span class="title-bar"></span>Mã giới thiệu</h5>
            <p class="text-muted small mb-2">Chia sẻ mã của bạn để bạn bè đăng ký. Bạn bè được giảm giá lần mua đầu, bạn nhận hoa hồng khi họ mua.</p>
            <?php if (!empty($referralCode)): ?>
            <div class="mb-3">
                <label class="form-label mb-1">Mã của bạn</label>
                <div class="input-group input-group-referral">
                    <input type="text" class="form-control form-control-auth bg-light" id="referralCodeInput" value="<?= htmlspecialchars($referralCode) ?>" readonly>
                    <button type="button" class="btn btn-copy-ref" id="copyReferralCodeBtn" title="Sao chép">
                        <i class="fa-solid fa-copy"></i>
                    </button>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label mb-1">Link giới thiệu</label>
                <div class="input-group input-group-referral">
                    <input type="text" class="form-control form-control-auth bg-light" id="referralLinkInput" value="<?= htmlspecialchars($referralLink) ?>" readonly>
                    <button type="button" class="btn btn-copy-ref" id="copyReferralLinkBtn" title="Sao chép">
                        <i class="fa-solid fa-copy"></i>
                    </button>
                </div>
            </div>
            <div class="d-flex gap-3 mb-2">
                <span class="badge bg-light text-dark px-3 py-2"><i class="fa-solid fa-users me-1"></i>Đã giới thiệu: <strong><?= (int)$referralCount ?></strong></span>
                <span class="badge bg-light text-dark px-3 py-2"><i class="fa-solid fa-coins me-1"></i>Hoa hồng nhận: <strong><?= number_format($referralTotalEarned) ?> đ</strong></span>
            </div>
            <?php if (!empty($referralLogList)): ?>
            <div class="mt-2 table-referral-log">
                <small class="text-muted d-block mb-2">Lịch sử hoa hồng gần đây</small>
                <div class="table-responsive">
                    <table class="table table-sm table-hover mb-0" id="tableReferralLog">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Mô tả</th>
                                <th>Hoa hồng</th>
                                <th>Thời gian</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($referralLogList as $i => $log): ?>
                            <tr>
                                <td><?= $i + 1 ?></td>
                                <td><?= htmlspecialchars($log['referred_username'] ?? 'User') ?> mua đơn đầu</td>
                                <td class="text-success fw-semibold">+<?= number_format($log['amount']) ?> đ</td>
                                <td><?= !empty($log['created_at']) ? date('d/m/Y H:i', strtotime($log['created_at'])) : '-' ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <?php endif; ?>
            <?php else: ?>
            <p class="text-muted mb-0">Đang tạo mã giới thiệu...</p>
            <?php endif; ?>
        </div>
    </div>
    <?php endif; ?>

    <!-- Bảo mật -->
    <div class="col-lg-6">
        <div class="auth-card profile-section">
            <h5 class="profile-section-title"><span class="title-bar"></span>Bảo mật</h5>
            <form method="POST" class="mb-0">
                <input type="hidden" name="action" value="security">
                <div class="form-check form-switch mb-2">
                    <input class="form-check-input" type="checkbox" id="twofa_email_enabled" name="twofa_email_enabled" <?= !empty($user['twofa_email_enabled']) ? 'checked' : '' ?>>
                    <label class="form-check-label" for="twofa_email_enabled">
                        Bật xác thực 2 bước qua email
                    </label>
                </div>
                <small class="text-muted d-block mb-2">
                    Khi bật, sau khi đăng nhập bằng mật khẩu, bạn sẽ cần nhập thêm mã 2FA được gửi tới email để hoàn thành đăng nhập.
                </small>
                <button type="submit" class="btn btn-sm btn-view-detail">
                    <i class="fa-solid fa-shield-halved me-1"></i>Lưu cài đặt bảo mật
                </button>
            </form>
        </div>
    </div>

    <!-- Lịch sử đăng nhập gần nhất -->
    <div class="col-lg-6">
        <div class="auth-card profile-section">
            <h5 class="profile-section-title"><span class="title-bar"></span>Lịch sử đăng nhập gần nhất</h5>
            <?php if (empty($loginHistory)): ?>
                <p class="text-muted mb-0">Chưa có lịch sử đăng nhập</p>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Thời gian</th>
                                <th>IP</th>
                                <th>Trình duyệt / Thiết bị</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($loginHistory as $i => $log): ?>
                            <tr>
                                <td><?= $i + 1 ?></td>
                                <td><?= date('d/m/Y H:i', strtotime($log['login_time'])) ?></td>
                                <td><code><?= htmlspecialchars($log['ip'] ?? '-') ?></code></td>
                                <td class="text-truncate" style="max-width: 200px;" title="<?= htmlspecialchars($log['user_agent'] ?? '-') ?>"><?= htmlspecialchars($log['user_agent'] ?? '-') ?: '-' ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function() {
    var copyCode = document.getElementById('copyReferralCodeBtn');
    var copyLink = document.getElementById('copyReferralLinkBtn');
    var inputCode = document.getElementById('referralCodeInput');
    var inputLink = document.getElementById('referralLinkInput');
    function copyToClipboard(el) {
        if (!el) return;
        el.select();
        el.setSelectionRange(0, 99999);
        try {
            navigator.clipboard.writeText(el.value);
            if (typeof showToast === 'function') showToast('Đã sao chép!', 'success');
        } catch (e) {}
    }
    if (copyCode && inputCode) copyCode.addEventListener('click', function() { copyToClipboard(inputCode); });
    if (copyLink && inputLink) copyLink.addEventListener('click', function() { copyToClipboard(inputLink); });
});
</script>
<?php
$content = ob_get_clean();
if (!empty($referralLogList)) {
    $scripts = '
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/datatables.net-bs5@1.13.6/css/dataTables.bootstrap5.min.css">
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/datatables.net@1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/datatables.net-bs5@1.13.6/js/dataTables.bootstrap5.min.js"></script>
<style>
.table-referral-log .dataTables_wrapper .dataTables_length select {
    padding: 0.35rem 2rem 0.35rem 0.75rem;
    font-size: 0.875rem;
    min-width: 4rem;
    appearance: none;
    background-image: url("data:image/svg+xml,%3csvg xmlns=\'http://www.w3.org/2000/svg\' viewBox=\'0 0 16 16\'%3e%3cpath fill=\'none\' stroke=\'%23343a40\' stroke-linecap=\'round\' stroke-linejoin=\'round\' stroke-width=\'2\' d=\'m2 5 6 6 6-6\'/%3e%3c/svg%3e");
    background-repeat: no-repeat;
    background-position: right 0.5rem center;
    background-size: 16px 12px;
}
.table-referral-log .dataTables_wrapper .dataTables_info,
.table-referral-log .dataTables_wrapper .dataTables_filter { font-size: 0.875rem; }
</style>
<script>
$(document).ready(function() {
    $("#tableReferralLog").DataTable({
        pageLength: 5,
        lengthMenu: [[5, 10, 25, 50], [5, 10, 25, 50]],
        language: { url: "https://cdn.datatables.net/plug-ins/1.13.6/i18n/vi.json" },
        order: [[3, "desc"]]
    });
});
</script>';
}
require ROOT_PATH . '/views/layout.php';