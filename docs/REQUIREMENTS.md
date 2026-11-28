# ĐẶC TẢ YÊU CẦU HỆ THỐNG – CLINICCARE

---

## 1. Yêu cầu chức năng (Functional Requirements)

### 1.1. Nhóm chức năng Xác thực & Phân quyền (Chung)

| Mã YC | Tên chức năng | Mô tả chi tiết |
| :--- | :--- | :--- |
| **FR-AUTH-01** | Đăng ký tài khoản bệnh nhân | Khách vãng lai đăng ký gồm: Họ tên, Email, SĐT, Ngày sinh, Giới tính, Địa chỉ, Username, Mật khẩu, Xác nhận mật khẩu. Kiểm tra định dạng email, SĐT, mật khẩu tối thiểu 6 ký tự, không trùng email/username. Tự động tạo mã bệnh nhân (`BNxxxx`) và lưu mật khẩu dạng hash (`password_hash`). |
| **FR-AUTH-02** | Đăng nhập | Đăng nhập bằng Email hoặc Username + Mật khẩu. Hỗ trợ "Ghi nhớ đăng nhập" (token bảo mật). Kiểm tra trạng thái tài khoản (`active`/`locked`). Điều hướng đúng theo vai trò (`admin`/`staff` -> `/admin/dashboard.php`, `patient` -> `/patient/dashboard.php`). |
| **FR-AUTH-03** | Đăng xuất | Xóa session hiện tại, hủy cookie phiên/remember token và chuyển về trang đăng nhập/trang chủ. |
| **FR-AUTH-04** | Phân quyền truy cập (RBAC) | - `admin`: Toàn quyền hệ thống.<br>- `staff`: Truy cập `/admin/*` trừ **Quản lý tài khoản** và **Cài đặt hệ thống**.<br>- `patient`: Chỉ truy cập `/patient/*` và các trang công khai; bị chặn truy cập `/admin/*` (HTTP 403/redirect). Chỉ xem/thao tác trên dữ liệu thuộc chính `patient_id` của mình. |

---

### 1.2. Phân hệ Quản trị (Admin / Staff – `/admin`)

| Mã YC | Module | Mô tả chi tiết |
| :--- | :--- | :--- |
| **FR-ADM-01** | Dashboard tổng quan | Lấy dữ liệu trực tiếp từ MySQL: 6 thẻ thống kê (Tổng bệnh nhân, Tổng bác sĩ, Lịch hôm nay, Chờ xác nhận, Hoàn thành, Đã hủy); 3 biểu đồ Chart.js (Lượt khám theo tháng, Phân loại trạng thái lịch khám, Bệnh nhân mới theo tháng); 3 bảng (Lịch khám gần nhất, Bệnh nhân mới đăng ký, Lịch khám cần xử lý). |
| **FR-ADM-02** | Quản lý bệnh nhân | Danh sách có tìm kiếm (tên, mã BN, SĐT), lọc (giới tính, trạng thái tài khoản), phân trang. Thêm mới (tự sinh mã BN + tạo tài khoản đi kèm), chỉnh sửa, khóa/mở khóa tài khoản, xóa (chỉ cho xóa khi không có lịch khám/hồ sơ ràng buộc). Trang chi tiết gồm: thông tin cá nhân, lịch sắp tới, lịch đã hoàn thành, lịch sử khám, hồ sơ bệnh án, ghi chú liên quan. |
| **FR-ADM-03** | Quản lý bác sĩ | Danh sách có tìm kiếm (tên, mã BS, SĐT, email), lọc theo chuyên khoa và trạng thái, phân trang. Thêm, sửa, xóa (chỉ xóa khi chưa có lịch khám/bệnh án), upload ảnh đại diện có kiểm tra định dạng/kích thước. Xem chi tiết bác sĩ. Quản lý lịch làm việc định kỳ (`doctor_schedules`) theo các thứ trong tuần, khung giờ và thời lượng slot. |
| **FR-ADM-04** | Quản lý chuyên khoa | Danh sách có tìm kiếm, thêm, sửa, xóa chuyên khoa (chỉ xóa khi không có bác sĩ hoặc lịch khám thuộc chuyên khoa đó). Thông tin: mã chuyên khoa, tên, mô tả, icon, trạng thái. |
| **FR-ADM-05** | Quản lý lịch khám (Trọng tâm) | Hỗ trợ 4 chế độ xem: **Bảng danh sách** (phân trang), **Lịch theo ngày**, **Lịch theo tuần**, **Lịch theo tháng**. Tìm kiếm theo mã lịch/tên BN/tên BS; lọc theo ngày, bác sĩ, bệnh nhân, chuyên khoa, trạng thái. Tạo lịch mới, chỉnh sửa, xem chi tiết, xác nhận, từ chối, chuyển trạng thái (Chờ xác nhận, Đã xác nhận, Đang khám, Hoàn thành, Đã hủy, Không đến). |
| **FR-ADM-06** | Quản lý lịch khám theo bác sĩ | Chọn bác sĩ và chọn ngày -> Hiển thị lịch làm việc của bác sĩ ngày đó, danh sách khung giờ còn trống và đã đặt dạng Timeline, danh sách bệnh nhân đã đặt, cho phép tạo nhanh/sửa/cập nhật trạng thái lịch ngay tại trang. |
| **FR-ADM-07** | Quản lý lịch khám theo bệnh nhân | Chọn bệnh nhân -> Xem toàn bộ lịch khám được phân nhóm (Sắp tới, Đã hoàn thành, Đã hủy/Không đến), thông tin bác sĩ, chuyên khoa và liên kết xem nhanh hồ sơ bệnh án tương ứng. |
| **FR-ADM-08** | Quản lý hồ sơ bệnh án | Danh sách có tìm kiếm (mã hồ sơ, tên BN, chẩn đoán), lọc theo bệnh nhân, bác sĩ, ngày khám, phân trang. Tạo mới hồ sơ (chỉ cho phép gắn với lịch khám hợp lệ ở trạng thái `confirmed`/`in_progress`/`completed` và chưa có bệnh án), chỉnh sửa, xem chi tiết, xem toàn bộ lịch sử bệnh án của một bệnh nhân. |
| **FR-ADM-09** | Quản lý tài khoản (Chỉ Admin) | Danh sách tài khoản (`admin`, `staff`, `patient`), tìm kiếm, lọc theo vai trò/trạng thái. Tạo tài khoản mới, chỉnh sửa thông tin & phân quyền, khóa/mở khóa tài khoản, đặt lại/đổi mật khẩu (không cho phép tự khóa tài khoản admin đang đăng nhập). |
| **FR-ADM-10** | Thống kê & Báo cáo | Thống kê tổng quan (bệnh nhân, lịch khám, hoàn thành, hủy, chờ xác nhận), lượt khám theo tháng, theo bác sĩ, theo chuyên khoa bằng Chart.js. Bộ lọc theo ngày / tháng / năm. Hỗ trợ xuất báo cáo lịch khám dạng file **CSV** (UTF-8 BOM hiển thị tốt tiếng Việt trong Excel). |
| **FR-ADM-11** | Cài đặt hệ thống (Chỉ Admin) | Cấu hình thông tin phòng khám (tên, hotline, email, địa chỉ), khung giờ làm việc chung (giờ mở cửa, giờ đóng cửa, nghỉ trưa), thời lượng slot mặc định (phút), thời hạn tối thiểu trước khi bệnh nhân được phép tự hủy lịch (giờ). |

---

### 1.3. Phân hệ Bệnh nhân (`/` và `/patient`)

| Mã YC | Module | Mô tả chi tiết |
| :--- | :--- | :--- |
| **FR-PAT-01** | Trang chủ (`/`) | Header điều hướng đầy đủ, Hero section giới thiệu phòng khám kèm nút Đặt lịch khám & Tìm bác sĩ, các section: Giới thiệu, Chuyên khoa nổi bật (từ DB), Bác sĩ tiêu biểu (từ DB), Quy trình đặt khám 4 bước, Dịch vụ, Thông tin liên hệ, Footer. |
| **FR-PAT-02** | Tìm kiếm & Chi tiết bác sĩ | Tìm bác sĩ theo tên, lọc theo chuyên khoa, phân trang. Xem chi tiết bác sĩ: ảnh đại diện, chuyên khoa, trình độ, số năm kinh nghiệm, mô tả, lịch làm việc định kỳ theo thứ và nút Đặt lịch khám trực tiếp với bác sĩ đó. |
| **FR-PAT-03** | Trang chuyên khoa, Hướng dẫn & Liên hệ | Hiển thị danh sách chuyên khoa đang hoạt động (kèm số lượng bác sĩ), hướng dẫn đặt lịch khám và thông tin liên hệ phòng khám. |
| **FR-PAT-04** | Đặt lịch khám 6 bước | Quy trình: (1) Chọn chuyên khoa -> (2) Chọn bác sĩ (AJAX) -> (3) Chọn ngày -> (4) Chọn khung giờ trống thực tế (AJAX) -> (5) Nhập lý do khám -> (6) Xác nhận & lưu vào MySQL với trạng thái `pending` (Chờ xác nhận). Kiểm tra lại toàn bộ điều kiện trùng lịch ở backend trước khi lưu. |
| **FR-PAT-05** | Lịch khám của tôi | Xem danh sách lịch khám cá nhân phân nhóm theo tab (Tất cả / Sắp tới / Đã hoàn thành / Đã hủy). Xem chi tiết lịch khám. Hủy lịch khám kèm lý do hủy nếu lịch đang ở trạng thái cho phép và chưa quá hạn hủy cấu hình. Không cho phép tự chuyển sang trạng thái Hoàn thành. |
| **FR-PAT-06** | Hồ sơ cá nhân | Xem & cập nhật họ tên, ngày sinh, giới tính, số điện thoại, địa chỉ. Đổi mật khẩu (yêu cầu nhập mật khẩu hiện tại để xác thực). Không cho phép sửa mã bệnh nhân hay hồ sơ bệnh án. |
| **FR-PAT-07** | Lịch sử khám & Bệnh án | Xem danh sách các lần đã khám (ngày khám, bác sĩ, chuyên khoa, lý do, trạng thái) và xem chi tiết kết quả khám (triệu chứng, chẩn đoán, hướng điều trị, ghi chú) nếu bác sĩ/admin đã lập hồ sơ. Tuyệt đối chỉ xem dữ liệu của chính mình. |

---

## 2. Quy tắc nghiệp vụ trọng yếu (Business Rules)

| Mã BR | Quy tắc nghiệp vụ | Cách kiểm soát |
| :--- | :--- | :--- |
| **BR-01** | **Không trùng lịch khám của bác sĩ:** Một bác sĩ không được có 2 lịch khám giao nhau về khoảng thời gian `(start_time < existing_end AND end_time > existing_start)` trong cùng một ngày. | Kiểm tra tại `AppointmentService` (backend) trong transaction DB. |
| **BR-02** | **Trạng thái chiếm chỗ:** Chỉ các lịch có trạng thái `pending`, `confirmed`, `in_progress` mới được tính là đang chiếm chỗ. Lịch `cancelled`, `completed`, `no_show` không chặn việc đặt slot mới (trừ trường hợp lịch `completed` đã qua giờ trong quá khứ). | Lọc `status IN ('pending', 'confirmed', 'in_progress')` khi kiểm tra trùng và khi tính slot trống. |
| **BR-03** | **Không đặt lịch trong quá khứ:** Khi tạo lịch khám mới (cả Admin và Bệnh nhân), ngày giờ bắt đầu phải lớn hơn thời điểm hiện tại. | Kiểm tra `appointment_date + start_time > NOW()` tại backend. |
| **BR-04** | **Thời gian hợp lệ & trong giờ làm việc:** `start_time < end_time`; khung giờ phải nằm trong khung giờ làm việc được cấu hình của phòng khám (`clinic_settings`) và khớp ca làm việc `active` của bác sĩ trong `doctor_schedules` (nếu bác sĩ có lịch làm việc ngày đó). | Kiểm tra tại `SlotService` & `AppointmentService`. |
| **BR-05** | **Trạng thái đối tượng hợp lệ:** Không cho phép đặt lịch nếu bác sĩ có trạng thái `inactive`, chuyên khoa `inactive`, hoặc tài khoản bệnh nhân có trạng thái `locked`. | Kiểm tra trực tiếp từ DB ở backend trước khi INSERT/UPDATE. |
| **BR-06** | **Điều kiện hủy lịch của bệnh nhân:** Bệnh nhân chỉ được hủy lịch khi trạng thái là `pending` hoặc `confirmed` VÀ thời điểm hiện tại cách giờ khám tối thiểu `cancel_before_hours` giờ (mặc định 2 giờ, cấu hình trong `clinic_settings`). | Kiểm tra ở `PatientPortalController` & `AppointmentService`. |
| **BR-07** | **Ràng buộc hồ sơ bệnh án:** Mỗi hồ sơ bệnh án phải gắn với đúng 1 lịch khám hợp lệ (`appointment_id` UNIQUE), không gắn với lịch đã hủy (`cancelled`) hoặc không đến (`no_show`). `patient_id` và `doctor_id` của hồ sơ luôn đồng bộ với lịch khám tương ứng. | Khóa ngoại UNIQUE trên `medical_records.appointment_id` + kiểm tra ở `MedicalRecordController`. |
| **BR-08** | **Bảo toàn dữ liệu lịch sử khi xóa:** Không cho xóa cứng (hard delete) Bệnh nhân, Bác sĩ hoặc Chuyên khoa nếu đã phát sinh dữ liệu liên quan (lịch khám, hồ sơ bệnh án, bác sĩ thuộc chuyên khoa); thay vào đó khuyến nghị chuyển trạng thái sang Khóa/Ngừng hoạt động. | Ràng buộc `ON DELETE RESTRICT` tại MySQL + thông báo thân thiện ở Controller. |
| **BR-09** | **Quyền sở hữu dữ liệu bệnh nhân:** Mọi thao tác xem chi tiết lịch khám, hủy lịch, xem hồ sơ bệnh án ở phân hệ Bệnh nhân đều phải kiểm tra `record.patient_id === current_patient_id`. | Kiểm tra bắt buộc ở tầng Model/Controller, trả về 403/404 nếu vi phạm. |

---

## 3. Yêu cầu phi chức năng (Non-Functional Requirements)

### 3.1. Bảo mật (Mức đồ án học tập)
- **Chống SQL Injection:** 100% truy vấn sử dụng **MySQLi Prepared Statements** (`$conn->prepare()`, `bind_param()`, `execute()`) thông qua biến kết nối chung `$conn`. Không sử dụng PDO và không nối chuỗi biến người dùng trực tiếp vào câu SQL.
- **Phân quyền truy cập từng trang (RBAC):** Kiểm tra đăng nhập và vai trò (`admin`, `staff`, `patient`) ở backend cho từng trang; chặn bệnh nhân vào `/admin/*`, chặn `staff` vào module Quản lý tài khoản và Cài đặt hệ thống.
- **Cô lập dữ liệu bệnh nhân:** Tuyệt đối không cho bệnh nhân xem, sửa hoặc hủy lịch khám / hồ sơ bệnh án của bệnh nhân khác (mọi truy vấn bệnh nhân đều ràng buộc `WHERE patient_id = ?` theo tài khoản đang đăng nhập).
- **Kiểm tra dữ liệu trước khi INSERT, UPDATE và DELETE:** Validate kiểu dữ liệu, định dạng, độ dài, giá trị hợp lệ, tồn tại bản ghi tham chiếu, trùng lặp (username/email/lịch khám) và ràng buộc toàn vẹn khóa ngoại ở backend trước mọi thao tác ghi/xóa.
- **Bảo mật mật khẩu:** Sử dụng `password_hash($password, PASSWORD_DEFAULT)` và `password_verify()`. Tuyệt đối không lưu plain text.
- **Chống XSS:** Mọi dữ liệu hiển thị ra HTML phải đi qua hàm helper `e($str)` (`htmlspecialchars(..., ENT_QUOTES, 'UTF-8')`).
- **Chống CSRF:** Mọi form POST thay đổi dữ liệu đều gắn CSRF token trong session và kiểm tra ở backend.
- **An toàn Session:** Cấu hình cookie `httponly`, `samesite=Lax`, gọi `session_regenerate_id(true)` sau khi đăng nhập thành công.
- **Upload file an toàn:** Chỉ cho phép upload ảnh `jpg`, `jpeg`, `png`, `webp`; kiểm tra MIME type thực tế bằng `finfo`, giới hạn dung lượng (tối đa 2MB), đổi tên file ngẫu nhiên trước khi lưu vào `uploads/doctors/`.
- **An toàn thông tin kết nối:** Không hiển thị mật khẩu, tài khoản DB hay stack trace SQL ra giao diện người dùng khi xảy ra lỗi kết nối/truy vấn.

### 3.2. Hiệu năng & Khả năng sử dụng
- Thời gian phản hồi các trang danh sách/tìm kiếm dưới 1 giây trên môi trường localhost XAMPP.
- Hỗ trợ phân trang (mặc định 10 bản ghi/trang) trên tất cả các bảng dữ liệu lớn.
- Giao diện Responsive hoạt động mượt trên Desktop (>= 1200px), Laptop/Tablet (768px–1199px) và Mobile (< 768px).
- Thông báo phản hồi rõ ràng (Toast/Alert thành công, lỗi validation tại từng trường, hộp thoại xác nhận trước khi xóa/hủy/khóa).

### 3.3. Khả năng bảo trì
- Mã nguồn PHP thuần rõ ràng, tách biệt lớp Model – Service – Controller – View.
- Đặt tên biến, hàm, bảng dữ liệu nhất quán theo quy ước (snake_case cho DB, camelCase cho phương thức PHP, PascalCase cho Class).
- Có chú thích ngắn gọn tại các đoạn logic nghiệp vụ quan trọng (kiểm tra trùng lịch, sinh slot, phân quyền).
