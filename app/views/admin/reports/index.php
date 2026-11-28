<?php
render_component('page_header', [
    'title'       => 'Thống kê & Báo cáo hoạt động',
    'subtitle'    => 'Phân tích số liệu lượt khám theo thời gian, chuyên khoa, bác sĩ và xuất báo cáo CSV.',
    'breadcrumbs' => [
        ['label' => 'Quản trị', 'url' => url('admin/dashboard.php')],
        ['label' => 'Thống kê báo cáo'],
    ],
    'actions'     => '<a href="' . url('admin/reports/index.php?export=csv') . '" class="btn btn-success btn-sm"><i class="bi bi-file-earmark-spreadsheet"></i> Xuất báo cáo CSV</a>',
]);
?>

<div class="cc-filter-bar">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-3">
            <label class="form-label">Lọc theo ngày cụ thể</label>
            <input type="date" name="date" value="<?= e($filters['date']) ?>" class="form-control">
        </div>
        <div class="col-6 col-md-3">
            <label class="form-label">Tháng</label>
            <select name="month" class="form-select">
                <option value="">Tất cả các tháng</option>
                <?php for ($m = 1; $m <= 12; $m++): ?>
                    <?php $val = str_pad((string)$m, 2, '0', STR_PAD_LEFT); ?>
                    <option value="<?= $val ?>" <?= $filters['month'] === $val ? 'selected' : '' ?>>Tháng <?= $m ?></option>
                <?php endfor; ?>
            </select>
        </div>
        <div class="col-6 col-md-3">
            <label class="form-label">Năm</label>
            <select name="year" class="form-select">
                <?php foreach (['2025', '2026', '2027'] as $y): ?>
                    <option value="<?= $y ?>" <?= $filters['year'] === $y ? 'selected' : '' ?>>Năm <?= $y ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-primary flex-grow-1"><i class="bi bi-funnel"></i> Xem thống kê</button>
            <a href="<?= url('admin/reports/index.php') ?>" class="btn btn-light"><i class="bi bi-arrow-counterclockwise"></i></a>
        </div>
    </form>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3"><?php render_component('stat_card', ['label' => 'Tổng bệnh nhân', 'value' => $stats['total_patients'], 'icon' => 'bi-people', 'tone' => 'primary']); ?></div>
    <div class="col-6 col-lg-3"><?php render_component('stat_card', ['label' => 'Lượt hoàn thành', 'value' => $stats['completed_appointments'], 'icon' => 'bi-check2-circle', 'tone' => 'success']); ?></div>
    <div class="col-6 col-lg-3"><?php render_component('stat_card', ['label' => 'Chờ xác nhận', 'value' => $stats['pending_appointments'], 'icon' => 'bi-clock-history', 'tone' => 'warning']); ?></div>
    <div class="col-6 col-lg-3"><?php render_component('stat_card', ['label' => 'Lịch đã hủy', 'value' => $stats['cancelled_appointments'], 'icon' => 'bi-x-circle', 'tone' => 'danger']); ?></div>
</div>

<div class="row g-3 mb-4">
    <div class="col-lg-8">
        <div class="cc-card h-100">
            <div class="cc-card-header"><h2 class="cc-card-title"><i class="bi bi-bar-chart text-primary"></i> Lượt khám theo tháng</h2></div>
            <div class="cc-card-body"><div class="cc-chart-box"><canvas id="monthlyAppointmentsChart"></canvas></div></div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="cc-card h-100">
            <div class="cc-card-header"><h2 class="cc-card-title"><i class="bi bi-pie-chart text-primary"></i> Tỉ lệ trạng thái lịch</h2></div>
            <div class="cc-card-body"><div class="cc-chart-box"><canvas id="statusBreakdownChart"></canvas></div></div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-6">
        <div class="cc-card h-100">
            <div class="cc-card-header"><h2 class="cc-card-title"><i class="bi bi-hospital text-primary"></i> Lượt khám theo chuyên khoa</h2></div>
            <div class="cc-card-body"><div class="cc-chart-box"><canvas id="bySpecialtyChart"></canvas></div></div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="cc-card h-100">
            <div class="cc-card-header"><h2 class="cc-card-title"><i class="bi bi-person-vcard text-success"></i> Lượt khám theo bác sĩ</h2></div>
            <div class="cc-card-body"><div class="cc-chart-box"><canvas id="byDoctorChart"></canvas></div></div>
        </div>
    </div>
</div>

<script>
window.CC_CHART_DATA = <?= json_encode($chartData, JSON_UNESCAPED_UNICODE) ?>;
</script>
