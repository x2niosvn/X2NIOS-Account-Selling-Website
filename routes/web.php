<?php
/**
 * Web Routes - Định nghĩa routes kiểu Laravel
 * Cú pháp: Route::get|post('uri', 'controller@action')
 * Tham số: {id}, {type} trong URI
 */

// ========== Trang chủ & Sản phẩm ==========
Route::get('/', 'product@index');
Route::get('/product', 'product@index');
Route::get('/product/type', 'product@index');
Route::get('/product/type/{type}', 'product@index');
Route::get('/product/reviews-more', 'product@reviewsMore'); // phải đặt trước /product/{id} để không bị match nhầm
Route::get('/product/{id}', 'product@detail');
Route::post('/product/buy', 'product@buy');
Route::post('/product/review', 'product@review');
Route::post('/coupon/apply', 'product@applyCoupon');
Route::post('/favorite/toggle', 'favorite@toggle');

// ========== Trang tĩnh ==========
Route::get('/about', 'page@about');
Route::get('/terms', 'page@terms');

// ========== Auth ==========
Route::get('/login', 'auth@login');
Route::post('/login', 'auth@login');
Route::get('/register', 'auth@register');
Route::post('/register', 'auth@register');
Route::get('/logout', 'auth@logout');
Route::get('/forgot-password', 'auth@forgotPassword');
Route::post('/forgot-password', 'auth@forgotPassword');
Route::get('/reset-password', 'auth@resetPassword');
Route::post('/reset-password', 'auth@resetPassword');
Route::get('/two-factor', 'auth@twoFactor');
Route::post('/two-factor', 'auth@twoFactor');
Route::get('/topup', 'auth@topup');
Route::post('/topup/create-code', 'auth@createTopupCode');
Route::get('/topup/delete/{id}', 'auth@deleteTopupCode');

// ========== Đơn hàng ==========
Route::get('/orders', 'order@history');

// ========== Ticket (user báo lỗi) ==========
Route::get('/tickets', 'ticket@index');
Route::get('/ticket/create', 'ticket@createForm');
Route::post('/ticket/create', 'ticket@create');
Route::get('/ticket/{id}', 'ticket@detail');
Route::post('/ticket/reply/{id}', 'ticket@reply');
Route::post('/ticket/close/{id}', 'ticket@close');

// ========== Hồ sơ ==========
Route::get('/profile', 'profile@index');
Route::post('/profile', 'profile@index');

// ========== Admin (prefix group) ==========
Route::prefix('admin')->group(function () {
    Route::get('/', 'admin@index');
    Route::get('/product-types', 'admin@productTypes');
    Route::get('/product-type/add', 'admin@productTypeForm');
    Route::get('/product-type/edit/{id}', 'admin@productTypeForm');
    Route::post('/product-type/save', 'admin@productTypeSave');
    Route::get('/product-type/delete/{id}', 'admin@productTypeDelete');

    Route::get('/products', 'admin@products');
    Route::get('/product/add', 'admin@productForm');
    Route::get('/product/edit/{id}', 'admin@productForm');
    Route::post('/product/save', 'admin@productSave');
    Route::get('/product/delete/{id}', 'admin@productDelete');
    Route::get('/product/toggle/{id}', 'admin@productToggleStatus');

    Route::get('/product/{product_id}/infos', 'admin@productInfos');
    Route::get('/product/{product_id}/info/add', 'admin@productInfoForm');
    Route::get('/product/{product_id}/info/edit/{id}', 'admin@productInfoForm');
    Route::get('/product/{product_id}/info/delete/{id}', 'admin@productInfoDelete');
    Route::post('/product/info/save', 'admin@productInfoSave');

    Route::get('/product/{product_id}/variants', 'admin@productVariants');
    Route::get('/product/{product_id}/variant/add', 'admin@productVariantForm');
    Route::get('/product/{product_id}/variant/edit/{id}', 'admin@productVariantForm');
    Route::get('/product/{product_id}/variant/delete/{id}', 'admin@productVariantDelete');
    Route::get('/product/{product_id}/variant/toggle/{id}', 'admin@productVariantToggleStatus');
    Route::post('/product/variant/save', 'admin@productVariantSave');

    Route::get('/users', 'admin@users');
    Route::get('/user/toggle/{id}', 'admin@userToggleStatus');
    Route::post('/user/role/{id}', 'admin@userUpdateRole');
    Route::post('/user/balance/{id}', 'admin@userAddBalance');

    Route::get('/orders', 'admin@orders');
    Route::get('/orders/export', 'admin@exportOrders');
    Route::get('/site-settings', 'admin@siteSettings');
    Route::post('/site-settings', 'admin@siteSettings');
    Route::get('/cron-settings', 'admin@cronSettings');
    Route::post('/cron-settings', 'admin@cronSettings');
    Route::get('/topup-settings', 'admin@topupSettings');
    Route::post('/topup-settings', 'admin@topupSettings');
    Route::get('/smtp-settings', 'admin@smtpSettings');
    Route::post('/smtp-settings', 'admin@smtpSettings');
    Route::get('/captcha-settings', 'admin@captchaSettings');
    Route::post('/captcha-settings', 'admin@captchaSettings');
    Route::get('/email-templates', 'admin@emailTemplates');
    Route::get('/referral-settings', 'admin@referralSettings');
    Route::post('/referral-settings', 'admin@referralSettings');
    Route::get('/topup-history', 'admin@topupHistory');

    // Coupons
    Route::get('/coupons', 'admin@coupons');
    Route::get('/coupons/add', 'admin@couponForm');
    Route::get('/coupons/edit/{id}', 'admin@couponForm');
    Route::post('/coupons/save', 'admin@couponSave');
    Route::get('/coupons/delete/{id}', 'admin@couponDelete');
});

// ========== Support (prefix group, role >= ROLE_SUPPORT) ==========
Route::prefix('support')->group(function () {
    Route::get('/', 'support@index');
    Route::get('/tickets', 'support@tickets');
    Route::get('/ticket/{id}', 'support@ticketDetail');
    Route::post('/ticket/claim/{id}', 'support@claim');
    Route::post('/ticket/reply/{id}', 'support@reply');
    Route::post('/ticket/update-order-content', 'support@updateOrderContent');
    Route::post('/ticket/close/{id}', 'support@close');
    Route::post('/ticket/note/{id}', 'support@addNote');
    Route::get('/canned-replies', 'support@cannedReplies');
    Route::post('/canned-replies/save', 'support@saveCannedReply');
    Route::get('/canned-replies/toggle/{id}', 'support@toggleCannedReply');
    Route::get('/canned-replies/delete/{id}', 'support@deleteCannedReply');
    Route::get('/stats', 'support@stats');
    Route::get('/notifications', 'support@notifications');
    Route::post('/notifications', 'support@notifications');
});

// Cron (không cần auth)
Route::get('/cron/topup', 'cron@topup');
Route::get('/cron/check-stock', 'cron@checkStock');
Route::get('/cron/support-tickets', 'cron@supportTickets');
Route::get('/cron/support-notify', 'cron@supportNotify');
