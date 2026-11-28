<?php
require_once dirname(__DIR__, 2) . '/config/config.php';

$id = (int)($_GET['id'] ?? 1);
$appointment = DemoDataProvider::findById(DemoDataProvider::getAppointments(), $id);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    set_flash('success', 'Đã cập nhật lịch khám ' . $appointment['appointment_code'] . ' (Demo Phase 2).');
    header('Location: ' . url('admin/appointments/detail.php?id=' . $appointment['id']));
    exit;
}

render_view('admin/appointments/form.php', [
    'pageTitle'   => 'Chỉnh sửa lịch khám',
    'activeMenu'  => 'appointments',
    'mode'        => 'edit',
    'patients'    => DemoDataProvider::getPatients(),
    'doctors'     => DemoDataProvider::getDoctors(),
    'appointment' => $appointment,
], 'admin');
