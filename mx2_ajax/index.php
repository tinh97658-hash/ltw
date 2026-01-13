<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ứng dụng Quản lý Thuê xe tư lái</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="index-page">
    <div class="container">
        <h1>🚗 ỨNG DỤNG QUẢN LÝ THUÊ XE TƯ LÁI</h1>
        <div class="subtitle">Dùng HTML, jQuery, PHP thiết kế và viết code xử lý</div>
        
        <!-- ============================================
             THÔNG TIN CƠ SỞ DỮ LIỆU
             ============================================ -->
        <div class="db-info">
            <h3>📚 Lược đồ CSDL quan hệ:</h3>
            <ul>
                <li><strong>KHACHHANG</strong>(MAKH, TENKH, SDT, DIACHI) - Thông tin khách hàng</li>
                <li><strong>XE</strong>(SOXE, TENXE, HANGXE, SOCHO, NAMSX, DGTHUE, TINHTRANG) - Thông tin xe</li>
                <li><strong>THUE</strong>(MAT, MAKH, SOXE, NGAYTHUE, NGAYTRA, GIATHUE) - Thông tin thuê xe</li>
            </ul>
            
            <h3 style="margin-top: 20px;">⚙️ Hướng dẫn cài đặt:</h3>
            <ol style="padding-left: 30px; margin: 10px 0;">
                <li>Mở phpMyAdmin: <code>http://localhost/phpmyadmin</code></li>
                <li>Tạo database: <code>quanlythuexe</code></li>
                <li>Import file <code>database.sql</code></li>
            </ol>
        </div>
        
        <!-- ============================================
             MENU ĐIỀU HƯỚNG
             ============================================ -->
        <div class="menu">
            <div class="menu-item">
                <a href="page1_themxe.php">
                    🚙 Trang 1: Thêm thông tin xe
                    <div class="description">(1.0 điểm) - G2.1, G2.2, G3.1, G3.2</div>
                </a>
            </div>

            <div class="menu-item">
                <a href="page2_traxe.php">
                    🔄 Trang 2: Trả xe
                    <div class="description">(2.0 điểm) - G2.1, G2.2, G3.1, G3.2</div>
                </a>
            </div>

            <div class="menu-item">
                <a href="page3_thuexe.php">
                    📝 Trang 3: Thuê xe (Ajax)
                    <div class="description">(4.0 điểm) - G2.1, G2.2, G3.1, G3.2</div>
                </a>
            </div>

            <div class="menu-item">
                <a href="page4_lietke.php">
                    📋 Trang 4: Liệt kê thuê xe (Ajax)
                    <div class="description">(1.5 điểm) - G2.1, G2.2, G3.1, G3.2</div>
                </a>
            </div>

            <div class="menu-item">
                <a href="page5_thongtin.php">
                    📊 Trang 5: Thông tin xe đã trả (Ajax)
                    <div class="description">(1.5 điểm) - G2.1, G2.2, G3.1, G3.2</div>
                </a>
            </div>
        </div>

        <!-- ============================================
             THÔNG TIN KỸ THUẬT
             ============================================ -->
        <div style="margin-top: 40px; padding: 20px; background-color: #f8f9fa; border-radius: 8px; text-align: center;">
            <h4 style="margin-top: 0;">📌 Thông tin kỹ thuật</h4>
            <p style="margin: 5px 0;">Công nghệ: <strong>HTML, CSS, JavaScript, jQuery, PHP, MySQL</strong></p>
            <p style="margin: 5px 0;">Database: <strong>quanlythuexe</strong></p>
            <p style="margin: 5px 0;">Kỹ thuật: <strong>Ajax cho trang 3, 4, 5</strong></p>
        </div>
    </div>
</body>
</html>
