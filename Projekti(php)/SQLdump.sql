CREATE DATABASE IF NOT EXISTS rentacar_luxury
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE rentacar_luxury;

CREATE TABLE IF NOT EXISTS users (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  emri VARCHAR(100) NOT NULL,
  mbiemri VARCHAR(100) NOT NULL,
  email VARCHAR(255) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  telefoni VARCHAR(30),
  qyteti VARCHAR(100),
  ditelindja DATE NULL,
  patente_path VARCHAR(255) NULL,
  license_photo VARCHAR(255) NULL,
  role VARCHAR(50) NOT NULL DEFAULT 'user',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS veturat (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  marka VARCHAR(100) NOT NULL,
  modeli VARCHAR(150) NOT NULL,
  kategoria VARCHAR(50) NOT NULL,
  fuqia VARCHAR(100) NOT NULL,
  karburanti VARCHAR(100) NOT NULL,
  cmimi_ditor DECIMAL(10,2) NOT NULL,
  modeli_viti VARCHAR(20) NOT NULL,
  foto_kryesore VARCHAR(255) NULL,
  disponueshme TINYINT(1) NOT NULL DEFAULT 1,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS rezervimet (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  user_id INT UNSIGNED NOT NULL,
  vetura_id INT UNSIGNED NOT NULL,
  lokacioni_pranimit VARCHAR(150) NOT NULL,
  lokacioni_dorezimit VARCHAR(150) NOT NULL,
  data_pranimit DATETIME NOT NULL,
  data_dorezimit DATETIME NOT NULL,
  ditet INT UNSIGNED NOT NULL,
  cmimi_total DECIMAL(10,2) NOT NULL,
  statusi VARCHAR(50) NOT NULL DEFAULT 'pending',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  INDEX idx_rezervime_vetura_dates (vetura_id, data_pranimit, data_dorezimit),
  CONSTRAINT fk_rezervime_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  CONSTRAINT fk_rezervime_vetura FOREIGN KEY (vetura_id) REFERENCES veturat(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `kontakti` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED NOT NULL,
  `emri` VARCHAR(150) NOT NULL,
  `mbiemri` VARCHAR(150) NOT NULL,
  `email` VARCHAR(255) NOT NULL,
  `telefoni` VARCHAR(30),
  `message` TEXT NOT NULL,
  `ip_address` VARCHAR(45),
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  INDEX `idx_kontakti_user_id` (`user_id`),
  CONSTRAINT `fk_kontakti_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ;
CREATE TABLE IF NOT EXISTS login_logs (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  user_id INT UNSIGNED NULL,
  email VARCHAR(255) NOT NULL,
  success TINYINT(1) NOT NULL DEFAULT 0,
  ip_address VARCHAR(45),
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  INDEX idx_login_logs_email (email),
  CONSTRAINT fk_login_logs_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS remember_tokens (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  user_id INT UNSIGNED NOT NULL,
  selector VARCHAR(32) NOT NULL UNIQUE,
  validator_hash VARCHAR(64) NOT NULL,
  expires_at DATETIME NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  INDEX idx_remember_tokens_user (user_id),
  CONSTRAINT fk_remember_tokens_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO users (emri, mbiemri, email, password_hash, telefoni, qyteti, role)
VALUES
('Admin', 'Luxury', 'admin@gmail.com', '$2y$10$EzLbwPrwrOQM.2P39sGY2O4iTQ1TmIIhEk1C3auNQnN3/EWi/ttLu', '+38344123456', 'Prishtina', 'admin'),
('User', 'Test', 'user@gmail.com', '$2y$10$EzLbwPrwrOQM.2P39sGY2O4iTQ1TmIIhEk1C3auNQnN3/EWi/ttLu', '+38344987654', 'Prishtina', 'user')
ON DUPLICATE KEY UPDATE email = VALUES(email);

INSERT INTO veturat
(id, marka, modeli, kategoria, fuqia, karburanti, cmimi_ditor, modeli_viti, foto_kryesore, disponueshme)
VALUES
(1, 'Porsche', 'Cayenne Coupé S E-Hybrid', 'LUXURY', '382 kW (519 hp)', 'Hibrid', 249, '01/2024', 'Photos/PORSCHE.png', 1),
(2, 'Audi', 'S8 4.0 TFSI', 'LUXURY', '420 kW (571 hp)', 'Benzin', 249, '02/2022', 'Photos/S8.png', 1),
(3, 'BMW', 'M760e xDrive', 'LUXURY', '280 kW (381 hp)', 'Hibrid', 249, '05/2024', 'Photos/BMW.png', 1),
(4, 'Mercedes-Benz', 'S 63 AMG E Performance BRABUS B930', 'LUXURY', '684 kW (930 hp)', 'Hibrid', 249, '03/2024', 'Photos/S63 BRABUS.png', 1),
(5, 'Mercedes-Benz', 'G 63 AMG Night Package', 'LUXURY', '430 kW (585 hp)', 'Benzin', 249, '09/2023', 'Photos/G63 NIGHT.png', 1),
(6, 'Mercedes-Benz', 'AMG GT 63 S E Performance (Premium)', 'PREMIUM-LUXURY', '620 kW (843 hp)', 'Hibrid', 399, '06/2022', 'Photos/GT63 SE PREMI.png', 1),
(7, 'Mercedes-Benz', 'AMG GT 63 S E Performance (F1 Edition)', 'PREMIUM-LUXURY', '620 kW (843 hp)', 'Hibrid', 399, '09/2023', 'Photos/GT63 SE F1.png', 1),
(8, 'Audi', 'RS6 Avant Performance', 'PREMIUM-LUXURY', '463 kW (630 hp)', 'Benzin', 399, '11/2023', 'Photos/RS6 GREY.png', 1),
(9, 'Audi', 'RS6 Avant BTM Turbo', 'PREMIUM-LUXURY', '618 kW (840 hp)', 'Benzin', 399, '01/2020', 'Photos/RS6 MATT.jpg', 1),
(10, 'Rolls-Royce', 'Ghost Black Badge', 'ULTRA-LUXURY', '450 kW (612 hp)', 'Benzin', 1499, '01/2024', 'Photos/RR GHOST.png', 1),
(11, 'Lamborghini', 'Revuelto Mansory', 'ULTRA-LUXURY', '747 kW (1,016 hp)', 'Hibrid (benzin/elektrik)', 1499, '12/2024', 'Photos/LAMBO.png', 1),
(12, 'Ferrari', 'SF90 Stradale Novitec', 'ULTRA-LUXURY', '816 kW (1,109 hp)', 'Hibrid (benzin/elektrik)', 1499, '04/2022', 'Photos/FERRARI.png', 1)
ON DUPLICATE KEY UPDATE
  marka = VALUES(marka),
  modeli = VALUES(modeli),
  kategoria = VALUES(kategoria),
  fuqia = VALUES(fuqia),
  karburanti = VALUES(karburanti),
  cmimi_ditor = VALUES(cmimi_ditor),
  modeli_viti = VALUES(modeli_viti),
  foto_kryesore = VALUES(foto_kryesore),
  disponueshme = VALUES(disponueshme);
