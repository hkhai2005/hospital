<?php
render_component('page_header', [
    'title'       => 'Hồ sơ bệnh nhân: ' . $patient['full_name'],
    'subtitle'    => 'Mã bệnh nhân ' . $patient['patient_code'] . ' • Đăng ký ngày ' . format_date($patient['created_at']),
    'breadcrumbs' => [
        ['label' => 'Quản trị', 'url' => url('admin/dashboard.php')],
        ['label' => 'Bệnh nhân', 'url' => url('admin/patients/index.php')],
        ['label' => $patient['patient_code']],
    ],
    'actions'     => '<a href="' . url('admin/appointments/create.php?patient_id=' . $patient['id']) . '" class="btn btn-primary btn-sm"><i class="bi bi-calendar-plus"></i> Đặt lịch cho BN</a>'
        . '<a href="' . url('admin/patients/edit.php?id=' . $patient['id']) . '" class="btn btn-light btn-sm"><i class="bi bi-pencil"></i> Chỉnh sửa</a>',
]);
?>

<div class="row g-4">
    <!-- Left Personal Info -->
    <div class="col-lg-4">
        <div class="cc-card mb-3">
            <div class="cc-card-body text-center border-bottom">
                <?= render_avatar(null, $patient['full_name'], 'xl') ?>
                <h5 class="fw-bold text-dark mt-3 mb-1"><?= e($patient['full_name']) ?></h5>
                <div class="mb-2"><span class="cc-code"><?= e($patient['patient_code']) ?></span></div>
                <?= render_active_badge($patient['status']) ?>
            </div>
            <div class="cc-card-body">
                <dl class="row mb-0 small g-2">
                    <dt class="col-5 text-muted">Ngày sinh</dt>
                    <dd class="col-7 fw-medium text-end"><?= format_date($patient['date_of_birth']) ?></dd>
                    <dt class="col-5 text-muted">Giới tính</dt>
                    <dd class="col-7 fw-medium text-end"><?= format_gender($patient['gender']) ?></dd>
                    <dt class="col-5 text-muted">Số điện thoại</dt>
                    <dd class="col-7 fw-medium text-end"><?= e($patient['phone']) ?></dd>
                    <dt class="col-5 text-muted">Email</dt>
                    <dd class="col-7 fw-medium text-end text-break"><?= e($patient['email']) ?></dd>
                    <dt class="col-5 text-muted">Địa chỉ</dt>
                    <dd class="col-7 fw-medium text-end"><?= e($patient['address'] ?: 'Chưa cập nhật') ?></dd>
                </dl>
            </div>
        </div>

        <div class="cc-card">
            <div class="cc-card-header">
                <h3 class="cc-card-title"><i class="bi bi-journal-text text-primary"></i> Ghi chú liên quan</h3>
            </div>
            <div class="cc-card-body">
                <p class="small mb-0 text-secondary"><?= e($patient['notes'] ?: 'Chưa có ghi chú y tế đặc biệt.') ?></p>
            </div>
        </div>
    </div>

    <!-- Right Tabs: Upcoming / Completed / Medical Records -->
    <div class="col-lg-8">
        <div class="cc-card mb-4">
            <div class="cc-card-header">
                <h2 class="cc-card-title"><i class="bi bi-calendar-event text-primary"></i> Lịch khám sắp tới (<?= count($upcoming) ?>)</h2>
                <a href="<?= url('admin/appointments/by_patient.php?patient_id=' . $patient['id']) ?>" class="small fw-medium">Xem toàn bộ lịch khám</a>
            </div>
            <?php if (empty($upcoming)): ?>
                <div class="cc-card-body text-muted small">Bệnh nhân hiện không có lịch khám sắp tới.</div>
            <?php else: ?>
                <div class="cc-table-wrap">
                    <table class="cc-table">
                        <thead><tr><th>Mã lịch</th><th>Ngày giờ</th><th>Bác sĩ</th><th>Lý do</th><th>Trạng thái</th></tr></thead>
                        <tbody>
                            <?php foreach ($upcoming as $a): ?>
                                <tr>
                                    <td><a href="<?= url('admin/appointments/detail.php?id=' . $a['id']) ?>" class="cc-code"><?= e($a['appointment_code']) ?></a></td>
                                    <td><?= format_date($a['appointment_date']) ?><div class="small text-primary"><?= format_time($a['start_time']) ?> - <?= format_time($a['end_time']) ?></div></td>
                                    <td><?= e($a['doctor_name']) ?><div class="small text-muted"><?= e($a['specialty_name']) ?></div></td>
                                    <td class="small"><?= e($a['reason']) ?></td>
                                    <td><?= render_status_badge($a['status']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>

        <div class="cc-card mb-4">
            <div class="cc-card-header">
                <h2 class="cc-card-title"><i class="bi bi-check2-all text-success"></i> Lịch khám đã hoàn thành (<?= count($completed) ?>)</h2>
            </div>
            <?php if (empty($completed)): ?>
                <div class="cc-card-body text-muted small">Chưa có lượt khám hoàn thành.</div>
            <?php else: ?>
                <div class="cc-table-wrap">
                    <table class="cc-table">
                        <thead><tr><th>Mã lịch</th><th>Ngày khám</th><th>Bác sĩ</th><th>Lý do khám</th></tr></thead>
                        <tbody>
                            <?php foreach ($completed as $a): ?>
                                <tr>
                                    <td><a href="<?= url('admin/appointments/detail.php?id=' . $a['id']) ?>" class="cc-code"><?= e($a['appointment_code']) ?></a></td>
                                    <td><?= format_date($a['appointment_date']) ?> (<?= format_time($a['start_time']) ?>)</td>
                                    <td><?= e($a['doctor_name']) ?></td>
                                    <td class="small"><?= e($a['reason']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>

        <div class="cc-card">
            <div class="cc-card-header">
                <h2 class="cc-card-title"><i class="bi bi-file-earmark-medical text-primary"></i> Hồ sơ bệnh án (<?= count($records) ?>)</h2>
                <a href="<?= url('admin/medical_records/create.php?patient_id=' . $patient['id']) ?>" class="btn btn-soft-primary btn-sm"><i class="bi bi-plus-lg"></i> Lập hồ sơ</a>
            </div>
            <?php if (empty($records)): ?>
                <div class="cc-card-body text-muted small">Chưa có hồ sơ bệnh án nào được tạo cho bệnh nhân này.</div>
            <?php else: ?>
                <div class="list-group list-group-flush">
                    <?php foreach ($records as $rec): ?>
                        <div class="list-group-item px-4 py-3">
                            <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                                <div>
                                    <span class="cc-code me-2"><?= e($rec['record_code']) ?></span>
                                    <span class="fw-semibold"><?= e($rec['doctor_name']) ?></span>
                                    <span class="text-muted small">• <?= format_date($rec['examination_date']) ?></span>
                                </div>
                                <a href="<?= url('admin/medical_records/detail.php?id=' . $rec['id']) ?>" class="btn btn-light btn-sm">Xem chi tiết</a>
                            </div>
                            <div class="small"><strong>Chẩn đoán:</strong> <?= e($rec['diagnosis']) ?></div>
                            <div class="small text-muted"><strong>Hướng điều trị:</strong> <?= e($rec['treatment']) ?></div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
