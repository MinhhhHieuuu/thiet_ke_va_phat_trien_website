# ProFactory — Website Doanh Nghiệp Sản Xuất

Dự án website giới thiệu doanh nghiệp sản xuất công nghiệp, được xây dựng bằng PHP + MySQL + HTML/CSS/JavaScript thuần.

---

## Yêu Cầu Hệ Thống

- **XAMPP** (hoặc WAMP/Laragon) — bao gồm Apache + PHP + MySQL
- PHP >= 7.4
- MySQL >= 5.7
- Trình duyệt Chrome / Firefox / Edge

---

## Cài Đặt & Chạy Dự Án

### Bước 1 — Đặt thư mục vào htdocs

Copy toàn bộ thư mục `Nhóm 2 Website` vào trong `htdocs` của XAMPP:

```
C:\xampp\htdocs\Nhóm 2 Website\
```

### Bước 2 — Khởi động XAMPP

Mở **XAMPP Control Panel**, bật:
- ✅ **Apache**
- ✅ **MySQL**

### Bước 3 — Tạo Database

1. Mở trình duyệt, vào `http://localhost/phpmyadmin`
2. Nhấn **"New"** (hoặc **"Mới"**) để tạo database mới
3. Đặt tên: `profactory` → nhấn **Create**
4. Chọn tab **SQL**, copy toàn bộ nội dung file `database.sql` dán vào và nhấn **Go**

> Hoặc: Chọn tab **Import** → chọn file `database.sql` → nhấn **Go**

Sau bước này sẽ có đầy đủ bảng + dữ liệu mẫu.

### Bước 4 — Kiểm tra cấu hình Database

Mở file `includes/db.php`, kiểm tra các thông số:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');   // username MySQL (mặc định XAMPP là root)
define('DB_PASS', '');       // password (mặc định XAMPP để trống)
define('DB_NAME', 'profactory');
```

Nếu bạn đặt password cho MySQL thì sửa `DB_PASS` cho đúng.

### Bước 5 — Mở website

Vào trình duyệt, truy cập:

```
http://localhost/Nhóm 2 Website/
```

> **Lưu ý:** Nếu tên thư mục có dấu cách, thay bằng `%20`:
> `http://localhost/Nh%C3%B3m%202%20Website/`
>
> Hoặc đổi tên thư mục thành không dấu, ví dụ `nhom2` cho dễ:
> `http://localhost/nhom2/`

---

## Cấu Trúc Thư Mục

```
Nhóm 2 Website/
├── index.php               ← Trang chủ
├── database.sql            ← File tạo database và dữ liệu mẫu
├── README.md               ← File này
│
├── css/
│   └── style.css           ← Toàn bộ CSS (responsive)
│
├── js/
│   ├── cart.js             ← Logic giỏ hàng (lưu localStorage)
│   └── main.js             ← Validation form, lọc sản phẩm
│
├── includes/
│   ├── db.php              ← Kết nối MySQL
│   ├── header.php          ← Header/navbar dùng chung
│   └── footer.php          ← Footer dùng chung
│
├── pages/
│   ├── products.php        ← Danh sách sản phẩm (lọc, tìm kiếm)
│   ├── product-detail.php  ← Chi tiết sản phẩm
│   ├── services.php        ← Danh sách dịch vụ
│   ├── registration.php    ← Đăng ký dịch vụ
│   ├── cart.php            ← Giỏ hàng
│   ├── checkout.php        ← Thanh toán
│   └── contact.php         ← Liên hệ
│
└── images/                 ← Đặt ảnh sản phẩm vào đây
```

---

## Thêm Ảnh Sản Phẩm

Đặt ảnh vào thư mục `images/`. Tên ảnh phải khớp với cột `image` trong bảng `products` và `services`.

Ảnh mẫu tương ứng dữ liệu có sẵn:

| File ảnh        | Sản phẩm / Dịch vụ              |
|-----------------|----------------------------------|
| `product1.jpg`  | Ống thép công nghiệp             |
| `product2.jpg`  | Tấm nhôm 2mm                    |
| `product3.jpg`  | Động cơ điện 5HP                |
| `product4.jpg`  | Hệ thống băng tải               |
| `product5.jpg`  | Mũ bảo hộ lao động              |
| `product6.jpg`  | Găng tay bảo hộ                 |
| `product7.jpg`  | Máy hàn điện tử                 |
| `product8.jpg`  | Bơm nước công nghiệp            |
| `service1.jpg`  | Bảo trì thiết bị                |
| `service2.jpg`  | Gia công kim loại               |
| `service3.jpg`  | Lắp đặt dây chuyền              |
| `service4.jpg`  | Tư vấn kỹ thuật                 |

> Nếu không có ảnh, website vẫn chạy bình thường — sản phẩm sẽ hiển thị icon mặc định.

---

## Tính Năng Website

| Trang               | Tính năng                                              |
|---------------------|--------------------------------------------------------|
| **Trang chủ**       | Hero banner, thống kê, sản phẩm nổi bật, dịch vụ      |
| **Sản phẩm**        | Lấy từ DB, lọc theo danh mục, tìm kiếm theo tên       |
| **Chi tiết SP**     | Thông tin đầy đủ, chọn số lượng, thêm vào giỏ         |
| **Dịch vụ**         | Lấy từ DB, nút đăng ký dịch vụ                        |
| **Đăng ký DV**      | Form validation, lưu vào bảng `registrations`          |
| **Giỏ hàng**        | Thêm/xóa/sửa số lượng, tính tổng tiền (localStorage)  |
| **Thanh toán**      | Form giao hàng, lưu đơn vào bảng `orders` + `order_items` |
| **Liên hệ**         | Form liên hệ, lưu vào bảng `contacts`                 |

---

## Database

Gồm 6 bảng:

| Bảng           | Mô tả                                      |
|----------------|--------------------------------------------|
| `products`     | Sản phẩm (tên, giá, ảnh, mô tả, tồn kho)  |
| `services`     | Dịch vụ (tên, mô tả, giá)                 |
| `orders`       | Đơn hàng (thông tin khách, tổng tiền)      |
| `order_items`  | Chi tiết từng sản phẩm trong đơn           |
| `registrations`| Đăng ký dịch vụ                            |
| `contacts`     | Tin nhắn liên hệ                           |

---

## Lỗi Thường Gặp

**Lỗi "Cannot connect to database"**
→ Kiểm tra MySQL đã bật trong XAMPP chưa, và thông số trong `includes/db.php` có đúng không.

**Trang trắng hoặc lỗi 500**
→ Bật hiển thị lỗi PHP: mở `php.ini` trong XAMPP, tìm `display_errors = Off` → đổi thành `On`.

**Không vào được trang vì URL có dấu tiếng Việt**
→ Đổi tên thư mục dự án thành `nhom2` (không dấu, không cách) cho dễ.

**Giỏ hàng không lưu**
→ Trình duyệt cần bật JavaScript và localStorage (mặc định đã bật).

---

## Thông Tin Nhóm

- **Dự án:** Website doanh nghiệp sản xuất công nghiệp
- **Nhóm:** Nhóm 2
- **Công nghệ:** PHP · MySQL · HTML · CSS · JavaScript
