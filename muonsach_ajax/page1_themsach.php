<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>1. Trang thêm sách (1.0 điểm)</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>1. Trang thêm sách (1.0 điểm)</h2>
        
        <!-- ============================================
             FORM THÊM SÁCH
             ============================================
             - Mã sách (MASACH)
             - Tựa đề (TUADE)
             - Năm xuất bản (NAMXB)
             - Giá (GIA)
             - Trạng thái (TRANGTHAI) - checkbox
        -->
        <form id="formSach" method="POST" action="">
            <div class="form-group">
                <label>Mã sách:</label>
                <input type="text" name="masach" id="masach" placeholder="MS_001" required>
            </div>
            
            <div class="form-group">
                <label>Tựa đề:</label>
                <input type="text" name="tuade" id="tuade" placeholder="Lập trình Web" required>
            </div>
            
            <div class="form-group">
                <label>Năm xuất bản:</label>
                <input type="number" name="namxb" id="namxb" placeholder="05/20/2018" required>
            </div>
            
            <div class="form-group">
                <label>Giá:</label>
                <input type="number" name="gia" id="gia" placeholder="35000" required>
            </div>
            
            <div class="form-group">
                <label>Trạng thái:</label>
                <input type="checkbox" name="trangthai" id="trangthai" value="1">
                <span style="margin-left: 5px;">Chưa có người mượn</span>
            </div>
            
            <button type="submit" name="them">Thêm</button>
        </form>
        
        <?php
        // ============================================
        // XỬ LÝ PHP - THÊM SÁCH VÀO CSDL
        // ============================================
        
        if(isset($_POST['them'])) {
            // Kết nối database
            require_once 'conn.php';
            
            // Lấy dữ liệu từ form
            $masach = $_POST['masach'];
            $tuade = $_POST['tuade'];
            $namxb = $_POST['namxb'];
            $gia = $_POST['gia'];
            
            // Xử lý checkbox trạng thái
            // Nếu checkbox được check: sách chưa có người mượn (0)
            // Nếu không check: sách đã được mượn (1)
            $trangthai = isset($_POST['trangthai']) ? 0 : 1;
            
            // Kiểm tra mã sách đã tồn tại chưa
            $check_sql = "SELECT * FROM SACH WHERE MASACH = '$masach'";
            $result = $conn->query($check_sql);
            
            if($result->num_rows > 0) {
                echo '<div class="message error">Mã sách đã tồn tại!</div>';
            } else {
                // Thêm sách vào CSDL
                $sql = "INSERT INTO SACH (MASACH, TUADE, GIA, NAMXB, TRANGTHAI) 
                        VALUES ('$masach', '$tuade', '$gia', '$namxb', '$trangthai')";
                
                if ($conn->query($sql) === TRUE) {
                    echo '<div class="message success">Thêm sách thành công!</div>';
                    // Reset form sau 1 giây
                    echo '<script>
                        setTimeout(function() {
                            document.getElementById("formSach").reset();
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
            <strong>Ghi chú:</strong> Khi người dùng nhấn chọn nút "Thêm" thì trang web thêm thông tin sách lấy từ các control thêm vào CSDL, trạng thái được check túc sách chưa có người mượn.
        </div>
    </div>
</body>
</html>
