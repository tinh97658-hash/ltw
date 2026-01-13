<?php
// ============================================
// FILE XỬ LÝ AJAX - PAGE 3
// Thêm thông tin bảo dưỡng xe
// ============================================

require_once 'conn.php';

$action = isset($_POST['action']) ? $_POST['action'] : '';

// CASE 1: Load tên khách hàng dựa vào số xe
if($action == 'loadKhachHang') {
    $soxe = $_POST['soxe'];
    
    // Query: JOIN XE và KHACHHANG để lấy tên khách hàng
    $sql = "SELECT kh.HOTENKH 
            FROM XE x 
            INNER JOIN KHACHHANG kh ON x.MAKH = kh.MAKH 
            WHERE x.SOXE = '$soxe'";
    
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        echo $row['HOTENKH'];
    } else {
        echo '';
    }
}

// CASE 2: Thêm bảo dưỡng mới
elseif($action == 'themBaoDuong') {
    $soxe = $_POST['soxe'];
    $mabd = $_POST['mabd'];
    $sokm = isset($_POST['sokm']) && $_POST['sokm'] != '' ? $_POST['sokm'] : 'NULL';
    $noidung = isset($_POST['noidung']) && $_POST['noidung'] != '' ? "'".$_POST['noidung']."'" : 'NULL';
    
    // Kiểm tra mã bảo dưỡng đã tồn tại chưa
    $check_sql = "SELECT * FROM BAODLUONG WHERE MABD = '$mabd'";
    $result = $conn->query($check_sql);
    
    if($result->num_rows > 0) {
        echo 'Mã bảo dưỡng đã tồn tại!';
    } else {
        // Kiểm tra xe có tồn tại không
        $check_xe = "SELECT * FROM XE WHERE SOXE = '$soxe'";
        $result_xe = $conn->query($check_xe);
        
        if($result_xe->num_rows == 0) {
            echo 'Số xe không tồn tại!';
        } else {
            // Thêm bảo dưỡng với NGAYNHAN = ngày hiện tại
            // SOKM và THANHTIEN = NULL
            $ngaynhan = date('Y-m-d');
            
            $sql = "INSERT INTO BAODLUONG (MABD, NGAYNHAN, NGAYTRA, SOKM, NOIDUNG, SOXE, THANHTIEN) 
                    VALUES ('$mabd', '$ngaynhan', NULL, $sokm, $noidung, '$soxe', NULL)";
            
            if ($conn->query($sql) === TRUE) {
                echo 'success';
            } else {
                echo 'Lỗi: ' . $conn->error;
            }
        }
    }
}

$conn->close();
?>
