CREATE DATABASE IF NOT EXISTS `db_kripto_xor`;
USE `db_kripto_xor`;

DROP TABLE IF EXISTS `vault_credentials`;
CREATE TABLE `vault_credentials` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `service_name` varchar(100) NOT NULL,
  `category` enum('Server / VPS','Aplikasi Web','Perbankan / Finansial','API Key / Token') NOT NULL DEFAULT 'Aplikasi Web',
  `username_email` varchar(100) NOT NULL,
  `secret_data` text NOT NULL,
  `notes` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `vault_credentials` (`id`, `service_name`, `category`, `username_email`, `secret_data`, `notes`, `created_at`) VALUES
(1, 'Server AWS EC2 Production', 'Server / VPS', 'ubuntu@13.250.45.10', 'BiEGHwN7Fx1xXV9GdwEyVl5EeVNY', 'Server utama aplikasi production', NOW()),
(2, 'Akun GitHub Developer', 'Aplikasi Web', 'jhonrihot', 'MQkFMzVyHUARUFteZidZLyAZBRNLGgYIBUAlChEKTXk=', 'Personal access token repository', NOW()),
(3, 'M-Banking BCA Bisnis', 'Perbankan / Finansial', 'JH0NR1H0T01', 'Big7VlRzXUsaAwASSnYxFB8HcUU/SlxRXEU/ABlPJy4GDFFXAQ==', 'Akses transaksi keuangan', NOW()),
(4, 'API Key Payment Gateway', 'API Key / Token', 'midtrans-server-key', 'BSNYIR0vSApGQEZXRHs1GidHJVxAEQoBBQJg', 'Kunci API pembayaran transaksi web', NOW());
