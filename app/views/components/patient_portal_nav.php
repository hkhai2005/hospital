<?php
$portalActive = $portalActive ?? 'dashboard';
$patient = $patient ?? DemoDataProvider::getPatients()[0];
?>
<div class="cc-portal-nav mb-4">
    <div class="p-3 border-bottom mb-2 d-flex align-items-center gap-3">
        <?= render_avatar(null, $patient['full_name'], 'md') ?>
        <div class="min-w-0">
            <div class="fw-semibold text-truncate"><?= e($patient['full_name']) ?></div>
            <div class="small text-muted"><?= e($patient['patient_code']) ?></div>
        </div>
    </div>
    <nav class="nav flex-column">
        <a class="nav-link <?= $portalActive === 'dashboard' ? 'active' : '' ?>" href="<?= url('patient/dashboard.php') ?>">
            <i class="bi bi-house-heart"></i> Tổng quan
        </a>
        <a class="nav-link <?= $portalActive === 'booking' ? 'active' : '' ?>" href="<?= url('patient/booking.php') ?>">
            <i class="bi bi-calendar-plus"></i> Đặt lịch khám mới
        </a>
        <a class="nav-link <?= $portalActive === 'appointments' ? 'active' : '' ?>" href="<?= url('patient/appointments.php') ?>">
            <i class="bi bi-calendar2-check"></i> Lịch khám của tôi
        </a>
        <a class="nav-link <?= $portalActive === 'history' ? 'active' : '' ?>" href="<?= url('patient/medical_history.php') ?>">
            <i class="bi bi-journal-medical"></i> Lịch sử khám & Bệnh án
        </a>
        <a class="nav-link <?= $portalActive === 'profile' ? 'active' : '' ?>" href="<?= url('patient/profile.php') ?>">
            <i class="bi bi-person-gear"></i> Hồ sơ cá nhân
        </a>
    </nav>
</div>
