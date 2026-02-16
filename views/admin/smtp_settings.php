<?php
$pageTitle = 'Cấu hình SMTP Email';
ob_start();
?>
<style>
.form-section { background: #fff; border-radius: 16px; box-shadow: 0 2px 16px rgba(0,0,0,0.06); overflow: hidden; border: 1px solid rgba(0,0,0,0.04); margin-bottom: 1.5rem; }
.form-section-header { padding: 1rem 1.5rem; background: linear-gradient(180deg,#fafbfc 0%,#fff 100%); border-bottom: 1px solid #e2e8f0; font-weight: 600; font-size: 0.95rem; color: #334155; display: flex; align-items: center; gap: 0.5rem; }
.form-section-body { padding: 1.5rem; }
.form-section-body .form-label { font-weight: 500; color: #475569; }
.form-section-body .form-control, .form-section-body .form-select { border-radius: 10px; border: 2px solid #e2e8f0; padding: 0.5rem 0.75rem; }
.form-section-body .form-control:focus { border-color: #0d6efd; box-shadow: 0 0 0 3px rgba(13,110,253,0.15); }
.form-section-body .btn { border-radius: 10px; font-weight: 500; padding: 0.5rem 1.25rem; }
.info-box { background: #f8fafc; border-radius: 10px; padding: 1rem; font-size: 0.9rem; color: #475569; }
.info-box code { background: #e2e8f0; padding: 0.15rem 0.4rem; border-radius: 4px; font-size: 0.85rem; }
.dataTables_wrapper { font-size: 0.9rem; }
.dataTables_wrapper .dataTables_filter input { border-radius: 8px; border: 2px solid #e2e8f0; padding: 0.4rem 0.75rem; }
.dataTables_wrapper .dataTables_length select { border-radius: 8px; border: 2px solid #e2e8f0; padding: 0.35rem 1.5rem; }
.dataTables_wrapper .dataTables_paginate .paginate_button { border-radius: 8px !important; margin: 0 2px; }
.dataTables_wrapper .dataTables_info { color: #64748b; font-size: 0.85rem; }
</style>

<form method="POST" autocomplete="off">
    <div class="form-section">
        <div class="form-section-header">
            <i class="fa-solid fa-envelope-circle-check text-primary"></i>
            Thông tin máy chủ SMTP
        </div>
        <div class="form-section-body">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">SMTP Host <span class="text-danger">*</span></label>
                    <input type="text" name="host" class="form-control" required placeholder="smtp.gmail.com, smtp.yandex.com, mail.yourdomain.com" value="<?= htmlspecialchars($settings['host'] ?? '') ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Port <span class="text-danger">*</span></label>
                    <input type="number" name="port" class="form-control" required min="1" max="65535" placeholder="587" value="<?= (int)($settings['port'] ?? 587) ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Mã hóa</label>
                    <select name="encryption" class="form-select">
                        <?php $enc = $settings['encryption'] ?? 'tls'; ?>
                        <option value="none" <?= $enc === 'none' ? 'selected' : '' ?>>Không dùng</option>
                        <option value="ssl" <?= $enc === 'ssl' ? 'selected' : '' ?>>SSL (465)</option>
                        <option value="tls" <?= $enc === 'tls' ? 'selected' : '' ?>>TLS (587)</option>
                    </select>
                </div>
                <div class="col-12">
                    <div class="form-check mt-1">
                        <input class="form-check-input" type="checkbox" name="auth" id="smtp_auth" <?= !empty($settings['auth']) ? 'checked' : '' ?>>
                        <label class="form-check-label" for="smtp_auth">Yêu cầu đăng nhập SMTP (SMTP Auth)</label>
                    </div>
                    <small class="text-muted">Hầu hết các nhà cung cấp đều yêu cầu bật <strong>SMTP Auth</strong>.</small>
                </div>
            </div>
        </div>
    </div>

    <div class="form-section">
        <div class="form-section-header">
            <i class="fa-solid fa-user-lock text-primary"></i>
            Thông tin tài khoản & From (mặc định)
        </div>
        <div class="form-section-body">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" class="form-control" placeholder="Thường là địa chỉ email đăng nhập SMTP" value="<?= htmlspecialchars($settings['username'] ?? '') ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Mật khẩu / App Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Không hiển thị lại khi đã lưu" value="<?= htmlspecialchars($settings['password'] ?? '') ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">From Email</label>
                    <input type="email" name="from_email" class="form-control" placeholder="no-reply@yourdomain.com" value="<?= htmlspecialchars($settings['from_email'] ?? '') ?>">
                    <small class="text-muted">Địa chỉ hiển thị ở mục &quot;From&quot; khi gửi mail (khi không dùng list SMTP xoay vòng).</small>
                </div>
                <div class="col-md-6">
                    <label class="form-label">From Name</label>
                    <input type="text" name="from_name" class="form-control" placeholder="Tên shop hiển thị trong email" value="<?= htmlspecialchars($settings['from_name'] ?? '') ?>">
                </div>
            </div>
        </div>
    </div>

    <div class="info-box mb-4">
        <p class="mb-1"><i class="fa-solid fa-circle-info me-1"></i><strong>Gợi ý nhanh:</strong></p>
        <ul class="mb-0 ps-3">
            <li class="small">Gmail: Host <code>smtp.gmail.com</code>, Port <code>587</code> (TLS) hoặc <code>465</code> (SSL), dùng App Password.</li>
            <li class="small">Yandex / Mail server khác: xem tài liệu nhà cung cấp để điền đúng thông tin.</li>
            <li class="small">Bạn có thể cấu hình <strong>nhiều tài khoản SMTP</strong> bên dưới, mỗi tài khoản sẽ được dùng tối đa <strong>290 mail/ngày</strong>, sau đó hệ thống tự xoay vòng sang tài khoản khác.</li>
        </ul>
    </div>

    <div class="form-section mb-3">
        <div class="form-section-header">
            <i class="fa-solid fa-layer-group text-primary"></i>
            Danh sách SMTP xoay vòng (mỗi dòng 1 tài khoản)
        </div>
        <div class="form-section-body">
            <div class="mb-3">
                <label class="form-label">Danh sách tài khoản SMTP</label>
                <?php
                $rawAccounts = '';
                if (!empty($accounts)) {
                    $lines = [];
                    foreach ($accounts as $acc) {
                        $lines[] = sprintf(
                            '%s|%s|%s|%s',
                            $acc['username'],
                            $acc['password'],
                            $acc['from_email'],
                            $acc['from_name']
                        );
                    }
                    $rawAccounts = implode("\n", $lines);
                }
                ?>
                <textarea name="smtp_accounts" class="form-control" rows="5" placeholder="username|apppassword|fromemail|fromname (mỗi dòng 1 tài khoản)"><?= htmlspecialchars($rawAccounts) ?></textarea>
                <small class="text-muted d-block mt-1">
                    Ví dụ:<br>
                    <code>user1@gmail.com|app-pass-1|no-reply@domain.com|Shop X2NIOS</code><br>
                    <code>user2@gmail.com|app-pass-2|no-reply2@domain.com|Shop X2NIOS 2</code>
                </small>
            </div>

            <?php if (!empty($accounts)): ?>
            <div class="table-responsive mt-3">
                <table id="tableSmtpAccounts" class="table table-sm align-middle mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>From Email</th>
                            <th>Username</th>
                            <th class="text-end">Đã gửi hôm nay</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($accounts as $index => $acc): ?>
                        <tr>
                            <td class="text-muted"><?= $index + 1 ?></td>
                            <td><code><?= htmlspecialchars($acc['from_email']) ?></code></td>
                            <td class="text-muted small"><?= htmlspecialchars($acc['username']) ?></td>
                            <td class="text-end">
                                <span class="badge bg-light text-dark">
                                    <?= (int)$acc['daily_sent'] ?> / 290
                                </span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php else: ?>
            <p class="text-muted mb-0 small">Chưa có tài khoản SMTP nào trong danh sách xoay vòng. Hệ thống sẽ dùng cấu hình mặc định ở trên.</p>
            <?php endif; ?>
        </div>
    </div>

    <div class="form-section mb-3">
        <div class="form-section-header">
            <i class="fa-solid fa-paper-plane text-primary"></i>
            Gửi mail test
        </div>
        <div class="form-section-body">
            <div class="row g-3">
                <div class="col-md-6 col-12">
                    <label class="form-label">Email nhận test</label>
                    <input type="email" name="test_email" class="form-control" placeholder="Nhập email để gửi mail test" value="<?= htmlspecialchars($user['mail'] ?? '') ?>">
                    <small class="text-muted">Nên dùng email của bạn để kiểm tra cấu hình SMTP.</small>
                </div>
                <div class="col-12">
                    <div class="d-grid gap-2 d-md-flex justify-content-start flex-md-column">
                        <button type="submit" name="save_smtp" value="1" class="btn btn-outline-secondary mb-2">
                            <i class="fa-solid fa-save me-1"></i>Lưu cấu hình
                        </button>
                        <button type="submit" name="test_smtp" value="1" class="btn btn-primary">
                            <i class="fa-solid fa-flask me-1"></i>Lưu & gửi mail test
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>

<?php
$content = ob_get_clean();
$hasAccounts = !empty($accounts);
$scripts = '
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/datatables.net-bs5@1.13.6/css/dataTables.bootstrap5.min.css">
<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/datatables.net@1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/datatables.net-bs5@1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script>
$(function(){
    ' . ($hasAccounts ? '$("#tableSmtpAccounts").DataTable({pageLength:10,language:{url:"https://cdn.datatables.net/plug-ins/1.13.6/i18n/vi.json"},order:[[0,"asc"]]});' : '') . '
});
</script>';
require ROOT_PATH . '/views/layout_admin.php';
