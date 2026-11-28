<?php
require_once dirname(__DIR__, 2) . '/config/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    set_flash('success', 'Form thêm bệnh nhân hợp lệ! Dữ liệu sẽ được lưu vào MySQL từ Phase 3–5.');
    header('Location: ' . url('admin/patients/index.php'));
    exit;
}

render_view('admin/patients/form.php', [
    'pageTitle'  => 'Thêm bệnh nhân mới',
    'activeMenu' => 'patients',
    'mode'       => 'create',
    'patient'    => [
        'patient_code' => 'BN0013 (Tự sinh)', 'full_name' => '', 'date_of_birth' => '',
        'gender' => 'male', 'phone' => '', 'email' => '', 'address' => '', 'notes' => '', 'status' => 'active',
    ],
], 'admin');
