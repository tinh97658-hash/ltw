<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ứng dụng Quản lý Gara Bảo dưỡng Xe</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="index-page">
    <div class="container">
        <h1>ỨNG DỤNG QUẢN LÝ GARA BẢO DƯỠNG XE</h1>
        <div class="subtitle">Dùng HTML, jQuery, PHP thiết kế và viết code xử lý</div>
        
        <!-- ============================================
             THÔNG TIN CƠ SỞ DỮ LIỆU
             ============================================ -->
        <div class="db-info">
            <h3>🚗 Lược đồ CSDL quan hệ:</h3>
            <ul>
                <li><strong>KHACHHANG</strong>(MAKH, HOTENKH, DIACHI, DIENTHOAI) - Thông tin khách hàng</li>
                <li><strong>XE</strong>(SOXE, HANGXE, NAMSX, MAKH) - Thông tin xe</li>
                <li><strong>BAODLUONG</strong>(MABD, NGAYNHAN, NGAYTRA, SOKM, NOIDUNG, SOXE, THANHTIEN) - Bảo dưỡng xe</li>
                <li><strong>CONGVIEC</strong>(MACV, TENCV, DONGIA) - Công việc bảo dưỡng</li>
                <li><strong>CT_BD</strong>(MABD, MACV) - Lưu trữ những công việc cho mỗi lần bảo dưỡng</li>
            </ul>
            
            <h3 style="margin-top: 20px;">⚠️ Hướng dẫn cài đặt:</h3>
            <ol style="padding-left: 30px; margin: 10px 0;">
                <li>Mở phpMyAdmin: <code>http://localhost/phpmyadmin</code></li>
                <li>Tạo database: <code>quanlygaraxe</code></li>
                <li>Import file <code>database.sql</code></li>
            </ol>
        </div>
        
        <!-- ============================================
             MENU ĐIỀU HƯỚNG
             ============================================ -->
        <div class="menu">
            <div class="menu-item">
                <a href="page1_themkhachhang.php">
                    👤 Câu 1: Trang thêm khách hàng
                    <div class="description">(1.0 điểm) - Thêm thông tin khách hàng</div>
                </a>
            </div>

            <div class="menu-item">
                <a href="page2_themxe.php">
                    🚙 Câu 2: Trang thêm xe của khách hàng
                    <div class="description">(2.0 điểm) - Thêm xe với dropdown khách hàng</div>
                </a>
            </div>

            <div class="menu-item">
                <a href="page3_thembaodung.php">
                    🔧 Câu 3: Trang thêm bảo dưỡng (Ajax)
                    <div class="description">Thêm thông tin bảo dưỡng xe</div>
                </a>
            </div>

            <div class="menu-item">
                <a href="page4_thanhtoan.php">
                    💰 Câu 4: Thanh toán bảo dưỡng (Ajax)
                    <div class="description">(4.0 điểm) - Quản lý công việc và thanh toán</div>
                </a>
            </div>

            <div class="menu-item">
                <a href="page5_lietke.php">
                    📊 Câu 5: Liệt kê xe theo số lần bảo dưỡng
                    <div class="description">(1.0 điểm) - Tìm xe có số lần bảo dưỡng lớn hơn</div>
                </a>
            </div>
        </div>

        <!-- ============================================
             THÔNG TIN KỸ THUẬT
             ============================================ -->
        <div style="margin-top: 40px; padding: 20px; background-color: #f8f9fa; border-radius: 8px; text-align: center;">
            <h4 style="margin-top: 0;">📌 Thông tin kỹ thuật</h4>
            <p style="margin: 5px 0;">Công nghệ: <strong>HTML, CSS, JavaScript, jQuery, PHP, MySQL</strong></p>
            <p style="margin: 5px 0;">Database: <strong>quanlygaraxe</strong></p>
            <p style="margin: 5px 0;">Kỹ thuật: <strong>Ajax cho các câu 3, 4, 5</strong></p>
        </div>
    </div>
</body>
</html>
