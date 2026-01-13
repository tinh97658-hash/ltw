<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>5. Liệt kê những độc giả đã mượn tất cả những cuốn sách trong thư viện (2.0 điểm)</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
    <div class="container">
        <h2>5. Liệt kê những độc giả đã mượn tất cả những cuốn sách trong thư viện (2.0 điểm)</h2>
        
        <!-- ============================================
             BẢNG HIỂN THỊ ĐỘC GIẢ ĐÃ MƯỢN TẤT CẢ SÁCH
             ============================================ -->
        <h3>Danh sách những độc giả</h3>
        <table>
            <thead>
                <tr>
                    <th>STT</th>
                    <th>Tên độc giả</th>
                </tr>
            </thead>
            <tbody id="tableDocGia">
                <tr><td colspan="2">Đang tải dữ liệu...</td></tr>
            </tbody>
        </table>
        
        <div class="note">
            <strong>Ghi chú:</strong> Tìm những độc giả đã mượn TẤT CẢ các cuốn sách trong thư viện. Đây là phép chia (division) trong đại số quan hệ.
        </div>
    </div>
    
    <script>
        // ============================================
        // JAVASCRIPT/JQUERY - XỬ LÝ AJAX
        // ============================================
        
        $(document).ready(function() {
            // Load danh sách độc giả đã mượn tất cả sách
            loadDocGiaMuonHetSach();
        });
        
        // Hàm load danh sách độc giả đã mượn tất cả sách
        function loadDocGiaMuonHetSach() {
            $.ajax({
                url: 'page5_ajax.php',
                type: 'POST',
                data: {action: 'loadDocGiaMuonHetSach'},
                success: function(response) {
                    $('#tableDocGia').html(response);
                },
                error: function() {
                    $('#tableDocGia').html('<tr><td colspan="2">Lỗi khi tải dữ liệu</td></tr>');
                }
            });
        }
    </script>
</body>
</html>
