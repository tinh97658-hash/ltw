# ỨNG DỤNG QUẢN LÝ GARA BẢO DƯỠNG XE

## 📋 MÔ TẢ ĐỀ BÀI

Xét các lược đồ CSDL quan hệ trong ứng dụng quản lý một gara bảo dưỡng xe:

### Lược đồ CSDL:

1. **KHACHHANG**(MAKH, HOTENKH, DIACHI, DIENTHOAI)
   - Thông tin khách hàng gồm mã khách hàng (chuỗi), họ tên (chuỗi), địa chỉ và điện thoại

2. **XE**(SOXE, HANGXE, NAMSX, MAKH)
   - Thông tin xe gồm số xe (chuỗi), hãng xe (chuỗi), năm sản xuất (số nguyên)
   - Các độc giả được phân biệt thông qua mã khách hàng

3. **BAODLUONG**(MABD, NGAYNHAN, NGAYTRA, SOKM, NOIDUNG, SOXE, THANHTIEN)
   - Mỗi lần xe được bảo dưỡng, nhận viên nhập số xe (SOXE), từ số xe hiển thị ra tên khách hàng (dùng ajax)
   - Khi nhấn nút "Thêm" thì sẽ thêm vào CSDL, NGAYNHAN lấy ngày hệ thống và SOKM và THANHTIEN bằng null

4. **CONGVIEC**(MACV, TENCV, DONGIA)
   - Thông tin công việc bảo dưỡng: mã công việc (chuỗi), tên công việc (chuỗi) vd: bảo dưỡng định kỳ, thay nhớt..., và đơn giá của mỗi công việc (DONGIA)

5. **CT_BD**(MABD, MACV)
   - Lưu trữ những công việc cho mỗi lần bảo dưỡng của xe (MABD, MACV)

---

## 🚀 HƯỚNG DẪN CÀI ĐẶT

### Bước 1: Cài đặt CSDL
1. Khởi động XAMPP (Apache và MySQL)
2. Mở phpMyAdmin: `http://localhost/phpmyadmin`
3. Tạo database mới tên: `quanlygaraxe`
4. Chọn database vừa tạo
5. Import file `database.sql` hoặc chạy script SQL

### Bước 2: Chạy ứng dụng
1. Truy cập: `http://localhost/muonxe_ajax/`
2. Chọn các trang để kiểm tra chức năng

---

## 📝 CÁC TRANG CHỨC NĂNG

### Câu 1: Trang thêm khách hàng (1.0 điểm)
**File:** `page1_themkhachhang.php`

**Chức năng:**
- Form nhập: Mã khách hàng, Họ tên, Địa chỉ, Điện thoại
- Khi nhấn "Thêm": Thêm khách hàng vào CSDL

**Kiến thức:**
- HTML form
- PHP xử lý POST
- SQL INSERT

---

### Câu 2: Trang thêm thông tin xe của khách hàng (2.0 điểm)
**File:** `page2_themxe.php`

**Chức năng:**
- Dropdown chọn khách hàng (load từ CSDL)
- Input: Số xe
- Dropdown: Hãng xe (Toyota, BMW, Audi...)
- Input: Năm sản xuất
- Khi nhấn "Thêm": Thêm xe vào CSDL

**Kiến thức:**
- HTML form với dropdown
- Load dữ liệu từ CSDL vào select
- SQL INSERT với khóa ngoại

---

### Câu 3: Trang thêm thông tin bảo dưỡng (Ajax)
**File:** `page3_thembaodung.php`, `page3_ajax.php`

**Chức năng:**
- Input số xe → tự động hiển thị tên khách hàng (Ajax)
- Input: Mã bảo dưỡng, Số KM, Nội dung
- Khi nhấn "Thêm": 
  - Thêm vào CSDL
  - NGAYNHAN = ngày hiện tại
  - SOKM và THANHTIEN = NULL

**Kiến thức:**
- jQuery Ajax
- SQL JOIN (XE + KHACHHANG)
- Auto-fill form data

---

### Câu 4: Trang thanh toán công việc bảo dưỡng (4.0 điểm) - Ajax
**File:** `page4_thanhtoan.php`, `page4_ajax.php`

**Chức năng:**
- Dropdown: Số xe (hiển thị các xe đang bảo dưỡng - NGAYTRA = NULL)
- Khi chọn xe: Hiển thị danh sách công việc trong đợt bảo dưỡng
- Bảng: Tên công việc, Đơn giá, Nút Xóa
- Hiển thị: Ngày nhận xe, Thành tiền (tổng đơn giá)
- Nút Xóa: Xóa công việc khỏi đợt bảo dưỡng (Ajax)
- Nút Thanh toán:
  - Cập nhật NGAYTRA = ngày hiện tại
  - Cập nhật THANHTIEN = tổng DONGIA

**Kiến thức:**
- jQuery Ajax phức tạp
- JSON response
- Dynamic table update
- SQL UPDATE, DELETE
- Tính tổng từ nhiều bản ghi

---

### Câu 5: Liệt kê xe theo số lần bảo dưỡng (1.0 điểm) - Ajax
**File:** `page5_lietke.php`, `page5_ajax.php`

**Chức năng:**
- Input: Số lần bảo dưỡng
- Nhấn Enter: Hiển thị xe có số lần bảo dưỡng LỚN HƠN số nhập
- Bảng: Họ tên khách hàng, Số xe, Số lần bảo dưỡng

**Kiến thức:**
- jQuery keypress event (Enter key)
- SQL COUNT và GROUP BY
- HAVING clause

**Query mẫu:**
```sql
SELECT x.SOXE, kh.HOTENKH, COUNT(bd.MABD) as SOLANBAODUONG
FROM XE x
INNER JOIN KHACHHANG kh ON x.MAKH = kh.MAKH
LEFT JOIN BAODLUONG bd ON x.SOXE = bd.SOXE
GROUP BY x.SOXE, kh.HOTENKH
HAVING COUNT(bd.MABD) > ?
```

---

## 📂 CẤU TRÚC THỦ MỤC

```
muonxe_ajax/
├── index.php                          # Trang chính - menu
├── conn.php                           # Kết nối CSDL
├── database.sql                       # Script tạo CSDL
├── style.css                          # CSS chung
├── page1_themkhachhang.php            # Câu 1: Thêm khách hàng
├── page2_themxe.php                   # Câu 2: Thêm xe
├── page3_thembaodung.php              # Câu 3: Thêm bảo dưỡng
├── page3_ajax.php                     # Câu 3: Xử lý Ajax
├── page4_thanhtoan.php                # Câu 4: Thanh toán
├── page4_ajax.php                     # Câu 4: Xử lý Ajax
├── page5_lietke.php                   # Câu 5: Liệt kê xe
├── page5_ajax.php                     # Câu 5: Xử lý Ajax
└── README.md                          # File này
```

---

## 🛠️ CÔNG NGHỆ SỬ DỤNG

- **Frontend:** HTML5, CSS3, JavaScript, jQuery 3.6.0
- **Backend:** PHP
- **Database:** MySQL
- **Kỹ thuật:** Ajax (Asynchronous JavaScript and XML)

---

## 📊 DỮ LIỆU MẪU

### Khách hàng (3 người):
- KH01: Trần Anh Hùng
- KH02: Mai Anh Đào
- KH03: Nguyễn Văn A

### Xe (3 chiếc):
- 51H-XXX.XX: Toyota 2020 (KH01)
- 60A-XXX.XX: BMW 2019 (KH02)
- 59B-XXX.XX: Audi 2021 (KH03)

### Công việc (4 loại):
- CV01: Thay nhớt (200,000 VNĐ)
- CV02: Thay thắng (200,000 VNĐ)
- CV03: Kiểm tra vô (100,000 VNĐ)
- CV04: Bảo dưỡng định kỳ (500,000 VNĐ)

### Bảo dưỡng (3 lần):
- BD01: Xe 51H-XXX.XX (đã thanh toán)
- BD02: Xe 60A-XXX.XX (chưa thanh toán)
- BD03: Xe 51H-XXX.XX (đã thanh toán)

---

## 🎯 ĐIỂM ĐÁNH GIÁ

- **Câu 1:** 1.0 điểm - Thêm khách hàng
- **Câu 2:** 2.0 điểm - Thêm xe
- **Câu 3:** - Thêm bảo dưỡng (Ajax)
- **Câu 4:** 4.0 điểm - Thanh toán bảo dưỡng (Ajax)
- **Câu 5:** 1.0 điểm - Liệt kê xe theo số lần bảo dưỡng

---

## 💡 CÁC ĐIỂM LƯU Ý

### 1. Auto-fill tên khách hàng (Câu 3):
- Khi nhập số xe → Ajax load tên khách hàng
- Dùng blur event trên input số xe

### 2. Thanh toán (Câu 4):
- Chỉ hiển thị xe có NGAYTRA = NULL
- Tính tổng DONGIA từ bảng CT_BD
- Cập nhật NGAYTRA = ngày hiện tại

### 3. Xóa công việc (Câu 4):
- Xóa trong bảng CT_BD
- Reload lại bảng và cập nhật thành tiền

### 4. Liệt kê xe (Câu 5):
- Dùng GROUP BY và HAVING
- COUNT số lần bảo dưỡng
- Nhấn Enter để search

### 5. Foreign Keys:
- XE.MAKH → KHACHHANG.MAKH
- BAODLUONG.SOXE → XE.SOXE
- CT_BD.MABD → BAODLUONG.MABD
- CT_BD.MACV → CONGVIEC.MACV

---

## ⚙️ CẤU HÌNH

File: `conn.php`
```php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "quanlygaraxe";
```

---

## 🔍 KIỂM TRA HOẠT ĐỘNG

1. Import database.sql
2. Truy cập index.php
3. Test từng trang:
   - Câu 1: Thêm khách hàng mới
   - Câu 2: Thêm xe cho khách hàng
   - Câu 3: Nhập số xe → xem tên khách hàng tự động hiện
   - Câu 4: Chọn xe → xem công việc → thanh toán
   - Câu 5: Nhập số lần bảo dưỡng → Enter → xem kết quả

---

**Chúc bạn thành công! 🚗🔧**
