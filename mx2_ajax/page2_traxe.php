<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trang 2: Trả xe</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>🔄 TRẢ XE</h1>
        <div class="subtitle">Trang 2 (2.0 điểm) - G2.1, G2.2, G3.1, G3.2</div>

        <?php
        // Kết nối CSDL
        include 'conn.php';

        // Xử lý khi submit form
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $maKH = $_POST['makh'];
            $soXe = $_POST['soxe'];
            $ngayThue = $_POST['ngaythue'];
            $ngayTra = $_POST['ngaytra'];

            // Tính số ngày thuê
            $date1 = new DateTime($ngayThue);
            $date2 = new DateTime($ngayTra);
            $interval = $date1->diff($date2);
            $soNgay = $interval->days;
            
            // Nếu ngày trả = ngày thuê thì tính là 1 ngày
            if ($soNgay == 0) {
                $soNgay = 1;
            }

            // Lấy đơn giá thuê của xe
            $sqlXe = "SELECT DGTHUE FROM XE WHERE SOXE = '$soXe'";
            $resultXe = $conn->query($sqlXe);
            
            if ($resultXe->num_rows > 0) {
                $rowXe = $resultXe->fetch_assoc();
                $donGiaThue = $rowXe['DGTHUE'];
                
                // Tính giá thuê
                $giaThue = $soNgay * $donGiaThue;

                // Cập nhật thông tin thuê xe (NGAYTRA và GIATHUE)
                // Tìm bản ghi thuê xe chưa trả (NGAYTRA = NULL)
                $sqlUpdate = "UPDATE THUE 
                              SET NGAYTRA = '$ngayTra', GIATHUE = $giaThue 
                              WHERE MAKH = '$maKH' AND SOXE = '$soXe' AND NGAYTRA IS NULL";

                if ($conn->query($sqlUpdate) === TRUE) {
                    // Cập nhật tình trạng xe về chưa thuê (TINHTRANG = 0)
                    $sqlUpdateXe = "UPDATE XE SET TINHTRANG = 0 WHERE SOXE = '$soXe'";
                    $conn->query($sqlUpdateXe);

                    echo '<div class="message success">✓ Trả xe thành công!<br>';
                    echo 'Số ngày thuê: ' . $soNgay . ' ngày<br>';
                    echo 'Giá thuê: ' . number_format($giaThue, 0, ',', '.') . ' VNĐ</div>';
                } else {
                    echo '<div class="message error">✗ Lỗi khi cập nhật: ' . $conn->error . '</div>';
                }
            } else {
                echo '<div class="message error">✗ Không tìm thấy xe!</div>';
            }
        }
        ?>

        <!-- FORM TRẢ XE -->
        <form method="POST" action="">
            <h2>📋 Thông tin trả xe</h2>

            <div class="form-group">
                <label for="makh">Họ tên khách hàng:</label>
                <select id="makh" name="makh" required>
                    <option value="">-- Chọn khách hàng --</option>
                    <?php
                    // Load danh sách khách hàng đang thuê xe (có NGAYTRA = NULL)
                    $sql = "SELECT DISTINCT kh.MAKH, kh.TENKH 
                            FROM KHACHHANG kh 
                            INNER JOIN THUE t ON kh.MAKH = t.MAKH 
                            WHERE t.NGAYTRA IS NULL 
                            ORDER BY kh.TENKH";
                    $result = $conn->query($sql);
                    
                    if ($result->num_rows > 0) {
                        while($row = $result->fetch_assoc()) {
                            echo "<option value='" . $row['MAKH'] . "'>" . $row['TENKH'] . "</option>";
                        }
                    }
                    ?>
                </select>
            </div>

            <div class="form-group">
                <label for="soxe">Số xe:</label>
                <input type="text" id="soxe" name="soxe" required placeholder="VD: 51E-xxx.xx">
            </div>

            <div class="form-group">
                <label for="ngaythue">Ngày thuê:</label>
                <input type="date" id="ngaythue" name="ngaythue" required>
            </div>

            <div class="form-group">
                <label for="ngaytra">Ngày trả:</label>
                <input type="date" id="ngaytra" name="ngaytra" required>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Trả xe</button>
                <button type="button" class="btn btn-warning" onclick="window.location.href='index.php'">Về trang chủ</button>
            </div>
        </form>

        <!-- BẢNG DANH SÁCH XE ĐANG THUÊ -->
        <h2>📊 Danh sách xe đang thuê</h2>
        <table>
            <thead>
                <tr>
                    <th>STT</th>
                    <th>Họ tên KH</th>
                    <th>Số xe</th>
                    <th>Tên xe</th>
                    <th>Ngày thuê</th>
                    <th>Đơn giá thuê/ngày</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT t.MAT, kh.TENKH, t.SOXE, x.TENXE, t.NGAYTHUE, x.DGTHUE
                        FROM THUE t
                        INNER JOIN KHACHHANG kh ON t.MAKH = kh.MAKH
                        INNER JOIN XE x ON t.SOXE = x.SOXE
                        WHERE t.NGAYTRA IS NULL
                        ORDER BY t.NGAYTHUE DESC";
                $result = $conn->query($sql);
                $stt = 1;

                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . $stt++ . "</td>";
                        echo "<td>" . $row['TENKH'] . "</td>";
                        echo "<td>" . $row['SOXE'] . "</td>";
                        echo "<td>" . $row['TENXE'] . "</td>";
                        echo "<td>" . date('d/m/Y', strtotime($row['NGAYTHUE'])) . "</td>";
                        echo "<td>" . number_format($row['DGTHUE'], 0, ',', '.') . "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='6' style='text-align:center'>Không có xe nào đang thuê</td></tr>";
                }

                $conn->close();
                ?>
            </tbody>
        </table>
    </div>
</body>
</html>
