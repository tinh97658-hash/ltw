# ỨNG DỤNG QUẢN LÝ CHO THUÊ KHÁCH SẠN

## ĐỀ THI CUỐI HỌC KỲ I (2022-2023)
**Môn:** Phát triển ứng dụng Web  
**Thời gian:** 90 phút

---

## 📋 LƯỢC ĐỒ CƠ SỞ DỮ LIỆU

### Các bảng trong CSDL:

1. **KHACHHANG**(MAKH, TENKH, SDT, CCCN)
   - Thông tin khách hàng gồm mã khách hàng, tên, số điện thoại và căn cước công nhân

2. **PHONG**(MAPHONG, TENPHONG, TINHTRANG, LOAIPHONG)
   - Thông tin phòng: mã phòng, tên phòng, tình trạng, loại phòng (phòng đơn/phòng đôi)

3. **HOADON**(MAHD, TENHD, MAKH, TONGTIEN)
   - Thông tin hóa đơn: mã hóa đơn, tên hóa đơn, mã khách hàng, tổng tiền

4. **THUE**(MAHD, MAPHONG, NGAYTHUE, NGAYTRA, GIATHUE)
   - Thông tin thuê phòng: hóa đơn nào thuê phòng nào, ngày thuê, ngày trả, giá thuê

---

## 🚀 HƯỚNG DẪN CÀI ĐẶT

### Bước 1: Cài đặt CSDL
1. Mở phpMyAdmin tại: `http://localhost/phpmyadmin`
2. Tạo database mới tên: `quanlykhachsan`
3. Chọn database vừa tạo
4. Import file `database.sql` hoặc copy nội dung và chạy trong SQL

### Bước 2: Chạy ứng dụng
1. Đảm bảo XAMPP đã được khởi động (Apache và MySQL)
2. Truy cập: `http://localhost/ajax/`
3. Chọn các trang tương ứng để kiểm tra chức năng

---

## 📝 CÁC TRANG CHỨC NĂNG

### Câu 1: Trang thêm khách hàng (1.0 điểm)
**File:** `page1_themkhachhang.php`
- Form nhập thông tin khách hàng
- Thêm khách hàng vào CSDL khi nhấn nút "Thêm"
- Kiểm tra trùng mã khách hàng

### Câu 2: Trang thêm hóa đơn (1.5 điểm)
**File:** `page2_themhoadon.php`
- Chọn khách hàng từ dropdown (load từ CSDL)
- Nhập thông tin hóa đơn
- Thêm hóa đơn vào CSDL

### Câu 3: Trang đặt thuê phòng với Ajax (4.0 điểm)
**File:** `page3_datphong.php`, `page3_ajax.php`
- Chọn hóa đơn từ dropdown
- Hiển thị danh sách phòng còn trống
- Thêm phòng vào hóa đơn (bảng THUE)
- Xóa phòng khỏi hóa đơn
- Cập nhật danh sách phòng động bằng Ajax

### Câu 4: Trang liệt kê khách hàng với Ajax (1.5 điểm)
**File:** `page4_lietkekhachhang.php`, `page4_ajax.php`
- Nhập số lượng khách hàng và nhấn Enter
- Hiển thị top N khách hàng có tổng tiền thuê cao nhất
- Sắp xếp giảm dần theo tổng tiền thuê

### Câu 5: Trang thông tin phòng của khách hàng với Ajax (2.0 điểm)
**File:** `page5_thongtinphong.php`, `page5_ajax.php`
- Chọn khách hàng → hiển thị danh sách hóa đơn của khách hàng đó
- Chọn hóa đơn → hiển thị danh sách phòng trong hóa đơn
- Cascading dropdown sử dụng Ajax

---

## 🛠️ CÔNG NGHỆ SỬ DỤNG

- **Frontend:** HTML5, CSS3, JavaScript, jQuery
- **Backend:** PHP
- **Database:** MySQL
- **Kỹ thuật:** Ajax cho các trang 3, 4, 5

---

## 📂 CẤU TRÚC THỦ MỤC

```
ajax/
├── index.php                      # Trang chính - menu điều hướng
├── conn.php                       # File kết nối CSDL
├── database.sql                   # Script tạo CSDL và dữ liệu mẫu
├── page1_themkhachhang.php       # Câu 1: Thêm khách hàng
├── page2_themhoadon.php          # Câu 2: Thêm hóa đơn
├── page3_datphong.php            # Câu 3: Đặt thuê phòng (giao diện)
├── page3_ajax.php                # Câu 3: Xử lý Ajax
├── page4_lietkekhachhang.php     # Câu 4: Liệt kê khách hàng (giao diện)
├── page4_ajax.php                # Câu 4: Xử lý Ajax
├── page5_thongtinphong.php       # Câu 5: Thông tin phòng (giao diện)
├── page5_ajax.php                # Câu 5: Xử lý Ajax
└── README.md                     # File tài liệu này
```

---

## ⚙️ CẤU HÌNH KẾT NỐI CSDL

File: `conn.php`
```php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "quanlykhachsan";
```

Nếu cấu hình MySQL của bạn khác, vui lòng sửa trong file `conn.php`.

---

## 📊 DỮ LIỆU MẪU

Database đã bao gồm dữ liệu mẫu:
- 3 khách hàng (KH01, KH02, KH03)
- 6 phòng (3 phòng đơn, 3 phòng đôi)
- 3 hóa đơn mẫu

---

## 🎯 ĐIỂM ĐÁNH GIÁ

- **Câu 1:** 1.0 điểm - Thêm khách hàng
- **Câu 2:** 1.5 điểm - Thêm hóa đơn
- **Câu 3:** 4.0 điểm - Đặt thuê phòng (Ajax)
- **Câu 4:** 1.5 điểm - Liệt kê khách hàng (Ajax)
- **Câu 5:** 2.0 điểm - Thông tin phòng khách hàng (Ajax)

**Tổng:** 10 điểm

---

## 📞 LƯU Ý

1. Đảm bảo XAMPP đã chạy Apache và MySQL
2. Import database trước khi chạy ứng dụng
3. Kiểm tra charset UTF-8 để hiển thị tiếng Việt đúng
4. Tất cả các file Ajax đều sử dụng phương thức POST
5. jQuery được load từ CDN (cần kết nối internet)

---

## ✅ KIỂM TRA HOẠT ĐỘNG

1. Truy cập `http://localhost/ajax/`
2. Thực hiện lần lượt các chức năng từ Câu 1 đến Câu 5
3. Kiểm tra dữ liệu trong phpMyAdmin sau mỗi thao tác

---

**Chúc bạn làm bài thi tốt! 🎓**
