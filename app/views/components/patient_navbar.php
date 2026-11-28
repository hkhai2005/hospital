<?php
$activeNav = $activeNav ?? 'home';
$user = $_SESSION['user'] ?? null;
?>
<nav class="navbar navbar-expand-lg sticky-top cc-public-navbar">
    <div class="container">
        <a class="navbar-brand py-0" href="<?= url('') ?>">
            <img src="<?= asset('images/logo.svg') ?>" alt="ClinicCare" height="40">
        </a>

        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#patientMainNav" aria-controls="patientMainNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="patientMainNav">
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0 gap-lg-1">
                <li class="nav-item">
                    <a class="nav-link <?= $activeNav === 'home' ? 'active' : '' ?>" href="<?= url('') ?>">Trang chủ</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $activeNav === 'doctors' ? 'active' : '' ?>" href="<?= url('public/doctors.php') ?>">Đội ngũ bác sĩ</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $activeNav === 'specialties' ? 'active' : '' ?>" href="<?= url('public/specialties.php') ?>">Chuyên khoa</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $activeNav === 'booking' ? 'active' : '' ?>" href="<?= url('patient/booking.php') ?>">Đặt lịch khám</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $activeNav === 'guide' ? 'active' : '' ?>" href="<?= url('public/guide.php') ?>">Hướng dẫn</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $activeNav === 'contact' ? 'active' : '' ?>" href="<?= url('public/contact.php') ?>">Liên hệ</a>
                </li>
            </ul>

            <div class="d-flex align-items-center gap-2">
                <?php if ($user): ?>
                    <?php if (in_array($user['role'] ?? '', ['admin', 'staff'], true)): ?>
                        <a href="<?= url('admin/dashboard.php') ?>" class="btn btn-soft-primary btn-sm">
                            <i class="bi bi-speedometer2"></i> Trang quản trị
                        </a>
                    <?php else: ?>
                        <div class="dropdown">
                            <button class="btn btn-light btn-sm dropdown-toggle d-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown">
                                <?= render_avatar(null, $user['full_name'] ?? 'Bệnh nhân', 'sm') ?>
                                <span><?= e($user['full_name'] ?? 'Bệnh nhân') ?></span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow-sm border">
                                <li><a class="dropdown-item py-2" href="<?= url('patient/dashboard.php') ?>"><i class="bi bi-house-heart me-2 text-primary"></i>Cổng bệnh nhân</a></li>
                                <li><a class="dropdown-item py-2" href="<?= url('patient/appointments.php') ?>"><i class="bi bi-calendar-check me-2 text-primary"></i>Lịch khám của tôi</a></li>
                                <li><a class="dropdown-item py-2" href="<?= url('patient/medical_history.php') ?>"><i class="bi bi-journal-medical me-2 text-primary"></i>Lịch sử khám</a></li>
                                <li><a class="dropdown-item py-2" href="<?= url('patient/profile.php') ?>"><i class="bi bi-person-gear me-2 text-primary"></i>Hồ sơ cá nhân</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item py-2 text-danger" href="<?= url('auth/logout.php') ?>"><i class="bi bi-box-arrow-right me-2"></i>Đăng xuất</a></li>
                            </ul>
                        </div>
                    <?php endif; ?>
                <?php else: ?>
                    <a href="<?= url('patient/dashboard.php') ?>" class="btn btn-soft-primary btn-sm d-none d-xl-inline-flex" title="Xem nhanh Cổng Bệnh nhân (Demo Phase 2)">
                        <i class="bi bi-person-heart"></i> Cổng BN
                    </a>
                    <a href="<?= url('auth/login.php') ?>" class="btn btn-outline-primary btn-sm">Đăng nhập</a>
                    <a href="<?= url('auth/register.php') ?>" class="btn btn-primary btn-sm">Đăng ký</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>
