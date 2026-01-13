<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Câu a: Trang thêm Tour du lịch</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>🌴 THÊM TOUR DU LỊCH</h1>
        <div class="subtitle">Câu a (1.5 điểm)</div>

        <?php
        // Kết nối CSDL
        include 'conn.php';

        // Xử lý khi submit form
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $maTour = $_POST['matour'];
            $tenTour = $_POST['tentour'];
            $ngayKhoiHanh = $_POST['ngaykhoihanh'];
            $soNgay = $_POST['songay'];
            $soDem = $_POST['sodem'];
            $gia = $_POST['gia'];

            // Thêm tour vào CSDL
            $sql = "INSERT INTO TOUR (MaTour, TenTour, NgayKhoiHanh, SoNgay, SoDem, Gia) 
                    VALUES ('$maTour', '$tenTour', '$ngayKhoiHanh', $soNgay, $soDem, $gia)";

            if ($conn->query($sql) === TRUE) {
                echo '<div class="message success">✓ Thêm tour du lịch thành công!</div>';
            } else {
                echo '<div class="message error">✗ Lỗi: ' . $conn->error . '</div>';
            }
        }
        ?>

        <!-- FORM THÊM TOUR DU LỊCH -->
        <form method="POST" action="">
            <h2>📋 Thông tin Tour</h2>

            <div class="form-group">
                <label for="matour">Mã tour:</label>
                <input type="text" id="matour" name="matour" required placeholder="VD: M01">
            </div>

            <div class="form-group">
                <label for="tentour">Tên tour:</label>
                <input type="text" id="tentour" name="tentour" required placeholder="VD: Cẩm trai">
            </div>

            <div class="form-group">
                <label for="ngaykhoihanh">Ngày khởi hành:</label>
                <input type="date" id="ngaykhoihanh" name="ngaykhoihanh" required>
            </div>

            <div class="form-group">
                <label for="songay">Số ngày:</label>
                <input type="number" id="songay" name="songay" required min="1" placeholder="VD: 3">
            </div>

            <div class="form-group">
                <label for="sodem">Số đêm:</label>
                <input type="number" id="sodem" name="sodem" required min="0" placeholder="VD: 2">
            </div>

            <div class="form-group">
                <label for="gia">Giá:</label>
                <input type="number" id="gia" name="gia" required min="0" placeholder="VD: 3000000">
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Thêm</button>
                <button type="button" class="btn btn-warning" onclick="window.location.href='index.php'">Về trang chủ</button>
            </div>
        </form>

        <!-- BẢNG DANH SÁCH TOUR -->
        <h2>📊 Danh sách Tour hiện có</h2>
        <table>
            <thead>
                <tr>
                    <th>STT</th>
                    <th>Mã Tour</th>
                    <th>Tên Tour</th>
                    <th>Ngày khởi hành</th>
                    <th>Số ngày</th>
                    <th>Số đêm</th>
                    <th>Giá (VNĐ)</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT * FROM TOUR ORDER BY NgayKhoiHanh DESC";
                $result = $conn->query($sql);
                $stt = 1;

                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . $stt++ . "</td>";
                        echo "<td>" . $row['MaTour'] . "</td>";
                        echo "<td>" . $row['TenTour'] . "</td>";
                        echo "<td>" . date('d/m/Y', strtotime($row['NgayKhoiHanh'])) . "</td>";
                        echo "<td>" . $row['SoNgay'] . "</td>";
                        echo "<td>" . $row['SoDem'] . "</td>";
                        echo "<td>" . number_format($row['Gia'], 0, ',', '.') . "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='7' style='text-align:center'>Chưa có tour nào</td></tr>";
                }

                $conn->close();
                ?>
            </tbody>
        </table>
    </div>
</body>
</html>
