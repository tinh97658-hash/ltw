<?php
require_once 'conn.php';

$action = isset($_POST['action']) ? $_POST['action'] : '';

// Load danh sách hóa đơn
if($action == 'loadHoaDon') {
    $sql = "SELECT MAHD, TENHD FROM HOADON ORDER BY MAHD";
    $result = $conn->query($sql);
    
    echo '<option value="">-- Chọn hóa đơn --</option>';
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            echo '<option value="'.$row['MAHD'].'">'.$row['MAHD'].' - '.$row['TENHD'].'</option>';
        }
    }
}

// Load danh sách phòng trống (chưa được thuê)
elseif($action == 'loadPhongTrong') {
    $sql = "SELECT MAPHONG, TENPHONG FROM PHONG 
            WHERE MAPHONG NOT IN (SELECT MAPHONG FROM THUE) 
            ORDER BY MAPHONG";
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        $stt = 1;
        while($row = $result->fetch_assoc()) {
            echo '<tr>';
            echo '<td>'.$stt.'</td>';
            echo '<td>'.$row['MAPHONG'].'</td>';
            echo '<td>'.$row['TENPHONG'].'</td>';
            echo '<td><button class="btn-add" onclick="themPhong(\''.$row['MAPHONG'].'\')">Thêm</button></td>';
            echo '</tr>';
            $stt++;
        }
    } else {
        echo '<tr><td colspan="4">Không có phòng trống</td></tr>';
    }
}

// Load danh sách phòng đã thêm vào hóa đơn
elseif($action == 'loadPhongDaThem') {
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
            echo '<td><button class="btn-remove" onclick="xoaPhong(\''.$row['MAPHONG'].'\')">Xóa</button></td>';
            echo '</tr>';
            $stt++;
        }
    } else {
        echo '<tr><td colspan="4">Chưa có phòng nào được thêm</td></tr>';
    }
}

// Thêm phòng vào hóa đơn
elseif($action == 'themPhong') {
    $mahd = $_POST['mahd'];
    $maphong = $_POST['maphong'];
    
    // Kiểm tra phòng đã được thêm vào hóa đơn khác chưa
    $check_sql = "SELECT * FROM THUE WHERE MAPHONG = '$maphong'";
    $check_result = $conn->query($check_sql);
    
    if($check_result->num_rows > 0) {
        echo 'Phòng đã được thuê';
    } else {
        $ngaythue = date('Y-m-d');
        $ngaytra = date('Y-m-d', strtotime('+1 day'));
        $giathue = 500000; // Giá mặc định
        
        $sql = "INSERT INTO THUE (MAHD, MAPHONG, NGAYTHUE, NGAYTRA, GIATHUE) 
                VALUES ('$mahd', '$maphong', '$ngaythue', '$ngaytra', '$giathue')";
        
        if ($conn->query($sql) === TRUE) {
            echo 'success';
        } else {
            echo 'Lỗi: ' . $conn->error;
        }
    }
}

// Xóa phòng khỏi hóa đơn
elseif($action == 'xoaPhong') {
    $mahd = $_POST['mahd'];
    $maphong = $_POST['maphong'];
    
    $sql = "DELETE FROM THUE WHERE MAHD = '$mahd' AND MAPHONG = '$maphong'";
    
    if ($conn->query($sql) === TRUE) {
        echo 'success';
    } else {
        echo 'Lỗi: ' . $conn->error;
    }
}

$conn->close();
?>
