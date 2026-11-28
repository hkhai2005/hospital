<?php
$activeMenu = $activeMenu ?? 'dashboard';
$currentRole = $_SESSION['user']['role'] ?? 'admin';
?>
<aside id="adminSidebar" class="cc-sidebar">
    <div class="cc-sidebar-brand">
        <a href="<?= url('admin/dashboard.php') ?>" class="d-flex align-items-center">
            <img src="<?= asset('images/logo.svg') ?>" alt="ClinicCare" height="36">
        </a>
        <button type="button" class="btn btn-light btn-icon d-lg-none" data-sidebar-toggle aria-label="Đóng menu">
            <i class="bi bi-x-lg"></i>
        </button>
    </div>

    <nav class="cc-sidebar-nav">
        <div class="cc-nav-section">Điều hành</div>
        <a href="<?= url('admin/dashboard.php') ?>" class="cc-nav-link <?= $activeMenu === 'dashboard' ? 'active' : '' ?>">
            <i class="bi bi-grid-1x2"></i><span>Tổng quan</span>
        </a>
        <a href="<?= url('admin/appointments/index.php') ?>" class="cc-nav-link <?= $activeMenu === 'appointments' ? 'active' : '' ?>">
            <i class="bi bi-calendar2-check"></i><span>Quản lý lịch khám</span>
        </a>
        <a href="<?= url('admin/medical_records/index.php') ?>" class="cc-nav-link <?= $activeMenu === 'medical_records' ? 'active' : '' ?>">
            <i class="bi bi-file-earmark-medical"></i><span>Hồ sơ bệnh án</span>
        </a>

        <div class="cc-nav-section">Danh mục & Nhân sự</div>
        <a href="<?= url('admin/patients/index.php') ?>" class="cc-nav-link <?= $activeMenu === 'patients' ? 'active' : '' ?>">
            <i class="bi bi-people"></i><span>Quản lý bệnh nhân</span>
        </a>
        <a href="<?= url('admin/doctors/index.php') ?>" class="cc-nav-link <?= $activeMenu === 'doctors' ? 'active' : '' ?>">
            <i class="bi bi-person-vcard"></i><span>Quản lý bác sĩ</span>
        </a>
        <a href="<?= url('admin/specialties/index.php') ?>" class="cc-nav-link <?= $activeMenu === 'specialties' ? 'active' : '' ?>">
            <i class="bi bi-hospital"></i><span>Quản lý chuyên khoa</span>
        </a>

        <div class="cc-nav-section">Hệ thống & Báo cáo</div>
        <a href="<?= url('admin/reports/index.php') ?>" class="cc-nav-link <?= $activeMenu === 'reports' ? 'active' : '' ?>">
            <i class="bi bi-bar-chart-line"></i><span>Thống kê báo cáo</span>
        </a>
        <?php if ($currentRole === 'admin'): ?>
            <a href="<?= url('admin/accounts/index.php') ?>" class="cc-nav-link <?= $activeMenu === 'accounts' ? 'active' : '' ?>">
                <i class="bi bi-shield-lock"></i><span>Quản lý tài khoản</span>
            </a>
            <a href="<?= url('admin/settings/index.php') ?>" class="cc-nav-link <?= $activeMenu === 'settings' ? 'active' : '' ?>">
                <i class="bi bi-gear"></i><span>Cài đặt</span>
            </a>
        <?php endif; ?>

        <hr class="my-3 border-light-subtle">
        <a href="<?= url('') ?>" class="cc-nav-link">
            <i class="bi bi-globe2"></i><span>Xem trang Bệnh nhân</span>
        </a>
        <a href="<?= url('auth/logout.php') ?>" class="cc-nav-link text-danger">
            <i class="bi bi-box-arrow-right"></i><span>Đăng xuất</span>
        </a>
    </nav>

    <div class="cc-sidebar-footer">
        <div class="d-flex align-items-center gap-2">
            <?= render_avatar(null, $_SESSION['user']['full_name'] ?? 'Admin ClinicCare', 'sm') ?>
            <div class="min-w-0">
                <div class="small fw-semibold text-truncate"><?= e($_SESSION['user']['full_name'] ?? 'Quản trị viên') ?></div>
                <div class="text-muted" style="font-size:11.5px;"><?= e(strtoupper($currentRole)) ?> • ClinicCare</div>
            </div>
        </div>
    </div>
</aside>
