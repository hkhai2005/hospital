<?php
require_once dirname(__DIR__) . '/config/config.php';

$q = trim($_GET['q'] ?? '');
$specialtyId = (int)($_GET['specialty_id'] ?? 0);

$doctors = array_values(array_filter(DemoDataProvider::getDoctors(), function ($d) use ($q, $specialtyId) {
    if ($d['status'] !== 'active') return false;
    if ($specialtyId > 0 && (int)$d['specialty_id'] !== $specialtyId) return false;
    if ($q !== '') {
        $hay = mb_strtolower($d['full_name'] . ' ' . $d['specialty_name'] . ' ' . $d['degree'], 'UTF-8');
        if (!str_contains($hay, mb_strtolower($q, 'UTF-8'))) return false;
    }
    return true;
}));

render_view('public/doctors.php', [
    'pageTitle'   => 'Đội ngũ bác sĩ',
    'activeNav'   => 'doctors',
    'doctors'     => $doctors,
    'specialties' => DemoDataProvider::getSpecialties(),
    'filters'     => compact('q', 'specialtyId'),
], 'patient');
