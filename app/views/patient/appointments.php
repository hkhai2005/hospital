<section class="py-4 py-lg-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-3">
                <?php render_component('patient_portal_nav', ['portalActive' => 'appointments', 'patient' => $patient]); ?>
            </div>
            <div class="col-lg-9">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <div>
                        <h1 class="h4 fw-bold text-dark mb-1">Lịch khám của tôi</h1>
                        <p class="small text-muted mb-0">Theo dõi trạng thái lịch hẹn và chủ động quản lý kế hoạch thăm khám.</p>
                    </div>
                    <a href="<?= url('patient/booking.php') ?>" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Đặt lịch mới</a>
                </div>

                <!-- Filter Tabs -->
                <ul class="nav nav-pills gap-2 mb-4">
                    <li class="nav-item"><a class="nav-link <?= $tab === 'all' ? 'active' : 'bg-white border text-secondary' ?>" href="?tab=all">Tất cả (<?= $counts['all'] ?>)</a></li>
                    <li class="nav-item"><a class="nav-link <?= $tab === 'upcoming' ? 'active' : 'bg-white border text-secondary' ?>" href="?tab=upcoming">Sắp tới (<?= $counts['upcoming'] ?>)</a></li>
                    <li class="nav-item"><a class="nav-link <?= $tab === 'completed' ? 'active' : 'bg-white border text-secondary' ?>" href="?tab=completed">Đã hoàn thành (<?= $counts['completed'] ?>)</a></li>
                    <li class="nav-item"><a class="nav-link <?= $tab === 'cancelled' ? 'active' : 'bg-white border text-secondary' ?>" href="?tab=cancelled">Đã hủy (<?= $counts['cancelled'] ?>)</a></li>
                </ul>

                <?php if (empty($appointments)): ?>
                    <div class="cc-card">
                        <?php render_component('empty_state', [
                            'icon' => 'bi-calendar2-x',
                            'title' => 'Chưa có lịch khám trong mục này',
                            'actionUrl' => url('patient/booking.php'),
                            'actionLabel' => 'Đặt lịch khám ngay',
                        ]); ?>
                    </div>
                <?php else: ?>
                    <div class="d-grid gap-3">
                        <?php foreach ($appointments as $a): ?>
                            <div class="cc-card p-4">
                                <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
                                    <div>
                                        <div class="d-flex align-items-center gap-2 mb-2">
                                            <span class="cc-code"><?= e($a['appointment_code']) ?></span>
                                            <?= render_status_badge($a['status']) ?>
                                        </div>
                                        <h2 class="h6 fw-bold text-dark mb-1">BS. <?= e($a['doctor_name']) ?> – <span class="text-primary"><?= e($a['specialty_name']) ?></span></h2>
                                        <div class="small text-muted mb-2">
                                            <i class="bi bi-calendar3 me-1"></i><?= format_date($a['appointment_date']) ?>
                                            <span class="mx-2">•</span>
                                            <i class="bi bi-clock me-1"></i><?= format_time($a['start_time']) ?> - <?= format_time($a['end_time']) ?>
                                        </div>
                                        <div class="small text-secondary"><strong>Lý do khám:</strong> <?= e($a['reason']) ?></div>
                                    </div>
                                    <div class="d-flex gap-2">
                                        <a href="<?= url('patient/appointment_detail.php?id=' . $a['id']) ?>" class="btn btn-light btn-sm">Chi tiết</a>
                                        <?php if (in_array($a['status'], ['pending', 'confirmed'], true)): ?>
                                            <button type="button" class="btn btn-soft-danger btn-sm"
                                                data-confirm
                                                data-confirm-title="Hủy lịch khám"
                                                data-confirm-message="Bạn có chắc chắn muốn hủy lịch khám <?= e($a['appointment_code']) ?> vào ngày <?= format_date($a['appointment_date']) ?>? (Chỉ hỗ trợ hủy trước giờ khám tối thiểu 2 giờ)."
                                                data-confirm-variant="danger"
                                                data-confirm-btn="Xác nhận hủy"
                                                data-confirm-action="<?= url('patient/appointments.php') ?>"
                                                data-confirm-id="<?= (int)$a['id'] ?>"
                                                data-confirm-intent="cancel_appointment">
                                                Hủy lịch
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
