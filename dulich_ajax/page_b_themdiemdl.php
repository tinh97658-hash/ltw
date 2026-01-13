<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Câu b: Trang thêm điểm du lịch</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>📍 THÊM ĐIỂM DU LỊCH</h1>
        <div class="subtitle">Câu b (2.5 điểm)</div>

        <?php
        // Kết nối CSDL
        include 'conn.php';

        // Xử lý khi submit form
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $tenThanhPho = $_POST['tenthanhpho'];
            $maDDL = $_POST['maddl'];
            $tenDDL = $_POST['tenddl'];
            $dacTrung = $_POST['dactrung'];

            // Lấy mã tỉnh thành phố từ tên
            $sql = "SELECT MaTTP FROM TINHTP WHERE TenTTP = '$tenThanhPho'";
            $result = $conn->query($sql);
            
            if ($result->num_rows > 0) {
                $row = $result->fetch_assoc();
                $maTTP = $row['MaTTP'];

                // Thêm điểm du lịch vào CSDL
                $sqlInsert = "INSERT INTO DIEMDL (MaDDL, TenDDL, MaTTP, Dactrung) 
                              VALUES ('$maDDL', '$tenDDL', '$maTTP', '$dacTrung')";

                if ($conn->query($sqlInsert) === TRUE) {
                    echo '<div class="message success">✓ Thêm điểm du lịch thành công!</div>';
                } else {
                    echo '<div class="message error">✗ Lỗi: ' . $conn->error . '</div>';
                }
            } else {
                echo '<div class="message error">✗ Không tìm thấy thành phố!</div>';
            }
        }
        ?>

        <!-- FORM THÊM ĐIỂM DU LỊCH -->
        <form method="POST" action="">
            <h2>📋 Thông tin điểm du lịch</h2>

            <div class="form-group">
                <label for="tenthanhpho">Tên thành phố:</label>
                <select id="tenthanhpho" name="tenthanhpho" required>
                    <option value="">-- Chọn thành phố --</option>
                    <?php
                    // Load danh sách thành phố từ CSDL
                    $sql = "SELECT TenTTP FROM TINHTP ORDER BY TenTTP";
                    $result = $conn->query($sql);
                    
                    if ($result->num_rows > 0) {
                        while($row = $result->fetch_assoc()) {
                            echo "<option value='" . $row['TenTTP'] . "'>" . $row['TenTTP'] . "</option>";
                        }
                    }
                    ?>
                </select>
            </div>

            <div class="form-group">
                <label for="maddl">Mã điểm du lịch:</label>
                <input type="text" id="maddl" name="maddl" required placeholder="VD: DDL01">
            </div>

            <div class="form-group">
                <label for="tenddl">Tên điểm du lịch:</label>
                <input type="text" id="tenddl" name="tenddl" required placeholder="VD: Núi bà">
            </div>

            <div class="form-group">
                <label for="dactrung">Đặc trưng:</label>
                <input type="text" id="dactrung" name="dactrung" required placeholder="VD: Leo núi">
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Thêm</button>
                <button type="button" class="btn btn-warning" onclick="window.location.href='index.php'">Về trang chủ</button>
            </div>
        </form>

        <!-- BẢNG DANH SÁCH ĐIỂM DU LỊCH -->
        <h2>📊 Danh sách điểm du lịch hiện có</h2>
        <table>
            <thead>
                <tr>
                    <th>STT</th>
                    <th>Mã điểm DL</th>
                    <th>Tên điểm du lịch</th>
                    <th>Thành phố</th>
                    <th>Đặc trưng</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT d.MaDDL, d.TenDDL, t.TenTTP, d.Dactrung 
                        FROM DIEMDL d 
                        INNER JOIN TINHTP t ON d.MaTTP = t.MaTTP 
                        ORDER BY d.MaDDL";
                $result = $conn->query($sql);
                $stt = 1;

                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . $stt++ . "</td>";
                        echo "<td>" . $row['MaDDL'] . "</td>";
                        echo "<td>" . $row['TenDDL'] . "</td>";
                        echo "<td>" . $row['TenTTP'] . "</td>";
                        echo "<td>" . $row['Dactrung'] . "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='5' style='text-align:center'>Chưa có điểm du lịch nào</td></tr>";
                }

                $conn->close();
                ?>
            </tbody>
        </table>
    </div>
</body>
</html>
