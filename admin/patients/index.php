<?php
require_once dirname(__DIR__, 2) . '/config/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $intent = $_POST['intent'] ?? '';
    set_flash('info', 'Giao diện đã tiếp nhận thao tác "' . $intent . '" (sẽ ghi trực tiếp vào MySQL từ Phase 3–5).');
    header('Location: ' . url('admin/patients/index.php'));
    exit;
}

$q = trim($_GET['q'] ?? '');
$gender = $_GET['gender'] ?? '';
$status = $_GET['status'] ?? '';
$page = max(1, (int)($_GET['page'] ?? 1));

$patients = DemoDataProvider::getPatients();
$filtered = array_values(array_filter($patients, function ($p) use ($q, $gender, $status) {
    if ($q !== '') {
        $needle = mb_strtolower($q, 'UTF-8');
        $hay = mb_strtolower($p['full_name'] . ' ' . $p['patient_code'] . ' ' . $p['phone'] . ' ' . $p['email'], 'UTF-8');
        if (!str_contains($hay, $needle)) {
            return false;
        }
    }
    if ($gender !== '' && $p['gender'] !== $gender) {
        return false;
    }
    if ($status !== '' && $p['status'] !== $status) {
        return false;
    }
    return true;
}));

$pagination = paginate_items($filtered, $page, 8);

render_view('admin/patients/index.php', [
    'pageTitle'  => 'Quản lý bệnh nhân',
    'activeMenu' => 'patients',
    'patients'   => $pagination['items'],
    'pagination' => $pagination,
    'filters'    => ['q' => $q, 'gender' => $gender, 'status' => $status],
], 'admin');
