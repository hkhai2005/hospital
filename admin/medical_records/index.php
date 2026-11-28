<?php
require_once dirname(__DIR__, 2) . '/config/config.php';

$q = trim($_GET['q'] ?? '');
$patientId = (int)($_GET['patient_id'] ?? 0);
$doctorId = (int)($_GET['doctor_id'] ?? 0);
$date = trim($_GET['date'] ?? '');
$page = max(1, (int)($_GET['page'] ?? 1));

$records = DemoDataProvider::getMedicalRecords();
$filtered = array_values(array_filter($records, function ($r) use ($q, $patientId, $doctorId, $date) {
    if ($q !== '') {
        $hay = mb_strtolower($r['record_code'] . ' ' . $r['patient_name'] . ' ' . $r['doctor_name'] . ' ' . $r['diagnosis'], 'UTF-8');
        if (!str_contains($hay, mb_strtolower($q, 'UTF-8'))) {
            return false;
        }
    }
    if ($patientId > 0 && (int)$r['patient_id'] !== $patientId) return false;
    if ($doctorId > 0 && (int)$r['doctor_id'] !== $doctorId) return false;
    if ($date !== '' && $r['examination_date'] !== $date) return false;
    return true;
}));

$pagination = paginate_items($filtered, $page, 8);

render_view('admin/medical_records/index.php', [
    'pageTitle'  => 'Quản lý hồ sơ bệnh án',
    'activeMenu' => 'medical_records',
    'records'    => $pagination['items'],
    'pagination' => $pagination,
    'patients'   => DemoDataProvider::getPatients(),
    'doctors'    => DemoDataProvider::getDoctors(),
    'filters'    => compact('q', 'patientId', 'doctorId', 'date'),
], 'admin');
