<?php
require_once dirname(__DIR__, 2) . '/config/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    set_flash('success', 'Đã tiếp nhận thao tác quản lý chuyên khoa (sẽ lưu vào MySQL từ Phase 3–5).');
    header('Location: ' . url('admin/specialties/index.php'));
    exit;
}

$q = trim($_GET['q'] ?? '');
$specialties = DemoDataProvider::getSpecialties();
if ($q !== '') {
    $specialties = array_values(array_filter($specialties, function ($s) use ($q) {
        return str_contains(mb_strtolower($s['specialty_name'] . ' ' . $s['specialty_code'] . ' ' . $s['description'], 'UTF-8'), mb_strtolower($q, 'UTF-8'));
    }));
}

render_view('admin/specialties/index.php', [
    'pageTitle'   => 'Quản lý chuyên khoa',
    'activeMenu'  => 'specialties',
    'specialties' => $specialties,
    'q'           => $q,
], 'admin');
