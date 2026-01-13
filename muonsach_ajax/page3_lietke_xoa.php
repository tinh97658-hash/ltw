<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>3. Liệt kê các dòng trong quan hệ MUONSACH vào một bảng trên web</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
    <div class="container">
        <h2>3. Liệt kê các dòng trong quan hệ MUONSACH vào một bảng trên web, sau đó dùng kỹ thuật lập trình Ajax để xử lý nút "Xoá"</h2>
        
        <!-- ============================================
             BẢNG HIỂN THỊ QUAN HỆ MUONSACH
             ============================================ -->
        <table>
            <thead>
                <tr>
                    <th>STT</th>
                    <th>Tên độc giả</th>
                    <th>Mã sách</th>
                    <th>Chức năng</th>
                </tr>
            </thead>
            <tbody id="tableMuonSach">
                <tr><td colspan="4">Đang tải dữ liệu...</td></tr>
            </tbody>
        </table>
        
        <div class="note">
            <strong>Ghi chú:</strong> Khi người dùng nhấn chọn nút "Xoá" trên dòng thì trang web vừa xoá dữ liệu tại dòng này trong CSDL đồng thời xoá dòng này trong bảng hiển thị ở hình trên.
        </div>
    </div>
    
    <script>
        // ============================================
        // JAVASCRIPT/JQUERY - XỬ LÝ AJAX
        // ============================================
        
        $(document).ready(function() {
            // Load dữ liệu ban đầu
            loadMuonSach();
        });
        
        // Hàm load danh sách mượn sách
        function loadMuonSach() {
            $.ajax({
                url: 'page3_ajax.php',
                type: 'POST',
                data: {action: 'loadMuonSach'},
                success: function(response) {
                    $('#tableMuonSach').html(response);
                },
                error: function() {
                    $('#tableMuonSach').html('<tr><td colspan="4">Lỗi khi tải dữ liệu</td></tr>');
                }
            });
        }
        
        // Hàm xóa bản ghi mượn sách
        function xoaMuonSach(madocgia, masach) {
            if(confirm('Bạn có chắc muốn xóa bản ghi mượn sách này?')) {
                $.ajax({
                    url: 'page3_ajax.php',
                    type: 'POST',
                    data: {
                        action: 'xoaMuonSach',
                        madocgia: madocgia,
                        masach: masach
                    },
                    success: function(response) {
                        if(response.trim() === 'success') {
                            alert('Xóa thành công!');
                            loadMuonSach(); // Reload lại bảng
                        } else {
                            alert('Lỗi: ' + response);
                        }
                    },
                    error: function() {
                        alert('Lỗi khi xóa dữ liệu');
                    }
                });
            }
        }
    </script>
</body>
</html>
