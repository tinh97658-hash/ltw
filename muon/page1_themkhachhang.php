<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- BƯỚC 1: Đổi title theo trang của bạn -->
    <title>Trang thêm khách hàng</title>
    
    <!-- Link đến file CSS chung - KHÔNG CẦN SỬA -->
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <!-- BƯỚC 2: Đổi tiêu đề theo yêu cầu đề bài -->
        <h2>1. Trang thêm khách hàng (1.0 điểm) (G2.1, G2.2, G3.1, G3.2)</h2>
        
        <!-- BƯỚC 3: Tạo form với method POST -->
        <!-- - id: dùng để JavaScript có thể reset form sau khi thêm thành công -->
        <!-- - method="POST": gửi dữ liệu bằng phương thức POST -->
        <!-- - action="": submit về chính trang này -->
        <form id="formKhachHang" method="POST" action="">
            
            <!-- BƯỚC 4: Tạo các trường input theo cấu trúc bảng trong CSDL -->
            <!-- Mỗi input cần có:
                 - name: tên biến khi gửi lên PHP (trùng với tên cột trong DB)
                 - id: để JavaScript có thể thao tác (nếu cần)
                 - placeholder: gợi ý cho người dùng
                 - required: bắt buộc nhập (có thể bỏ nếu không bắt buộc)
            -->
            
            <div class="form-group">
                <label>Mã khách hàng:</label>
                <!-- SỬA: Đổi name="makh" thành tên cột khóa chính trong bảng của bạn -->
                <input type="text" id="makh" name="makh" placeholder="Mã khách hàng" required>
            </div>
            
            <div class="form-group">
                <label>Tên khách hàng:</label>
                <!-- SỬA: Đổi name="tenkh" thành tên cột tương ứng -->
                <input type="text" id="tenkh" name="tenkh" placeholder="Tên khách hàng" required>
            </div>
            
            <div class="form-group">
                <label>Số điện thoại:</label>
                <!-- SỬA: Thêm/bớt các trường input tùy theo bảng CSDL của bạn -->
                <input type="text" id="sdt" name="sdt" placeholder="Số điện thoại" required>
            </div>
            
            <div class="form-group">
                <label>Căn cước công nhân:</label>
                <input type="text" id="cccn" name="cccn" placeholder="Căn cước công nhân" required>
            </div>
            
            <!-- Button submit -->
            <!-- name="them": dùng để kiểm tra trong PHP xem có nhấn nút chưa -->
            <button type="submit" name="them">Thêm</button>
        </form>
        
        <?php
        // ============================================
        // PHẦN XỬ LÝ PHP - CHẠY KHI NHẤN NÚT SUBMIT
        // ============================================
        
        // BƯỚC 5: Kiểm tra xem người dùng có nhấn nút submit không
        // SỬA: name="them" phải trùng với name của button ở trên
        if(isset($_POST['them'])) {
            
            // BƯỚC 6: Include file kết nối database
            // File conn.php chứa biến $conn để kết nối MySQL
            require_once 'conn.php';
            
            // BƯỚC 7: Lấy dữ liệu từ form (POST)
            // SỬA: Thêm/bớt biến tùy theo số trường input của bạn
            // $_POST['tên_name_của_input']
            $makh = $_POST['makh'];      // SỬA: đổi 'makh' theo name của input
            $tenkh = $_POST['tenkh'];    // SỬA: đổi 'tenkh' theo name của input
            $sdt = $_POST['sdt'];        // SỬA: đổi 'sdt' theo name của input
            $cccn = $_POST['cccn'];      // SỬA: đổi 'cccn' theo name của input
            
            // BƯỚC 8 (TÙY CHỌN): Kiểm tra dữ liệu trước khi insert
            // Ví dụ: Kiểm tra xem khóa chính đã tồn tại chưa để tránh lỗi duplicate
            // SỬA: Đổi tên bảng KHACHHANG và cột MAKH theo database của bạn
            $check_sql = "SELECT * FROM KHACHHANG WHERE MAKH = '$makh'";
            $result = $conn->query($check_sql);
            
            // Nếu tìm thấy dữ liệu (num_rows > 0) => đã tồn tại
            if($result->num_rows > 0) {
                // Hiển thị thông báo lỗi
                echo '<div class="message error">Mã khách hàng đã tồn tại!</div>';
                
            } else {
                // BƯỚC 9: Tạo câu lệnh SQL INSERT
                // SỬA: 
                // - Đổi tên bảng KHACHHANG
                // - Đổi tên các cột (MAKH, TENKH, SDT, CCCN)
                // - Đổi các biến PHP ($makh, $tenkh, $sdt, $cccn)
                // - Số lượng cột phải = số lượng giá trị
                $sql = "INSERT INTO KHACHHANG (MAKH, TENKH, SDT, CCCN) VALUES ('$makh', '$tenkh', '$sdt', '$cccn')";
                
                // BƯỚC 10: Thực thi câu lệnh SQL
                if ($conn->query($sql) === TRUE) {
                    // Thành công - hiển thị thông báo
                    echo '<div class="message success">Thêm khách hàng thành công!</div>';
                    
                    // BƯỚC 11: Reset form sau 1 giây (tùy chọn)
                    // SỬA: đổi 'formKhachHang' thành id của form bạn
                    echo '<script>
                        setTimeout(function() {
                            document.getElementById("formKhachHang").reset();
                        }, 1000);
                    </script>';
                } else {
                    // Lỗi khi insert - hiển thị thông báo lỗi từ MySQL
                    echo '<div class="message error">Lỗi: ' . $conn->error . '</div>';
                }
            }
            
            // BƯỚC 12: Đóng kết nối database
            $conn->close();
        }
        ?>
    </div>
</body>
</html>
