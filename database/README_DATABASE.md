# HƯỚNG DẪN IMPORT CƠ SỞ DỮ LIỆU – CLINICCARE

Tài liệu này hướng dẫn cách khởi tạo cơ sở dữ liệu `cliniccare_db` và nạp toàn bộ dữ liệu mẫu trên môi trường **XAMPP (MySQL / MariaDB)** bằng **phpMyAdmin** hoặc dòng lệnh.

---

## 1. Yêu cầu môi trường

- **XAMPP** (Apache + MySQL/MariaDB + PHP 8.x).
- File SQL nguồn: `database/cliniccare_db.sql`.
- Cấu hình kết nối mặc định trong `config/database.php` (sử dụng **MySQLi** – `new mysqli`):
  - Host: `localhost`
  - Database: `cliniccare_db`
  - Username: `root`
  - Password: *(để trống)*
  - Charset: `utf8mb4`

---

## 2. Cách 1: Import bằng phpMyAdmin (Khuyến nghị)

1. Mở **XAMPP Control Panel** và bấm **Start** ở cả 2 dịch vụ **Apache** và **MySQL**.
2. Mở trình duyệt và truy cập: `http://localhost/phpmyadmin`.
3. Ở thanh menu phía trên, chọn tab **Import** (Nhập) — *không cần tự tạo database trước vì file SQL đã có sẵn lệnh `CREATE DATABASE IF NOT EXISTS cliniccare_db`*.
4. Nhấn **Choose File** (Chọn tệp) và chọn file:
   `C:\xampp\htdocs\hospital\database\cliniccare_db.sql`
5. Giữ nguyên định dạng **SQL**, bảng mã **utf-8**, rồi cuộn xuống dưới nhấn **Import** (Thực hiện).
6. Chờ vài giây đến khi phpMyAdmin thông báo import thành công và xuất hiện cơ sở dữ liệu **`cliniccare_db`** với đầy đủ **8 bảng** ở cột bên trái.

> **Lưu ý khi import lại:** File `cliniccare_db.sql` đã có sẵn `DROP TABLE IF EXISTS` nên bạn có thể import lại bất cứ lúc nào để đưa dữ liệu về trạng thái mẫu ban đầu mà không bị lỗi trùng bảng.

---

## 3. Cách 2: Import bằng dòng lệnh (PowerShell / CMD)

Mở PowerShell tại thư mục dự án và chạy:

```powershell
Get-Content c:\xampp\htdocs\hospital\database\cliniccare_db.sql -Raw | C:\xampp\mysql\bin\mysql.exe -u root --default-character-set=utf8mb4
```

---

## 4. Kiểm tra kết nối MySQLi sau khi Import

Mở trình duyệt và truy cập trang kiểm tra kết nối đã tích hợp sẵn:

- **URL:** `http://localhost/hospital/database/test_connection.php`

Trang sẽ tự động kiểm tra:
1. Kết nối `$conn = new mysqli(...)` thành công và sử dụng đúng bảng mã `utf8mb4`.
2. Đủ **8/8 bảng** cùng số lượng bản ghi mẫu:
   - `users`: 18 bản ghi (1 Admin, 2 Staff, 15 Patient)
   - `patients`: 15 bản ghi
   - `specialties`: 8 bản ghi
   - `doctors`: 10 bản ghi
   - `doctor_schedules`: 87 ca làm việc
   - `appointments`: 28 lịch khám (đủ 6 trạng thái, có 6 lịch hôm nay)
   - `medical_records`: 12 hồ sơ bệnh án
   - `clinic_settings`: 10 cấu hình phòng khám
3. Chạy thử truy vấn **MySQLi Prepared Statement** (`prepare`, `bind_param`, `execute`), kiểm tra `password_verify()` và kiểm tra toàn vẹn không có lịch trùng giờ.

---

## 5. Xử lý lỗi thường gặp

| Lỗi | Nguyên nhân | Cách khắc phục |
| :--- | :--- | :--- |
| `Không thể kết nối cơ sở dữ liệu` | Dịch vụ MySQL trong XAMPP chưa chạy | Mở XAMPP Control Panel -> bấm **Start** tại dòng **MySQL** |
| `Unknown database 'cliniccare_db'` | Chưa import file SQL | Thực hiện bước Import ở Mục 2 |
| `Access denied for user 'root'` | Máy của bạn đã đặt mật khẩu cho user `root` | Cập nhật biến `$password` trong `config/database.php` |
| Lỗi font tiếng Việt | Import sai bảng mã | Đảm bảo chọn `utf8mb4` / `utf-8` khi import trong phpMyAdmin |
