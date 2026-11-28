<?php
require_once dirname(__DIR__, 2) . '/config/config.php';

$id = (int)($_GET['id'] ?? 1);
$record = DemoDataProvider::findById(DemoDataProvider::getMedicalRecords(), $id);

render_view('admin/medical_records/detail.php', [
    'pageTitle'  => 'Chi tiết hồ sơ bệnh án',
    'activeMenu' => 'medical_records',
    'record'     => $record,
], 'admin');
