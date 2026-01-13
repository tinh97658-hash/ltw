# 🌴 ỨNG DỤNG QUẢN LÝ TOUR DU LỊCH

## 📋 MÔ TẢ ĐỀ BÀI

Xét các lược đồ CSDL quan hệ trong ứng dụng quản lý Tour du lịch:

### Lược đồ CSDL:

1. **TOUR**(MaTour, TenTour, NgayKhoiHanh, SoNgay, SoDem, Gia)
   - Thông tin Tour du lịch: Mã tour, tên tour, ngày khởi hành, số ngày, số đêm, giá tour

2. **TINHTP**(MaTTP, TenTTP)
   - Thông tin Tỉnh/Thành phố: Mã tỉnh thành phố, tên tỉnh thành phố

3. **DIEMDL**(MaDDL, TenDDL, MaTTP, Dactrung)
   - Thông tin điểm du lịch: Mã điểm du lịch, tên điểm, mã tỉnh thành phố, đặc trưng
   - Đặc trưng là gì? (ví dụ: Leo núi, Mua sắm, Tắm biển...)

4. **CHITIET**(MaTour, MaDDL, Ngay, Dem)
   - Chi tiết Tour và điểm du lịch: Tour nào đi qua điểm du lịch nào, bao nhiêu ngày, bao nhiêu đêm

---

## 🚀 HƯỚNG DẪN CÀI ĐẶT

### Bước 1: Cài đặt CSDL
1. Khởi động XAMPP (Apache và MySQL)
2. Mở phpMyAdmin: `http://localhost/phpmyadmin`
3. Tạo database mới tên: `quanlydulich`
4. Chọn database vừa tạo
5. Import file `database.sql`

### Bước 2: Chạy ứng dụng
1. Truy cập: `http://localhost/dulich_ajax/`
2. Chọn các trang để kiểm tra chức năng

---

## 📝 CÁC TRANG CHỨC NĂNG

### Câu a: Trang thêm Tour du lịch (1.5 điểm)
**File:** `page_a_themtour.php`

**Chức năng:**
- Form nhập: Mã tour (M01), Tên tour (Cẩm trai), Ngày khởi hành (date picker), Số ngày (3), Số đêm (2), Giá (300000)
- Khi nhấn "Thêm": Thêm Tour vào bảng TOUR trong CSDL

**Kiến thức:**
- HTML form với input type="date"
- PHP xử lý POST
- SQL INSERT

---

### Câu b: Trang thêm điểm du lịch (2.5 điểm)
**File:** `page_b_themdiemdl.php`

**Chức năng:**
- Dropdown: Tên thành phố (Đà Nẵng) - load từ TINHTP
- Input: Mã điểm du lịch (DDL01), Tên điểm du lịch (Núi bà), Đặc trưng (Leo núi)
- Khi nhấn "Thêm": Lấy dữ liệu từ controls và thêm vào bảng DIEMDL, load mã thành phố từ CSDL

**Kiến thức:**
- HTML form với dropdown (select)
- Load dữ liệu từ CSDL vào dropdown
- SQL JOIN để lấy mã tỉnh thành phố
- SQL INSERT

---

### Câu c: Trang liệt kê điểm du lịch (2.5 điểm) - Ajax
**File:** `page_cd_lietke.php`, `page_cd_ajax.php`

**Chức năng:**
- Bảng: STT, Mã điểm du lịch, Tên điểm du lịch, Tên thành phố, Đặc trưng, Chức năng (View, Delete)
- Dữ liệu mẫu:
  - DDL01: Núi bà (Đà Nẵng, Leo núi)
  - DDL02: Chợ Hàn (Đà Nẵng, Mua sắm)

**Chức năng Delete (Ajax):**
- Khi nhấn "Delete": Sử dụng Ajax để xóa điểm du lịch
- Đóng/ẩn nút trên trang web
- Xóa điểm du lịch trong bảng CHITIET và DIEMDL

**Chức năng View:**
- Khi nhấn "View": Hiển thị chi tiết điểm du lịch như câu d

**Kiến thức:**
- jQuery Ajax
- Xử lý sự kiện click
- JSON response
- SQL DELETE với foreign key

---

### Câu d: Thông tin chi tiết hợp đồng (2.0 điểm) - Ajax
**File:** `page_cd_lietke.php` (cùng file với câu c)

**Chức năng:**
- Form hiển thị: Mã điểm du lịch (DDL01 - readonly), Tên điểm du lịch (Núi bà), Tên thành phố (Đà Nẵng - dropdown), Đặc trưng (Leo núi)
- Khi nhấn "Update": Cập nhật lại các thông tin mới lấy từ controls cho điểm du lịch (Chú ý: Tên thành phố là combobox)

**Kiến thức:**
- jQuery Ajax load dữ liệu
- Populate form từ database
- SQL UPDATE
- Xử lý dropdown trong form edit

---

### Câu e: Tìm Tour theo số điểm du lịch (1.5 điểm) - Ajax
**File:** `page_e_timtour.php`, `page_e_ajax.php`

**Chức năng:**
- Input textfield: Nhập số điểm du lịch
- Khi nhấn phím **Tab**: Sử dụng Ajax để liệt kê tên tour cùng với số điểm du lịch của những tour có số điểm du lịch đi qua **LỚN HƠN HOẶC BẰNG** số vừa lấy từ textfield
- Bảng kết quả: STT, Tên tour, Số điểm du lịch
- Ví dụ: Nhập 3 → Hiển thị:
  - 1. Cẩm trai - 3
  - 2. Du lịch bể - 4

**Kiến thức:**
- jQuery keydown event (keyCode = 9 là Tab)
- jQuery Ajax
- SQL COUNT và GROUP BY
- HAVING clause

**Query mẫu:**
```sql
SELECT t.MaTour, t.TenTour, COUNT(c.MaDDL) as SoDiemDuLich
FROM TOUR t
INNER JOIN CHITIET c ON t.MaTour = c.MaTour
GROUP BY t.MaTour, t.TenTour
HAVING COUNT(c.MaDDL) >= ?
ORDER BY SoDiemDuLich DESC
```

---

## 📂 CẤU TRÚC THỦ MỤC

```
dulich_ajax/
├── index.php                          # Trang chính - menu
├── conn.php                           # Kết nối CSDL
├── database.sql                       # Script tạo CSDL
├── style.css                          # CSS chung
├── page_a_themtour.php                # Câu a: Thêm tour
├── page_b_themdiemdl.php              # Câu b: Thêm điểm du lịch
├── page_cd_lietke.php                 # Câu c+d: Liệt kê/View/Update
├── page_cd_ajax.php                   # Câu c+d: Xử lý Ajax
├── page_e_timtour.php                 # Câu e: Tìm tour
├── page_e_ajax.php                    # Câu e: Xử lý Ajax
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

### Thành phố (5 thành phố):
- TP01: Đà Nẵng
- TP02: Hà Nội
- TP03: TP. Hồ Chí Minh
- TP04: Nha Trang
- TP05: Phú Quốc

### Tour (3 tour):
- M01: Cẩm trai (02/12/2021, 3 ngày 2 đêm, 3,000,000 VNĐ)
- M02: Du lịch bể (15/12/2021, 4 ngày 3 đêm, 4,500,000 VNĐ)
- M03: Tour Hà Nội (10/01/2022, 2 ngày 1 đêm, 2,000,000 VNĐ)

### Điểm du lịch (5 điểm):
- DDL01: Núi bà (Đà Nẵng, Leo núi)
- DDL02: Chợ Hàn (Đà Nẵng, Mua sắm)
- DDL03: Bãi biển Mỹ Khê (Đà Nẵng, Tắm biển, Chụp ảnh)
- DDL04: Hồ Gươm (Hà Nội, Tham quan)
- DDL05: Chùa Một Cột (Hà Nội, Tham quan)

### Chi tiết Tour:
- M01 (Cẩm trai): DDL01, DDL02, DDL03 → 3 điểm
- M02 (Du lịch bể): DDL01, DDL02, DDL03, DDL04 → 4 điểm
- M03 (Tour Hà Nội): DDL04, DDL05 → 2 điểm

---

## 🎯 ĐIỂM ĐÁNH GIÁ

- **Câu a:** 1.5 điểm - Thêm tour
- **Câu b:** 2.5 điểm - Thêm điểm du lịch với dropdown
- **Câu c:** 2.5 điểm - Liệt kê và xóa (Ajax)
- **Câu d:** 2.0 điểm - View và Update (Ajax)
- **Câu e:** 1.5 điểm - Tìm tour theo số điểm (Ajax với Tab)

**Tổng:** 10.0 điểm

---

## 💡 CÁC ĐIỂM LƯU Ý

### 1. Dropdown thành phố (Câu b):
- Load dữ liệu từ TINHTP
- Lấy TenTTP để hiển thị
- Khi insert, phải SELECT để lấy MaTTP từ TenTTP

### 2. Ajax Delete (Câu c):
- Xóa trong CHITIET trước (foreign key)
- Sau đó mới xóa trong DIEMDL
- Ẩn dòng bằng fadeOut()
- Cập nhật lại số thứ tự

### 3. Ajax View/Update (Câu d):
- Load thông tin điểm du lịch bằng Ajax
- Hiển thị form với dropdown thành phố
- Update lại database khi nhấn "Update"

### 4. Phím Tab (Câu e):
- Bắt sự kiện keydown với keyCode = 9
- preventDefault() để ngăn hành vi mặc định
- Gọi Ajax để search
- Hiển thị kết quả trong table

### 5. Foreign Keys:
- DIEMDL.MaTTP → TINHTP.MaTTP
- CHITIET.MaTour → TOUR.MaTour
- CHITIET.MaDDL → DIEMDL.MaDDL

---

## ⚙️ CẤU HÌNH

File: `conn.php`
```php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "quanlydulich";
```

---

## 🔍 KIỂM TRA HOẠT ĐỘNG

1. Import database.sql
2. Truy cập index.php
3. Test từng trang:
   - **Câu a:** Thêm tour mới
   - **Câu b:** Thêm điểm du lịch với dropdown thành phố
   - **Câu c:** Xem bảng → nhấn Delete → xem dòng biến mất
   - **Câu d:** Nhấn View → sửa thông tin → Update
   - **Câu e:** Nhập số 3 → nhấn Tab → xem kết quả

---

## 📸 MÔ TẢ CHỨC NĂNG

### Câu a - Form thêm Tour:
```
Mã tour:        [M01]
Tên tour:       [Cẩm trai]
Ngày khởi hành: [02/12/2021] (date picker)
Số ngày:        [3]
Số đêm:         [2]
Giá:            [3000000]
                [Thêm]
```

### Câu b - Form thêm điểm du lịch:
```
Tên thành phố:    [Đà Nẵng ▼] (dropdown)
Mã điểm du lịch:  [DDL01]
Tên điểm du lịch: [Núi bà]
Đặc trưng:        [Leo núi]
                  [Thêm]
```

### Câu c - Bảng liệt kê:
```
STT | Mã ĐDL | Tên ĐDL  | Thành phố | Đặc trưng | Chức năng
----|--------|----------|-----------|-----------|------------
1   | DDL01  | Núi bà   | Đà Nẵng   | Leo núi   | [View] [Delete]
2   | DDL02  | Chợ Hàn  | Đà Nẵng   | Mua sắm   | [View] [Delete]
```

### Câu d - Form chi tiết:
```
Mã điểm du lịch:  [DDL01] (readonly)
Tên điểm du lịch: [Núi bà]
Tên thành phố:    [Đà Nẵng ▼] (dropdown)
Đặc trưng:        [Leo núi]
                  [Update] [Hủy]
```

### Câu e - Tìm kiếm:
```
Số điểm du lịch đi qua: [3] (nhấn Tab)

Kết quả:
STT | Tên tour      | Số điểm du lịch
----|---------------|----------------
1   | Cẩm trai      | 3
2   | Du lịch bể    | 4
```

---

**Chúc bạn thành công! 🌴✈️**
