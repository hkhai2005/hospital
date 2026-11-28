<?php
require_once dirname(__DIR__, 2) . '/config/config.php';

$id = (int)($_GET['id'] ?? 1);
$record = DemoDataProvider::findById(DemoDataProvider::getMedicalRecords(), $id);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    set_flash('success', 'Đã cập nhật hồ sơ bệnh án ' . $record['record_code'] . ' (Demo Phase 2).');
    header('Location: ' . url('admin/medical_records/detail.php?id=' . $record['id']));
    exit;
}

render_view('admin/medical_records/form.php', [
    'pageTitle'            => 'Chỉnh sửa hồ sơ bệnh án',
    'activeMenu'           => 'medical_records',
    'mode'                 => 'edit',
    'eligibleAppointments' => DemoDataProvider::getAppointments(),
    'record'               => $record,
], 'admin');
