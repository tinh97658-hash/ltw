<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trang đặt thuê phòng</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
    <div class="container">
        <h2>3. Trang đặt thuê phòng (dùng kỹ thuật lập trình Ajax) (4.0 điểm) (G2.1, G2.2, G3.1, G3.2)</h2>
        
        <div class="form-group">
            <label>Mã hóa đơn:</label>
            <select id="mahoadon">
                <option value="">-- Chọn hóa đơn --</option>
            </select>
        </div>

        <h3>Danh sách các phòng còn trống</h3>
        <table>
            <thead>
                <tr>
                    <th>STT</th>
                    <th>Mã phòng</th>
                    <th>Tên phòng</th>
                    <th>Chức năng</th>
                </tr>
            </thead>
            <tbody id="tablePhongTrong">
                <tr><td colspan="4">Chưa có dữ liệu</td></tr>
            </tbody>
        </table>

        <h3>Danh sách các phòng đã thêm</h3>
        <table>
            <thead>
                <tr>
                    <th>STT</th>
                    <th>Mã phòng</th>
                    <th>Loại phòng</th>
                    <th>Chức năng</th>
                </tr>
            </thead>
            <tbody id="tablePhongDaThem">
                <tr><td colspan="4">Chưa có dữ liệu</td></tr>
            </tbody>
        </table>
    </div>

    <script>
        $(document).ready(function() {
            // Load danh sách hóa đơn
            loadHoaDon();
            
            // Load danh sách phòng trống
            loadPhongTrong();
            
            // Load danh sách phòng đã thêm khi chọn hóa đơn
            $('#mahoadon').change(function() {
                var mahd = $(this).val();
                if(mahd) {
                    loadPhongDaThem(mahd);
                } else {
                    $('#tablePhongDaThem').html('<tr><td colspan="4">Vui lòng chọn hóa đơn</td></tr>');
                }
            });
        });

        // Load danh sách hóa đơn
        function loadHoaDon() {
            $.ajax({
                url: 'page3_ajax.php',
                type: 'POST',
                data: {action: 'loadHoaDon'},
                success: function(response) {
                    $('#mahoadon').html(response);
                }
            });
        }

        // Load danh sách phòng trống
        function loadPhongTrong() {
            $.ajax({
                url: 'page3_ajax.php',
                type: 'POST',
                data: {action: 'loadPhongTrong'},
                success: function(response) {
                    $('#tablePhongTrong').html(response);
                }
            });
        }

        // Load danh sách phòng đã thêm
        function loadPhongDaThem(mahd) {
            $.ajax({
                url: 'page3_ajax.php',
                type: 'POST',
                data: {action: 'loadPhongDaThem', mahd: mahd},
                success: function(response) {
                    $('#tablePhongDaThem').html(response);
                }
            });
        }

        // Thêm phòng vào hóa đơn
        function themPhong(maphong) {
            var mahd = $('#mahoadon').val();
            if(!mahd) {
                alert('Vui lòng chọn hóa đơn!');
                return;
            }

            $.ajax({
                url: 'page3_ajax.php',
                type: 'POST',
                data: {action: 'themPhong', mahd: mahd, maphong: maphong},
                success: function(response) {
                    if(response.trim() === 'success') {
                        loadPhongTrong();
                        loadPhongDaThem(mahd);
                        alert('Thêm phòng thành công!');
                    } else {
                        alert('Lỗi: ' + response);
                    }
                }
            });
        }

        // Xóa phòng khỏi hóa đơn
        function xoaPhong(maphong) {
            var mahd = $('#mahoadon').val();
            if(!mahd) {
                alert('Vui lòng chọn hóa đơn!');
                return;
            }

            if(confirm('Bạn có chắc muốn xóa phòng này?')) {
                $.ajax({
                    url: 'page3_ajax.php',
                    type: 'POST',
                    data: {action: 'xoaPhong', mahd: mahd, maphong: maphong},
                    success: function(response) {
                        if(response.trim() === 'success') {
                            loadPhongTrong();
                            loadPhongDaThem(mahd);
                            alert('Xóa phòng thành công!');
                        } else {
                            alert('Lỗi: ' + response);
                        }
                    }
                });
            }
        }
    </script>
</body>
</html>
