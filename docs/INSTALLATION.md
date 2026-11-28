# HƯỚNG DẪN CÀI ĐẶT & CHẠY DỰ ÁN CLINICCARE TRÊN XAMPP

---

## 1. Yêu cầu hệ thống

- **XAMPP** có **Apache**, **MySQL / MariaDB** và **PHP 8.x** (đã kiểm thử trên PHP 8.4 & MariaDB 10.11).
- Extension **MySQLi** đã bật mặc định trong PHP XAMPP (`extension=mysqli`).
- Trình duyệt hiện đại (Chrome, Edge, Firefox).

---

## 2. Các bước cài đặt

### Bước 1: Đưa mã nguồn vào `htdocs`
Đặt thư mục dự án trong `C:\xampp\htdocs\hospital\` (hoặc tên thư mục khác như `ClinicCare`, hệ thống tự động nhận diện `BASE_URL`).

### Bước 2: Khởi động Apache & MySQL trên XAMPP
1. Mở **XAMPP Control Panel**.
2. Nhấn **Start** ở dòng **Apache**.
3. Nhấn **Start** ở dòng **MySQL**.

### Bước 3: Import cơ sở dữ liệu vào phpMyAdmin
1. Mở trình duyệt và truy cập: `http://localhost/phpmyadmin`.
2. Chọn tab **Import** (Nhập).
3. Chọn tệp `C:\xampp\htdocs\hospital\database\cliniccare_db.sql`.
4. Nhấn **Import** (Thực hiện). Hệ thống sẽ tự tạo cơ sở dữ liệu `cliniccare_db` cùng 8 bảng và dữ liệu mẫu.

*(Xem hướng dẫn chi tiết hơn tại [`database/README_DATABASE.md`](../database/README_DATABASE.md)).*

### Bước 4: Kiểm tra cấu hình kết nối MySQLi
Mở tệp [`config/database.php`](../config/database.php) và kiểm tra thông số kết nối mặc định:

```php
$servername = 'localhost';
$username   = 'root';
$password   = '';
$dbname     = 'cliniccare_db';

$conn = new mysqli($servername, $username, $password, $dbname);
$conn->set_charset('utf8mb4');
```

Nếu MySQL trên máy bạn có đặt mật khẩu cho tài khoản `root`, hãy điền vào biến `$password`.

### Bước 5: Kiểm tra kết nối thực tế
Truy cập trình duyệt tại:
- **Trang kiểm tra MySQLi:** `http://localhost/hospital/database/test_connection.php`

Xác nhận cả 3 mục đều hiển thị **Thành công / Đạt** (Kết nối MySQLi `utf8mb4`, đủ 8/8 bảng có dữ liệu mẫu, kiểm thử Prepared Statement & toàn vẹn dữ liệu).

---

## 3. Truy cập website & Tài khoản Demo

- **Trang chủ Bệnh nhân:** `http://localhost/hospital/`
- **Cổng Bệnh nhân:** `http://localhost/hospital/patient/dashboard.php`
- **Trang Quản trị (Admin):** `http://localhost/hospital/admin/`
- **Đăng nhập:** `http://localhost/hospital/auth/login.php`

Xem danh sách đầy đủ tài khoản & mật khẩu demo tại [`DEMO_ACCOUNTS.md`](../DEMO_ACCOUNTS.md):
- **Admin:** `admin` / `Admin@123`
- **Staff:** `staff_lan` / `Staff@123`
- **Patient:** `nguyenvanan` / `Patient@123`
