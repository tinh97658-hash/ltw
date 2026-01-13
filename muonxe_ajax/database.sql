-- ============================================
-- SCRIPT TẠO CSDL QUẢN LÝ GARA BẢO DƯỠNG XE
-- ============================================

CREATE DATABASE IF NOT EXISTS quanlygaraxe CHARACTER SET utf8 COLLATE utf8_unicode_ci;
USE quanlygaraxe;

-- ============================================
-- BẢNG KHACHHANG (Khách hàng)
-- ============================================
CREATE TABLE IF NOT EXISTS KHACHHANG (
    MAKH VARCHAR(50) PRIMARY KEY,
    HOTENKH VARCHAR(255) NOT NULL,
    DIACHI VARCHAR(255),
    DIENTHOAI VARCHAR(20)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- ============================================
-- BẢNG XE (Xe của khách hàng)
-- ============================================
CREATE TABLE IF NOT EXISTS XE (
    SOXE VARCHAR(50) PRIMARY KEY,
    HANGXE VARCHAR(100),
    NAMSX INT,
    MAKH VARCHAR(50),
    FOREIGN KEY (MAKH) REFERENCES KHACHHANG(MAKH)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- ============================================
-- BẢNG CONGVIEC (Công việc bảo dưỡng)
-- ============================================
CREATE TABLE IF NOT EXISTS CONGVIEC (
    MACV VARCHAR(50) PRIMARY KEY,
    TENCV VARCHAR(255) NOT NULL,
    DONGIA DECIMAL(15,2)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- ============================================
-- BẢNG BAODLUONG (Bảo dưỡng xe)
-- ============================================
CREATE TABLE IF NOT EXISTS BAODLUONG (
    MABD VARCHAR(50) PRIMARY KEY,
    NGAYNHAN DATE,
    NGAYTRA DATE,
    SOKM INT,
    NOIDUNG TEXT,
    SOXE VARCHAR(50),
    THANHTIEN DECIMAL(15,2),
    FOREIGN KEY (SOXE) REFERENCES XE(SOXE)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- ============================================
-- BẢNG CT_BD (Chi tiết bảo dưỡng)
-- ============================================
CREATE TABLE IF NOT EXISTS CT_BD (
    MABD VARCHAR(50),
    MACV VARCHAR(50),
    PRIMARY KEY (MABD, MACV),
    FOREIGN KEY (MABD) REFERENCES BAODLUONG(MABD),
    FOREIGN KEY (MACV) REFERENCES CONGVIEC(MACV)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- ============================================
-- DỮ LIỆU MẪU - KHACHHANG
-- ============================================
INSERT INTO KHACHHANG (MAKH, HOTENKH, DIACHI, DIENTHOAI) VALUES
('KH01', 'Trần Anh Hùng', 'ABC', '0901234567'),
('KH02', 'Mai Anh Đào', 'XYZ', '0912345678'),
('KH03', 'Nguyễn Văn A', '123 Lê Lợi', '0923456789');

-- ============================================
-- DỮ LIỆU MẪU - XE
-- ============================================
INSERT INTO XE (SOXE, HANGXE, NAMSX, MAKH) VALUES
('51H-XXX.XX', 'Toyota', 2020, 'KH01'),
('60A-XXX.XX', 'BMW', 2019, 'KH02'),
('59B-XXX.XX', 'Audi', 2021, 'KH03');

-- ============================================
-- DỮ LIỆU MẪU - CONGVIEC
-- ============================================
INSERT INTO CONGVIEC (MACV, TENCV, DONGIA) VALUES
('CV01', 'Thay nhớt', 200000),
('CV02', 'Thay thắng', 200000),
('CV03', 'Kiểm tra vô', 100000),
('CV04', 'Bảo dưỡng định kỳ', 500000);

-- ============================================
-- DỮ LIỆU MẪU - BAODLUONG
-- ============================================
INSERT INTO BAODLUONG (MABD, NGAYNHAN, NGAYTRA, SOKM, NOIDUNG, SOXE, THANHTIEN) VALUES
('BD01', '2021-01-06', '2021-01-08', 20000, 'Bảo dưỡng 20000', '51H-XXX.XX', 500000),
('BD02', '2021-02-10', NULL, NULL, NULL, '60A-XXX.XX', NULL),
('BD03', '2021-03-15', '2021-03-16', 15000, 'Bảo dưỡng 15000', '51H-XXX.XX', 300000);

-- ============================================
-- DỮ LIỆU MẪU - CT_BD
-- ============================================
INSERT INTO CT_BD (MABD, MACV) VALUES
('BD01', 'CV01'),
('BD01', 'CV02'),
('BD01', 'CV03'),
('BD02', 'CV01'),
('BD03', 'CV01');
