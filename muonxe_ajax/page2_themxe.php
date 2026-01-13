<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>2. Trang thêm thông tin xe của khách hàng (2.0 điểm)</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>2. Trang thêm thông tin xe của khách hàng (2.0 điểm)</h2>
        
        <!-- ============================================
             FORM THÊM THÔNG TIN XE
             ============================================ -->
        <form id="formXe" method="POST" action="">
            <div class="form-group">
                <label>Họ tên khách hàng:</label>
                <select name="makh" required>
                    <option value="">-- Chọn khách hàng --</option>
                    <?php
                    require_once 'conn.php';
                    $sql = "SELECT MAKH, HOTENKH FROM KHACHHANG ORDER BY HOTENKH";
                    $result = $conn->query($sql);
                    if ($result->num_rows > 0) {
                        while($row = $result->fetch_assoc()) {
                            echo '<option value="'.$row['MAKH'].'">'.$row['HOTENKH'].'</option>';
                        }
                    }
                    ?>
                </select>
            </div>
            
            <div class="form-group">
                <label>Số xe:</label>
                <input type="text" name="soxe" placeholder="51H-XXX.XX" required>
            </div>
            
            <div class="form-group">
                <label>Hãng Xe:</label>
                <select name="hangxe" required>
                    <option value="">-- Chọn hãng xe --</option>
                    <option value="Toyota">Toyota</option>
                    <option value="BMW">BMW</option>
                    <option value="Audi">Audi</option>
                    <option value="Honda">Honda</option>
                    <option value="Mercedes">Mercedes</option>
                    <option value="Mazda">Mazda</option>
                </select>
            </div>
            
            <div class="form-group">
                <label>Năm sản xuất:</label>
                <input type="number" name="namsx" placeholder="2020" min="1990" max="2030" required>
            </div>
            
            <button type="submit" name="them">Thêm</button>
        </form>
        
        <?php
        // ============================================
        // XỬ LÝ PHP - THÊM THÔNG TIN XE
        // ============================================
        
        if(isset($_POST['them'])) {
            $soxe = $_POST['soxe'];
            $hangxe = $_POST['hangxe'];
            $namsx = $_POST['namsx'];
            $makh = $_POST['makh'];
            
            // Kiểm tra số xe đã tồn tại chưa
            $check_sql = "SELECT * FROM XE WHERE SOXE = '$soxe'";
            $result = $conn->query($check_sql);
            
            if($result->num_rows > 0) {
                echo '<div class="message error">Số xe đã tồn tại!</div>';
            } else {
                $sql = "INSERT INTO XE (SOXE, HANGXE, NAMSX, MAKH) 
                        VALUES ('$soxe', '$hangxe', '$namsx', '$makh')";
                
                if ($conn->query($sql) === TRUE) {
                    echo '<div class="message success">Thêm thông tin xe thành công!</div>';
                    echo '<script>
                        setTimeout(function() {
                            document.getElementById("formXe").reset();
                        }, 1000);
                    </script>';
                } else {
                    echo '<div class="message error">Lỗi: ' . $conn->error . '</div>';
                }
            }
        }
        
        $conn->close();
        ?>
        
        <div class="note">
            <strong>Ghi chú:</strong> Tên khách hàng được lấy từ CSDL dựa vào combobox "Họ tên khách hàng". Khi người dùng nhấn nút "Thêm", các thông tin trên textfield sẽ được thêm vào CSDL.
        </div>
    </div>
</body>
</html>
