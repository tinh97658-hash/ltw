<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trang 3: Thuê xe (Ajax)</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
    <div class="container">
        <h1>🚗 THUÊ XE</h1>
        <div class="subtitle">Trang 3 (4.0 điểm) - G2.1, G2.2, G3.1, G3.2 - Sử dụng Ajax</div>

        <!-- FORM CHỌN KHÁCH HÀNG VÀ NGÀY THUÊ -->
        <div style="background: #f8f9ff; padding: 20px; border-radius: 10px; margin-bottom: 20px;">
            <div class="form-group">
                <label for="hotenKH">Họ tên khách hàng:</label>
                <select id="hotenKH" name="hotenKH">
                    <option value="">-- Chọn khách hàng --</option>
                    <?php
                    include 'conn.php';
                    $sql = "SELECT MAKH, TENKH FROM KHACHHANG ORDER BY TENKH";
                    $result = $conn->query($sql);
                    
                    if ($result->num_rows > 0) {
                        while($row = $result->fetch_assoc()) {
                            echo "<option value='" . $row['MAKH'] . "'>" . $row['TENKH'] . "</option>";
                        }
                    }
                    $conn->close();
                    ?>
                </select>
            </div>

            <div class="form-group">
                <label for="ngayThue">Ngày thuê xe:</label>
                <input type="date" id="ngayThue" name="ngayThue">
            </div>
        </div>

        <!-- HAI CỘT: XE CHƯA THUÊ VÀ XE ĐANG THUÊ -->
        <div class="two-columns">
            <!-- CỘT TRÁI: DANH SÁCH XE CHƯA THUÊ -->
            <div class="column">
                <h3>📋 Danh sách các xe chưa thuê</h3>
                <table id="tableChuaThue">
                    <thead>
                        <tr>
                            <th>Số xe</th>
                            <th>Tên xe</th>
                            <th>Hãng xe</th>
                            <th>Năm SX</th>
                            <th>Số chỗ</th>
                            <th>Đơn giá thuê</th>
                            <th>Chọn thuê</th>
                        </tr>
                    </thead>
                    <tbody id="bodyChuaThue">
                        <?php
                        include 'conn.php';
                        $sql = "SELECT * FROM XE WHERE TINHTRANG = 0 ORDER BY SOXE";
                        $result = $conn->query($sql);
                        
                        if ($result->num_rows > 0) {
                            while($row = $result->fetch_assoc()) {
                                echo "<tr id='row_chua_" . $row['SOXE'] . "'>";
                                echo "<td>" . $row['SOXE'] . "</td>";
                                echo "<td>" . $row['TENXE'] . "</td>";
                                echo "<td>" . $row['HANGXE'] . "</td>";
                                echo "<td>" . $row['NAMSX'] . "</td>";
                                echo "<td>" . $row['SOCHO'] . "</td>";
                                echo "<td>" . number_format($row['DGTHUE'], 0, ',', '.') . "</td>";
                                echo "<td><button class='btn btn-success btn-thue' data-soxe='" . $row['SOXE'] . "'>Thuê</button></td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='7' style='text-align:center'>Không có xe nào</td></tr>";
                        }
                        $conn->close();
                        ?>
                    </tbody>
                </table>
            </div>

            <!-- CỘT PHẢI: DANH SÁCH XE ĐANG THUÊ -->
            <div class="column">
                <h3>🚙 Danh sách các xe đang thuê</h3>
                <table id="tableDangThue">
                    <thead>
                        <tr>
                            <th>Số xe</th>
                            <th>Tên xe</th>
                            <th>Hãng xe</th>
                            <th>Năm SX</th>
                            <th>Số chỗ</th>
                            <th>Đơn giá thuê</th>
                            <th>Chọn thuê</th>
                        </tr>
                    </thead>
                    <tbody id="bodyDangThue">
                        <?php
                        include 'conn.php';
                        $sql = "SELECT * FROM XE WHERE TINHTRANG = 1 ORDER BY SOXE";
                        $result = $conn->query($sql);
                        
                        if ($result->num_rows > 0) {
                            while($row = $result->fetch_assoc()) {
                                echo "<tr id='row_dang_" . $row['SOXE'] . "'>";
                                echo "<td>" . $row['SOXE'] . "</td>";
                                echo "<td>" . $row['TENXE'] . "</td>";
                                echo "<td>" . $row['HANGXE'] . "</td>";
                                echo "<td>" . $row['NAMSX'] . "</td>";
                                echo "<td>" . $row['SOCHO'] . "</td>";
                                echo "<td>" . number_format($row['DGTHUE'], 0, ',', '.') . "</td>";
                                echo "<td><button class='btn btn-danger btn-khongthue' data-soxe='" . $row['SOXE'] . "'>Không Thuê</button></td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='7' style='text-align:center'>Không có xe nào</td></tr>";
                        }
                        $conn->close();
                        ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="form-actions mt-20">
            <button type="button" class="btn btn-warning" onclick="window.location.href='index.php'">Về trang chủ</button>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            // =====================================================
            // XỬ LÝ NÚT "THUÊ" - CHUYỂN XE TỪ CHƯA THUÊ → ĐANG THUÊ
            // =====================================================
            $(document).on('click', '.btn-thue', function() {
                var soXe = $(this).data('soxe');
                var maKH = $('#hotenKH').val();
                var ngayThue = $('#ngayThue').val();

                // Kiểm tra đã chọn khách hàng và ngày thuê chưa
                if (!maKH) {
                    alert('Vui lòng chọn khách hàng!');
                    return;
                }

                if (!ngayThue) {
                    alert('Vui lòng chọn ngày thuê!');
                    return;
                }

                // Gọi Ajax để thêm vào CSDL
                $.ajax({
                    url: 'page3_ajax.php',
                    type: 'POST',
                    data: {
                        action: 'thue',
                        soxe: soXe,
                        makh: maKH,
                        ngaythue: ngayThue
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            // Xóa xe khỏi bảng chưa thuê
                            $('#row_chua_' + soXe).remove();
                            
                            // Thêm xe vào bảng đang thuê
                            var newRow = '<tr id="row_dang_' + soXe + '">' +
                                '<td>' + response.data.SOXE + '</td>' +
                                '<td>' + response.data.TENXE + '</td>' +
                                '<td>' + response.data.HANGXE + '</td>' +
                                '<td>' + response.data.NAMSX + '</td>' +
                                '<td>' + response.data.SOCHO + '</td>' +
                                '<td>' + response.data.DGTHUE_FORMATTED + '</td>' +
                                '<td><button class="btn btn-danger btn-khongthue" data-soxe="' + soXe + '">Không Thuê</button></td>' +
                                '</tr>';
                            
                            $('#bodyDangThue').append(newRow);
                            
                            alert(response.message);
                        } else {
                            alert('Lỗi: ' + response.message);
                        }
                    },
                    error: function() {
                        alert('Lỗi khi thuê xe!');
                    }
                });
            });

            // =====================================================
            // XỬ LÝ NÚT "KHÔNG THUÊ" - CHUYỂN XE TỪ ĐANG THUÊ → CHƯA THUÊ
            // =====================================================
            $(document).on('click', '.btn-khongthue', function() {
                var soXe = $(this).data('soxe');

                if (!confirm('Bạn có chắc muốn hủy thuê xe ' + soXe + '?')) {
                    return;
                }

                // Gọi Ajax để xóa khỏi CSDL
                $.ajax({
                    url: 'page3_ajax.php',
                    type: 'POST',
                    data: {
                        action: 'khongthue',
                        soxe: soXe
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            // Xóa xe khỏi bảng đang thuê
                            $('#row_dang_' + soXe).remove();
                            
                            // Thêm xe vào bảng chưa thuê
                            var newRow = '<tr id="row_chua_' + soXe + '">' +
                                '<td>' + response.data.SOXE + '</td>' +
                                '<td>' + response.data.TENXE + '</td>' +
                                '<td>' + response.data.HANGXE + '</td>' +
                                '<td>' + response.data.NAMSX + '</td>' +
                                '<td>' + response.data.SOCHO + '</td>' +
                                '<td>' + response.data.DGTHUE_FORMATTED + '</td>' +
                                '<td><button class="btn btn-success btn-thue" data-soxe="' + soXe + '">Thuê</button></td>' +
                                '</tr>';
                            
                            $('#bodyChuaThue').append(newRow);
                            
                            alert(response.message);
                        } else {
                            alert('Lỗi: ' + response.message);
                        }
                    },
                    error: function() {
                        alert('Lỗi khi hủy thuê xe!');
                    }
                });
            });
        });
    </script>
</body>
</html>
