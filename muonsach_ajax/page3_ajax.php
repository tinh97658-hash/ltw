<?php
// ============================================
// FILE XỬ LÝ AJAX - PAGE 3
// Liệt kê và xóa quan hệ MUONSACH
// ============================================

require_once 'conn.php';

$action = isset($_POST['action']) ? $_POST['action'] : '';

// CASE 1: Load danh sách mượn sách
if($action == 'loadMuonSach') {
    // Query: JOIN 3 bảng để lấy tên độc giả và mã sách
    $sql = "SELECT m.MADOCGIA, m.MASACH, d.TENDOCGIA 
            FROM MUONSACH m 
            INNER JOIN DOCGIA d ON m.MADOCGIA = d.MADOCGIA 
            ORDER BY m.MADOCGIA, m.MASACH";
    
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        $stt = 1;
        while($row = $result->fetch_assoc()) {
            echo '<tr>';
            echo '<td>'.$stt.'</td>';
            echo '<td>'.$row['TENDOCGIA'].'</td>';
            echo '<td>'.$row['MASACH'].'</td>';
            echo '<td>';
            echo '<button class="btn-delete" onclick="xoaMuonSach(\''.$row['MADOCGIA'].'\', \''.$row['MASACH'].'\')">Xoá</button>';
            echo '</td>';
            echo '</tr>';
            $stt++;
        }
    } else {
        echo '<tr><td colspan="4">Chưa có dữ liệu mượn sách</td></tr>';
    }
}

// CASE 2: Xóa bản ghi mượn sách
elseif($action == 'xoaMuonSach') {
    $madocgia = $_POST['madocgia'];
    $masach = $_POST['masach'];
    
    // Xóa trong bảng MUONSACH
    $sql = "DELETE FROM MUONSACH WHERE MADOCGIA = '$madocgia' AND MASACH = '$masach'";
    
    if ($conn->query($sql) === TRUE) {
        // Cập nhật trạng thái sách về 0 (chưa được mượn)
        $update_sql = "UPDATE SACH SET TRANGTHAI = 0 WHERE MASACH = '$masach'";
        $conn->query($update_sql);
        
        echo 'success';
    } else {
        echo 'Lỗi: ' . $conn->error;
    }
}

$conn->close();
?>
