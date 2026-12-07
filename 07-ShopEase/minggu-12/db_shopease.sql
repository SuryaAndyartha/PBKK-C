-- =====================================================================
--  Database ShopEase (Minggu 12: CRUD + login admin)
--  Import lewat phpMyAdmin (tab Import) atau Terminal:
--    /Applications/XAMPP/xamppfiles/bin/mysql -u root < db_shopease.sql
--  PERHATIAN: import ulang akan MENGHAPUS tabel lama beserta isinya.
--
--  Akun admin awal:
--    email    : admin@shopease.test
--    password : admin123
--  Password disimpan dalam bentuk hash (password_hash PHP).
-- =====================================================================

CREATE DATABASE IF NOT EXISTS db_shopease
  CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE db_shopease;

DROP TABLE IF EXISTS products;
DROP TABLE IF EXISTS categories;
DROP TABLE IF EXISTS users;

-- ---------------------------------------------------------------------
-- Tabel users: akun yang boleh masuk ke halaman admin
-- ---------------------------------------------------------------------
CREATE TABLE users (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  name       VARCHAR(100) NOT NULL,
  email      VARCHAR(100) NOT NULL UNIQUE,
  password   VARCHAR(255) NOT NULL,
  role       ENUM('admin','customer','operator') NOT NULL DEFAULT 'customer',
  created_at DATETIME     NULL,
  updated_at DATETIME     NULL
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- Tabel categories: kategori produk
-- ---------------------------------------------------------------------
CREATE TABLE categories (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  name        VARCHAR(100) NOT NULL,
  slug        VARCHAR(120) NOT NULL UNIQUE,
  description TEXT,
  icon        VARCHAR(50)  NOT NULL DEFAULT 'bi-tag',   -- nama ikon Bootstrap Icons
  created_at  DATETIME     NULL,
  updated_at  DATETIME     NULL
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- Tabel products: produk yang dijual
-- ---------------------------------------------------------------------
CREATE TABLE products (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  category_id INT           NOT NULL,
  name        VARCHAR(150)  NOT NULL,
  slug        VARCHAR(180)  NOT NULL UNIQUE,
  description TEXT,
  price       DECIMAL(12,2) NOT NULL,
  stock       INT           NOT NULL DEFAULT 0,
  sold        INT           NOT NULL DEFAULT 0,          -- jumlah terjual (untuk produk terlaris)
  image       VARCHAR(255)  NULL,                        -- nama file di public/uploads/products
  status      ENUM('active','inactive') NOT NULL DEFAULT 'active',
  created_at  DATETIME      NULL,
  updated_at  DATETIME      NULL,
  CONSTRAINT fk_products_category FOREIGN KEY (category_id)
    REFERENCES categories(id) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- Data awal
-- ---------------------------------------------------------------------
INSERT INTO users (name, email, password, role, created_at, updated_at) VALUES
('Administrator', 'admin@shopease.test', '$2y$10$iURMsS4l2l6EVn3k4kO8auIjsvBhenLVdBfLfE7smkgW64PFcixVG', 'admin', '2026-09-01 08:00:00', '2026-09-01 08:00:00');

INSERT INTO categories (id, name, slug, description, icon, created_at, updated_at) VALUES
(1, 'Elektronik',    'elektronik',  'Gadget dan perangkat pendukung aktivitas harian.', 'bi-headphones',  '2026-09-01 08:00:00', '2026-09-01 08:00:00'),
(2, 'Fashion',       'fashion',     'Tas, sepatu, dan gaya kasual untuk sehari-hari.',  'bi-bag',         '2026-09-01 08:00:00', '2026-09-01 08:00:00'),
(3, 'Aksesoris',     'aksesoris',   'Pelengkap penampilan yang praktis.',               'bi-watch',       '2026-09-01 08:00:00', '2026-09-01 08:00:00'),
(4, 'Rumah & Dapur', 'rumah-dapur', 'Perlengkapan rumah yang fungsional.',              'bi-house-heart', '2026-09-01 08:00:00', '2026-09-01 08:00:00');

INSERT INTO products (category_id, name, slug, description, price, stock, sold, status, created_at, updated_at) VALUES
(1, 'Wireless Headphone',     'wireless-headphone',     'Headphone Bluetooth dengan baterai tahan hingga 30 jam dan bantalan telinga yang empuk.', 299000, 20, 152, 'active',   '2026-11-02 09:00:00', '2026-11-02 09:00:00'),
(1, 'Smart Watch',            'smart-watch',            'Jam tangan pintar untuk memantau langkah, detak jantung, dan notifikasi ponsel.',       450000, 10,  98, 'active',   '2026-11-20 09:00:00', '2026-11-20 09:00:00'),
(1, 'Speaker Bluetooth Mini', 'speaker-bluetooth-mini', 'Speaker portabel tahan cipratan air dengan suara jernih untuk di mana saja.',           189000, 25, 210, 'active',   '2026-10-15 09:00:00', '2026-10-15 09:00:00'),
(1, 'Keyboard Mekanikal',     'keyboard-mekanikal',     'Keyboard mekanikal 75% dengan switch yang nyaman untuk mengetik dan bermain gim.',      520000,  8,  45, 'active',   '2026-12-01 09:00:00', '2026-12-01 09:00:00'),
(2, 'Sneakers Casual',        'sneakers-casual',        'Sepatu kasual ringan dengan sol empuk, cocok untuk kuliah maupun jalan santai.',        350000, 15, 130, 'active',   '2026-11-10 09:00:00', '2026-11-10 09:00:00'),
(2, 'Ransel Kanvas',          'ransel-kanvas',          'Ransel kanvas dengan slot laptop 14 inci dan banyak kantong.',                          220000, 12,  87, 'active',   '2026-11-25 09:00:00', '2026-11-25 09:00:00'),
(2, 'Kacamata Hitam',         'kacamata-hitam',         'Kacamata hitam dengan lensa UV400 dan bingkai ringan.',                                 125000, 30,  64, 'active',   '2026-09-28 09:00:00', '2026-09-28 09:00:00'),
(2, 'Tas Selempang',          'tas-selempang',          'Tas selempang ringkas untuk membawa barang-barang penting.',                            175000,  0,  51, 'active',   '2026-10-05 09:00:00', '2026-10-05 09:00:00'),
(3, 'Jam Tangan Analog',      'jam-tangan-analog',      'Jam tangan analog bergaya klasik dengan tali kulit sintetis.',                          275000,  9,  40, 'active',   '2026-11-30 09:00:00', '2026-11-30 09:00:00'),
(3, 'Dompet Kulit',           'dompet-kulit',           'Dompet lipat dari kulit dengan banyak slot kartu.',                                     150000, 18,  77, 'active',   '2026-10-20 09:00:00', '2026-10-20 09:00:00'),
(3, 'Payung Lipat',           'payung-lipat',           'Payung lipat otomatis yang muat di dalam tas.',                                          65000, 40, 120, 'active',   '2026-09-15 09:00:00', '2026-09-15 09:00:00'),
(3, 'Gelang Manik',           'gelang-manik',           'Gelang manik buatan tangan dengan pilihan warna lembut.',                                45000, 35,  58, 'active',   '2026-12-03 09:00:00', '2026-12-03 09:00:00'),
(4, 'Tumbler Stainless',      'tumbler-stainless',      'Tumbler stainless 500 ml yang menjaga minuman tetap panas atau dingin.',                 89000, 50, 230, 'active',   '2026-10-10 09:00:00', '2026-10-10 09:00:00'),
(4, 'Lampu Meja LED',         'lampu-meja-led',         'Lampu meja LED dengan tiga tingkat kecerahan untuk belajar.',                           159000, 14,  33, 'active',   '2026-11-15 09:00:00', '2026-11-15 09:00:00'),
(4, 'Keranjang Anyaman',      'keranjang-anyaman',      'Keranjang anyaman serbaguna untuk merapikan barang di rumah.',                           99000, 20,  28, 'active',   '2026-09-20 09:00:00', '2026-09-20 09:00:00'),
-- Produk nonaktif: tersimpan di database, tetapi TIDAK tampil di toko
(1, 'Kipas Angin Mini',       'kipas-angin-mini',       'Kipas angin USB portabel (sedang tidak dijual).',                                        75000,  5,  12, 'inactive', '2026-12-05 09:00:00', '2026-12-05 09:00:00');
