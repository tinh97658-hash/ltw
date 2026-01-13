<?php
// =====================================================
// FILE AJAX XỬ LÝ: TÌM TOUR THEO SỐ ĐIỂM DU LỊCH
// =====================================================

header('Content-Type: application/json; charset=utf-8');
include 'conn.php';

$action = $_POST['action'] ?? '';

// =====================================================
// XỬ LÝ TÌM KIẾM TOUR
// =====================================================
if ($action == 'search') {
    $soDiem = intval($_POST['sodiem']);
    
    // Truy vấn: Tìm tour có số điểm du lịch >= số nhập vào
    // Dùng GROUP BY để đếm số điểm du lịch của mỗi tour
    // Dùng HAVING để lọc kết quả
    $sql = "SELECT t.MaTour, t.TenTour, COUNT(c.MaDDL) as SoDiemDuLich
            FROM TOUR t
            INNER JOIN CHITIET c ON t.MaTour = c.MaTour
            GROUP BY t.MaTour, t.TenTour
            HAVING COUNT(c.MaDDL) >= $soDiem
            ORDER BY SoDiemDuLich DESC, t.TenTour";
    
    $result = $conn->query($sql);
    
    $data = [];
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $data[] = [
                'MaTour' => $row['MaTour'],
                'TenTour' => $row['TenTour'],
                'SoDiemDuLich' => $row['SoDiemDuLich']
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
