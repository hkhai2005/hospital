<?php
render_component('page_header', [
    'title'       => 'Cài đặt hệ thống phòng khám',
    'subtitle'    => 'Cấu hình thông tin liên hệ, khung giờ làm việc chuẩn và quy tắc đặt/hủy lịch khám.',
    'breadcrumbs' => [
        ['label' => 'Quản trị', 'url' => url('admin/dashboard.php')],
        ['label' => 'Cài đặt'],
    ],
]);
?>

<form method="POST" class="row g-4">
    <?= csrf_field() ?>
    <div class="col-lg-6">
        <div class="cc-card h-100">
            <div class="cc-card-header"><h2 class="cc-card-title"><i class="bi bi-building text-primary"></i> Thông tin phòng khám</h2></div>
            <div class="cc-card-body d-grid gap-3">
                <div>
                    <label class="form-label">Tên phòng khám</label>
                    <input type="text" name="clinic_name" class="form-control" value="<?= e($settings['clinic_name']) ?>" required>
                </div>
                <div class="row g-2">
                    <div class="col-md-6">
                        <label class="form-label">Số điện thoại / Hotline</label>
                        <input type="text" name="clinic_phone" class="form-control" value="<?= e($settings['clinic_phone']) ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Email liên hệ</label>
                        <input type="email" name="clinic_email" class="form-control" value="<?= e($settings['clinic_email']) ?>" required>
                    </div>
                </div>
                <div>
                    <label class="form-label">Địa chỉ phòng khám</label>
                    <input type="text" name="clinic_address" class="form-control" value="<?= e($settings['clinic_address']) ?>" required>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="cc-card h-100">
            <div class="cc-card-header"><h2 class="cc-card-title"><i class="bi bi-clock text-primary"></i> Khung giờ làm việc & Quy tắc lịch khám</h2></div>
            <div class="cc-card-body d-grid gap-3">
                <div class="row g-2">
                    <div class="col-6">
                        <label class="form-label">Giờ mở cửa</label>
                        <input type="time" name="work_start_time" class="form-control" value="<?= e($settings['work_start_time']) ?>" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label">Giờ đóng cửa</label>
                        <input type="time" name="work_end_time" class="form-control" value="<?= e($settings['work_end_time']) ?>" required>
                    </div>
                </div>
                <div class="row g-2">
                    <div class="col-6">
                        <label class="form-label">Nghỉ trưa từ</label>
                        <input type="time" name="lunch_start_time" class="form-control" value="<?= e($settings['lunch_start_time']) ?>">
                    </div>
                    <div class="col-6">
                        <label class="form-label">Nghỉ trưa đến</label>
                        <input type="time" name="lunch_end_time" class="form-control" value="<?= e($settings['lunch_end_time']) ?>">
                    </div>
                </div>
                <div class="row g-2">
                    <div class="col-6">
                        <label class="form-label">Thời lượng slot mặc định (phút)</label>
                        <input type="number" name="default_slot_duration" min="10" max="120" class="form-control" value="<?= e($settings['default_slot_duration']) ?>">
                    </div>
                    <div class="col-6">
                        <label class="form-label">Hạn BN tự hủy lịch trước (giờ)</label>
                        <input type="number" name="cancel_before_hours" min="1" max="72" class="form-control" value="<?= e($settings['cancel_before_hours']) ?>">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 d-flex justify-content-end">
        <button type="submit" class="btn btn-primary"><i class="bi bi-check2-circle"></i> Lưu cấu hình hệ thống</button>
    </div>
</form>
