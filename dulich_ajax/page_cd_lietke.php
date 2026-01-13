<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Câu c+d: Liệt kê điểm du lịch</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
    <div class="container">
        <h1>📋 LIỆT KÊ ĐIỂM DU LỊCH</h1>
        <div class="subtitle">Câu c (2.5 điểm) + Câu d (2.0 điểm) - Sử dụng Ajax</div>

        <!-- PHẦN C: BẢNG LIỆT KÊ ĐIỂM DU LỊCH -->
        <h2>📊 Danh sách điểm du lịch</h2>
        <div id="tableContainer">
            <table id="danhSachDiemDL">
                <thead>
                    <tr>
                        <th>STT</th>
                        <th>Mã điểm du lịch</th>
                        <th>Tên điểm du lịch</th>
                        <th>Tên thành phố</th>
                        <th>Đặc trưng</th>
                        <th>Chức năng</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    include 'conn.php';
                    
                    $sql = "SELECT d.MaDDL, d.TenDDL, t.TenTTP, t.MaTTP, d.Dactrung 
                            FROM DIEMDL d 
                            INNER JOIN TINHTP t ON d.MaTTP = t.MaTTP 
                            ORDER BY d.MaDDL";
                    $result = $conn->query($sql);
                    $stt = 1;

                    if ($result->num_rows > 0) {
                        while($row = $result->fetch_assoc()) {
                            echo "<tr id='row_" . $row['MaDDL'] . "'>";
                            echo "<td>" . $stt++ . "</td>";
                            echo "<td>" . $row['MaDDL'] . "</td>";
                            echo "<td>" . $row['TenDDL'] . "</td>";
                            echo "<td>" . $row['TenTTP'] . "</td>";
                            echo "<td>" . $row['Dactrung'] . "</td>";
                            echo "<td>";
                            echo "<button class='btn btn-info btn-view' data-maddl='" . $row['MaDDL'] . "'>View</button> ";
                            echo "<button class='btn btn-danger btn-delete' data-maddl='" . $row['MaDDL'] . "'>Delete</button>";
                            echo "</td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='6' style='text-align:center'>Chưa có điểm du lịch nào</td></tr>";
                    }

                    $conn->close();
                    ?>
                </tbody>
            </table>
        </div>

        <!-- PHẦN D: FORM CHI TIẾT CẬP NHẬT -->
        <div id="detailForm" class="detail-view" style="display: none;">
            <h3>📝 Thông tin chi tiết điểm du lịch</h3>
            
            <div class="form-group">
                <label>Mã điểm du lịch:</label>
                <input type="text" id="edit_maddl" readonly>
            </div>

            <div class="form-group">
                <label>Tên điểm du lịch:</label>
                <input type="text" id="edit_tenddl">
            </div>

            <div class="form-group">
                <label>Tên thành phố:</label>
                <select id="edit_thanhpho">
                    <!-- Load từ database -->
                </select>
            </div>

            <div class="form-group">
                <label>Đặc trưng:</label>
                <input type="text" id="edit_dactrung">
            </div>

            <div class="form-actions">
                <button class="btn btn-success" id="btnUpdate">Update</button>
                <button class="btn btn-warning" id="btnCancel">Hủy</button>
            </div>
        </div>

        <div class="form-actions mt-20">
            <button type="button" class="btn btn-warning" onclick="window.location.href='index.php'">Về trang chủ</button>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            // =====================================================
            // XỬ LÝ NÚT DELETE - XÓA ĐIỂM DU LỊCH (AJAX)
            // =====================================================
            $(document).on('click', '.btn-delete', function() {
                var maDDL = $(this).data('maddl');
                
                if (confirm('Bạn có chắc muốn xóa điểm du lịch ' + maDDL + '?')) {
                    $.ajax({
                        url: 'page_cd_ajax.php',
                        type: 'POST',
                        data: {
                            action: 'delete',
                            maddl: maDDL
                        },
                        dataType: 'json',
                        success: function(response) {
                            if (response.success) {
                                // Ẩn dòng và nút
                                $('#row_' + maDDL).fadeOut(500, function() {
                                    $(this).remove();
                                    // Cập nhật lại số thứ tự
                                    updateSTT();
                                });
                                alert(response.message);
                            } else {
                                alert('Lỗi: ' + response.message);
                            }
                        },
                        error: function() {
                            alert('Lỗi khi xóa điểm du lịch!');
                        }
                    });
                }
            });

            // =====================================================
            // XỬ LÝ NÚT VIEW - HIỂN THỊ CHI TIẾT (AJAX)
            // =====================================================
            $(document).on('click', '.btn-view', function() {
                var maDDL = $(this).data('maddl');
                
                $.ajax({
                    url: 'page_cd_ajax.php',
                    type: 'POST',
                    data: {
                        action: 'view',
                        maddl: maDDL
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            // Hiển thị form chi tiết
                            $('#edit_maddl').val(response.data.MaDDL);
                            $('#edit_tenddl').val(response.data.TenDDL);
                            $('#edit_dactrung').val(response.data.Dactrung);
                            
                            // Load danh sách thành phố vào dropdown
                            loadThanhPho(response.data.MaTTP);
                            
                            // Hiển thị form
                            $('#detailForm').slideDown();
                            
                            // Scroll đến form
                            $('html, body').animate({
                                scrollTop: $('#detailForm').offset().top - 20
                            }, 500);
                        } else {
                            alert('Lỗi: ' + response.message);
                        }
                    },
                    error: function() {
                        alert('Lỗi khi tải thông tin điểm du lịch!');
                    }
                });
            });

            // =====================================================
            // LOAD DANH SÁCH THÀNH PHỐ VÀO DROPDOWN
            // =====================================================
            function loadThanhPho(selectedMaTTP) {
                $.ajax({
                    url: 'page_cd_ajax.php',
                    type: 'POST',
                    data: {
                        action: 'load_thanhpho'
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            var options = '<option value="">-- Chọn thành phố --</option>';
                            response.data.forEach(function(tp) {
                                var selected = (tp.MaTTP == selectedMaTTP) ? 'selected' : '';
                                options += '<option value="' + tp.MaTTP + '" ' + selected + '>' + tp.TenTTP + '</option>';
                            });
                            $('#edit_thanhpho').html(options);
                        }
                    }
                });
            }

            // =====================================================
            // XỬ LÝ NÚT UPDATE - CẬP NHẬT THÔNG TIN (AJAX)
            // =====================================================
            $('#btnUpdate').click(function() {
                var maDDL = $('#edit_maddl').val();
                var tenDDL = $('#edit_tenddl').val();
                var maTTP = $('#edit_thanhpho').val();
                var dacTrung = $('#edit_dactrung').val();

                if (!tenDDL || !maTTP || !dacTrung) {
                    alert('Vui lòng nhập đầy đủ thông tin!');
                    return;
                }

                $.ajax({
                    url: 'page_cd_ajax.php',
                    type: 'POST',
                    data: {
                        action: 'update',
                        maddl: maDDL,
                        tenddl: tenDDL,
                        mattp: maTTP,
                        dactrung: dacTrung
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            alert(response.message);
                            // Reload trang để cập nhật bảng
                            location.reload();
                        } else {
                            alert('Lỗi: ' + response.message);
                        }
                    },
                    error: function() {
                        alert('Lỗi khi cập nhật điểm du lịch!');
                    }
                });
            });

            // =====================================================
            // XỬ LÝ NÚT HỦY
            // =====================================================
            $('#btnCancel').click(function() {
                $('#detailForm').slideUp();
            });

            // =====================================================
            // CẬP NHẬT LẠI SỐ THỨ TỰ SAU KHI XÓA
            // =====================================================
            function updateSTT() {
                $('#danhSachDiemDL tbody tr').each(function(index) {
                    $(this).find('td:first').text(index + 1);
                });
            }
        });
    </script>
</body>
</html>
