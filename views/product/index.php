<?php
$pageTitle = 'Trang chủ';
if (!isset($siteSettings)) {
    require_once ROOT_PATH . '/models/SiteSettings.php';
    try { $siteSettings = (new SiteSettings())->get() ?: []; } catch (Throwable $e) { $siteSettings = []; }
}
$homeTitle = $siteSettings['home_title'] ?? 'Mua tài khoản giá rẻ';
$homeSubtitle = $siteSettings['home_subtitle'] ?? 'Netflix, Spotify, Game và nhiều tài khoản khác với giá ưu đãi';
ob_start();
?>
<!-- Hero Banner -->
<div class="hero-banner mb-3">
    <div class="hero-content">
        <h1 class="hero-title"><?= htmlspecialchars($homeTitle) ?></h1>
        <p class="hero-subtitle"><?= htmlspecialchars($homeSubtitle) ?></p>
    </div>
</div>

<?php 
$recentReviews = $recentReviews ?? [];
if (!empty($recentReviews)): 
?>
<!-- Băng rôn đánh giá gần nhất - chạy từ phải qua trái -->
<div class="reviews-banner-wrap mb-3">
    <div class="reviews-banner-track">
        <div class="reviews-banner-inner">
            <?php 
            $dupe = $recentReviews;
            foreach (array_merge($recentReviews, $dupe) as $rr): 
                $stars = (int)($rr['stars'] ?? 0);
                $un = $rr['username'] ?? '';
                $un = $un !== '' ? (mb_substr($un, 0, 1) . '***') : 'Khách';
            ?>
            <a href="<?= url('product/' . ($rr['product_id'] ?? '')) ?>" class="reviews-banner-item">
                <span class="reviews-banner-stars text-warning">
                    <?php for ($i = 1; $i <= 5; $i++): ?>
                        <i class="fa-<?= $i <= $stars ? 'solid' : 'regular' ?> fa-star fa-xs"></i>
                    <?php endfor; ?>
                </span>
                <span class="reviews-banner-text"><?= htmlspecialchars($un) ?>: <?= htmlspecialchars(mb_substr(trim($rr['comment'] ?? ''), 0, 40)) ?><?= mb_strlen(trim($rr['comment'] ?? '')) > 40 ? '…' : '' ?></span>
                <span class="reviews-banner-product text-muted small"><?= htmlspecialchars($rr['product_name'] ?? '') ?></span>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<?php endif; ?>

<?php if (!empty($featured)): ?>
<!-- Được mua nhiều nhất -->
<div class="section-carousel mb-4">
    <div class="page-section-title mb-3">
        <h2><span class="title-bar"></span>Được mua nhiều nhất</h2>
    </div>
    <div class="carousel-wrap">
        <div class="carousel-track carousel-products" id="featuredCarousel">
            <?php foreach ($featured as $fp): 
                $outOfStock = ($fp['available_count'] ?? 0) <= 0;
            ?>
            <a href="<?= url('product/' . $fp['id']) ?>" class="carousel-card product-carousel-card <?= $outOfStock ? 'product-out-of-stock' : '' ?>">
                <div class="product-carousel-img">
                    <?php if (!empty($fp['image'])): ?>
                        <img src="<?= htmlspecialchars($fp['image']) ?>" alt="<?= htmlspecialchars($fp['name']) ?>">
                    <?php else: ?>
                        <div class="product-carousel-placeholder"><i class="fa-solid fa-image"></i></div>
                    <?php endif; ?>
                    <span class="product-type-badge"><?= htmlspecialchars($fp['type_name'] ?? '') ?></span>
                </div>
                <div class="product-carousel-body">
                    <h6 class="product-carousel-title"><?= htmlspecialchars($fp['name']) ?></h6>
                    <div class="product-carousel-price">
                        <?php $minP = $fp['min_price'] ?? null; $maxP = $fp['max_price'] ?? null; ?>
                        <?php if ($minP !== null && $minP > 0): ?>
                        <?= number_format($minP) ?><?= ($maxP !== null && $maxP > $minP) ? ' - ' . number_format($maxP) : '' ?> đ
                        <?php else: ?><span class="text-muted small">Chưa có gói</span><?php endif; ?>
                    </div>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Section Title - 1 dòng riêng -->
<div class="page-section-title mb-3">
    <h2><span class="title-bar"></span>Danh sách sản phẩm</h2>
</div>

<!-- Filter Bar: Tìm kiếm (trái) + Danh mục (phải) - 1 dòng -->
<div class="filter-bar mb-4">
    <div class="search-wrap">
        <input type="text" class="form-control product-search-input" id="productSearch" placeholder="Tìm kiếm sản phẩm..." autocomplete="off">
    </div>
    <?php if (!empty($types)): 
        $currentTypeId = $_GET['type'] ?? '';
        $currentTypeName = 'Tất cả danh mục';
        if ($currentTypeId) {
            foreach ($types as $t) {
                if ($t['id'] == $currentTypeId) {
                    $currentTypeName = $t['name'];
                    break;
                }
            }
        }
    ?>
    <div class="dropdown category-dropdown">
        <button class="btn btn-category-dropdown dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
            <span class="dropdown-selected"><?= htmlspecialchars($currentTypeName) ?></span>
        </button>
        <ul class="dropdown-menu dropdown-menu-category dropdown-menu-end">
            <li>
                <a class="dropdown-item <?= empty($currentTypeId) ? 'active' : '' ?>" href="<?= url('product') ?>">
                    Tất cả danh mục
                </a>
            </li>
            <li><hr class="dropdown-divider"></li>
            <?php foreach ($types as $t): ?>
            <li>
                <a class="dropdown-item <?= $currentTypeId == $t['id'] ? 'active' : '' ?>" href="<?= url('product/type/' . $t['id']) ?>">
                    <?= htmlspecialchars($t['name']) ?>
                    <span class="badge-category"><?= $t['product_count'] ?? 0 ?></span>
                </a>
            </li>
            <?php endforeach; ?>
        </ul>
    </div>
    <?php endif; ?>
</div>

<div class="row g-4" id="productGrid">
    <?php if (empty($products)): ?>
        <div class="col-12">
            <div class="empty-state">
                <i class="fa-solid fa-box-open"></i>
                <h4>Chưa có sản phẩm nào</h4>
                <p class="text-muted">Hãy quay lại sau nhé!</p>
            </div>
        </div>
    <?php else: ?>
        <?php foreach ($products as $p): 
            $outOfStock = ($p['available_count'] ?? 0) <= 0;
        ?>
            <div class="col-6 col-md-4 col-lg-3 product-col" data-name="<?= htmlspecialchars(mb_strtolower($p['name'])) ?>">
                <div class="product-card card h-100 <?= $outOfStock ? 'product-out-of-stock' : '' ?>">
                    <a href="<?= url('product/' . $p['id']) ?>" class="card-img-wrapper card-img-16-9">
                        <?php if (!empty($p['image'])): ?>
                            <img src="<?= htmlspecialchars($p['image']) ?>" class="card-img-top" alt="<?= htmlspecialchars($p['name']) ?>">
                        <?php else: ?>
                            <div class="card-img-placeholder">
                                <i class="fa-solid fa-image"></i>
                            </div>
                        <?php endif; ?>
                        <span class="product-type-badge"><?= htmlspecialchars($p['type_name'] ?? '') ?></span>
                        <?php if (!$outOfStock): ?>
                            <span class="stock-badge">Còn hàng</span>
                        <?php else: ?>
                            <span class="stock-badge out">Hết hàng</span>
                        <?php endif; ?>
                    </a>
                    <div class="card-body">
                        <h6 class="card-title"><?= htmlspecialchars($p['name']) ?></h6>
                        <div class="product-price">
                            <?php 
                            $minP = $p['min_price'] ?? $p['price'] ?? null; 
                            $maxP = $p['max_price'] ?? null;
                            ?>
                            <?php if ($minP !== null && $minP > 0): ?>
                            <span><?= number_format($minP) ?><?= ($maxP !== null && $maxP > $minP) ? ' - ' . number_format($maxP) : '' ?> đ</span>
                            <?php else: ?>
                            <span class="text-muted small">Chưa có gói</span>
                            <?php endif; ?>
                        </div>
                        <?php if ($outOfStock): ?>
                            <span class="btn btn-view-detail btn-disabled">
                                <i class="fa-solid fa-cart-shopping me-1"></i>Hết hàng
                            </span>
                        <?php else: ?>
                            <a href="<?= url('product/' . $p['id']) ?>" class="btn btn-view-detail">
                                <i class="fa-solid fa-cart-shopping me-1"></i>Mua ngay
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
<?php
$content = ob_get_clean();
$scripts = '
<script>
(function() {
    function debounce(fn, ms) {
        var t;
        return function() {
            var ctx = this, args = arguments;
            clearTimeout(t);
            t = setTimeout(function() { fn.apply(ctx, args); }, ms);
        };
    }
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
        var search = document.getElementById("productSearch");
        var cols = document.querySelectorAll(".product-col");
        if (search && cols.length) {
            var filter = debounce(function() {
                var q = this.value.trim().toLowerCase();
                requestAnimationFrame(function() {
                    for (var i = 0; i < cols.length; i++) {
                        var name = cols[i].dataset.name || "";
                        cols[i].style.display = (q === "" || name.indexOf(q) >= 0) ? "" : "none";
                    }
                });
            }, 150);
            search.addEventListener("input", filter);
        }
        initCarouselAutoScroll("featuredCarousel", 3800);
    });
})();
</script>';
require ROOT_PATH . '/views/layout.php';
