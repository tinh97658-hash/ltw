<?php
// ============================================
// FILE XỬ LÝ AJAX - PAGE 4
// Thanh toán công việc bảo dưỡng xe
// ============================================

require_once 'conn.php';

$action = isset($_POST['action']) ? $_POST['action'] : '';

// CASE 1: Load danh sách xe đang bảo dưỡng (chưa thanh toán)
if($action == 'loadXeBaoDuong') {
    // Lấy các xe có NGAYTRA = NULL (chưa thanh toán)
    $sql = "SELECT SOXE FROM BAODLUONG WHERE NGAYTRA IS NULL ORDER BY SOXE";
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            echo '<option value="'.$row['SOXE'].'">'.$row['SOXE'].'</option>';
        }
    }
}

// CASE 2: Load danh sách công việc của xe
elseif($action == 'loadCongViec') {
    $soxe = $_POST['soxe'];
    
    // Lấy thông tin bảo dưỡng
    $sql_bd = "SELECT MABD, NGAYNHAN FROM BAODLUONG WHERE SOXE = '$soxe' AND NGAYTRA IS NULL";
    $result_bd = $conn->query($sql_bd);
    
    if($result_bd->num_rows > 0) {
        $row_bd = $result_bd->fetch_assoc();
        $mabd = $row_bd['MABD'];
        $ngaynhan = $row_bd['NGAYNHAN'];
        
        // Lấy danh sách công việc
        $sql_cv = "SELECT cv.MACV, cv.TENCV, cv.DONGIA 
                   FROM CT_BD ct 
                   INNER JOIN CONGVIEC cv ON ct.MACV = cv.MACV 
                   WHERE ct.MABD = '$mabd'";
        $result_cv = $conn->query($sql_cv);
        
        $table = '';
        $tongtien = 0;
        
        if($result_cv->num_rows > 0) {
            while($row_cv = $result_cv->fetch_assoc()) {
                $tongtien += $row_cv['DONGIA'];
                $table .= '<tr>';
                $table .= '<td>'.$row_cv['TENCV'].'</td>';
                $table .= '<td>'.number_format($row_cv['DONGIA'], 0, ',', '.').'</td>';
                $table .= '<td><button class="btn-delete" onclick="xoaCongViec(\''.$mabd.'\', \''.$row_cv['MACV'].'\')">Xóa</button></td>';
                $table .= '</tr>';
            }
        } else {
            $table = '<tr><td colspan="3">Chưa có công việc nào</td></tr>';
        }
        
        // Trả về JSON
        $data = array(
            'ngaynhan' => $ngaynhan,
            'thanhtien' => $tongtien,
            'table' => $table
        );
        
        echo json_encode($data);
    }
}

// CASE 3: Xóa công việc khỏi bảo dưỡng
elseif($action == 'xoaCongViec') {
    $mabd = $_POST['mabd'];
    $macv = $_POST['macv'];
    
    $sql = "DELETE FROM CT_BD WHERE MABD = '$mabd' AND MACV = '$macv'";
    
    if ($conn->query($sql) === TRUE) {
        echo 'success';
    } else {
        echo 'Lỗi: ' . $conn->error;
    }
}

// CASE 4: Thanh toán (cập nhật NGAYTRA và THANHTIEN)
elseif($action == 'thanhToan') {
    $soxe = $_POST['soxe'];
    $thanhtien = $_POST['thanhtien'];
    $ngaytra = date('Y-m-d'); // Ngày hiện tại
    
    // Cập nhật NGAYTRA và THANHTIEN cho bảo dưỡng
    $sql = "UPDATE BAODLUONG 
            SET NGAYTRA = '$ngaytra', THANHTIEN = '$thanhtien' 
            WHERE SOXE = '$soxe' AND NGAYTRA IS NULL";
    
    if ($conn->query($sql) === TRUE) {
        echo 'success';
    } else {
        echo 'Lỗi: ' . $conn->error;
    }
}

$conn->close();
?>
