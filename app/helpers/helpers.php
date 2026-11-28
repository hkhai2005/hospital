<?php
/**
 * ClinicCare - Thư viện hàm trợ giúp (Helpers)
 * Dùng chung cho cả Phân hệ Admin và Phân hệ Bệnh nhân.
 */

/**
 * Tạo đường dẫn tuyệt đối theo BASE_URL.
 */
function url(string $path = ''): string
{
    $clean = ltrim($path, '/');
    return BASE_URL . ($clean === '' ? '/' : '/' . $clean);
}

/**
 * Tạo đường dẫn tới file tĩnh trong thư mục assets.
 */
function asset(string $path): string
{
    return url('assets/' . ltrim($path, '/'));
}

/**
 * Escape chuỗi HTML an toàn chống XSS.
 */
function e(?string $value): string
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

/**
 * Lấy hoặc sinh mới CSRF token trong session.
 */
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Sinh thẻ input ẩn chứa CSRF token cho form POST.
 */
function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

/**
 * Ghi thông báo Flash vào session (hiển thị bằng Toast).
 */
function set_flash(string $type, string $message): void
{
    $_SESSION['flash_messages'][] = [
        'type'    => $type, // success | danger | warning | info
        'message' => $message,
    ];
}

/**
 * Lấy và xóa toàn bộ Flash messages.
 */
function get_flashes(): array
{
    $messages = $_SESSION['flash_messages'] ?? [];
    unset($_SESSION['flash_messages']);
    return $messages;
}

/**
 * Kiểm tra đường dẫn hiện tại để đánh dấu menu active.
 */
function is_active_nav(string $needle): bool
{
    $uri = $_SERVER['REQUEST_URI'] ?? '';
    return str_contains($uri, $needle);
}

/**
 * Định dạng ngày dd/mm/YYYY.
 */
function format_date(?string $date): string
{
    if (!$date) {
        return '—';
    }
    $ts = strtotime($date);
    return $ts ? date('d/m/Y', $ts) : e($date);
}

/**
 * Định dạng giờ HH:MM.
 */
function format_time(?string $time): string
{
    if (!$time) {
        return '—';
    }
    return substr($time, 0, 5);
}

/**
 * Định dạng ngày giờ dd/mm/YYYY HH:MM.
 */
function format_datetime(?string $datetime): string
{
    if (!$datetime) {
        return '—';
    }
    $ts = strtotime($datetime);
    return $ts ? date('d/m/Y H:i', $ts) : e($datetime);
}

/**
 * Chuyển đổi mã giới tính sang tiếng Việt.
 */
function format_gender(?string $gender): string
{
    return match ($gender) {
        'male'   => 'Nam',
        'female' => 'Nữ',
        default  => 'Khác',
    };
}

/**
 * Chuyển đổi số thứ trong tuần (1..7) sang tiếng Việt.
 */
function format_weekday(int $weekday): string
{
    return match ($weekday) {
        1 => 'Thứ 2',
        2 => 'Thứ 3',
        3 => 'Thứ 4',
        4 => 'Thứ 5',
        5 => 'Thứ 6',
        6 => 'Thứ 7',
        7 => 'Chủ nhật',
        default => '—',
    };
}

/**
 * Bản đồ cấu hình 6 trạng thái lịch khám.
 */
function appointment_status_meta(string $status): array
{
    return match ($status) {
        'pending'     => ['label' => 'Chờ xác nhận', 'class' => 'cc-badge-warning', 'icon' => 'bi-clock-history', 'color' => '#F59E0B'],
        'confirmed'   => ['label' => 'Đã xác nhận',  'class' => 'cc-badge-primary', 'icon' => 'bi-check-circle',  'color' => '#2563EB'],
        'in_progress' => ['label' => 'Đang khám',    'class' => 'cc-badge-info',    'icon' => 'bi-activity',      'color' => '#0284C7'],
        'completed'   => ['label' => 'Hoàn thành',   'class' => 'cc-badge-success', 'icon' => 'bi-check2-all',    'color' => '#16A34A'],
        'cancelled'   => ['label' => 'Đã hủy',       'class' => 'cc-badge-danger',  'icon' => 'bi-x-circle',      'color' => '#DC2626'],
        'no_show'     => ['label' => 'Không đến',    'class' => 'cc-badge-neutral', 'icon' => 'bi-person-slash',  'color' => '#64748B'],
        default       => ['label' => $status,        'class' => 'cc-badge-neutral', 'icon' => 'bi-dot',           'color' => '#64748B'],
    };
}

/**
 * Render HTML badge trạng thái lịch khám.
 */
function render_status_badge(string $status): string
{
    $meta = appointment_status_meta($status);
    return '<span class="cc-badge ' . $meta['class'] . '"><i class="bi ' . $meta['icon'] . '"></i> ' . e($meta['label']) . '</span>';
}

/**
 * Render HTML badge trạng thái hoạt động (active/inactive/locked).
 */
function render_active_badge(string $status): string
{
    return match ($status) {
        'active'   => '<span class="cc-badge cc-badge-success"><span class="cc-dot"></span> Hoạt động</span>',
        'locked'   => '<span class="cc-badge cc-badge-danger"><span class="cc-dot"></span> Đã khóa</span>',
        'inactive' => '<span class="cc-badge cc-badge-neutral"><span class="cc-dot"></span> Ngừng hoạt động</span>',
        default    => '<span class="cc-badge cc-badge-neutral">' . e($status) . '</span>',
    };
}

/**
 * Render HTML badge phân quyền tài khoản.
 */
function render_role_badge(string $role): string
{
    return match ($role) {
        'admin'   => '<span class="cc-badge cc-badge-primary"><i class="bi bi-shield-check"></i> Quản trị viên</span>',
        'staff'   => '<span class="cc-badge cc-badge-teal"><i class="bi bi-person-badge"></i> Nhân viên</span>',
        'patient' => '<span class="cc-badge cc-badge-neutral"><i class="bi bi-person"></i> Bệnh nhân</span>',
        default   => '<span class="cc-badge cc-badge-neutral">' . e($role) . '</span>',
    };
}

/**
 * Lấy chữ cái đầu cho Avatar fallback.
 */
function get_initials(string $name): string
{
    $parts = preg_split('/\s+/', trim($name));
    if (!$parts) {
        return 'CC';
    }
    $last = mb_substr(end($parts), 0, 1, 'UTF-8');
    $first = count($parts) > 1 ? mb_substr($parts[0], 0, 1, 'UTF-8') : '';
    return mb_strtoupper($first . $last, 'UTF-8');
}

/**
 * Render Avatar (ảnh thật/SVG hoặc chữ cái đầu nhất quán).
 */
function render_avatar(?string $src, string $name, string $size = 'md'): string
{
    $sizeClass = 'cc-avatar-' . $size;
    if (!empty($src)) {
        $resolvedSrc = str_starts_with($src, 'http') || str_starts_with($src, '/') ? $src : url($src);
        return '<img src="' . e($resolvedSrc) . '" alt="' . e($name) . '" class="cc-avatar ' . $sizeClass . '">';
    }
    return '<span class="cc-avatar cc-avatar-initials ' . $sizeClass . '" title="' . e($name) . '">' . e(get_initials($name)) . '</span>';
}

/**
 * Phân trang mảng (dùng cho tầng demo Phase 2, tương thích cấu trúc pagination Phase 3).
 */
function paginate_items(array $items, int $page = 1, int $perPage = 8): array
{
    $total = count($items);
    $totalPages = max(1, (int)ceil($total / $perPage));
    $page = max(1, min($page, $totalPages));
    $offset = ($page - 1) * $perPage;

    return [
        'items'       => array_slice($items, $offset, $perPage),
        'total'       => $total,
        'per_page'    => $perPage,
        'current'     => $page,
        'total_pages' => $totalPages,
        'from'        => $total > 0 ? $offset + 1 : 0,
        'to'          => min($total, $offset + $perPage),
    ];
}

/**
 * Render một view kèm layout sạch sẽ.
 */
function render_view(string $viewFile, array $data = [], ?string $layout = null): void
{
    extract($data, EXTR_SKIP);
    ob_start();
    require VIEW_PATH . '/' . ltrim($viewFile, '/');
    $content = ob_get_clean();

    if ($layout !== null) {
        require VIEW_PATH . '/layouts/' . $layout . '.php';
    } else {
        echo $content;
    }
}

/**
 * Nhúng một component tái sử dụng.
 */
function render_component(string $componentName, array $props = []): void
{
    extract($props, EXTR_SKIP);
    require VIEW_PATH . '/components/' . $componentName . '.php';
}
