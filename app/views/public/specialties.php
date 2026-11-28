<section class="py-5 bg-light border-bottom">
    <div class="container">
        <span class="cc-section-badge">Chuyên khoa khám bệnh</span>
        <h1 class="cc-section-title">Hệ thống chuyên khoa tại ClinicCare</h1>
        <p class="text-muted mb-0">Lựa chọn chuyên khoa phù hợp với nhu cầu sức khỏe của bạn để tìm bác sĩ và đặt lịch khám.</p>
    </div>
</section>
<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <?php foreach ($specialties as $sp): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="cc-specialty-card d-flex flex-column">
                        <div class="cc-specialty-icon"><i class="bi <?= e($sp['icon']) ?>"></i></div>
                        <h2 class="h5 fw-bold text-dark mb-2"><?= e($sp['specialty_name']) ?></h2>
                        <p class="small text-secondary flex-grow-1 mb-3"><?= e($sp['description']) ?></p>
                        <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                            <span class="small text-muted"><?= (int)$sp['doctor_count'] ?> bác sĩ phụ trách</span>
                            <a href="<?= url('public/doctors.php?specialty_id=' . $sp['id']) ?>" class="btn btn-soft-primary btn-sm">Xem bác sĩ</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
