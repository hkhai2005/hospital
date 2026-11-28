<?php
render_component('page_header', [
    'title'       => $doctor['degree'] . ' ' . $doctor['full_name'],
    'subtitle'    => 'Mã bác sĩ ' . $doctor['doctor_code'] . ' • Chuyên khoa ' . $doctor['specialty_name'],
    'breadcrumbs' => [
        ['label' => 'Quản trị', 'url' => url('admin/dashboard.php')],
        ['label' => 'Bác sĩ', 'url' => url('admin/doctors/index.php')],
        ['label' => $doctor['doctor_code']],
    ],
    'actions'     => '<a href="' . url('admin/doctors/schedules.php?doctor_id=' . $doctor['id']) . '" class="btn btn-soft-primary btn-sm"><i class="bi bi-clock"></i> Quản lý lịch làm việc</a>'
        . '<a href="' . url('admin/doctors/edit.php?id=' . $doctor['id']) . '" class="btn btn-primary btn-sm"><i class="bi bi-pencil"></i> Chỉnh sửa</a>',
]);
?>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="cc-card">
            <div class="cc-card-body text-center border-bottom">
                <?= render_avatar($doctor['avatar'], $doctor['full_name'], 'xl') ?>
                <h5 class="fw-bold text-dark mt-3 mb-1"><?= e($doctor['degree']) ?> <?= e($doctor['full_name']) ?></h5>
                <div class="mb-2"><span class="cc-badge cc-badge-primary"><?= e($doctor['specialty_name']) ?></span></div>
                <?= render_active_badge($doctor['status']) ?>
            </div>
            <div class="cc-card-body">
                <dl class="row mb-3 small g-2">
                    <dt class="col-5 text-muted">Mã bác sĩ</dt><dd class="col-7 text-end fw-medium"><?= e($doctor['doctor_code']) ?></dd>
                    <dt class="col-5 text-muted">Kinh nghiệm</dt><dd class="col-7 text-end fw-medium"><?= (int)$doctor['experience_years'] ?> năm</dd>
                    <dt class="col-5 text-muted">Giới tính</dt><dd class="col-7 text-end fw-medium"><?= format_gender($doctor['gender']) ?></dd>
                    <dt class="col-5 text-muted">Điện thoại</dt><dd class="col-7 text-end fw-medium"><?= e($doctor['phone']) ?></dd>
                    <dt class="col-5 text-muted">Email</dt><dd class="col-7 text-end fw-medium text-break"><?= e($doctor['email']) ?></dd>
                </dl>
                <div class="small text-secondary pt-2 border-top"><?= e($doctor['description']) ?></div>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="cc-card mb-4">
            <div class="cc-card-header">
                <h2 class="cc-card-title"><i class="bi bi-clock text-primary"></i> Lịch làm việc định kỳ</h2>
                <a href="<?= url('admin/doctors/schedules.php?doctor_id=' . $doctor['id']) ?>" class="small fw-medium">Cập nhật ca làm việc</a>
            </div>
            <div class="cc-table-wrap">
                <table class="cc-table">
                    <thead><tr><th>Thứ</th><th>Khung giờ</th><th>Thời lượng slot</th><th>Trạng thái</th></tr></thead>
                    <tbody>
                        <?php foreach ($schedules as $sc): ?>
                            <tr>
                                <td class="fw-semibold"><?= format_weekday((int)$sc['weekday']) ?></td>
                                <td><?= format_time($sc['start_time']) ?> – <?= format_time($sc['end_time']) ?></td>
                                <td><?= (int)$sc['slot_duration'] ?> phút</td>
                                <td><?= render_active_badge($sc['status']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="cc-card">
            <div class="cc-card-header">
                <h2 class="cc-card-title"><i class="bi bi-calendar2-check text-primary"></i> Lịch khám gần đây</h2>
                <a href="<?= url('admin/appointments/by_doctor.php?doctor_id=' . $doctor['id']) ?>" class="small fw-medium">Xem lịch theo bác sĩ</a>
            </div>
            <div class="cc-table-wrap">
                <table class="cc-table">
                    <thead><tr><th>Mã lịch</th><th>Bệnh nhân</th><th>Ngày giờ</th><th>Trạng thái</th></tr></thead>
                    <tbody>
                        <?php foreach ($appointments as $a): ?>
                            <tr>
                                <td><a href="<?= url('admin/appointments/detail.php?id=' . $a['id']) ?>" class="cc-code"><?= e($a['appointment_code']) ?></a></td>
                                <td class="fw-medium"><?= e($a['patient_name']) ?></td>
                                <td><?= format_date($a['appointment_date']) ?> • <?= format_time($a['start_time']) ?></td>
                                <td><?= render_status_badge($a['status']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
