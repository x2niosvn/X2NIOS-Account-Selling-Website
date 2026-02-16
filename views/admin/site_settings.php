<?php
$pageTitle = 'Cài đặt thông tin web';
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
.form-section-body textarea.form-control { min-height: 80px; }
.social-input-group { display: flex; align-items: center; gap: 0.5rem; }
.social-input-group .input-icon { width: 36px; height: 36px; display: flex; align-items: center; justify-content: center; border-radius: 8px; color: #fff; flex-shrink: 0; }
.social-input-group .input-icon.fb { background: #1877f2; }
.social-input-group .input-icon.tg { background: #0088cc; }
.social-input-group .input-icon.zalo { background: #0068ff; }
.social-input-group .input-icon.discord { background: #5865f2; }
.social-input-group .input-icon.twitter { background: #1da1f2; }
.social-input-group .input-icon.yt { background: #ff0000; }
.social-input-group .input-icon.tiktok { background: #000; }
</style>

<form method="POST">
    <!-- SEO & Title -->
    <div class="form-section">
        <div class="form-section-header">
            <i class="fa-solid fa-globe text-primary"></i>
            Thông tin cơ bản & SEO
        </div>
        <div class="form-section-body">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Title trang web</label>
                    <input type="text" name="site_title" class="form-control" placeholder="VD: X2NIOS - Mua tài khoản giá rẻ" value="<?= htmlspecialchars($settings['site_title'] ?? '') ?>">
                    <small class="text-muted">Hiển thị trên tab trình duyệt</small>
                </div>
                <div class="col-12">
                    <label class="form-label">Meta Description (SEO)</label>
                    <textarea name="site_description" class="form-control" placeholder="Mô tả hiển thị trên Google (tối đa ~160 ký tự)" rows="2"><?= htmlspecialchars($settings['site_description'] ?? '') ?></textarea>
                </div>
                <div class="col-12">
                    <label class="form-label">Meta Keywords (SEO)</label>
                    <input type="text" name="site_keywords" class="form-control" placeholder=" netflix, spotify, mua tài khoản, giá rẻ..." value="<?= htmlspecialchars($settings['site_keywords'] ?? '') ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Logo URL</label>
                    <input type="text" name="logo_url" class="form-control" placeholder="https://..." value="<?= htmlspecialchars($settings['logo_url'] ?? '') ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Favicon URL</label>
                    <input type="text" name="favicon_url" class="form-control" placeholder="https://..." value="<?= htmlspecialchars($settings['favicon_url'] ?? '') ?>">
                </div>
            </div>
        </div>
    </div>

    <!-- Trang chủ -->
    <div class="form-section">
        <div class="form-section-header">
            <i class="fa-solid fa-house text-primary"></i>
            Thông tin trang chủ (Hero)
        </div>
        <div class="form-section-body">
            <div class="row g-3">
                <div class="col-12">
                    <label class="form-label">Tiêu đề hero</label>
                    <input type="text" name="home_title" class="form-control" placeholder="Mua tài khoản giá rẻ" value="<?= htmlspecialchars($settings['home_title'] ?? '') ?>">
                </div>
                <div class="col-12">
                    <label class="form-label">Mô tả phụ (subtitle)</label>
                    <input type="text" name="home_subtitle" class="form-control" placeholder="Netflix, Spotify, Game và nhiều tài khoản khác với giá ưu đãi" value="<?= htmlspecialchars($settings['home_subtitle'] ?? '') ?>">
                </div>
            </div>
        </div>
    </div>

    <!-- Mạng xã hội -->
    <div class="form-section">
        <div class="form-section-header">
            <i class="fa-solid fa-share-nodes text-primary"></i>
            Liên kết mạng xã hội
        </div>
        <div class="form-section-body">
            <div class="row g-3">
                <div class="col-12">
                    <label class="form-label">Facebook</label>
                    <div class="social-input-group">
                        <span class="input-icon fb"><i class="fa-brands fa-facebook-f"></i></span>
                        <input type="url" name="social_facebook" class="form-control" placeholder="https://facebook.com/..." value="<?= htmlspecialchars($settings['social_facebook'] ?? '') ?>">
                    </div>
                </div>
                <div class="col-12">
                    <label class="form-label">Telegram</label>
                    <div class="social-input-group">
                        <span class="input-icon tg"><i class="fa-brands fa-telegram"></i></span>
                        <input type="url" name="social_telegram" class="form-control" placeholder="https://t.me/..." value="<?= htmlspecialchars($settings['social_telegram'] ?? '') ?>">
                    </div>
                </div>
                <div class="col-12">
                    <label class="form-label">Zalo</label>
                    <div class="social-input-group">
                        <span class="input-icon zalo"><i class="fa-solid fa-phone"></i></span>
                        <input type="text" name="social_zalo" class="form-control" placeholder="Số điện thoại hoặc link Zalo" value="<?= htmlspecialchars($settings['social_zalo'] ?? '') ?>">
                    </div>
                </div>
                <div class="col-12">
                    <label class="form-label">Discord</label>
                    <div class="social-input-group">
                        <span class="input-icon discord"><i class="fa-brands fa-discord"></i></span>
                        <input type="url" name="social_discord" class="form-control" placeholder="https://discord.gg/..." value="<?= htmlspecialchars($settings['social_discord'] ?? '') ?>">
                    </div>
                </div>
                <div class="col-12">
                    <label class="form-label">Twitter / X</label>
                    <div class="social-input-group">
                        <span class="input-icon twitter"><i class="fa-brands fa-x-twitter"></i></span>
                        <input type="url" name="social_twitter" class="form-control" placeholder="https://x.com/..." value="<?= htmlspecialchars($settings['social_twitter'] ?? '') ?>">
                    </div>
                </div>
                <div class="col-12">
                    <label class="form-label">YouTube</label>
                    <div class="social-input-group">
                        <span class="input-icon yt"><i class="fa-brands fa-youtube"></i></span>
                        <input type="url" name="social_youtube" class="form-control" placeholder="https://youtube.com/..." value="<?= htmlspecialchars($settings['social_youtube'] ?? '') ?>">
                    </div>
                </div>
                <div class="col-12">
                    <label class="form-label">TikTok</label>
                    <div class="social-input-group">
                        <span class="input-icon tiktok"><i class="fa-brands fa-tiktok"></i></span>
                        <input type="url" name="social_tiktok" class="form-control" placeholder="https://tiktok.com/..." value="<?= htmlspecialchars($settings['social_tiktok'] ?? '') ?>">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Thông báo trang chủ (toàn màn hình) -->
    <div class="form-section">
        <div class="form-section-header">
            <i class="fa-solid fa-bullhorn text-primary"></i>
            Thông báo trang chủ (toàn màn hình)
        </div>
        <div class="form-section-body">
            <div class="mb-3">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="announcement_enabled" value="1" id="announcement_enabled" <?= !empty($settings['announcement_enabled']) ? 'checked' : '' ?>>
                    <label class="form-check-label fw-semibold" for="announcement_enabled">Bật thông báo toàn màn hình khi vào trang chủ</label>
                </div>
                <small class="text-muted">Chỉ hiện ở trang chủ. Người dùng có thể đóng bằng nút; lần sau vào lại sẽ hiện lại (hoặc nhớ đóng trong phiên).</small>
            </div>
            <div class="mb-0">
                <label class="form-label">Nội dung thông báo (có thể dùng HTML)</label>
                <textarea name="announcement_content" class="form-control" rows="5" placeholder="VD: Thông báo bảo trì, khuyến mãi, hướng dẫn... Có thể dùng HTML: <strong>, <a>, <br>..."><?= htmlspecialchars($settings['announcement_content'] ?? '') ?></textarea>
            </div>
        </div>
    </div>

    <!-- Banner 2 bên -->
    <div class="form-section">
        <div class="form-section-header">
            <i class="fa-solid fa-rectangle-ad text-primary"></i>
            Banner 2 bên (trái & phải)
        </div>
        <div class="form-section-body">
            <div class="mb-4">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="banner_enabled" value="1" id="banner_enabled" <?= !empty($settings['banner_enabled']) ? 'checked' : '' ?>>
                    <label class="form-check-label fw-semibold" for="banner_enabled">Bật banner 2 bên (chỉ hiện trên PC)</label>
                </div>
                <small class="text-muted">Tắt thì 2 cột trống 2 bên sẽ ẩn, trang full nội dung.</small>
            </div>
            <div class="row g-4">
                <div class="col-lg-6">
                    <h6 class="text-secondary mb-3">Banner trái</h6>
                    <div class="mb-3">
                        <label class="form-label">Loại nội dung</label>
                        <div class="d-flex gap-3">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="banner_left_type" id="banner_left_image" value="image" <?= ($settings['banner_left_type'] ?? 'image') === 'image' ? 'checked' : '' ?>>
                                <label class="form-check-label" for="banner_left_image">Ảnh + link</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="banner_left_type" id="banner_left_html" value="html" <?= ($settings['banner_left_type'] ?? '') === 'html' ? 'checked' : '' ?>>
                                <label class="form-check-label" for="banner_left_html">Chữ / HTML tùy chỉnh</label>
                            </div>
                        </div>
                    </div>
                    <div class="banner-left-image-fields">
                        <div class="mb-3">
                            <label class="form-label">URL ảnh banner trái</label>
                            <input type="url" name="banner_left_image_url" class="form-control" placeholder="https://..." value="<?= htmlspecialchars($settings['banner_left_image_url'] ?? '') ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Link khi click vào ảnh (để trống = không link)</label>
                            <input type="url" name="banner_left_link" class="form-control" placeholder="https://..." value="<?= htmlspecialchars($settings['banner_left_link'] ?? '') ?>">
                        </div>
                    </div>
                    <div class="banner-left-html-fields" style="display:none;">
                        <label class="form-label">HTML / chữ tùy chỉnh (banner trái)</label>
                        <textarea name="banner_left_html" class="form-control" rows="4" placeholder="VD: <a href='...'><img src='...' alt=''></a> hoặc đoạn chữ, HTML bất kỳ"><?= htmlspecialchars($settings['banner_left_html'] ?? '') ?></textarea>
                    </div>
                </div>
                <div class="col-lg-6">
                    <h6 class="text-secondary mb-3">Banner phải</h6>
                    <div class="mb-3">
                        <label class="form-label">Loại nội dung</label>
                        <div class="d-flex gap-3">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="banner_right_type" id="banner_right_image" value="image" <?= ($settings['banner_right_type'] ?? 'image') === 'image' ? 'checked' : '' ?>>
                                <label class="form-check-label" for="banner_right_image">Ảnh + link</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="banner_right_type" id="banner_right_html" value="html" <?= ($settings['banner_right_type'] ?? '') === 'html' ? 'checked' : '' ?>>
                                <label class="form-check-label" for="banner_right_html">Chữ / HTML tùy chỉnh</label>
                            </div>
                        </div>
                    </div>
                    <div class="banner-right-image-fields">
                        <div class="mb-3">
                            <label class="form-label">URL ảnh banner phải</label>
                            <input type="url" name="banner_right_image_url" class="form-control" placeholder="https://..." value="<?= htmlspecialchars($settings['banner_right_image_url'] ?? '') ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Link khi click vào ảnh (để trống = không link)</label>
                            <input type="url" name="banner_right_link" class="form-control" placeholder="https://..." value="<?= htmlspecialchars($settings['banner_right_link'] ?? '') ?>">
                        </div>
                    </div>
                    <div class="banner-right-html-fields" style="display:none;">
                        <label class="form-label">HTML / chữ tùy chỉnh (banner phải)</label>
                        <textarea name="banner_right_html" class="form-control" rows="4" placeholder="VD: <a href='...'><img src='...' alt=''></a> hoặc đoạn chữ"><?= htmlspecialchars($settings['banner_right_html'] ?? '') ?></textarea>
                    </div>
                </div>
            </div>
            <script>
            (function(){
                function toggleBannerLeft() {
                    var isHtml = document.getElementById('banner_left_html').checked;
                    document.querySelector('.banner-left-image-fields').style.display = isHtml ? 'none' : 'block';
                    document.querySelector('.banner-left-html-fields').style.display = isHtml ? 'block' : 'none';
                }
                function toggleBannerRight() {
                    var isHtml = document.getElementById('banner_right_html').checked;
                    document.querySelector('.banner-right-image-fields').style.display = isHtml ? 'none' : 'block';
                    document.querySelector('.banner-right-html-fields').style.display = isHtml ? 'block' : 'none';
                }
                document.getElementById('banner_left_image').onchange = document.getElementById('banner_left_html').onchange = toggleBannerLeft;
                document.getElementById('banner_right_image').onchange = document.getElementById('banner_right_html').onchange = toggleBannerRight;
                toggleBannerLeft();
                toggleBannerRight();
            })();
            </script>
        </div>
    </div>

    <div class="mb-4">
        <button type="submit" class="btn btn-primary btn-lg"><i class="fa-solid fa-save me-1"></i>Lưu cài đặt</button>
    </div>
</form>

<?php
$content = ob_get_clean();
require ROOT_PATH . '/views/layout_admin.php';
