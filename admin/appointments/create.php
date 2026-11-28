<?php
require_once dirname(__DIR__, 2) . '/config/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    set_flash('success', 'Form tạo lịch khám hợp lệ! Kiểm tra trùng lịch & lưu MySQL sẽ kích hoạt ở Phase 5.');
    header('Location: ' . url('admin/appointments/index.php'));
    exit;
}

render_view('admin/appointments/form.php', [
    'pageTitle'   => 'Tạo lịch khám mới',
    'activeMenu'  => 'appointments',
    'mode'        => 'create',
    'patients'    => DemoDataProvider::getPatients(),
    'doctors'     => DemoDataProvider::getDoctors(),
    'appointment' => [
        'patient_id' => (int)($_GET['patient_id'] ?? 0),
        'doctor_id' => (int)($_GET['doctor_id'] ?? 1),
        'appointment_date' => $_GET['date'] ?? date('Y-m-d', strtotime('+1 day')),
        'start_time' => $_GET['start'] ?? '09:00',
        'end_time' => $_GET['end'] ?? '09:30',
        'reason' => '',
        'note' => '',
        'status' => 'confirmed',
    ],
], 'admin');
