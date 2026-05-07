# Mock Test – Câu Hỏi Dự Đoán & Trả Lời Chi Tiết

> Đồ án môn học – Nhóm 2 | ProFactory Website (PHP + MySQL)

---

## PHẦN 1 – GIỚI THIỆU DỰ ÁN

---

**Q: Em giới thiệu tổng quan dự án đi.**

> Dự án là website thương mại điện tử cho công ty ProFactory — chuyên bán thiết bị công nghiệp và cung cấp dịch vụ gia công.
>
> Website được viết bằng **PHP thuần + MySQL**, chạy trên XAMPP. Không dùng framework.
>
> Các tính năng chính:
> - Hiển thị sản phẩm và dịch vụ từ database
> - Đặt hàng 3 bước: chọn SP/DV → thanh toán (COD hoặc chuyển khoản) → điền địa chỉ
> - Popup modal: bấm "Mua" ngay tại trang, không cần chuyển trang
> - Đánh giá dịch vụ: khách gửi review với số sao và bình luận
> - Trang Admin: thêm/xóa sản phẩm, upload ảnh

---

**Q: Cấu trúc thư mục của project như thế nào?**

```
Nhóm 2 Website/
├── index.php        ← Trang chủ
├── style.css        ← Toàn bộ CSS
├── main.js          ← JS dùng chung: modal, toast, lọc sản phẩm
├── images/          ← Ảnh sản phẩm
├── includes/
│   ├── db.php       ← Kết nối MySQL, xử lý lỗi
│   ├── header.php   ← <head> + navbar, dùng chung
│   └── footer.php   ← Footer + modal popup, dùng chung
└── pages/
    ├── products.php ← Danh sách sản phẩm + lọc
    ├── services.php ← Danh sách dịch vụ + đánh giá
    ├── order.php    ← Trang đặt hàng chính
    ├── order.js     ← JS riêng cho trang order
    ├── admin.php    ← Quản lý sản phẩm + upload ảnh
    └── registration.php ← Redirect về order.php
```

> Ba file trong `includes/` được `require_once` vào mọi trang — sửa 1 chỗ áp dụng toàn bộ website.

---

## PHẦN 2 – CÂU HỎI VỀ PHP CƠ BẢN

---

**Q: `require_once` khác `include` như thế nào? Tại sao dùng `require_once`?**

> - `include`: file không tồn tại → **warning** nhưng code vẫn chạy tiếp
> - `require`: file không tồn tại → **fatal error**, dừng hẳn
> - `_once`: đảm bảo file chỉ load **1 lần**, dù gọi nhiều lần
>
> Dùng `require_once` cho `db.php` vì: không kết nối được DB thì mọi query đều lỗi — nên dừng luôn. Dùng `_once` để tránh khai báo lại `$conn` gây lỗi "Cannot redeclare".

---

**Q: `$_POST` và `$_GET` khác nhau chỗ nào?**

> - `$_GET`: dữ liệu trên **URL** (ví dụ: `products.php?category=may-tien`). Dùng cho lọc, tìm kiếm — có thể bookmark.
> - `$_POST`: dữ liệu trong **body** của HTTP request, không hiện trên URL. Dùng cho form đặt hàng, đăng nhập — dữ liệu nhạy cảm.
>
> Trong dự án: form đặt hàng và form đánh giá dùng POST. Lọc danh mục sản phẩm dùng GET.

---

**Q: Tại sao phải kiểm tra cả `REQUEST_METHOD` lẫn `isset($_POST[...])`?**

> ```php
> if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['place_order']))
> ```
> `REQUEST_METHOD === 'POST'` đảm bảo đây là HTTP POST thực sự.
> `isset($_POST['place_order'])` đảm bảo đúng form này submit (trang có nhiều form).
> Thiếu một trong hai có thể bị giả mạo request.

---

**Q: Toán tử `??` là gì?**

> **Null coalescing** (PHP 7+). `$a ?? $b` = trả về `$a` nếu tồn tại và khác null, ngược lại trả về `$b`.
> ```php
> $name = trim($_POST['name'] ?? '');
> ```
> Nếu form không gửi field `name` lên, `$_POST['name']` gây lỗi `Undefined index`. Dùng `?? ''` trả về chuỗi rỗng thay vì crash.

---

**Q: Tại sao xử lý POST phải đặt TRƯỚC `require_once header.php`?**

> Vì `header.php` xuất HTML ra trình duyệt ngay khi được include. PHP không cho phép gọi `header("Location: ...")` sau khi đã có HTML được gửi đi — sẽ báo lỗi **"headers already sent"**.
>
> Nếu form đánh giá (trên `services.php`, `index.php`) cần redirect hoặc set biến trước khi render trang, phải xử lý trước khi có bất kỳ output HTML nào.

---

## PHẦN 3 – CÂU HỎI VỀ DATABASE & BẢO MẬT

---

**Q: SQL Injection là gì? Dự án chống như thế nào?**

> SQL Injection là tấn công chèn câu SQL độc hại vào input. Ví dụ nhập tên là `'; DROP TABLE orders; --` → câu SQL bị phá vỡ.
>
> Dự án dùng `real_escape_string()` để escape ký tự nguy hiểm trước khi ghép vào SQL. Cách tốt hơn là **Prepared Statement**:
> ```php
> $stmt = $conn->prepare("INSERT INTO orders (name) VALUES (?)");
> $stmt->bind_param("s", $name);
> $stmt->execute();
> ```
> `products.php` đã dùng Prepared Statement cho phần filter.

---

**Q: XSS là gì? Tại sao dùng `htmlspecialchars()` khi in dữ liệu ra?**

> XSS (Cross-Site Scripting) là tấn công chèn JavaScript độc hại. Ví dụ đặt tên sản phẩm là `<script>alert('hack')</script>` → lưu DB → khi hiển thị trình duyệt chạy script đó.
>
> `htmlspecialchars()` chuyển `<` → `&lt;`, `>` → `&gt;` → trình duyệt hiển thị như text, không chạy code.
>
> `real_escape_string` và `htmlspecialchars` chống **hai loại tấn công khác nhau** — phải dùng cả hai.

---

**Q: `basename()` dùng khi nào trong admin.php? Tại sao cần?**

> Khi nhận tên file upload:
> ```php
> $imgFile = basename($_FILES['image']['name']);
> ```
> Người dùng có thể gửi tên file là `../../includes/db.php` để ghi đè file hệ thống — gọi là **Path Traversal Attack**. `basename()` chỉ lấy phần tên file cuối cùng, bỏ hết đường dẫn: `../../includes/db.php` → `db.php`. Kết hợp với whitelist extension thì an toàn hơn.

---

**Q: Upload file ảnh hoạt động như thế nào?**

> Form cần có `enctype="multipart/form-data"`. PHP nhận file qua `$_FILES['image']`:
> - `$_FILES['image']['name']` — tên file gốc
> - `$_FILES['image']['tmp_name']` — đường dẫn file tạm trên server
> - `$_FILES['image']['size']` — kích thước byte
>
> ```php
> $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
> if (!in_array($ext, ['jpg','jpeg','png','gif','webp'])) { /* từ chối */ }
> move_uploaded_file($_FILES['image']['tmp_name'], '../images/' . $newName);
> ```
> Đặt tên mới bằng `time().'_'.filename` để tránh trùng. Whitelist extension để chặn upload PHP độc hại.

---

**Q: `$conn->insert_id` là gì?**

> Sau khi INSERT thành công, trả về **AUTO_INCREMENT ID** của bản ghi vừa thêm. Dùng để hiển thị mã đơn hàng ngay mà không cần query lại DB.

---

**Q: `LEFT JOIN` vs `INNER JOIN` — khi nào dùng cái nào?**

> ```sql
> SELECT r.*, s.name FROM reviews r LEFT JOIN services s ON r.service_id = s.id
> ```
> - `INNER JOIN`: chỉ lấy review **có dịch vụ tương ứng**. Nếu dịch vụ bị xóa → review đó mất.
> - `LEFT JOIN`: lấy **tất cả review**, dịch vụ bị xóa thì `service_name = NULL` nhưng review vẫn hiện.
>
> Dùng `LEFT JOIN` để không mất dữ liệu review của khách.

---

**Q: Tại sao kết nối MySQL dùng `127.0.0.1` thay vì `localhost`?**

> Trên Windows, khi PHP dùng `"localhost"` để kết nối MySQL, nó thử kết nối qua **Windows Named Pipe** (tương đương Unix socket) thay vì TCP/IP. Nếu Named Pipe không được bật trong cấu hình MySQL → kết nối **timeout** sau vài giây.
>
> Dùng `"127.0.0.1"` ép PHP kết nối qua **TCP/IP trực tiếp** → ổn định hơn trên XAMPP.

---

**Q: `mysqli_report(MYSQLI_REPORT_OFF)` trong db.php để làm gì?**

> PHP 8.1+ tự ném Exception cho mọi lỗi MySQL. Tắt đi để tự kiểm tra qua `$conn->connect_errno`:
> - `2002/2003` → MySQL chưa chạy → hiện hướng dẫn mở XAMPP
> - `1049` → Database chưa tạo → hiện hướng dẫn import SQL
>
> → Thông báo tiếng Việt thân thiện thay vì trang lỗi trắng.

---

**Q: Tại sao dùng `utf8mb4` thay vì `utf8`?**

> Trong MySQL, `utf8` chỉ hỗ trợ tối đa **3 byte** — không đủ cho emoji (cần 4 byte). `utf8mb4` mới là UTF-8 chuẩn đầy đủ. Nếu khách nhập emoji vào ô bình luận mà dùng `utf8` thì MySQL báo lỗi hoặc cắt mất dữ liệu.

---

## PHẦN 4 – CÂU HỎI VỀ JAVASCRIPT & GIAO DIỆN

---

**Q: Modal popup hoạt động từ đầu đến cuối như thế nào?**

> 1. PHP render nút Mua với thông tin sản phẩm trong `onclick`:
> ```html
> <button onclick="openOrderModal('product', 5, 'Máy tiện CNC', 85000000)">Mua</button>
> ```
> 2. `openOrderModal()` điền dữ liệu vào hidden fields trong form modal, hiển thị tên/giá, thêm class `.open` vào overlay.
> 3. Người dùng điền form, bấm "Xác Nhận".
> 4. Form POST đến `order.php` kèm `redirect_back=1`.
> 5. PHP INSERT vào `orders`, thấy `redirect_back=1` → `header("Location: " . HTTP_REFERER . "?order_ok=1")`.
> 6. `main.js` đọc `?order_ok=1` → `showToast()` → `history.replaceState()` xóa param khỏi URL.

---

**Q: `redirect_back` field để làm gì? Tại sao cần?**

> Modal ở `footer.php` nằm trên tất cả trang. Khi submit từ modal, `order.php` nhận POST. Nếu không có cơ chế redirect, người dùng bị chuyển sang `order.php` — thoát khỏi trang đang xem.
>
> `redirect_back=1` báo cho `order.php` biết đây là POST từ modal → sau khi xử lý xong thì redirect về `HTTP_REFERER` (trang trước). Nếu vào `order.php` trực tiếp thì không có field này → hiện trang thành công bình thường.

---

**Q: `data-price` và `data-name` trên `<option>` dùng để làm gì?**

> HTML5 cho phép gắn dữ liệu tùy ý vào element qua `data-*`:
> ```html
> <option value="5" data-price="85000000" data-name="Máy tiện CNC">Máy tiện CNC</option>
> ```
> Khi người dùng chọn, JavaScript đọc:
> ```js
> var opt = select.options[select.selectedIndex];
> var price = parseFloat(opt.dataset.price); // 85000000
> var name  = opt.dataset.name;              // "Máy tiện CNC"
> ```
> → Điền vào hidden field `item_price` và `item_name` để PHP nhận. Không cần gọi thêm AJAX đến server.

---

**Q: Tại sao tách JS của order.php ra file `order.js` riêng?**

> Mục tiêu giữ mỗi file dưới 200 dòng. `order.php` có ~105 dòng JS nằm inline — quá dài. Tách ra `order.js` để:
> 1. `order.php` ngắn hơn, dễ đọc phần PHP + HTML
> 2. `order.js` chứa logic JS riêng của trang này, không nhồi vào `main.js` (vốn là JS dùng chung)
> 3. Browser có thể cache `order.js` riêng

---

**Q: Tại sao `addslashes(htmlspecialchars($p['name']))` trong onclick?**

> Tên sản phẩm nằm trong chuỗi JS `'...'`. Cần xử lý 2 lớp:
> 1. `htmlspecialchars()` — tránh phá vỡ HTML (ký tự `<`, `>`, `&`)
> 2. `addslashes()` — escape dấu `'` cho JavaScript. Tên có dấu `'` (ví dụ: `"Máy 5' CNC"`) sẽ phá vỡ chuỗi JS nếu không escape.
> ```php
> onclick="openOrderModal('product',1,'Máy 5\' CNC',0)"
> //                                   ^ escaped OK
> ```

---

**Q: CSS star rating dùng `flex-direction: row-reverse` để làm gì?**

> CSS selector `~` chỉ chọn được element **phía sau** trong DOM. Nếu HTML 1→5 và hover sao 3, không thể tô sao 1 và 2 (phía trước trong DOM).
>
> Giải pháp: HTML theo thứ tự **5→4→3→2→1**, dùng `flex-direction: row-reverse` để hiển thị lại 1→2→3→4→5. Khi hover sao 3 (DOM position 3 từ cuối), `~ label` tô các sao sau nó trong DOM = sao nhỏ hơn trên màn hình → đúng ý muốn.

---

**Q: `filterProducts()` hoạt động như thế nào? Tại sao không gọi server?**

> ```js
> function filterProducts() {
>     var search = document.getElementById('searchInput').value.toLowerCase();
>     document.querySelectorAll('.product-card').forEach(function(card) {
>         var match = card.dataset.name.includes(search);
>         card.style.display = match ? '' : 'none';
>     });
> }
> ```
> PHP đã render tất cả sản phẩm vào DOM kèm `data-name` và `data-category`. JS chỉ ẩn/hiện card theo điều kiện — không cần round-trip đến server → phản hồi tức thì, không reload trang.

---

**Q: Toast thông báo hoạt động như thế nào?**

> Sau khi đặt hàng qua modal thành công, `order.php` redirect về trang cũ kèm `?order_ok=1&oid=42`.
>
> `main.js` khi `DOMContentLoaded`:
> ```js
> var params = new URLSearchParams(window.location.search);
> if (params.get('order_ok')) {
>     showToast('🎉 Đặt hàng thành công! Mã đơn: #' + params.get('oid'));
>     history.replaceState({}, '', window.location.pathname); // xóa ?order_ok=1 khỏi URL
> }
> ```
> `history.replaceState` làm cho URL trông sạch sẽ, và nếu người dùng F5 thì không bị hiện toast lại.

---

## PHẦN 5 – THẦY CHỈ VÀO DÒNG CODE HỎI TRỰC TIẾP

---

**Q: Dòng này làm gì?**
```php
$base = (strpos($_SERVER['PHP_SELF'], '/pages/') !== false) ? '../' : './';
```

> Tính đường dẫn tương đối đến thư mục gốc. `$_SERVER['PHP_SELF']` là path của file đang chạy. Nếu đường dẫn chứa `/pages/` → đang ở thư mục con → dùng `../`. Nếu không → dùng `./`.
>
> Cần thiết vì `header.php` được include từ cả `index.php` (root) lẫn `pages/order.php` (thư mục con) — đường dẫn đến `style.css` phải tương đối đúng với vị trí file đang chạy.

---

**Q: Dòng này làm gì?**
```php
if (!empty($_POST['redirect_back'])) {
    $back = $_SERVER['HTTP_REFERER'] ?? '../index.php';
    header("Location: {$back}{$sep}order_ok=1&oid={$newOrderId}&pay={$payment}");
    exit;
}
```

> Sau INSERT thành công: nếu request đến từ modal (có `redirect_back=1`) → redirect về trang trước (`HTTP_REFERER`) kèm params để hiện toast. `exit` để PHP không render HTML bên dưới sau khi redirect.
>
> `$sep` là `?` hoặc `&` tùy URL đã có query string chưa.

---

**Q: Dòng này làm gì?**
```php
$qty = max(1, (int)($_POST['quantity'] ?? 1));
```

> Ba lớp bảo vệ: `?? 1` mặc định nếu thiếu field → `(int)` ép kiểu bỏ ký tự lạ → `max(1,...)` đảm bảo luôn >= 1 tránh số lượng 0 hoặc âm.

---

**Q: Dòng này làm gì?**
```php
$conn->query("DELETE FROM products WHERE id=$delId")
```
```php
if ($row && $row['image'] && file_exists($imagesDir.$row['image'])) unlink($imagesDir.$row['image']);
```

> Xóa sản phẩm gồm 2 bước: trước tiên kiểm tra xem sản phẩm có ảnh không, nếu có thì `unlink()` xóa file trên disk. Sau đó mới DELETE bản ghi trong DB. Nếu chỉ xóa DB mà không xóa file → thư mục `images/` tích tụ file rác.

---

**Q: Dòng này làm gì?**
```html
<img src="images/<?php echo htmlspecialchars($p['image']); ?>"
     onerror="this.parentElement.innerHTML='📦'">
```

> Hiển thị ảnh sản phẩm. `onerror` là event JS chạy khi ảnh không load được (file không tồn tại, đường dẫn sai). Khi lỗi → thay thế phần tử cha bằng emoji 📦 — trang không bị hỏng layout, vẫn trông ổn.

---

**Q: Tại sao có `if ($pResult)` trước `fetch_all()`?**

> Nếu bảng `products` chưa tồn tại, `query()` trả về `false`. Gọi `->fetch_all()` trên `false` sẽ báo lỗi `Call to a member function on bool` và crash trang. Kiểm tra trước để xử lý gracefully — trang vẫn hiển thị, chỉ không có dữ liệu.

---

## PHẦN 6 – CÂU HỎI VỀ THIẾT KẾ & QUYẾT ĐỊNH KỸ THUẬT

---

**Q: Tại sao không dùng framework như Laravel?**

> Đây là đồ án học PHP căn bản, mục tiêu hiểu PHP hoạt động trực tiếp — kết nối DB, xử lý form, render HTML. Framework che đi những thứ đang xảy ra bên dưới. Nếu dự án thực tế lớn hơn thì nên dùng framework vì có routing, ORM, auth, middleware...

---

**Q: Tại sao `footer.php` chứa modal đặt hàng?**

> Modal cần xuất hiện trên nhiều trang: `index.php`, `products.php`, `services.php`. Đặt trong `footer.php` (include vào mọi trang) → sửa 1 lần áp dụng khắp nơi. Đây là nguyên tắc **DRY** (Don't Repeat Yourself).

---

**Q: Tại sao không tách CSS thành nhiều file?**

> Style.css hiện tại ~156 dòng sau khi compact — đủ nhỏ để quản lý trong 1 file. Tách nhỏ sẽ cần nhiều HTTP request hơn (hoặc phải build tool), phức tạp không cần thiết cho project quy mô này.

---

**Q: Tại sao `registration.php` không bị xóa?**

> Trang này tồn tại từ phiên bản cũ, có thể có link đến nó được bookmark. Xóa đi → 404. Giữ lại với 3 dòng redirect đảm bảo backward compatibility — người dùng cũ vẫn được chuyển đến `order.php`.

---

**Q: Nếu có thêm thời gian, em sẽ cải thiện gì?**

> 1. Đổi toàn bộ sang **Prepared Statement**
> 2. Thêm **đăng nhập** — session, bảng `users`, `password_hash()`
> 3. **Phân trang** cho sản phẩm — `LIMIT` + `OFFSET`
> 4. **Validate server-side** cho email (`filter_var`) và SĐT (`preg_match`)
> 5. Admin quản lý thêm: dịch vụ, đơn hàng, đổi trạng thái đơn hàng
> 6. AJAX cho form đặt hàng — không reload trang

---

## PHẦN 7 – CÂU HỎI NHANH

| Câu hỏi | Trả lời |
|--------|---------|
| `ORDER BY id DESC` nghĩa là gì? | Sắp xếp theo `id` giảm dần — bản ghi mới nhất lên đầu |
| `LIMIT 4` để làm gì? | Chỉ lấy 4 bản ghi, tránh load hết DB cho trang chủ |
| `number_format($price, 0, ',', '.')` | Format số: 0 thập phân, `.` phân nghìn → `85.000.000` |
| `substr($text, 0, 90)` | Cắt chuỗi 90 ký tự đầu — tránh mô tả quá dài trên card |
| `nl2br()` | Chuyển `\n` thành `<br>` — hiển thị đúng bình luận nhiều dòng |
| `date('d/m/Y', strtotime(...))` | Chuyển `2024-01-15 10:30:00` sang `15/01/2024` |
| `$conn->error` | Mô tả lỗi MySQL gần nhất, dùng để debug |
| Sao phải `exit` sau `header("Location: ")`? | `header()` chỉ thêm HTTP header, không dừng PHP. Thiếu `exit` thì code bên dưới vẫn chạy |
| `htmlspecialchars` cần khi đã có `real_escape_string`? | **Có** — `real_escape_string` chống SQL Injection, `htmlspecialchars` chống XSS. Khác nhau hoàn toàn |
| `$_SERVER['HTTP_REFERER']` là gì? | Header trình duyệt gửi lên, chứa URL trang trước đó |
| `history.replaceState({}, '', pathname)` làm gì? | Xóa query string khỏi URL mà không reload trang — tránh toast hiện lại khi F5 |
| `move_uploaded_file()` dùng khi nào? | Sau khi nhận file upload, di chuyển từ thư mục temp của PHP sang thư mục đích |
| `time()` trong tên file upload để làm gì? | Prefix timestamp tránh trùng tên file — `1715000000_image.jpg` |
| `enctype="multipart/form-data"` cần khi nào? | Khi form có `<input type="file">` — bắt buộc để trình duyệt gửi file đúng cách |
| `(float)` cast dùng khi nào? | Cho giá tiền — tránh nhận chuỗi, đảm bảo là số thực |
