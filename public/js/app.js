/**
 * AJAX Mua hàng - Modal xác nhận -> Toast -> Auto redirect
 */
document.addEventListener('DOMContentLoaded', function() {
    const btnBuy = document.getElementById('btnBuy');
    const variantCards = document.querySelectorAll('.variant-card.variant-btn');
    const displayPrice = document.getElementById('displayPrice');
    const confirmModal = document.getElementById('confirmBuyModal');
    const confirmBuyBtn = document.getElementById('confirmBuyBtn');
    const confirmOriginalPriceEl = document.getElementById('confirmOriginalPrice');
    const confirmDiscountEl = document.getElementById('confirmDiscount');
    const confirmPriceEl = document.getElementById('confirmPrice');
    const confirmProductNameEl = document.getElementById('confirmProductName');
    const couponInputModal = document.getElementById('couponCodeModal');
    const applyCouponBtn = document.getElementById('applyCouponBtn');
    const couponMessageEl = document.getElementById('couponMessage');

    // Chọn gói sản phẩm (card style)
    variantCards.forEach(function(card) {
        card.addEventListener('click', function() {
            if (this.dataset.available === '0') return;
            document.querySelectorAll('.variant-card.variant-btn.active').forEach(c => c.classList.remove('active'));
            this.classList.add('active');
            const price = this.dataset.price;
            const variantId = this.dataset.variantId;
            if (displayPrice) displayPrice.textContent = new Intl.NumberFormat('vi-VN').format(price) + ' đ';
            if (btnBuy) {
                btnBuy.dataset.price = price;
                btnBuy.dataset.variantId = variantId || '';
            }
        });
        card.addEventListener('keydown', function(e) {
            if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); this.click(); }
        });
    });
    for (let i = 0; i < variantCards.length; i++) {
        if (variantCards[i].dataset.available !== '0') {
            variantCards[i].classList.add('active');
            break;
        }
    }

    if (!btnBuy || !confirmModal || !confirmBuyBtn) return;

    function setConfirmPrices(original, discount) {
        var finalPrice = original - discount;
        if (finalPrice < 0) finalPrice = 0;
        if (confirmOriginalPriceEl) confirmOriginalPriceEl.textContent = new Intl.NumberFormat('vi-VN').format(original) + ' đ';
        if (confirmDiscountEl) confirmDiscountEl.textContent = discount > 0 ? ('- ' + new Intl.NumberFormat('vi-VN').format(discount) + ' đ') : '0 đ';
        if (confirmPriceEl) confirmPriceEl.textContent = new Intl.NumberFormat('vi-VN').format(finalPrice) + ' đ';
    }

    let isBuyProcessing = false;

    function doBuy() {
        if (isBuyProcessing) return;
        const productId = btnBuy.dataset.productId;
        const variantId = btnBuy.dataset.variantId || '';
        const buyUrl = btnBuy.dataset.buyUrl || window.buyUrl || '/product/buy';
        const ordersUrl = window.ordersUrl || '/orders';
        const couponInput = document.getElementById('couponCodeModal');
        const couponCode = couponInput ? couponInput.value.trim() : '';

        if (!productId) return;

        isBuyProcessing = true;
        confirmBuyBtn.disabled = true;
        confirmBuyBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Đang xử lý...';

        const formData = new FormData();
        formData.append('product_id', productId);
        if (variantId) formData.append('variant_id', variantId);
        if (couponCode) formData.append('coupon_code', couponCode);

        // Captcha cho mua hàng (nếu bật)
        if (window.captchaProvider === 'google' && typeof grecaptcha !== 'undefined') {
            try {
                var gToken = grecaptcha.getResponse();
                if (gToken) {
                    formData.append('g-recaptcha-response', gToken);
                }
            } catch (e) {}
        } else if (window.captchaProvider === 'cloudflare') {
            var cfInput = document.querySelector('#buyCaptchaContainer input[name="cf-turnstile-response"]');
            if (cfInput && cfInput.value) {
                formData.append('cf-turnstile-response', cfInput.value);
            }
        }

        fetch(buyUrl, {
            method: 'POST',
            body: formData,
            headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
            credentials: 'same-origin'
        })
        .then(function(res) {
            if (!res.ok) throw new Error('HTTP ' + res.status);
            return res.json();
        })
        .then(function(data) {
            bootstrap.Modal.getInstance(confirmModal).hide();
            if (data.success) {
                showToast(data.message || 'Mua hàng thành công!', 'success');
                setTimeout(function() {
                    window.location.href = ordersUrl;
                }, 1800);
            } else {
                showToast(data.message || 'Có lỗi xảy ra', 'danger');
            }
        })
        .catch(function() {
            bootstrap.Modal.getInstance(confirmModal).hide();
            showToast('Lỗi kết nối. Vui lòng thử lại.', 'danger');
        })
        .finally(function() {
            isBuyProcessing = false;
            confirmBuyBtn.disabled = false;
            confirmBuyBtn.innerHTML = '<i class="fa-solid fa-check me-1"></i>Xác nhận mua';
        });
    }

    btnBuy.addEventListener('click', function() {
        if (isBuyProcessing) return;
        const productId = this.dataset.productId;
        const productName = this.dataset.productName || 'Sản phẩm';
        const price = this.dataset.price || 0;

        if (!productId) return;

        if (confirmProductNameEl) {
            confirmProductNameEl.textContent = productName;
        }
        if (couponInputModal) {
            couponInputModal.value = '';
        }
        if (couponMessageEl) {
            couponMessageEl.textContent = '';
            couponMessageEl.className = 'text-muted d-block mt-1';
        }
        setConfirmPrices(price, 0);
        confirmBuyBtn.innerHTML = '<i class="fa-solid fa-check me-1"></i>Xác nhận mua';

        const modal = new bootstrap.Modal(confirmModal);
        modal.show();

        confirmBuyBtn.onclick = function() { doBuy(); };
    });

    // Áp dụng mã giảm giá trong modal
    if (applyCouponBtn && couponInputModal) {
        applyCouponBtn.addEventListener('click', function() {
            var code = couponInputModal.value.trim();
            if (!code) {
                if (couponMessageEl) {
                    couponMessageEl.textContent = 'Vui lòng nhập mã giảm giá.';
                    couponMessageEl.className = 'text-danger d-block mt-1';
                }
                return;
            }
            var productId = btnBuy.dataset.productId;
            var variantId = btnBuy.dataset.variantId || '';
            if (!productId || !variantId) return;

            var formData = new FormData();
            formData.append('product_id', productId);
            formData.append('variant_id', variantId);
            formData.append('coupon_code', code);

            fetch('/coupon/apply', {
                method: 'POST',
                body: formData,
                headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
            })
            .then(function(res) { return res.json(); })
            .then(function(data) {
                if (data.success) {
                    if (couponMessageEl) {
                        couponMessageEl.textContent = data.message || 'Đã áp dụng mã giảm giá.';
                        couponMessageEl.className = 'text-success d-block mt-1';
                    }
                    if (typeof setConfirmPrices === 'function' && typeof data.original_price !== 'undefined') {
                        setConfirmPrices(data.original_price, data.discount || 0);
                    }
                } else {
                    if (couponMessageEl) {
                        couponMessageEl.textContent = data.message || 'Mã giảm giá không hợp lệ.';
                        couponMessageEl.className = 'text-danger d-block mt-1';
                    }
                    // reset về giá gốc nếu server trả original_price
                    if (typeof setConfirmPrices === 'function' && typeof data.original_price !== 'undefined') {
                        setConfirmPrices(data.original_price, 0);
                    }
                }
            })
            .catch(function() {
                if (couponMessageEl) {
                    couponMessageEl.textContent = 'Không thể kiểm tra mã giảm giá. Thử lại sau.';
                    couponMessageEl.className = 'text-danger d-block mt-1';
                }
            });
        });
    }
});

// Toggle sản phẩm yêu thích
document.addEventListener('DOMContentLoaded', function () {
    var favButtons = document.querySelectorAll('.btn-favorite-toggle[data-product-id][data-url]');
    if (!favButtons.length) return;

    favButtons.forEach(function (btn) {
        btn.addEventListener('click', function (e) {
            e.preventDefault();
            var productId = this.dataset.productId;
            var url = this.dataset.url;
            if (!productId || !url) return;

            var self = this;
            self.disabled = true;

            var formData = new FormData();
            formData.append('product_id', productId);

            fetch(url, {
                method: 'POST',
                body: formData,
                headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
                credentials: 'same-origin'
            })
            .then(function (res) { return res.json(); })
            .then(function (data) {
                if (!data || data.success !== true) {
                    if (typeof showToast === 'function') {
                        showToast((data && data.message) || 'Không thể cập nhật yêu thích.', 'danger');
                    }
                    return;
                }

                var isFav = !!data.is_favorite;
                self.classList.toggle('active', isFav);
                var icon = self.querySelector('i');
                var textSpan = self.querySelector('.fav-text');
                if (icon) {
                    icon.classList.remove('fa-regular', 'fa-solid');
                    icon.classList.add(isFav ? 'fa-solid' : 'fa-regular');
                }
                if (textSpan) {
                    textSpan.textContent = isFav ? 'Đã yêu thích' : 'Yêu thích';
                }
                self.title = isFav ? 'Bỏ khỏi yêu thích' : 'Thêm vào yêu thích';

                if (typeof showToast === 'function') {
                    showToast(data.message || (isFav ? 'Đã thêm vào yêu thích' : 'Đã bỏ khỏi yêu thích'), 'success');
                }
            })
            .catch(function () {
                if (typeof showToast === 'function') {
                    showToast('Không thể cập nhật yêu thích. Vui lòng thử lại.', 'danger');
                }
            })
            .finally(function () {
                self.disabled = false;
            });
        });
    });
});

// Loading state cho nút đăng nhập
document.addEventListener('DOMContentLoaded', function () {
    var form = document.getElementById('loginForm');
    if (!form) return;
    var btn = document.getElementById('loginSubmitBtn');
    if (!btn) return;
    form.addEventListener('submit', function () {
        btn.disabled = true;
        var inputs = form.querySelectorAll('input, button');
        inputs.forEach(function (el) { el.readOnly = true; });
    });
});
