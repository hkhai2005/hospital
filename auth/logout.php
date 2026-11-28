<?php
require_once dirname(__DIR__) . '/config/config.php';

unset($_SESSION['user']);
set_flash('info', 'Bạn đã đăng xuất khỏi hệ thống.');
header('Location: ' . url('auth/login.php'));
exit;
