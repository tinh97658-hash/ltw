<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>4. Liệt kê những độc giả vào một combobox (2.0 điểm)</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
    <div class="container">
        <h2>4. Liệt kê những độc giả vào một combobox, sau đó dùng kỹ thuật lập trình Ajax để liệt kê những cuốn sách mà độc giả này đã mượn vào một bảng năm bên dưới (2.0 điểm)</h2>
        
        <!-- ============================================
             DROPDOWN CHỌN ĐỘC GIẢ
             ============================================ -->
        <div class="form-group" style="margin: 30px 0;">
            <label>Tên độc giả:</label>
            <select id="docgia">
                <option value="">-- Chọn độc giả --</option>
            </select>
        </div>
        
        <h3>Danh sách các sách đã mượn</h3>
        
        <!-- ============================================
             BẢNG HIỂN THỊ SÁCH ĐÃ MƯỢN
             ============================================ -->
        <table>
            <thead>
                <tr>
                    <th>STT</th>
                    <th>Tên sách</th>
                </tr>
            </thead>
            <tbody id="tableSachDaMuon">
                <tr><td colspan="2">Vui lòng chọn độc giả</td></tr>
            </tbody>
        </table>
    </div>
    
    <script>
        // ============================================
        // JAVASCRIPT/JQUERY - XỬ LÝ AJAX
        // ============================================
        
        $(document).ready(function() {
            // Load danh sách độc giả vào dropdown
            loadDocGia();
            
            // Bắt sự kiện khi chọn độc giả
            $('#docgia').change(function() {
                var madocgia = $(this).val();
                if(madocgia) {
                    loadSachDaMuon(madocgia);
                } else {
                    $('#tableSachDaMuon').html('<tr><td colspan="2">Vui lòng chọn độc giả</td></tr>');
                }
            });
        });
        
        // Hàm load danh sách độc giả vào dropdown
        function loadDocGia() {
            $.ajax({
                url: 'page4_ajax.php',
                type: 'POST',
                data: {action: 'loadDocGia'},
                success: function(response) {
                    $('#docgia').append(response);
                }
            });
        }
        
        // Hàm load danh sách sách đã mượn của độc giả
        function loadSachDaMuon(madocgia) {
            $.ajax({
                url: 'page4_ajax.php',
                type: 'POST',
                data: {
                    action: 'loadSachDaMuon',
                    madocgia: madocgia
                },
                success: function(response) {
                    $('#tableSachDaMuon').html(response);
                },
                error: function() {
                    $('#tableSachDaMuon').html('<tr><td colspan="2">Lỗi khi tải dữ liệu</td></tr>');
                }
            });
        }
    </script>
</body>
</html>
