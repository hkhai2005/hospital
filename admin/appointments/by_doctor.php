<?php
require_once dirname(__DIR__, 2) . '/config/config.php';

$doctors = DemoDataProvider::getDoctors();
$doctorId = (int)($_GET['doctor_id'] ?? 1);
$date = $_GET['date'] ?? date('Y-m-d');
$doctor = DemoDataProvider::findById($doctors, $doctorId);
$slots = DemoDataProvider::getTimeSlotsForDoctor((int)$doctor['id'], $date);
$bookedAppointments = array_values(array_filter(array_map(fn($s) => $s['appointment'], $slots)));

render_view('admin/appointments/by_doctor.php', [
    'pageTitle'          => 'Lịch khám theo bác sĩ',
    'activeMenu'         => 'appointments',
    'doctors'            => $doctors,
    'doctor'             => $doctor,
    'date'               => $date,
    'slots'              => $slots,
    'bookedAppointments' => $bookedAppointments,
], 'admin');
