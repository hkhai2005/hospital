<?php
require_once dirname(__DIR__) . '/config/config.php';

$stats = DemoDataProvider::getDashboardStats();
$chartData = DemoDataProvider::getChartData();
$appointments = DemoDataProvider::getAppointments();
$patients = DemoDataProvider::getPatients();

$pendingAppointments = array_values(array_filter($appointments, fn($a) => $a['status'] === 'pending'));
$recentAppointments = array_slice($appointments, 0, 6);
$newPatients = array_slice(array_reverse($patients), 0, 5);

render_view('admin/dashboard.php', [
    'pageTitle'           => 'Tổng quan hệ thống',
    'activeMenu'          => 'dashboard',
    'extraScripts'        => ['js/charts.js'],
    'stats'               => $stats,
    'chartData'           => $chartData,
    'pendingAppointments' => $pendingAppointments,
    'recentAppointments'  => $recentAppointments,
    'newPatients'         => $newPatients,
], 'admin');
