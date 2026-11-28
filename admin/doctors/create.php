<?php
require_once dirname(__DIR__, 2) . '/config/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    set_flash('success', 'Form thêm bác sĩ đã được xác thực (sẽ lưu vào MySQL ở Phase 5).');
    header('Location: ' . url('admin/doctors/index.php'));
    exit;
}

render_view('admin/doctors/form.php', [
    'pageTitle'   => 'Thêm bác sĩ mới',
    'activeMenu'  => 'doctors',
    'mode'        => 'create',
    'specialties' => DemoDataProvider::getSpecialties(),
    'doctor'      => [
        'doctor_code' => 'BS011 (Tự sinh)', 'full_name' => '', 'specialty_id' => 1, 'gender' => 'male',
        'date_of_birth' => '', 'phone' => '', 'email' => '', 'avatar' => 'assets/images/doctors/doc-1.svg',
        'degree' => 'ThS. BS', 'experience_years' => 5, 'description' => '', 'status' => 'active',
    ],
], 'admin');
