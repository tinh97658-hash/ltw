-- Tao database
CREATE DATABASE IF NOT EXISTS qlkhachhang;
USE qlkhachhang;

-- Tao bang user
CREATE TABLE IF NOT EXISTS user (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(50) NOT NULL,
    tendaydu VARCHAR(100),
    quyen INT DEFAULT 1
);

-- Tao bang khachhang
CREATE TABLE IF NOT EXISTS khachhang (
    id INT AUTO_INCREMENT PRIMARY KEY,
    hoten VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    sodienthoai VARCHAR(20),
    diachi TEXT,
    ngaysinh DATE,
    gioitinh VARCHAR(10),
    hinhanh VARCHAR(255)
);

-- Them du lieu mau
INSERT INTO user (username, password, tendaydu, quyen) VALUES
('admin', '123', 'Administrator', 0),
('user1', '123', 'Nguoi dung 1', 1);

INSERT INTO khachhang (hoten, email, sodienthoai, diachi, ngaysinh, gioitinh) VALUES
('Nguyen Van A', 'a@gmail.com', '0901234567', 'Ha Noi', '1990-01-15', 'Nam'),
('Tran Thi B', 'b@gmail.com', '0912345678', 'Ho Chi Minh', '1995-05-20', 'Nu'),
('Le Van C', 'c@gmail.com', '0923456789', 'Da Nang', '1988-12-10', 'Nam');
