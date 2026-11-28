<?php
require_once dirname(__DIR__) . '/config/config.php';

render_view('public/guide.php', [
    'pageTitle' => 'Hướng dẫn đặt lịch khám',
    'activeNav' => 'guide',
    'settings'  => DemoDataProvider::getSettings(),
], 'patient');
