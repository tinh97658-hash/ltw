<?php
// =====================================================
// FILE AJAX XỬ LÝ: THUÊ XE VÀ HỦY THUÊ XE
// =====================================================

header('Content-Type: application/json; charset=utf-8');
include 'conn.php';

$action = $_POST['action'] ?? '';

// =====================================================
// XỬ LÝ THUÊ XE
// =====================================================
if ($action == 'thue') {
    $soXe = $_POST['soxe'];
    $maKH = $_POST['makh'];
    $ngayThue = $_POST['ngaythue'];
    
    // Thêm vào bảng THUE
    $sqlInsert = "INSERT INTO THUE (MAKH, SOXE, NGAYTHUE, NGAYTRA, GIATHUE) 
                  VALUES ('$maKH', '$soXe', '$ngayThue', NULL, NULL)";
    
    if ($conn->query($sqlInsert) === TRUE) {
        // Cập nhật tình trạng xe thành đang thuê (TINHTRANG = 1)
        $sqlUpdate = "UPDATE XE SET TINHTRANG = 1 WHERE SOXE = '$soXe'";
        $conn->query($sqlUpdate);
        
        // Lấy thông tin xe để trả về
        $sqlXe = "SELECT * FROM XE WHERE SOXE = '$soXe'";
        $result = $conn->query($sqlXe);
        $xeData = $result->fetch_assoc();
        
        echo json_encode([
            'success' => true,
            'message' => 'Thuê xe thành công!',
            'data' => [
                'SOXE' => $xeData['SOXE'],
                'TENXE' => $xeData['TENXE'],
                'HANGXE' => $xeData['HANGXE'],
                'NAMSX' => $xeData['NAMSX'],
                'SOCHO' => $xeData['SOCHO'],
                'DGTHUE_FORMATTED' => number_format($xeData['DGTHUE'], 0, ',', '.')
            ]
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => $conn->error
        ]);
    }
}

// =====================================================
// XỬ LÝ HỦY THUÊ XE (KHÔNG THUÊ)
// =====================================================
else if ($action == 'khongthue') {
    $soXe = $_POST['soxe'];
    
    // Xóa khỏi bảng THUE (chỉ xóa bản ghi chưa trả xe - NGAYTRA IS NULL)
    $sqlDelete = "DELETE FROM THUE WHERE SOXE = '$soXe' AND NGAYTRA IS NULL";
    
    if ($conn->query($sqlDelete) === TRUE) {
        // Cập nhật tình trạng xe thành chưa thuê (TINHTRANG = 0)
        $sqlUpdate = "UPDATE XE SET TINHTRANG = 0 WHERE SOXE = '$soXe'";
        $conn->query($sqlUpdate);
        
        // Lấy thông tin xe để trả về
        $sqlXe = "SELECT * FROM XE WHERE SOXE = '$soXe'";
        $result = $conn->query($sqlXe);
        $xeData = $result->fetch_assoc();
        
        echo json_encode([
            'success' => true,
            'message' => 'Hủy thuê xe thành công!',
            'data' => [
                'SOXE' => $xeData['SOXE'],
                'TENXE' => $xeData['TENXE'],
                'HANGXE' => $xeData['HANGXE'],
                'NAMSX' => $xeData['NAMSX'],
                'SOCHO' => $xeData['SOCHO'],
                'DGTHUE_FORMATTED' => number_format($xeData['DGTHUE'], 0, ',', '.')
            ]
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => $conn->error
        ]);
    }
}

// =====================================================
// ACTION KHÔNG HỢP LỆ
// =====================================================
else {
    echo json_encode([
        'success' => false,
        'message' => 'Action không hợp lệ!'
    ]);
}

$conn->close();
?>
