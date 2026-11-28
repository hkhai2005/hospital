<?php
render_component('page_header', [
    'title'       => 'Chi tiết lịch khám ' . $appointment['appointment_code'],
    'subtitle'    => 'Ngày đặt: ' . format_datetime($appointment['created_at']),
    'breadcrumbs' => [
        ['label' => 'Quản trị', 'url' => url('admin/dashboard.php')],
        ['label' => 'Lịch khám', 'url' => url('admin/appointments/index.php')],
        ['label' => $appointment['appointment_code']],
    ],
    'actions'     => '<a href="' . url('admin/appointments/edit.php?id=' . $appointment['id']) . '" class="btn btn-primary btn-sm"><i class="bi bi-pencil"></i> Chỉnh sửa / Đổi trạng thái</a>'
        . '<a href="' . url('admin/appointments/index.php') . '" class="btn btn-light btn-sm"><i class="bi bi-arrow-left"></i> Danh sách</a>',
]);
?>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="cc-card mb-4">
            <div class="cc-card-header">
                <h2 class="cc-card-title"><i class="bi bi-info-circle text-primary"></i> Thông tin lịch hẹn</h2>
                <?= render_status_badge($appointment['status']) ?>
            </div>
            <div class="cc-card-body">
                <div class="row g-3 small">
                    <div class="col-sm-6">
                        <div class="text-muted">Bệnh nhân</div>
                        <div class="fw-semibold fs-6"><a href="<?= url('admin/patients/detail.php?id=' . $appointment['patient_id']) ?>"><?= e($appointment['patient_name']) ?></a></div>
                        <div class="text-muted"><?= e($appointment['patient_code']) ?> • <?= e($appointment['patient_phone']) ?></div>
                    </div>
                    <div class="col-sm-6">
                        <div class="text-muted">Bác sĩ & Chuyên khoa</div>
                        <div class="fw-semibold fs-6"><a href="<?= url('admin/doctors/detail.php?id=' . $appointment['doctor_id']) ?>"><?= e($appointment['doctor_name']) ?></a></div>
                        <div class="text-muted"><?= e($appointment['specialty_name']) ?></div>
                    </div>
                    <div class="col-sm-6">
                        <div class="text-muted">Ngày khám</div>
                        <div class="fw-semibold"><?= format_date($appointment['appointment_date']) ?></div>
                    </div>
                    <div class="col-sm-6">
                        <div class="text-muted">Khung giờ</div>
                        <div class="fw-semibold text-primary"><?= format_time($appointment['start_time']) ?> – <?= format_time($appointment['end_time']) ?></div>
                    </div>
                    <div class="col-12 border-top pt-3">
                        <div class="text-muted mb-1">Lý do khám</div>
                        <div class="fw-medium"><?= e($appointment['reason']) ?></div>
                    </div>
                    <?php if (!empty($appointment['note'])): ?>
                        <div class="col-12">
                            <div class="text-muted mb-1">Ghi chú phòng khám</div>
                            <div><?= e($appointment['note']) ?></div>
                        </div>
                    <?php endif; ?>
                    <?php if (!empty($appointment['cancel_reason'])): ?>
                        <div class="col-12">
                            <div class="alert alert-danger py-2 mb-0 small"><strong>Lý do hủy:</strong> <?= e($appointment['cancel_reason']) ?></div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="cc-card">
            <div class="cc-card-header">
                <h2 class="cc-card-title"><i class="bi bi-file-earmark-medical text-primary"></i> Hồ sơ bệnh án liên kết</h2>
                <?php if (!$record && in_array($appointment['status'], ['confirmed', 'in_progress', 'completed'], true)): ?>
                    <a href="<?= url('admin/medical_records/create.php?appointment_id=' . $appointment['id']) ?>" class="btn btn-soft-primary btn-sm"><i class="bi bi-plus-lg"></i> Tạo hồ sơ bệnh án</a>
                <?php endif; ?>
            </div>
            <div class="cc-card-body">
                <?php if ($record): ?>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="cc-code"><?= e($record['record_code']) ?></span>
                        <a href="<?= url('admin/medical_records/detail.php?id=' . $record['id']) ?>" class="btn btn-light btn-sm">Xem đầy đủ</a>
                    </div>
                    <div class="small mb-1"><strong>Triệu chứng:</strong> <?= e($record['symptoms']) ?></div>
                    <div class="small mb-1"><strong>Chẩn đoán:</strong> <?= e($record['diagnosis']) ?></div>
                    <div class="small text-muted"><strong>Hướng điều trị:</strong> <?= e($record['treatment']) ?></div>
                <?php else: ?>
                    <div class="small text-muted">Chưa có hồ sơ bệnh án nào gắn với lịch khám này.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="cc-card">
            <div class="cc-card-header"><h2 class="cc-card-title"><i class="bi bi-lightning text-primary"></i> Xử lý nhanh</h2></div>
            <div class="cc-card-body d-grid gap-2">
                <?php if ($appointment['status'] === 'pending'): ?>
                    <button type="button" class="btn btn-success" data-confirm data-confirm-title="Xác nhận lịch khám" data-confirm-message="Xác nhận lịch hẹn này?" data-confirm-variant="success" data-confirm-btn="Xác nhận" data-confirm-action="<?= url('admin/appointments/index.php') ?>" data-confirm-id="<?= (int)$appointment['id'] ?>" data-confirm-intent="confirm">
                        <i class="bi bi-check2-circle"></i> Xác nhận lịch khám
                    </button>
                <?php endif; ?>
                <a href="<?= url('admin/appointments/edit.php?id=' . $appointment['id']) ?>" class="btn btn-outline-primary"><i class="bi bi-pencil"></i> Cập nhật trạng thái / Giờ khám</a>
                <?php if (in_array($appointment['status'], ['pending', 'confirmed'], true)): ?>
                    <button type="button" class="btn btn-soft-danger" data-confirm data-confirm-title="Hủy lịch khám" data-confirm-message="Bạn chắc chắn muốn hủy lịch khám này?" data-confirm-variant="danger" data-confirm-btn="Hủy lịch" data-confirm-action="<?= url('admin/appointments/index.php') ?>" data-confirm-id="<?= (int)$appointment['id'] ?>" data-confirm-intent="cancel">
                        <i class="bi bi-x-circle"></i> Hủy lịch khám
                    </button>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
