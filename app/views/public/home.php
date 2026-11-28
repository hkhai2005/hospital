<!-- Hero Section -->
<section class="cc-hero">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <div class="cc-hero-pill">
                    <i class="bi bi-shield-check"></i> Chăm sóc sức khỏe chủ động & Hiện đại
                </div>
                <h1 class="cc-hero-title">
                    Đặt lịch khám nhanh chóng cùng đội ngũ <span>bác sĩ chuyên khoa</span> tận tâm
                </h1>
                <p class="text-secondary fs-6 mb-4">
                    ClinicCare giúp bạn chủ động chọn chuyên khoa, chọn bác sĩ phù hợp và khung giờ khám còn trống chỉ trong 1 phút — không còn phải chờ đợi lâu tại quầy lễ tân.
                </p>
                <div class="d-flex flex-wrap gap-3 mb-4">
                    <a href="<?= url('patient/booking.php') ?>" class="btn btn-primary btn-lg">
                        <i class="bi bi-calendar2-plus"></i> Đặt lịch khám ngay
                    </a>
                    <a href="<?= url('public/doctors.php') ?>" class="btn btn-outline-primary btn-lg">
                        <i class="bi bi-search"></i> Tìm bác sĩ
                    </a>
                </div>
                <div class="row g-3 pt-2">
                    <div class="col-4">
                        <div class="fw-bold fs-4 text-primary">8+</div>
                        <div class="small text-muted">Chuyên khoa</div>
                    </div>
                    <div class="col-4">
                        <div class="fw-bold fs-4 text-primary">10+</div>
                        <div class="small text-muted">Bác sĩ chuyên môn</div>
                    </div>
                    <div class="col-4">
                        <div class="fw-bold fs-4 text-primary">100%</div>
                        <div class="small text-muted">Kiểm soát trùng giờ</div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="cc-hero-image-wrap">
                    <img src="<?= asset('images/hero-clinic.jpg') ?>" alt="Phòng khám ClinicCare" class="cc-hero-image">
                    <div class="cc-hero-float-card">
                        <span class="cc-stat-icon cc-icon-teal"><i class="bi bi-clock-history"></i></span>
                        <div>
                            <div class="fw-bold text-dark small">Giờ làm việc phòng khám</div>
                            <div class="small text-muted">Thứ 2 – Thứ 7: <?= e($settings['work_start_time']) ?> – <?= e($settings['work_end_time']) ?></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- About Section -->
<section class="cc-section">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <img src="<?= asset('images/about-clinic.svg') ?>" alt="Giới thiệu ClinicCare" class="img-fluid rounded-4 border shadow-sm">
            </div>
            <div class="col-lg-6">
                <span class="cc-section-badge">Về ClinicCare</span>
                <h2 class="cc-section-title">Phòng khám số hóa – Tận tâm trên từng lượt khám</h2>
                <p class="text-secondary mb-4">
                    Chúng tôi xây dựng mô hình phòng khám đa khoa hiện đại, kết hợp giữa chuyên môn vững vàng của đội ngũ bác sĩ và hệ thống quản lý lịch khám – hồ sơ bệnh án minh bạch, thuận tiện.
                </p>
                <div class="row g-3 mb-4">
                    <div class="col-sm-6">
                        <div class="d-flex gap-3">
                            <span class="cc-stat-icon cc-icon-primary"><i class="bi bi-calendar2-check"></i></span>
                            <div>
                                <div class="fw-semibold text-dark">Đặt lịch theo giờ thực</div>
                                <div class="small text-muted">Hiển thị chính xác khung giờ còn trống của từng bác sĩ.</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="d-flex gap-3">
                            <span class="cc-stat-icon cc-icon-teal"><i class="bi bi-file-earmark-medical"></i></span>
                            <div>
                                <div class="fw-semibold text-dark">Theo dõi lịch sử khám</div>
                                <div class="small text-muted">Tra cứu lại kết quả khám và hướng dẫn điều trị dễ dàng.</div>
                            </div>
                        </div>
                    </div>
                </div>
                <a href="<?= url('public/guide.php') ?>" class="btn btn-light">Xem hướng dẫn đặt khám <i class="bi bi-arrow-right"></i></a>
            </div>
        </div>
    </div>
</section>

<!-- Specialties Section -->
<section class="cc-section cc-section-subtle">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
            <div>
                <span class="cc-section-badge">Chuyên khoa</span>
                <h2 class="cc-section-title mb-0">Các chuyên khoa khám chữa bệnh</h2>
            </div>
            <a href="<?= url('public/specialties.php') ?>" class="btn btn-outline-primary btn-sm">Xem tất cả chuyên khoa <i class="bi bi-arrow-right"></i></a>
        </div>

        <div class="row g-3">
            <?php foreach ($specialties as $sp): ?>
                <div class="col-sm-6 col-lg-3">
                    <div class="cc-specialty-card d-flex flex-column">
                        <div class="cc-specialty-icon"><i class="bi <?= e($sp['icon']) ?>"></i></div>
                        <h3 class="h6 fw-bold text-dark mb-2"><?= e($sp['specialty_name']) ?></h3>
                        <p class="small text-muted flex-grow-1 mb-3"><?= e($sp['description']) ?></p>
                        <div class="d-flex justify-content-between align-items-center pt-2 border-top small">
                            <span class="text-muted"><?= (int)$sp['doctor_count'] ?> bác sĩ</span>
                            <a href="<?= url('public/doctors.php?specialty_id=' . $sp['id']) ?>" class="fw-semibold">Tìm bác sĩ <i class="bi bi-chevron-right"></i></a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Featured Doctors -->
<section class="cc-section">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
            <div>
                <span class="cc-section-badge">Đội ngũ chuyên môn</span>
                <h2 class="cc-section-title mb-0">Bác sĩ nổi bật tại ClinicCare</h2>
            </div>
            <a href="<?= url('public/doctors.php') ?>" class="btn btn-outline-primary btn-sm">Xem toàn bộ đội ngũ <i class="bi bi-arrow-right"></i></a>
        </div>

        <div class="row g-4">
            <?php foreach ($featuredDoctors as $d): ?>
                <div class="col-sm-6 col-lg-3">
                    <div class="cc-doctor-card">
                        <div class="cc-doctor-photo-box">
                            <img src="<?= url($d['avatar']) ?>" alt="<?= e($d['full_name']) ?>" class="cc-doctor-photo">
                        </div>
                        <div class="p-3 d-flex flex-column flex-grow-1">
                            <div class="mb-1"><span class="cc-badge cc-badge-primary"><?= e($d['specialty_name']) ?></span></div>
                            <h3 class="h6 fw-bold text-dark mt-1 mb-1"><?= e($d['degree']) ?> <?= e($d['full_name']) ?></h3>
                            <div class="small text-muted mb-3"><i class="bi bi-award me-1 text-primary"></i><?= (int)$d['experience_years'] ?> năm kinh nghiệm</div>
                            <div class="mt-auto d-grid gap-2">
                                <a href="<?= url('patient/booking.php?doctor_id=' . $d['id']) ?>" class="btn btn-primary btn-sm">Đặt lịch khám</a>
                                <a href="<?= url('public/doctor_detail.php?id=' . $d['id']) ?>" class="btn btn-light btn-sm">Xem chi tiết</a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- 4-Step Booking Process -->
<section class="cc-section cc-section-subtle">
    <div class="container">
        <div class="text-center mb-5">
            <span class="cc-section-badge">Quy trình đơn giản</span>
            <h2 class="cc-section-title">Đặt lịch khám dễ dàng chỉ với 4 bước</h2>
            <p class="text-muted mx-auto" style="max-width:560px;">Tối ưu thời gian cho người bệnh từ khâu đăng ký đến lúc vào phòng khám.</p>
        </div>

        <div class="row g-4">
            <?php
            $steps = [
                ['01', 'Chọn chuyên khoa & bác sĩ', 'Tra cứu thông tin trình độ, kinh nghiệm và lịch làm việc của bác sĩ phù hợp.'],
                ['02', 'Chọn ngày & giờ trống', 'Xem trực tiếp các khung giờ còn trống để chọn thời điểm thuận tiện nhất.'],
                ['03', 'Xác nhận thông tin khám', 'Nhập lý do khám hoặc triệu chứng chính và gửi yêu cầu đặt lịch.'],
                ['04', 'Đến khám đúng giờ hẹn', 'Nhận xác nhận từ phòng khám và theo dõi kết quả khám ngay trên tài khoản.'],
            ];
            foreach ($steps as [$num, $stTitle, $stDesc]): ?>
                <div class="col-sm-6 col-lg-3">
                    <div class="cc-card p-4 h-100">
                        <div class="cc-step-num"><?= $num ?></div>
                        <h3 class="h6 fw-bold text-dark mb-2"><?= $stTitle ?></h3>
                        <p class="small text-muted mb-0"><?= $stDesc ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Services & Contact CTA -->
<section class="cc-section">
    <div class="container">
        <div class="cc-card p-4 p-lg-5" style="background:linear-gradient(135deg,#F0F7FF 0%,#FFFFFF 65%,#ECFDF5 100%);border-color:#BFDBFE;">
            <div class="row align-items-center g-4">
                <div class="col-lg-8">
                    <span class="cc-section-badge">Hỗ trợ bệnh nhân</span>
                    <h2 class="cc-section-title">Cần tư vấn hoặc đặt lịch khám trong tuần này?</h2>
                    <p class="text-secondary mb-0">
                        Đội ngũ lễ tân và bác sĩ của <?= e($settings['clinic_name']) ?> luôn sẵn sàng hỗ trợ qua hotline <strong><?= e($settings['clinic_phone']) ?></strong> hoặc đặt lịch trực tuyến 24/7.
                    </p>
                </div>
                <div class="col-lg-4 d-flex flex-wrap justify-content-lg-end gap-2">
                    <a href="<?= url('patient/booking.php') ?>" class="btn btn-primary btn-lg"><i class="bi bi-calendar2-plus"></i> Đặt lịch ngay</a>
                    <a href="<?= url('public/contact.php') ?>" class="btn btn-light btn-lg">Liên hệ</a>
                </div>
            </div>
        </div>
    </div>
</section>
