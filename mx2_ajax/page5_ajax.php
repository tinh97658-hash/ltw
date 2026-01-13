<?php
// =====================================================
// FILE AJAX XỬ LÝ: TÌM XE ĐÃ TRẢ THEO KHÁCH HÀNG
// =====================================================

header('Content-Type: application/json; charset=utf-8');
include 'conn.php';

$action = $_POST['action'] ?? '';

// =====================================================
// XỬ LÝ TÌM KIẾM XE ĐÃ TRẢ
// =====================================================
if ($action == 'search') {
    $maKH = $_POST['makh'];
    $tuNgay = $_POST['tungay'];
    $denNgay = $_POST['denngay'];
    
    // Lấy tên khách hàng
    $sqlKH = "SELECT TENKH FROM KHACHHANG WHERE MAKH = '$maKH'";
    $resultKH = $conn->query($sqlKH);
    $tenKH = '';
    if ($resultKH->num_rows > 0) {
        $rowKH = $resultKH->fetch_assoc();
        $tenKH = $rowKH['TENKH'];
    }
    
    // Truy vấn: Tìm các xe mà khách hàng đã thuê và trả trong khoảng thời gian
    // Điều kiện: NGAYTRA NOT NULL (đã trả) và NGAYTRA trong khoảng từ ngày đến ngày
    $sql = "SELECT t.SOXE, x.TENXE, t.GIATHUE, t.NGAYTHUE, t.NGAYTRA
            FROM THUE t
            INNER JOIN XE x ON t.SOXE = x.SOXE
            WHERE t.MAKH = '$maKH' 
            AND t.NGAYTRA IS NOT NULL
            AND t.NGAYTRA >= '$tuNgay' 
            AND t.NGAYTRA <= '$denNgay'
            ORDER BY t.NGAYTRA DESC, t.SOXE";
    
    $result = $conn->query($sql);
    
    $data = [];
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $data[] = [
                'SOXE' => $row['SOXE'],
                'TENXE' => $row['TENXE'],
                'GIATHUE' => $row['GIATHUE'],
                'GIATHUE_FORMATTED' => number_format($row['GIATHUE'], 0, ',', '.') . ' VNĐ',
                'NGAYTHUE' => $row['NGAYTHUE'],
                'NGAYTRA' => $row['NGAYTRA']
            ];
        }
    }
    
    echo json_encode([
        'success' => true,
        'data' => $data,
        'count' => count($data),
        'tenKH' => $tenKH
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
