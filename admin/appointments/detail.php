<?php
require_once dirname(__DIR__, 2) . '/config/config.php';

$id = (int)($_GET['id'] ?? 1);
$appointment = DemoDataProvider::findById(DemoDataProvider::getAppointments(), $id);
$records = array_values(array_filter(DemoDataProvider::getMedicalRecords(), fn($r) => (int)$r['appointment_id'] === (int)$appointment['id']));

render_view('admin/appointments/detail.php', [
    'pageTitle'   => 'Chi tiết lịch khám',
    'activeMenu'  => 'appointments',
    'appointment' => $appointment,
    'record'      => $records[0] ?? null,
], 'admin');
