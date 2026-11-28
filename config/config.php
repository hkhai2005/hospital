<?php
/**
 * ClinicCare - Cấu hình hệ thống trung tâm
 * Tự động phát hiện BASE_URL để chạy trực tiếp trên XAMPP dù đặt ở /hospital hay /ClinicCare.
 */

if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.cookie_httponly', '1');
    ini_set('session.cookie_samesite', 'Lax');
    ini_set('session.use_strict_mode', '1');
    session_start();
}

date_default_timezone_set('Asia/Ho_Chi_Minh');

// Đường dẫn vật lý thư mục gốc dự án
define('ROOT_PATH', dirname(__DIR__));
define('APP_PATH', ROOT_PATH . '/app');
define('VIEW_PATH', APP_PATH . '/views');
define('UPLOAD_PATH', ROOT_PATH . '/uploads');

// Tự động tính BASE_URL tương đối theo DocumentRoot của Apache/XAMPP
$docRoot = isset($_SERVER['DOCUMENT_ROOT']) ? str_replace('\\', '/', rtrim($_SERVER['DOCUMENT_ROOT'], '/\\')) : '';
$rootNormalized = str_replace('\\', '/', ROOT_PATH);
$detectedBaseUrl = '';

if ($docRoot !== '' && str_starts_with(strtolower($rootNormalized), strtolower($docRoot))) {
    $detectedBaseUrl = substr($rootNormalized, strlen($docRoot));
} else {
    $detectedBaseUrl = '/hospital';
}
$detectedBaseUrl = rtrim($detectedBaseUrl, '/');

define('BASE_URL', $detectedBaseUrl);
define('APP_NAME', 'ClinicCare');
define('APP_TAGLINE', 'Hệ thống quản lý bệnh nhân & lịch khám');
define('APP_VERSION', '1.0.0');

// Nạp thư viện helper dùng chung
require_once APP_PATH . '/helpers/helpers.php';
require_once APP_PATH . '/helpers/db_helpers.php';
require_once APP_PATH . '/data/DemoDataProvider.php';
