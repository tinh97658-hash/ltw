<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trang 1: Thêm thông tin xe</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>🚗 THÊM THÔNG TIN XE</h1>
        <div class="subtitle">Trang 1 (1.0 điểm) - G2.1, G2.2, G3.1, G3.2</div>

        <?php
        // Kết nối CSDL
        include 'conn.php';

        // Xử lý khi submit form
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $soXe = $_POST['soxe'];
            $tenXe = $_POST['tenxe'];
            $hangXe = $_POST['hangxe'];
            $soCho = $_POST['socho'];
            $namSX = $_POST['namsx'];
            $donGiaThue = $_POST['dgthue'];

            // Thêm xe vào CSDL với TINHTRANG = 0 (không đang thuê)
            $sql = "INSERT INTO XE (SOXE, TENXE, HANGXE, SOCHO, NAMSX, DGTHUE, TINHTRANG) 
                    VALUES ('$soXe', '$tenXe', '$hangXe', $soCho, $namSX, $donGiaThue, 0)";

            if ($conn->query($sql) === TRUE) {
                echo '<div class="message success">✓ Thêm xe thành công! Tình trạng xe: KHÔNG đang thuê (0)</div>';
            } else {
                echo '<div class="message error">✗ Lỗi: ' . $conn->error . '</div>';
            }
        }
        ?>

        <!-- FORM THÊM XE -->
        <form method="POST" action="">
            <h2>📋 Thông tin xe</h2>

            <div class="form-group">
                <label for="soxe">Mã xe:</label>
                <input type="text" id="soxe" name="soxe" required placeholder="VD: 51E-xxx.xx">
            </div>

            <div class="form-group">
                <label for="tenxe">Tên xe:</label>
                <input type="text" id="tenxe" name="tenxe" required placeholder="VD: Forester">
            </div>

            <div class="form-group">
                <label for="hangxe">Hãng xe:</label>
                <input type="text" id="hangxe" name="hangxe" required placeholder="VD: Subaru">
            </div>

            <div class="form-group">
                <label for="socho">Số chỗ:</label>
                <input type="number" id="socho" name="socho" required min="2" max="50" placeholder="VD: 5">
            </div>

            <div class="form-group">
                <label for="namsx">Năm sản xuất:</label>
                <input type="number" id="namsx" name="namsx" required min="1990" max="2030" placeholder="VD: 2022">
            </div>

            <div class="form-group">
                <label for="dgthue">Đơn giá thuê:</label>
                <input type="number" id="dgthue" name="dgthue" required min="0" placeholder="VD: 1000000">
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Thêm</button>
                <button type="button" class="btn btn-warning" onclick="window.location.href='index.php'">Về trang chủ</button>
            </div>
        </form>

        <!-- BẢNG DANH SÁCH XE -->
        <h2>📊 Danh sách xe hiện có</h2>
        <table>
            <thead>
                <tr>
                    <th>STT</th>
                    <th>Số xe</th>
                    <th>Tên xe</th>
                    <th>Hãng xe</th>
                    <th>Số chỗ</th>
                    <th>Năm SX</th>
                    <th>Đơn giá thuê</th>
                    <th>Tình trạng</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT * FROM XE ORDER BY SOXE";
                $result = $conn->query($sql);
                $stt = 1;

                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        $tinhTrang = ($row['TINHTRANG'] == 1) ? '<span style="color:red;">Đang thuê</span>' : '<span style="color:green;">Chưa thuê</span>';
                        
                        echo "<tr>";
                        echo "<td>" . $stt++ . "</td>";
                        echo "<td>" . $row['SOXE'] . "</td>";
                        echo "<td>" . $row['TENXE'] . "</td>";
                        echo "<td>" . $row['HANGXE'] . "</td>";
                        echo "<td>" . $row['SOCHO'] . "</td>";
                        echo "<td>" . $row['NAMSX'] . "</td>";
                        echo "<td>" . number_format($row['DGTHUE'], 0, ',', '.') . "</td>";
                        echo "<td>" . $tinhTrang . "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='8' style='text-align:center'>Chưa có xe nào</td></tr>";
                }

                $conn->close();
                ?>
            </tbody>
        </table>
    </div>
</body>
</html>
