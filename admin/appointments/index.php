<?php
require_once dirname(__DIR__, 2) . '/config/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $intent = $_POST['intent'] ?? 'update';
    set_flash('success', 'Đã tiếp nhận thao tác lịch khám "' . $intent . '" (sẽ cập nhật MySQL từ Phase 3–5).');
    header('Location: ' . url('admin/appointments/index.php'));
    exit;
}

$q = trim($_GET['q'] ?? '');
$date = trim($_GET['date'] ?? '');
$doctorId = (int)($_GET['doctor_id'] ?? 0);
$patientId = (int)($_GET['patient_id'] ?? 0);
$specialtyId = (int)($_GET['specialty_id'] ?? 0);
$status = $_GET['status'] ?? '';
$page = max(1, (int)($_GET['page'] ?? 1));

$all = DemoDataProvider::getAppointments();
$filtered = array_values(array_filter($all, function ($a) use ($q, $date, $doctorId, $patientId, $specialtyId, $status) {
    if ($q !== '') {
        $hay = mb_strtolower($a['appointment_code'] . ' ' . $a['patient_name'] . ' ' . $a['doctor_name'] . ' ' . $a['reason'], 'UTF-8');
        if (!str_contains($hay, mb_strtolower($q, 'UTF-8'))) {
            return false;
        }
    }
    if ($date !== '' && $a['appointment_date'] !== $date) {
        return false;
    }
    if ($doctorId > 0 && (int)$a['doctor_id'] !== $doctorId) {
        return false;
    }
    if ($patientId > 0 && (int)$a['patient_id'] !== $patientId) {
        return false;
    }
    if ($specialtyId > 0 && (int)$a['specialty_id'] !== $specialtyId) {
        return false;
    }
    if ($status !== '' && $a['status'] !== $status) {
        return false;
    }
    return true;
}));

$pagination = paginate_items($filtered, $page, 8);

render_view('admin/appointments/index.php', [
    'pageTitle'    => 'Quản lý lịch khám',
    'activeMenu'   => 'appointments',
    'extraScripts' => ['js/calendar.js'],
    'appointments' => $pagination['items'],
    'allFiltered'  => $filtered,
    'pagination'   => $pagination,
    'doctors'      => DemoDataProvider::getDoctors(),
    'patients'     => DemoDataProvider::getPatients(),
    'specialties'  => DemoDataProvider::getSpecialties(),
    'filters'      => compact('q', 'date', 'doctorId', 'patientId', 'specialtyId', 'status'),
], 'admin');
