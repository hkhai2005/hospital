<?php
require_once dirname(__DIR__, 2) . '/config/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    set_flash('info', 'Thao tác trên dữ liệu bác sĩ đã được ghi nhận (sẽ thực thi MySQL từ Phase 3–5).');
    header('Location: ' . url('admin/doctors/index.php'));
    exit;
}

$q = trim($_GET['q'] ?? '');
$specialtyId = (int)($_GET['specialty_id'] ?? 0);
$status = $_GET['status'] ?? '';
$page = max(1, (int)($_GET['page'] ?? 1));

$doctors = DemoDataProvider::getDoctors();
$filtered = array_values(array_filter($doctors, function ($d) use ($q, $specialtyId, $status) {
    if ($q !== '') {
        $hay = mb_strtolower($d['full_name'] . ' ' . $d['doctor_code'] . ' ' . $d['phone'] . ' ' . $d['email'], 'UTF-8');
        if (!str_contains($hay, mb_strtolower($q, 'UTF-8'))) {
            return false;
        }
    }
    if ($specialtyId > 0 && (int)$d['specialty_id'] !== $specialtyId) {
        return false;
    }
    if ($status !== '' && $d['status'] !== $status) {
        return false;
    }
    return true;
}));

$pagination = paginate_items($filtered, $page, 8);

render_view('admin/doctors/index.php', [
    'pageTitle'   => 'Quản lý bác sĩ',
    'activeMenu'  => 'doctors',
    'doctors'     => $pagination['items'],
    'pagination'  => $pagination,
    'specialties' => DemoDataProvider::getSpecialties(),
    'filters'     => ['q' => $q, 'specialty_id' => $specialtyId, 'status' => $status],
], 'admin');
