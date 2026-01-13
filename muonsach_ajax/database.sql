-- ============================================
-- SCRIPT TẠO CSDL QUẢN LÝ THƯ VIỆN
-- ============================================

-- Tạo database
CREATE DATABASE IF NOT EXISTS quanlythuvien CHARACTER SET utf8 COLLATE utf8_unicode_ci;
USE quanlythuvien;

-- ============================================
-- BẢNG DOCGIA (Độc giả)
-- ============================================
-- MADOCGIA: Mã độc giả (khóa chính)
-- TENDOCGIA: Tên độc giả
-- SODIENTHOAI: Số điện thoại
CREATE TABLE IF NOT EXISTS DOCGIA (
    MADOCGIA VARCHAR(50) PRIMARY KEY,
    TENDOCGIA VARCHAR(255) NOT NULL,
    SODIENTHOAI VARCHAR(20)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- ============================================
-- BẢNG SACH (Sách)
-- ============================================
-- MASACH: Mã sách (khóa chính)
-- TUADE: Tựa đề sách
-- GIA: Giá sách (số thực)
-- NAMXB: Năm xuất bản (số nguyên)
-- TRANGTHAI: Trạng thái (0 = chưa mượn, 1 = đã được mượn)
CREATE TABLE IF NOT EXISTS SACH (
    MASACH VARCHAR(50) PRIMARY KEY,
    TUADE VARCHAR(255) NOT NULL,
    GIA DECIMAL(15,2),
    NAMXB INT,
    TRANGTHAI TINYINT(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- ============================================
-- BẢNG MUONSACH (Quan hệ mượn sách)
-- ============================================
-- MADOCGIA: Mã độc giả (khóa ngoại)
-- MASACH: Mã sách (khóa ngoại)
-- NGAYMUON: Ngày mượn
-- NGAYTRA: Ngày dự kiến trả
CREATE TABLE IF NOT EXISTS MUONSACH (
    MADOCGIA VARCHAR(50),
    MASACH VARCHAR(50),
    NGAYMUON DATE,
    NGAYTRA DATE,
    PRIMARY KEY (MADOCGIA, MASACH),
    FOREIGN KEY (MADOCGIA) REFERENCES DOCGIA(MADOCGIA),
    FOREIGN KEY (MASACH) REFERENCES SACH(MASACH)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- ============================================
-- DỮ LIỆU MẪU - DOCGIA
-- ============================================
INSERT INTO DOCGIA (MADOCGIA, TENDOCGIA, SODIENTHOAI) VALUES
('MS_001', 'Nguyễn Nam', '0901234567'),
('MS_003', 'Trần Tùng', '0912345678'),
('MS_007', 'Nguyễn Văn Tùng', '0923456789'),
('MS_010', 'Phạm Tú', '0934567890'),
('DG_001', 'Nguyễn Văn Thắng', '0945678901'),
('DG_002', 'Trần Thu Trang', '0956789012');

-- ============================================
-- DỮ LIỆU MẪU - SACH
-- ============================================
INSERT INTO SACH (MASACH, TUADE, GIA, NAMXB, TRANGTHAI) VALUES
('MS_001', 'Lập trình Web', 35000, 2018, 1),
('MS_003', 'Cơ sở dữ liệu', 45000, 2019, 1),
('MS_007', 'Thiết kế CSDL', 50000, 2020, 1),
('MS_010', 'Lập trình PHP', 40000, 2021, 1),
('S_001', 'HTML & CSS', 30000, 2020, 0),
('S_002', 'JavaScript', 42000, 2021, 0);

-- ============================================
-- DỮ LIỆU MẪU - MUONSACH
-- ============================================
INSERT INTO MUONSACH (MADOCGIA, MASACH, NGAYMUON, NGAYTRA) VALUES
('MS_001', 'MS_001', '2018-05-22', '2018-06-22'),
('MS_003', 'MS_003', '2018-05-22', '2018-06-22'),
('MS_007', 'MS_007', '2018-05-22', '2018-06-22'),
('MS_010', 'MS_010', '2018-05-22', '2018-06-22'),
('MS_001', 'MS_003', '2018-06-01', '2018-07-01'),
('MS_001', 'MS_007', '2018-06-15', '2018-07-15');
