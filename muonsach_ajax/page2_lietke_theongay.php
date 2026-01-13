<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>2. Dùng kỹ thuật lập trình Ajax để liệt kê những cuốn sách được mượn theo ngày (2.0 điểm)</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
    <div class="container">
        <h2>2. Dùng kỹ thuật lập trình Ajax để liệt kê những cuốn sách được mượn theo ngày (2.0 điểm)</h2>
        
        <!-- ============================================
             FORM CHỌN NGÀY
             ============================================ -->
        <div class="form-group" style="text-align: center; margin: 30px 0;">
            <label style="width: auto; margin-right: 10px;">Ngày:</label>
            <input type="date" id="ngaymuon" value="2018-05-22">
        </div>
        
        <h3 style="text-align: center;">Những cuốn sách được mượn</h3>
        
        <!-- ============================================
             BẢNG HIỂN THỊ SÁCH ĐƯỢC MƯỢN
             ============================================ -->
        <table>
            <thead>
                <tr>
                    <th>STT</th>
                    <th>Mã sách</th>
                    <th>Tựa đề</th>
                </tr>
            </thead>
            <tbody id="tableSachMuon">
                <tr><td colspan="3">Vui lòng chọn ngày</td></tr>
            </tbody>
        </table>
        
        <div class="note">
            <strong>Ghi chú:</strong> Khi người dùng chọn ngày thì trang web hiển thị danh sách các cuốn sách được mượn trong ngày, tháng, năm đã chọn.
        </div>
    </div>
    
    <script>
        // ============================================
        // JAVASCRIPT/JQUERY - XỬ LÝ AJAX
        // ============================================
        
        $(document).ready(function() {
            // Load dữ liệu ban đầu với ngày mặc định
            var ngayMacDinh = $('#ngaymuon').val();
            if(ngayMacDinh) {
                loadSachTheoNgay(ngayMacDinh);
            }
            
            // Bắt sự kiện khi thay đổi ngày
            $('#ngaymuon').change(function() {
                var ngay = $(this).val();
                if(ngay) {
                    loadSachTheoNgay(ngay);
                } else {
                    $('#tableSachMuon').html('<tr><td colspan="3">Vui lòng chọn ngày</td></tr>');
                }
            });
        });
        
        // Hàm load danh sách sách được mượn theo ngày bằng Ajax
        function loadSachTheoNgay(ngay) {
            $.ajax({
                url: 'page2_ajax.php',
                type: 'POST',
                data: {
                    action: 'loadSachTheoNgay',
                    ngay: ngay
                },
                success: function(response) {
                    $('#tableSachMuon').html(response);
                },
                error: function() {
                    $('#tableSachMuon').html('<tr><td colspan="3">Lỗi khi tải dữ liệu</td></tr>');
                }
            });
        }
    </script>
</body>
</html>
