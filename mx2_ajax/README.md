# 🚗 ỨNG DỤNG QUẢN LÝ THUÊ XE TƯ LÁI

## 📋 MÔ TẢ ĐỀ BÀI

Xét các lược đồ CSDL quan hệ trong ứng dụng quản lý thuê xe tự lái:

### Lược đồ CSDL:

1. **KHACHHANG**(MAKH, TENKH, SDT, DIACHI)
   - Thông tin khách hàng gồm mã khách hàng, tên khách hàng, số điện thoại và địa chỉ

2. **XE**(SOXE, TENXE, HANGXE, SOCHO, NAMSX, DGTHUE, TINHTRANG)
   - Thông tin xe: số xe, tên xe, hãng xe, số chỗ, năm sản xuất, đơn giá thuê (đơn giá tính theo ngày)
   - TINHTRANG: 0 = chưa thuê, 1 = đang thuê

3. **THUE**(MAT, MAKH, SOXE, NGAYTHUE, NGAYTRA, GIATHUE)
   - Thông tin thuê xe: mã thuê, khách hàng, số xe, ngày thuê, ngày trả, giá thuê
   - Các thuộc tính tính khóa chính: **gạch dưới**

**Ghi chú:** Các thuộc tính **gạch dưới** là các thuộc tính khóa chính

---

## 🚀 HƯỚNG DẪN CÀI ĐẶT

### Bước 1: Cài đặt CSDL
1. Khởi động XAMPP (Apache và MySQL)
2. Mở phpMyAdmin: `http://localhost/phpmyadmin`
3. Tạo database mới tên: `quanlythuexe`
4. Chọn database vừa tạo
5. Import file `database.sql`

### Bước 2: Chạy ứng dụng
1. Truy cập: `http://localhost/mx2_ajax/`
2. Chọn các trang để kiểm tra chức năng

---

## 📝 CÁC TRANG CHỨC NĂNG

### Trang 1: Thêm thông tin xe (1.0 điểm)
**File:** `page1_themxe.php`
**Điểm:** G2.1, G2.2, G3.1, G3.2

**Chức năng:**
- Form nhập: Mã xe, Tên xe, Hãng xe, Số chỗ, Năm sản xuất, Đơn giá thuê
- Khi nhấn "Thêm": Thêm thông tin xe vào CSDL
- **Lưu ý:** Tình trạng thuê của xe mới thêm vào mặc định là **không** đang thuê (TINHTRANG = 0)

**Kiến thức:**
- HTML form
- PHP xử lý POST
- SQL INSERT

---

### Trang 2: Trả xe (2.0 điểm)
**File:** `page2_traxe.php`
**Điểm:** G2.1, G2.2, G3.1, G3.2

**Chức năng:**
- Form:
  - Dropdown: Họ tên khách hàng (load từ CSDL)
  - Input: Số xe, Ngày thuê, Ngày trả
- Khi nhấn "Trả xe": Lấy dữ liệu từ controls và thêm vào khách hàng, số xe, ngày thuê và ngày trả để cập nhật giá tiền cho khách hàng
- **Lưu ý:** 
  - Số ngày thuê = ngày trả - ngày thuê
  - Nếu ngày trả bằng ngày thuê thì tính là 1 ngày
  - Giá thuê = số ngày thuê × đơn giá thuê

**Kiến thức:**
- HTML form với dropdown
- Load dữ liệu từ CSDL
- Tính toán ngày tháng (DateTime)
- SQL UPDATE

---

### Trang 3: Thuê xe (dùng kỹ thuật Ajax) (4.0 điểm)
**File:** `page3_thuexe.php`, `page3_ajax.php`
**Điểm:** G2.1, G2.2, G3.1, G3.2

**Chức năng:**
- Form:
  - Dropdown: Họ tên khách hàng (load từ CSDL)
  - Input: Ngày thuê xe
- Hai bảng:
  1. **Danh sách các xe chưa thuê** (TINHTRANG = 0)
  2. **Danh sách các xe đang thuê** (TINHTRANG = 1)

**Xử lý:**
- Khi nhấn "**Thuê**": 
  - Xe được chọn thêm vào phần thuê xe của khách hàng trong CSDL
  - Hiển thị bảng "Danh sách các xe đang thuê"
  - Xóa xe tại dòng này trên bảng "Danh sách các xe chưa thuê"

- Khi nhấn "**Không thuê**" trên bảng "Danh sách các xe đang thuê":
  - Loại xe này khỏi phần thuê xe trong CSDL
  - Liệt kê lại bảng "Danh sách các xe chưa thuê"

**Kiến thức:**
- jQuery Ajax
- Dynamic table update
- JSON response
- SQL INSERT, DELETE, UPDATE

---

### Trang 4: Liệt kê thuê xe (dùng kỹ thuật Ajax) (1.5 điểm)
**File:** `page4_lietke.php`, `page4_ajax.php`
**Điểm:** G2.1, G2.2, G3.1, G3.2

**Chức năng:**
- Input: Chọn ngày (date picker)
- Bảng: STT, Họ tên khách hàng, Số xe, Tên xe

**Xử lý:**
- Nhập **ngày** vào textfield và nhấn phím "**enter**": Liệt kê các khách hàng thuê xe vào ngày đã nhập **nhưng chưa trả xe**
- Thông tin hiển thị như bảng bên trên

**Kiến thức:**
- jQuery keypress event (Enter key)
- Ajax request
- SQL query với điều kiện NGAYTRA IS NULL

---

### Trang 5: Liệt kê thông tin xe thuê đã trả của khách hàng (Ajax) (1.5 điểm)
**File:** `page5_thongtin.php`, `page5_ajax.php`
**Điểm:** G2.1, G2.2, G3.1, G3.2

**Chức năng:**
- Input: Từ ngày, Đến ngày
- Dropdown: Họ tên khách hàng (load từ CSDL)
- Bảng: STT, Số xe, Tên xe, Giá Thuê

**Xử lý:**
- Liệt kê các khách hàng vào combobox từ CSDL
- Khi chọn khách hàng từ combobox: Liệt kê danh sách các xe mà khách thuê đã trả trong khoảng thời gian **"Từ ngày"** đến **"Đến ngày"** nhập ở trên
- Thông tin hiển thị như bảng trên

**Kiến thức:**
- jQuery change event
- Ajax request với nhiều tham số
- SQL query với điều kiện khoảng thời gian
- NGAYTRA BETWEEN hoặc NGAYTRA >= AND NGAYTRA <=

---

## 📂 CẤU TRÚC THỦ MỤC

```
mx2_ajax/
├── index.php                          # Trang chính - menu
├── conn.php                           # Kết nối CSDL
├── database.sql                       # Script tạo CSDL
├── style.css                          # CSS chung
├── page1_themxe.php                   # Trang 1: Thêm xe
├── page2_traxe.php                    # Trang 2: Trả xe
├── page3_thuexe.php                   # Trang 3: Thuê xe (Ajax)
├── page3_ajax.php                     # Trang 3: Xử lý Ajax
├── page4_lietke.php                   # Trang 4: Liệt kê thuê xe (Ajax)
├── page4_ajax.php                     # Trang 4: Xử lý Ajax
├── page5_thongtin.php                 # Trang 5: Xe đã trả (Ajax)
├── page5_ajax.php                     # Trang 5: Xử lý Ajax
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
- KH01: Nguyễn Anh X
- KH02: Mai Anh Đào
- KH03: Trần Văn A

### Xe (6 chiếc):
- 51E-xxx.xx: Forester (Subaru, 5 chỗ, 2022) - Đang thuê
- 51A-xxx.xx: Vios (Toyota, 5 chỗ, 2021) - Đang thuê
- 51B-xxx.xx: CRV (Honda, 7 chỗ, 2021) - Chưa thuê
- 51B-xxx.xx: Seltos (KIA, 7 chỗ, 2020) - Chưa thuê
- 60A-xxx.xx: Fortuner (Toyota, 7 chỗ, 2022) - Chưa thuê
- 59B-xxx.xx: Corester (Subaru, 5 chỗ, 2023) - Chưa thuê

### Thuê xe (4 lần):
- MAT 1: KH01 thuê 51E-xxx.xx (15/12/2023, chưa trả)
- MAT 2: KH02 thuê 51A-xxx.xx (20/12/2023, chưa trả)
- MAT 3: KH01 thuê 51B-xxx.xx (01/12/2023, đã trả 05/12/2023)
- MAT 4: KH03 thuê 60A-xxx.xx (10/11/2023, đã trả 15/11/2023)

---

## 🎯 ĐIỂM ĐÁNH GIÁ

- **Trang 1:** 1.0 điểm - Thêm xe
- **Trang 2:** 2.0 điểm - Trả xe
- **Trang 3:** 4.0 điểm - Thuê xe (Ajax)
- **Trang 4:** 1.5 điểm - Liệt kê thuê xe (Ajax)
- **Trang 5:** 1.5 điểm - Xe đã trả (Ajax)

**Tổng:** 10.0 điểm

---

## 💡 CÁC ĐIỂM LƯU Ý

### 1. Tình trạng xe (Trang 1):
- Khi thêm xe mới: TINHTRANG = 0 (không đang thuê)
- Xe mới thêm mặc định chưa có ai thuê

### 2. Tính giá thuê (Trang 2):
- Số ngày = ngày trả - ngày thuê
- Nếu số ngày = 0 → tính là 1 ngày
- Giá thuê = số ngày × đơn giá thuê

### 3. Thuê xe Ajax (Trang 3):
- Nút "Thuê": INSERT vào THUE, UPDATE TINHTRANG = 1
- Nút "Không Thuê": DELETE từ THUE, UPDATE TINHTRANG = 0
- Chuyển động giữa 2 bảng

### 4. Tìm kiếm theo ngày (Trang 4):
- Nhấn Enter để search
- Điều kiện: NGAYTHUE = ngày nhập AND NGAYTRA IS NULL

### 5. Tìm xe đã trả (Trang 5):
- Chọn khách hàng → tự động search
- Điều kiện: NGAYTRA NOT NULL AND NGAYTRA BETWEEN từ ngày AND đến ngày

### 6. Foreign Keys:
- THUE.MAKH → KHACHHANG.MAKH
- THUE.SOXE → XE.SOXE

---

## ⚙️ CẤU HÌNH

File: `conn.php`
```php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "quanlythuexe";
```

---

## 🔍 KIỂM TRA HOẠT ĐỘNG

1. Import database.sql
2. Truy cập index.php
3. Test từng trang:
   - **Trang 1:** Thêm xe mới → kiểm tra TINHTRANG = 0
   - **Trang 2:** Chọn KH đang thuê → nhập thông tin → trả xe
   - **Trang 3:** Chọn KH + ngày → nhấn "Thuê" → xem xe chuyển sang bảng bên phải
   - **Trang 4:** Nhập ngày → Enter → xem danh sách KH thuê xe
   - **Trang 5:** Chọn khoảng thời gian + KH → xem xe đã trả

---

## 📸 MÔ TẢ CHỨC NĂNG

### Trang 1 - Form thêm xe:
```
Mã xe:         [51E-xxx.xx]
Tên xe:        [Forester]
Hãng xe:       [Subaru]
Số chỗ:        [5]
Năm sản xuất:  [2022]
Đơn giá thuê:  [1000000]
               [Thêm]
```

### Trang 2 - Form trả xe:
```
Họ tên KH:  [Nguyễn Anh X ▼]
Số xe:      [51E-xxx.xx]
Ngày thuê:  [15/12/2023]
Ngày trả:   [20/12/2023]
            [Trả xe]
```

### Trang 3 - Thuê xe (2 cột):
```
Họ tên KH:    [Nguyễn Anh X ▼]
Ngày thuê xe: [15/12/2023]

┌─────────────────────────┬─────────────────────────┐
│ Danh sách xe chưa thuê  │ Danh sách xe đang thuê  │
├─────────────────────────┼─────────────────────────┤
│ Số xe | Tên xe | [Thuê] │ Số xe | Tên xe | [Không]│
└─────────────────────────┴─────────────────────────┘
```

### Trang 4 - Liệt kê (Enter):
```
Chọn ngày: [15/12/2023] (nhấn Enter)

STT | Họ tên KH     | Số xe       | Tên xe
----|---------------|-------------|----------
1   | Nguyễn Anh X  | 51E-xxx.xx  | Forester
```

### Trang 5 - Xe đã trả:
```
Từ ngày:  [01/12/2023]  Đến ngày: [31/12/2023]
Họ tên KH: [Nguyễn Anh X ▼]

STT | Số xe       | Tên xe | Giá Thuê
----|-------------|--------|------------
1   | 51B-xxx.xx  | CRV    | 4,400,000
```

---

**Chúc bạn thành công! 🚗🔧**
