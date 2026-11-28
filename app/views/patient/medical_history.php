<section class="py-4 py-lg-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-3">
                <?php render_component('patient_portal_nav', ['portalActive' => 'history', 'patient' => $patient]); ?>
            </div>
            <div class="col-lg-9">
                <div class="mb-4">
                    <h1 class="h4 fw-bold text-dark mb-1">Lịch sử khám & Hồ sơ bệnh án cá nhân</h1>
                    <p class="small text-muted mb-0">Chỉ hiển thị dữ liệu khám bệnh thuộc tài khoản của bạn. Bệnh nhân chỉ có quyền xem, không chỉnh sửa bệnh án.</p>
                </div>

                <div class="cc-card">
                    <div class="cc-table-wrap">
                        <table class="cc-table">
                            <thead>
                                <tr>
                                    <th>Ngày khám</th>
                                    <th>Bác sĩ / Chuyên khoa</th>
                                    <th>Lý do khám</th>
                                    <th>Trạng thái</th>
                                    <th class="text-end">Kết quả khám</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($appointments as $a): ?>
                                    <?php $rec = $recordByAppt[(int)$a['id']] ?? null; ?>
                                    <tr>
                                        <td class="text-nowrap">
                                            <div class="fw-semibold"><?= format_date($a['appointment_date']) ?></div>
                                            <div class="small text-muted"><?= format_time($a['start_time']) ?></div>
                                        </td>
                                        <td>
                                            <div class="fw-medium">BS. <?= e($a['doctor_name']) ?></div>
                                            <div class="small text-muted"><?= e($a['specialty_name']) ?></div>
                                        </td>
                                        <td class="small text-secondary"><?= e($a['reason']) ?></td>
                                        <td><?= render_status_badge($a['status']) ?></td>
                                        <td class="text-end">
                                            <?php if ($rec): ?>
                                                <button type="button" class="btn btn-soft-primary btn-sm" data-bs-toggle="modal" data-bs-target="#recordModal<?= (int)$rec['id'] ?>">
                                                    <i class="bi bi-file-earmark-medical"></i> Xem kết quả
                                                </button>
                                            <?php else: ?>
                                                <span class="small text-muted">Chưa có hồ sơ</span>
                                            <?php endif; ?>
                                        </td>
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

<!-- Modals for Medical Record Results -->
<?php foreach ($recordByAppt as $rec): ?>
    <div class="modal fade" id="recordModal<?= (int)$rec['id'] ?>" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <div>
                        <h5 class="modal-title fw-bold">Kết quả khám – <?= e($rec['record_code']) ?></h5>
                        <div class="small text-muted">Ngày khám: <?= format_date($rec['examination_date']) ?> • <?= e($rec['doctor_name']) ?></div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body d-grid gap-3 small">
                    <div class="p-3 rounded-3 bg-light border"><strong>Triệu chứng:</strong><div class="mt-1"><?= e($rec['symptoms']) ?></div></div>
                    <div class="p-3 rounded-3 border" style="background:#F8FBFF;border-color:#BFDBFE !important;"><strong>Chẩn đoán:</strong><div class="mt-1 fw-semibold text-dark"><?= e($rec['diagnosis']) ?></div></div>
                    <div class="p-3 rounded-3 bg-light border"><strong>Hướng điều trị:</strong><div class="mt-1"><?= e($rec['treatment']) ?></div></div>
                    <div class="p-3 rounded-3 bg-light border"><strong>Ghi chú / Tái khám:</strong><div class="mt-1"><?= e($rec['notes'] ?: '—') ?></div></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Đóng</button>
                </div>
            </div>
        </div>
    </div>
<?php endforeach; ?>
