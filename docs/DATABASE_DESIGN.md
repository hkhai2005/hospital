# THIẾT KẾ CƠ SỞ DỮ LIỆU – CLINICCARE

---

## 1. Thông tin chung

- **Tên cơ sở dữ liệu:** `cliniccare_db`
- **Hệ quản trị:** MySQL 8.x / MariaDB 10.11 (XAMPP)
- **Bảng mã & Collation:** `utf8mb4` / `utf8mb4_unicode_ci` (hỗ trợ đầy đủ tiếng Việt có dấu)
- **Storage Engine:** `InnoDB` (hỗ trợ Foreign Key và Transaction)
- **Tổng số bảng:** 8 bảng (`users`, `patients`, `specialties`, `doctors`, `doctor_schedules`, `appointments`, `medical_records`, `clinic_settings`)

---

## 2. Sơ đồ quan hệ thực thể (ERD)

```mermaid
erDiagram
    users ||--o| patients : "1-1 tai khoan benh nhan"
    users ||--o| doctors : "1-0..1 tuy chon"
    specialties ||--o{ doctors : "1-n chuyen khoa"
    specialties ||--o{ appointments : "1-n lich kham"
    doctors ||--o{ doctor_schedules : "1-n lich lam viec"
    doctors ||--o{ appointments : "1-n lich kham"
    patients ||--o{ appointments : "1-n dat lich"
    appointments ||--o| medical_records : "1-0..1 ho so benh an"
    patients ||--o{ medical_records : "1-n lich su benh an"
    doctors ||--o{ medical_records : "1-n bac si kham"
    users ||--o{ appointments : "1-n nguoi tao lich"
    users ||--o{ medical_records : "1-n nguoi lap ho so"

    users {
        int id PK
        varchar username UK
        varchar email UK
        varchar password
        varchar full_name
        enum role
        enum status
        varchar remember_token
        datetime last_login_at
        timestamp created_at
        timestamp updated_at
    }

    patients {
        int id PK
        int user_id FK, UK
        varchar patient_code UK
        varchar full_name
        date date_of_birth
        enum gender
        varchar phone
        varchar address
        text notes
        timestamp created_at
        timestamp updated_at
    }

    specialties {
        int id PK
        varchar specialty_code UK
        varchar specialty_name UK
        text description
        varchar icon
        enum status
        timestamp created_at
        timestamp updated_at
    }

    doctors {
        int id PK
        varchar doctor_code UK
        int user_id FK, UK
        int specialty_id FK
        varchar full_name
        enum gender
        date date_of_birth
        varchar phone
        varchar email UK
        varchar avatar
        varchar degree
        tinyint experience_years
        text description
        enum status
        timestamp created_at
        timestamp updated_at
    }

    doctor_schedules {
        int id PK
        int doctor_id FK
        tinyint weekday
        time start_time
        time end_time
        smallint slot_duration
        enum status
        timestamp created_at
        timestamp updated_at
    }

    appointments {
        int id PK
        varchar appointment_code UK
        int patient_id FK
        int doctor_id FK
        int specialty_id FK
        date appointment_date
        time start_time
        time end_time
        text reason
        text note
        varchar cancel_reason
        enum status
        int created_by FK
        timestamp created_at
        timestamp updated_at
    }

    medical_records {
        int id PK
        varchar record_code UK
        int appointment_id FK, UK
        int patient_id FK
        int doctor_id FK
        date examination_date
        text reason
        text symptoms
        text diagnosis
        text treatment
        text notes
        int created_by FK
        timestamp created_at
        timestamp updated_at
    }

    clinic_settings {
        int id PK
        varchar setting_key UK
        text setting_value
        varchar description
        timestamp updated_at
    }
```

---

## 3. Phân tích quan hệ giữa các bảng

| Quan hệ | Loại | Giải thích nghiệp vụ |
| :--- | :---: | :--- |
| `users` — `patients` | **1 - 1** | Mỗi bệnh nhân trong hệ thống gắn với đúng 1 tài khoản `users` có `role = 'patient'` (ràng buộc `UNIQUE` trên `patients.user_id`). Điều này giúp thống nhất việc đăng nhập, khóa/mở khóa tài khoản bệnh nhân. |
| `users` — `doctors` | **1 - 0..1** | Cột `doctors.user_id` cho phép `NULL` (vì trong phạm vi đồ án, bác sĩ chưa cần phân hệ đăng nhập riêng, nhưng cấu trúc vẫn sẵn sàng mở rộng). |
| `specialties` — `doctors` | **1 - n** | Một chuyên khoa có nhiều bác sĩ; mỗi bác sĩ thuộc 1 chuyên khoa chính. |
| `doctors` — `doctor_schedules` | **1 - n** | Một bác sĩ có nhiều ca làm việc theo các thứ trong tuần (ví dụ: Thứ 2 ca sáng 08:00–12:00 và ca chiều 13:30–17:30). |
| `patients` — `appointments` | **1 - n** | Một bệnh nhân có thể đặt nhiều lịch khám ở nhiều thời điểm khác nhau. |
| `doctors` — `appointments` | **1 - n** | Một bác sĩ tiếp nhận nhiều lịch khám (không trùng giờ nhau). |
| `specialties` — `appointments` | **1 - n** | Lưu vết `specialty_id` tại thời điểm đặt lịch để đảm bảo thống kê theo chuyên khoa chính xác ngay cả khi bác sĩ thay đổi chuyên khoa sau này. |
| `appointments` — `medical_records` | **1 - 0..1** | Một lịch khám hợp lệ có tối đa 1 hồ sơ bệnh án (`UNIQUE` trên `medical_records.appointment_id`). Các lịch chờ xác nhận hoặc đã hủy chưa có hồ sơ bệnh án. |
| `patients` — `medical_records` | **1 - n** | Giúp truy vấn trực tiếp lịch sử bệnh án của một bệnh nhân nhanh chóng mà không cần join sâu. |
| `doctors` — `medical_records` | **1 - n** | Ghi nhận bác sĩ trực tiếp thực hiện khám và lập chẩn đoán. |

---

## 4. Chi tiết cấu trúc từng bảng

### 4.1. Bảng `users` (Tài khoản hệ thống)
Lưu trữ thông tin đăng nhập và phân quyền cho Admin, Staff và Patient.

| Cột | Kiểu dữ liệu | Ràng buộc | Mô tả |
| :--- | :--- | :--- | :--- |
| `id` | `INT UNSIGNED` | PK, AUTO_INCREMENT | Mã định danh tài khoản |
| `username` | `VARCHAR(50)` | NOT NULL, UNIQUE | Tên đăng nhập |
| `email` | `VARCHAR(120)` | NOT NULL, UNIQUE | Email đăng nhập & liên hệ |
| `password` | `VARCHAR(255)` | NOT NULL | Mật khẩu đã mã hóa bằng `password_hash()` |
| `full_name` | `VARCHAR(120)` | NOT NULL | Họ tên hiển thị |
| `role` | `ENUM('admin','staff','patient')` | NOT NULL, DEFAULT `'patient'` | Vai trò phân quyền |
| `status` | `ENUM('active','locked')` | NOT NULL, DEFAULT `'active'` | Trạng thái tài khoản |
| `remember_token` | `VARCHAR(64)` | NULL | Hash của token ghi nhớ đăng nhập |
| `last_login_at` | `DATETIME` | NULL | Lần đăng nhập gần nhất |
| `created_at` | `TIMESTAMP` | DEFAULT CURRENT_TIMESTAMP | Ngày tạo |
| `updated_at` | `TIMESTAMP` | DEFAULT CURRENT_TIMESTAMP ON UPDATE | Ngày cập nhật |

- **Index:** `idx_users_role_status (role, status)`.

---

### 4.2. Bảng `patients` (Thông tin bệnh nhân)

| Cột | Kiểu dữ liệu | Ràng buộc | Mô tả |
| :--- | :--- | :--- | :--- |
| `id` | `INT UNSIGNED` | PK, AUTO_INCREMENT | ID bệnh nhân |
| `user_id` | `INT UNSIGNED` | NOT NULL, UNIQUE, FK -> `users(id)` | Tài khoản liên kết (`ON DELETE RESTRICT`) |
| `patient_code` | `VARCHAR(20)` | NOT NULL, UNIQUE | Mã bệnh nhân (VD: `BN0001`) |
| `full_name` | `VARCHAR(120)` | NOT NULL | Họ và tên |
| `date_of_birth` | `DATE` | NOT NULL | Ngày sinh |
| `gender` | `ENUM('male','female','other')` | NOT NULL, DEFAULT `'other'` | Giới tính |
| `phone` | `VARCHAR(20)` | NOT NULL | Số điện thoại |
| `address` | `VARCHAR(255)` | NULL | Địa chỉ liên hệ |
| `notes` | `TEXT` | NULL | Ghi chú bổ sung (tiền sử dị ứng, lưu ý) |
| `created_at` | `TIMESTAMP` | DEFAULT CURRENT_TIMESTAMP | Ngày tạo |
| `updated_at` | `TIMESTAMP` | DEFAULT CURRENT_TIMESTAMP ON UPDATE | Ngày cập nhật |

- **Index:** `idx_patients_full_name (full_name)`, `idx_patients_phone (phone)`, `idx_patients_gender (gender)`.

---

### 4.3. Bảng `specialties` (Chuyên khoa)

| Cột | Kiểu dữ liệu | Ràng buộc | Mô tả |
| :--- | :--- | :--- | :--- |
| `id` | `INT UNSIGNED` | PK, AUTO_INCREMENT | ID chuyên khoa |
| `specialty_code` | `VARCHAR(20)` | NOT NULL, UNIQUE | Mã chuyên khoa (VD: `CK01`) |
| `specialty_name` | `VARCHAR(100)` | NOT NULL, UNIQUE | Tên chuyên khoa |
| `description` | `TEXT` | NULL | Mô tả chuyên khoa |
| `icon` | `VARCHAR(50)` | NOT NULL, DEFAULT `'bi-heart-pulse'` | Lớp icon Bootstrap Icons |
| `status` | `ENUM('active','inactive')` | NOT NULL, DEFAULT `'active'` | Trạng thái hoạt động |
| `created_at` | `TIMESTAMP` | DEFAULT CURRENT_TIMESTAMP | Ngày tạo |
| `updated_at` | `TIMESTAMP` | DEFAULT CURRENT_TIMESTAMP ON UPDATE | Ngày cập nhật |

---

### 4.4. Bảng `doctors` (Bác sĩ)

| Cột | Kiểu dữ liệu | Ràng buộc | Mô tả |
| :--- | :--- | :--- | :--- |
| `id` | `INT UNSIGNED` | PK, AUTO_INCREMENT | ID bác sĩ |
| `doctor_code` | `VARCHAR(20)` | NOT NULL, UNIQUE | Mã bác sĩ (VD: `BS001`) |
| `user_id` | `INT UNSIGNED` | NULL, UNIQUE, FK -> `users(id)` | Tài khoản tùy chọn (`ON DELETE SET NULL`) |
| `specialty_id` | `INT UNSIGNED` | NOT NULL, FK -> `specialties(id)` | Chuyên khoa (`ON DELETE RESTRICT`) |
| `full_name` | `VARCHAR(120)` | NOT NULL | Họ tên bác sĩ |
| `gender` | `ENUM('male','female','other')` | NOT NULL, DEFAULT `'male'` | Giới tính |
| `date_of_birth` | `DATE` | NULL | Ngày sinh |
| `phone` | `VARCHAR(20)` | NOT NULL | Số điện thoại |
| `email` | `VARCHAR(120)` | NOT NULL, UNIQUE | Email công việc |
| `avatar` | `VARCHAR(255)` | NULL | Đường dẫn ảnh đại diện |
| `degree` | `VARCHAR(100)` | NOT NULL | Trình độ chuyên môn (VD: `BS. CKII`, `ThS. BS`) |
| `experience_years` | `TINYINT UNSIGNED` | NOT NULL, DEFAULT `0` | Số năm kinh nghiệm |
| `description` | `TEXT` | NULL | Giới thiệu & quá trình công tác |
| `status` | `ENUM('active','inactive')` | NOT NULL, DEFAULT `'active'` | Trạng thái làm việc |
| `created_at` | `TIMESTAMP` | DEFAULT CURRENT_TIMESTAMP | Ngày tạo |
| `updated_at` | `TIMESTAMP` | DEFAULT CURRENT_TIMESTAMP ON UPDATE | Ngày cập nhật |

- **Index:** `idx_doctors_specialty (specialty_id)`, `idx_doctors_status (status)`, `idx_doctors_full_name (full_name)`.

---

### 4.5. Bảng `doctor_schedules` (Lịch làm việc định kỳ của bác sĩ)

| Cột | Kiểu dữ liệu | Ràng buộc | Mô tả |
| :--- | :--- | :--- | :--- |
| `id` | `INT UNSIGNED` | PK, AUTO_INCREMENT | ID ca làm việc |
| `doctor_id` | `INT UNSIGNED` | NOT NULL, FK -> `doctors(id)` | Bác sĩ (`ON DELETE CASCADE`) |
| `weekday` | `TINYINT UNSIGNED` | NOT NULL | Thứ trong tuần (`1` = Thứ 2 ... `7` = Chủ nhật) |
| `start_time` | `TIME` | NOT NULL | Giờ bắt đầu ca (VD: `08:00:00`) |
| `end_time` | `TIME` | NOT NULL | Giờ kết thúc ca (VD: `12:00:00`) |
| `slot_duration` | `SMALLINT UNSIGNED` | NOT NULL, DEFAULT `30` | Thời lượng mỗi khung khám (phút) |
| `status` | `ENUM('active','inactive')` | NOT NULL, DEFAULT `'active'` | Trạng thái áp dụng |
| `created_at` | `TIMESTAMP` | DEFAULT CURRENT_TIMESTAMP | Ngày tạo |
| `updated_at` | `TIMESTAMP` | DEFAULT CURRENT_TIMESTAMP ON UPDATE | Ngày cập nhật |

- **Index:** `idx_schedules_doctor_day (doctor_id, weekday, status)`.

---

### 4.6. Bảng `appointments` (Lịch khám)

| Cột | Kiểu dữ liệu | Ràng buộc | Mô tả |
| :--- | :--- | :--- | :--- |
| `id` | `INT UNSIGNED` | PK, AUTO_INCREMENT | ID lịch khám |
| `appointment_code` | `VARCHAR(25)` | NOT NULL, UNIQUE | Mã lịch khám (VD: `LK20261128001`) |
| `patient_id` | `INT UNSIGNED` | NOT NULL, FK -> `patients(id)` | Bệnh nhân (`ON DELETE RESTRICT`) |
| `doctor_id` | `INT UNSIGNED` | NOT NULL, FK -> `doctors(id)` | Bác sĩ (`ON DELETE RESTRICT`) |
| `specialty_id` | `INT UNSIGNED` | NOT NULL, FK -> `specialties(id)` | Chuyên khoa (`ON DELETE RESTRICT`) |
| `appointment_date` | `DATE` | NOT NULL | Ngày khám |
| `start_time` | `TIME` | NOT NULL | Giờ bắt đầu |
| `end_time` | `TIME` | NOT NULL | Giờ kết thúc |
| `reason` | `TEXT` | NOT NULL | Lý do khám |
| `note` | `TEXT` | NULL | Ghi chú nội bộ của phòng khám |
| `cancel_reason` | `VARCHAR(255)` | NULL | Lý do hủy / từ chối lịch |
| `status` | `ENUM('pending','confirmed','in_progress','completed','cancelled','no_show')` | NOT NULL, DEFAULT `'pending'` | Trạng thái lịch khám |
| `created_by` | `INT UNSIGNED` | NULL, FK -> `users(id)` | Người tạo lịch (`ON DELETE SET NULL`) |
| `created_at` | `TIMESTAMP` | DEFAULT CURRENT_TIMESTAMP | Ngày đặt lịch |
| `updated_at` | `TIMESTAMP` | DEFAULT CURRENT_TIMESTAMP ON UPDATE | Ngày cập nhật |

- **Index:**
  - `idx_appt_doctor_date_status (doctor_id, appointment_date, status)` — tối ưu truy vấn kiểm tra trùng lịch và lấy slot trống.
  - `idx_appt_patient_date (patient_id, appointment_date)` — tối ưu tra cứu lịch sử đặt khám của bệnh nhân.
  - `idx_appt_date_status (appointment_date, status)` — tối ưu Dashboard & báo cáo thống kê.

---

### 4.7. Bảng `medical_records` (Hồ sơ bệnh án)

| Cột | Kiểu dữ liệu | Ràng buộc | Mô tả |
| :--- | :--- | :--- | :--- |
| `id` | `INT UNSIGNED` | PK, AUTO_INCREMENT | ID hồ sơ bệnh án |
| `record_code` | `VARCHAR(25)` | NOT NULL, UNIQUE | Mã hồ sơ (VD: `BA20261128001`) |
| `appointment_id` | `INT UNSIGNED` | NOT NULL, UNIQUE, FK -> `appointments(id)` | Lịch khám tương ứng (`ON DELETE RESTRICT`) |
| `patient_id` | `INT UNSIGNED` | NOT NULL, FK -> `patients(id)` | Bệnh nhân (`ON DELETE RESTRICT`) |
| `doctor_id` | `INT UNSIGNED` | NOT NULL, FK -> `doctors(id)` | Bác sĩ khám (`ON DELETE RESTRICT`) |
| `examination_date` | `DATE` | NOT NULL | Ngày khám |
| `reason` | `TEXT` | NULL | Lý do khám |
| `symptoms` | `TEXT` | NOT NULL | Triệu chứng ghi nhận |
| `diagnosis` | `TEXT` | NOT NULL | Chẩn đoán |
| `treatment` | `TEXT` | NOT NULL | Hướng điều trị / lời khuyên |
| `notes` | `TEXT` | NULL | Ghi chú thêm / hẹn tái khám |
| `created_by` | `INT UNSIGNED` | NULL, FK -> `users(id)` | Người lập hồ sơ (`ON DELETE SET NULL`) |
| `created_at` | `TIMESTAMP` | DEFAULT CURRENT_TIMESTAMP | Ngày tạo |
| `updated_at` | `TIMESTAMP` | DEFAULT CURRENT_TIMESTAMP ON UPDATE | Ngày cập nhật |

- **Index:** `idx_records_patient_date (patient_id, examination_date)`, `idx_records_doctor_date (doctor_id, examination_date)`.

---

### 4.8. Bảng `clinic_settings` (Cấu hình phòng khám)

| Cột | Kiểu dữ liệu | Ràng buộc | Mô tả |
| :--- | :--- | :--- | :--- |
| `id` | `INT UNSIGNED` | PK, AUTO_INCREMENT | ID cấu hình |
| `setting_key` | `VARCHAR(100)` | NOT NULL, UNIQUE | Tên khóa cấu hình |
| `setting_value` | `TEXT` | NULL | Giá trị cấu hình |
| `description` | `VARCHAR(255)` | NULL | Mô tả ý nghĩa |
| `updated_at` | `TIMESTAMP` | DEFAULT CURRENT_TIMESTAMP ON UPDATE | Thời điểm cập nhật |

**Các khóa cấu hình mặc định:**
- `clinic_name`: `Phòng khám Đa khoa ClinicCare`
- `clinic_phone`: `1900 6868`
- `clinic_email`: `contact@cliniccare.vn`
- `clinic_address`: `128 Nguyễn Văn Cừ, Quận 5, TP. Hồ Chí Minh`
- `work_start_time`: `08:00`
- `work_end_time`: `17:30`
- `lunch_start_time`: `12:00`
- `lunch_end_time`: `13:30`
- `default_slot_duration`: `30` (phút)
- `cancel_before_hours`: `2` (giờ)

---

## 5. Phương thức kết nối MySQLi (`$conn`)

Toàn bộ hệ thống sử dụng **PHP MySQLi hướng đối tượng (`new mysqli`)**, không sử dụng PDO:

- **Tệp kết nối trung tâm:** `config/database.php`
  ```php
  $servername = 'localhost';
  $username   = 'root';
  $password   = '';
  $dbname     = 'cliniccare_db';
  $conn = new mysqli($servername, $username, $password, $dbname);
  $conn->set_charset('utf8mb4');
  ```
- **Sử dụng thống nhất:** Mọi tệp PHP thao tác cơ sở dữ liệu đều nạp chung biến `$conn` thông qua `require_once` và thực thi truy vấn có tham số bằng **MySQLi Prepared Statements** (`$conn->prepare()`, `bind_param()`, `execute()`) thông qua bộ trợ giúp `app/helpers/db_helpers.php`.
- **Xử lý lỗi an toàn:** Lỗi kỹ thuật chỉ ghi vào `error_log()`, không để lộ thông tin cấu hình hay câu truy vấn lên giao diện người dùng.

---

## 6. Dữ liệu mẫu đã xây dựng (`database/cliniccare_db.sql`)

Tệp `database/cliniccare_db.sql` đã tích hợp đầy đủ schema (8 bảng, khóa ngoại, index, ràng buộc `CHECK`) và dữ liệu giả lập nhất quán 100%:
- **Tài khoản (`users`):** 18 bản ghi — 1 Admin (`admin`), 2 Staff (`staff_lan`, `staff_hung`), 15 Bệnh nhân (14 hoạt động, 1 bị khóa `dinhtrongnghia`). Tất cả mật khẩu được hash bằng `PASSWORD_BCRYPT`.
- **Bệnh nhân (`patients`):** 15 hồ sơ (`BN0001` – `BN0015`) gắn 1-1 với 15 tài khoản bệnh nhân.
- **Chuyên khoa (`specialties`):** 8 chuyên khoa (`CK01` – `CK08`).
- **Bác sĩ (`doctors`):** 10 bác sĩ (`BS001` – `BS010`, gồm 9 hoạt động và 1 tạm ngừng `BS010` để kiểm thử nghiệp vụ).
- **Lịch làm việc (`doctor_schedules`):** 87 ca làm việc định kỳ (Thứ 2 – Thứ 7, ca sáng & ca chiều, slot 30 phút).
- **Lịch khám (`appointments`):** 28 lịch khám trải đều 5 tháng gần đây, hôm nay (`CURDATE()`) và những ngày sắp tới với đủ 6 trạng thái (`pending`, `confirmed`, `in_progress`, `completed`, `cancelled`, `no_show`), đảm bảo 0 xung đột khung giờ bác sĩ.
- **Hồ sơ bệnh án (`medical_records`):** 12 hồ sơ bệnh án giả lập (`BA2026-0001` – `BA2026-0012`) gắn 1-1 chính xác với 12 lịch khám đã hoàn thành.
- **Cấu hình phòng khám (`clinic_settings`):** 10 khóa cấu hình (thông tin phòng khám, khung giờ làm việc 08:00–17:30, nghỉ trưa 12:00–13:30, slot 30 phút, hạn hủy lịch 2 giờ).
