<?php
require_once dirname(__DIR__, 2) . '/config/config.php';

$patients = DemoDataProvider::getPatients();
$patientId = (int)($_GET['patient_id'] ?? 1);
$patient = DemoDataProvider::findById($patients, $patientId);
$appointments = array_values(array_filter(DemoDataProvider::getAppointments(), fn($a) => (int)$a['patient_id'] === (int)$patient['id']));
$records = array_values(array_filter(DemoDataProvider::getMedicalRecords(), fn($r) => (int)$r['patient_id'] === (int)$patient['id']));
$recordByAppt = [];
foreach ($records as $r) {
    $recordByAppt[(int)$r['appointment_id']] = $r;
}

render_view('admin/appointments/by_patient.php', [
    'pageTitle'    => 'Lịch khám theo bệnh nhân',
    'activeMenu'   => 'appointments',
    'patients'     => $patients,
    'patient'      => $patient,
    'appointments' => $appointments,
    'recordByAppt' => $recordByAppt,
], 'admin');
