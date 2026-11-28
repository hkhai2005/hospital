<?php
$isEdit = ($mode ?? 'create') === 'edit';
render_component('page_header', [
    'title'       => $isEdit ? 'Chỉnh sửa lịch khám ' . ($appointment['appointment_code'] ?? '') : 'Tạo lịch khám mới',
    'subtitle'    => 'Hệ thống tự động kiểm tra trùng lịch bác sĩ, giờ làm việc và trạng thái hoạt động ở tầng backend.',
    'breadcrumbs' => [
        ['label' => 'Quản trị', 'url' => url('admin/dashboard.php')],
        ['label' => 'Lịch khám', 'url' => url('admin/appointments/index.php')],
        ['label' => $isEdit ? 'Chỉnh sửa' : 'Tạo mới'],
    ],
    'actions'     => '<a href="' . url('admin/appointments/index.php') . '" class="btn btn-light btn-sm"><i class="bi bi-arrow-left"></i> Quay lại</a>',
]);
?>

<form method="POST" class="row g-4">
    <?= csrf_field() ?>
    <div class="col-lg-8">
        <div class="cc-card">
            <div class="cc-card-header"><h2 class="cc-card-title"><i class="bi bi-calendar2-plus text-primary"></i> Thông tin lịch hẹn</h2></div>
            <div class="cc-card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Bệnh nhân <span class="text-danger">*</span></label>
                        <select name="patient_id" class="form-select" required>
                            <option value="">-- Chọn bệnh nhân --</option>
                            <?php foreach ($patients as $p): ?>
                                <option value="<?= (int)$p['id'] ?>" <?= (int)$appointment['patient_id'] === (int)$p['id'] ? 'selected' : '' ?> <?= $p['status'] !== 'active' ? 'disabled' : '' ?>>
                                    <?= e($p['patient_code'] . ' - ' . $p['full_name'] . ' (' . $p['phone'] . ')') ?><?= $p['status'] !== 'active' ? ' [Đã khóa]' : '' ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Bác sĩ phụ trách <span class="text-danger">*</span></label>
                        <select name="doctor_id" class="form-select" required>
                            <?php foreach ($doctors as $d): ?>
                                <option value="<?= (int)$d['id'] ?>" <?= (int)$appointment['doctor_id'] === (int)$d['id'] ? 'selected' : '' ?> <?= $d['status'] !== 'active' ? 'disabled' : '' ?>>
                                    <?= e($d['doctor_code'] . ' - ' . $d['degree'] . ' ' . $d['full_name'] . ' (' . $d['specialty_name'] . ')') ?><?= $d['status'] !== 'active' ? ' [Ngừng HĐ]' : '' ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Ngày khám <span class="text-danger">*</span></label>
                        <input type="date" name="appointment_date" class="form-control" required min="<?= $isEdit ? '' : date('Y-m-d') ?>" value="<?= e($appointment['appointment_date']) ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Giờ bắt đầu <span class="text-danger">*</span></label>
                        <input type="time" name="start_time" class="form-control" required value="<?= e(format_time($appointment['start_time'])) ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Giờ kết thúc <span class="text-danger">*</span></label>
                        <input type="time" name="end_time" class="form-control" required value="<?= e(format_time($appointment['end_time'])) ?>">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Lý do khám / Triệu chứng chính <span class="text-danger">*</span></label>
                        <textarea name="reason" rows="3" class="form-control" required placeholder="Mô tả lý do khám bệnh..."><?= e($appointment['reason']) ?></textarea>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Ghi chú nội bộ</label>
                        <textarea name="note" rows="2" class="form-control" placeholder="Lưu ý cho lễ tân hoặc bác sĩ..."><?= e($appointment['note'] ?? '') ?></textarea>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="cc-card mb-3">
            <div class="cc-card-header"><h2 class="cc-card-title"><i class="bi bi-sliders text-primary"></i> Trạng thái & Quy tắc</h2></div>
            <div class="cc-card-body">
                <div class="mb-3">
                    <label class="form-label">Trạng thái lịch khám</label>
                    <select name="status" class="form-select">
                        <option value="pending" <?= $appointment['status'] === 'pending' ? 'selected' : '' ?>>Chờ xác nhận</option>
                        <option value="confirmed" <?= $appointment['status'] === 'confirmed' ? 'selected' : '' ?>>Đã xác nhận</option>
                        <option value="in_progress" <?= $appointment['status'] === 'in_progress' ? 'selected' : '' ?>>Đang khám</option>
                        <option value="completed" <?= $appointment['status'] === 'completed' ? 'selected' : '' ?>>Hoàn thành</option>
                        <option value="cancelled" <?= $appointment['status'] === 'cancelled' ? 'selected' : '' ?>>Đã hủy</option>
                        <option value="no_show" <?= $appointment['status'] === 'no_show' ? 'selected' : '' ?>>Không đến</option>
                    </select>
                </div>
                <ul class="small text-muted ps-3 mb-0 d-grid gap-1">
                    <li>Không cho phép trùng khung giờ với bác sĩ đã chọn.</li>
                    <li>Không tạo lịch mới trong quá khứ hoặc ngoài giờ làm việc (08:00 – 17:30).</li>
                    <li>Chỉ bệnh nhân hoạt động và bác sĩ hoạt động mới được gán lịch.</li>
                </ul>
            </div>
        </div>

        <div class="cc-card">
            <div class="cc-card-body d-grid gap-2">
                <button type="submit" class="btn btn-primary"><i class="bi bi-check2-circle"></i> <?= $isEdit ? 'Lưu cập nhật' : 'Tạo lịch khám' ?></button>
                <a href="<?= url('admin/appointments/index.php') ?>" class="btn btn-light">Hủy bỏ</a>
            </div>
        </div>
    </div>
</form>
