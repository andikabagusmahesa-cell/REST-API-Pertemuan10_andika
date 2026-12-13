CREATE DATABASE IF NOT EXISTS perpustakaan_api
CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE perpustakaan_api;

CREATE TABLE IF NOT EXISTS buku (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(150) NOT NULL,
    penulis VARCHAR(100) NOT NULL,
    tahun CHAR(4) NOT NULL
);

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

CREATE TABLE IF NOT EXISTS api_tokens (
    id INT AUTO_INCREMENT PRIMARY KEY,
    token VARCHAR(64) NOT NULL UNIQUE,
    user_id INT NOT NULL,
    expired_at DATETIME NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

INSERT INTO buku (judul, penulis, tahun) VALUES
('Laskar Pelangi', 'Andrea Hirata', '2005'),
('Bumi', 'Tere Liye', '2014'),
('Negeri 5 Menara', 'Ahmad Fuadi', '2009'),
('Filosofi Teras', 'Henry Manampiring', '2018'),
('Pulang', 'Tere Liye', '2015');

-- Password akun demo: admin123
INSERT INTO users (username, password) VALUES
('admin', '$2y$12$Y5D8E4fVRwvk3hUBlocxlurBRLZXBjP6d1g6DfWLLvqyNlTbM7pG.');
