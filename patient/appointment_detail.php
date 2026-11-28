<?php
require_once dirname(__DIR__) . '/config/config.php';

$patient = DemoDataProvider::getPatients()[0];
$id = (int)($_GET['id'] ?? 7);
$myAppointments = array_values(array_filter(DemoDataProvider::getAppointments(), fn($a) => (int)$a['patient_id'] === (int)$patient['id']));
$appointment = DemoDataProvider::findById($myAppointments, $id);
$records = array_values(array_filter(DemoDataProvider::getMedicalRecords(), fn($r) => (int)$r['appointment_id'] === (int)$appointment['id']));

render_view('patient/appointment_detail.php', [
    'pageTitle'   => 'Chi tiết lịch khám',
    'activeNav'   => 'portal',
    'isPortal'    => true,
    'patient'     => $patient,
    'appointment' => $appointment,
    'record'      => $records[0] ?? null,
], 'patient');
