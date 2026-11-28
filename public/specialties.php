<?php
require_once dirname(__DIR__) . '/config/config.php';

render_view('public/specialties.php', [
    'pageTitle'   => 'Danh sách chuyên khoa',
    'activeNav'   => 'specialties',
    'specialties' => DemoDataProvider::getSpecialties(),
], 'patient');
