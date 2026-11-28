<?php
require_once dirname(__DIR__) . '/config/config.php';

$patient = DemoDataProvider::getPatients()[0];
$appointments = array_values(array_filter(DemoDataProvider::getAppointments(), fn($a) => (int)$a['patient_id'] === (int)$patient['id']));
$records = array_values(array_filter(DemoDataProvider::getMedicalRecords(), fn($r) => (int)$r['patient_id'] === (int)$patient['id']));
$recordByAppt = [];
foreach ($records as $r) {
    $recordByAppt[(int)$r['appointment_id']] = $r;
}

render_view('patient/medical_history.php', [
    'pageTitle'    => 'Lịch sử khám bệnh',
    'activeNav'    => 'portal',
    'isPortal'     => true,
    'patient'      => $patient,
    'appointments' => $appointments,
    'recordByAppt' => $recordByAppt,
], 'patient');
