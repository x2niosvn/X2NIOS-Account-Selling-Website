<?php
$pageTitle = 'Mẫu email thông báo';
$items = $items ?? [];
$tpl = $template ?? null;
ob_start();
?>

<style>
.form-section { background: #fff; border-radius: 16px; box-shadow: 0 2px 16px rgba(0,0,0,0.06); overflow: hidden; border: 1px solid rgba(0,0,0,0.04); margin-bottom: 1.5rem; }
.form-section-header { padding: 1rem 1.5rem; background: linear-gradient(180deg,#fafbfc 0%,#fff 100%); border-bottom: 1px solid #e2e8f0; font-weight: 600; font-size: 0.95rem; color: #334155; display: flex; align-items: center; gap: 0.5rem; }
.form-section-body { padding: 1.5rem; }
.form-section-body .form-label { font-weight: 500; color: #475569; }
.form-section-body .form-control { border-radius: 10px; border: 2px solid #e2e8f0; padding: 0.5rem 0.75rem; }
</style>

<div class="page-header mb-3">
    <h2 class="h5 mb-1">Mẫu email thông báo</h2>
    <p class="text-muted small mb-0">Quản lý nội dung email gửi khi support trả lời ticket hoặc thay đổi trạng thái đơn hàng.</p>
</div>

<div class="row g-3">
    <div class="col-12 col-lg-5">
        <div class="form-section">
            <div class="form-section-header">
                <i class="fa-solid fa-pen text-primary"></i>
                Chỉnh sửa mẫu
            </div>
            <div class="form-section-body">
                <?php if (!$tpl): ?>
                    <p class="text-muted small mb-0">Chọn một mẫu ở bảng bên phải để chỉnh sửa.</p>
                <?php else: ?>
                <form method="POST">
                    <input type="hidden" name="id" value="<?= (int)$tpl['id'] ?>">
                    <div class="mb-3">
                        <label class="form-label">Template key</label>
                        <input type="text" class="form-control" value="<?= htmlspecialchars($tpl['template_key']) ?>" readonly>
                        <small class="text-muted">Không thể thay đổi key.</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tên hiển thị</label>
                        <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($tpl['name'] ?? '') ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tiêu đề email</label>
                        <input type="text" name="subject" class="form-control" value="<?= htmlspecialchars($tpl['subject'] ?? '') ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nội dung (HTML)</label>
                        <textarea name="body_html" class="form-control" rows="8" required><?= htmlspecialchars($tpl['body_html'] ?? '') ?></textarea>
                        <small class="text-muted small d-block mt-1">
                            Có thể dùng các biến: <code>{{username}}</code>, <code>{{ticket_id}}</code>, <code>{{product_name}}</code>, <code>{{reply_message}}</code>, <code>{{ticket_url}}</code>, ...
                        </small>
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" name="is_active" id="tplActive" value="1" <?= (int)($tpl['is_active'] ?? 1) === 1 ? 'checked' : '' ?>>
                        <label class="form-check-label" for="tplActive">Đang bật (sử dụng khi gửi mail)</label>
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <i class="fa-solid fa-save me-1"></i>Lưu mẫu
                    </button>
                </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <div class="col-12 col-lg-7">
        <div class="form-section">
            <div class="form-section-header">
                <i class="fa-solid fa-list text-secondary"></i>
                Danh sách mẫu
            </div>
            <div class="form-section-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0 align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Key</th>
                                <th>Tên</th>
                                <th>Trạng thái</th>
                                <th class="text-end">Hành động</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($items)): ?>
                                <tr><td colspan="4" class="text-muted text-center small py-3">Chưa có mẫu email nào.</td></tr>
                            <?php else: ?>
                                <?php foreach ($items as $it): ?>
                                    <tr>
                                        <td class="small"><code><?= htmlspecialchars($it['template_key']) ?></code></td>
                                        <td class="small"><?= htmlspecialchars($it['name'] ?? '') ?></td>
                                        <td>
                                            <?php if ((int)$it['is_active'] === 1): ?>
                                                <span class="badge bg-success">Đang bật</span>
                                            <?php else: ?>
                                                <span class="badge bg-secondary">Đang tắt</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-end">
                                            <a href="<?= url('admin/email-templates?edit=' . (int)$it['id']) ?>" class="btn btn-sm btn-outline-primary">
                                                <i class="fa-solid fa-pen-to-square me-1"></i>Sửa
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require ROOT_PATH . '/views/layout_admin.php';

