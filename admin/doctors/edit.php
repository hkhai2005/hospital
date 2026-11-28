<?php
require_once dirname(__DIR__, 2) . '/config/config.php';

$id = (int)($_GET['id'] ?? 1);
$doctor = DemoDataProvider::findById(DemoDataProvider::getDoctors(), $id);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    set_flash('success', 'Đã cập nhật thông tin bác sĩ ' . $doctor['full_name'] . ' (Demo Phase 2).');
    header('Location: ' . url('admin/doctors/detail.php?id=' . $doctor['id']));
    exit;
}

render_view('admin/doctors/form.php', [
    'pageTitle'   => 'Chỉnh sửa bác sĩ',
    'activeMenu'  => 'doctors',
    'mode'        => 'edit',
    'specialties' => DemoDataProvider::getSpecialties(),
    'doctor'      => $doctor,
], 'admin');
