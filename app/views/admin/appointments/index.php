<?php
$today = date('Y-m-d');
$todayItems = array_values(array_filter($allFiltered, fn($a) => $a['appointment_date'] === $today));
$weekDays = [];
$mondayTs = strtotime('monday this week');
for ($i = 0; $i < 7; $i++) {
    $d = date('Y-m-d', strtotime("+$i days", $mondayTs));
    $weekDays[$d] = array_values(array_filter($allFiltered, fn($a) => $a['appointment_date'] === $d));
}

$monthStart = date('Y-m-01');
$daysInMonth = (int)date('t');
$firstWeekday = (int)date('N', strtotime($monthStart)); // 1..7
$byDateMap = [];
foreach ($allFiltered as $a) {
    $byDateMap[$a['appointment_date']][] = $a;
}

render_component('page_header', [
    'title'       => 'Quản lý lịch khám',
    'subtitle'    => 'Theo dõi, xác nhận và điều phối lịch hẹn giữa bệnh nhân và bác sĩ theo nhiều góc nhìn.',
    'breadcrumbs' => [
        ['label' => 'Quản trị', 'url' => url('admin/dashboard.php')],
        ['label' => 'Quản lý lịch khám'],
    ],
    'actions'     => '<a href="' . url('admin/appointments/by_doctor.php') . '" class="btn btn-light btn-sm"><i class="bi bi-person-vcard"></i> Theo bác sĩ</a>'
        . '<a href="' . url('admin/appointments/by_patient.php') . '" class="btn btn-light btn-sm"><i class="bi bi-people"></i> Theo bệnh nhân</a>'
        . '<a href="' . url('admin/appointments/create.php') . '" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Thêm lịch khám</a>',
]);
?>

<!-- View Mode Switcher + Status Summary -->
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
    <div class="cc-view-switcher">
        <button type="button" class="cc-view-btn active" data-appt-view-btn="table"><i class="bi bi-table"></i> Bảng danh sách</button>
        <button type="button" class="cc-view-btn" data-appt-view-btn="day"><i class="bi bi-calendar-day"></i> Theo ngày</button>
        <button type="button" class="cc-view-btn" data-appt-view-btn="week"><i class="bi bi-calendar-week"></i> Theo tuần</button>
        <button type="button" class="cc-view-btn" data-appt-view-btn="month"><i class="bi bi-calendar-month"></i> Theo tháng</button>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <?= render_status_badge('pending') ?>
        <?= render_status_badge('confirmed') ?>
        <?= render_status_badge('in_progress') ?>
        <?= render_status_badge('completed') ?>
        <?= render_status_badge('cancelled') ?>
        <?= render_status_badge('no_show') ?>
    </div>
</div>

<!-- Multi-Filter Bar -->
<div class="cc-filter-bar">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-3">
            <label class="form-label">Tìm kiếm</label>
            <input type="text" name="q" value="<?= e($filters['q']) ?>" class="form-control" placeholder="Mã lịch, tên BN, tên BS...">
        </div>
        <div class="col-6 col-md-2">
            <label class="form-label">Ngày khám</label>
            <input type="date" name="date" value="<?= e($filters['date']) ?>" class="form-control">
        </div>
        <div class="col-6 col-md-2">
            <label class="form-label">Bác sĩ</label>
            <select name="doctor_id" class="form-select">
                <option value="0">Tất cả bác sĩ</option>
                <?php foreach ($doctors as $d): ?>
                    <option value="<?= (int)$d['id'] ?>" <?= $filters['doctorId'] === (int)$d['id'] ? 'selected' : '' ?>><?= e($d['full_name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-6 col-md-2">
            <label class="form-label">Chuyên khoa</label>
            <select name="specialty_id" class="form-select">
                <option value="0">Tất cả</option>
                <?php foreach ($specialties as $sp): ?>
                    <option value="<?= (int)$sp['id'] ?>" <?= $filters['specialtyId'] === (int)$sp['id'] ? 'selected' : '' ?>><?= e($sp['specialty_name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-6 col-md-2">
            <label class="form-label">Trạng thái</label>
            <select name="status" class="form-select">
                <option value="">Tất cả trạng thái</option>
                <option value="pending" <?= $filters['status'] === 'pending' ? 'selected' : '' ?>>Chờ xác nhận</option>
                <option value="confirmed" <?= $filters['status'] === 'confirmed' ? 'selected' : '' ?>>Đã xác nhận</option>
                <option value="in_progress" <?= $filters['status'] === 'in_progress' ? 'selected' : '' ?>>Đang khám</option>
                <option value="completed" <?= $filters['status'] === 'completed' ? 'selected' : '' ?>>Hoàn thành</option>
                <option value="cancelled" <?= $filters['status'] === 'cancelled' ? 'selected' : '' ?>>Đã hủy</option>
                <option value="no_show" <?= $filters['status'] === 'no_show' ? 'selected' : '' ?>>Không đến</option>
            </select>
        </div>
        <div class="col-md-1 d-flex gap-1">
            <button type="submit" class="btn btn-primary w-100" title="Lọc"><i class="bi bi-funnel"></i></button>
            <a href="<?= url('admin/appointments/index.php') ?>" class="btn btn-light" title="Xóa lọc"><i class="bi bi-x-lg"></i></a>
        </div>
    </form>
</div>

<!-- VIEW 1: TABLE -->
<div data-appt-view-pane="table">
    <div class="cc-card">
        <?php if (empty($appointments)): ?>
            <?php render_component('empty_state', [
                'icon'        => 'bi-calendar-x',
                'title'       => 'Không có lịch khám phù hợp',
                'actionUrl'   => url('admin/appointments/create.php'),
                'actionLabel' => 'Tạo lịch khám mới',
            ]); ?>
        <?php else: ?>
            <div class="cc-table-wrap">
                <table class="cc-table">
                    <thead>
                        <tr>
                            <th>Mã lịch</th>
                            <th>Bệnh nhân</th>
                            <th>Bác sĩ / Chuyên khoa</th>
                            <th>Ngày & Khung giờ</th>
                            <th>Lý do khám</th>
                            <th>Trạng thái</th>
                            <th class="text-end">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($appointments as $a): ?>
                            <tr>
                                <td><a href="<?= url('admin/appointments/detail.php?id=' . $a['id']) ?>" class="cc-code"><?= e($a['appointment_code']) ?></a></td>
                                <td>
                                    <a href="<?= url('admin/patients/detail.php?id=' . $a['patient_id']) ?>" class="fw-semibold text-dark"><?= e($a['patient_name']) ?></a>
                                    <div class="small text-muted"><?= e($a['patient_code']) ?> • <?= e($a['patient_phone']) ?></div>
                                </td>
                                <td>
                                    <div class="fw-medium"><?= e($a['doctor_name']) ?></div>
                                    <div class="small text-muted"><?= e($a['specialty_name']) ?></div>
                                </td>
                                <td class="text-nowrap">
                                    <div class="fw-medium"><?= format_date($a['appointment_date']) ?></div>
                                    <div class="small text-primary fw-semibold"><?= format_time($a['start_time']) ?> - <?= format_time($a['end_time']) ?></div>
                                </td>
                                <td class="small text-secondary" style="max-width:220px;"><?= e($a['reason']) ?></td>
                                <td><?= render_status_badge($a['status']) ?></td>
                                <td class="text-end text-nowrap">
                                    <a href="<?= url('admin/appointments/detail.php?id=' . $a['id']) ?>" class="btn btn-light btn-icon btn-sm" title="Xem chi tiết"><i class="bi bi-eye"></i></a>
                                    <?php if ($a['status'] === 'pending'): ?>
                                        <button type="button" class="btn btn-soft-success btn-icon btn-sm" title="Xác nhận lịch"
                                            data-confirm data-confirm-title="Xác nhận lịch khám"
                                            data-confirm-message="Xác nhận lịch khám <?= e($a['appointment_code']) ?>?"
                                            data-confirm-variant="success" data-confirm-btn="Xác nhận"
                                            data-confirm-action="<?= url('admin/appointments/index.php') ?>"
                                            data-confirm-id="<?= (int)$a['id'] ?>" data-confirm-intent="confirm">
                                            <i class="bi bi-check-lg"></i>
                                        </button>
                                    <?php endif; ?>
                                    <a href="<?= url('admin/appointments/edit.php?id=' . $a['id']) ?>" class="btn btn-light btn-icon btn-sm" title="Chỉnh sửa"><i class="bi bi-pencil"></i></a>
                                    <?php if (in_array($a['status'], ['pending', 'confirmed'], true)): ?>
                                        <button type="button" class="btn btn-soft-danger btn-icon btn-sm" title="Hủy lịch"
                                            data-confirm data-confirm-title="Hủy lịch khám"
                                            data-confirm-message="Xác nhận hủy lịch khám <?= e($a['appointment_code']) ?> của <?= e($a['patient_name']) ?>?"
                                            data-confirm-variant="danger" data-confirm-btn="Hủy lịch"
                                            data-confirm-action="<?= url('admin/appointments/index.php') ?>"
                                            data-confirm-id="<?= (int)$a['id'] ?>" data-confirm-intent="cancel">
                                            <i class="bi bi-x-lg"></i>
                                        </button>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <div class="cc-card-footer">
                <?php render_component('pagination', ['pagination' => $pagination]); ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- VIEW 2: DAY TIMELINE -->
<div data-appt-view-pane="day" class="d-none">
    <div class="cc-card">
        <div class="cc-card-header">
            <h2 class="cc-card-title"><i class="bi bi-calendar-day text-primary"></i> Lịch khám ngày hôm nay (<?= format_date($today) ?>)</h2>
            <span class="badge bg-primary-subtle text-primary"><?= count($todayItems) ?> lịch hẹn</span>
        </div>
        <div class="cc-card-body">
            <?php if (empty($todayItems)): ?>
                <?php render_component('empty_state', ['icon' => 'bi-calendar2', 'title' => 'Không có lịch khám nào trong ngày hôm nay']); ?>
            <?php else: ?>
                <?php foreach ($todayItems as $a): ?>
                    <div class="cc-timeline-slot is-booked flex-wrap">
                        <div class="d-flex align-items-center gap-3">
                            <span class="cc-code text-primary"><?= format_time($a['start_time']) ?> - <?= format_time($a['end_time']) ?></span>
                            <div>
                                <div class="fw-semibold"><?= e($a['patient_name']) ?> <span class="text-muted small">(<?= e($a['patient_code']) ?>)</span></div>
                                <div class="small text-muted">BS. <?= e($a['doctor_name']) ?> • <?= e($a['specialty_name']) ?> • <?= e($a['reason']) ?></div>
                            </div>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <?= render_status_badge($a['status']) ?>
                            <a href="<?= url('admin/appointments/detail.php?id=' . $a['id']) ?>" class="btn btn-light btn-sm">Chi tiết</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- VIEW 3: WEEK VIEW -->
<div data-appt-view-pane="week" class="d-none">
    <div class="cc-card">
        <div class="cc-card-header">
            <h2 class="cc-card-title"><i class="bi bi-calendar-week text-primary"></i> Lịch khám theo tuần hiện tại</h2>
        </div>
        <div class="cc-card-body">
            <div class="cc-calendar-grid">
                <?php $dayLabels = ['Thứ 2', 'Thứ 3', 'Thứ 4', 'Thứ 5', 'Thứ 6', 'Thứ 7', 'Chủ nhật']; ?>
                <?php foreach ($dayLabels as $dl): ?><div class="cc-cal-head"><?= $dl ?></div><?php endforeach; ?>
                <?php foreach ($weekDays as $dStr => $items): ?>
                    <div class="cc-cal-cell <?= $dStr === $today ? 'is-today' : '' ?>">
                        <div class="cc-cal-day-num"><?= date('d/m', strtotime($dStr)) ?></div>
                        <?php foreach ($items as $ev): ?>
                            <a href="<?= url('admin/appointments/detail.php?id=' . $ev['id']) ?>" class="cc-cal-event status-<?= e($ev['status']) ?>" title="<?= e($ev['patient_name'] . ' - ' . $ev['doctor_name']) ?>">
                                <?= format_time($ev['start_time']) ?> <?= e($ev['patient_name']) ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<!-- VIEW 4: MONTH VIEW -->
<div data-appt-view-pane="month" class="d-none">
    <div class="cc-card">
        <div class="cc-card-header">
            <h2 class="cc-card-title"><i class="bi bi-calendar-month text-primary"></i> Lịch khám Tháng <?= date('m/Y') ?></h2>
        </div>
        <div class="cc-card-body">
            <div class="cc-calendar-grid">
                <?php foreach ($dayLabels as $dl): ?><div class="cc-cal-head"><?= $dl ?></div><?php endforeach; ?>
                <?php for ($blank = 1; $blank < $firstWeekday; $blank++): ?>
                    <div class="cc-cal-cell bg-light"></div>
                <?php endfor; ?>
                <?php for ($day = 1; $day <= $daysInMonth; $day++): ?>
                    <?php $dStr = date('Y-m-') . str_pad((string)$day, 2, '0', STR_PAD_LEFT); ?>
                    <div class="cc-cal-cell <?= $dStr === $today ? 'is-today' : '' ?>">
                        <div class="cc-cal-day-num"><?= $day ?></div>
                        <?php foreach (($byDateMap[$dStr] ?? []) as $ev): ?>
                            <a href="<?= url('admin/appointments/detail.php?id=' . $ev['id']) ?>" class="cc-cal-event status-<?= e($ev['status']) ?>">
                                <?= format_time($ev['start_time']) ?> <?= e($ev['patient_name']) ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php endfor; ?>
            </div>
        </div>
    </div>
</div>
