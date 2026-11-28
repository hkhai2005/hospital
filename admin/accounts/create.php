<?php
require_once dirname(__DIR__, 2) . '/config/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    set_flash('success', 'Form tạo tài khoản hợp lệ! Mật khẩu sẽ được hash và lưu vào MySQL ở Phase 4–5.');
    header('Location: ' . url('admin/accounts/index.php'));
    exit;
}

render_view('admin/accounts/form.php', [
    'pageTitle'  => 'Thêm tài khoản mới',
    'activeMenu' => 'accounts',
    'mode'       => 'create',
    'account'    => ['username' => '', 'email' => '', 'full_name' => '', 'role' => 'staff', 'status' => 'active'],
], 'admin');
