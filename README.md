# Website bán tài khoản - PHP MVC

Website bán tài khoản (game / streaming) viết bằng PHP theo mô hình MVC, có admin panel, khu vực support riêng và hệ thống ticket hỗ trợ khách hàng.

## 1. Cài đặt

1. **Tạo database**
   - Mở phpMyAdmin
   - Tạo database, ví dụ: `account_shop`
   - Import file `base.sql`

2. **Cấu hình ứng dụng**
   - Mở file `config.php`
   - Kiểm tra/cập nhật:
     - `DB_HOST`, `DB_USER`, `DB_PASS`, `DB_NAME`
     - `BASE_URL` (ví dụ: `http://localhost/`)

3. **Chạy ứng dụng**
   - Đặt code vào `htdocs` (XAMPP)
   - Truy cập: `http://localhost/`

## 2. Tài khoản mặc định

Trong `base.sql` đã có sẵn dữ liệu mẫu bảng `users`, bao gồm tài khoản admin:

- Username: `admin`
- Email: `admin@example.com`
- Mật khẩu: đã được mã hóa trong DB (nếu cần, có thể cập nhật lại mật khẩu trực tiếp trong bảng `users`).

Ngoài ra có thêm 1 user thường để test mua hàng/ticket.

## 3. Chức năng chính

- **Mua tài khoản**
  - Xem danh sách sản phẩm, biến thể (gói 1 tuần / 1 tháng / …)
  - Mua tài khoản, trừ số dư, trừ stock trong `product_info`
  - Xem chi tiết tài khoản đã mua trong lịch sử đơn hàng

- **Lịch sử đơn hàng**
  - Trang `Lịch sử mua` hiển thị toàn bộ đơn
  - Nút **“Báo lỗi”** cho các đơn trong vòng 30 ngày, chưa có ticket mở

- **Hệ thống ticket hỗ trợ**
  - User tạo ticket báo lỗi theo đơn hàng
  - Ticket lưu bản ghi chính trong bảng `tickets`
  - Thread trao đổi nhiều lần lưu trong bảng `ticket_messages` (giống khung chat)
  - Trạng thái ticket:
    - `open` (chờ xử lý)
    - `claimed` (support đã tiếp nhận)
    - `replied` (support đã trả lời)
    - `closed` (đã đóng)
  - Khi user trả lời lại, ticket tự chuyển về trạng thái **chờ hỗ trợ**
  - User có thể **tự đóng ticket**, với modal cảnh báo “đóng sẽ không mở lại được, chỉ tạo mới”

- **Khu vực Support (support panel)**
  - Layout riêng (`layout_support.php`), menu riêng
  - Dashboard: thống kê số lượng ticket theo trạng thái
  - Danh sách ticket (có DataTables)
  - Trang chi tiết ticket: khung chat, thông tin user, thông tin đơn hàng
  - Support có thể:
    - Tiếp nhận ticket (claim) → đơn hàng chuyển trạng thái “chờ hỗ trợ”
    - Trả lời user (tự động lưu vào `ticket_messages` + cập nhật trạng thái “đã trả lời”)
    - Cập nhật “Nội dung tài khoản” của đơn
    - Đóng ticket, chọn:
      - Đơn chuyển sang “hoàn thành”
      - Hoặc giữ trạng thái “đã trả lời”

- **Navbar badge thông báo ticket**
  - Nếu có ticket ở trạng thái “đã trả lời” cho user hiện tại, menu **“Yêu cầu hỗ trợ”** trên navbar sẽ có **chấm đỏ** (badge nhỏ) để báo có phản hồi mới.

- **Admin panel**
  - Quản lý sản phẩm, loại sản phẩm, biến thể
  - Quản lý đơn hàng
  - Cấu hình site (`site_settings`, banner, thông báo, Discord webhook, ngưỡng cảnh báo sắp hết hàng…)
  - Cấu hình nạp tiền, SMTP, captcha, referral…

## 4. Cấu trúc thư mục

```text
htdocs/
├── config.php          # Cấu hình DB, BASE_URL, hằng số
├── index.php           # Front controller
├── base.sql            # Toàn bộ schema + data mẫu
├── routes/
│   └── web.php         # Định nghĩa routes (giống Laravel)
├── core/
│   ├── Database.php    # Kết nối PDO (singleton)
│   ├── Controller.php  # Base controller (requireLogin, requireAdmin, requireSupport, ...)
│   └── Model.php       # Base model (insert, update, find, ...)
├── controllers/        # Controller cho từng module (product, auth, order, ticket, support, admin, ...)
├── models/             # Model tương ứng (User, Product, Order, Ticket, TicketMessage, SiteSettings, ...)
├── views/
│   ├── layout.php          # Layout frontend
│   ├── layout_admin.php    # Layout admin
│   ├── layout_support.php  # Layout support
│   ├── auth/
│   ├── product/
│   ├── order/
│   ├── ticket/             # Giao diện ticket phía user
│   └── support/            # Giao diện ticket phía support
└── public/
    ├── css/
    │   └── style.css       # Toàn bộ custom UI (hero, navbar, ticket chat, support panel, ...)
    └── js/
```

## 5. Luồng hoạt động & routing

1. **Request** → `index.php` (Front Controller)
2. **Router** (`routes/web.php`) → match method + path, gọi `Controller@action`
3. **Controller** → Xử lý, gọi `Model` làm việc với database
4. **Model** → Tương tác DB qua PDO (class `Database`)
5. **Controller** → Gọi `view('folder.file', [...])`
6. **View** → Render HTML trong layout tương ứng (`layout.php`, `layout_admin.php`, `layout_support.php`)

### URL mẫu

- Trang chủ: `/` hoặc `/product`
- Chi tiết sản phẩm: `/product/{id}`
- Đăng nhập: `/login`
- Lịch sử đơn hàng: `/orders`
- Yêu cầu hỗ trợ (user): `/tickets`
- Chi tiết ticket (user): `/ticket/{id}`
- Khu vực Support: `/support`
- Admin: `/admin`
