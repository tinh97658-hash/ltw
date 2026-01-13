<?php
// ============================================
// FILE XỬ LÝ AJAX - PAGE 4
// Liệt kê sách đã mượn theo độc giả
// ============================================

require_once 'conn.php';

$action = isset($_POST['action']) ? $_POST['action'] : '';

// CASE 1: Load danh sách độc giả vào dropdown
if($action == 'loadDocGia') {
    $sql = "SELECT MADOCGIA, TENDOCGIA FROM DOCGIA ORDER BY TENDOCGIA";
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            echo '<option value="'.$row['MADOCGIA'].'">'.$row['TENDOCGIA'].'</option>';
        }
    }
}

// CASE 2: Load danh sách sách đã mượn của độc giả
elseif($action == 'loadSachDaMuon') {
    $madocgia = $_POST['madocgia'];
    
    // Query: JOIN giữa MUONSACH và SACH để lấy tên sách
    $sql = "SELECT s.TUADE 
            FROM MUONSACH m 
            INNER JOIN SACH s ON m.MASACH = s.MASACH 
            WHERE m.MADOCGIA = '$madocgia' 
            ORDER BY s.TUADE";
    
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        $stt = 1;
        while($row = $result->fetch_assoc()) {
            echo '<tr>';
            echo '<td>'.$stt.'</td>';
            echo '<td>'.$row['TUADE'].'</td>';
            echo '</tr>';
            $stt++;
        }
    } else {
        echo '<tr><td colspan="2">Độc giả này chưa mượn sách nào</td></tr>';
    }
}

$conn->close();
?>
