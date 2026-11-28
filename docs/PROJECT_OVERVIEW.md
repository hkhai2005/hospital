# TỔNG QUAN DỰ ÁN – CLINICCARE
**Hệ thống quản lý bệnh nhân và lịch khám cho phòng khám**

---

## 1. Thông tin chung

- **Tên đề tài:** CLINICCARE – Hệ thống quản lý bệnh nhân và lịch khám cho phòng khám.
- **Loại hình dự án:** Đồ án chuyên ngành Công nghệ Thông tin / Kỹ thuật Phần mềm.
- **Môi trường triển khai:** Localhost trên máy tính cá nhân sử dụng XAMPP (Apache + PHP 8.4 + MariaDB 10.11 / MySQL).
- **Ngôn ngữ giao diện:** Tiếng Việt.
- **Phạm vi dữ liệu:** Dữ liệu giả lập phục vụ học tập, thuyết trình và kiểm thử (không sử dụng thông tin bệnh nhân thật và không phục vụ vận hành y tế thực tế).

---

## 2. Bối cảnh và Mục tiêu

### 2.1. Bối cảnh thực tế
Tại nhiều phòng khám vừa và nhỏ, việc tiếp nhận đăng ký khám, sắp xếp lịch làm việc của bác sĩ, quản lý thông tin bệnh nhân và lưu trữ kết quả khám vẫn thực hiện thủ công qua sổ sách hoặc bảng tính rời rạc. Điều này dẫn đến các vấn đề thường gặp:
- Trùng lịch khám của bác sĩ trong cùng khung giờ.
- Bệnh nhân phải chờ đợi lâu, khó theo dõi trạng thái lịch đã đặt.
- Khó tra cứu nhanh lịch sử khám bệnh và hồ sơ bệnh án trước đó.
- Khó tổng hợp số liệu thống kê theo ngày, tháng, chuyên khoa hay bác sĩ.

### 2.2. Mục tiêu của hệ thống
1. **Số hóa quy trình đặt lịch khám:** Cho phép bệnh nhân chủ động tìm bác sĩ theo chuyên khoa, xem khung giờ còn trống và đặt lịch trực tuyến theo từng bước rõ ràng.
2. **Kiểm soát chặt chẽ lịch khám:** Ngăn chặn trùng lịch bác sĩ ở tầng backend, kiểm tra khung giờ làm việc cấu hình, kiểm tra trạng thái hoạt động của bác sĩ và tài khoản bệnh nhân.
3. **Chuẩn hóa công tác quản trị phòng khám:** Cung cấp giao diện quản trị trực quan cho Admin và Nhân viên (Staff) để quản lý bệnh nhân, bác sĩ, chuyên khoa, lịch khám, hồ sơ bệnh án, tài khoản và báo cáo thống kê.
4. **Đảm bảo tính thực tế và dễ bảo trì:** Xây dựng bằng PHP thuần theo mô hình MVC đơn giản, kết hợp **MySQLi (`new mysqli`) + Prepared Statements** và cơ sở dữ liệu MySQL/MariaDB chuẩn hóa, dễ hiểu và dễ mở rộng.

---

## 3. Đối tượng sử dụng (Actors)

| Vai trò | Mô tả | Phân hệ truy cập |
| :--- | :--- | :--- |
| **Khách vãng lai (Guest)** | Người dùng chưa đăng nhập truy cập website phòng khám | Trang chủ, xem chuyên khoa, tìm kiếm & xem chi tiết bác sĩ, xem hướng dẫn/liên hệ, đăng ký, đăng nhập |
| **Bệnh nhân (Patient)** | Người dùng đã có tài khoản bệnh nhân hoạt động | Toàn bộ chức năng khách vãng lai + Đặt lịch khám, Lịch khám của tôi (xem/hủy), Lịch sử khám & kết quả bệnh án cá nhân, Quản lý hồ sơ cá nhân & đổi mật khẩu |
| **Nhân viên phòng khám (Staff)** | Nhân viên lễ tân / điều phối vận hành hằng ngày | Phân hệ Admin (`/admin`): Tổng quan, Quản lý bệnh nhân, Quản lý bác sĩ, Quản lý chuyên khoa, Quản lý lịch khám (theo bảng/lịch/bác sĩ/bệnh nhân), Quản lý hồ sơ bệnh án, Thống kê báo cáo |
| **Quản trị viên (Admin)** | Người có toàn quyền quản trị hệ thống | Toàn bộ chức năng của Staff + **Quản lý tài khoản & phân quyền** + **Cài đặt hệ thống** (khung giờ làm việc, thời lượng slot, hạn hủy lịch, thông tin phòng khám) |

> **Lưu ý về Bác sĩ:** Trong phạm vi đồ án này, Bác sĩ là thực thể dữ liệu được quản lý tập trung (thông tin cá nhân, chuyên khoa, lịch làm việc định kỳ theo thứ) và được phân công vào lịch khám, không tách phân hệ đăng nhập riêng để giữ kiến trúc tinh gọn và tập trung đúng trọng tâm.

---

## 4. Phạm vi hệ thống

### 4.1. Trong phạm vi (In-Scope)
- 2 phân hệ giao diện độc lập: **Phân hệ Bệnh nhân (`/`)** và **Phân hệ Quản trị (`/admin`)**.
- Xác thực & phân quyền theo vai trò (Role-Based Access Control: `admin`, `staff`, `patient`) với Session bảo mật, `password_hash`/`password_verify`, và CSRF token.
- CRUD đầy đủ kết nối trực tiếp MySQL qua **MySQLi (`$conn = new mysqli(...)`)** cho: Bệnh nhân, Bác sĩ & Lịch làm việc bác sĩ, Chuyên khoa, Lịch khám, Hồ sơ bệnh án, Tài khoản, Cài đặt phòng khám.
- Nghiệp vụ lõi: Kiểm tra trùng lịch khám, quản lý lịch theo ngày/tuần/tháng/bác sĩ/bệnh nhân, quy trình đặt lịch 6 bước, xuất báo cáo CSV, biểu đồ trực quan với Chart.js.
- Bộ tài liệu đầy đủ phục vụ báo cáo và bảo vệ đồ án.

### 4.2. Ngoài phạm vi (Out-of-Scope)
- Thanh toán trực tuyến (cổng thanh toán ngân hàng/ví điện tử).
- Kê đơn thuốc điện tử kết nối kho dược và quản lý hóa đơn tài chính phức tạp.
- Gửi SMS/Email thật qua SMTP bên thứ ba (có thể mở rộng ở giai đoạn sau).
- Phân hệ đăng nhập riêng cho bác sĩ.
- Không cam kết đạt tiêu chuẩn pháp lý/bảo mật triển khai y tế thực tế (như HIPAA/ISO 27001).

---

## 5. Công nghệ sử dụng

| Lớp | Công nghệ | Mục đích sử dụng |
| :--- | :--- | :--- |
| **Backend** | PHP 8.x thuần (kiểm thử trên PHP 8.4) | Xử lý nghiệp vụ theo mô hình MVC đơn giản, không dùng framework |
| **Cơ sở dữ liệu** | MySQL / MariaDB 10.11 (XAMPP) | Lưu trữ dữ liệu quan hệ chuẩn hóa (`cliniccare_db`) |
| **Truy vấn DB** | PHP MySQLi (`new mysqli` + Prepared Statements) | Kết nối chung qua biến `$conn`, dùng `prepare`, `bind_param`, `execute` chống SQL Injection |
| **Frontend** | HTML5, CSS3, JavaScript (ES6+) | Xây dựng giao diện và tương tác người dùng |
| **UI Framework** | Bootstrap 5 & Bootstrap Icons | Thiết kế responsive, component nhất quán |
| **Biểu đồ** | Chart.js | Biểu đồ thống kê lượt khám, trạng thái, bệnh nhân mới |
| **Giao tiếp bất đồng bộ** | Fetch API (AJAX) | Tải danh sách bác sĩ theo chuyên khoa, khung giờ trống, dữ liệu lịch khám |
| **Font chữ** | Google Fonts – Inter | Typography hiện đại, hiển thị tiếng Việt sắc nét |
| **Quản trị DB** | phpMyAdmin | Import/Export SQL và kiểm tra dữ liệu |

---

## 6. Kiến trúc hệ thống & Cấu trúc thư mục

Hệ thống áp dụng **Simple MVC** kết hợp các điểm vào (entry points) rõ ràng để chạy trực tiếp trên XAMPP (`http://localhost/hospital/`) mà không phụ thuộc cấu hình `mod_rewrite` phức tạp:

```text
hospital/ (ClinicCare)
├── index.php                     # Trang chủ công khai / phân hệ bệnh nhân
├── .gitignore
├── README.md
├── DEMO_ACCOUNTS.md
│
├── config/
│   ├── config.php                # Cấu hình chung (BASE_URL, timezone, session, upload)
│   └── database.php              # Kết nối MySQLi ($conn = new mysqli(...)) tới cliniccare_db, charset utf8mb4
│
├── app/
│   ├── helpers/                  # Hàm hỗ trợ (helpers.php, db_helpers.php cho MySQLi Prepared Statements)
│   ├── middleware/               # Kiểm tra đăng nhập & phân quyền (AuthMiddleware, RoleMiddleware)
│   ├── models/                   # Tương tác MySQL qua MySQLi $conn (User, Patient, Doctor, Specialty, Schedule, Appointment, MedicalRecord, Setting)
│   ├── services/                 # Xử lý nghiệp vụ lõi (AppointmentService, SlotService, ReportService)
│   ├── controllers/              # Điều phối Request -> Service/Model -> View
│   │   ├── AuthController.php
│   │   ├── PublicController.php
│   │   ├── PatientPortalController.php
│   │   └── admin/                # Dashboard, Patient, Doctor, Specialty, Appointment, MedicalRecord, Account, Report, Setting
│   └── views/
│       ├── layouts/              # admin.php, patient.php, auth.php
│       ├── components/           # sidebar, navbar, breadcrumb, pagination, flash_toast, empty_state, confirm_modal
│       ├── auth/
│       ├── public/
│       ├── patient/
│       └── admin/
│
├── admin/                        # Entry points phân hệ quản trị (/admin)
│   ├── index.php                 # Chuyển hướng -> dashboard.php
│   ├── dashboard.php
│   ├── patients/                 # index.php, create.php, edit.php, detail.php, action.php
│   ├── doctors/                  # index.php, create.php, edit.php, detail.php, schedules.php, action.php
│   ├── specialties/              # index.php, action.php
│   ├── appointments/             # index.php, create.php, edit.php, detail.php, by_doctor.php, by_patient.php, action.php
│   ├── medical_records/          # index.php, create.php, edit.php, detail.php
│   ├── accounts/                 # index.php, create.php, edit.php, action.php
│   ├── reports/                  # index.php, export_csv.php
│   └── settings/                 # index.php
│
├── patient/                      # Entry points phân hệ bệnh nhân đã đăng nhập
│   ├── dashboard.php
│   ├── booking.php
│   ├── appointments.php
│   ├── appointment_detail.php
│   ├── medical_history.php
│   └── profile.php
│
├── public/                       # Các trang công khai
│   ├── doctors.php
│   ├── doctor_detail.php
│   ├── specialties.php
│   ├── guide.php
│   └── contact.php
│
├── auth/                         # Xác thực
│   ├── login.php
│   ├── register.php
│   └── logout.php
│
├── api/                          # JSON Fetch API endpoints
│   ├── doctors_by_specialty.php
│   ├── available_slots.php
│   ├── appointments_calendar.php
│   └── dashboard_charts.php
│
├── assets/
│   ├── css/                      # style.css, admin.css, patient.css
│   ├── js/                       # app.js, booking.js, calendar.js, charts.js
│   └── images/                   # logo.svg, hero, doctors, clinic, specialties
│
├── uploads/
│   ├── doctors/                  # Ảnh đại diện bác sĩ upload
│   └── patients/                 # Dự phòng tệp liên quan bệnh nhân
│
├── database/
│   ├── cliniccare_db.sql         # Schema + Foreign Keys + Index + Dữ liệu mẫu
│   └── README_DATABASE.md
│
└── docs/                         # Tài liệu đồ án
    ├── PROJECT_OVERVIEW.md
    ├── REQUIREMENTS.md
    ├── DATABASE_DESIGN.md
    ├── USE_CASES.md
    ├── UI_DESIGN.md
    ├── IMAGE_ASSETS.md
    ├── INSTALLATION.md
    ├── TEST_CASES.md
    └── REPORT_OUTLINE.md
```

---

## 7. Kế hoạch triển khai theo từng Phase

| Phase | Tên giai đoạn | Kết quả bàn giao chính |
| :--- | :--- | :--- |
| **Phase 1** | Phân tích & Lập kế hoạch | 5 tài liệu nền tảng trong `docs/` + Kế hoạch triển khai + Thiết kế DB & UI |
| **Phase 2** | Thiết kế giao diện & Cấu trúc khung | CSS hệ màu ClinicCare, SVG logo, hình ảnh/placeholder chất lượng cao, Layouts & Components tái sử dụng, giao diện các màn hình trọng yếu |
| **Phase 3** | Cơ sở dữ liệu & Dữ liệu mẫu | `database/cliniccare_db.sql`, import thực tế vào MariaDB XAMPP, kiểm tra toàn vẹn dữ liệu & khóa ngoại |
| **Phase 4** | Xác thực & Phân quyền | Đăng ký, đăng nhập, đăng xuất, remember/session security, CSRF, middleware bảo vệ URL theo vai trò |
| **Phase 5** | Triển khai Phân hệ Admin | 9 module quản trị: Dashboard, Bệnh nhân, Bác sĩ & Lịch làm việc, Chuyên khoa, Lịch khám (Bảng/Ngày/Tuần/Tháng/Theo BS/Theo BN), Hồ sơ bệnh án, Tài khoản, Thống kê & CSV, Cài đặt |
| **Phase 6** | Triển khai Phân hệ Bệnh nhân | Trang chủ, Tìm bác sĩ, Chi tiết bác sĩ, Đặt lịch 6 bước (AJAX slot thực), Lịch khám của tôi, Hồ sơ cá nhân, Lịch sử khám |
| **Phase 7** | Kiểm thử toàn diện | Kiểm tra lỗi PHP/SQL, test CRUD, test trùng lịch, test phân quyền trái phép, responsive, fix toàn bộ lỗi phát sinh |
| **Phase 8** | Hoàn thiện tài liệu & Bàn giao | `README.md`, `INSTALLATION.md`, `DEMO_ACCOUNTS.md`, `TEST_CASES.md`, `REPORT_OUTLINE.md`, `IMAGE_ASSETS.md` |
