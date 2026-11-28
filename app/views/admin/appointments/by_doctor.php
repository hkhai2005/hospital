<?php
$freeCount = count(array_filter($slots, fn($s) => $s['available']));
$bookedCount = count($slots) - $freeCount;

render_component('page_header', [
    'title'       => 'Lịch khám theo từng bác sĩ',
    'subtitle'    => 'Xem trực quan khung giờ còn trống, khung giờ đã đặt và danh sách bệnh nhân theo ngày.',
    'breadcrumbs' => [
        ['label' => 'Quản trị', 'url' => url('admin/dashboard.php')],
        ['label' => 'Lịch khám', 'url' => url('admin/appointments/index.php')],
        ['label' => 'Theo bác sĩ'],
    ],
    'actions'     => '<a href="' . url('admin/appointments/index.php') . '" class="btn btn-light btn-sm"><i class="bi bi-arrow-left"></i> Tất cả lịch khám</a>',
]);
?>

<div class="cc-filter-bar">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-5">
            <label class="form-label">Chọn bác sĩ</label>
            <select name="doctor_id" class="form-select">
                <?php foreach ($doctors as $d): ?>
                    <option value="<?= (int)$d['id'] ?>" <?= (int)$d['id'] === (int)$doctor['id'] ? 'selected' : '' ?>>
                        <?= e($d['doctor_code'] . ' - ' . $d['degree'] . ' ' . $d['full_name'] . ' (' . $d['specialty_name'] . ')') ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label">Chọn ngày xem lịch</label>
            <input type="date" name="date" value="<?= e($date) ?>" class="form-control">
        </div>
        <div class="col-md-3">
            <button type="submit" class="btn btn-primary w-100"><i class="bi bi-search"></i> Xem lịch bác sĩ</button>
        </div>
    </form>
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="cc-card mb-3">
            <div class="cc-card-body d-flex align-items-center gap-3">
                <?= render_avatar($doctor['avatar'], $doctor['full_name'], 'lg') ?>
                <div>
                    <h6 class="fw-bold mb-1"><?= e($doctor['degree']) ?> <?= e($doctor['full_name']) ?></h6>
                    <div class="small text-primary fw-medium"><?= e($doctor['specialty_name']) ?></div>
                    <div class="small text-muted"><?= e($doctor['phone']) ?></div>
                </div>
            </div>
        </div>
        <div class="row g-2 mb-3">
            <div class="col-6">
                <?php render_component('stat_card', ['label' => 'Slot còn trống', 'value' => $freeCount, 'icon' => 'bi-check-circle', 'tone' => 'success']); ?>
            </div>
            <div class="col-6">
                <?php render_component('stat_card', ['label' => 'Slot đã đặt', 'value' => $bookedCount, 'icon' => 'bi-calendar-check', 'tone' => 'primary']); ?>
            </div>
        </div>
        <div class="cc-card">
            <div class="cc-card-header"><h2 class="cc-card-title"><i class="bi bi-people text-primary"></i> Bệnh nhân đã đặt (<?= count($bookedAppointments) ?>)</h2></div>
            <div class="list-group list-group-flush">
                <?php if (empty($bookedAppointments)): ?>
                    <div class="p-3 small text-muted">Chưa có bệnh nhân nào đặt lịch ngày <?= format_date($date) ?>.</div>
                <?php else: ?>
                    <?php foreach ($bookedAppointments as $a): ?>
                        <a href="<?= url('admin/appointments/detail.php?id=' . $a['id']) ?>" class="list-group-item list-group-item-action px-3 py-3">
                            <div class="d-flex justify-content-between mb-1">
                                <span class="fw-semibold"><?= e($a['patient_name']) ?></span>
                                <span class="small text-primary fw-semibold"><?= format_time($a['start_time']) ?></span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="small text-muted"><?= e($a['patient_phone']) ?></span>
                                <?= render_status_badge($a['status']) ?>
                            </div>
                        </a>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="cc-card">
            <div class="cc-card-header">
                <h2 class="cc-card-title"><i class="bi bi-clock-history text-primary"></i> Timeline khung giờ ngày <?= format_date($date) ?></h2>
                <span class="small text-muted">Ca sáng: 08:00–12:00 • Ca chiều: 13:30–17:30</span>
            </div>
            <div class="cc-card-body">
                <?php foreach ($slots as $slot): ?>
                    <?php $a = $slot['appointment']; ?>
                    <div class="cc-timeline-slot <?= $slot['available'] ? 'is-free' : 'is-booked' ?> flex-wrap">
                        <div class="d-flex align-items-center gap-3">
                            <span class="cc-code"><?= e($slot['start']) ?> – <?= e($slot['end']) ?></span>
                            <?php if ($slot['available']): ?>
                                <span class="cc-badge cc-badge-success"><span class="cc-dot"></span> Còn trống</span>
                            <?php else: ?>
                                <div>
                                    <div class="fw-semibold"><?= e($a['patient_name']) ?> <span class="small text-muted">(<?= e($a['appointment_code']) ?>)</span></div>
                                    <div class="small text-muted"><?= e($a['reason']) ?></div>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <?php if ($slot['available']): ?>
                                <a href="<?= url('admin/appointments/create.php?doctor_id=' . $doctor['id'] . '&date=' . urlencode($date) . '&start=' . urlencode($slot['start']) . '&end=' . urlencode($slot['end'])) ?>" class="btn btn-soft-primary btn-sm">
                                    <i class="bi bi-plus-lg"></i> Đặt vào giờ này
                                </a>
                            <?php else: ?>
                                <?= render_status_badge($a['status']) ?>
                                <a href="<?= url('admin/appointments/edit.php?id=' . $a['id']) ?>" class="btn btn-light btn-sm">Cập nhật</a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>
