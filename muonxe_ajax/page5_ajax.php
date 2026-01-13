<?php
// ============================================
// FILE XỬ LÝ AJAX - PAGE 5
// Liệt kê xe theo số lần bảo dưỡng
// ============================================

require_once 'conn.php';

$action = isset($_POST['action']) ? $_POST['action'] : '';

// Load danh sách xe có số lần bảo dưỡng lớn hơn số nhập
if($action == 'loadXeTheoBaoDuong') {
    $solan = intval($_POST['solan']);
    
    // Query: Đếm số lần bảo dưỡng của mỗi xe
    // Chỉ lấy những xe có số lần bảo dưỡng > $solan
    $sql = "SELECT x.SOXE, kh.HOTENKH, COUNT(bd.MABD) as SOLANBAODUONG
            FROM XE x
            INNER JOIN KHACHHANG kh ON x.MAKH = kh.MAKH
            LEFT JOIN BAODLUONG bd ON x.SOXE = bd.SOXE
            GROUP BY x.SOXE, kh.HOTENKH
            HAVING COUNT(bd.MABD) > $solan
            ORDER BY SOLANBAODUONG DESC, x.SOXE";
    
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            echo '<tr>';
            echo '<td>'.$row['HOTENKH'].'</td>';
            echo '<td>'.$row['SOXE'].'</td>';
            echo '<td>'.$row['SOLANBAODUONG'].'</td>';
            echo '</tr>';
        }
    } else {
        echo '<tr><td colspan="3">Không có xe nào có số lần bảo dưỡng lớn hơn '.$solan.'</td></tr>';
    }
}

$conn->close();
?>
