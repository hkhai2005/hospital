# THIẾT KẾ GIAO DIỆN UI/UX – CLINICCARE

---

## 1. Phong cách thiết kế tổng thể

- **Định hướng:** Modern Healthcare Dashboard & Clean Medical Website — tối giản, trực quan, đáng tin cậy, dễ thao tác cho cả nhân viên y tế và bệnh nhân mọi độ tuổi.
- **Nguyên tắc thị giác:**
  - Tông màu chủ đạo **Trắng (`#FFFFFF`)** và **Xanh nước biển y tế (`#2563EB`)** trên nền sáng dịu **(`#F5F8FC`)**.
  - Tránh lạm dụng gradient hoặc mảng màu tối lớn gây nặng mắt.
  - Khoảng trắng (whitespace) thông thoáng, phân cấp typography rõ ràng.
  - Card bo góc vừa phải (`12px`), viền mỏng (`1px solid #E2E8F0`), đổ bóng nhẹ (`0 1px 3px rgba(15, 23, 42, 0.06)`).
  - Bảng dữ liệu dễ đọc: tiêu đề bảng nền xám xanh nhạt (`#F8FAFC`), khoảng đệm hàng rộng rãi, trạng thái hiển thị bằng **Badge màu mềm (soft badge)**.

---

## 2. Hệ thống màu sắc (Design Tokens)

| Vai trò | Biến CSS | Mã màu | Ứng dụng |
| :--- | :--- | :--- | :--- |
| **Primary** | `--cc-primary` | `#2563EB` | Nút chính, liên kết, mục menu active, biểu đồ chính |
| **Primary Hover** | `--cc-primary-hover` | `#1D4ED8` | Trạng thái hover của nút chính |
| **Dark Blue** | `--cc-dark-blue` | `#163B65` | Tiêu đề quan trọng, brand logo text, footer nền tối nhẹ hoặc header nhấn |
| **Light Blue** | `--cc-light-blue` | `#EAF3FF` | Nền active sidebar, nền icon box, highlight nhẹ |
| **Background** | `--cc-bg` | `#F5F8FC` | Nền tổng thể của các trang Dashboard và Portal |
| **Surface / White** | `--cc-surface` | `#FFFFFF` | Nền Card, Bảng, Sidebar, Navbar, Modal |
| **Text Primary** | `--cc-text` | `#1E293B` | Chữ nội dung chính, tiêu đề |
| **Text Secondary** | `--cc-text-muted` | `#64748B` | Nhãn phụ, mô tả, metadata |
| **Border** | `--cc-border` | `#E2E8F0` | Viền card, viền bảng, đường kẻ phân cách |
| **Success** | `--cc-success` | `#16A34A` | Trạng thái Hoàn thành / Hoạt động / Thông báo thành công |
| **Warning** | `--cc-warning` | `#F59E0B` | Trạng thái Chờ xác nhận / Cảnh báo |
| **Danger** | `--cc-danger` | `#DC2626` | Trạng thái Đã hủy / Bị khóa / Nút xóa |
| **Info** | `--cc-info` | `#0284C7` | Trạng thái Đã xác nhận / Đang khám |

### Quy ước Badge trạng thái lịch khám

| Trạng thái (DB) | Nhãn hiển thị | Màu nền mềm | Màu chữ |
| :--- | :--- | :--- | :--- |
| `pending` | Chờ xác nhận | `#FEF3C7` | `#B45309` |
| `confirmed` | Đã xác nhận | `#DBEAFE` | `#1D4ED8` |
| `in_progress` | Đang khám | `#E0F2FE` | `#0369A1` |
| `completed` | Hoàn thành | `#DCFCE7` | `#15803D` |
| `cancelled` | Đã hủy | `#FEE2E2` | `#B91C1C` |
| `no_show` | Không đến | `#F1F5F9` | `#475569` |

---

## 3. Typography

- **Font chính:** `Inter` (Google Fonts, hỗ trợ tiếng Việt hoàn hảo), fallback: `-apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif`.
- **Thang kích thước:**
  - `H1` (Hero): `36px–42px`, Bold (`700`), line-height `1.2`.
  - `H2` (Page Title / Section): `24px–28px`, SemiBold (`600`–`700`).
  - `H3` (Card Title): `16px–18px`, SemiBold (`600`).
  - Body text: `14px–15px`, Regular (`400`), line-height `1.6`.
  - Table header / Label nhỏ: `12px–13px`, Medium/SemiBold (`500`–`600`).

---

## 4. Kiến trúc Layout

### 4.1. Layout Phân hệ Admin (`/admin/*`)

```mermaid
flowchart TD
    subgraph Shell["Admin Shell Layout"]
        direction LR
        SB["Sidebar cố định 260px\n(Mobile: Offcanvas Drawer)"]
        subgraph Main["Vùng nội dung chính"]
            NB["Top Navbar 64px\n(Nút toggle mobile, Tiêu đề, Thông tin tài khoản)"]
            BC["Breadcrumb + Page Header + Nút hành động"]
            CT["Main Content\n(Stat Cards / Filter Bar / Table / Calendar / Charts)"]
            FT["Admin Footer gọn nhẹ"]
        end
    end
```

**Danh mục Sidebar Admin:**
1. Tổng quan (`/admin/dashboard.php`)
2. Quản lý bệnh nhân (`/admin/patients/index.php`)
3. Quản lý bác sĩ (`/admin/doctors/index.php`)
4. Quản lý chuyên khoa (`/admin/specialties/index.php`)
5. Quản lý lịch khám (`/admin/appointments/index.php`)
   - Mục con / Tab nhanh: *Theo bác sĩ*, *Theo bệnh nhân*
6. Quản lý hồ sơ bệnh án (`/admin/medical_records/index.php`)
7. Quản lý tài khoản (`/admin/accounts/index.php`) — *chỉ hiển thị với Admin*
8. Thống kê báo cáo (`/admin/reports/index.php`)
9. Cài đặt (`/admin/settings/index.php`) — *chỉ hiển thị với Admin*
10. Đăng xuất (`/auth/logout.php`)

---

### 4.2. Layout Phân hệ Bệnh nhân (`/` và `/patient/*`)

- **Top Navbar cố định (Sticky):**
  - Trái: Logo SVG **ClinicCare**.
  - Giữa: Trang chủ, Chuyên khoa, Đội ngũ bác sĩ, Đặt lịch khám, Hướng dẫn, Liên hệ.
  - Phải:
    - Khi chưa đăng nhập: Nút **Đăng nhập** (outline) & **Đăng ký** (primary).
    - Khi đã đăng nhập (Patient): Dropdown tài khoản (Tổng quan cá nhân, Lịch khám của tôi, Lịch sử khám, Hồ sơ cá nhân, Đăng xuất).
    - Khi đang đăng nhập là Admin/Staff: Nút truy cập nhanh **Vào trang Quản trị**.
- **Các trang trong `/patient/*`:** Có thanh điều hướng phụ (Portal Sidebar hoặc Horizontal Tabs) nhẹ nhàng, thân thiện, tránh cảm giác nặng nề như trang quản trị.
- **Footer:** Thông tin phòng khám (lấy từ `clinic_settings`), liên kết nhanh, giờ làm việc, lưu ý đây là hệ thống đồ án học tập.

---

## 5. Thư viện Thành phần tái sử dụng (Reusable Components)

Tất cả được đặt trong `app/views/components/` để tái sử dụng nhất quán trên toàn hệ thống:

| Component | File | Mô tả |
| :--- | :--- | :--- |
| **Sidebar** | `admin_sidebar.php` | Menu quản trị, tự highlight mục hiện tại, ẩn mục không đủ quyền, hỗ trợ Offcanvas trên mobile |
| **Navbar** | `admin_navbar.php`, `patient_navbar.php` | Thanh điều hướng trên cùng |
| **Breadcrumb & Page Header** | `page_header.php` | Đường dẫn phân cấp + tiêu đề trang + mô tả ngắn + nút hành động chính |
| **Statistic Cards** | `stat_card.php` | Thẻ chỉ số kèm icon màu mềm, số liệu nổi bật và chú thích |
| **Pagination** | `pagination.php` | Phân trang Bootstrap 5 giữ nguyên toàn bộ query filter/search hiện tại |
| **Toast Notification** | `flash_toast.php` | Thông báo góc phải trên tự đóng sau 4s (Success / Error / Warning / Info) đọc từ Flash Session |
| **Confirm Dialog** | `confirm_modal.php` | Modal xác nhận tái sử dụng cho thao tác Xóa, Hủy lịch, Khóa tài khoản (kèm form POST + CSRF) |
| **Empty State** | `empty_state.php` | Trạng thái bảng trống thân thiện với icon minh họa và nút hành động gợi ý |
| **Loading State** | `loading_spinner.php` / JS helper | Trạng thái đang tải khi gọi AJAX lấy danh sách bác sĩ/slot giờ trống/dữ liệu lịch |
| **Avatar & Status Badge** | Helper PHP (`render_avatar()`, `render_status_badge()`) | Hiển thị ảnh đại diện hoặc chữ cái đầu có màu nền dịu; badge màu chuẩn theo trạng thái |
| **Footer** | `patient_footer.php`, `admin_footer.php` | Chân trang nhất quán |

---

## 6. Thiết kế các màn hình trọng điểm

1. **Trang chủ (`/`):** Hero 2 cột (nội dung + ảnh minh họa phòng khám), thanh chỉ số tin cậy, lưới Chuyên khoa (card sạch với Bootstrap Icon), lưới 4 Bác sĩ nổi bật, quy trình 4 bước đặt lịch, dịch vụ & liên hệ.
2. **Trang Đăng nhập / Đăng ký (`/auth/login.php`, `/auth/register.php`):** Card căn giữa sạch đẹp trên nền `#F5F8FC`, logo ClinicCare ở trên, hỗ trợ ẩn/hiện mật khẩu, hiển thị lỗi validation rõ ngay dưới từng ô nhập.
3. **Admin Dashboard (`/admin/dashboard.php`):** Hàng 1: 6 Stat Cards (responsive 2/3/6 cột). Hàng 2: 2 biểu đồ chính (Lượt khám theo tháng + Phân loại trạng thái). Hàng 3: Biểu đồ Bệnh nhân mới theo tháng + Bảng Lịch khám cần xử lý. Hàng 4: Bảng Lịch khám gần nhất + Bảng Bệnh nhân mới đăng ký.
4. **Quản lý lịch khám (`/admin/appointments/index.php`):** Thanh chuyển chế độ xem (Danh sách | Ngày | Tuần | Tháng) + Thanh tìm kiếm & lọc đa tiêu chí + Bảng dữ liệu hoặc lưới Lịch tương tác.
5. **Đặt lịch khám 6 bước (`/patient/booking.php`):** Thanh Stepper hiển thị tiến độ 6 bước trực quan, danh sách bác sĩ dạng card dễ chọn, khung giờ trống hiển thị dạng lưới nút bấm (xanh khi chọn, trắng viền xanh khi trống, xám vô hiệu khi đã kín), màn hình xác nhận tóm tắt đầy đủ trước khi gửi.

---

## 7. Chiến lược Responsive

| Breakpoint | Thiết bị | Hành vi giao diện |
| :--- | :--- | :--- |
| `>= 1200px` | Desktop | Sidebar Admin cố định bên trái (`260px`), lưới 3–4 cột, bảng hiển thị đầy đủ |
| `768px – 1199px` | Laptop / Tablet | Sidebar Admin có thể thu gọn qua nút toggle; lưới card chuyển sang 2 cột |
| `< 768px` | Mobile | Sidebar Admin chuyển thành Bootstrap Offcanvas trượt từ trái; bảng dữ liệu bọc trong `.table-responsive`; bộ lọc xếp dọc gọn gàng; Stepper đặt lịch thu gọn chỉ giữ số bước và bước hiện tại |
