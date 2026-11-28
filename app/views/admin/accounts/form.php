<?php
$isEdit = ($mode ?? 'create') === 'edit';
render_component('page_header', [
    'title'       => $isEdit ? 'Chỉnh sửa tài khoản: ' . $account['username'] : 'Tạo tài khoản hệ thống mới',
    'breadcrumbs' => [
        ['label' => 'Quản trị', 'url' => url('admin/dashboard.php')],
        ['label' => 'Tài khoản', 'url' => url('admin/accounts/index.php')],
        ['label' => $isEdit ? 'Chỉnh sửa' : 'Tạo mới'],
    ],
    'actions'     => '<a href="' . url('admin/accounts/index.php') . '" class="btn btn-light btn-sm"><i class="bi bi-arrow-left"></i> Quay lại</a>',
]);
?>

<form method="POST" class="row g-4">
    <?= csrf_field() ?>
    <div class="col-lg-7">
        <div class="cc-card">
            <div class="cc-card-header"><h2 class="cc-card-title"><i class="bi bi-shield-lock text-primary"></i> Thông tin tài khoản</h2></div>
            <div class="cc-card-body row g-3">
                <div class="col-md-6">
                    <label class="form-label">Username <span class="text-danger">*</span></label>
                    <input type="text" name="username" class="form-control" required value="<?= e($account['username']) ?>" <?= $isEdit ? 'readonly' : '' ?>>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Email <span class="text-danger">*</span></label>
                    <input type="email" name="email" class="form-control" required value="<?= e($account['email']) ?>">
                </div>
                <div class="col-12">
                    <label class="form-label">Họ tên hiển thị <span class="text-danger">*</span></label>
                    <input type="text" name="full_name" class="form-control" required value="<?= e($account['full_name']) ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Vai trò phân quyền</label>
                    <select name="role" class="form-select">
                        <option value="admin" <?= $account['role'] === 'admin' ? 'selected' : '' ?>>Admin (Toàn quyền)</option>
                        <option value="staff" <?= $account['role'] === 'staff' ? 'selected' : '' ?>>Staff (Nhân viên phòng khám)</option>
                        <option value="patient" <?= $account['role'] === 'patient' ? 'selected' : '' ?>>Patient (Bệnh nhân)</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Trạng thái</label>
                    <select name="status" class="form-select">
                        <option value="active" <?= $account['status'] === 'active' ? 'selected' : '' ?>>Hoạt động</option>
                        <option value="locked" <?= $account['status'] === 'locked' ? 'selected' : '' ?>>Đã khóa</option>
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label"><?= $isEdit ? 'Đổi mật khẩu mới (để trống nếu giữ nguyên)' : 'Mật khẩu <span class="text-danger">*</span>' ?></label>
                    <input type="password" name="password" class="form-control" <?= $isEdit ? '' : 'required' ?> minlength="6" placeholder="Tối thiểu 6 ký tự">
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="cc-card mb-3">
            <div class="cc-card-header"><h2 class="cc-card-title"><i class="bi bi-info-circle text-primary"></i> Quyền hạn theo vai trò</h2></div>
            <div class="cc-card-body small text-secondary d-grid gap-2">
                <div><strong>Admin:</strong> Quản trị toàn bộ hệ thống, bao gồm Tài khoản và Cài đặt phòng khám.</div>
                <div><strong>Staff:</strong> Quản lý bệnh nhân, bác sĩ, chuyên khoa, lịch khám, hồ sơ bệnh án và xem thống kê.</div>
                <div><strong>Patient:</strong> Chỉ truy cập Cổng bệnh nhân và thao tác trên dữ liệu cá nhân.</div>
            </div>
        </div>
        <div class="cc-card">
            <div class="cc-card-body d-grid gap-2">
                <button type="submit" class="btn btn-primary"><i class="bi bi-check2-circle"></i> <?= $isEdit ? 'Lưu thay đổi' : 'Tạo tài khoản' ?></button>
                <a href="<?= url('admin/accounts/index.php') ?>" class="btn btn-light">Hủy bỏ</a>
            </div>
        </div>
    </div>
</form>
