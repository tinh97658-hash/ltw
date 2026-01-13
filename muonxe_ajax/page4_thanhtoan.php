<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>4. Trang thanh toán công việc bảo dưỡng của xe (4.0 điểm)</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
    <div class="container">
        <h2>4. Trang thanh toán công việc bảo dưỡng của xe (dùng kỹ thuật lập trình ajax) (4.0 điểm)</h2>
        
        <!-- ============================================
             FORM THANH TOÁN
             ============================================ -->
        <div style="border: 2px solid #ccc; padding: 20px; border-radius: 5px;">
            <h3 style="text-align: center; margin-top: 0;">Thanh toán</h3>
            
            <div class="form-group">
                <label>Số xe:</label>
                <select id="soxe">
                    <option value="">-- Chọn số xe --</option>
                </select>
            </div>
            
            <div class="form-group">
                <label>Ngày nhận xe:</label>
                <input type="date" id="ngaynhan" readonly style="background-color: #f0f0f0;">
            </div>
            
            <div class="form-group">
                <label>Thành tiền:</label>
                <input type="number" id="thanhtien" readonly style="background-color: #f0f0f0;">
            </div>
            
            <h3>Danh sách công việc</h3>
            <table>
                <thead>
                    <tr>
                        <th>Tên công việc</th>
                        <th>Đơn giá</th>
                        <th>Chức năng</th>
                    </tr>
                </thead>
                <tbody id="tableCongViec">
                    <tr><td colspan="3">Vui lòng chọn số xe</td></tr>
                </tbody>
            </table>
            
            <div style="text-align: center; margin-top: 20px;">
                <button type="button" onclick="thanhToan()">Thanh toán</button>
            </div>
        </div>
        
        <div id="message" style="margin-top: 15px;"></div>
        
        <div class="note">
            <strong>Ghi chú:</strong> Liệt kê từ CSDL các xe được bảo dưỡng đưa vào combobox "Số xe" dựa theo thông tin ở field "Ngày nhận xe". Khi chọn số xe sẽ hiển thị các công việc trong đợt bảo dưỡng của xe (dùng ajax). Khi nhấn nút "Xóa" thì xóa công việc đó ra khỏi đợt bảo dưỡng (dùng ajax). Khi nhấn nút "Thanh toán" thì sẽ cập nhật ngày hệ thống (ngày trả xe (NGAYTRA)) và thêm giá trị THANHTIEN (bằng tổng DONGIA các công việc trong đợt bảo dưỡng) vào bảng BAODLUONG.
        </div>
    </div>
    
    <script>
        // ============================================
        // JAVASCRIPT/JQUERY - XỬ LÝ AJAX
        // ============================================
        
        $(document).ready(function() {
            // Load danh sách xe đang bảo dưỡng
            loadXeBaoDuong();
            
            // Bắt sự kiện khi chọn số xe
            $('#soxe').change(function() {
                var soxe = $(this).val();
                if(soxe) {
                    loadCongViec(soxe);
                } else {
                    $('#tableCongViec').html('<tr><td colspan="3">Vui lòng chọn số xe</td></tr>');
                    $('#ngaynhan').val('');
                    $('#thanhtien').val('');
                }
            });
        });
        
        // Hàm load danh sách xe đang bảo dưỡng (chưa thanh toán)
        function loadXeBaoDuong() {
            $.ajax({
                url: 'page4_ajax.php',
                type: 'POST',
                data: {action: 'loadXeBaoDuong'},
                success: function(response) {
                    $('#soxe').html('<option value="">-- Chọn số xe --</option>' + response);
                }
            });
        }
        
        // Hàm load danh sách công việc của xe
        function loadCongViec(soxe) {
            $.ajax({
                url: 'page4_ajax.php',
                type: 'POST',
                data: {
                    action: 'loadCongViec',
                    soxe: soxe
                },
                success: function(response) {
                    var data = JSON.parse(response);
                    $('#ngaynhan').val(data.ngaynhan);
                    $('#thanhtien').val(data.thanhtien);
                    $('#tableCongViec').html(data.table);
                }
            });
        }
        
        // Hàm xóa công việc
        function xoaCongViec(mabd, macv) {
            if(confirm('Bạn có chắc muốn xóa công việc này?')) {
                $.ajax({
                    url: 'page4_ajax.php',
                    type: 'POST',
                    data: {
                        action: 'xoaCongViec',
                        mabd: mabd,
                        macv: macv
                    },
                    success: function(response) {
                        if(response.trim() === 'success') {
                            var soxe = $('#soxe').val();
                            loadCongViec(soxe);
                        } else {
                            alert('Lỗi: ' + response);
                        }
                    }
                });
            }
        }
        
        // Hàm thanh toán
        function thanhToan() {
            var soxe = $('#soxe').val();
            var thanhtien = $('#thanhtien').val();
            
            if(!soxe) {
                alert('Vui lòng chọn số xe!');
                return;
            }
            
            if(!thanhtien || thanhtien == 0) {
                alert('Chưa có công việc nào để thanh toán!');
                return;
            }
            
            if(confirm('Xác nhận thanh toán ' + thanhtien + ' VNĐ?')) {
                $.ajax({
                    url: 'page4_ajax.php',
                    type: 'POST',
                    data: {
                        action: 'thanhToan',
                        soxe: soxe,
                        thanhtien: thanhtien
                    },
                    success: function(response) {
                        if(response.trim() === 'success') {
                            $('#message').html('<div class="message success">Thanh toán thành công!</div>');
                            loadXeBaoDuong();
                            $('#soxe').val('');
                            $('#ngaynhan').val('');
                            $('#thanhtien').val('');
                            $('#tableCongViec').html('<tr><td colspan="3">Vui lòng chọn số xe</td></tr>');
                            setTimeout(function() {
                                $('#message').html('');
                            }, 3000);
                        } else {
                            $('#message').html('<div class="message error">' + response + '</div>');
                        }
                    }
                });
            }
        }
    </script>
</body>
</html>
