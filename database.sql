-- ============================================
-- ProFactory - Business Website Database
-- Run this file in phpMyAdmin or MySQL CLI
-- ============================================

CREATE DATABASE IF NOT EXISTS profactory CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE profactory;

-- ============================================
-- PRODUCTS TABLE
-- ============================================
CREATE TABLE IF NOT EXISTS products (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(255) NOT NULL,
    image       VARCHAR(255) DEFAULT 'placeholder.jpg',
    price       DECIMAL(10,2) NOT NULL,
    description TEXT,
    category    VARCHAR(100),
    stock       INT DEFAULT 0,
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ============================================
-- SERVICES TABLE
-- ============================================
CREATE TABLE IF NOT EXISTS services (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(255) NOT NULL,
    description TEXT,
    price       DECIMAL(10,2),
    image       VARCHAR(255) DEFAULT 'placeholder.jpg',
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ============================================
-- ORDERS TABLE
-- ============================================
CREATE TABLE IF NOT EXISTS orders (
    id               INT AUTO_INCREMENT PRIMARY KEY,
    customer_name    VARCHAR(255) NOT NULL,
    customer_email   VARCHAR(255) NOT NULL,
    customer_phone   VARCHAR(20),
    customer_address TEXT,
    total_amount     DECIMAL(10,2) NOT NULL,
    status           ENUM('pending','processing','completed','cancelled') DEFAULT 'pending',
    created_at       TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ============================================
-- ORDER ITEMS TABLE (links orders to products)
-- ============================================
CREATE TABLE IF NOT EXISTS order_items (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    order_id   INT NOT NULL,
    product_id INT NOT NULL,
    quantity   INT NOT NULL DEFAULT 1,
    price      DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id)   REFERENCES orders(id)   ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- ============================================
-- REGISTRATIONS TABLE (service sign-ups)
-- ============================================
CREATE TABLE IF NOT EXISTS registrations (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    name       VARCHAR(255) NOT NULL,
    phone      VARCHAR(20)  NOT NULL,
    email      VARCHAR(255) NOT NULL,
    service_id INT,
    message    TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (service_id) REFERENCES services(id) ON DELETE SET NULL
);

-- ============================================
-- CONTACTS TABLE (contact form messages)
-- ============================================
CREATE TABLE IF NOT EXISTS contacts (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    name       VARCHAR(255) NOT NULL,
    email      VARCHAR(255) NOT NULL,
    message    TEXT         NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ============================================
-- SAMPLE DATA — Products
-- ============================================
INSERT INTO products (name, image, price, description, category, stock) VALUES
('Ống thép công nghiệp',     'product1.jpg', 250000,   'Ống thép công nghiệp chất lượng cao, đường kính 50mm, dài 6m. Phù hợp xây dựng và sản xuất.', 'Vật liệu',    100),
('Tấm nhôm 2mm',             'product2.jpg', 180000,   'Tấm nhôm cao cấp dày 2mm, kích thước 1m x 2m. Nhẹ và chống ăn mòn tốt.',                   'Vật liệu',    150),
('Động cơ điện 5HP',         'product3.jpg', 3500000,  'Động cơ điện công nghiệp 5HP, 3 pha 380V. Tiết kiệm điện và bền bỉ.',                        'Máy móc',     20),
('Hệ thống băng tải',        'product4.jpg', 15000000, 'Hệ thống băng tải hoàn chỉnh dài 10m, rộng 50cm. Phù hợp dây chuyền sản xuất.',               'Thiết bị',    5),
('Mũ bảo hộ lao động',       'product5.jpg', 85000,    'Mũ bảo hộ công nghiệp đạt chuẩn TCVN. Thoải mái và bảo vệ tốt.',                            'Bảo hộ',      200),
('Găng tay bảo hộ (đôi)',    'product6.jpg', 45000,    'Găng tay bảo hộ chắc chắn, chống nhiệt và chống cắt. Size L.',                               'Bảo hộ',      500),
('Máy hàn điện tử',          'product7.jpg', 2800000,  'Máy hàn điện tử chuyên nghiệp 200A, phù hợp hàn MIG/TIG. Dễ sử dụng.',                       'Máy móc',     30),
('Bơm nước công nghiệp',     'product8.jpg', 1200000,  'Bơm nước công nghiệp 1HP, lưu lượng 100 lít/phút. Chống ăn mòn.',                            'Thiết bị',    45);

-- ============================================
-- SAMPLE DATA — Services
-- ============================================
INSERT INTO services (name, description, price, image) VALUES
('Bảo trì thiết bị',          'Dịch vụ bảo trì chuyên nghiệp cho thiết bị công nghiệp. Bao gồm kiểm tra, làm sạch, bôi trơn và sửa chữa nhỏ. Có gói bảo trì định kỳ.',                              500000,  'service1.jpg'),
('Gia công kim loại theo yêu cầu', 'Gia công các bộ phận và kết cấu kim loại theo thông số kỹ thuật của khách hàng. Làm việc với thép, nhôm và inox.',                                            2000000, 'service2.jpg'),
('Lắp đặt dây chuyền sản xuất', 'Lắp đặt và thiết lập dây chuyền sản xuất hoàn chỉnh. Từ lên kế hoạch đến vận hành thử, chúng tôi xử lý toàn bộ.',                                             10000000,'service3.jpg'),
('Tư vấn kỹ thuật',           'Dịch vụ tư vấn chuyên sâu về quy trình sản xuất, lựa chọn thiết bị và tối ưu hóa nhà máy. Đội ngũ kỹ sư giàu kinh nghiệm.',                                      1500000, 'service4.jpg');
