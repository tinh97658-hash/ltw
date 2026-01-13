<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trang liệt thông tin phòng của khách hàng</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
    <div class="container">
        <h2>5. Trang liệt thông tin phòng của khách hàng (Dùng kỹ thuật lập trình Ajax) (2.0 điểm) (G2.1, G2.2, G3.1, G3.2)</h2>
        
        <div class="form-group">
            <label>Tên khách hàng:</label>
            <select id="tenkhachhang">
                <option value="">-- Chọn khách hàng --</option>
            </select>
        </div>

        <div class="form-group">
            <label>Mã hóa đơn:</label>
            <select id="mahoadon">
                <option value="">-- Chọn hóa đơn --</option>
            </select>
        </div>

        <h3>Danh sách các phòng trong hóa đơn</h3>
        <table>
            <thead>
                <tr>
                    <th>STT</th>
                    <th>Mã phòng</th>
                    <th>Loại phòng</th>
                </tr>
            </thead>
            <tbody id="tablePhong">
                <tr><td colspan="3">Vui lòng chọn khách hàng và hóa đơn</td></tr>
            </tbody>
        </table>

        <div class="note">
            <strong>Ghi chú:</strong> Liệt kê các khách hàng vào combobox, khi chọn tên khách hàng từ combox "Tên khách hàng" thì chương trình liệt kê các hóa đơn của khách hàng đã chọn vào combobox mã hóa đơn. Khi chọn hóa đơn trong combox "Mã hóa đơn" thì liệt kê danh sách các phòng của hóa đơn được chọn vào 1 bảng nằm bên dưới.
        </div>
    </div>

    <script>
        $(document).ready(function() {
            // Load danh sách khách hàng khi trang được tải
            loadKhachHang();
            
            // Khi chọn khách hàng, load danh sách hóa đơn của khách hàng đó
            $('#tenkhachhang').change(function() {
                var makh = $(this).val();
                if(makh) {
                    loadHoaDon(makh);
                } else {
                    $('#mahoadon').html('<option value="">-- Chọn hóa đơn --</option>');
                    $('#tablePhong').html('<tr><td colspan="3">Vui lòng chọn khách hàng</td></tr>');
                }
            });
            
            // Khi chọn hóa đơn, load danh sách phòng của hóa đơn đó
            $('#mahoadon').change(function() {
                var mahd = $(this).val();
                if(mahd) {
                    loadPhong(mahd);
                } else {
                    $('#tablePhong').html('<tr><td colspan="3">Vui lòng chọn hóa đơn</td></tr>');
                }
            });
        });

        // Load danh sách khách hàng
        function loadKhachHang() {
            $.ajax({
                url: 'page5_ajax.php',
                type: 'POST',
                data: {action: 'loadKhachHang'},
                success: function(response) {
                    $('#tenkhachhang').html(response);
                }
            });
        }

        // Load danh sách hóa đơn theo khách hàng
        function loadHoaDon(makh) {
            $.ajax({
                url: 'page5_ajax.php',
                type: 'POST',
                data: {action: 'loadHoaDon', makh: makh},
                success: function(response) {
                    $('#mahoadon').html(response);
                    $('#tablePhong').html('<tr><td colspan="3">Vui lòng chọn hóa đơn</td></tr>');
                }
            });
        }

        // Load danh sách phòng theo hóa đơn
        function loadPhong(mahd) {
            $.ajax({
                url: 'page5_ajax.php',
                type: 'POST',
                data: {action: 'loadPhong', mahd: mahd},
                success: function(response) {
                    $('#tablePhong').html(response);
                }
            });
        }
    </script>
</body>
</html>
