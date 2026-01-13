<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trang thêm hóa đơn</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>2. Trang thêm hóa đơn (1.5 điểm) (G2.1, G2.2, G3.1, G3.2)</h2>
        <form id="formHoaDon" method="POST" action="">
            <div class="form-group">
                <label>Tên khách hàng:</label>
                <select id="tenkh" name="makh" required>
                    <option value="">-- Chọn khách hàng --</option>
                    <?php
                    require_once 'conn.php';
                    $sql = "SELECT MAKH, TENKH FROM KHACHHANG ORDER BY TENKH";
                    $result = $conn->query($sql);
                    if ($result->num_rows > 0) {
                        while($row = $result->fetch_assoc()) {
                            echo '<option value="'.$row['MAKH'].'">'.$row['TENKH'].'</option>';
                        }
                    }
                    ?>
                </select>
            </div>
            <div class="form-group">
                <label>Mã hóa đơn:</label>
                <input type="text" id="mahd" name="mahd" placeholder="Mã hóa đơn" required>
            </div>
            <div class="form-group">
                <label>Tên hóa đơn:</label>
                <input type="text" id="tenhd" name="tenhd" placeholder="Tên hóa đơn" required>
            </div>
            <div class="form-group">
                <label>Tổng tiền:</label>
                <input type="text" id="tongtien" name="tongtien" placeholder="Tổng tiền" required>
            </div>
            <button type="submit" name="them">Thêm</button>
        </form>
        
        <?php
        if(isset($_POST['them'])) {
            $mahd = $_POST['mahd'];
            $tenhd = $_POST['tenhd'];
            $makh = $_POST['makh'];
            $tongtien = $_POST['tongtien'];
            
            // Kiểm tra mã hóa đơn đã tồn tại chưa
            $check_sql = "SELECT * FROM HOADON WHERE MAHD = '$mahd'";
            $result = $conn->query($check_sql);
            
            if($result->num_rows > 0) {
                echo '<div class="message error">Mã hóa đơn đã tồn tại!</div>';
            } else {
                $sql = "INSERT INTO HOADON (MAHD, TENHD, MAKH, TONGTIEN) VALUES ('$mahd', '$tenhd', '$makh', '$tongtien')";
                
                if ($conn->query($sql) === TRUE) {
                    echo '<div class="message success">Thêm hóa đơn thành công!</div>';
                    echo '<script>
                        setTimeout(function() {
                            document.getElementById("formHoaDon").reset();
                        }, 1000);
                    </script>';
                } else {
                    echo '<div class="message error">Lỗi: ' . $conn->error . '</div>';
                }
            }
        }
        
        $conn->close();
        ?>
    </div>
</body>
</html>
