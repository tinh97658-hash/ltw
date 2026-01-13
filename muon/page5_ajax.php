<?php
require_once 'conn.php';

$action = isset($_POST['action']) ? $_POST['action'] : '';

// Load danh sách khách hàng
if($action == 'loadKhachHang') {
    $sql = "SELECT MAKH, TENKH FROM KHACHHANG ORDER BY TENKH";
    $result = $conn->query($sql);
    
    echo '<option value="">-- Chọn khách hàng --</option>';
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            echo '<option value="'.$row['MAKH'].'">'.$row['TENKH'].'</option>';
        }
    }
}

// Load danh sách hóa đơn theo khách hàng
elseif($action == 'loadHoaDon') {
    $makh = $_POST['makh'];
    
    $sql = "SELECT MAHD, TENHD FROM HOADON WHERE MAKH = '$makh' ORDER BY MAHD";
    $result = $conn->query($sql);
    
    echo '<option value="">-- Chọn hóa đơn --</option>';
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            echo '<option value="'.$row['MAHD'].'">'.$row['MAHD'].' - '.$row['TENHD'].'</option>';
        }
    } else {
        echo '<option value="">Khách hàng chưa có hóa đơn</option>';
    }
}

// Load danh sách phòng theo hóa đơn
elseif($action == 'loadPhong') {
    $mahd = $_POST['mahd'];
    
    $sql = "SELECT t.MAPHONG, p.TENPHONG, p.LOAIPHONG 
            FROM THUE t 
            INNER JOIN PHONG p ON t.MAPHONG = p.MAPHONG 
            WHERE t.MAHD = '$mahd' 
            ORDER BY t.MAPHONG";
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        $stt = 1;
        while($row = $result->fetch_assoc()) {
            echo '<tr>';
            echo '<td>'.$stt.'</td>';
            echo '<td>'.$row['MAPHONG'].'</td>';
            echo '<td>'.$row['LOAIPHONG'].'</td>';
            echo '</tr>';
            $stt++;
        }
    } else {
        echo '<tr><td colspan="3">Hóa đơn chưa có phòng nào</td></tr>';
    }
}

$conn->close();
?>
