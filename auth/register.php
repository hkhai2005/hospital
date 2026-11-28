<?php
require_once dirname(__DIR__) . '/config/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    set_flash('success', 'Form đăng ký bệnh nhân hợp lệ! Xác thực lưu MySQL sẽ kích hoạt ở Phase 4.');
    header('Location: ' . url('auth/login.php'));
    exit;
}

render_view('auth/register.php', [
    'pageTitle'    => 'Đăng ký tài khoản bệnh nhân',
    'cardMaxWidth' => '640px',
], 'auth');
