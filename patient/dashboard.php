<?php
require_once dirname(__DIR__) . '/config/config.php';

$patient = DemoDataProvider::getPatients()[0]; // Nguyễn Văn An (BN0001)
$myAppointments = array_values(array_filter(DemoDataProvider::getAppointments(), fn($a) => (int)$a['patient_id'] === (int)$patient['id']));
$upcoming = array_values(array_filter($myAppointments, fn($a) => in_array($a['status'], ['pending', 'confirmed', 'in_progress'], true)));
$completed = array_values(array_filter($myAppointments, fn($a) => $a['status'] === 'completed'));
$myRecords = array_values(array_filter(DemoDataProvider::getMedicalRecords(), fn($r) => (int)$r['patient_id'] === (int)$patient['id']));

render_view('patient/dashboard.php', [
    'pageTitle'    => 'Cổng bệnh nhân',
    'activeNav'    => 'portal',
    'isPortal'     => true,
    'patient'      => $patient,
    'upcoming'     => $upcoming,
    'completed'    => $completed,
    'myRecords'    => $myRecords,
    'totalAppts'   => count($myAppointments),
], 'patient');
