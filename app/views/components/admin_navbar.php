<?php
$pageTitle = $pageTitle ?? 'Tổng quan';
$userName = $_SESSION['user']['full_name'] ?? 'Quản trị viên Hệ thống';
$userRole = $_SESSION['user']['role'] ?? 'admin';
?>
<header class="cc-admin-navbar">
    <div class="d-flex align-items-center gap-3">
        <button type="button" class="btn btn-light btn-icon d-lg-none" data-sidebar-toggle aria-label="Mở menu">
            <i class="bi bi-list fs-5"></i>
        </button>
        <div class="d-none d-sm-block">
            <div class="small text-muted">Hôm nay, <?= date('d/m/Y') ?></div>
            <div class="fw-semibold text-dark" style="line-height:1.2;"><?= e($pageTitle) ?></div>
        </div>
    </div>

    <div class="d-flex align-items-center gap-2 gap-md-3">
        <a href="<?= url('admin/appointments/create.php') ?>" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg"></i> <span class="d-none d-md-inline">Tạo lịch khám</span>
        </a>

        <div class="dropdown">
            <button class="btn btn-light btn-sm dropdown-toggle d-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                <?= render_avatar(null, $userName, 'sm') ?>
                <span class="d-none d-md-inline fw-medium"><?= e($userName) ?></span>
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow-sm border">
                <li class="px-3 py-2 border-bottom">
                    <div class="fw-semibold small"><?= e($userName) ?></div>
                    <div class="text-muted" style="font-size:12px;">Vai trò: <?= e(ucfirst($userRole)) ?></div>
                </li>
                <li><a class="dropdown-item py-2" href="<?= url('admin/settings/index.php') ?>"><i class="bi bi-gear me-2 text-muted"></i>Cài đặt phòng khám</a></li>
                <li><a class="dropdown-item py-2" href="<?= url('') ?>"><i class="bi bi-box-arrow-up-right me-2 text-muted"></i>Giao diện Bệnh nhân</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item py-2 text-danger" href="<?= url('auth/logout.php') ?>"><i class="bi bi-box-arrow-right me-2"></i>Đăng xuất</a></li>
            </ul>
        </div>
    </div>
</header>
