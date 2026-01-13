<?php
// =====================================================
// FILE AJAX XỬ LÝ: VIEW, DELETE, UPDATE ĐIỂM DU LỊCH
// =====================================================

header('Content-Type: application/json; charset=utf-8');
include 'conn.php';

$action = $_POST['action'] ?? '';

// =====================================================
// XỬ LÝ XÓA ĐIỂM DU LỊCH (DELETE)
// =====================================================
if ($action == 'delete') {
    $maDDL = $_POST['maddl'];
    
    // Xóa trong bảng CHITIET trước (foreign key)
    $sqlDelete1 = "DELETE FROM CHITIET WHERE MaDDL = '$maDDL'";
    $conn->query($sqlDelete1);
    
    // Xóa điểm du lịch
    $sqlDelete2 = "DELETE FROM DIEMDL WHERE MaDDL = '$maDDL'";
    
    if ($conn->query($sqlDelete2) === TRUE) {
        echo json_encode([
            'success' => true,
            'message' => 'Xóa điểm du lịch thành công!'
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => $conn->error
        ]);
    }
}

// =====================================================
// XỬ LÝ XEM CHI TIẾT ĐIỂM DU LỊCH (VIEW)
// =====================================================
else if ($action == 'view') {
    $maDDL = $_POST['maddl'];
    
    $sql = "SELECT d.MaDDL, d.TenDDL, d.MaTTP, t.TenTTP, d.Dactrung 
            FROM DIEMDL d 
            INNER JOIN TINHTP t ON d.MaTTP = t.MaTTP 
            WHERE d.MaDDL = '$maDDL'";
    
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        echo json_encode([
            'success' => true,
            'data' => $row
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Không tìm thấy điểm du lịch!'
        ]);
    }
}

// =====================================================
// XỬ LÝ LOAD DANH SÁCH THÀNH PHỐ
// =====================================================
else if ($action == 'load_thanhpho') {
    $sql = "SELECT MaTTP, TenTTP FROM TINHTP ORDER BY TenTTP";
    $result = $conn->query($sql);
    
    $data = [];
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
    }
    
    echo json_encode([
        'success' => true,
        'data' => $data
    ]);
}

// =====================================================
// XỬ LÝ CẬP NHẬT ĐIỂM DU LỊCH (UPDATE)
// =====================================================
else if ($action == 'update') {
    $maDDL = $_POST['maddl'];
    $tenDDL = $_POST['tenddl'];
    $maTTP = $_POST['mattp'];
    $dacTrung = $_POST['dactrung'];
    
    $sql = "UPDATE DIEMDL 
            SET TenDDL = '$tenDDL', 
                MaTTP = '$maTTP', 
                Dactrung = '$dacTrung' 
            WHERE MaDDL = '$maDDL'";
    
    if ($conn->query($sql) === TRUE) {
        echo json_encode([
            'success' => true,
            'message' => 'Cập nhật điểm du lịch thành công!'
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
