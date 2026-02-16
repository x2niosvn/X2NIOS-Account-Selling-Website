<?php
$pageTitle = 'Cài đặt thông báo';
$settings = $notifySettings ?? ['channel' => 0, 'discord_webhook_url' => ''];
$channel = (int)($settings['channel'] ?? 0);
$webhook = trim((string)($settings['discord_webhook_url'] ?? ''));
ob_start();
?>

<div class="support-dashboard-hero mb-4">
    <div>
        <h2 class="support-dashboard-title">Cài đặt thông báo</h2>
        <p class="support-dashboard-subtitle mb-0">Chọn cách nhận thông báo khi có ticket mới, ticket gấp hoặc cập nhật liên quan đến bạn.</p>
    </div>
</div>

<div class="card shadow-sm" style="border-radius:14px; overflow:hidden;">
    <div class="card-header bg-white">
        <h6 class="mb-0">Kênh nhận thông báo</h6>
    </div>
    <div class="card-body">
        <form method="POST" action="<?= url('support/notifications') ?>">
            <div class="mb-3">
                <label class="form-label small fw-semibold">Hình thức nhận thông báo</label>
                <div class="d-flex flex-column gap-1">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="channel" id="chNone" value="0" <?= $channel === 0 ? 'checked' : '' ?>>
                        <label class="form-check-label" for="chNone">
                            Không nhận thông báo tự động
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="channel" id="chEmail" value="1" <?= $channel === 1 ? 'checked' : '' ?>>
                        <label class="form-check-label" for="chEmail">
                            Email (theo địa chỉ tài khoản của bạn)
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="channel" id="chDiscord" value="2" <?= $channel === 2 ? 'checked' : '' ?>>
                        <label class="form-check-label" for="chDiscord">
                            Discord Webhook cá nhân
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="channel" id="chBoth" value="3" <?= $channel === 3 ? 'checked' : '' ?>>
                        <label class="form-check-label" for="chBoth">
                            Cả Email và Discord Webhook
                        </label>
                    </div>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label small fw-semibold">Discord Webhook URL</label>
                <input type="url" name="discord_webhook_url" id="discordWebhook" class="form-control" placeholder="https://discord.com/api/webhooks/..." value="<?= htmlspecialchars($webhook) ?>">
                <small class="text-muted">
                    Chỉ cần nhập khi chọn kênh Discord. Bạn có thể dùng webhook riêng để nhận thông báo cá nhân (ví dụ kênh riêng trên Discord).
                </small>
            </div>
            <button type="submit" class="btn btn-primary">
                <i class="fa-solid fa-save me-1"></i>Lưu cài đặt
            </button>
        </form>
    </div>
</div>

<?php
$content = ob_get_clean();
require ROOT_PATH . '/views/layout_support.php';

