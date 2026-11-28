<?php
render_component('page_header', [
    'title'       => 'Tổng quan phòng khám',
    'subtitle'    => 'Theo dõi nhanh tình hình tiếp nhận bệnh nhân, lịch khám trong ngày và chỉ số vận hành.',
    'breadcrumbs' => [
        ['label' => 'Quản trị', 'url' => url('admin/dashboard.php')],
        ['label' => 'Tổng quan'],
    ],
    'actions'     => '<a href="' . url('admin/appointments/by_doctor.php') . '" class="btn btn-light btn-sm"><i class="bi bi-calendar-week"></i> Lịch theo bác sĩ</a>'
        . '<a href="' . url('admin/appointments/create.php') . '" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Tạo lịch khám</a>',
]);
?>

<!-- 6 Statistic Cards -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-4 col-xl-2">
        <?php render_component('stat_card', [
            'label' => 'Tổng bệnh nhân',
            'value' => $stats['total_patients'],
            'sub'   => 'Hồ sơ đã đăng ký',
            'icon'  => 'bi-people',
            'tone'  => 'primary',
        ]); ?>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <?php render_component('stat_card', [
            'label' => 'Tổng bác sĩ',
            'value' => $stats['total_doctors'],
            'sub'   => '8 chuyên khoa',
            'icon'  => 'bi-person-vcard',
            'tone'  => 'teal',
        ]); ?>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <?php render_component('stat_card', [
            'label' => 'Lịch hôm nay',
            'value' => $stats['today_appointments'],
            'sub'   => date('d/m/Y'),
            'icon'  => 'bi-calendar-event',
            'tone'  => 'info',
        ]); ?>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <?php render_component('stat_card', [
            'label' => 'Chờ xác nhận',
            'value' => $stats['pending_appointments'],
            'sub'   => 'Cần xử lý sớm',
            'icon'  => 'bi-clock-history',
            'tone'  => 'warning',
        ]); ?>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <?php render_component('stat_card', [
            'label' => 'Đã hoàn thành',
            'value' => $stats['completed_appointments'],
            'sub'   => 'Lượt khám xong',
            'icon'  => 'bi-check2-circle',
            'tone'  => 'success',
        ]); ?>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <?php render_component('stat_card', [
            'label' => 'Lịch đã hủy',
            'value' => $stats['cancelled_appointments'],
            'sub'   => 'Hủy / Từ chối',
            'icon'  => 'bi-x-circle',
            'tone'  => 'danger',
        ]); ?>
    </div>
</div>

<!-- Row 2: Main Charts -->
<div class="row g-3 mb-4">
    <div class="col-lg-8">
        <div class="cc-card h-100">
            <div class="cc-card-header">
                <h2 class="cc-card-title"><i class="bi bi-bar-chart-fill text-primary"></i> Lượt khám theo tháng</h2>
                <span class="badge bg-light text-secondary border">6 tháng gần nhất</span>
            </div>
            <div class="cc-card-body">
                <div class="cc-chart-box">
                    <canvas id="monthlyAppointmentsChart"></canvas>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="cc-card h-100">
            <div class="cc-card-header">
                <h2 class="cc-card-title"><i class="bi bi-pie-chart-fill text-primary"></i> Phân loại trạng thái</h2>
            </div>
            <div class="cc-card-body">
                <div class="cc-chart-box">
                    <canvas id="statusBreakdownChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Row 3: New Patients Chart + Pending Action Table -->
<div class="row g-3 mb-4">
    <div class="col-lg-5">
        <div class="cc-card h-100">
            <div class="cc-card-header">
                <h2 class="cc-card-title"><i class="bi bi-graph-up-arrow text-success"></i> Bệnh nhân mới theo tháng</h2>
            </div>
            <div class="cc-card-body">
                <div class="cc-chart-box-sm">
                    <canvas id="newPatientsChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="cc-card h-100">
            <div class="cc-card-header">
                <h2 class="cc-card-title"><i class="bi bi-exclamation-circle text-warning"></i> Lịch khám cần xử lý (Chờ xác nhận)</h2>
                <a href="<?= url('admin/appointments/index.php?status=pending') ?>" class="small fw-medium">Xem tất cả <i class="bi bi-arrow-right"></i></a>
            </div>
            <div class="cc-table-wrap">
                <table class="cc-table">
                    <thead>
                        <tr>
                            <th>Mã lịch</th>
                            <th>Bệnh nhân</th>
                            <th>Bác sĩ</th>
                            <th>Thời gian</th>
                            <th class="text-end">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($pendingAppointments as $item): ?>
                            <tr>
                                <td><span class="cc-code"><?= e($item['appointment_code']) ?></span></td>
                                <td>
                                    <div class="fw-medium"><?= e($item['patient_name']) ?></div>
                                    <div class="small text-muted"><?= e($item['patient_phone']) ?></div>
                                </td>
                                <td>
                                    <div class="fw-medium"><?= e($item['doctor_name']) ?></div>
                                    <div class="small text-muted"><?= e($item['specialty_name']) ?></div>
                                </td>
                                <td>
                                    <div><?= format_date($item['appointment_date']) ?></div>
                                    <div class="small text-primary fw-medium"><?= format_time($item['start_time']) ?> - <?= format_time($item['end_time']) ?></div>
                                </td>
                                <td class="text-end text-nowrap">
                                    <a href="<?= url('admin/appointments/detail.php?id=' . $item['id']) ?>" class="btn btn-soft-primary btn-sm" title="Xem chi tiết">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <button type="button" class="btn btn-soft-success btn-sm"
                                        data-confirm
                                        data-confirm-title="Xác nhận lịch khám"
                                        data-confirm-message="Xác nhận lịch khám <?= e($item['appointment_code']) ?> cho bệnh nhân <?= e($item['patient_name']) ?>?"
                                        data-confirm-variant="success"
                                        data-confirm-btn="Xác nhận lịch"
                                        data-confirm-action="<?= url('admin/appointments/index.php') ?>"
                                        data-confirm-id="<?= (int)$item['id'] ?>"
                                        data-confirm-intent="confirm">
                                        <i class="bi bi-check-lg"></i>
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Row 4: Recent Appointments + New Registered Patients -->
<div class="row g-3">
    <div class="col-lg-8">
        <div class="cc-card">
            <div class="cc-card-header">
                <h2 class="cc-card-title"><i class="bi bi-calendar2-check text-primary"></i> Lịch khám gần nhất</h2>
                <a href="<?= url('admin/appointments/index.php') ?>" class="small fw-medium">Quản lý lịch khám <i class="bi bi-arrow-right"></i></a>
            </div>
            <div class="cc-table-wrap">
                <table class="cc-table">
                    <thead>
                        <tr>
                            <th>Mã lịch</th>
                            <th>Bệnh nhân</th>
                            <th>Bác sĩ / Chuyên khoa</th>
                            <th>Ngày giờ</th>
                            <th>Trạng thái</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recentAppointments as $appt): ?>
                            <tr>
                                <td><a href="<?= url('admin/appointments/detail.php?id=' . $appt['id']) ?>" class="cc-code"><?= e($appt['appointment_code']) ?></a></td>
                                <td class="fw-medium"><?= e($appt['patient_name']) ?></td>
                                <td>
                                    <div><?= e($appt['doctor_name']) ?></div>
                                    <div class="small text-muted"><?= e($appt['specialty_name']) ?></div>
                                </td>
                                <td>
                                    <div><?= format_date($appt['appointment_date']) ?></div>
                                    <div class="small text-muted"><?= format_time($appt['start_time']) ?> - <?= format_time($appt['end_time']) ?></div>
                                </td>
                                <td><?= render_status_badge($appt['status']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="cc-card h-100">
            <div class="cc-card-header">
                <h2 class="cc-card-title"><i class="bi bi-person-plus text-primary"></i> Bệnh nhân mới đăng ký</h2>
                <a href="<?= url('admin/patients/index.php') ?>" class="small fw-medium">Tất cả</a>
            </div>
            <div class="list-group list-group-flush">
                <?php foreach ($newPatients as $pat): ?>
                    <a href="<?= url('admin/patients/detail.php?id=' . $pat['id']) ?>" class="list-group-item list-group-item-action px-3 py-3 border-light-subtle">
                        <div class="d-flex align-items-center justify-content-between gap-2">
                            <div class="d-flex align-items-center gap-2 min-w-0">
                                <?= render_avatar(null, $pat['full_name'], 'md') ?>
                                <div class="min-w-0">
                                    <div class="fw-semibold text-dark text-truncate"><?= e($pat['full_name']) ?></div>
                                    <div class="small text-muted"><?= e($pat['patient_code']) ?> • <?= e($pat['phone']) ?></div>
                                </div>
                            </div>
                            <div class="small text-muted text-nowrap"><?= format_date($pat['created_at']) ?></div>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<script>
window.CC_CHART_DATA = <?= json_encode($chartData, JSON_UNESCAPED_UNICODE) ?>;
</script>
