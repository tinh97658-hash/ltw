<?php
require_once 'conn.php';

$action = isset($_POST['action']) ? $_POST['action'] : '';

// Load danh sách top khách hàng có tổng tiền thuê cao nhất
if($action == 'loadTopKhachHang') {
    $soluong = isset($_POST['soluong']) ? intval($_POST['soluong']) : 3;
    
    // Tính tổng tiền thuê của mỗi khách hàng từ bảng THUE
    $sql = "SELECT kh.MAKH, kh.TENKH, 
            COALESCE(SUM(t.GIATHUE), 0) as TONGTIENHUE
            FROM KHACHHANG kh
            LEFT JOIN HOADON hd ON kh.MAKH = hd.MAKH
            LEFT JOIN THUE t ON hd.MAHD = t.MAHD
            GROUP BY kh.MAKH, kh.TENKH
            ORDER BY TONGTIENHUE DESC
            LIMIT $soluong";
    
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        $stt = 1;
        while($row = $result->fetch_assoc()) {
            echo '<tr>';
            echo '<td>'.$stt.'</td>';
            echo '<td>'.$row['MAKH'].'</td>';
            echo '<td>'.$row['TENKH'].'</td>';
            echo '<td>'.number_format($row['TONGTIENHUE'], 0, ',', '.').' VNĐ</td>';
            echo '</tr>';
            $stt++;
        }
    } else {
        echo '<tr><td colspan="4">Không có dữ liệu</td></tr>';
    }
}

$conn->close();
?>
