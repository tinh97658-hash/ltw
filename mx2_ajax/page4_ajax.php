<?php
// =====================================================
// FILE AJAX XỬ LÝ: TÌM KIẾM THUÊ XE THEO NGÀY
// =====================================================

header('Content-Type: application/json; charset=utf-8');
include 'conn.php';

$action = $_POST['action'] ?? '';

// =====================================================
// XỬ LÝ TÌM KIẾM THUÊ XE THEO NGÀY
// =====================================================
if ($action == 'search') {
    $ngay = $_POST['ngay'];
    
    // Truy vấn: Tìm khách hàng thuê xe vào ngày đã nhập và chưa trả xe
    $sql = "SELECT kh.MAKH, kh.TENKH, t.SOXE, x.TENXE, t.NGAYTHUE
            FROM THUE t
            INNER JOIN KHACHHANG kh ON t.MAKH = kh.MAKH
            INNER JOIN XE x ON t.SOXE = x.SOXE
            WHERE t.NGAYTHUE = '$ngay' AND t.NGAYTRA IS NULL
            ORDER BY kh.TENKH, t.SOXE";
    
    $result = $conn->query($sql);
    
    $data = [];
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $data[] = [
                'MAKH' => $row['MAKH'],
                'TENKH' => $row['TENKH'],
                'SOXE' => $row['SOXE'],
                'TENXE' => $row['TENXE'],
                'NGAYTHUE' => $row['NGAYTHUE']
            ];
        }
    }
    
    echo json_encode([
        'success' => true,
        'data' => $data,
        'count' => count($data)
    ]);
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
