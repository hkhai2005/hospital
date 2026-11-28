<?php
require_once dirname(__DIR__) . '/config/config.php';

$patient = DemoDataProvider::getPatients()[0];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $formType = $_POST['form_type'] ?? 'profile';
    $msg = $formType === 'password'
        ? 'Đã tiếp nhận yêu cầu đổi mật khẩu (sẽ cập nhật hash MySQL ở Phase 6).'
        : 'Đã cập nhật thông tin cá nhân thành công (Demo Phase 2).';
    set_flash('success', $msg);
    header('Location: ' . url('patient/profile.php'));
    exit;
}

render_view('patient/profile.php', [
    'pageTitle' => 'Hồ sơ cá nhân',
    'activeNav' => 'portal',
    'isPortal'  => true,
    'patient'   => $patient,
], 'patient');
