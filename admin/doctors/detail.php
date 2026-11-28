<?php
require_once dirname(__DIR__, 2) . '/config/config.php';

$id = (int)($_GET['id'] ?? 1);
$doctor = DemoDataProvider::findById(DemoDataProvider::getDoctors(), $id);
$schedules = DemoDataProvider::getDoctorSchedules((int)$doctor['id']);
$appointments = array_values(array_filter(DemoDataProvider::getAppointments(), fn($a) => (int)$a['doctor_id'] === (int)$doctor['id']));

render_view('admin/doctors/detail.php', [
    'pageTitle'    => 'Chi tiết bác sĩ',
    'activeMenu'   => 'doctors',
    'doctor'       => $doctor,
    'schedules'    => $schedules,
    'appointments' => $appointments,
], 'admin');
