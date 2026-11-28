<?php
require_once dirname(__DIR__) . '/config/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    set_flash('success', 'Yêu cầu đặt lịch khám đã được gửi (trạng thái: Chờ xác nhận)! Lưu trực tiếp MySQL & chống trùng lịch backend sẽ kích hoạt ở Phase 6.');
    header('Location: ' . url('patient/appointments.php'));
    exit;
}

$patient = DemoDataProvider::getPatients()[0];
$specialties = DemoDataProvider::getSpecialties();
$doctors = array_map(function ($d) {
    $d['avatar_url'] = url($d['avatar']);
    return $d;
}, DemoDataProvider::getDoctors());

// Map slot đã bận theo doctor_id + date để minh họa hiển thị slot trống/bận thực tế
$bookedMap = [];
foreach (DemoDataProvider::getAppointments() as $a) {
    if (in_array($a['status'], ['pending', 'confirmed', 'in_progress'], true)) {
        $key = $a['doctor_id'] . '_' . $a['appointment_date'];
        $bookedMap[$key][] = format_time($a['start_time']);
    }
}

render_view('patient/booking.php', [
    'pageTitle'           => 'Đặt lịch khám trực tuyến',
    'activeNav'           => 'booking',
    'isPortal'            => true,
    'extraScripts'        => ['js/booking.js'],
    'patient'             => $patient,
    'specialties'         => $specialties,
    'doctors'             => $doctors,
    'bookedMap'           => $bookedMap,
    'preselectedDoctorId' => (int)($_GET['doctor_id'] ?? 0),
], 'patient');
