<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ứng dụng Quản lý Cho thuê Khách sạn</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="index-page">
    <div class="container">
        <h1>ỨNG DỤNG QUẢN LÝ CHO THUÊ KHÁCH SẠN</h1>
        <div class="subtitle">ĐỀ THI CUỐI HỌC KỲ I (2022-2023) - MÔN: Phát triển ứng dụng Web</div>
        
        <div class="db-setup">
            <h3>⚠️ HƯỚNG DẪN CÀI ĐẶT CƠ SỞ DỮ LIỆU</h3>
            <ol>
                <li>Mở phpMyAdmin tại: <code>http://localhost/phpmyadmin</code></li>
                <li>Tạo database mới tên: <code>quanlykhachsan</code></li>
                <li>Chọn database vừa tạo và import file <code>database.sql</code> trong thư mục ajax</li>
                <li>Hoặc copy nội dung file <code>database.sql</code> và chạy trực tiếp trong phpMyAdmin</li>
            </ol>
        </div>

        <div class="schema">
            <h4>📋 Lược đồ CSDL quan hệ:</h4>
            <ul>
                <li><strong>KHACHHANG</strong>(MAKH, TENKH, SDT, CCCN)</li>
                <li><strong>PHONG</strong>(MAPHONG, TENPHONG, TINHTRANG, LOAIPHONG)</li>
                <li><strong>HOADON</strong>(MAHD, TENHD, MAKH, TONGTIEN)</li>
                <li><strong>THUE</strong>(MAHD, MAPHONG, NGAYTHUE, NGAYTRA, GIATHUE)</li>
            </ul>
        </div>

        <div class="menu">
            <div class="menu-item">
                <a href="page1_themkhachhang.php">
                    📝 Câu 1: Trang thêm khách hàng
                    <div class="description">(1.0 điểm) - Thêm thông tin khách hàng vào CSDL</div>
                </a>
            </div>

            <div class="menu-item">
                <a href="page2_themhoadon.php">
                    🧾 Câu 2: Trang thêm hóa đơn
                    <div class="description">(1.5 điểm) - Tạo hóa đơn cho khách hàng</div>
                </a>
            </div>

            <div class="menu-item">
                <a href="page3_datphong.php">
                    🏨 Câu 3: Trang đặt thuê phòng (Ajax)
                    <div class="description">(4.0 điểm) - Thêm/xóa phòng vào hóa đơn bằng Ajax</div>
                </a>
            </div>

            <div class="menu-item">
                <a href="page4_lietkekhachhang.php">
                    👥 Câu 4: Trang liệt kê khách hàng (Ajax)
                    <div class="description">(1.5 điểm) - Top khách hàng có tiền thuê cao nhất</div>
                </a>
            </div>

            <div class="menu-item">
                <a href="page5_thongtinphong.php">
                    🔍 Câu 5: Trang thông tin phòng (Ajax)
                    <div class="description">(2.0 điểm) - Xem phòng theo khách hàng và hóa đơn</div>
                </a>
            </div>
        </div>

        <div style="margin-top: 40px; padding: 20px; background-color: #f8f9fa; border-radius: 8px; text-align: center;">
            <h4 style="margin-top: 0;">📌 Thông tin kỹ thuật</h4>
            <p style="margin: 5px 0;">Công nghệ: <strong>HTML, CSS, JavaScript, jQuery, PHP, MySQL</strong></p>
            <p style="margin: 5px 0;">Database: <strong>quanlykhachsan</strong></p>
            <p style="margin: 5px 0;">Thời gian: <strong>90 phút</strong></p>
        </div>
    </div>
</body>
</html>
