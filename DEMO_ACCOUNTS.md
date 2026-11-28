# TÀI KHOẢN DEMO – CLINICCARE

Tất cả tài khoản mẫu dưới đây đã được nạp sẵn trong file [`database/cliniccare_db.sql`](database/cliniccare_db.sql). Mật khẩu trong cơ sở dữ liệu đều được mã hóa bằng thuật toán **Bcrypt (`password_hash`)**, tuyệt đối không lưu dạng plain text.

> **Lưu ý:** Toàn bộ tài khoản và dữ liệu dưới đây là dữ liệu giả lập phục vụ kiểm thử và thuyết trình đồ án.

---

## 1. Tài khoản Quản trị & Nhân viên (`/admin`)

| Vai trò | Username | Email | Mật khẩu Demo | Trạng thái | Phạm vi quyền |
| :--- | :--- | :--- | :--- | :--- | :--- |
| **Admin** | `admin` | `admin@cliniccare.vn` | `Admin@123` | Hoạt động | Toàn quyền hệ thống (bao gồm Quản lý tài khoản & Cài đặt) |
| **Staff** | `staff_lan` | `lan.le@cliniccare.vn` | `Staff@123` | Hoạt động | Quản lý bệnh nhân, bác sĩ, chuyên khoa, lịch khám, bệnh án, thống kê *(không vào Tài khoản & Cài đặt)* |
| **Staff** | `staff_hung` | `hung.do@cliniccare.vn` | `Staff@123` | Hoạt động | Giống `staff_lan` |

---

## 2. Tài khoản Bệnh nhân tiêu biểu (`/patient`)

Tất cả 15 tài khoản bệnh nhân mẫu dùng chung mật khẩu demo **`Patient@123`** để thuận tiện cho việc kiểm thử và bảo vệ đồ án.

| Mã BN | Họ và tên | Username | Email | Mật khẩu Demo | Trạng thái | Ghi chú kiểm thử |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| `BN0001` | Nguyễn Văn An | `nguyenvanan` | `an.nguyen@demo.vn` | `Patient@123` | Hoạt động | Có nhiều lịch sắp tới, đã hoàn thành, đã hủy và 2 hồ sơ bệnh án |
| `BN0002` | Trần Thị Bích Ngọc | `tranthibichngoc` | `ngoc.tran@demo.vn` | `Patient@123` | Hoạt động | Có lịch đang khám hôm nay và hồ sơ bệnh án tim mạch |
| `BN0003` | Lê Minh Tuấn | `leminhtuan` | `tuan.le@demo.vn` | `Patient@123` | Hoạt động | Có lịch đã xác nhận hôm nay và bệnh án cơ xương khớp |
| `BN0004` | Phạm Quỳnh Anh | `phamquynhanh` | `anh.pham@demo.vn` | `Patient@123` | Hoạt động | Có lịch chờ xác nhận hôm nay và bệnh án da liễu |
| `BN0006` | Vũ Thị Thanh Mai | `vuthithanhmai` | `mai.vu@demo.vn` | `Patient@123` | Hoạt động | Có bệnh án nội tổng quát gần nhất |
| `BN0009` | Đinh Trọng Nghĩa | `dinhtrongnghia` | `nghia.dinh@demo.vn` | `Patient@123` | **Đã khóa (`locked`)** | Dùng để kiểm thử chặn đăng nhập & chặn đặt lịch khi tài khoản bị khóa |
