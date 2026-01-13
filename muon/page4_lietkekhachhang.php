<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trang liệt kê khách hàng</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
    <div class="container">
        <h2>4. Trang liệt kê khách hàng (dùng kỹ thuật lập trình Ajax) (1.5 điểm) (G2.1, G2.2, G3.1, G3.2)</h2>
        
        <div class="form-group">
            <label>Số lượng khách hàng:</label>
            <input type="number" id="soluong" placeholder="Nhập số lượng và nhấn Enter" min="1">
        </div>

        <h3 style="text-align: center;">3 khách hàng có số tiền thuê nhiều nhất</h3>
        <table>
            <thead>
                <tr>
                    <th>STT</th>
                    <th>Mã khách hàng</th>
                    <th>Tên khách hàng</th>
                    <th>Tổng tiền thuê</th>
                </tr>
            </thead>
            <tbody id="tableKhachHang">
                <tr><td colspan="4">Nhập số lượng khách hàng và nhấn Enter</td></tr>
            </tbody>
        </table>

        <div class="note">
            <strong>Ghi chú:</strong> Khi người dùng nhập số lượng khách hàng vào textfield và nhấn phím "Enter" thì chương trình hiển thị danh sách các khách hàng có số tiền thuê cao nhất được sắp xếp giảm dần vào bảng bên dưới.
        </div>
    </div>

    <script>
        $(document).ready(function() {
            // Bắt sự kiện nhấn Enter trong ô nhập số lượng
            $('#soluong').keypress(function(e) {
                if(e.which == 13) { // Phím Enter có mã 13
                    var soluong = $(this).val();
                    if(soluong && soluong > 0) {
                        loadTopKhachHang(soluong);
                    } else {
                        alert('Vui lòng nhập số lượng hợp lệ!');
                    }
                }
            });
        });

        // Load danh sách top khách hàng theo tiền thuê
        function loadTopKhachHang(soluong) {
            $.ajax({
                url: 'page4_ajax.php',
                type: 'POST',
                data: {action: 'loadTopKhachHang', soluong: soluong},
                success: function(response) {
                    $('#tableKhachHang').html(response);
                    // Cập nhật tiêu đề bảng
                    $('h3').text(soluong + ' khách hàng có số tiền thuê nhiều nhất');
                },
                error: function() {
                    $('#tableKhachHang').html('<tr><td colspan="4">Lỗi khi tải dữ liệu</td></tr>');
                }
            });
        }
    </script>
</body>
</html>
