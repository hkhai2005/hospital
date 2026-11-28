<?php
require_once dirname(__DIR__, 2) . '/config/config.php';

// Hỗ trợ xuất CSV trực tiếp ngay từ Phase 2 (dùng dữ liệu DemoDataProvider -> Phase 5 đổi sang MySQL)
if (isset($_GET['export']) && $_GET['export'] === 'csv') {
    header('Content-Type: text/csv; charset=UTF-8');
    header('Content-Disposition: attachment; filename="cliniccare_report_' . date('Ymd') . '.csv"');
    echo "\xEF\xBB\xBF"; // UTF-8 BOM cho Excel hiển thị tiếng Việt
    $out = fopen('php://output', 'w');
    fputcsv($out, ['Mã lịch', 'Bệnh nhân', 'SĐT', 'Bác sĩ', 'Chuyên khoa', 'Ngày khám', 'Giờ bắt đầu', 'Giờ kết thúc', 'Trạng thái']);
    foreach (DemoDataProvider::getAppointments() as $a) {
        fputcsv($out, [
            $a['appointment_code'], $a['patient_name'], $a['patient_phone'], $a['doctor_name'],
            $a['specialty_name'], $a['appointment_date'], format_time($a['start_time']), format_time($a['end_time']),
            appointment_status_meta($a['status'])['label'],
        ]);
    }
    fclose($out);
    exit;
}

render_view('admin/reports/index.php', [
    'pageTitle'    => 'Thống kê & Báo cáo',
    'activeMenu'   => 'reports',
    'extraScripts' => ['js/charts.js'],
    'stats'        => DemoDataProvider::getDashboardStats(),
    'chartData'    => DemoDataProvider::getChartData(),
    'filters'      => [
        'date'  => $_GET['date'] ?? '',
        'month' => $_GET['month'] ?? date('m'),
        'year'  => $_GET['year'] ?? date('Y'),
    ],
], 'admin');
