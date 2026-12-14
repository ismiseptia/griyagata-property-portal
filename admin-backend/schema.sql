CREATE DATABASE IF NOT EXISTS agregatorumah;
USE agregatorumah;

CREATE TABLE IF NOT EXISTS admin_users (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(80) NOT NULL UNIQUE,
  email VARCHAR(160) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  full_name VARCHAR(120) NOT NULL,
  role VARCHAR(30) NOT NULL DEFAULT 'admin',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS users (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(160) NOT NULL UNIQUE,
  phone VARCHAR(30) DEFAULT NULL,
  role VARCHAR(30) NOT NULL DEFAULT 'pembeli',
  status VARCHAR(30) NOT NULL DEFAULT 'active',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS transactions (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id INT UNSIGNED NOT NULL,
  property_id INT UNSIGNED DEFAULT NULL,
  status VARCHAR(50) NOT NULL DEFAULT 'pending',
  total_amount DECIMAL(14,2) NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS payments (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  transaction_id VARCHAR(80) NOT NULL UNIQUE,
  user_name VARCHAR(120) NOT NULL,
  email VARCHAR(160) NOT NULL,
  amount DECIMAL(14,2) NOT NULL,
  status VARCHAR(30) NOT NULL DEFAULT 'pending',
  payment_method VARCHAR(80) DEFAULT 'transfer',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

INSERT IGNORE INTO admin_users (username, email, password_hash, full_name, role)
VALUES ('admin', 'admin@griya.com', '$2y$10$X7xhGVc9rWSlF2A6vP7XXOMMzO/tQhXSn14YdKzVW.Yzw8JUl2NAC', 'Administrator', 'admin');

INSERT IGNORE INTO users (name, email, phone, role, status)
VALUES
  ('Rini Santoso', 'rini.santoso@example.com', '081234567890', 'pembeli', 'active'),
  ('Asep Nugroho', 'asep.nugroho@example.com', '081298765432', 'agen', 'active'),
  ('Dewi Maharani', 'dewi.maharani@example.com', '081276543219', 'pembeli', 'pending');

INSERT IGNORE INTO transactions (user_id, property_id, status, total_amount)
VALUES
  (1, 101, 'completed', 1250000000.00),
  (2, 102, 'pending', 860000000.00),
  (3, 103, 'failed', 450000000.00);

INSERT IGNORE INTO payments (transaction_id, user_name, email, amount, status, payment_method)
VALUES
  ('TRX-001', 'Rini Santoso', 'rini.santoso@example.com', 1250000000.00, 'paid', 'transfer bank'),
  ('TRX-002', 'Asep Nugroho', 'asep.nugroho@example.com', 860000000.00, 'pending', 'e-wallet'),
  ('TRX-003', 'Dewi Maharani', 'dewi.maharani@example.com', 450000000.00, 'failed', 'credit card');
