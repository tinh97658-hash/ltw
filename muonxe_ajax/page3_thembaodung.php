<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>3. Trang thêm thông tin bảo dưỡng của xe</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
    <div class="container">
        <h2>3. Trang thêm thông tin bảo dưỡng của xe (dùng kỹ thuật lập trình ajax)</h2>
        
        <!-- ============================================
             FORM THÊM BẢO DƯỠNG
             ============================================ -->
        <form id="formBaoDuong">
            <div class="form-group">
                <label>Số xe:</label>
                <input type="text" id="soxe" name="soxe" placeholder="51H-XXX.XX" required>
            </div>
            
            <div class="form-group">
                <label>Họ tên khách hàng:</label>
                <input type="text" id="hotenkh" name="hotenkh" placeholder="Trần Anh Hùng" required>
            </div>
            
            <div class="form-group">
                <label>Mã bảo dưỡng:</label>
                <input type="text" id="mabd" name="mabd" placeholder="BD001" required>
            </div>
            
            <div class="form-group">
                <label>Số KM:</label>
                <input type="number" id="sokm" name="sokm" placeholder="20000">
            </div>
            
            <div class="form-group">
                <label>Nội dung:</label>
                <textarea id="noidung" name="noidung" placeholder="Bảo dưỡng 20000"></textarea>
            </div>
            
            <button type="button" onclick="themBaoDuong()">Thêm</button>
        </form>
        
        <div id="message" style="margin-top: 15px;"></div>
        
        <div class="note">
            <strong>Ghi chú:</strong> Mỗi lần vào bảo dưỡng, nhận viên nhập số xe (SOXE), từ số xe hiển thị ra họ tên khách hàng (chủ xe) được nhập vào. Khi nhấn nút "Thêm" thì sẽ thêm vào CSDL dữ liệu vào thông tin trên các textfield, đồng tin NGAYNHAN lấy ngày hệ thống và để SOKM và THANHTIEN bằng null.
        </div>
    </div>
    
    <script>
        // ============================================
        // JAVASCRIPT/JQUERY - XỬ LÝ AJAX
        // ============================================
        
        $(document).ready(function() {
            // Tự động load tên khách hàng khi nhập số xe
            $('#soxe').blur(function() {
                var soxe = $(this).val();
                if(soxe) {
                    loadKhachHang(soxe);
                }
            });
        });
        
        // Hàm load tên khách hàng dựa vào số xe
        function loadKhachHang(soxe) {
            $.ajax({
                url: 'page3_ajax.php',
                type: 'POST',
                data: {
                    action: 'loadKhachHang',
                    soxe: soxe
                },
                success: function(response) {
                    if(response.trim() !== '') {
                        $('#hotenkh').val(response);
                    } else {
                        $('#hotenkh').val('');
                        alert('Không tìm thấy xe này!');
                    }
                }
            });
        }
        
        // Hàm thêm bảo dưỡng
        function themBaoDuong() {
            var soxe = $('#soxe').val();
            var mabd = $('#mabd').val();
            var sokm = $('#sokm').val();
            var noidung = $('#noidung').val();
            
            if(!soxe || !mabd) {
                alert('Vui lòng nhập đầy đủ thông tin bắt buộc!');
                return;
            }
            
            $.ajax({
                url: 'page3_ajax.php',
                type: 'POST',
                data: {
                    action: 'themBaoDuong',
                    soxe: soxe,
                    mabd: mabd,
                    sokm: sokm,
                    noidung: noidung
                },
                success: function(response) {
                    if(response.trim() === 'success') {
                        $('#message').html('<div class="message success">Thêm bảo dưỡng thành công!</div>');
                        $('#formBaoDuong')[0].reset();
                        setTimeout(function() {
                            $('#message').html('');
                        }, 3000);
                    } else {
                        $('#message').html('<div class="message error">' + response + '</div>');
                    }
                },
                error: function() {
                    $('#message').html('<div class="message error">Lỗi khi thêm dữ liệu</div>');
                }
            });
        }
    </script>
</body>
</html>
