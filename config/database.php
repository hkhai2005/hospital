<?php
/**
 * ClinicCare - Kết nối Cơ sở dữ liệu MySQL / MariaDB bằng MySQLi
 *
 * Biến kết nối chính dùng chung toàn dự án: $conn
 * Nạp tệp này bằng require_once trong các file PHP cần thao tác cơ sở dữ liệu.
 */

// Bật chế độ kiểm soát lỗi an toàn (tương thích PHP 8.1+ / 8.4)
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$servername = 'localhost';
$username   = 'root';
$password   = '';
$dbname     = 'cliniccare_db';

$conn = null;
$dbConnectionError = null;

try {
    $conn = new mysqli($servername, $username, $password, $dbname);

    if ($conn->connect_error) {
        throw new mysqli_sql_exception('Không thể thiết lập kết nối cơ sở dữ liệu.');
    }

    // Thiết lập bảng mã UTF-8 đầy đủ (hỗ trợ tiếng Việt có dấu và emoji)
    $conn->set_charset('utf8mb4');
} catch (mysqli_sql_exception $e) {
    // Ghi log kỹ thuật ở phía máy chủ, tuyệt đối không hiển thị thông tin nhạy cảm ra giao diện
    error_log('[ClinicCare DB Error] ' . $e->getMessage());
    $conn = null;
    $dbConnectionError = 'Hệ thống tạm thời không thể kết nối cơ sở dữ liệu. Vui lòng kiểm tra dịch vụ MySQL trên XAMPP hoặc đảm bảo đã import cơ sở dữ liệu cliniccare_db.';

    // Nếu file gọi KHÔNG bật chế độ tự xử lý lỗi (VD: trang test_connection.php), dừng an toàn
    if (!defined('DB_SILENT_FAIL') || DB_SILENT_FAIL !== true) {
        http_response_code(503);
        echo '<!DOCTYPE html><html lang="vi"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">'
            . '<title>Lỗi kết nối cơ sở dữ liệu – ClinicCare</title>'
            . '<style>body{font-family:Inter,-apple-system,sans-serif;background:#F5F8FC;color:#1E293B;display:flex;align-items:center;justify-content:center;min-height:100vh;margin:0;padding:24px;}'
            . '.box{background:#fff;border:1px solid #E2E8F0;border-radius:14px;max-width:520px;padding:32px;box-shadow:0 8px 24px rgba(22,59,101,.08);text-align:center;}'
            . 'h1{font-size:20px;color:#163B65;margin:0 0 10px;}p{font-size:14.5px;color:#64748B;line-height:1.6;margin:0 0 18px;}'
            . '.hint{background:#F8FAFC;border:1px solid #E2E8F0;border-radius:10px;padding:12px 14px;font-size:13px;color:#475569;text-align:left;}</style></head><body>'
            . '<div class="box"><h1>Không thể kết nối cơ sở dữ liệu</h1>'
            . '<p>' . htmlspecialchars($dbConnectionError, ENT_QUOTES, 'UTF-8') . '</p>'
            . '<div class="hint"><strong>Hướng dẫn nhanh cho quản trị viên:</strong><br>'
            . '1. Mở XAMPP Control Panel và bật dịch vụ <strong>MySQL</strong>.<br>'
            . '2. Import file <code>database/cliniccare_db.sql</code> vào phpMyAdmin.<br>'
            . '3. Kiểm tra lại tệp <code>config/database.php</code> nếu máy bạn đổi mật khẩu MySQL.</div></div></body></html>';
        exit;
    }
}
