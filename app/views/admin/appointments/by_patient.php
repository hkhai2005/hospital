<?php
$upcoming = array_values(array_filter($appointments, fn($a) => in_array($a['status'], ['pending', 'confirmed', 'in_progress'], true)));
$completed = array_values(array_filter($appointments, fn($a) => $a['status'] === 'completed'));
$cancelled = array_values(array_filter($appointments, fn($a) => in_array($a['status'], ['cancelled', 'no_show'], true)));

render_component('page_header', [
    'title'       => 'Lịch khám theo bệnh nhân',
    'subtitle'    => 'Tra cứu toàn bộ lịch hẹn sắp tới, đã hoàn thành, đã hủy và bệnh án đi kèm.',
    'breadcrumbs' => [
        ['label' => 'Quản trị', 'url' => url('admin/dashboard.php')],
        ['label' => 'Lịch khám', 'url' => url('admin/appointments/index.php')],
        ['label' => 'Theo bệnh nhân'],
    ],
    'actions'     => '<a href="' . url('admin/appointments/create.php?patient_id=' . $patient['id']) . '" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Tạo lịch cho BN này</a>',
]);
?>

<div class="cc-filter-bar">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-9">
            <label class="form-label">Chọn bệnh nhân</label>
            <select name="patient_id" class="form-select">
                <?php foreach ($patients as $p): ?>
                    <option value="<?= (int)$p['id'] ?>" <?= (int)$p['id'] === (int)$patient['id'] ? 'selected' : '' ?>>
                        <?= e($p['patient_code'] . ' - ' . $p['full_name'] . ' (' . $p['phone'] . ')') ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-3">
            <button type="submit" class="btn btn-primary w-100"><i class="bi bi-search"></i> Xem lịch khám</button>
        </div>
    </form>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4"><?php render_component('stat_card', ['label' => 'Lịch sắp tới', 'value' => count($upcoming), 'icon' => 'bi-calendar-event', 'tone' => 'primary']); ?></div>
    <div class="col-md-4"><?php render_component('stat_card', ['label' => 'Đã hoàn thành', 'value' => count($completed), 'icon' => 'bi-check2-all', 'tone' => 'success']); ?></div>
    <div class="col-md-4"><?php render_component('stat_card', ['label' => 'Đã hủy / Không đến', 'value' => count($cancelled), 'icon' => 'bi-x-circle', 'tone' => 'danger']); ?></div>
</div>

<div class="cc-card">
    <div class="cc-card-header">
        <h2 class="cc-card-title"><i class="bi bi-person-lines-fill text-primary"></i> Toàn bộ lịch khám của <?= e($patient['full_name']) ?> (<?= e($patient['patient_code']) ?>)</h2>
        <a href="<?= url('admin/patients/detail.php?id=' . $patient['id']) ?>" class="btn btn-light btn-sm">Hồ sơ bệnh nhân</a>
    </div>
    <div class="cc-table-wrap">
        <table class="cc-table">
            <thead>
                <tr><th>Mã lịch</th><th>Ngày giờ</th><th>Bác sĩ / Chuyên khoa</th><th>Lý do khám</th><th>Trạng thái</th><th class="text-end">Hồ sơ bệnh án</th></tr>
            </thead>
            <tbody>
                <?php foreach ($appointments as $a): ?>
                    <?php $rec = $recordByAppt[(int)$a['id']] ?? null; ?>
                    <tr>
                        <td><a href="<?= url('admin/appointments/detail.php?id=' . $a['id']) ?>" class="cc-code"><?= e($a['appointment_code']) ?></a></td>
                        <td><?= format_date($a['appointment_date']) ?><div class="small text-primary"><?= format_time($a['start_time']) ?> - <?= format_time($a['end_time']) ?></div></td>
                        <td><div class="fw-medium"><?= e($a['doctor_name']) ?></div><div class="small text-muted"><?= e($a['specialty_name']) ?></div></td>
                        <td class="small"><?= e($a['reason']) ?></td>
                        <td><?= render_status_badge($a['status']) ?></td>
                        <td class="text-end">
                            <?php if ($rec): ?>
                                <a href="<?= url('admin/medical_records/detail.php?id=' . $rec['id']) ?>" class="btn btn-soft-primary btn-sm"><i class="bi bi-file-earmark-medical"></i> <?= e($rec['record_code']) ?></a>
                            <?php else: ?>
                                <span class="small text-muted">Chưa có</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
