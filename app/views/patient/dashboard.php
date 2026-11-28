<section class="py-4 py-lg-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-3">
                <?php render_component('patient_portal_nav', ['portalActive' => 'dashboard', 'patient' => $patient]); ?>
            </div>
            <div class="col-lg-9">
                <!-- Welcome Banner -->
                <div class="cc-card p-4 mb-4" style="background:linear-gradient(135deg,#EFF6FF 0%,#FFFFFF 75%);border-color:#BFDBFE;">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                        <div>
                            <div class="small text-primary fw-semibold mb-1">Cổng chăm sóc sức khỏe bệnh nhân</div>
                            <h1 class="h4 fw-bold text-dark mb-1">Xin chào, <?= e($patient['full_name']) ?>!</h1>
                            <p class="small text-secondary mb-0">Mã bệnh nhân: <strong><?= e($patient['patient_code']) ?></strong> • Quản lý lịch hẹn và theo dõi kết quả khám bệnh cá nhân.</p>
                        </div>
                        <a href="<?= url('patient/booking.php') ?>" class="btn btn-primary">
                            <i class="bi bi-calendar-plus"></i> Đặt lịch khám mới
                        </a>
                    </div>
                </div>

                <!-- Summary Stats -->
                <div class="row g-3 mb-4">
                    <div class="col-4">
                        <div class="cc-card p-3">
                            <div class="small text-muted">Lịch sắp tới</div>
                            <div class="fs-3 fw-bold text-primary"><?= count($upcoming) ?></div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="cc-card p-3">
                            <div class="small text-muted">Đã hoàn thành</div>
                            <div class="fs-3 fw-bold text-success"><?= count($completed) ?></div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="cc-card p-3">
                            <div class="small text-muted">Hồ sơ bệnh án</div>
                            <div class="fs-3 fw-bold text-dark"><?= count($myRecords) ?></div>
                        </div>
                    </div>
                </div>

                <!-- Upcoming Appointments -->
                <div class="cc-card mb-4">
                    <div class="cc-card-header">
                        <h2 class="cc-card-title"><i class="bi bi-calendar2-event text-primary"></i> Lịch khám sắp tới</h2>
                        <a href="<?= url('patient/appointments.php') ?>" class="small fw-medium">Xem tất cả</a>
                    </div>
                    <?php if (empty($upcoming)): ?>
                        <?php render_component('empty_state', [
                            'icon' => 'bi-calendar-plus',
                            'title' => 'Bạn chưa có lịch khám sắp tới',
                            'message' => 'Đặt lịch ngay để chọn bác sĩ và khung giờ thuận tiện.',
                            'actionUrl' => url('patient/booking.php'),
                            'actionLabel' => 'Đặt lịch khám',
                        ]); ?>
                    <?php else: ?>
                        <div class="list-group list-group-flush">
                            <?php foreach ($upcoming as $a): ?>
                                <div class="list-group-item px-4 py-3">
                                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                                        <div>
                                            <div class="d-flex align-items-center gap-2 mb-1">
                                                <span class="cc-code"><?= e($a['appointment_code']) ?></span>
                                                <?= render_status_badge($a['status']) ?>
                                            </div>
                                            <div class="fw-semibold text-dark">BS. <?= e($a['doctor_name']) ?> • <span class="text-primary"><?= e($a['specialty_name']) ?></span></div>
                                            <div class="small text-muted">
                                                <i class="bi bi-calendar3 me-1"></i><?= format_date($a['appointment_date']) ?>
                                                <span class="mx-2">•</span>
                                                <i class="bi bi-clock me-1"></i><?= format_time($a['start_time']) ?> - <?= format_time($a['end_time']) ?>
                                            </div>
                                        </div>
                                        <a href="<?= url('patient/appointment_detail.php?id=' . $a['id']) ?>" class="btn btn-light btn-sm">Xem chi tiết</a>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Recent Medical Records -->
                <div class="cc-card">
                    <div class="cc-card-header">
                        <h2 class="cc-card-title"><i class="bi bi-journal-medical text-primary"></i> Kết quả khám gần đây</h2>
                        <a href="<?= url('patient/medical_history.php') ?>" class="small fw-medium">Lịch sử khám</a>
                    </div>
                    <div class="list-group list-group-flush">
                        <?php foreach ($myRecords as $r): ?>
                            <div class="list-group-item px-4 py-3">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span class="fw-semibold text-dark"><?= e($r['specialty_name']) ?> – <?= e($r['doctor_name']) ?></span>
                                    <span class="small text-muted"><?= format_date($r['examination_date']) ?></span>
                                </div>
                                <div class="small text-secondary"><strong>Chẩn đoán:</strong> <?= e($r['diagnosis']) ?></div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
