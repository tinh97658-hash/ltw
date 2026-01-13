<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>5. Liệt kê số xe (SOXE) có số lần bảo dưỡng (1.0 điểm)</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
    <div class="container">
        <h2>5. Liệt kê số xe (SOXE) có số lần bảo dưỡng được nhập vào từ textfield (dùng kỹ thuật lập trình Ajax) (1.0 điểm)</h2>
        
        <!-- ============================================
             FORM NHẬP SỐ LẦN BẢO DƯỠNG
             ============================================ -->
        <div class="form-group" style="text-align: center; margin: 30px 0;">
            <label style="width: auto; margin-right: 10px;">Chọn số lần bảo dưỡng:</label>
            <input type="number" id="solan" placeholder="10" min="0" style="width: 150px;">
        </div>
        
        <h3 style="text-align: center;">Liệt kê</h3>
        
        <!-- ============================================
             BẢNG HIỂN THỊ KẾT QUẢ
             ============================================ -->
        <table>
            <thead>
                <tr>
                    <th>Họ tên khách hàng</th>
                    <th>Số xe</th>
                    <th>Số lần bảo dưỡng</th>
                </tr>
            </thead>
            <tbody id="tableXe">
                <tr><td colspan="3">Nhập số lần bảo dưỡng và nhấn Enter</td></tr>
            </tbody>
        </table>
        
        <div class="note">
            <strong>Ghi chú:</strong> Khi người dùng nhập số lượng cần liệt kê vào textfield và nhấn phím "Enter" thì chương trình liệt kê số xe (SOXE) và họ tên khách hàng (chủ xe) có số lần bảo dưỡng lớn hơn số nhập ở textfield và hiển thị bảng năm bên dưới.
        </div>
    </div>
    
    <script>
        // ============================================
        // JAVASCRIPT/JQUERY - XỬ LÝ AJAX
        // ============================================
        
        $(document).ready(function() {
            // Bắt sự kiện nhấn Enter trong ô nhập số lần
            $('#solan').keypress(function(e) {
                if(e.which == 13) { // Phím Enter có mã 13
                    var solan = $(this).val();
                    if(solan !== '' && solan >= 0) {
                        loadXeTheoBaoDuong(solan);
                    } else {
                        alert('Vui lòng nhập số lần bảo dưỡng hợp lệ!');
                    }
                }
            });
        });
        
        // Hàm load danh sách xe theo số lần bảo dưỡng
        function loadXeTheoBaoDuong(solan) {
            $.ajax({
                url: 'page5_ajax.php',
                type: 'POST',
                data: {
                    action: 'loadXeTheoBaoDuong',
                    solan: solan
                },
                success: function(response) {
                    $('#tableXe').html(response);
                },
                error: function() {
                    $('#tableXe').html('<tr><td colspan="3">Lỗi khi tải dữ liệu</td></tr>');
                }
            });
        }
    </script>
</body>
</html>
