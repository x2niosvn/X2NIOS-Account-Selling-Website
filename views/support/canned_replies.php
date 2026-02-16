<?php
$pageTitle = 'Mẫu trả lời nhanh';
$items = $items ?? [];
ob_start();
?>

<div class="support-dashboard-hero mb-4">
    <div>
        <h2 class="support-dashboard-title">Mẫu trả lời nhanh</h2>
        <p class="support-dashboard-subtitle mb-0">Quản lý các mẫu trả lời để support sử dụng nhanh trong ticket.</p>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-12 col-lg-5">
        <div class="card shadow-sm support-canned-form-card">
            <div class="card-header bg-white">
                <h6 class="mb-0">Thêm / chỉnh sửa mẫu</h6>
            </div>
            <div class="card-body">
                <form method="POST" action="<?= url('support/canned-replies/save') ?>">
                    <input type="hidden" name="id" id="cannedId" value="">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Tiêu đề mẫu</label>
                        <input type="text" name="title" id="cannedTitle" class="form-control form-control-sm" required placeholder="Ví dụ: Đã nhận yêu cầu – đang kiểm tra">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Nội dung</label>
                        <textarea name="body" id="cannedBody" class="form-control form-control-sm" rows="5" required placeholder="Nội dung sẽ được chèn vào phần trả lời ticket..."></textarea>
                    </div>
                    <div class="mb-3 row g-2">
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Thứ tự (sort)</label>
                            <input type="number" name="sort_order" id="cannedSortOrder" class="form-control form-control-sm" value="0">
                        </div>
                        <div class="col-6 d-flex align-items-center">
                            <div class="form-check mt-3">
                                <input class="form-check-input" type="checkbox" value="1" id="cannedIsActive" name="is_active" checked>
                                <label class="form-check-label small" for="cannedIsActive">
                                    Đang bật (hiển thị trong ticket)
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary btn-sm">
                            <i class="fa-solid fa-floppy-disk me-1"></i>Lưu mẫu
                        </button>
                        <button type="button" class="btn btn-outline-secondary btn-sm" id="btnCannedReset">
                            <i class="fa-solid fa-rotate-left me-1"></i>Làm mới form
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="col-12 col-lg-7">
        <div class="card shadow-sm support-canned-list-card">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h6 class="mb-0">Danh sách mẫu</h6>
            </div>
            <div class="card-body p-0">
                <?php if (empty($items)): ?>
                    <p class="text-muted p-3 mb-0">Chưa có mẫu trả lời nào. Hãy thêm mẫu mới ở khung bên trái.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover mb-0 align-middle support-canned-table">
                            <thead class="table-light">
                                <tr>
                                    <th>Tiêu đề</th>
                                    <th>Trạng thái</th>
                                    <th>Thứ tự</th>
                                    <th class="text-end">Hành động</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($items as $it): ?>
                                    <tr data-id="<?= (int)$it['id'] ?>"
                                        data-title="<?= htmlspecialchars($it['title']) ?>"
                                        data-body="<?= htmlspecialchars($it['body']) ?>"
                                        data-sort_order="<?= (int)$it['sort_order'] ?>"
                                        data-is_active="<?= (int)$it['is_active'] ?>">
                                        <td class="small">
                                            <strong><?= htmlspecialchars($it['title']) ?></strong>
                                        </td>
                                        <td>
                                            <?php if ((int)$it['is_active'] === 1): ?>
                                                <span class="badge bg-success">Đang bật</span>
                                            <?php else: ?>
                                                <span class="badge bg-secondary">Đang tắt</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="small"><?= (int)$it['sort_order'] ?></td>
                                        <td class="text-end">
                                            <button type="button" class="btn btn-sm btn-outline-primary btnCannedEdit">
                                                <i class="fa-solid fa-pen-to-square me-1"></i>Sửa
                                            </button>
                                            <a href="<?= url('support/canned-replies/toggle/' . (int)$it['id']) ?>" class="btn btn-sm btn-outline-warning">
                                                <?= (int)$it['is_active'] === 1 ? 'Tắt' : 'Bật' ?>
                                            </a>
                                            <a href="<?= url('support/canned-replies/delete/' . (int)$it['id']) ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Xóa mẫu này?');">
                                                <i class="fa-solid fa-trash-can"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<style>
.support-canned-form-card,
.support-canned-list-card {
    border-radius: 14px;
}
.support-canned-table td,
.support-canned-table th {
    font-size: 0.88rem;
}
</style>
<?php
$content = ob_get_clean();
$scripts = '<script>
document.addEventListener("DOMContentLoaded", function() {
    var rows = document.querySelectorAll(".support-canned-table .btnCannedEdit");
    var idInput = document.getElementById("cannedId");
    var titleInput = document.getElementById("cannedTitle");
    var bodyInput = document.getElementById("cannedBody");
    var sortInput = document.getElementById("cannedSortOrder");
    var activeInput = document.getElementById("cannedIsActive");
    var resetBtn = document.getElementById("btnCannedReset");

    function resetForm() {
        if (!idInput) return;
        idInput.value = "";
        if (titleInput) titleInput.value = "";
        if (bodyInput) bodyInput.value = "";
        if (sortInput) sortInput.value = "0";
        if (activeInput) activeInput.checked = true;
    }

    if (rows && idInput && titleInput && bodyInput && sortInput && activeInput) {
        rows.forEach(function(btn) {
            btn.addEventListener("click", function() {
                var tr = this.closest("tr");
                if (!tr) return;
                idInput.value = tr.getAttribute("data-id") || "";
                titleInput.value = tr.getAttribute("data-title") || "";
                bodyInput.value = tr.getAttribute("data-body") || "";
                sortInput.value = tr.getAttribute("data-sort_order") || "0";
                activeInput.checked = (tr.getAttribute("data-is_active") === "1");
                window.scrollTo({ top: 0, behavior: "smooth" });
            });
        });
    }

    if (resetBtn) {
        resetBtn.addEventListener("click", function(e) {
            e.preventDefault();
            resetForm();
        });
    }
});
</script>';
require ROOT_PATH . '/views/layout_support.php';

