<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Câu e: Tìm Tour theo số điểm du lịch</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
    <div class="container">
        <h1>🔍 TÌM TOUR THEO SỐ ĐIỂM DU LỊCH</h1>
        <div class="subtitle">Câu e (1.5 điểm) - Sử dụng Ajax với kỹ thuật nhấn Tab</div>

        <!-- PHẦN NHẬP SỐ ĐIỂM DU LỊCH -->
        <div class="search-box">
            <h2>📝 Nhập số điểm du lịch</h2>
            <p style="margin: 10px 0; color: #666; font-style: italic;">
                💡 Nhập số điểm du lịch và nhấn phím <strong>Tab</strong> để tìm kiếm các tour có số điểm du lịch <strong>lớn hơn hoặc bằng</strong> số vừa nhập
            </p>
            
            <div style="margin-top: 20px;">
                <label for="soDiemDL">Số điểm du lịch đi qua:</label>
                <input type="number" id="soDiemDL" name="soDiemDL" min="1" placeholder="VD: 3">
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
                        <th>Tên tour</th>
                        <th>Số điểm du lịch</th>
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
            // XỬ LÝ SỰ KIỆN NHẤN PHÍM TAB
            // =====================================================
            $('#soDiemDL').on('keydown', function(e) {
                // Kiểm tra nếu là phím Tab (keyCode = 9)
                if (e.keyCode === 9) {
                    e.preventDefault(); // Ngăn hành vi mặc định của Tab
                    
                    var soDiem = $(this).val();
                    
                    if (soDiem === '' || soDiem < 1) {
                        alert('Vui lòng nhập số điểm du lịch hợp lệ (>= 1)!');
                        return;
                    }
                    
                    // Gọi Ajax để tìm kiếm
                    searchTours(soDiem);
                }
            });

            // =====================================================
            // HÀM TÌM KIẾM TOUR BẰNG AJAX
            // =====================================================
            function searchTours(soDiem) {
                // Hiển thị loading
                $('#resultBody').html('<tr><td colspan="3" class="loading">Đang tìm kiếm</td></tr>');
                $('#resultContainer').show();
                
                $.ajax({
                    url: 'page_e_ajax.php',
                    type: 'POST',
                    data: {
                        action: 'search',
                        sodiem: soDiem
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
                                    html += '<td>' + item.TenTour + '</td>';
                                    html += '<td>' + item.SoDiemDuLich + '</td>';
                                    html += '</tr>';
                                });
                                
                                $('#resultBody').html(html);
                                $('#searchMessage').hide();
                                
                                // Hiển thị thông báo tìm thấy
                                $('#searchMessage')
                                    .removeClass('error')
                                    .addClass('info')
                                    .text('✓ Tìm thấy ' + response.data.length + ' tour có số điểm du lịch >= ' + soDiem)
                                    .show();
                                    
                            } else {
                                // Không tìm thấy
                                $('#resultBody').html('<tr><td colspan="3" style="text-align:center; color:#999;">Không tìm thấy tour nào phù hợp</td></tr>');
                                
                                $('#searchMessage')
                                    .removeClass('info')
                                    .addClass('error')
                                    .text('✗ Không tìm thấy tour nào có số điểm du lịch >= ' + soDiem)
                                    .show();
                            }
                        } else {
                            $('#resultBody').html('<tr><td colspan="3" style="text-align:center; color:red;">Lỗi: ' + response.message + '</td></tr>');
                        }
                    },
                    error: function() {
                        $('#resultBody').html('<tr><td colspan="3" style="text-align:center; color:red;">Lỗi khi tìm kiếm tour!</td></tr>');
                    }
                });
            }

            // =====================================================
            // THÊM SỰ KIỆN ENTER ĐỂ TÌM KIẾM (OPTIONAL)
            // =====================================================
            $('#soDiemDL').on('keypress', function(e) {
                if (e.keyCode === 13) { // Enter key
                    e.preventDefault();
                    
                    var soDiem = $(this).val();
                    
                    if (soDiem === '' || soDiem < 1) {
                        alert('Vui lòng nhập số điểm du lịch hợp lệ (>= 1)!');
                        return;
                    }
                    
                    searchTours(soDiem);
                }
            });
        });
    </script>
</body>
</html>
