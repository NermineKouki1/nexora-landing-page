CREATE DATABASE IF NOT EXISTS nexora_db
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE nexora_db;

CREATE TABLE IF NOT EXISTS messages (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL,
  telephone VARCHAR(20) NULL,
  sujet VARCHAR(100) NOT NULL,
  message TEXT NOT NULL,
  ip_address VARCHAR(45) NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS button_clicks (
  id INT AUTO_INCREMENT PRIMARY KEY,
  button_name VARCHAR(100) UNIQUE NOT NULL,
  click_count INT UNSIGNED NOT NULL DEFAULT 0,
  last_clicked_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO button_clicks (button_name, click_count) VALUES
  ('Démarrer un projet', 0),
  ('Découvrir nos services', 0),
  ('Réserver mon audit', 0),
  ('Envoyer le message', 0)
ON DUPLICATE KEY UPDATE button_name = VALUES(button_name);
