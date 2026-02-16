<?php
$pageTitle = htmlspecialchars($product['name']);
ob_start();
?>
<!-- Hero Banner -->
<div class="hero-banner hero-banner-sm mb-4">
    <div class="hero-content">
        <nav class="breadcrumb-detail mb-2">
            <a href="<?= url() ?>"><i class="fa-solid fa-house me-1"></i>Trang chủ</a>
            <span class="separator">/</span>
            <span class="current"><?= htmlspecialchars($product['name']) ?></span>
        </nav>
        <h1 class="hero-title"><?= htmlspecialchars($product['name']) ?></h1>
        <p class="hero-subtitle"><?= htmlspecialchars($product['type_name'] ?? '') ?></p>
    </div>
</div>

<!-- Product Detail Card -->
<div class="product-detail-card">
    <div class="row g-4">
        <div class="col-lg-5">
            <div class="product-detail-image-wrap">
                <?php if (!empty($product['image'])): ?>
                    <img src="<?= htmlspecialchars($product['image']) ?>" class="product-detail-img" alt="<?= htmlspecialchars($product['name']) ?>" data-lightbox-img="<?= htmlspecialchars($product['image']) ?>">
                <?php else: ?>
                    <div class="product-detail-img-placeholder">
                        <i class="fa-solid fa-image"></i>
                    </div>
                <?php endif; ?>
                <span class="product-detail-badge"><?= htmlspecialchars($product['type_name'] ?? '') ?></span>
                <?php if (($product['available_count'] ?? 0) > 0): ?>
                    <span class="product-detail-stock">Còn <?= $product['available_count'] ?></span>
                <?php else: ?>
                    <span class="product-detail-stock out">Hết hàng</span>
                <?php endif; ?>
            </div>
            
            <?php if (!empty($product['description_images'])): ?>
            <div class="product-gallery-carousel mt-3">
                <div class="carousel-wrap">
                    <div class="carousel-track carousel-gallery" id="productGalleryCarousel">
                        <?php foreach ($product['description_images'] as $img): ?>
                            <?php if (trim($img)): ?>
                                <div class="carousel-card gallery-carousel-item" data-lightbox-img="<?= htmlspecialchars(trim($img)) ?>">
                                    <img src="<?= htmlspecialchars(trim($img)) ?>" alt="Mô tả">
                                </div>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>

        <div class="col-lg-7">
            <div class="product-detail-info">
                <div class="product-detail-title-row d-flex align-items-center justify-content-between mb-2">
                    <h2 class="product-detail-title mb-0"><?= htmlspecialchars($product['name']) ?></h2>
                    <div>
                        <?php if (!empty($user)): ?>
                            <button
                                type="button"
                                class="btn btn-favorite-toggle <?= !empty($isFavorite) ? 'active' : '' ?>"
                                data-product-id="<?= $product['id'] ?>"
                                data-url="<?= url('favorite/toggle') ?>"
                                title="<?= !empty($isFavorite) ? 'Bỏ khỏi yêu thích' : 'Thêm vào yêu thích' ?>"
                            >
                                <i class="<?= !empty($isFavorite) ? 'fa-solid' : 'fa-regular' ?> fa-heart"></i>
                            </button>
                        <?php else: ?>
                            <a href="<?= url('login') ?>" class="btn btn-favorite-toggle" title="Đăng nhập để thêm yêu thích">
                                <i class="fa-regular fa-heart"></i>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>

                    <div class="product-detail-price">
                    <?php if (!empty($product['variants'])): 
                        $variantStock = $product['variant_stock'] ?? [];
                        $firstAvail = null;
                        foreach ($product['variants'] as $v) {
                            if (($variantStock[$v['id']] ?? 0) > 0) { $firstAvail = $v; break; }
                        }
                        $defPrice = $firstAvail ? $firstAvail['price'] : ($product['variants'][0]['price'] ?? 0);
                        $defVariantId = $firstAvail ? $firstAvail['id'] : ($product['variants'][0]['id'] ?? '');
                    ?>
                        <span id="displayPrice"><?= number_format($defPrice) ?> đ</span>
                        <small class="text-muted d-block">Chọn gói bên dưới</small>
                    <?php else: ?>
                        <span class="text-warning">Chưa có gói. Vui lòng quay lại sau.</span>
                    <?php endif; ?>
                </div>

                <?php if (!empty($product['variants'])): ?>
                <div class="product-variant-options mb-4">
                    <h6 class="variant-section-title"><span class="title-bar"></span>Chọn gói</h6>
                    <div class="variant-cards">
                        <?php 
                        $variantStock = $product['variant_stock'] ?? [];
                        $firstAvailableVariant = null;
                        foreach ($product['variants'] as $v): 
                            $stock = (int)($variantStock[$v['id']] ?? 0);
                            $outOfStock = $stock <= 0;
                            if (!$outOfStock && $firstAvailableVariant === null) {
                                $firstAvailableVariant = $v;
                            }
                        ?>
                            <div class="variant-card <?= $outOfStock ? 'variant-out-of-stock' : 'variant-btn' ?>" 
                                data-variant-id="<?= $v['id'] ?>" data-price="<?= $v['price'] ?>" data-available="<?= $outOfStock ? '0' : '1' ?>"
                                <?= $outOfStock ? '' : 'role="button" tabindex="0"' ?>>
                                <div class="variant-card-inner">
                                    <span class="variant-name"><?= htmlspecialchars($v['name']) ?></span>
                                    <span class="variant-price"><?= number_format($v['price']) ?> đ</span>
                                    <?php if ($outOfStock): ?>
                                    <span class="variant-badge-out">Hết hàng</span>
                                    <?php endif; ?>
                                    <i class="variant-check fa-solid fa-check"></i>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>

                <div class="product-detail-meta">
                    <span class="meta-stock"><i class="fa-solid fa-box me-1"></i>Số lượng: <?= $product['available_count'] ?></span>
                </div>

                <?php if (!empty($product['description'])): ?>
                <div class="product-detail-description">
                    <h6><span class="title-bar"></span>Mô tả</h6>
                    <div class="description-content"><?= nl2br(htmlspecialchars($product['description'])) ?></div>
                </div>
                <?php endif; ?>

                <div class="product-detail-actions">
                    <?php 
                    $outOfStock = ($product['available_count'] ?? 0) <= 0 || empty($product['variants']);
                    $defPrice = 0;
                    $defVariantId = '';
                    if (!empty($product['variants'])) {
                        $vStock = $product['variant_stock'] ?? [];
                        foreach ($product['variants'] as $v) {
                            if (($vStock[$v['id']] ?? 0) > 0) {
                                $defPrice = $v['price'];
                                $defVariantId = $v['id'];
                                break;
                            }
                        }
                    }
                    ?>
                    <?php if ($outOfStock): ?>
                        <span class="btn btn-view-detail btn-view-detail-lg btn-disabled">
                            <i class="fa-solid fa-ban me-2"></i>Hết hàng
                        </span>
                    <?php elseif (!empty($user)): ?>
                        <button type="button" class="btn btn-view-detail btn-view-detail-lg" id="btnBuy" data-product-id="<?= $product['id'] ?>" data-product-name="<?= htmlspecialchars($product['name']) ?>" data-price="<?= $defPrice ?>" data-variant-id="<?= $defVariantId ?>" data-buy-url="<?= htmlspecialchars(url('product/buy')) ?>">
                            <i class="fa-solid fa-cart-shopping me-2"></i>Mua ngay
                        </button>
                    <?php else: ?>
                        <a href="<?= url('login') ?>" class="btn btn-view-detail btn-view-detail-lg btn-warning">
                            <i class="fa-solid fa-right-to-bracket me-2"></i>Đăng nhập để mua
                        </a>
                    <?php endif; ?>
                </div>

                <!-- Đánh giá sản phẩm -->
                <div class="product-reviews-section">
                    <h6 class="variant-section-title"><span class="title-bar"></span>Đánh giá</h6>
                    <?php
                    $reviewStats = $reviewStats ?? null;
                    $reviews = $reviews ?? [];
                    $canReview = $canReview ?? false;
                    $totalReviews = count($reviews);
                    $avgStars = $reviewStats ? round((float)$reviewStats['avg_stars'], 1) : 0;
                    ?>
                    <?php if ($totalReviews > 0): ?>
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <span class="review-avg-stars text-warning">
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <i class="fa-star <?= $i <= round($avgStars) ? 'fa-solid' : 'fa-regular' ?>"></i>
                            <?php endfor; ?>
                        </span>
                        <span class="text-muted small"><?= $avgStars ?> (<?= $totalReviews ?> đánh giá)</span>
                    </div>
                    <?php endif; ?>

                    <?php if (!empty($user) && $canReview): ?>
                    <form id="formReview" class="review-form mb-4">
                        <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                        <div class="mb-3">
                            <label class="form-label d-block">Chọn sao</label>
                            <div class="review-stars-input d-flex gap-1">
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <button type="button" class="btn btn-link p-0 review-star-btn" data-stars="<?= $i ?>" title="<?= $i ?> sao"><i class="fa-star <?= $i <= 5 ? 'fa-solid' : 'fa-regular' ?>"></i></button>
                                <?php endfor; ?>
                            </div>
                            <input type="hidden" name="stars" id="reviewStars" value="5">
                        </div>
                        <div class="mb-3">
                            <label for="reviewComment" class="form-label d-block">Mô tả ngắn (tối đa 50 ký tự)</label>
                            <input type="text" class="form-control" id="reviewComment" name="comment" maxlength="50" placeholder="Viết đánh giá ngắn...">
                            <small class="text-muted"><span id="reviewCharCount">0</span>/50</small>
                        </div>
                        <button type="submit" class="btn btn-view-detail btn-view-detail-lg" style="width: auto; padding: 0.5rem 1.5rem;"><i class="fa-solid fa-paper-plane me-2"></i>Gửi đánh giá</button>
                    </form>
                    <?php elseif (!empty($user) && !$canReview): ?>
                    <p class="text-muted small mb-0">Chỉ có thể đánh giá trong 15 ngày sau khi mua. Bạn đã đánh giá hoặc chưa mua sản phẩm này.</p>
                    <?php endif; ?>

                    <div class="review-list" id="reviewList">
                        <?php if (empty($reviews)): ?>
                            <p class="text-muted small mb-0">Chưa có đánh giá nào.</p>
                        <?php else: ?>
                            <?php foreach ($reviews as $r): ?>
                            <div class="review-item">
                                <?php $revUsername = $r['username'] ?? ''; ?>
                                <img src="<?= avatar_url($revUsername !== '' ? $revUsername : 'guest', 40) ?>" alt="" class="review-item-avatar" width="40" height="40">
                                <div class="review-item-body">
                                    <div class="review-item-head">
                                        <span class="review-item-name"><?= htmlspecialchars($revUsername !== '' ? (mb_substr($revUsername, 0, 1) . '***') : 'Khách') ?></span>
                                        <span class="review-item-stars text-warning">
                                            <?php $rs = (int)($r['stars'] ?? 0); for ($i = 1; $i <= 5; $i++): ?>
                                                <i class="fa-<?= $i <= $rs ? 'solid' : 'regular' ?> fa-star"></i>
                                            <?php endfor; ?>
                                        </span>
                                        <span class="review-item-date"><?= date('d/m/Y', strtotime($r['create_time'] ?? '')) ?></span>
                                    </div>
                                    <?php if (!empty(trim($r['comment']))): ?>
                                    <p class="review-item-comment"><?= htmlspecialchars($r['comment']) ?></p>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                    <?php $reviewsTotal = (int)($reviewsTotal ?? 0); if ($reviewsTotal > 5): ?>
                    <div class="text-center mt-3">
                        <button type="button" class="btn btn-review-load-more" id="reviewLoadMore" data-product-id="<?= $product['id'] ?>" data-offset="5">
                            <i class="fa-solid fa-chevron-down me-1"></i>Xem thêm đánh giá
                        </button>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
    </div>
</div>
</div>

<!-- Modal Lightbox xem ảnh -->
<div class="modal fade" id="imageLightboxModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content" style="background: transparent; border: none;">
            <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3" style="z-index: 1051; filter: drop-shadow(0 2px 8px rgba(0,0,0,0.5));" data-bs-dismiss="modal" aria-label="Đóng"></button>
            <div class="modal-body p-0 text-center">
                <img id="lightboxImage" src="" alt="Xem ảnh" style="max-width: 100%; max-height: 90vh; border-radius: 12px; box-shadow: 0 20px 60px rgba(0,0,0,0.5);">
            </div>
        </div>
    </div>
</div>

<!-- Modal xác nhận mua -->
<div class="modal fade" id="confirmBuyModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content modal-x2nios">
            <div class="modal-header modal-x2nios-header">
                <h5 class="modal-title"><i class="fa-solid fa-cart-shopping me-2"></i>Xác nhận mua hàng</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body modal-x2nios-body">
                <p class="mb-3">Bạn có chắc muốn mua sản phẩm này?</p>

                <!-- Mã giảm giá trong modal -->
                <div class="mb-3">
                    <label for="couponCodeModal" class="form-label mb-1">Mã giảm giá (nếu có)</label>
                    <div class="input-group">
                        <input type="text" class="form-control form-control-auth" id="couponCodeModal" placeholder="Nhập mã giảm giá">
                        <button type="button" class="btn btn-apply-coupon" id="applyCouponBtn">
                            <i class="fa-solid fa-ticket-simple me-1"></i>Áp dụng
                        </button>
                    </div>
                    <small id="couponMessage" class="text-muted d-block mt-1"></small>
                </div>

                <div class="confirm-buy-summary">
                    <div class="confirm-buy-row">
                        <span class="confirm-label">Giá gốc</span>
                        <span class="confirm-value" id="confirmOriginalPrice">—</span>
                    </div>
                    <div class="confirm-buy-row">
                        <span class="confirm-label">Giảm giá</span>
                        <span class="confirm-value" id="confirmDiscount">0 đ</span>
                    </div>
                    <div class="confirm-buy-row confirm-buy-price">
                        <span class="confirm-label">Thành tiền</span>
                        <strong class="confirm-value" id="confirmPrice">—</strong>
                    </div>
                </div>

                <?php if (!empty($captchaConfig) && ($captchaConfig['provider'] ?? 'none') !== 'none' && !empty($captchaConfig['enable_buy'])): ?>
                <div class="mt-3 text-center" id="buyCaptchaContainer">
                    <label class="form-label mb-1 d-block">Xác thực Captcha</label>
                    <?php if (($captchaConfig['provider'] ?? '') === 'google' && !empty($captchaConfig['google_site_key'])): ?>
                        <div class="d-inline-block">
                            <div class="g-recaptcha" data-sitekey="<?= htmlspecialchars($captchaConfig['google_site_key']) ?>"></div>
                        </div>
                    <?php elseif (($captchaConfig['provider'] ?? '') === 'cloudflare' && !empty($captchaConfig['cf_site_key'])): ?>
                        <div class="d-inline-block">
                            <div class="cf-turnstile" data-sitekey="<?= htmlspecialchars($captchaConfig['cf_site_key']) ?>" data-theme="dark"></div>
                        </div>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
            </div>
            <div class="modal-footer modal-x2nios-footer">
                <button type="button" class="btn btn-modal-cancel" data-bs-dismiss="modal">Hủy</button>
                <button type="button" class="btn btn-modal-confirm" id="confirmBuyBtn">
                    <i class="fa-solid fa-check me-1"></i>Xác nhận mua
                </button>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();

$captchaProviderJs = '';
if (!empty($captchaConfig) && ($captchaConfig['provider'] ?? 'none') !== 'none' && !empty($captchaConfig['enable_buy'])) {
    $prov = $captchaConfig['provider'];
    if ($prov === 'google' || $prov === 'cloudflare') {
        $captchaProviderJs = "<script>window.captchaProvider = '" . $prov . "';</script>";
    }
}

$reviewUrl = url('product/review');
$reviewsMoreUrl = url('product/reviews-more');
$scripts = $captchaProviderJs . '<script>var buyUrl = "' . url('product/buy') . '"; var ordersUrl = "' . url('orders') . '"; var reviewUrl = "' . $reviewUrl . '"; var reviewsMoreUrl = "' . $reviewsMoreUrl . '";</script>
<script>
(function() {
    function initCarouselAutoScroll(id, interval) {
        var el = document.getElementById(id);
        if (!el) return;
        var step = 180;
        setInterval(function() {
            el.scrollBy({ left: step, behavior: "smooth" });
            if (el.scrollLeft + el.clientWidth >= el.scrollWidth - 5) el.scrollTo({ left: 0, behavior: "smooth" });
        }, interval || 3500);
    }
    document.addEventListener("DOMContentLoaded", function() {
        initCarouselAutoScroll("productGalleryCarousel", 3800);
        
        // Lightbox cho ảnh
        var lightboxModal = document.getElementById("imageLightboxModal");
        var lightboxImg = document.getElementById("lightboxImage");
        if (lightboxModal && lightboxImg) {
            document.querySelectorAll("[data-lightbox-img]").forEach(function(el) {
                el.style.cursor = "pointer";
                el.addEventListener("click", function() {
                    var imgSrc = this.dataset.lightboxImg || this.src;
                    lightboxImg.src = imgSrc;
                    new bootstrap.Modal(lightboxModal).show();
                });
            });
        }

        // Đánh giá: chọn sao
        var starBtns = document.querySelectorAll(".review-star-btn");
        var reviewStarsInput = document.getElementById("reviewStars");
        starBtns.forEach(function(btn) {
            btn.addEventListener("click", function() {
                var s = parseInt(this.dataset.stars, 10);
                if (reviewStarsInput) reviewStarsInput.value = s;
                starBtns.forEach(function(b, i) {
                    var icon = b.querySelector("i");
                    if (icon) { icon.classList.toggle("fa-regular", i + 1 > s); icon.classList.toggle("fa-solid", i + 1 <= s); }
                });
            });
        });
        var reviewComment = document.getElementById("reviewComment");
        var reviewCharCount = document.getElementById("reviewCharCount");
        if (reviewComment && reviewCharCount) {
            reviewComment.addEventListener("input", function() { reviewCharCount.textContent = this.value.length; });
            reviewCharCount.textContent = reviewComment.value.length;
        }
        var formReview = document.getElementById("formReview");
        if (formReview && typeof reviewUrl !== "undefined") {
            formReview.addEventListener("submit", function(e) {
                e.preventDefault();
                var fd = new FormData(formReview);
                var btn = formReview.querySelector(\'button[type="submit"]\');
                if (btn) { btn.disabled = true; btn.textContent = "Đang gửi..."; }
                fetch(reviewUrl, { method: "POST", body: fd })
                    .then(function(r) { return r.json(); })
                    .then(function(data) {
                        if (data.success) { if (typeof showToast === "function") showToast(data.message, "success"); setTimeout(function() { location.reload(); }, 800); }
                        else { if (typeof showToast === "function") showToast(data.message || "Có lỗi", "danger"); if (btn) { btn.disabled = false; btn.textContent = "Gửi đánh giá"; } }
                    })
                    .catch(function() { if (btn) { btn.disabled = false; btn.textContent = "Gửi đánh giá"; } if (typeof showToast === "function") showToast("Có lỗi", "danger"); });
            });
        }
        // Xem thêm đánh giá
        var loadMoreBtn = document.getElementById("reviewLoadMore");
        if (loadMoreBtn && typeof reviewsMoreUrl !== "undefined") {
            loadMoreBtn.addEventListener("click", function() {
                var productId = this.dataset.productId;
                var offset = parseInt(this.dataset.offset, 10) || 5;
                this.disabled = true;
                this.innerHTML = "<i class=\"fa-solid fa-spinner fa-spin me-1\"></i>Đang tải...";
                fetch(reviewsMoreUrl + "?product_id=" + productId + "&offset=" + offset)
                    .then(function(r) { return r.json(); })
                    .then(function(data) {
                        var reviewList = document.querySelector(".review-list");
                        if (data.success && reviewList && data.html) {
                            reviewList.insertAdjacentHTML("beforeend", data.html);
                            loadMoreBtn.dataset.offset = offset + 5;
                            if (!data.has_more) { loadMoreBtn.parentElement.style.display = "none"; }
                        }
                        loadMoreBtn.disabled = false;
                        loadMoreBtn.innerHTML = "<i class=\"fa-solid fa-chevron-down me-1\"></i>Xem thêm đánh giá";
                    })
                    .catch(function() {
                        loadMoreBtn.disabled = false;
                        loadMoreBtn.innerHTML = "<i class=\"fa-solid fa-chevron-down me-1\"></i>Xem thêm đánh giá";
                        if (typeof showToast === "function") showToast("Không tải thêm được", "danger");
                    });
            });
        }
    });
})();
</script>';
require ROOT_PATH . '/views/layout.php';
