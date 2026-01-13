<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>1. Trang thêm khách hàng (1.0 điểm)</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>1. Trang thêm khách hàng (1.0 điểm)</h2>
        
        <!-- ============================================
             FORM THÊM KHÁCH HÀNG
             ============================================ -->
        <form id="formKhachHang" method="POST" action="">
            <div class="form-group">
                <label>Mã khách hàng:</label>
                <input type="text" name="makh" placeholder="KH01" required>
            </div>
            
            <div class="form-group">
                <label>Họ tên khách hàng:</label>
                <input type="text" name="hotenkh" placeholder="Trần Anh Hùng" required>
            </div>
            
            <div class="form-group">
                <label>Địa chỉ:</label>
                <input type="text" name="diachi" placeholder="ABC">
            </div>
            
            <div class="form-group">
                <label>Điện thoại:</label>
                <input type="text" name="dienthoai" placeholder="0900000000">
            </div>
            
            <button type="submit" name="them">Thêm</button>
        </form>
        
        <?php
        // ============================================
        // XỬ LÝ PHP - THÊM KHÁCH HÀNG
        // ============================================
        
        if(isset($_POST['them'])) {
            require_once 'conn.php';
            
            $makh = $_POST['makh'];
            $hotenkh = $_POST['hotenkh'];
            $diachi = $_POST['diachi'];
            $dienthoai = $_POST['dienthoai'];
            
            // Kiểm tra mã khách hàng đã tồn tại chưa
            $check_sql = "SELECT * FROM KHACHHANG WHERE MAKH = '$makh'";
            $result = $conn->query($check_sql);
            
            if($result->num_rows > 0) {
                echo '<div class="message error">Mã khách hàng đã tồn tại!</div>';
            } else {
                $sql = "INSERT INTO KHACHHANG (MAKH, HOTENKH, DIACHI, DIENTHOAI) 
                        VALUES ('$makh', '$hotenkh', '$diachi', '$dienthoai')";
                
                if ($conn->query($sql) === TRUE) {
                    echo '<div class="message success">Thêm khách hàng thành công!</div>';
                    echo '<script>
                        setTimeout(function() {
                            document.getElementById("formKhachHang").reset();
                        }, 1000);
                    </script>';
                } else {
                    echo '<div class="message error">Lỗi: ' . $conn->error . '</div>';
                }
            }
            
            $conn->close();
        }
        ?>
        
        <div class="note">
            <strong>Ghi chú:</strong> Khi người dùng nhấn chọn nút "Thêm" thì trang web thêm thông tin khách hàng từ các control thêm vào CSDL.
        </div>
    </div>
</body>
</html>
