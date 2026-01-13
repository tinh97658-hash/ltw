<?php
// =====================================================
// KẾT NỐI CƠ SỞ DỮ LIỆU
// =====================================================

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "quanlythuexe";

// Tạo kết nối
$conn = new mysqli($servername, $username, $password, $dbname);

// Kiểm tra kết nối
if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}

// Thiết lập charset UTF8
$conn->set_charset("utf8mb4");
?>
