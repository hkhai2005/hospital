<?php
$settings = DemoDataProvider::getSettings();
?>
<footer class="cc-footer">
    <div class="container">
        <div class="row g-4 pb-4 border-bottom border-secondary border-opacity-25">
            <div class="col-lg-4">
                <div class="bg-white d-inline-block px-3 py-2 rounded-3 mb-3">
                    <img src="<?= asset('images/logo.svg') ?>" alt="ClinicCare" height="34">
                </div>
                <p class="small mb-3" style="color:#CBD5E1;">
                    Hệ thống quản lý bệnh nhân và đặt lịch khám hiện đại, giúp kết nối nhanh chóng giữa người bệnh và đội ngũ bác sĩ chuyên khoa giàu kinh nghiệm.
                </p>
                <div class="small" style="color:#94A3B8;">
                    <i class="bi bi-info-circle me-1"></i> Hệ thống đồ án chuyên ngành đại học – sử dụng dữ liệu mô phỏng học tập.
                </div>
            </div>

            <div class="col-sm-6 col-lg-2">
                <h6>Khám bệnh</h6>
                <ul class="list-unstyled d-grid gap-2 small">
                    <li><a href="<?= url('public/specialties.php') ?>">Chuyên khoa</a></li>
                    <li><a href="<?= url('public/doctors.php') ?>">Đội ngũ bác sĩ</a></li>
                    <li><a href="<?= url('patient/booking.php') ?>">Đặt lịch khám</a></li>
                    <li><a href="<?= url('public/guide.php') ?>">Hướng dẫn khám</a></li>
                </ul>
            </div>

            <div class="col-sm-6 col-lg-3">
                <h6>Cổng Bệnh nhân</h6>
                <ul class="list-unstyled d-grid gap-2 small">
                    <li><a href="<?= url('patient/dashboard.php') ?>">Tổng quan cá nhân</a></li>
                    <li><a href="<?= url('patient/appointments.php') ?>">Lịch khám của tôi</a></li>
                    <li><a href="<?= url('patient/medical_history.php') ?>">Lịch sử khám bệnh</a></li>
                    <li><a href="<?= url('patient/profile.php') ?>">Hồ sơ cá nhân</a></li>
                    <li><a href="<?= url('admin/dashboard.php') ?>">Khu vực Quản trị</a></li>
                </ul>
            </div>

            <div class="col-lg-3">
                <h6>Thông tin liên hệ</h6>
                <ul class="list-unstyled d-grid gap-2 small">
                    <li><i class="bi bi-geo-alt text-info me-2"></i><?= e($settings['clinic_address']) ?></li>
                    <li><i class="bi bi-telephone text-info me-2"></i>Hotline: <strong><?= e($settings['clinic_phone']) ?></strong></li>
                    <li><i class="bi bi-envelope text-info me-2"></i><?= e($settings['clinic_email']) ?></li>
                    <li><i class="bi bi-clock text-info me-2"></i>Thứ 2 – Thứ 7: <?= e($settings['work_start_time']) ?> – <?= e($settings['work_end_time']) ?></li>
                </ul>
            </div>
        </div>

        <div class="pt-3 d-flex flex-wrap justify-content-between align-items-center gap-2 small" style="color:#94A3B8;">
            <div>© <?= date('Y') ?> ClinicCare. Đồ án chuyên ngành Công nghệ Thông tin.</div>
            <div>Thiết kế theo phong cách Modern Healthcare UI</div>
        </div>
    </div>
</footer>
