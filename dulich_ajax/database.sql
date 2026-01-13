-- =====================================================
-- DATABASE: QUẢN LÝ TOUR DU LỊCH
-- =====================================================

CREATE DATABASE IF NOT EXISTS quanlydulich;
USE quanlydulich;

-- =====================================================
-- BẢNG: TINHTP - Thành phố/Tỉnh
-- =====================================================
CREATE TABLE TINHTP (
    MaTTP VARCHAR(10) PRIMARY KEY,
    TenTTP VARCHAR(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- BẢNG: TOUR - Thông tin Tour du lịch
-- =====================================================
CREATE TABLE TOUR (
    MaTour VARCHAR(10) PRIMARY KEY,
    TenTour VARCHAR(200) NOT NULL,
    NgayKhoiHanh DATE NOT NULL,
    SoNgay INT NOT NULL,
    SoDem INT NOT NULL,
    Gia DECIMAL(15,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- BẢNG: DIEMDL - Điểm du lịch
-- =====================================================
CREATE TABLE DIEMDL (
    MaDDL VARCHAR(10) PRIMARY KEY,
    TenDDL VARCHAR(200) NOT NULL,
    MaTTP VARCHAR(10) NOT NULL,
    Dactrung TEXT,
    FOREIGN KEY (MaTTP) REFERENCES TINHTP(MaTTP) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- BẢNG: CHITIET - Chi tiết Tour và Điểm du lịch
-- =====================================================
CREATE TABLE CHITIET (
    MaTour VARCHAR(10),
    MaDDL VARCHAR(10),
    Ngay INT,
    Dem INT,
    PRIMARY KEY (MaTour, MaDDL),
    FOREIGN KEY (MaTour) REFERENCES TOUR(MaTour) ON DELETE CASCADE,
    FOREIGN KEY (MaDDL) REFERENCES DIEMDL(MaDDL) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- DỮ LIỆU MẪU
-- =====================================================

-- Thêm Thành phố/Tỉnh
INSERT INTO TINHTP (MaTTP, TenTTP) VALUES
('TP01', 'Đà Nẵng'),
('TP02', 'Hà Nội'),
('TP03', 'TP. Hồ Chí Minh'),
('TP04', 'Nha Trang'),
('TP05', 'Phú Quốc');

-- Thêm Tour du lịch
INSERT INTO TOUR (MaTour, TenTour, NgayKhoiHanh, SoNgay, SoDem, Gia) VALUES
('M01', 'Cẩm trai', '2021-12-02', 3, 2, 3000000.00),
('M02', 'Du lịch bể', '2021-12-15', 4, 3, 4500000.00),
('M03', 'Tour Hà Nội', '2022-01-10', 2, 1, 2000000.00);

-- Thêm Điểm du lịch
INSERT INTO DIEMDL (MaDDL, TenDDL, MaTTP, Dactrung) VALUES
('DDL01', 'Núi bà', 'TP01', 'Leo núi'),
('DDL02', 'Chợ Hàn', 'TP01', 'Mua sắm'),
('DDL03', 'Bãi biển Mỹ Khê', 'TP01', 'Tắm biển, Chụp ảnh'),
('DDL04', 'Hồ Gươm', 'TP02', 'Tham quan'),
('DDL05', 'Chùa Một Cột', 'TP02', 'Tham quan');

-- Thêm Chi tiết Tour - Điểm du lịch
INSERT INTO CHITIET (MaTour, MaDDL, Ngay, Dem) VALUES
('M01', 'DDL01', 1, 1),
('M01', 'DDL02', 2, 1),
('M01', 'DDL03', 3, 0),
('M02', 'DDL01', 1, 1),
('M02', 'DDL02', 2, 1),
('M02', 'DDL03', 3, 1),
('M02', 'DDL04', 4, 0),
('M03', 'DDL04', 1, 1),
('M03', 'DDL05', 2, 0);
