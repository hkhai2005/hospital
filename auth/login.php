<?php
require_once dirname(__DIR__) . '/config/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identity = trim($_POST['identity'] ?? '');
    // Demo redirect ở Phase 2 (Phase 4 sẽ xác thực password_verify từ MySQL)
    if (str_contains(strtolower($identity), 'admin') || str_contains(strtolower($identity), 'staff')) {
        $_SESSION['user'] = ['id' => 1, 'username' => 'admin', 'full_name' => 'Quản trị viên Hệ thống', 'role' => 'admin'];
        set_flash('success', 'Đăng nhập khu vực Quản trị thành công (Demo Phase 2).');
        header('Location: ' . url('admin/dashboard.php'));
        exit;
    }
    $_SESSION['user'] = ['id' => 4, 'username' => 'nguyenvanan', 'full_name' => 'Nguyễn Văn An', 'role' => 'patient'];
    set_flash('success', 'Chào mừng Nguyễn Văn An quay trở lại ClinicCare!');
    header('Location: ' . url('patient/dashboard.php'));
    exit;
}

render_view('auth/login.php', [
    'pageTitle'    => 'Đăng nhập',
    'cardMaxWidth' => '440px',
], 'auth');
