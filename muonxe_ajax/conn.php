<?php
// ============================================
// FILE KẾT NỐI CSDL - Quản lý gara bảo dưỡng xe
// ============================================

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "quanlygaraxe";

// Tạo kết nối
$conn = new mysqli($servername, $username, $password, $dbname);

// Kiểm tra kết nối
if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}

// Thiết lập charset UTF-8
$conn->set_charset("utf8");
?>
