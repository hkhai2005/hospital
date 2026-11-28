<?php
require_once __DIR__ . '/config/config.php';

$specialties = DemoDataProvider::getSpecialties();
$activeDoctors = array_values(array_filter(DemoDataProvider::getDoctors(), fn($d) => $d['status'] === 'active'));
$featuredDoctors = array_slice($activeDoctors, 0, 4);
$settings = DemoDataProvider::getSettings();

render_view('public/home.php', [
    'pageTitle'       => 'Trang chủ – Đặt lịch khám trực tuyến',
    'activeNav'       => 'home',
    'specialties'     => $specialties,
    'featuredDoctors' => $featuredDoctors,
    'settings'        => $settings,
], 'patient');
