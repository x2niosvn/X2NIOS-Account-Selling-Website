<?php
$pageTitle = 'Mã giảm giá';
ob_start();
?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/datatables.net-bs5@1.13.6/css/dataTables.bootstrap5.min.css">
<style>
.dash-section { background: #fff; border-radius: 16px; box-shadow: 0 2px 16px rgba(0,0,0,0.06); margin-bottom: 1.5rem; overflow: hidden; border: 1px solid rgba(0,0,0,0.04); }
.dash-section-header { padding: 1rem 1.5rem; background: linear-gradient(180deg,#fafbfc 0%,#fff 100%); border-bottom: 1px solid #e2e8f0; font-weight: 600; font-size: 0.95rem; color: #334155; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 0.5rem; }
.dash-section-header .btn { border-radius: 10px; font-weight: 500; padding: 0.4rem 0.9rem; font-size: 0.8rem; }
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
@media (max-width: 576px) {
    .dash-section-header { padding: 0.9rem 1rem; font-size: 0.9rem; }
    .dash-table-wrap { padding: 0.75rem 1rem; overflow-x: auto; }
}
</style>

<div class="dash-section mb-4">
    <div class="dash-section-header d-flex justify-content-between align-items-center">
        <span><i class="fa-solid fa-ticket-simple me-2 text-primary"></i>Danh sách mã giảm giá</span>
        <a href="<?= url('admin/coupons/add') ?>" class="btn btn-sm btn-primary">
            <i class="fa-solid fa-plus me-1"></i>Thêm mã
        </a>
    </div>
    <div class="dash-table-wrap">
        <div class="table-responsive">
            <table id="tableCoupons" class="table table-hover align-middle w-100">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Mã</th>
                        <th class="text-end">Giảm (%)</th>
                        <th>Giới hạn</th>
                        <th>Đã dùng</th>
                        <th>One-time</th>
                        <th>Thời gian</th>
                        <th class="text-end">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($coupons)): ?>
                    <tr><td colspan="8" class="text-center text-muted py-4"><i class="fa-solid fa-ticket-simple me-1"></i>Chưa có mã giảm giá nào</td></tr>
                    <?php else: ?>
                    <?php foreach ($coupons as $c): ?>
                    <tr>
                        <td class="text-muted"><?= $c['id'] ?></td>
                        <td>
                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                <span class="badge bg-primary-subtle text-primary px-3 py-2"><?= htmlspecialchars($c['coupon_code']) ?></span>
                                <button
                                    type="button"
                                    class="btn btn-sm btn-outline-secondary btn-action btn-copy-coupon"
                                    data-code="<?= htmlspecialchars($c['coupon_code']) ?>"
                                    data-discount="<?= (float)$c['discount'] ?>"
                                    data-use-limit="<?= (int)$c['use_limit'] ?>"
                                    data-one-time="<?= (int)($c['one_time'] ?? 0) ?>"
                                    data-start="<?= htmlspecialchars($c['start_time'] ?? '') ?>"
                                    data-end="<?= htmlspecialchars($c['end_time'] ?? '') ?>"
                                >
                                    <i class="fa-solid fa-copy me-1"></i>Copy
                                </button>
                            </div>
                        </td>
                        <td class="text-end"><?= (float)$c['discount'] ?>%</td>
                        <td>
                            <?php if ((int)$c['use_limit'] === 0): ?>
                                <span class="text-muted">Không giới hạn</span>
                            <?php else: ?>
                                <?= (int)$c['use_limit'] ?>
                            <?php endif; ?>
                        </td>
                        <td><?= (int)$c['total_used'] ?></td>
                        <td>
                            <?php if (!empty($c['one_time'])): ?>
                                <span class="badge bg-info text-dark">Mỗi user 1 lần</span>
                            <?php else: ?>
                                <span class="text-muted">Không</span>
                            <?php endif; ?>
                        </td>
                        <td style="font-size:0.8rem;">
                            <?php if (!empty($c['start_time'])): ?>
                                <div>Từ: <?= htmlspecialchars($c['start_time']) ?></div>
                            <?php endif; ?>
                            <?php if (!empty($c['end_time'])): ?>
                                <div>Đến: <?= htmlspecialchars($c['end_time']) ?></div>
                            <?php endif; ?>
                            <?php if (empty($c['start_time']) && empty($c['end_time'])): ?>
                                <span class="text-muted">Luôn hiệu lực</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-end">
                            <a href="<?= url('admin/coupons/edit/' . $c['id']) ?>" class="btn btn-sm btn-outline-primary btn-action"><i class="fa-solid fa-pen"></i></a>
                            <a href="<?= url('admin/coupons/delete/' . $c['id']) ?>" class="btn btn-sm btn-outline-danger btn-action" onclick="return confirm('Xóa mã này?');"><i class="fa-solid fa-trash"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php
$content = ob_get_clean();
$content .= <<<HTML
<script>
document.addEventListener('DOMContentLoaded', function() {
  var buttons = document.querySelectorAll('.btn-copy-coupon');
  buttons.forEach(function(btn) {
    btn.addEventListener('click', function() {
      var code = this.dataset.code || '';
      var discount = parseFloat(this.dataset.discount || '0');
      var useLimit = parseInt(this.dataset.useLimit || '0', 10);
      var oneTime = parseInt(this.dataset.oneTime || '0', 10) === 1;
      var start = this.dataset.start || '';
      var end = this.dataset.end || '';

      var lines = [];
      lines.push('MÃ GIẢM GIÁ: ' + code);
      lines.push('Giảm: ' + (discount > 0 ? discount + '%' : '0%'));

      if (start || end) {
        var th = 'Từ: ' + (start || '-');
        th += ' | Đến: ' + (end || '-');
        lines.push('Thời hạn: ' + th);
      } else {
        lines.push('Thời hạn: Không giới hạn');
      }

      if (useLimit > 0) {
        lines.push('Số lượt dùng tối đa: ' + useLimit);
      } else {
        lines.push('Số lượt dùng: Không giới hạn');
      }

      lines.push('Sử dụng: ' + (oneTime ? 'Mỗi tài khoản chỉ dùng được 1 lần' : 'Không giới hạn theo tài khoản'));

      var text = lines.join('\\n');
      navigator.clipboard.writeText(text).then(function() {
        if (typeof showToast === 'function') {
          showToast('Đã copy thông tin mã giảm giá.', 'success');
        } else {
          alert('Đã copy thông tin mã giảm giá.');
        }
      }).catch(function() {
        if (typeof showToast === 'function') {
          showToast('Không thể copy. Vui lòng thử lại.', 'danger');
        } else {
          alert('Không thể copy. Vui lòng thử lại.');
        }
      });
    });
  });
});
</script>
HTML;
$hasCoupons = !empty($coupons);
$scripts = '
<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/datatables.net@1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/datatables.net-bs5@1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script>
$(function(){
    ' . ($hasCoupons ? '$("#tableCoupons").DataTable({pageLength:25,language:{url:"https://cdn.datatables.net/plug-ins/1.13.6/i18n/vi.json"},order:[[0,"desc"]]});' : '') . '
});
</script>';
require ROOT_PATH . '/views/layout_admin.php';
?>

