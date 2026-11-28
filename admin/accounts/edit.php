<?php
require_once dirname(__DIR__, 2) . '/config/config.php';

$id = (int)($_GET['id'] ?? 2);
$account = DemoDataProvider::findById(DemoDataProvider::getAccounts(), $id);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    set_flash('success', 'Đã cập nhật tài khoản ' . $account['username'] . ' (Demo Phase 2).');
    header('Location: ' . url('admin/accounts/index.php'));
    exit;
}

render_view('admin/accounts/form.php', [
    'pageTitle'  => 'Chỉnh sửa tài khoản',
    'activeMenu' => 'accounts',
    'mode'       => 'edit',
    'account'    => $account,
], 'admin');
