CREATE DATABASE IF NOT EXISTS loyalty_system CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE loyalty_system;

CREATE TABLE admins (
 id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(120) NOT NULL,
 email VARCHAR(190) NOT NULL UNIQUE,
 password_hash VARCHAR(255) NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE customers (
 id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(120) NOT NULL,
 email VARCHAR(190) NOT NULL UNIQUE,
 password_hash VARCHAR(255) NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE products (
 id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(160) NOT NULL,
 description TEXT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE wallets (
 customer_id INT PRIMARY KEY,
 balance INT NOT NULL DEFAULT 0,
 updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 CONSTRAINT fk_wallet_customer FOREIGN KEY(customer_id) REFERENCES customers(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE qr_codes (
 id BIGINT AUTO_INCREMENT PRIMARY KEY,
 product_id INT NOT NULL,
 token_hash CHAR(64) NOT NULL UNIQUE,
 status ENUM('unused','used') NOT NULL DEFAULT 'unused',
 claimed_by INT NULL,
 claimed_at DATETIME NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_qr_product FOREIGN KEY(product_id) REFERENCES products(id),
 CONSTRAINT fk_qr_customer FOREIGN KEY(claimed_by) REFERENCES customers(id),
 INDEX idx_qr_status(status)
) ENGINE=InnoDB;

CREATE TABLE coin_transactions (
 id BIGINT AUTO_INCREMENT PRIMARY KEY,
 customer_id INT NOT NULL,
 qr_code_id BIGINT NULL,
 type ENUM('credit','debit','adjustment') NOT NULL,
 amount INT NOT NULL,
 note VARCHAR(255) NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_tx_customer FOREIGN KEY(customer_id) REFERENCES customers(id),
 CONSTRAINT fk_tx_qr FOREIGN KEY(qr_code_id) REFERENCES qr_codes(id)
) ENGINE=InnoDB;

CREATE TABLE rewards (
 id INT AUTO_INCREMENT PRIMARY KEY,
 title VARCHAR(160) NOT NULL,
 description TEXT NULL,
 coin_cost INT NOT NULL,
 active TINYINT(1) NOT NULL DEFAULT 1,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE redemptions (
 id BIGINT AUTO_INCREMENT PRIMARY KEY,
 customer_id INT NOT NULL,
 reward_id INT NOT NULL,
 voucher_code VARCHAR(40) NOT NULL UNIQUE,
 coins_spent INT NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_red_customer FOREIGN KEY(customer_id) REFERENCES customers(id),
 CONSTRAINT fk_red_reward FOREIGN KEY(reward_id) REFERENCES rewards(id)
) ENGINE=InnoDB;

CREATE TABLE fraud_logs (
 id BIGINT AUTO_INCREMENT PRIMARY KEY,
 customer_id INT NULL,
 qr_code_id BIGINT NULL,
 attempted_hash CHAR(64) NOT NULL,
 reason VARCHAR(120) NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_fraud_customer FOREIGN KEY(customer_id) REFERENCES customers(id),
 CONSTRAINT fk_fraud_qr FOREIGN KEY(qr_code_id) REFERENCES qr_codes(id)
) ENGINE=InnoDB;

CREATE TABLE settings (
 id TINYINT PRIMARY KEY,
 min_coins INT NOT NULL DEFAULT 5,
 max_coins INT NOT NULL DEFAULT 20
) ENGINE=InnoDB;
INSERT INTO settings(id,min_coins,max_coins) VALUES(1,5,20);

-- Demo admin: admin@example.com / password
-- Hash below is password_hash('password', PASSWORD_DEFAULT) generated for PHP bcrypt.
INSERT INTO admins(name,email,password_hash) VALUES
('Factory Admin','admin@example.com','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');
