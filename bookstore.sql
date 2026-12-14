CREATE DATABASE IF NOT EXISTS bookstore CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE bookstore;

CREATE TABLE IF NOT EXISTS books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    author VARCHAR(150) NOT NULL,
    price DECIMAL(10, 2) NOT NULL
);

INSERT INTO books (title, author, price) VALUES
('Lap trinh PHP can ban', 'Nguyen Van A', 120000),
('Phat trien phan mem nguon mo', 'Tran Thi B', 150000),
('Thuc hanh Docker & CI/CD', 'Le Van C', 200000);
