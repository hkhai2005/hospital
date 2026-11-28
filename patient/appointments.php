<?php
require_once dirname(__DIR__) . '/config/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    set_flash('info', 'Yêu cầu hủy lịch đã được tiếp nhận (sẽ kiểm tra thời hạn hủy & cập nhật MySQL ở Phase 6).');
    header('Location: ' . url('patient/appointments.php'));
    exit;
}

$patient = DemoDataProvider::getPatients()[0];
$tab = $_GET['tab'] ?? 'all';
$all = array_values(array_filter(DemoDataProvider::getAppointments(), fn($a) => (int)$a['patient_id'] === (int)$patient['id']));

$filtered = match ($tab) {
    'upcoming'  => array_values(array_filter($all, fn($a) => in_array($a['status'], ['pending', 'confirmed', 'in_progress'], true))),
    'completed' => array_values(array_filter($all, fn($a) => $a['status'] === 'completed')),
    'cancelled' => array_values(array_filter($all, fn($a) => in_array($a['status'], ['cancelled', 'no_show'], true))),
    default     => $all,
};

render_view('patient/appointments.php', [
    'pageTitle'    => 'Lịch khám của tôi',
    'activeNav'    => 'portal',
    'isPortal'     => true,
    'patient'      => $patient,
    'tab'          => $tab,
    'appointments' => $filtered,
    'counts'       => [
        'all'       => count($all),
        'upcoming'  => count(array_filter($all, fn($a) => in_array($a['status'], ['pending', 'confirmed', 'in_progress'], true))),
        'completed' => count(array_filter($all, fn($a) => $a['status'] === 'completed')),
        'cancelled' => count(array_filter($all, fn($a) => in_array($a['status'], ['cancelled', 'no_show'], true))),
    ],
], 'patient');
