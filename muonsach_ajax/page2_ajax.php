<?php
// ============================================
// FILE XỬ LÝ AJAX - PAGE 2
// Liệt kê sách được mượn theo ngày
// ============================================

require_once 'conn.php';

$action = isset($_POST['action']) ? $_POST['action'] : '';

// Load danh sách sách được mượn theo ngày
if($action == 'loadSachTheoNgay') {
    $ngay = $_POST['ngay'];
    
    // Query: Lấy danh sách sách được mượn trong ngày đã chọn
    // JOIN giữa MUONSACH và SACH để lấy thông tin sách
    $sql = "SELECT m.MASACH, s.TUADE 
            FROM MUONSACH m 
            INNER JOIN SACH s ON m.MASACH = s.MASACH 
            WHERE m.NGAYMUON = '$ngay' 
            ORDER BY m.MASACH";
    
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        $stt = 1;
        while($row = $result->fetch_assoc()) {
            echo '<tr>';
            echo '<td>'.$stt.'</td>';
            echo '<td>'.$row['MASACH'].'</td>';
            echo '<td>'.$row['TUADE'].'</td>';
            echo '</tr>';
            $stt++;
        }
    } else {
        echo '<tr><td colspan="3">Không có sách nào được mượn trong ngày này</td></tr>';
    }
}

$conn->close();
?>
