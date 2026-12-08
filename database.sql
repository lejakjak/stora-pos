CREATE DATABASE IF NOT EXISTS stora_pos CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE stora_pos;

CREATE TABLE IF NOT EXISTS categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL UNIQUE
);

CREATE TABLE IF NOT EXISTS products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  sku VARCHAR(40) NOT NULL UNIQUE,
  barcode VARCHAR(80) DEFAULT NULL,
  name VARCHAR(160) NOT NULL,
  category_id INT DEFAULT NULL,
  cost_price DECIMAL(14,2) NOT NULL DEFAULT 0,
  selling_price DECIMAL(14,2) NOT NULL DEFAULT 0,
  stock DECIMAL(12,2) NOT NULL DEFAULT 0,
  unit VARCHAR(30) NOT NULL DEFAULT 'pcs',
  min_stock DECIMAL(12,2) NOT NULL DEFAULT 0,
  expiry_date DATE DEFAULT NULL,
  supplier VARCHAR(120) DEFAULT NULL,
  image VARCHAR(255) DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_product_category FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS transactions (
  id BIGINT AUTO_INCREMENT PRIMARY KEY,
  invoice_no VARCHAR(40) NOT NULL UNIQUE,
  subtotal DECIMAL(14,2) NOT NULL,
  discount DECIMAL(14,2) NOT NULL DEFAULT 0,
  total DECIMAL(14,2) NOT NULL,
  payment_method ENUM('Tunai','QRIS','Transfer Bank','Kartu Debit') NOT NULL,
  paid DECIMAL(14,2) NOT NULL,
  change_amount DECIMAL(14,2) NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS transaction_items (
  id BIGINT AUTO_INCREMENT PRIMARY KEY,
  transaction_id BIGINT NOT NULL,
  product_id INT NOT NULL,
  product_name VARCHAR(160) NOT NULL,
  sku VARCHAR(40) NOT NULL,
  quantity DECIMAL(12,2) NOT NULL,
  unit_price DECIMAL(14,2) NOT NULL,
  line_total DECIMAL(14,2) NOT NULL,
  CONSTRAINT fk_item_transaction FOREIGN KEY (transaction_id) REFERENCES transactions(id) ON DELETE CASCADE,
  CONSTRAINT fk_item_product FOREIGN KEY (product_id) REFERENCES products(id)
);

CREATE TABLE IF NOT EXISTS stock_movements (
  id BIGINT AUTO_INCREMENT PRIMARY KEY,
  product_id INT NOT NULL,
  movement_type ENUM('Masuk','Keluar','Penyesuaian','Penjualan') NOT NULL,
  quantity DECIMAL(12,2) NOT NULL,
  note VARCHAR(255) DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_movement_product FOREIGN KEY (product_id) REFERENCES products(id)
);

INSERT IGNORE INTO categories (id,name) VALUES
(1,'Sembako'),(2,'Minuman'),(3,'Susu & Olahan'),(4,'Makanan & Camilan'),(5,'Telur & Protein'),(6,'Kebutuhan Rumah Tangga');

INSERT IGNORE INTO products (sku,barcode,name,category_id,cost_price,selling_price,stock,unit,min_stock,expiry_date,supplier) VALUES
('ST-001','899100210001','Beras Premium 5 kg',1,68000,78000,28,'karung',8,NULL,'CV Sumber Pangan'),
('ST-002','899100210002','Minyak Goreng 2 L',1,32000,36500,18,'botol',6,NULL,'PT Niaga Sejahtera'),
('ST-003','899100210003','Gula Pasir 1 kg',1,14500,17000,32,'pcs',10,NULL,'CV Sumber Pangan'),
('ST-004','899100210004','Telur Ayam Negeri',5,27000,30000,12,'kg',5,'2026-12-08','Agen Telur Makmur'),
('ST-005','899100210005','Susu UHT Full Cream 1 L',3,16500,19500,7,'kotak',8,'2027-04-15','PT Susu Nusantara'),
('ST-006','899100210006','Mi Instan Goreng',4,2700,3500,85,'pcs',20,'2027-05-20','Distributor Maju'),
('ST-007','899100210007','Air Mineral 600 ml',2,2200,3000,48,'botol',12,'2027-10-10','PT Tirta Segar'),
('ST-008','899100210008','Roti Tawar',4,12000,15000,4,'pcs',6,'2026-12-03','Roti Harian');

UPDATE products SET image = 'assets/products/beras.jpg'
WHERE sku = 'ST-001';

UPDATE products SET image = 'assets/products/minyak-goreng.avif'
WHERE sku = 'ST-002';

UPDATE products SET image = 'assets/products/gula.jpg'
WHERE sku = 'ST-003';

UPDATE products SET image = 'assets/products/telur.jpg'
WHERE sku = 'ST-004';

UPDATE products SET image = 'assets/products/susu.jpg'
WHERE sku = 'ST-005';

UPDATE products SET image = 'assets/products/mie-instan.webp'
WHERE sku = 'ST-006';

UPDATE products SET image = 'assets/products/aqua.jpg'
WHERE sku = 'ST-007';

UPDATE products SET image = 'assets/products/roti.jpg'
WHERE sku = 'ST-008';
