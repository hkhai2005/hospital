<?php
require_once dirname(__DIR__, 2) . '/config/config.php';

$id = (int)($_GET['id'] ?? 1);
$patient = DemoDataProvider::findById(DemoDataProvider::getPatients(), $id);
$allAppointments = array_values(array_filter(DemoDataProvider::getAppointments(), fn($a) => (int)$a['patient_id'] === (int)$patient['id']));
$upcoming = array_values(array_filter($allAppointments, fn($a) => in_array($a['status'], ['pending', 'confirmed', 'in_progress'], true)));
$completed = array_values(array_filter($allAppointments, fn($a) => $a['status'] === 'completed'));
$records = array_values(array_filter(DemoDataProvider::getMedicalRecords(), fn($r) => (int)$r['patient_id'] === (int)$patient['id']));

render_view('admin/patients/detail.php', [
    'pageTitle'       => 'Chi tiết bệnh nhân',
    'activeMenu'      => 'patients',
    'patient'         => $patient,
    'upcoming'        => $upcoming,
    'completed'       => $completed,
    'allAppointments' => $allAppointments,
    'records'         => $records,
], 'admin');
