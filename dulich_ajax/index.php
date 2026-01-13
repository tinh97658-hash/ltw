<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ứng dụng Quản lý Tour du lịch</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="index-page">
    <div class="container">
        <h1>🌴 ỨNG DỤNG QUẢN LÝ TOUR DU LỊCH</h1>
        <div class="subtitle">Dùng HTML, jQuery, PHP thiết kế và viết code xử lý</div>
        
        <!-- ============================================
             THÔNG TIN CƠ SỞ DỮ LIỆU
             ============================================ -->
        <div class="db-info">
            <h3>📚 Lược đồ CSDL quan hệ:</h3>
            <ul>
                <li><strong>TOUR</strong>(MaTour, TenTour, NgayKhoiHanh, SoNgay, SoDem, Gia) - Thông tin Tour du lịch</li>
                <li><strong>TINHTP</strong>(MaTTP, TenTTP) - Thông tin Tỉnh/Thành phố</li>
                <li><strong>DIEMDL</strong>(MaDDL, TenDDL, MaTTP, Dactrung) - Điểm du lịch</li>
                <li><strong>CHITIET</strong>(MaTour, MaDDL, Ngay, Dem) - Chi tiết Tour và Điểm du lịch</li>
            </ul>
            
            <h3 style="margin-top: 20px;">⚙️ Hướng dẫn cài đặt:</h3>
            <ol style="padding-left: 30px; margin: 10px 0;">
                <li>Mở phpMyAdmin: <code>http://localhost/phpmyadmin</code></li>
                <li>Tạo database: <code>quanlydulich</code></li>
                <li>Import file <code>database.sql</code></li>
            </ol>
        </div>
        
        <!-- ============================================
             MENU ĐIỀU HƯỚNG
             ============================================ -->
        <div class="menu">
            <div class="menu-item">
                <a href="page_a_themtour.php">
                    🎫 Câu a: Trang thêm Tour du lịch
                    <div class="description">(1.5 điểm) - Thêm thông tin Tour</div>
                </a>
            </div>

            <div class="menu-item">
                <a href="page_b_themdiemdl.php">
                    📍 Câu b: Trang thêm điểm du lịch
                    <div class="description">(2.5 điểm) - Thêm điểm du lịch với dropdown thành phố</div>
                </a>
            </div>

            <div class="menu-item">
                <a href="page_cd_lietke.php">
                    📋 Câu c+d: Liệt kê điểm du lịch
                    <div class="description">(4.5 điểm) - View/Delete/Update với Ajax</div>
                </a>
            </div>

            <div class="menu-item">
                <a href="page_e_timtour.php">
                    🔍 Câu e: Tìm Tour theo số điểm du lịch
                    <div class="description">(1.5 điểm) - Ajax với phím Tab</div>
                </a>
            </div>
        </div>

        <!-- ============================================
             THÔNG TIN KỸ THUẬT
             ============================================ -->
        <div style="margin-top: 40px; padding: 20px; background-color: #f8f9fa; border-radius: 8px; text-align: center;">
            <h4 style="margin-top: 0;">📌 Thông tin kỹ thuật</h4>
            <p style="margin: 5px 0;">Công nghệ: <strong>HTML, CSS, JavaScript, jQuery, PHP, MySQL</strong></p>
            <p style="margin: 5px 0;">Database: <strong>quanlydulich</strong></p>
            <p style="margin: 5px 0;">Kỹ thuật: <strong>Ajax cho câu c, d, e</strong></p>
        </div>
    </div>
</body>
</html>
