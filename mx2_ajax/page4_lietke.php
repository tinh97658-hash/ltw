<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trang 4: Liệt kê thuê xe (Ajax)</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
    <div class="container">
        <h1>📋 LIỆT KÊ THUÊ XE THEO NGÀY</h1>
        <div class="subtitle">Trang 4 (1.5 điểm) - G2.1, G2.2, G3.1, G3.2 - Sử dụng Ajax</div>

        <!-- FORM NHẬP NGÀY -->
        <div class="search-box">
            <h2>📅 Chọn ngày</h2>
            <p style="margin: 10px 0; color: #666; font-style: italic;">
                💡 Nhập ngày và nhấn phím <strong>Enter</strong> để tìm kiếm các khách hàng thuê xe vào ngày đã nhập nhưng chưa trả xe
            </p>
            
            <div style="margin-top: 20px;">
                <label for="chonNgay">Chọn ngày:</label>
                <input type="date" id="chonNgay" name="chonNgay">
            </div>
        </div>

        <!-- PHẦN HIỂN THỊ KẾT QUẢ -->
        <div id="resultContainer" style="display: none;">
            <h2>📊 Kết quả tìm kiếm</h2>
            <div id="searchMessage" class="message info" style="display: none;"></div>
            <table id="resultTable">
                <thead>
                    <tr>
                        <th>STT</th>
                        <th>Họ tên khách hàng</th>
                        <th>Số xe</th>
                        <th>Tên xe</th>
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
            // XỬ LÝ SỰ KIỆN NHẤN PHÍM ENTER
            // =====================================================
            $('#chonNgay').on('keypress', function(e) {
                // Kiểm tra nếu là phím Enter (keyCode = 13)
                if (e.keyCode === 13) {
                    e.preventDefault(); // Ngăn hành vi mặc định
                    
                    var ngay = $(this).val();
                    
                    if (ngay === '') {
                        alert('Vui lòng chọn ngày!');
                        return;
                    }
                    
                    // Gọi Ajax để tìm kiếm
                    searchRentals(ngay);
                }
            });

            // =====================================================
            // HÀM TÌM KIẾM THUÊ XE BẰNG AJAX
            // =====================================================
            function searchRentals(ngay) {
                // Hiển thị loading
                $('#resultBody').html('<tr><td colspan="4" class="loading">Đang tìm kiếm</td></tr>');
                $('#resultContainer').show();
                
                $.ajax({
                    url: 'page4_ajax.php',
                    type: 'POST',
                    data: {
                        action: 'search',
                        ngay: ngay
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
                                    html += '<td>' + item.TENKH + '</td>';
                                    html += '<td>' + item.SOXE + '</td>';
                                    html += '<td>' + item.TENXE + '</td>';
                                    html += '</tr>';
                                });
                                
                                $('#resultBody').html(html);
                                $('#searchMessage').hide();
                                
                                // Hiển thị thông báo tìm thấy
                                $('#searchMessage')
                                    .removeClass('error')
                                    .addClass('info')
                                    .text('✓ Tìm thấy ' + response.data.length + ' khách hàng thuê xe vào ngày ' + formatDate(ngay) + ' (chưa trả)')
                                    .show();
                                    
                            } else {
                                // Không tìm thấy
                                $('#resultBody').html('<tr><td colspan="4" style="text-align:center; color:#999;">Không tìm thấy khách hàng nào thuê xe vào ngày này</td></tr>');
                                
                                $('#searchMessage')
                                    .removeClass('info')
                                    .addClass('error')
                                    .text('✗ Không có khách hàng nào thuê xe vào ngày ' + formatDate(ngay) + ' (hoặc đã trả hết)')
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
