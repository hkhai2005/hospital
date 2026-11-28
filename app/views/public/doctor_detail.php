<section class="py-5 bg-light">
    <div class="container">
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb cc-breadcrumb">
                <li class="breadcrumb-item"><a href="<?= url('') ?>">Trang chủ</a></li>
                <li class="breadcrumb-item"><a href="<?= url('public/doctors.php') ?>">Đội ngũ bác sĩ</a></li>
                <li class="breadcrumb-item active"><?= e($doctor['full_name']) ?></li>
            </ol>
        </nav>

        <div class="row g-4">
            <div class="col-lg-4">
                <div class="cc-card text-center p-4">
                    <img src="<?= url($doctor['avatar']) ?>" alt="<?= e($doctor['full_name']) ?>" class="cc-doctor-photo mx-auto mb-3" style="width:132px;height:132px;">
                    <div class="mb-2"><span class="cc-badge cc-badge-primary"><?= e($doctor['specialty_name']) ?></span></div>
                    <h1 class="h4 fw-bold text-dark mb-1"><?= e($doctor['degree']) ?> <?= e($doctor['full_name']) ?></h1>
                    <p class="small text-muted mb-3">Mã bác sĩ: <?= e($doctor['doctor_code']) ?> • <?= (int)$doctor['experience_years'] ?> năm kinh nghiệm</p>
                    <a href="<?= url('patient/booking.php?doctor_id=' . $doctor['id']) ?>" class="btn btn-primary w-100 btn-lg mb-2">
                        <i class="bi bi-calendar2-plus"></i> Đặt lịch khám với bác sĩ
                    </a>
                    <a href="<?= url('public/doctors.php') ?>" class="btn btn-light w-100">Xem bác sĩ khác</a>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="cc-card mb-4">
                    <div class="cc-card-header"><h2 class="cc-card-title"><i class="bi bi-person-badge text-primary"></i> Giới thiệu & Kinh nghiệm chuyên môn</h2></div>
                    <div class="cc-card-body">
                        <p class="text-secondary mb-3"><?= e($doctor['description']) ?></p>
                        <div class="row g-3 small">
                            <div class="col-sm-6"><div class="p-3 rounded-3 bg-light border"><span class="text-muted d-block">Chuyên khoa</span><strong><?= e($doctor['specialty_name']) ?></strong></div></div>
                            <div class="col-sm-6"><div class="p-3 rounded-3 bg-light border"><span class="text-muted d-block">Trình độ chuyên môn</span><strong><?= e($doctor['degree']) ?></strong></div></div>
                            <div class="col-sm-6"><div class="p-3 rounded-3 bg-light border"><span class="text-muted d-block">Kinh nghiệm công tác</span><strong><?= (int)$doctor['experience_years'] ?> năm</strong></div></div>
                            <div class="col-sm-6"><div class="p-3 rounded-3 bg-light border"><span class="text-muted d-block">Trạng thái tiếp nhận</span><?= render_active_badge($doctor['status']) ?></div></div>
                        </div>
                    </div>
                </div>

                <div class="cc-card">
                    <div class="cc-card-header"><h2 class="cc-card-title"><i class="bi bi-clock text-primary"></i> Lịch làm việc trong tuần</h2></div>
                    <div class="cc-table-wrap">
                        <table class="cc-table">
                            <thead><tr><th>Thứ</th><th>Khung giờ làm việc</th><th>Thời lượng mỗi lượt</th></tr></thead>
                            <tbody>
                                <?php foreach ($schedules as $sc): ?>
                                    <tr>
                                        <td class="fw-semibold"><?= format_weekday((int)$sc['weekday']) ?></td>
                                        <td><?= format_time($sc['start_time']) ?> – <?= format_time($sc['end_time']) ?></td>
                                        <td><?= (int)$sc['slot_duration'] ?> phút / lượt</td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
