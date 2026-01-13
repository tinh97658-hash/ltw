-- =====================================================
-- DATABASE: QUẢN LÝ THUÊ XE TƯ LẠI
-- =====================================================

CREATE DATABASE IF NOT EXISTS quanlythuexe;
USE quanlythuexe;

-- =====================================================
-- BẢNG: KHACHHANG - Khách hàng
-- =====================================================
CREATE TABLE KHACHHANG (
    MAKH VARCHAR(10) PRIMARY KEY,
    TENKH VARCHAR(100) NOT NULL,
    SDT VARCHAR(15),
    DIACHI TEXT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- BẢNG: XE - Thông tin xe
-- =====================================================
CREATE TABLE XE (
    SOXE VARCHAR(20) PRIMARY KEY,
    TENXE VARCHAR(100) NOT NULL,
    HANGXE VARCHAR(50) NOT NULL,
    SOCHO INT NOT NULL,
    NAMSX INT NOT NULL,
    DGTHUE DECIMAL(15,2) NOT NULL,
    TINHTRANG TINYINT DEFAULT 0 COMMENT '0: chưa thuê, 1: đang thuê'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- BẢNG: THUE - Thông tin thuê xe
-- =====================================================
CREATE TABLE THUE (
    MAT INT AUTO_INCREMENT PRIMARY KEY,
    MAKH VARCHAR(10) NOT NULL,
    SOXE VARCHAR(20) NOT NULL,
    NGAYTHUE DATE NOT NULL,
    NGAYTRA DATE,
    GIATHUE DECIMAL(15,2),
    FOREIGN KEY (MAKH) REFERENCES KHACHHANG(MAKH) ON DELETE CASCADE,
    FOREIGN KEY (SOXE) REFERENCES XE(SOXE) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- DỮ LIỆU MẪU
-- =====================================================

-- Thêm Khách hàng
INSERT INTO KHACHHANG (MAKH, TENKH, SDT, DIACHI) VALUES
('KH01', 'Nguyễn Anh X', '0901234567', 'Đà Nẵng'),
('KH02', 'Mai Anh Đào', '0912345678', 'Hà Nội'),
('KH03', 'Trần Văn A', '0923456789', 'TP. HCM');

-- Thêm Xe (một số xe chưa thuê, một số đang thuê)
INSERT INTO XE (SOXE, TENXE, HANGXE, SOCHO, NAMSX, DGTHUE, TINHTRANG) VALUES
('51E-xxx.xx', 'Forester', 'Subaru', 5, 2022, 1000000.00, 1),
('51A-xxx.xx', 'Vios', 'Toyota', 5, 2021, 900000.00, 1),
('51B-xxx.xx', 'CRV', 'Honda', 7, 2021, 1100000.00, 0),
('51B-xxx.xx', 'Seltos', 'KIA', 7, 2020, 800000.00, 0),
('60A-xxx.xx', 'Fortuner', 'Toyota', 7, 2022, 1500000.00, 0),
('59B-xxx.xx', 'Corester', 'Subaru', 5, 2023, 2000000.00, 0);

-- Thêm dữ liệu thuê xe (một số đã trả, một số chưa trả)
INSERT INTO THUE (MAT, MAKH, SOXE, NGAYTHUE, NGAYTRA, GIATHUE) VALUES
(1, 'KH01', '51E-xxx.xx', '2023-12-15', NULL, NULL),
(2, 'KH02', '51A-xxx.xx', '2023-12-20', NULL, NULL),
(3, 'KH01', '51B-xxx.xx', '2023-12-01', '2023-12-05', 4400000.00),
(4, 'KH03', '60A-xxx.xx', '2023-11-10', '2023-11-15', 7500000.00);
