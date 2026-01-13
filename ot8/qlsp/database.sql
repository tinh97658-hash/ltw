-- Tao database
CREATE DATABASE IF NOT EXISTS qlsp;
USE qlsp;

-- Tao bang LoaiSanPham
CREATE TABLE IF NOT EXISTS LoaiSanPham (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ten_loai VARCHAR(255) NOT NULL,
    mo_ta TEXT
);

-- Tao bang SanPham
CREATE TABLE IF NOT EXISTS SanPham (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ten_sp VARCHAR(255) NOT NULL,
    gia DECIMAL(15,2),
    so_luong INT DEFAULT 0,
    loai_id INT,
    FOREIGN KEY (loai_id) REFERENCES LoaiSanPham(id)
);

-- Tao bang user
CREATE TABLE IF NOT EXISTS user (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(50) NOT NULL,
    tendaydu VARCHAR(100),
    quyen INT DEFAULT 1
);

-- Them du lieu mau
INSERT INTO user (username, password, tendaydu, quyen) VALUES
('admin', '123', 'Administrator', 0);

INSERT INTO LoaiSanPham (ten_loai, mo_ta) VALUES
('Dien thoai', 'Cac loai dien thoai di dong'),
('Laptop', 'May tinh xach tay'),
('Phu kien', 'Phu kien dien tu');

INSERT INTO SanPham (ten_sp, gia, so_luong, loai_id) VALUES
('iPhone 15', 25000000, 50, 1),
('Samsung Galaxy S24', 22000000, 30, 1),
('MacBook Pro', 45000000, 20, 2),
('Dell XPS 15', 35000000, 15, 2),
('AirPods Pro', 5000000, 100, 3);
