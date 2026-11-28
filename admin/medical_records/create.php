<?php
require_once dirname(__DIR__, 2) . '/config/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    set_flash('success', 'Form lập hồ sơ bệnh án hợp lệ! Sẽ lưu MySQL ở Phase 5.');
    header('Location: ' . url('admin/medical_records/index.php'));
    exit;
}

$eligibleAppointments = array_values(array_filter(
    DemoDataProvider::getAppointments(),
    fn($a) => in_array($a['status'], ['confirmed', 'in_progress', 'completed'], true)
));

render_view('admin/medical_records/form.php', [
    'pageTitle'            => 'Tạo hồ sơ bệnh án',
    'activeMenu'           => 'medical_records',
    'mode'                 => 'create',
    'eligibleAppointments' => $eligibleAppointments,
    'record'               => [
        'record_code' => 'BA20261128002 (Tự sinh)',
        'appointment_id' => (int)($_GET['appointment_id'] ?? 0),
        'examination_date' => date('Y-m-d'),
        'reason' => '', 'symptoms' => '', 'diagnosis' => '', 'treatment' => '', 'notes' => '',
    ],
], 'admin');
