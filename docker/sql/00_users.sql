SET NAMES utf8mb4;

-- Passwords are stored as password_hash() hashes; test accounts are listed in README.md
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'user'
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_slovak_ci;

INSERT INTO users (username, password, role) VALUES
    ('adm', '$2y$10$cRg0Y6Wuh64bA6zV3bA4d.ZYNlF4Yx.crc2BBtKz/rRgllpufB37u', 'admin'),
    ('usr', '$2y$10$Zv4A0C6muTaiJ5eCiO8tveKKPZ4pt4QIklBwb4MIJ9MJ4eWJgAn6e', 'user');
