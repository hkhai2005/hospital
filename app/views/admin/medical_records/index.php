<?php
render_component('page_header', [
    'title'       => 'Quản lý hồ sơ bệnh án',
    'subtitle'    => 'Lưu trữ và tra cứu kết quả khám bệnh gắn liền với từng lịch khám hợp lệ (dữ liệu mô phỏng học tập).',
    'breadcrumbs' => [
        ['label' => 'Quản trị', 'url' => url('admin/dashboard.php')],
        ['label' => 'Hồ sơ bệnh án'],
    ],
    'actions'     => '<a href="' . url('admin/medical_records/create.php') . '" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Tạo hồ sơ bệnh án</a>',
]);
?>

<div class="cc-filter-bar">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-4">
            <label class="form-label">Tìm kiếm hồ sơ</label>
            <input type="text" name="q" value="<?= e($filters['q']) ?>" class="form-control" placeholder="Mã hồ sơ, tên bệnh nhân, chẩn đoán...">
        </div>
        <div class="col-6 col-md-2">
            <label class="form-label">Bệnh nhân</label>
            <select name="patient_id" class="form-select">
                <option value="0">Tất cả</option>
                <?php foreach ($patients as $p): ?>
                    <option value="<?= (int)$p['id'] ?>" <?= $filters['patientId'] === (int)$p['id'] ? 'selected' : '' ?>><?= e($p['full_name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-6 col-md-2">
            <label class="form-label">Bác sĩ</label>
            <select name="doctor_id" class="form-select">
                <option value="0">Tất cả</option>
                <?php foreach ($doctors as $d): ?>
                    <option value="<?= (int)$d['id'] ?>" <?= $filters['doctorId'] === (int)$d['id'] ? 'selected' : '' ?>><?= e($d['full_name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-6 col-md-2">
            <label class="form-label">Ngày khám</label>
            <input type="date" name="date" value="<?= e($filters['date']) ?>" class="form-control">
        </div>
        <div class="col-6 col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-primary flex-grow-1"><i class="bi bi-funnel"></i> Lọc</button>
            <a href="<?= url('admin/medical_records/index.php') ?>" class="btn btn-light"><i class="bi bi-arrow-counterclockwise"></i></a>
        </div>
    </form>
</div>

<div class="cc-card">
    <?php if (empty($records)): ?>
        <?php render_component('empty_state', ['icon' => 'bi-file-earmark-medical', 'title' => 'Không có hồ sơ bệnh án nào', 'actionUrl' => url('admin/medical_records/create.php'), 'actionLabel' => 'Tạo hồ sơ mới']); ?>
    <?php else: ?>
        <div class="cc-table-wrap">
            <table class="cc-table">
                <thead>
                    <tr>
                        <th>Mã hồ sơ</th>
                        <th>Mã lịch khám</th>
                        <th>Bệnh nhân</th>
                        <th>Bác sĩ</th>
                        <th>Ngày khám</th>
                        <th>Chẩn đoán</th>
                        <th class="text-end">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($records as $r): ?>
                        <tr>
                            <td><a href="<?= url('admin/medical_records/detail.php?id=' . $r['id']) ?>" class="cc-code"><?= e($r['record_code']) ?></a></td>
                            <td><span class="small text-muted"><?= e($r['appointment_code']) ?></span></td>
                            <td>
                                <a href="<?= url('admin/patients/detail.php?id=' . $r['patient_id']) ?>" class="fw-semibold text-dark"><?= e($r['patient_name']) ?></a>
                                <div class="small text-muted"><?= e($r['patient_code']) ?></div>
                            </td>
                            <td>
                                <div><?= e($r['doctor_name']) ?></div>
                                <div class="small text-muted"><?= e($r['specialty_name']) ?></div>
                            </td>
                            <td class="text-nowrap"><?= format_date($r['examination_date']) ?></td>
                            <td class="small text-secondary" style="max-width:260px;"><?= e($r['diagnosis']) ?></td>
                            <td class="text-end text-nowrap">
                                <a href="<?= url('admin/medical_records/detail.php?id=' . $r['id']) ?>" class="btn btn-light btn-icon btn-sm" title="Xem chi tiết"><i class="bi bi-eye"></i></a>
                                <a href="<?= url('admin/medical_records/edit.php?id=' . $r['id']) ?>" class="btn btn-light btn-icon btn-sm" title="Chỉnh sửa"><i class="bi bi-pencil"></i></a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div class="cc-card-footer"><?php render_component('pagination', ['pagination' => $pagination]); ?></div>
    <?php endif; ?>
</div>
