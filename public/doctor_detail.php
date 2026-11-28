<?php
require_once dirname(__DIR__) . '/config/config.php';

$id = (int)($_GET['id'] ?? 1);
$doctor = DemoDataProvider::findById(DemoDataProvider::getDoctors(), $id);
$schedules = DemoDataProvider::getDoctorSchedules((int)$doctor['id']);

render_view('public/doctor_detail.php', [
    'pageTitle' => $doctor['degree'] . ' ' . $doctor['full_name'],
    'activeNav' => 'doctors',
    'doctor'    => $doctor,
    'schedules' => $schedules,
], 'patient');
