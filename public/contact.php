<?php
require_once dirname(__DIR__) . '/config/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    set_flash('success', 'Cảm ơn bạn đã gửi liên hệ! Đội ngũ ClinicCare sẽ phản hồi trong giờ làm việc.');
    header('Location: ' . url('public/contact.php'));
    exit;
}

render_view('public/contact.php', [
    'pageTitle' => 'Liên hệ phòng khám',
    'activeNav' => 'contact',
    'settings'  => DemoDataProvider::getSettings(),
], 'patient');
