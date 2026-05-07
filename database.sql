-- ============================================================
--  ProFactory – Database Setup
--  Chạy file này trong phpMyAdmin hoặc MySQL CLI
-- ============================================================

CREATE DATABASE IF NOT EXISTS profactory
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE profactory;


CREATE TABLE IF NOT EXISTS products (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(255)   NOT NULL,
    category    VARCHAR(100)   DEFAULT '',
    description TEXT,
    price       DECIMAL(15,0)  DEFAULT 0,
    stock       INT            DEFAULT 0,
    image       VARCHAR(255)   DEFAULT '',
    created_at  TIMESTAMP      DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS services (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(255)   NOT NULL,
    description TEXT,
    price       DECIMAL(15,0)  DEFAULT 0,
    created_at  TIMESTAMP      DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS orders (
    id               INT AUTO_INCREMENT PRIMARY KEY,
    order_type       ENUM('product','service') NOT NULL,
    item_id          INT            DEFAULT 0,
    item_name        VARCHAR(255)   DEFAULT '',
    quantity         INT            DEFAULT 1,
    price            DECIMAL(15,0)  DEFAULT 0,
    payment_method   ENUM('cod','bank') DEFAULT 'cod',
    customer_name    VARCHAR(255)   NOT NULL,
    customer_phone   VARCHAR(20)    DEFAULT '',
    customer_email   VARCHAR(255)   DEFAULT '',
    delivery_address TEXT,
    note             TEXT,
    status           VARCHAR(50)    DEFAULT 'pending',
    created_at       TIMESTAMP      DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


CREATE TABLE IF NOT EXISTS reviews (
    id             INT AUTO_INCREMENT PRIMARY KEY,
    service_id     INT            DEFAULT NULL,
    reviewer_name  VARCHAR(255)   NOT NULL,
    rating         TINYINT        DEFAULT 5,
    comment        TEXT,
    created_at     TIMESTAMP      DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_review_service FOREIGN KEY (service_id)
        REFERENCES services(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


CREATE TABLE IF NOT EXISTS registrations (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    name       VARCHAR(255)  DEFAULT '',
    email      VARCHAR(255)  DEFAULT '',
    phone      VARCHAR(20)   DEFAULT '',
    goal       TEXT,
    created_at TIMESTAMP     DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


INSERT INTO products (name, category, description, price, stock, image) VALUES
('Máy Tiện CNC T6',    'Máy Công Cụ',  'Máy tiện CNC chính xác cao, phù hợp gia công kim loại, đường kính tiện tối đa 300mm, độ chính xác ±0.01mm.', 85000000, 5,  ''),
('Máy Phay CNC 3 Trục','Máy Công Cụ',  'Máy phay 3 trục điều khiển số, hành trình XYZ: 600×400×500mm, tốc độ trục chính 8000 rpm.', 120000000, 3,  ''),
('Máy Hàn MIG 350A',   'Máy Hàn',      'Máy hàn MIG/MAG công suất 350A, tự động điều chỉnh điện áp, phù hợp hàn thép carbon và inox.', 15500000, 12, ''),
('Máy Khoan Từ BM-32', 'Máy Khoan',    'Máy khoan từ di động, lực hút 15000N, khoan lỗ đến Ø32mm, chiều sâu 50mm.', 8900000, 8,  ''),
('Thép Tấm SS400 5mm', 'Vật Liệu',     'Thép tấm kết cấu SS400 dày 5mm, kích thước 1500×3000mm, đạt chuẩn JIS G3101.', 1200000, 50, ''),
('Nhôm Hợp Kim 6061',  'Vật Liệu',     'Nhôm hợp kim 6061-T6, thanh vuông 50×50mm, dài 3000mm, dễ gia công và hàn.', 950000, 30, '');

INSERT INTO services (name, description, price) VALUES
('Gia Công Tiện CNC',     'Gia công chi tiết tiện tròn xoay trên máy CNC chính xác cao. Dung sai ±0.01mm. Vật liệu: thép, nhôm, đồng, inox.', 500000),
('Gia Công Phay CNC',     'Phay mặt phẳng, rãnh, bánh răng trên máy 3 trục. Phù hợp chi tiết phức tạp, nhỏ đến lớn.', 700000),
('Hàn Kết Cấu Thép',      'Hàn MIG/TIG/hồ quang cho kết cấu thép dân dụng và công nghiệp. Thợ có chứng chỉ hàn 3G/4G.', 300000),
('Kiểm Tra Không Phá Hủy','Kiểm tra siêu âm (UT), chụp X-quang (RT), kiểm tra từ tính (MT) cho mối hàn và chi tiết áp lực.', 1500000);
