<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trang 5: Liệt kê xe thuê đã trả (Ajax)</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
    <div class="container">
        <h1>📊 LIỆT KÊ XE ĐÃ TRẢ CỦA KHÁCH HÀNG</h1>
        <div class="subtitle">Trang 5 (1.5 điểm) - G2.1, G2.2, G3.1, G3.2 - Sử dụng Ajax</div>

        <!-- FORM CHỌN KHOẢNG THỜI GIAN VÀ KHÁCH HÀNG -->
        <div class="search-box">
            <h2>🔍 Tìm kiếm xe đã trả</h2>
            <p style="margin: 10px 0; color: #666; font-style: italic;">
                💡 Chọn khách hàng từ combobox để liệt kê danh sách các xe mà khách thuê đã trả trong khoảng thời gian <strong>"Từ ngày"</strong> đến <strong>"Đến ngày"</strong>
            </p>
            
            <div style="margin-top: 20px;">
                <label for="tuNgay">Từ ngày:</label>
                <input type="date" id="tuNgay" name="tuNgay">
                
                <label for="denNgay" style="margin-left: 20px;">Đến ngày:</label>
                <input type="date" id="denNgay" name="denNgay">
            </div>

            <div style="margin-top: 20px;">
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
        </div>

        <!-- PHẦN HIỂN THỊ KẾT QUẢ -->
        <div id="resultContainer" style="display: none;">
            <h2>📋 Kết quả tìm kiếm</h2>
            <div id="searchMessage" class="message info" style="display: none;"></div>
            <table id="resultTable">
                <thead>
                    <tr>
                        <th>STT</th>
                        <th>Số xe</th>
                        <th>Tên xe</th>
                        <th>Giá Thuê</th>
                    </tr>
                </thead>
                <tbody id="resultBody">
                    <!-- Dữ liệu sẽ được load bằng Ajax -->
                </tbody>
            </table>
        </div>

        <div class="form-actions mt-20">
            <button type="button" class="btn btn-warning" onclick="window.location.href='index.php'">Về trang chủ</button>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            // =====================================================
            // XỬ LÝ SỰ KIỆN THAY ĐỔI KHÁCH HÀNG
            // =====================================================
            $('#hotenKH').on('change', function() {
                var maKH = $(this).val();
                var tuNgay = $('#tuNgay').val();
                var denNgay = $('#denNgay').val();
                
                if (!maKH) {
                    $('#resultContainer').hide();
                    return;
                }
                
                if (!tuNgay || !denNgay) {
                    alert('Vui lòng chọn khoảng thời gian (Từ ngày - Đến ngày)!');
                    return;
                }
                
                // Kiểm tra ngày hợp lệ
                if (new Date(tuNgay) > new Date(denNgay)) {
                    alert('Ngày bắt đầu phải nhỏ hơn hoặc bằng ngày kết thúc!');
                    return;
                }
                
                // Gọi Ajax để tìm kiếm
                searchReturnedCars(maKH, tuNgay, denNgay);
            });

            // =====================================================
            // XỬ LÝ THAY ĐỔI NGÀY - TỰ ĐỘNG TÌM KIẾM NẾU ĐÃ CHỌN KH
            // =====================================================
            $('#tuNgay, #denNgay').on('change', function() {
                var maKH = $('#hotenKH').val();
                
                if (maKH) {
                    // Tự động search lại nếu đã chọn khách hàng
                    $('#hotenKH').trigger('change');
                }
            });

            // =====================================================
            // HÀM TÌM KIẾM XE ĐÃ TRẢ BẰNG AJAX
            // =====================================================
            function searchReturnedCars(maKH, tuNgay, denNgay) {
                // Hiển thị loading
                $('#resultBody').html('<tr><td colspan="4" class="loading">Đang tìm kiếm</td></tr>');
                $('#resultContainer').show();
                
                $.ajax({
                    url: 'page5_ajax.php',
                    type: 'POST',
                    data: {
                        action: 'search',
                        makh: maKH,
                        tungay: tuNgay,
                        denngay: denNgay
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            if (response.data.length > 0) {
                                // Hiển thị kết quả
                                var html = '';
                                var stt = 1;
                                
                                response.data.forEach(function(item) {
                                    html += '<tr>';
                                    html += '<td>' + stt++ + '</td>';
                                    html += '<td>' + item.SOXE + '</td>';
                                    html += '<td>' + item.TENXE + '</td>';
                                    html += '<td>' + item.GIATHUE_FORMATTED + '</td>';
                                    html += '</tr>';
                                });
                                
                                $('#resultBody').html(html);
                                $('#searchMessage').hide();
                                
                                // Hiển thị thông báo tìm thấy
                                $('#searchMessage')
                                    .removeClass('error')
                                    .addClass('info')
                                    .html('✓ Tìm thấy <strong>' + response.data.length + '</strong> xe mà khách hàng <strong>' + response.tenKH + '</strong> đã thuê và trả trong khoảng từ <strong>' + formatDate(tuNgay) + '</strong> đến <strong>' + formatDate(denNgay) + '</strong>')
                                    .show();
                                    
                            } else {
                                // Không tìm thấy
                                $('#resultBody').html('<tr><td colspan="4" style="text-align:center; color:#999;">Không tìm thấy xe nào</td></tr>');
                                
                                $('#searchMessage')
                                    .removeClass('info')
                                    .addClass('error')
                                    .html('✗ Khách hàng <strong>' + response.tenKH + '</strong> không có xe nào đã trả trong khoảng từ <strong>' + formatDate(tuNgay) + '</strong> đến <strong>' + formatDate(denNgay) + '</strong>')
                                    .show();
                            }
                        } else {
                            $('#resultBody').html('<tr><td colspan="4" style="text-align:center; color:red;">Lỗi: ' + response.message + '</td></tr>');
                        }
                    },
                    error: function() {
                        $('#resultBody').html('<tr><td colspan="4" style="text-align:center; color:red;">Lỗi khi tìm kiếm!</td></tr>');
                    }
                });
            }

            // =====================================================
            // HÀM FORMAT NGÀY
            // =====================================================
            function formatDate(dateString) {
                var parts = dateString.split('-');
                return parts[2] + '/' + parts[1] + '/' + parts[0];
            }
        });
    </script>
</body>
</html>
