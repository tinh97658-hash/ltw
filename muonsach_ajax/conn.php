<?php
// ============================================
// FILE KẾT NỐI CSDL - Quản lý thư viện
// ============================================

// SỬA: Thông tin kết nối database của bạn
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "quanlythuvien";

// Tạo kết nối
$conn = new mysqli($servername, $username, $password, $dbname);

// Kiểm tra kết nối
if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}

// Thiết lập charset UTF-8 để hiển thị tiếng Việt
$conn->set_charset("utf8");
?>
