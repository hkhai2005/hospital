<?php
render_component('page_header', [
    'title'       => 'Hồ sơ bệnh án ' . $record['record_code'],
    'subtitle'    => 'Ngày khám: ' . format_date($record['examination_date']) . ' • Lịch khám: ' . $record['appointment_code'],
    'breadcrumbs' => [
        ['label' => 'Quản trị', 'url' => url('admin/dashboard.php')],
        ['label' => 'Hồ sơ bệnh án', 'url' => url('admin/medical_records/index.php')],
        ['label' => $record['record_code']],
    ],
    'actions'     => '<button type="button" onclick="window.print()" class="btn btn-light btn-sm"><i class="bi bi-printer"></i> In hồ sơ</button>'
        . '<a href="' . url('admin/medical_records/edit.php?id=' . $record['id']) . '" class="btn btn-primary btn-sm"><i class="bi bi-pencil"></i> Chỉnh sửa</a>',
]);
?>

<div class="cc-card">
    <div class="cc-card-header">
        <div class="d-flex align-items-center gap-3">
            <img src="<?= asset('images/logo.svg') ?>" alt="ClinicCare" height="32">
            <div>
                <div class="fw-bold text-dark">PHIẾU KẾT QUẢ KHÁM BỆNH (MÔ PHỎNG)</div>
                <div class="small text-muted">Mã hồ sơ: <?= e($record['record_code']) ?> • Ngày tạo: <?= format_datetime($record['created_at']) ?></div>
            </div>
        </div>
        <span class="cc-badge cc-badge-success"><i class="bi bi-check2-circle"></i> Đã lưu hồ sơ</span>
    </div>
    <div class="cc-card-body">
        <div class="row g-3 p-3 rounded-3 bg-light border mb-4 small">
            <div class="col-md-4"><span class="text-muted d-block">Bệnh nhân</span><strong><?= e($record['patient_name']) ?></strong> (<?= e($record['patient_code']) ?>)</div>
            <div class="col-md-4"><span class="text-muted d-block">Bác sĩ khám</span><strong><?= e($record['doctor_name']) ?></strong></div>
            <div class="col-md-4"><span class="text-muted d-block">Chuyên khoa / Ngày khám</span><strong><?= e($record['specialty_name']) ?></strong> • <?= format_date($record['examination_date']) ?></div>
        </div>

        <div class="d-grid gap-3">
            <div class="p-3 border rounded-3">
                <div class="small text-uppercase fw-bold text-muted mb-1">1. Lý do khám</div>
                <div><?= e($record['reason']) ?></div>
            </div>
            <div class="p-3 border rounded-3">
                <div class="small text-uppercase fw-bold text-muted mb-1">2. Triệu chứng ghi nhận</div>
                <div><?= e($record['symptoms']) ?></div>
            </div>
            <div class="p-3 border rounded-3" style="background:#F8FBFF;border-color:#BFDBFE !important;">
                <div class="small text-uppercase fw-bold text-primary mb-1">3. Chẩn đoán</div>
                <div class="fw-semibold text-dark"><?= e($record['diagnosis']) ?></div>
            </div>
            <div class="p-3 border rounded-3">
                <div class="small text-uppercase fw-bold text-muted mb-1">4. Hướng điều trị & Khuyến nghị</div>
                <div><?= e($record['treatment']) ?></div>
            </div>
            <div class="p-3 border rounded-3">
                <div class="small text-uppercase fw-bold text-muted mb-1">5. Ghi chú & Hẹn tái khám</div>
                <div><?= e($record['notes'] ?: 'Không có ghi chú thêm.') ?></div>
            </div>
        </div>
    </div>
</div>
