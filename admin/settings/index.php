<?php
require_once dirname(__DIR__, 2) . '/config/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    set_flash('success', 'Đã lưu cấu hình phòng khám (sẽ đồng bộ vào bảng clinic_settings ở Phase 5).');
    header('Location: ' . url('admin/settings/index.php'));
    exit;
}

render_view('admin/settings/index.php', [
    'pageTitle'  => 'Cài đặt hệ thống',
    'activeMenu' => 'settings',
    'settings'   => DemoDataProvider::getSettings(),
], 'admin');
