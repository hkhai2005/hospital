<section class="py-4 py-lg-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-3">
                <?php render_component('patient_portal_nav', ['portalActive' => 'appointments', 'patient' => $patient]); ?>
            </div>
            <div class="col-lg-9">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h1 class="h4 fw-bold text-dark mb-0">Chi tiết lịch khám <?= e($appointment['appointment_code']) ?></h1>
                    <a href="<?= url('patient/appointments.php') ?>" class="btn btn-light btn-sm"><i class="bi bi-arrow-left"></i> Quay lại</a>
                </div>

                <div class="cc-card mb-4">
                    <div class="cc-card-header">
                        <span class="fw-semibold text-dark">Thông tin lịch hẹn</span>
                        <?= render_status_badge($appointment['status']) ?>
                    </div>
                    <div class="cc-card-body">
                        <div class="row g-3 small">
                            <div class="col-sm-6"><span class="text-muted d-block">Bác sĩ phụ trách</span><strong class="fs-6">BS. <?= e($appointment['doctor_name']) ?></strong></div>
                            <div class="col-sm-6"><span class="text-muted d-block">Chuyên khoa</span><strong class="text-primary"><?= e($appointment['specialty_name']) ?></strong></div>
                            <div class="col-sm-6"><span class="text-muted d-block">Ngày khám</span><strong><?= format_date($appointment['appointment_date']) ?></strong></div>
                            <div class="col-sm-6"><span class="text-muted d-block">Khung giờ</span><strong class="text-primary"><?= format_time($appointment['start_time']) ?> – <?= format_time($appointment['end_time']) ?></strong></div>
                            <div class="col-12 border-top pt-3"><span class="text-muted d-block mb-1">Lý do khám</span><div><?= e($appointment['reason']) ?></div></div>
                            <?php if (!empty($appointment['cancel_reason'])): ?>
                                <div class="col-12"><div class="alert alert-danger py-2 mb-0"><strong>Lý do hủy:</strong> <?= e($appointment['cancel_reason']) ?></div></div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php if (in_array($appointment['status'], ['pending', 'confirmed'], true)): ?>
                        <div class="cc-card-footer d-flex justify-content-end">
                            <button type="button" class="btn btn-soft-danger btn-sm"
                                data-confirm
                                data-confirm-title="Hủy lịch khám"
                                data-confirm-message="Xác nhận hủy lịch khám <?= e($appointment['appointment_code']) ?>?"
                                data-confirm-variant="danger"
                                data-confirm-btn="Xác nhận hủy"
                                data-confirm-action="<?= url('patient/appointments.php') ?>"
                                data-confirm-id="<?= (int)$appointment['id'] ?>"
                                data-confirm-intent="cancel_appointment">
                                <i class="bi bi-x-circle"></i> Hủy lịch khám này
                            </button>
                        </div>
                    <?php endif; ?>
                </div>

                <?php if ($record): ?>
                    <div class="cc-card">
                        <div class="cc-card-header"><h2 class="cc-card-title"><i class="bi bi-file-earmark-medical text-primary"></i> Kết quả khám & Hồ sơ bệnh án</h2><span class="cc-code"><?= e($record['record_code']) ?></span></div>
                        <div class="cc-card-body small d-grid gap-2">
                            <div><strong>Triệu chứng:</strong> <?= e($record['symptoms']) ?></div>
                            <div><strong>Chẩn đoán:</strong> <span class="text-dark fw-semibold"><?= e($record['diagnosis']) ?></span></div>
                            <div><strong>Hướng điều trị:</strong> <?= e($record['treatment']) ?></div>
                            <div><strong>Ghi chú / Tái khám:</strong> <?= e($record['notes'] ?: '—') ?></div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
