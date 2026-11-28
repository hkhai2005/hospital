<?php
require_once dirname(__DIR__, 2) . '/config/config.php';

$doctorId = (int)($_GET['doctor_id'] ?? 1);
$doctors = DemoDataProvider::getDoctors();
$doctor = DemoDataProvider::findById($doctors, $doctorId);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    set_flash('success', 'Đã cập nhật lịch làm việc cho ' . $doctor['degree'] . ' ' . $doctor['full_name'] . ' (Demo Phase 2).');
    header('Location: ' . url('admin/doctors/schedules.php?doctor_id=' . $doctor['id']));
    exit;
}

render_view('admin/doctors/schedules.php', [
    'pageTitle' => 'Lịch làm việc bác sĩ',
    'activeMenu'=> 'doctors',
    'doctors'   => $doctors,
    'doctor'    => $doctor,
    'schedules' => DemoDataProvider::getDoctorSchedules((int)$doctor['id']),
], 'admin');
