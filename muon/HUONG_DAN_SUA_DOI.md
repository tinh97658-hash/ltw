# HƯỚNG DẪN SỬA ĐỔI CODE ĐỂ LÀM BÀI TƯƠNG TỰ

## 📋 MỤC LỤC
1. [Trang thêm dữ liệu cơ bản (Câu 1, 2)](#1-trang-thêm-dữ-liệu-cơ-bản)
2. [Trang với Ajax (Câu 3, 4, 5)](#2-trang-với-ajax)
3. [File kết nối database](#3-file-kết-nối-database)
4. [File CSS](#4-file-css)
5. [Các lưu ý quan trọng](#5-các-lưu-ý-quan-trọng)

---

## 1. TRANG THÊM DỮ LIỆU CƠ BẢN

### 📄 Áp dụng cho: Câu 1, Câu 2 (page1, page2)

### BƯỚC 1: Đổi Title và Heading
```php
<!-- Trong thẻ <head> -->
<title>Trang thêm [TÊN BẢNG CỦA BẠN]</title>

<!-- Trong body -->
<h2>1. Trang thêm [TÊN CHỨC NĂNG] (điểm) (G2.1, G2.2, G3.1, G3.2)</h2>
```

### BƯỚC 2: Sửa Form HTML
```html
<form id="formTenBang" method="POST" action="">
    <!-- Mỗi trường trong bảng CSDL tạo 1 div.form-group -->
    <div class="form-group">
        <label>Tên hiển thị:</label>
        <input type="text" name="ten_cot_trong_db" placeholder="Gợi ý..." required>
    </div>
    
    <!-- Nếu là dropdown (select) thay vì input: -->
    <div class="form-group">
        <label>Chọn từ danh sách:</label>
        <select name="ten_cot_khoa_ngoai" required>
            <option value="">-- Chọn --</option>
            <?php
            // Code PHP để load dữ liệu từ bảng khác
            ?>
        </select>
    </div>
    
    <button type="submit" name="them">Thêm</button>
</form>
```

**Lưu ý về các loại input:**
- `type="text"` - Chuỗi ký tự thông thường
- `type="number"` - Số
- `type="date"` - Ngày tháng
- `<select>` - Dropdown (dùng cho khóa ngoại)

### BƯỚC 3: Sửa PHP xử lý
```php
<?php
// Kiểm tra submit
if(isset($_POST['them'])) {
    require_once 'conn.php';
    
    // Lấy dữ liệu từ form
    $cot1 = $_POST['ten_name_input_1'];
    $cot2 = $_POST['ten_name_input_2'];
    $cot3 = $_POST['ten_name_input_3'];
    
    // (Tùy chọn) Kiểm tra trùng khóa chính
    $check_sql = "SELECT * FROM TEN_BANG WHERE COT_KHOA_CHINH = '$cot1'";
    $result = $conn->query($check_sql);
    
    if($result->num_rows > 0) {
        echo '<div class="message error">Dữ liệu đã tồn tại!</div>';
    } else {
        // Insert vào database
        $sql = "INSERT INTO TEN_BANG (COT1, COT2, COT3) 
                VALUES ('$cot1', '$cot2', '$cot3')";
        
        if ($conn->query($sql) === TRUE) {
            echo '<div class="message success">Thêm thành công!</div>';
        } else {
            echo '<div class="message error">Lỗi: ' . $conn->error . '</div>';
        }
    }
    
    $conn->close();
}
?>
```

---

## 2. TRANG VỚI AJAX

### 📄 Áp dụng cho: Câu 3, 4, 5 (page3, page4, page5)

### CẤU TRÚC: 2 files
1. **File giao diện** (page3_datphong.php) - HTML + JavaScript/jQuery
2. **File xử lý Ajax** (page3_ajax.php) - PHP xử lý request

### FILE GIAO DIỆN (.php)

```html
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Tên trang</title>
    <link rel="stylesheet" href="style.css">
    <!-- Nhớ include jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
    <div class="container">
        <!-- Các select hoặc input -->
        <select id="dropdown1">
            <option value="">-- Chọn --</option>
        </select>
        
        <!-- Bảng hiển thị dữ liệu -->
        <table>
            <thead>
                <tr>
                    <th>STT</th>
                    <th>Cột 1</th>
                    <th>Cột 2</th>
                </tr>
            </thead>
            <tbody id="tableData">
                <tr><td colspan="3">Chưa có dữ liệu</td></tr>
            </tbody>
        </table>
    </div>

    <script>
        $(document).ready(function() {
            // Load dữ liệu ban đầu
            loadData();
            
            // Bắt sự kiện thay đổi
            $('#dropdown1').change(function() {
                var value = $(this).val();
                loadData(value);
            });
        });
        
        // Hàm load dữ liệu bằng Ajax
        function loadData(param) {
            $.ajax({
                url: 'page_ajax.php',           // File xử lý
                type: 'POST',                   // Phương thức
                data: {                         // Dữ liệu gửi đi
                    action: 'tenHanhDong',
                    param1: param
                },
                success: function(response) {   // Nhận kết quả
                    $('#tableData').html(response);
                }
            });
        }
        
        // Hàm thêm/xóa dữ liệu
        function themDuLieu(id) {
            $.ajax({
                url: 'page_ajax.php',
                type: 'POST',
                data: {action: 'them', id: id},
                success: function(response) {
                    if(response.trim() === 'success') {
                        alert('Thành công!');
                        loadData(); // Reload lại dữ liệu
                    } else {
                        alert('Lỗi: ' + response);
                    }
                }
            });
        }
    </script>
</body>
</html>
```

### FILE XỬ LÝ AJAX (_ajax.php)

```php
<?php
require_once 'conn.php';

// Lấy action từ request
$action = isset($_POST['action']) ? $_POST['action'] : '';

// CASE 1: Load danh sách
if($action == 'loadDanhSach') {
    $sql = "SELECT * FROM TEN_BANG ORDER BY COT";
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        $stt = 1;
        while($row = $result->fetch_assoc()) {
            echo '<tr>';
            echo '<td>'.$stt.'</td>';
            echo '<td>'.$row['COT1'].'</td>';
            echo '<td>'.$row['COT2'].'</td>';
            echo '</tr>';
            $stt++;
        }
    } else {
        echo '<tr><td colspan="3">Không có dữ liệu</td></tr>';
    }
}

// CASE 2: Thêm dữ liệu
elseif($action == 'them') {
    $id = $_POST['id'];
    $sql = "INSERT INTO BANG (COT) VALUES ('$id')";
    
    if ($conn->query($sql) === TRUE) {
        echo 'success';
    } else {
        echo 'Lỗi: ' . $conn->error;
    }
}

// CASE 3: Xóa dữ liệu
elseif($action == 'xoa') {
    $id = $_POST['id'];
    $sql = "DELETE FROM BANG WHERE COT = '$id'";
    
    if ($conn->query($sql) === TRUE) {
        echo 'success';
    } else {
        echo 'Lỗi: ' . $conn->error;
    }
}

$conn->close();
?>
```

---

## 3. FILE KẾT NỐI DATABASE

### 📄 File: conn.php

```php
<?php
// Thông tin kết nối - SỬA ĐỔI THEO MÔI TRƯỜNG CỦA BẠN
$servername = "localhost";      // SỬA: địa chỉ MySQL server
$username = "root";             // SỬA: username MySQL
$password = "";                 // SỬA: password MySQL
$dbname = "ten_database";       // SỬA: tên database của bạn

// Tạo kết nối
$conn = new mysqli($servername, $username, $password, $dbname);

// Kiểm tra kết nối
if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}

// Thiết lập charset UTF-8 (quan trọng cho tiếng Việt)
$conn->set_charset("utf8");
?>
```

---

## 4. FILE CSS

File `style.css` đã có đầy đủ, không cần sửa gì thêm.

Nếu muốn tùy chỉnh màu sắc:
- Màu button: `.btn-add`, `.btn-remove`, `button`
- Màu thông báo: `.success`, `.error`
- Màu bảng: `th`, `td`

---

## 5. CÁC LƯU Ý QUAN TRỌNG

### ✅ CHECKLIST KHI LÀM BÀI MỚI:

1. **Phân tích đề bài:**
   - [ ] Xác định các bảng trong CSDL
   - [ ] Xác định các cột trong mỗi bảng
   - [ ] Xác định khóa chính, khóa ngoại
   - [ ] Xác định bài nào dùng Ajax, bài nào không

2. **Tạo database:**
   - [ ] Tạo database trong phpMyAdmin
   - [ ] Tạo các bảng theo đề bài
   - [ ] Insert dữ liệu mẫu (nếu có)

3. **Tạo file conn.php:**
   - [ ] Sửa tên database cho đúng
   - [ ] Kiểm tra kết nối bằng cách chạy thử 1 trang

4. **Với mỗi trang:**
   - [ ] Đổi title, heading
   - [ ] Tạo form với các input tương ứng bảng CSDL
   - [ ] Sửa name của input = tên cột trong DB
   - [ ] Sửa câu SQL INSERT/SELECT/UPDATE/DELETE
   - [ ] Test từng chức năng

5. **Với trang Ajax:**
   - [ ] Tạo 2 files: giao diện + xử lý
   - [ ] Viết các hàm JavaScript để gọi Ajax
   - [ ] Viết các case xử lý trong file _ajax.php
   - [ ] Test từng action (load, thêm, xóa)

### ⚠️ CÁC LỖI THƯỜNG GẶP:

1. **Lỗi kết nối database:**
   - Kiểm tra XAMPP đã bật MySQL chưa
   - Kiểm tra tên database trong conn.php

2. **Lỗi charset (tiếng Việt bị lỗi font):**
   - Thêm `$conn->set_charset("utf8");` trong conn.php
   - Thêm `<meta charset="UTF-8">` trong HTML

3. **Ajax không hoạt động:**
   - Kiểm tra jQuery đã được include chưa
   - Kiểm tra tên action có đúng không
   - Dùng Console (F12) để xem lỗi JavaScript
   - Echo dữ liệu trong file _ajax.php để debug

4. **SQL không chạy:**
   - Echo câu SQL ra để kiểm tra
   - Chạy thử trực tiếp trong phpMyAdmin
   - Kiểm tra tên bảng, tên cột có đúng không

### 🎯 MẪU CÂU SQL THƯỜNG DÙNG:

```sql
-- SELECT: Lấy dữ liệu
SELECT * FROM BANG WHERE COT = 'gia_tri'
SELECT COT1, COT2 FROM BANG ORDER BY COT1

-- INSERT: Thêm dữ liệu
INSERT INTO BANG (COT1, COT2) VALUES ('gia_tri1', 'gia_tri2')

-- UPDATE: Sửa dữ liệu
UPDATE BANG SET COT1 = 'gia_tri_moi' WHERE COT2 = 'dieu_kien'

-- DELETE: Xóa dữ liệu
DELETE FROM BANG WHERE COT = 'gia_tri'

-- JOIN: Kết hợp 2 bảng
SELECT b1.COT1, b2.COT2 
FROM BANG1 b1 
INNER JOIN BANG2 b2 ON b1.ID = b2.ID_BANG1

-- COUNT: Đếm số lượng
SELECT COUNT(*) as SOLUONG FROM BANG

-- SUM: Tính tổng
SELECT SUM(COT_SO) as TONG FROM BANG

-- GROUP BY: Nhóm dữ liệu
SELECT COT1, SUM(COT2) as TONG 
FROM BANG 
GROUP BY COT1
```

---

## 📚 TÀI LIỆU THAM KHẢO THÊM:

- **HTML Forms:** https://www.w3schools.com/html/html_forms.asp
- **PHP MySQL:** https://www.w3schools.com/php/php_mysql_intro.asp
- **jQuery Ajax:** https://api.jquery.com/jquery.ajax/
- **SQL Tutorial:** https://www.w3schools.com/sql/

---

**Chúc bạn làm bài tốt! Có thắc mắc gì cứ hỏi nhé! 🎓**
