-- Database: ecommerce_elektronik
-- Setup tables for e-commerce website

CREATE DATABASE IF NOT EXISTS ecommerce_elektronik;
USE ecommerce_elektronik;

-- Users table
CREATE TABLE users (
    id_user INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'customer') DEFAULT 'customer'
);

-- Categories table
CREATE TABLE categories (
    id_category INT AUTO_INCREMENT PRIMARY KEY,
    nama_category VARCHAR(100) NOT NULL
);

-- Products table
CREATE TABLE products (
    id_product INT AUTO_INCREMENT PRIMARY KEY,
    id_category INT,
    nama_product VARCHAR(255) NOT NULL,
    harga INT NOT NULL,
    stok INT NOT NULL,
    foto VARCHAR(255),
    deskripsi TEXT,
    FOREIGN KEY (id_category) REFERENCES categories(id_category) ON DELETE SET NULL
);

-- Cart table
CREATE TABLE cart (
    id_cart INT AUTO_INCREMENT PRIMARY KEY,
    id_user INT,
    id_product INT,
    qty INT NOT NULL,
    FOREIGN KEY (id_user) REFERENCES users(id_user) ON DELETE CASCADE,
    FOREIGN KEY (id_product) REFERENCES products(id_product) ON DELETE CASCADE
);

-- Alamat table
CREATE TABLE alamat (
    id_alamat INT AUTO_INCREMENT PRIMARY KEY,
    id_user INT,
    nama_alamat VARCHAR(255),
    alamat TEXT,
    telepon VARCHAR(20),
    FOREIGN KEY (id_user) REFERENCES users(id_user) ON DELETE CASCADE
);

-- Voucher table
CREATE TABLE voucher (
    id_voucher INT AUTO_INCREMENT PRIMARY KEY,
    kode VARCHAR(50) NOT NULL UNIQUE,
    diskon INT NOT NULL, -- persen
    min_belanja INT NOT NULL,
    tanggal_berlaku DATE
);

-- Ongkir table
CREATE TABLE ongkir (
    id_ongkir INT AUTO_INCREMENT PRIMARY KEY,
    daerah VARCHAR(100) NOT NULL,
    biaya INT NOT NULL
);

-- Orders table
CREATE TABLE orders (
    id_order INT AUTO_INCREMENT PRIMARY KEY,
    id_user INT,
    tanggal_order DATETIME DEFAULT CURRENT_TIMESTAMP,
    alamat TEXT,
    total INT NOT NULL,
    status ENUM('Pending', 'Diproses', 'Dikirim', 'Selesai') DEFAULT 'Pending',
    bukti_bayar VARCHAR(255),
    shipping_cost INT DEFAULT 0,
    discount_amount INT DEFAULT 0,
    voucher_code VARCHAR(50),
    metode_pembayaran VARCHAR(50),
    id_alamat INT,
    telepon VARCHAR(20),
    FOREIGN KEY (id_user) REFERENCES users(id_user) ON DELETE CASCADE,
    FOREIGN KEY (id_alamat) REFERENCES alamat(id_alamat) ON DELETE SET NULL
);

-- Order Detail table
CREATE TABLE order_detail (
    id_detail INT AUTO_INCREMENT PRIMARY KEY,
    id_order INT,
    id_product INT,
    qty INT NOT NULL,
    harga INT NOT NULL,
    FOREIGN KEY (id_order) REFERENCES orders(id_order) ON DELETE CASCADE,
    FOREIGN KEY (id_product) REFERENCES products(id_product) ON DELETE CASCADE
);

-- Reviews table
CREATE TABLE reviews (
    id_review INT AUTO_INCREMENT PRIMARY KEY,
    id_product INT,
    id_user INT,
    rating INT NOT NULL CHECK (rating >= 1 AND rating <= 5),
    review TEXT,
    tanggal TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_product) REFERENCES products(id_product) ON DELETE CASCADE,
    FOREIGN KEY (id_user) REFERENCES users(id_user) ON DELETE CASCADE
);

-- Notifications table
CREATE TABLE notifications (
    id_notif INT AUTO_INCREMENT PRIMARY KEY,
    id_user INT,
    message TEXT,
    is_read BOOLEAN DEFAULT FALSE,
    tanggal TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_user) REFERENCES users(id_user) ON DELETE CASCADE
);

-- Wishlist table
CREATE TABLE wishlist (
    id_wishlist INT AUTO_INCREMENT PRIMARY KEY,
    id_user INT,
    id_product INT,
    tanggal TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_user) REFERENCES users(id_user) ON DELETE CASCADE,
    FOREIGN KEY (id_product) REFERENCES products(id_product) ON DELETE CASCADE
);

-- Alamat table
CREATE TABLE alamat (
    id_alamat INT AUTO_INCREMENT PRIMARY KEY,
    id_user INT,
    nama_alamat VARCHAR(100),
    alamat TEXT,
    telepon VARCHAR(20),
    FOREIGN KEY (id_user) REFERENCES users(id_user) ON DELETE CASCADE
);

-- Voucher table
CREATE TABLE voucher (
    id_voucher INT AUTO_INCREMENT PRIMARY KEY,
    kode_voucher VARCHAR(50) UNIQUE,
    diskon INT, -- in percent or amount
    tipe ENUM('percent', 'amount') DEFAULT 'percent',
    min_belanja INT DEFAULT 0,
    max_diskon INT DEFAULT 0,
    tanggal_mulai DATE,
    tanggal_akhir DATE,
    aktif BOOLEAN DEFAULT TRUE
);

-- Insert sample data
INSERT INTO users (username, password, role) VALUES
('admin', '$2y$10$ICZfxf5xeOsBapRZED4DDeDiPi1oj74e9/WOMcFQ47b2rSCspjBAm', 'admin'),  -- Password: admin123 (hashed)
('customer1', '$2y$10$1BLMvwiLpLzCkXyoqm4UBe7lEyqy.1wfWpy6py9bCPTt8g6ixDKYG', 'customer');  -- Password: pass123 (hashed)

INSERT INTO categories (nama_category) VALUES
('Elektronik'),
('Aksesoris');

INSERT INTO products (id_category, nama_product, harga, stok, foto, deskripsi) VALUES
(1, 'Laptop Gaming', 15000000, 10, 'laptop.jpg', 'Laptop untuk gaming'),
(1, 'Smartphone', 5000000, 20, 'phone.jpg', 'Smartphone Android'),
(2, 'Mouse Wireless', 150000, 50, 'mouse.jpg', 'Mouse nirkabel');

INSERT INTO voucher (kode_voucher, diskon, tipe, min_belanja, max_diskon, tanggal_mulai, tanggal_akhir) VALUES
('DISKON10', 10, 'percent', 100000, 50000, '2025-01-01', '2025-12-31'),
('POTONG50K', 50000, 'amount', 200000, 0, '2025-01-01', '2025-12-31');

INSERT INTO voucher (kode, diskon, min_belanja, tanggal_berlaku) VALUES
('DISKON10', 10, 100000, '2025-12-31'),
('PROMO20', 20, 500000, '2025-12-31');

INSERT INTO ongkir (daerah, biaya) VALUES
('Jakarta', 10000),
('Bandung', 15000),
('Surabaya', 20000);