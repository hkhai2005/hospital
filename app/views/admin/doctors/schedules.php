<?php
render_component('page_header', [
    'title'       => 'Lịch làm việc: ' . $doctor['degree'] . ' ' . $doctor['full_name'],
    'subtitle'    => 'Cấu hình ca làm việc theo thứ và thời lượng mỗi khung khám (slot).',
    'breadcrumbs' => [
        ['label' => 'Quản trị', 'url' => url('admin/dashboard.php')],
        ['label' => 'Bác sĩ', 'url' => url('admin/doctors/index.php')],
        ['label' => 'Lịch làm việc'],
    ],
    'actions'     => '<a href="' . url('admin/doctors/detail.php?id=' . $doctor['id']) . '" class="btn btn-light btn-sm"><i class="bi bi-arrow-left"></i> Hồ sơ bác sĩ</a>',
]);
?>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="cc-card">
            <div class="cc-card-header"><h2 class="cc-card-title"><i class="bi bi-plus-circle text-primary"></i> Thêm ca làm việc</h2></div>
            <div class="cc-card-body">
                <form method="POST" class="d-grid gap-3">
                    <?= csrf_field() ?>
                    <div>
                        <label class="form-label">Chọn bác sĩ</label>
                        <select class="form-select" onchange="window.location='?doctor_id='+this.value">
                            <?php foreach ($doctors as $d): ?>
                                <option value="<?= (int)$d['id'] ?>" <?= (int)$d['id'] === (int)$doctor['id'] ? 'selected' : '' ?>><?= e($d['doctor_code'] . ' - ' . $d['full_name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Thứ trong tuần</label>
                        <select name="weekday" class="form-select">
                            <?php for ($w = 1; $w <= 7; $w++): ?>
                                <option value="<?= $w ?>"><?= format_weekday($w) ?></option>
                            <?php endfor; ?>
                        </select>
                    </div>
                    <div class="row g-2">
                        <div class="col-6">
                            <label class="form-label">Giờ bắt đầu</label>
                            <input type="time" name="start_time" class="form-control" value="08:00" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label">Giờ kết thúc</label>
                            <input type="time" name="end_time" class="form-control" value="12:00" required>
                        </div>
                    </div>
                    <div>
                        <label class="form-label">Thời lượng mỗi slot (phút)</label>
                        <select name="slot_duration" class="form-select">
                            <option value="15">15 phút</option>
                            <option value="20">20 phút</option>
                            <option value="30" selected>30 phút</option>
                            <option value="45">45 phút</option>
                            <option value="60">60 phút</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Lưu ca làm việc</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="cc-card">
            <div class="cc-card-header"><h2 class="cc-card-title"><i class="bi bi-calendar-range text-primary"></i> Danh sách ca làm việc hiện tại</h2></div>
            <div class="cc-table-wrap">
                <table class="cc-table">
                    <thead><tr><th>Thứ</th><th>Giờ bắt đầu</th><th>Giờ kết thúc</th><th>Slot</th><th>Trạng thái</th><th class="text-end">Thao tác</th></tr></thead>
                    <tbody>
                        <?php foreach ($schedules as $sc): ?>
                            <tr>
                                <td class="fw-semibold"><?= format_weekday((int)$sc['weekday']) ?></td>
                                <td><?= format_time($sc['start_time']) ?></td>
                                <td><?= format_time($sc['end_time']) ?></td>
                                <td><?= (int)$sc['slot_duration'] ?> phút</td>
                                <td><?= render_active_badge($sc['status']) ?></td>
                                <td class="text-end">
                                    <button type="button" class="btn btn-soft-danger btn-icon btn-sm"
                                        data-confirm
                                        data-confirm-title="Xóa ca làm việc"
                                        data-confirm-message="Xóa ca <?= format_weekday((int)$sc['weekday']) ?> (<?= format_time($sc['start_time']) ?> - <?= format_time($sc['end_time']) ?>)?"
                                        data-confirm-action="<?= url('admin/doctors/schedules.php?doctor_id=' . $doctor['id']) ?>"
                                        data-confirm-id="<?= (int)$sc['id'] ?>"
                                        data-confirm-intent="delete_schedule">
                                        <i class="bi bi-trash"></i>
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
