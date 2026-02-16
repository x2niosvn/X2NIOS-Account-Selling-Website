<?php
$pageTitle = 'Quản lý users';
ob_start();
?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/datatables.net-bs5@1.13.6/css/dataTables.bootstrap5.min.css">
<style>
.dash-card { border: none; border-radius: 16px; overflow: hidden; transition: all 0.25s ease; }
.dash-card:hover { transform: translateY(-4px); box-shadow: 0 12px 40px rgba(0,0,0,0.12); }
.dash-card .card-body { padding: 1.25rem 1.5rem; }
.dash-card .dash-icon { width: 52px; height: 52px; border-radius: 14px; display: flex; align-items: center; justify-content: center; font-size: 1.4rem; flex-shrink: 0; }
.dash-card .dash-value { font-size: clamp(1.35rem, 4vw, 1.9rem); font-weight: 700; margin: 0.35rem 0; letter-spacing: -0.02em; line-height: 1.2; }
.dash-card .dash-label { font-size: 0.8rem; font-weight: 500; color: #64748b; margin: 0; text-transform: uppercase; letter-spacing: 0.03em; }
.dash-section { background: #fff; border-radius: 16px; box-shadow: 0 2px 16px rgba(0,0,0,0.06); margin-bottom: 1.5rem; overflow: hidden; border: 1px solid rgba(0,0,0,0.04); }
.dash-section-header { padding: 1rem 1.5rem; background: linear-gradient(180deg,#fafbfc 0%,#fff 100%); border-bottom: 1px solid #e2e8f0; font-weight: 600; font-size: 0.95rem; color: #334155; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 0.5rem; }
.dash-table-wrap { padding: 1rem 1.5rem; }
.dash-table-wrap .table { font-size: 0.9rem; }
.dash-table-wrap .table thead th { background: #f1f5f9 !important; color: #475569; font-weight: 600; font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.03em; padding: 0.85rem 1rem; border: none; border-bottom: 2px solid #e2e8f0; }
.dash-table-wrap .table tbody td { padding: 0.75rem 1rem; vertical-align: middle; border-color: #f1f5f9; }
.dash-table-wrap .table tbody tr:hover { background: #f8fafc !important; }
.dash-table-wrap .table tbody tr { transition: background 0.2s; }
.dataTables_wrapper { font-size: 0.9rem; }
.dataTables_wrapper .dataTables_filter input { border-radius: 8px; border: 2px solid #e2e8f0; padding: 0.4rem 0.75rem; }
.dataTables_wrapper .dataTables_length select { border-radius: 8px; border: 2px solid #e2e8f0; padding: 0.35rem 1.5rem; }
.dataTables_wrapper .dataTables_paginate .paginate_button { border-radius: 8px !important; margin: 0 2px; }
.dataTables_wrapper .dataTables_info { color: #64748b; font-size: 0.85rem; }
.btn-action { border-radius: 8px; padding: 0.35rem 0.65rem; font-size: 0.8rem; transition: all 0.2s; }
.btn-action:hover { transform: translateY(-1px); }
.btn-actions-wrap { display: flex; flex-wrap: nowrap; gap: 0.35rem; white-space: nowrap; }
.role-badge, .status-badge { font-size: 0.75rem; padding: 0.2rem 0.5rem; border-radius: 6px; }
@media (max-width: 576px) {
    .dash-section-header { padding: 0.9rem 1rem; font-size: 0.9rem; }
    .dash-table-wrap { padding: 0.75rem 1rem; overflow-x: auto; }
    .dash-card .card-body { padding: 1rem 1.25rem; }
    .dash-card .dash-icon { width: 42px; height: 42px; font-size: 1.1rem; }
    .btn-action { padding: 0.25rem 0.5rem; font-size: 0.75rem; }
}
</style>

<!-- Stat Cards -->
<div class="row g-3 mb-4">
    <div class="col-6 col-xl-4">
        <a href="<?= url('admin/users') ?>" class="text-decoration-none">
            <div class="card dash-card h-100 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <p class="dash-label mb-1">Tổng users</p>
                            <div class="dash-value text-dark"><?= number_format($userCount ?? 0) ?></div>
                        </div>
                        <div class="dash-icon" style="background:linear-gradient(135deg,#0d6efd,#4dabf7);color:#fff;box-shadow:0 4px 14px rgba(13,110,253,0.35)">
                            <i class="fa-solid fa-users"></i>
                        </div>
                    </div>
                </div>
            </div>
        </a>
    </div>
    <div class="col-6 col-xl-4">
        <div class="card dash-card h-100 shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <p class="dash-label mb-1">Đang hoạt động</p>
                        <div class="dash-value text-success"><?= number_format($activeCount ?? 0) ?></div>
                    </div>
                    <div class="dash-icon" style="background:linear-gradient(135deg,#198754,#20c997);color:#fff;box-shadow:0 4px 14px rgba(25,135,84,0.35)">
                        <i class="fa-solid fa-user-check"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-4">
        <div class="card dash-card h-100 shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <p class="dash-label mb-1">Đã khóa</p>
                        <div class="dash-value text-danger"><?= number_format($bannedCount ?? 0) ?></div>
                    </div>
                    <div class="dash-icon" style="background:linear-gradient(135deg,#dc3545,#f87171);color:#fff;box-shadow:0 4px 14px rgba(220,53,69,0.35)">
                        <i class="fa-solid fa-user-lock"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bảng danh sách -->
<div class="dash-section">
    <div class="dash-section-header">
        <span><i class="fa-solid fa-users me-2 text-primary"></i>Danh sách users</span>
    </div>
    <div class="dash-table-wrap">
        <table id="tableUsers" class="table table-hover w-100">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Username</th>
                    <th>Họ tên</th>
                    <th>Email</th>
                    <th class="text-end">Số dư</th>
                    <th class="text-center">Role</th>
                    <th class="text-center">Trạng thái</th>
                    <th class="text-end">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $u): ?>
                <tr>
                    <td class="text-muted"><?= $u['id'] ?></td>
                    <td><strong><?= htmlspecialchars($u['username']) ?></strong></td>
                    <td><?= htmlspecialchars($u['name']) ?></td>
                    <td><?= htmlspecialchars($u['mail']) ?></td>
                    <td class="text-end fw-semibold"><?= number_format($u['balance']) ?>đ</td>
                    <td class="text-center">
                        <?php
                        $roleLabel = $u['role'] == 9 ? 'Admin' : ($u['role'] == 2 ? 'Support' : 'User');
                        $roleClass = $u['role'] == 9 ? 'bg-danger' : ($u['role'] == 2 ? 'bg-info' : 'bg-secondary');
                        ?>
                        <span class="role-badge badge <?= $roleClass ?>"><?= $roleLabel ?></span>
                    </td>
                    <td class="text-center">
                        <?php if ($u['id'] != $user['id']): ?>
                        <?php $uStatus = (int)$u['status']; ?>
                        <a href="<?= url('admin/user/toggle/' . $u['id']) ?>" class="btn btn-sm btn-action btn-<?= $uStatus == 1 ? 'outline-success' : 'outline-secondary' ?>" title="<?= $uStatus == 1 ? 'Đang hoạt động - Bấm để khóa' : 'Đã khóa - Bấm để mở' ?>">
                            <i class="fa-solid fa-<?= $uStatus == 1 ? 'user-check' : 'user-lock' ?>"></i> <?= $uStatus == 1 ? 'Hoạt động' : 'Khóa' ?>
                        </a>
                        <?php else: ?>
                        <span class="status-badge badge bg-success">Hoạt động</span>
                        <?php endif; ?>
                    </td>
                    <td class="text-end">
                        <?php if ($u['id'] != $user['id']): ?>
                        <div class="btn-actions-wrap justify-content-end">
                            <button type="button" class="btn btn-sm btn-action btn-outline-info" title="Đổi role" data-bs-toggle="modal" data-bs-target="#modalRole<?= $u['id'] ?>">
                                <i class="fa-solid fa-user-tag"></i>
                            </button>
                            <button type="button" class="btn btn-sm btn-action btn-outline-primary" title="Cộng tiền" data-bs-toggle="modal" data-bs-target="#modalBalance<?= $u['id'] ?>">
                                <i class="fa-solid fa-coins"></i>
                            </button>
                        </div>
                        <!-- Modal Đổi role -->
                        <div class="modal fade" id="modalRole<?= $u['id'] ?>" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <form method="POST" action="<?= url('admin/user/role/' . $u['id']) ?>">
                                        <input type="hidden" name="id" value="<?= (int)$u['id'] ?>">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Đổi role - <?= htmlspecialchars($u['username']) ?></h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="mb-2">
                                                <label class="form-label">Role</label>
                                                <select name="role" class="form-select">
                                                    <option value="1" <?= $u['role'] == 1 ? 'selected' : '' ?>>User</option>
                                                    <option value="2" <?= $u['role'] == 2 ? 'selected' : '' ?>>Support</option>
                                                    <option value="9" <?= $u['role'] == 9 ? 'selected' : '' ?>>Admin</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                                            <button type="submit" class="btn btn-primary">Lưu</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <!-- Modal Cộng tiền -->
                        <div class="modal fade" id="modalBalance<?= $u['id'] ?>" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <form method="POST" action="<?= url('admin/user/balance/' . $u['id']) ?>">
                                        <input type="hidden" name="id" value="<?= (int)$u['id'] ?>">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Cộng/Trừ tiền - <?= htmlspecialchars($u['username']) ?></h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <p class="text-muted small mb-2">Số dư hiện tại: <strong><?= number_format($u['balance']) ?>đ</strong></p>
                                            <div class="mb-2">
                                                <label class="form-label">Số tiền (để trừ thì nhập số âm)</label>
                                                <input type="number" name="amount" class="form-control" step="1000" required placeholder="VD: 50000 hoặc -10000" value="">
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                                            <button type="submit" class="btn btn-primary">Lưu</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <?php else: ?>
                        <span class="text-muted small">(Bạn)</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($users)): ?>
                <tr><td colspan="8" class="text-center text-muted py-4"><i class="fa-solid fa-inbox me-2"></i>Chưa có user nào</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php
$content = ob_get_clean();
$hasUsers = !empty($users);
$scripts = '
<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/datatables.net@1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/datatables.net-bs5@1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script>
$(function(){
    ' . ($hasUsers ? '$("#tableUsers").DataTable({pageLength:10,language:{url:"https://cdn.datatables.net/plug-ins/1.13.6/i18n/vi.json"},order:[[0,"desc"]]});' : '') . '
});
</script>';
require ROOT_PATH . '/views/layout_admin.php';
