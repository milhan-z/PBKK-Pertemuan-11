-- Database ShopEase - Pertemuan 11 (Model dan Autentikasi)
CREATE DATABASE IF NOT EXISTS db_shopease;
USE db_shopease;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS order_items, orders, products, categories, users;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'customer', 'operator') NOT NULL DEFAULT 'customer',
    created_at DATETIME NULL,
    updated_at DATETIME NULL
);

CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(120) NOT NULL UNIQUE,
    icon VARCHAR(50) NOT NULL DEFAULT 'bi-tag',
    description TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NOT NULL,
    name VARCHAR(150) NOT NULL,
    slug VARCHAR(170) NOT NULL UNIQUE,
    description TEXT,
    price DECIMAL(12,2) NOT NULL,
    stock INT NOT NULL DEFAULT 0,
    image VARCHAR(255),
    status ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
    is_featured TINYINT(1) NOT NULL DEFAULT 0,
    created_at DATETIME NULL,
    updated_at DATETIME NULL,
    INDEX (name),
    FOREIGN KEY (category_id) REFERENCES categories(id)
);

-- Tabel transaksi disiapkan sesuai PRD, dipakai di pertemuan berikutnya
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    order_number VARCHAR(50) NOT NULL UNIQUE,
    subtotal DECIMAL(12,2) NOT NULL,
    total DECIMAL(12,2) NOT NULL,
    order_status VARCHAR(30) NOT NULL DEFAULT 'pending_payment',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    product_name VARCHAR(150) NOT NULL,
    price DECIMAL(12,2) NOT NULL,
    quantity INT NOT NULL,
    subtotal DECIMAL(12,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id),
    FOREIGN KEY (product_id) REFERENCES products(id)
);

-- Akun contoh untuk pengujian (password: admin123, operator123, customer123)
INSERT INTO users (name, email, password, role, created_at) VALUES
('Admin ShopEase', 'admin@shopease.test', '$2y$10$Qn.7zJcyWhHA9bJZXU0TeeteftlIlQ7rP/61kAlBg8bcUixyF7tfC', 'admin', NOW()),
('Operator Gudang', 'operator@shopease.test', '$2y$10$ICm3TAs4.LGqr/u.37zD7ue0YodES1.fMMmf3VpsFzapxPUcFTU7S', 'operator', NOW()),
('Budi Customer', 'budi@shopease.test', '$2y$10$SPtA8UhDVrBoEDRLKSiBGenqgoDQg.q9TrD75JF8NGvgI60GjfcoK', 'customer', NOW());

INSERT INTO categories (name, slug, icon, description) VALUES
('Fashion', 'fashion', 'bi-bag', 'Pakaian dan sepatu'),
('Elektronik', 'elektronik', 'bi-headphones', 'Gadget dan aksesoris elektronik'),
('Rumah Tangga', 'rumah-tangga', 'bi-house', 'Perlengkapan rumah'),
('Olahraga', 'olahraga', 'bi-bicycle', 'Perlengkapan olahraga');

INSERT INTO products (category_id, name, slug, description, price, stock, status, is_featured, created_at) VALUES
(1, 'Kaos Polos Hitam', 'kaos-polos-hitam', 'Kaos katun combed 30s, nyaman dipakai harian.', 75000, 20, 'active', 1, NOW()),
(1, 'Kemeja Flanel', 'kemeja-flanel', 'Kemeja flanel motif kotak lengan panjang.', 150000, 10, 'active', 0, NOW()),
(1, 'Sneakers Putih', 'sneakers-putih', 'Sepatu sneakers kanvas warna putih.', 320000, 6, 'active', 1, NOW()),
(1, 'Jaket Hoodie Abu', 'jaket-hoodie-abu', 'Hoodie fleece tebal dengan kantong depan.', 185000, 8, 'active', 0, NOW()),
(2, 'Earphone Bluetooth', 'earphone-bluetooth', 'Earphone TWS dengan case pengisi daya.', 180000, 12, 'active', 1, NOW()),
(2, 'Mouse Wireless', 'mouse-wireless', 'Mouse wireless 2.4GHz dengan receiver USB.', 95000, 15, 'active', 0, NOW()),
(2, 'Powerbank 10000 mAh', 'powerbank-10000', 'Powerbank fast charging 18W.', 210000, 0, 'active', 0, NOW()),
(2, 'Smart Watch', 'smart-watch', 'Jam tangan digital dengan monitor detak jantung.', 450000, 5, 'active', 0, NOW()),
(3, 'Botol Minum 1L', 'botol-minum-1l', 'Botol minum BPA free kapasitas 1 liter.', 45000, 30, 'active', 0, NOW()),
(3, 'Lampu Meja LED', 'lampu-meja-led', 'Lampu belajar LED dengan 3 tingkat kecerahan.', 135000, 9, 'active', 1, NOW()),
(4, 'Matras Yoga', 'matras-yoga', 'Matras yoga tebal 8 mm anti slip.', 160000, 7, 'active', 0, NOW()),
(4, 'Tali Skipping', 'tali-skipping', 'Tali skipping dengan pegangan busa.', 35000, 25, 'active', 0, NOW()),
(4, 'Dumbbell 2 kg', 'dumbbell-2kg', 'Sepasang dumbbell vinyl 2 kg.', 90000, 0, 'inactive', 0, NOW());
