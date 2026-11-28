<?php
require_once dirname(__DIR__, 2) . '/config/config.php';

$id = (int)($_GET['id'] ?? 1);
$patient = DemoDataProvider::findById(DemoDataProvider::getPatients(), $id);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    set_flash('success', 'Đã cập nhật thông tin bệnh nhân ' . $patient['full_name'] . ' (Demo Phase 2).');
    header('Location: ' . url('admin/patients/detail.php?id=' . $patient['id']));
    exit;
}

render_view('admin/patients/form.php', [
    'pageTitle'  => 'Chỉnh sửa bệnh nhân',
    'activeMenu' => 'patients',
    'mode'       => 'edit',
    'patient'    => $patient,
], 'admin');
