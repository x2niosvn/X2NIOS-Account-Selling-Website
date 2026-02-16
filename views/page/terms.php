<?php
$pageTitle = 'Điều khoản & Chính sách';
ob_start();
?>

<div class="hero-banner hero-banner-sm mb-4">
    <div class="hero-content">
        <h1 class="hero-title">Điều khoản & Chính sách sử dụng</h1>
        <p class="hero-subtitle">Vui lòng đọc kỹ trước khi sử dụng dịch vụ tại <?= htmlspecialchars($siteTitle ?? 'X2NIOS') ?>.</p>
    </div>
</div>

<div class="product-detail-card">
    <h5 class="mb-3">1. Tài khoản và bảo mật</h5>
    <p>Khi đăng ký tài khoản tại website, bạn cam kết cung cấp thông tin chính xác, đầy đủ và chịu trách nhiệm với tài khoản của mình. Bạn tự chịu trách nhiệm bảo mật mật khẩu, không chia sẻ tài khoản cho bên thứ ba.</p>

    <h5 class="mb-3 mt-4">2. Sử dụng dịch vụ</h5>
    <ul>
        <li>Không sử dụng dịch vụ cho mục đích vi phạm pháp luật, gian lận, lừa đảo hoặc gây ảnh hưởng xấu đến hệ thống.</li>
        <li>Không tự ý thay đổi thông tin tài khoản được cung cấp nếu mô tả sản phẩm không cho phép.</li>
        <li>Mọi hành vi chia sẻ tài khoản trái với mô tả có thể dẫn tới việc từ chối bảo hành.</li>
    </ul>

    <h5 class="mb-3 mt-4">3. Chính sách bảo hành & hỗ trợ</h5>
    <ul>
        <li>Thời gian tiếp nhận báo lỗi, hỗ trợ được thể hiện qua hệ thống ticket; chỉ các đơn trong thời gian quy định mới được hỗ trợ.</li>
        <li>Việc bảo hành phụ thuộc vào mô tả sản phẩm và lịch sử sử dụng tài khoản. Chúng tôi có quyền từ chối các trường hợp vi phạm quy định sử dụng.</li>
    </ul>

    <h5 class="mb-3 mt-4">4. Thanh toán và hoàn tiền</h5>
    <p>Các giao dịch nạp tiền và mua hàng được ghi nhận trong lịch sử đơn hàng. Chúng tôi chỉ xem xét hoàn tiền trong các trường hợp hệ thống hoặc sản phẩm lỗi mà không thể khắc phục.</p>

    <h5 class="mb-3 mt-4">5. Thay đổi điều khoản</h5>
    <p>Điều khoản sử dụng có thể được cập nhật bất cứ lúc nào. Phiên bản mới sẽ được công bố tại trang này. Việc tiếp tục sử dụng dịch vụ đồng nghĩa với việc bạn đồng ý với các cập nhật đó.</p>
</div>

<?php
$content = ob_get_clean();
require ROOT_PATH . '/views/layout.php';

