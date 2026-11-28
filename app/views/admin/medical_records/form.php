<?php
$isEdit = ($mode ?? 'create') === 'edit';
render_component('page_header', [
    'title'       => $isEdit ? 'Chỉnh sửa hồ sơ bệnh án ' . $record['record_code'] : 'Tạo hồ sơ bệnh án mới',
    'subtitle'    => 'Chỉ cho phép gắn hồ sơ bệnh án với lịch khám hợp lệ (Đã xác nhận / Đang khám / Hoàn thành).',
    'breadcrumbs' => [
        ['label' => 'Quản trị', 'url' => url('admin/dashboard.php')],
        ['label' => 'Hồ sơ bệnh án', 'url' => url('admin/medical_records/index.php')],
        ['label' => $isEdit ? 'Chỉnh sửa' : 'Tạo mới'],
    ],
    'actions'     => '<a href="' . url('admin/medical_records/index.php') . '" class="btn btn-light btn-sm"><i class="bi bi-arrow-left"></i> Quay lại</a>',
]);
?>

<form method="POST" class="row g-4">
    <?= csrf_field() ?>
    <div class="col-lg-8">
        <div class="cc-card">
            <div class="cc-card-header"><h2 class="cc-card-title"><i class="bi bi-clipboard2-pulse text-primary"></i> Nội dung khám bệnh</h2></div>
            <div class="cc-card-body d-grid gap-3">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Mã hồ sơ</label>
                        <input type="text" class="form-control bg-light" value="<?= e($record['record_code']) ?>" readonly>
                    </div>
                    <div class="col-md-8">
                        <label class="form-label">Lịch khám liên kết <span class="text-danger">*</span></label>
                        <select name="appointment_id" class="form-select" <?= $isEdit ? 'disabled' : 'required' ?>>
                            <option value="">-- Chọn lịch khám hợp lệ --</option>
                            <?php foreach ($eligibleAppointments as $a): ?>
                                <option value="<?= (int)$a['id'] ?>" <?= (int)$record['appointment_id'] === (int)$a['id'] ? 'selected' : '' ?>>
                                    <?= e($a['appointment_code'] . ' • ' . $a['patient_name'] . ' • BS. ' . $a['doctor_name'] . ' (' . format_date($a['appointment_date']) . ')') ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="form-label">Lý do khám</label>
                    <input type="text" name="reason" class="form-control" value="<?= e($record['reason'] ?? '') ?>" placeholder="Lý do bệnh nhân đến khám...">
                </div>
                <div>
                    <label class="form-label">Triệu chứng ghi nhận <span class="text-danger">*</span></label>
                    <textarea name="symptoms" rows="3" class="form-control" required placeholder="Ghi nhận triệu chứng lâm sàng..."><?= e($record['symptoms']) ?></textarea>
                </div>
                <div>
                    <label class="form-label">Chẩn đoán <span class="text-danger">*</span></label>
                    <textarea name="diagnosis" rows="3" class="form-control" required placeholder="Kết luận chẩn đoán..."><?= e($record['diagnosis']) ?></textarea>
                </div>
                <div>
                    <label class="form-label">Hướng điều trị & Khuyến nghị <span class="text-danger">*</span></label>
                    <textarea name="treatment" rows="3" class="form-control" required placeholder="Phác đồ theo dõi, chăm sóc..."><?= e($record['treatment']) ?></textarea>
                </div>
                <div>
                    <label class="form-label">Ghi chú / Hẹn tái khám</label>
                    <textarea name="notes" rows="2" class="form-control" placeholder="Lưu ý tái khám..."><?= e($record['notes'] ?? '') ?></textarea>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="cc-card mb-3">
            <div class="cc-card-body">
                <div class="mb-3">
                    <label class="form-label">Ngày khám</label>
                    <input type="date" name="examination_date" class="form-control" value="<?= e($record['examination_date']) ?>" required>
                </div>
                <div class="alert alert-light border small text-muted mb-0">
                    <i class="bi bi-info-circle text-primary me-1"></i> Dữ liệu bệnh án chỉ mang tính chất mô phỏng phục vụ đồ án học tập.
                </div>
            </div>
        </div>
        <div class="cc-card">
            <div class="cc-card-body d-grid gap-2">
                <button type="submit" class="btn btn-primary"><i class="bi bi-check2-circle"></i> <?= $isEdit ? 'Lưu thay đổi' : 'Lưu hồ sơ bệnh án' ?></button>
                <a href="<?= url('admin/medical_records/index.php') ?>" class="btn btn-light">Hủy bỏ</a>
            </div>
        </div>
    </div>
</form>
