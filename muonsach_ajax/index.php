<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ứng dụng Quản lý Thư viện - Mượn Sách</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="index-page">
    <div class="container">
        <h1>ỨNG DỤNG QUẢN LÝ THƯ VIỆN - MƯỢN SÁCH</h1>
        <div class="subtitle">Dùng HTML, jQuery, PHP thiết kế và viết code xử lý</div>
        
        <!-- ============================================
             THÔNG TIN CƠ SỞ DỮ LIỆU
             ============================================ -->
        <div class="db-info">
            <h3>📚 Lược đồ CSDL quan hệ:</h3>
            <ul>
                <li><strong>DOCGIA</strong>(MADOCGIA, TENDOCGIA, SODIENTHOAI) - Thông tin độc giả</li>
                <li><strong>SACH</strong>(MASACH, TUADE, GIA, NAMXB, TRANGTHAI) - Thông tin sách</li>
                <li><strong>MUONSACH</strong>(MADOCGIA, MASACH, NGAYMUON, NGAYTRA) - Quan hệ mượn sách</li>
            </ul>
            
            <h3 style="margin-top: 20px;">⚠️ Hướng dẫn cài đặt:</h3>
            <ol style="padding-left: 30px; margin: 10px 0;">
                <li>Mở phpMyAdmin: <code>http://localhost/phpmyadmin</code></li>
                <li>Tạo database: <code>quanlythuvien</code></li>
                <li>Import file <code>database.sql</code></li>
            </ol>
        </div>
        
        <!-- ============================================
             MENU ĐIỀU HƯỚNG
             ============================================ -->
        <div class="menu">
            <div class="menu-item">
                <a href="page1_themsach.php">
                    📝 Câu 1: Trang thêm sách
                    <div class="description">(1.0 điểm) - Thêm sách vào CSDL với trạng thái</div>
                </a>
            </div>

            <div class="menu-item">
                <a href="page2_lietke_theongay.php">
                    📅 Câu 2: Liệt kê sách theo ngày (Ajax)
                    <div class="description">(2.0 điểm) - Hiển thị sách được mượn theo ngày</div>
                </a>
            </div>

            <div class="menu-item">
                <a href="page3_lietke_xoa.php">
                    🗑️ Câu 3: Liệt kê và xóa mượn sách (Ajax)
                    <div class="description">Xóa bản ghi mượn sách bằng Ajax</div>
                </a>
            </div>

            <div class="menu-item">
                <a href="page4_lietke_theodocgia.php">
                    👤 Câu 4: Sách đã mượn của độc giả (Ajax)
                    <div class="description">(2.0 điểm) - Xem sách theo độc giả</div>
                </a>
            </div>

            <div class="menu-item">
                <a href="page5_lietke_muonhetsach.php">
                    ⭐ Câu 5: Độc giả mượn tất cả sách
                    <div class="description">(2.0 điểm) - Phép chia trong đại số quan hệ</div>
                </a>
            </div>
        </div>

        <!-- ============================================
             THÔNG TIN KỸ THUẬT
             ============================================ -->
        <div style="margin-top: 40px; padding: 20px; background-color: #f8f9fa; border-radius: 8px; text-align: center;">
            <h4 style="margin-top: 0;">📌 Thông tin kỹ thuật</h4>
            <p style="margin: 5px 0;">Công nghệ: <strong>HTML, CSS, JavaScript, jQuery, PHP, MySQL</strong></p>
            <p style="margin: 5px 0;">Database: <strong>quanlythuvien</strong></p>
            <p style="margin: 5px 0;">Kỹ thuật: <strong>Ajax cho các câu 2, 3, 4, 5</strong></p>
        </div>
    </div>
</body>
</html>
