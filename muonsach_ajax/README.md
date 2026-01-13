# ỨNG DỤNG QUẢN LÝ THƯ VIỆN - MƯỢN SÁCH

## 📋 MÔ TÁ ĐỀ BÀI

Xét các lược đồ CSDL quan hệ trong ứng dụng quản lý "thư viện" trong trường Đại học:

### Lược đồ CSDL:

1. **DOCGIA**(MADOCGIA, TENDOCGIA, SODIENTHOAI)
   - Mỗi độc giả có mã độc giả (chuỗi), tên độc giả (chuỗi), số điện thoại (chuỗi)

2. **SACH**(MASACH, TUADE, GIA, NAMXB, TRANGTHAI)
   - Mỗi cuốn sách có mã sách (chuỗi), tựa đề sách (chuỗi), giá (số thực), năm xuất bản (số nguyên)
   - Trạng thái cho biết có độc giả nào mượn hay chưa (Boolean)
   - Các độc giả được phân biệt thông qua tên sách

3. **MUONSACH**(MADOCGIA, MASACH, NGAYMUON, NGAYTRA)
   - Quan hệ mượn sách dùng để lưu độc giả nào mượn những cuốn sách nào
   - Ngày mượn (Date), ngày sẽ trả (Date)

---

## 🚀 HƯỚNG DẪN CÀI ĐẶT

### Bước 1: Cài đặt CSDL
1. Khởi động XAMPP (Apache và MySQL)
2. Mở phpMyAdmin: `http://localhost/phpmyadmin`
3. Tạo database mới tên: `quanlythuvien`
4. Chọn database vừa tạo
5. Import file `database.sql` hoặc chạy script SQL

### Bước 2: Chạy ứng dụng
1. Truy cập: `http://localhost/muonsach_ajax/`
2. Chọn các trang để kiểm tra chức năng

---

## 📝 CÁC TRANG CHỨC NĂNG

### Câu 1: Trang thêm sách (1.0 điểm)
**File:** `page1_themsach.php`

**Chức năng:**
- Form nhập: Mã sách, Tựa đề, Năm xuất bản, Giá, Trạng thái (checkbox)
- Khi nhấn "Thêm": Thêm sách vào CSDL
- Trạng thái được check = sách chưa có người mượn

**Kiến thức:**
- HTML form với checkbox
- PHP xử lý POST
- SQL INSERT

---

### Câu 2: Liệt kê sách theo ngày (2.0 điểm) - Ajax
**File:** `page2_lietke_theongay.php`, `page2_ajax.php`

**Chức năng:**
- Chọn ngày (input type="date")
- Hiển thị danh sách sách được mượn trong ngày đó
- Sử dụng Ajax để load dữ liệu động

**Kiến thức:**
- jQuery Ajax
- SQL JOIN (MUONSACH + SACH)
- WHERE với DATE

---

### Câu 3: Liệt kê và xóa mượn sách - Ajax
**File:** `page3_lietke_xoa.php`, `page3_ajax.php`

**Chức năng:**
- Hiển thị bảng: STT, Tên độc giả, Mã sách, Nút Xóa
- Khi nhấn Xóa: Xóa bản ghi trong CSDL và cập nhật bảng
- Không reload trang (Ajax)

**Kiến thức:**
- jQuery Ajax DELETE
- SQL DELETE với composite key
- Dynamic table update

---

### Câu 4: Sách đã mượn của độc giả (2.0 điểm) - Ajax
**File:** `page4_lietke_theodocgia.php`, `page4_ajax.php`

**Chức năng:**
- Dropdown chọn độc giả
- Hiển thị danh sách sách mà độc giả đã mượn
- Cascading dropdown với Ajax

**Kiến thức:**
- jQuery change event
- SQL JOIN (DOCGIA + MUONSACH + SACH)
- Dynamic dropdown population

---

### Câu 5: Độc giả mượn tất cả sách (2.0 điểm)
**File:** `page5_lietke_muonhetsach.php`, `page5_ajax.php`

**Chức năng:**
- Liệt kê độc giả đã mượn TẤT CẢ sách trong thư viện
- Sử dụng phép chia (Division) trong đại số quan hệ

**Kiến thức:**
- SQL Division (NOT EXISTS ... NOT EXISTS)
- Hoặc dùng COUNT và subquery
- Đại số quan hệ nâng cao

**Query mẫu:**
```sql
SELECT d.MADOCGIA, d.TENDOCGIA 
FROM DOCGIA d 
WHERE NOT EXISTS (
    SELECT s.MASACH 
    FROM SACH s 
    WHERE NOT EXISTS (
        SELECT m.MASACH 
        FROM MUONSACH m 
        WHERE m.MADOCGIA = d.MADOCGIA 
        AND m.MASACH = s.MASACH
    )
)
```

---

## 📂 CẤU TRÚC THỦ MỤC

```
muonsach_ajax/
├── index.php                           # Trang chính - menu
├── conn.php                            # Kết nối CSDL
├── database.sql                        # Script tạo CSDL
├── style.css                           # CSS chung
├── page1_themsach.php                  # Câu 1: Thêm sách
├── page2_lietke_theongay.php           # Câu 2: Liệt kê theo ngày
├── page2_ajax.php                      # Câu 2: Xử lý Ajax
├── page3_lietke_xoa.php                # Câu 3: Liệt kê và xóa
├── page3_ajax.php                      # Câu 3: Xử lý Ajax
├── page4_lietke_theodocgia.php         # Câu 4: Theo độc giả
├── page4_ajax.php                      # Câu 4: Xử lý Ajax
├── page5_lietke_muonhetsach.php        # Câu 5: Mượn hết sách
├── page5_ajax.php                      # Câu 5: Xử lý Ajax
└── README.md                           # File này
```

---

## 🛠️ CÔNG NGHỆ SỬ DỤNG

- **Frontend:** HTML5, CSS3, JavaScript, jQuery 3.6.0
- **Backend:** PHP
- **Database:** MySQL
- **Kỹ thuật:** Ajax (Asynchronous JavaScript and XML)

---

## 📊 DỮ LIỆU MẪU

### Độc giả (6 người):
- MS_001: Nguyễn Nam
- MS_003: Trần Tùng
- MS_007: Nguyễn Văn Tùng
- MS_010: Phạm Tú
- DG_001: Nguyễn Văn Thắng
- DG_002: Trần Thu Trang

### Sách (6 cuốn):
- MS_001: Lập trình Web (đã mượn)
- MS_003: Cơ sở dữ liệu (đã mượn)
- MS_007: Thiết kế CSDL (đã mượn)
- MS_010: Lập trình PHP (đã mượn)
- S_001: HTML & CSS (chưa mượn)
- S_002: JavaScript (chưa mượn)

### Mượn sách (6 bản ghi):
- MS_001 mượn MS_001, MS_003, MS_007 (ngày 22/05/2018)
- MS_003 mượn MS_003 (ngày 22/05/2018)
- MS_007 mượn MS_007 (ngày 22/05/2018)
- MS_010 mượn MS_010 (ngày 22/05/2018)

---

## 🎯 ĐIỂM ĐÁNH GIÁ

- **Câu 1:** 1.0 điểm - Thêm sách
- **Câu 2:** 2.0 điểm - Liệt kê theo ngày (Ajax)
- **Câu 3:** - Liệt kê và xóa (Ajax)
- **Câu 4:** 2.0 điểm - Sách theo độc giả (Ajax)
- **Câu 5:** 2.0 điểm - Độc giả mượn hết sách

---

## 💡 CÁC ĐIỂM LƯU Ý

### 1. Checkbox trạng thái (Câu 1):
- Check = Chưa có người mượn (TRANGTHAI = 0)
- Không check = Đã được mượn (TRANGTHAI = 1)

### 2. Ajax requests (Câu 2-5):
- Tất cả dùng POST method
- Phân biệt action bằng parameter 'action'
- Response trả về HTML để insert vào table

### 3. SQL Division (Câu 5):
- Phép chia trong đại số quan hệ
- Tìm độc giả đã mượn TẤT CẢ sách
- Dùng NOT EXISTS lồng nhau

### 4. Foreign Keys:
- MUONSACH.MADOCGIA → DOCGIA.MADOCGIA
- MUONSACH.MASACH → SACH.MASACH

---

## ⚙️ CẤU HÌNH

File: `conn.php`
```php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "quanlythuvien";
```

---

## 🔍 KIỂM TRA HOẠT ĐỘNG

1. Import database.sql
2. Truy cập index.php
3. Test từng trang:
   - Câu 1: Thêm 1 cuốn sách mới
   - Câu 2: Chọn ngày 22/05/2018 → xem kết quả
   - Câu 3: Xóa 1 bản ghi mượn sách
   - Câu 4: Chọn "Nguyễn Nam" → xem sách đã mượn
   - Câu 5: Xem độc giả mượn hết sách

---

## 📞 HỖ TRỢ

Nếu gặp lỗi:
1. Kiểm tra XAMPP đã chạy Apache và MySQL
2. Kiểm tra database đã import đúng
3. Xem Console (F12) để debug JavaScript
4. Xem PHP error trong file _ajax.php

---

**Chúc bạn thành công! 🎓📚**
