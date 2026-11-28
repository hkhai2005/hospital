# PHÂN TÍCH USE CASE – CLINICCARE

---

## 1. Sơ đồ Use Case tổng quan

```mermaid
flowchart LR
    Guest(["Khách vãng lai"])
    Patient(["Bệnh nhân"])
    Staff(["Nhân viên / Staff"])
    Admin(["Quản trị viên / Admin"])

    subgraph Public["Phân hệ Công khai & Xác thực"]
        UC_Home["Xem trang chủ, chuyên khoa, bác sĩ"]
        UC_Register["Đăng ký tài khoản bệnh nhân"]
        UC_Login["Đăng nhập / Đăng xuất"]
    end

    subgraph PatientPortal["Phân hệ Bệnh nhân"]
        UC_Book["Đặt lịch khám trực tuyến"]
        UC_MyAppt["Xem & Hủy lịch khám của tôi"]
        UC_History["Xem lịch sử khám & bệnh án cá nhân"]
        UC_Profile["Cập nhật hồ sơ & Đổi mật khẩu"]
    end

    subgraph AdminPortal["Phân hệ Quản trị"]
        UC_Dash["Xem Dashboard & Thống kê báo cáo"]
        UC_PatMgmt["Quản lý bệnh nhân"]
        UC_DocMgmt["Quản lý bác sĩ & lịch làm việc"]
        UC_SpecMgmt["Quản lý chuyên khoa"]
        UC_ApptMgmt["Quản lý lịch khám (Bảng/Lịch/BS/BN)"]
        UC_RecMgmt["Quản lý hồ sơ bệnh án"]
        UC_AccMgmt["Quản lý tài khoản & Phân quyền"]
        UC_Setting["Cài đặt hệ thống phòng khám"]
    end

    Guest --> UC_Home
    Guest --> UC_Register
    Guest --> UC_Login

    Patient --> UC_Home
    Patient --> UC_Login
    Patient --> UC_Book
    Patient --> UC_MyAppt
    Patient --> UC_History
    Patient --> UC_Profile

    Staff --> UC_Login
    Staff --> UC_Dash
    Staff --> UC_PatMgmt
    Staff --> UC_DocMgmt
    Staff --> UC_SpecMgmt
    Staff --> UC_ApptMgmt
    Staff --> UC_RecMgmt

    Admin --> UC_Login
    Admin --> UC_Dash
    Admin --> UC_PatMgmt
    Admin --> UC_DocMgmt
    Admin --> UC_SpecMgmt
    Admin --> UC_ApptMgmt
    Admin --> UC_RecMgmt
    Admin --> UC_AccMgmt
    Admin --> UC_Setting
```

---

## 2. Đặc tả chi tiết các Use Case chính

### UC-01: Đăng nhập hệ thống
- **Actor:** Bệnh nhân, Staff, Admin.
- **Tiền điều kiện:** Người dùng đã có tài khoản trong bảng `users`.
- **Luồng chính:**
  1. Người dùng truy cập `/auth/login.php`.
  2. Nhập Email hoặc Username và Mật khẩu (tùy chọn "Ghi nhớ đăng nhập").
  3. Hệ thống kiểm tra CSRF token và truy vấn tài khoản trong MySQL.
  4. Hệ thống đối chiếu mật khẩu bằng `password_verify()` và kiểm tra `status = 'active'`.
  5. Tạo phiên đăng nhập mới (`session_regenerate_id`), cập nhật `last_login_at`.
  6. Chuyển hướng: `admin` / `staff` -> `/admin/dashboard.php`; `patient` -> `/patient/dashboard.php`.
- **Luồng ngoại lệ:**
  - Sai thông tin đăng nhập -> Hiển thị thông báo lỗi chung "Tài khoản hoặc mật khẩu không chính xác".
  - Tài khoản bị khóa (`locked`) -> Từ chối đăng nhập và thông báo "Tài khoản đã bị khóa, vui lòng liên hệ phòng khám".

---

### UC-02: Đăng ký tài khoản bệnh nhân
- **Actor:** Khách vãng lai.
- **Luồng chính:**
  1. Truy cập `/auth/register.php`.
  2. Điền đầy đủ thông tin cá nhân và tài khoản.
  3. Hệ thống validate dữ liệu (email hợp lệ, SĐT 10–11 số, mật khẩu >= 6 ký tự, khớp xác nhận mật khẩu, không trùng username/email).
  4. Trong một Transaction DB: thêm bản ghi vào `users` (`role = 'patient'`, mật khẩu hash) -> tự sinh `patient_code` (`BNxxxx`) -> thêm bản ghi vào `patients`.
  5. Chuyển hướng đến trang đăng nhập kèm thông báo thành công.

---

### UC-03: Đặt lịch khám trực tuyến (Bệnh nhân)
- **Actor:** Bệnh nhân (đã đăng nhập, tài khoản `active`).
- **Tiền điều kiện:** Hệ thống có chuyên khoa, bác sĩ hoạt động và lịch làm việc bác sĩ.
- **Luồng chính:**
  1. Bệnh nhân mở `/patient/booking.php`.
  2. **Bước 1:** Chọn chuyên khoa.
  3. **Bước 2:** Chọn bác sĩ thuộc chuyên khoa đó (tải động bằng Fetch API).
  4. **Bước 3:** Chọn ngày khám (từ hôm nay trở đi).
  5. **Bước 4:** Hệ thống gọi API `/api/available_slots.php` tính toán các khung giờ khả dụng (dựa trên `doctor_schedules`, `clinic_settings` và loại trừ các lịch đang chiếm chỗ) -> Bệnh nhân chọn 1 khung giờ trống.
  6. **Bước 5:** Nhập lý do khám.
  7. **Bước 6:** Xem lại thông tin tóm tắt và bấm **Xác nhận đặt lịch**.
  8. Backend kiểm tra lại toàn bộ quy tắc (BR-01 đến BR-05), sinh mã lịch khám (`LK...`), lưu với trạng thái `pending`.
  9. Hiển thị thông báo thành công và chuyển về `/patient/appointments.php`.

```mermaid
sequenceDiagram
    actor BN as Bệnh nhân
    participant UI as Booking Page (JS)
    participant API as Fetch API
    participant SVC as AppointmentService
    participant DB as MySQL

    BN->>UI: Chọn chuyên khoa
    UI->>API: GET /api/doctors_by_specialty.php
    API->>DB: Lấy bác sĩ active theo chuyên khoa
    DB-->>UI: Danh sách bác sĩ

    BN->>UI: Chọn bác sĩ & ngày khám
    UI->>API: GET /api/available_slots.php
    API->>DB: Đọc doctor_schedules + appointments đang chiếm chỗ
    DB-->>UI: Danh sách khung giờ trống

    BN->>UI: Chọn slot, nhập lý do & Xác nhận
    UI->>SVC: POST /patient/booking.php (kèm CSRF)
    SVC->>DB: Kiểm tra bác sĩ active, BN active, giờ hợp lệ, không trùng lịch
    alt Hợp lệ & Không trùng
        SVC->>DB: INSERT appointments (status = pending)
        SVC-->>BN: Thành công -> Chuyển đến Lịch khám của tôi
    else Trùng lịch / Lỗi nghiệp vụ
        SVC-->>BN: Thông báo lỗi cụ thể & giữ lại form
    end
```

---

### UC-04: Quản lý lịch khám (Admin / Staff)
- **Actor:** Admin, Staff.
- **Luồng chính:**
  1. Truy cập `/admin/appointments/index.php`.
  2. Chọn chế độ hiển thị: Bảng danh sách, Lịch theo ngày, Lịch theo tuần hoặc Lịch theo tháng.
  3. Lọc theo ngày, bác sĩ, bệnh nhân, chuyên khoa, trạng thái hoặc tìm kiếm từ khóa.
  4. Thực hiện các thao tác:
     - **Tạo lịch mới:** Chọn bệnh nhân, bác sĩ, ngày, khung giờ trống, lý do -> Kiểm tra trùng lịch ở backend -> Lưu.
     - **Xác nhận / Từ chối / Cập nhật trạng thái:** Chuyển trạng thái theo luồng hợp lệ (`pending` -> `confirmed` -> `in_progress` -> `completed`; hoặc `cancelled` / `no_show`).
     - **Xem lịch theo bác sĩ (`/admin/appointments/by_doctor.php`):** Xem timeline ca làm việc, giờ đã đặt và giờ trống của một bác sĩ trong ngày.
     - **Xem lịch theo bệnh nhân (`/admin/appointments/by_patient.php`):** Xem toàn bộ lịch sử đặt khám của một bệnh nhân cụ thể.

---

### UC-05: Quản lý bệnh nhân (Admin / Staff)
- **Actor:** Admin, Staff.
- **Luồng chính:**
  1. Xem danh sách bệnh nhân với tìm kiếm (tên, mã BN, SĐT), lọc (giới tính, trạng thái tài khoản), phân trang.
  2. Thêm mới bệnh nhân (tạo đồng thời `users` và `patients`), chỉnh sửa thông tin, cập nhật ghi chú.
  3. Khóa hoặc mở khóa tài khoản bệnh nhân (khi bị khóa, bệnh nhân không thể đăng nhập hoặc đặt lịch mới).
  4. Xem chi tiết hồ sơ bệnh nhân gồm lịch khám sắp tới, đã hoàn thành và lịch sử bệnh án.
  5. Xóa bệnh nhân (chỉ cho phép khi bệnh nhân chưa có lịch khám hay hồ sơ bệnh án).

---

### UC-06: Quản lý bác sĩ & Lịch làm việc (Admin / Staff)
- **Actor:** Admin, Staff.
- **Luồng chính:**
  1. Xem danh sách bác sĩ, tìm kiếm, lọc theo chuyên khoa và trạng thái.
  2. Thêm mới / chỉnh sửa thông tin bác sĩ (upload ảnh đại diện hợp lệ), gán chuyên khoa.
  3. Thiết lập lịch làm việc (`schedules.php`): thêm/sửa/xóa/bật/tắt các ca làm việc theo thứ trong tuần, giờ bắt đầu, giờ kết thúc và thời lượng mỗi slot.
  4. Xóa bác sĩ (chỉ cho phép khi chưa phát sinh lịch khám/bệnh án).

---

### UC-07: Quản lý hồ sơ bệnh án (Admin / Staff)
- **Actor:** Admin, Staff.
- **Tiền điều kiện:** Tồn tại lịch khám hợp lệ (`confirmed`, `in_progress` hoặc `completed`) chưa có hồ sơ bệnh án.
- **Luồng chính:**
  1. Tạo hồ sơ bệnh án từ danh sách lịch khám hợp lệ hoặc ngay từ trang chi tiết lịch khám.
  2. Nhập triệu chứng, chẩn đoán, hướng điều trị, ghi chú.
  3. Hệ thống lưu hồ sơ vào `medical_records`, tự sinh mã hồ sơ (`BA...`), đồng thời có thể tự động đánh dấu lịch khám tương ứng là `completed` nếu đang ở trạng thái `in_progress` / `confirmed`.
  4. Cho phép xem chi tiết, chỉnh sửa hồ sơ và tra cứu toàn bộ bệnh án theo bệnh nhân/bác sĩ/ngày khám.

---

### UC-08: Quản lý tài khoản & Phân quyền (Chỉ Admin)
- **Actor:** Admin.
- **Tiền điều kiện:** Người dùng đăng nhập với `role = 'admin'`.
- **Luồng chính:**
  1. Xem danh sách toàn bộ tài khoản (`admin`, `staff`, `patient`), tìm kiếm và lọc.
  2. Tạo tài khoản Admin/Staff mới.
  3. Chỉnh sửa email, họ tên, vai trò (không cho hạ quyền hoặc khóa chính tài khoản admin đang đăng nhập).
  4. Đổi mật khẩu tài khoản (lưu dạng hash).
  5. Khóa / mở khóa tài khoản.

---

### UC-09: Hủy lịch khám (Bệnh nhân)
- **Actor:** Bệnh nhân.
- **Tiền điều kiện:** Lịch khám thuộc về bệnh nhân đang đăng nhập, trạng thái là `pending` hoặc `confirmed`, và còn trước giờ khám tối thiểu `cancel_before_hours` giờ.
- **Luồng chính:**
  1. Tại `/patient/appointments.php` hoặc trang chi tiết lịch khám, bệnh nhân nhấn nút **Hủy lịch**.
  2. Xác nhận qua modal và nhập lý do hủy (tùy chọn).
  3. Backend xác thực quyền sở hữu, trạng thái và thời hạn hủy -> Cập nhật `status = 'cancelled'`, lưu `cancel_reason`.
  4. Khung giờ tương ứng lập tức được giải phóng để bệnh nhân khác có thể đặt.
