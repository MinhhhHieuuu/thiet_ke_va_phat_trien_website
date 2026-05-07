# ProFactory – Website Bán Thiết Bị & Dịch Vụ Công Nghiệp

Đồ án môn học – Nhóm 2  
Công nghệ: **PHP + MySQL + HTML/CSS/JavaScript** (chạy trên XAMPP, không dùng framework)

---

## Cấu trúc thư mục

```
Nhóm 2 Website/
├── index.php              ← Trang chủ
├── style.css              ← Toàn bộ CSS (compact, 1 dòng/rule)
├── main.js                ← JS dùng chung: modal, toast, lọc sản phẩm
├── database.sql           ← Script tạo bảng + dữ liệu mẫu
├── images/                ← Ảnh sản phẩm (upload qua admin)
│
├── includes/
│   ├── db.php             ← Kết nối MySQL, xử lý lỗi tiếng Việt
│   ├── header.php         ← <head> + navbar (include vào mọi trang)
│   └── footer.php         ← Footer + modal đặt hàng popup (include vào mọi trang)
│
└── pages/
    ├── products.php       ← Danh sách sản phẩm + lọc client-side
    ├── services.php       ← Danh sách dịch vụ + form đánh giá
    ├── order.php          ← Trang đặt hàng 3 bước
    ├── order.js           ← JS riêng cho trang order (tách ra để gọn)
    ├── admin.php          ← Quản lý sản phẩm + upload ảnh
    └── registration.php   ← Redirect về order.php (giữ backward compat)
```

---

## Luồng hoạt động từng file

### `includes/db.php`
Được `require_once` đầu tiên ở mọi trang. Kết nối MySQL với `127.0.0.1` (không dùng `localhost` vì trên Windows PHP sẽ thử kết nối qua named pipe, gây timeout). Tắt `MYSQLI_REPORT_OFF` để tự bắt lỗi và hiện thông báo tiếng Việt phân theo mã lỗi: 2002/2003 = MySQL chưa chạy, 1049 = DB chưa tạo.

### `includes/header.php`
Tính biến `$base` để xác định đường dẫn tương đối về root:
```php
$base = (strpos($_SERVER['PHP_SELF'], '/pages/') !== false) ? '../' : './';
```
Dùng `$base` cho CSS link và các href trong navbar — đảm bảo đúng dù trang gọi từ `root/` hay `pages/`.

### `includes/footer.php`
Chứa: phần `<footer>` HTML, toàn bộ modal đặt hàng popup, toast thông báo, và thẻ `<script>` load `main.js`. Được include vào mọi trang nên modal có mặt ở khắp nơi mà không cần copy HTML.

### `index.php`
Chạy theo thứ tự:
1. Xử lý POST đánh giá (nếu có) — phải làm **trước** `require_once header.php` để không bị "headers already sent"
2. Include header, query 4 sản phẩm + 4 dịch vụ + 6 review mới nhất
3. Render Hero → Stats → Sản phẩm nổi bật → Dịch vụ → Đánh giá + Form review → CTA
4. Include footer

### `pages/products.php`
Dùng Prepared Statement (chống SQL Injection cho tham số filter). JS hàm `filterProducts()` lọc ngay trong DOM theo `data-name` và `data-category` — không reload trang. Khi xóa filter thì GET lại từ server.

### `pages/services.php`
Xử lý POST review **trước** include header (cùng pattern với index.php). Hiển thị dịch vụ từ DB + danh sách review (LEFT JOIN với services) + form gửi review.

### `pages/order.php` + `pages/order.js`
Form 3 bước, toàn bộ hiển thị/ẩn do JS (trong `order.js`) điều khiển:
- **Bước 1:** Chọn loại (sản phẩm/dịch vụ) → `selectType()` ẩn/hiện dropdown tương ứng
- **Bước 2:** Chọn tên → `onItemChange()` đọc `data-price` từ `<option>`, điền hidden fields, tính tổng
- **Bước 3:** Chọn thanh toán → `selectPayment()` toggle class `.selected` và hiện/ẩn thông tin ngân hàng

Khi submit: PHP INSERT vào bảng `orders`. Nếu có `redirect_back=1` (POST từ modal) → redirect về trang cũ kèm `?order_ok=1` → `main.js` đọc param và hiện toast.

### `pages/admin.php`
Quản lý sản phẩm: thêm, đổi ảnh, xóa. Upload ảnh dùng `$_FILES` + `move_uploaded_file()` vào thư mục `images/`. Xóa sản phẩm đồng thời `unlink()` file ảnh trên disk. Không dùng `includes/header.php` vì admin có layout riêng.

### `main.js`
- `openOrderModal()` / `closeOrderModal()` — mở/đóng modal, populate hidden fields
- `updateModalTotal()` — tính giá × số lượng realtime
- `selectModalPayment()` — toggle payment option, toggle bank info
- `showToast()` — hiện thanh thông báo góc phải
- DOMContentLoaded: đọc URL params `?order_ok=1` → hiện toast → xóa params khỏi URL bằng `history.replaceState`
- `filterProducts()` — lọc card sản phẩm theo tên/danh mục

---

## Cơ sở dữ liệu – `profactory`

| Bảng | Các cột quan trọng |
|------|-------------------|
| `products` | id, name, category, description, price, stock, image |
| `services` | id, name, description, price |
| `orders` | order_type, item_id, item_name, quantity, price, payment_method, customer_name, customer_phone, customer_email, delivery_address, note, status |
| `reviews` | service_id, reviewer_name, rating (1–5), comment, created_at |
| `registrations` | name, email, phone, goal (bảng cũ, giữ lại) |

---

## Cách chạy

1. Copy thư mục vào `C:\xampp\htdocs\`
2. Mở **XAMPP Control Panel** → Start **Apache** + **MySQL**
3. Vào `http://localhost/phpmyadmin` → chọn tab **Import** → chọn file `database.sql` → **Go**
4. Truy cập `http://localhost/Nhóm%202%20Website/`

---

## Bảo mật cơ bản đã áp dụng

| Kỹ thuật | Nơi dùng | Mục đích |
|---------|---------|---------|
| `real_escape_string()` | Mọi `$_POST` trước INSERT | Ngăn SQL Injection |
| `htmlspecialchars()` | Khi in dữ liệu DB ra HTML | Ngăn XSS |
| `(int)` casting | id, quantity, rating | Ép kiểu số, loại ký tự lạ |
| `trim()` | Tên, SĐT, địa chỉ | Bỏ khoảng trắng thừa |
| `max(1, qty)` | Số lượng đặt hàng | Tránh số lượng âm hoặc bằng 0 |
| `basename()` | Tên file upload | Ngăn path traversal (`../../etc/passwd`) |
| Whitelist extension | Upload ảnh | Chỉ cho phép jpg/png/gif/webp |
| `if ($pResult)` | Trước `fetch_all()` | Tránh crash khi bảng DB chưa tạo |
