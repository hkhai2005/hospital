<?php
$isEdit = ($mode ?? 'create') === 'edit';
render_component('page_header', [
    'title'       => $isEdit ? 'Chỉnh sửa thông tin bệnh nhân' : 'Thêm bệnh nhân mới',
    'subtitle'    => $isEdit ? 'Cập nhật hồ sơ hành chính và ghi chú cho ' . $patient['full_name'] : 'Tạo hồ sơ bệnh nhân mới kèm tài khoản đăng nhập cổng bệnh nhân.',
    'breadcrumbs' => [
        ['label' => 'Quản trị', 'url' => url('admin/dashboard.php')],
        ['label' => 'Bệnh nhân', 'url' => url('admin/patients/index.php')],
        ['label' => $isEdit ? 'Chỉnh sửa' : 'Thêm mới'],
    ],
    'actions'     => '<a href="' . url('admin/patients/index.php') . '" class="btn btn-light btn-sm"><i class="bi bi-arrow-left"></i> Quay lại</a>',
]);
?>

<form method="POST" class="row g-4">
    <?= csrf_field() ?>
    <div class="col-lg-8">
        <div class="cc-card">
            <div class="cc-card-header">
                <h2 class="cc-card-title"><i class="bi bi-person-lines-fill text-primary"></i> Thông tin cá nhân</h2>
            </div>
            <div class="cc-card-body">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Mã bệnh nhân</label>
                        <input type="text" class="form-control bg-light" value="<?= e($patient['patient_code']) ?>" readonly>
                    </div>
                    <div class="col-md-8">
                        <label class="form-label">Họ và tên <span class="text-danger">*</span></label>
                        <input type="text" name="full_name" class="form-control" required value="<?= e($patient['full_name']) ?>" placeholder="Nguyễn Văn A">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Ngày sinh <span class="text-danger">*</span></label>
                        <input type="date" name="date_of_birth" class="form-control" required value="<?= e($patient['date_of_birth']) ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Giới tính <span class="text-danger">*</span></label>
                        <select name="gender" class="form-select" required>
                            <option value="male" <?= $patient['gender'] === 'male' ? 'selected' : '' ?>>Nam</option>
                            <option value="female" <?= $patient['gender'] === 'female' ? 'selected' : '' ?>>Nữ</option>
                            <option value="other" <?= $patient['gender'] === 'other' ? 'selected' : '' ?>>Khác</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Số điện thoại <span class="text-danger">*</span></label>
                        <input type="tel" name="phone" class="form-control" required value="<?= e($patient['phone']) ?>" placeholder="09xxxxxxxx">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Email <span class="text-danger">*</span></label>
                        <input type="email" name="email" class="form-control" required value="<?= e($patient['email']) ?>" placeholder="benhnhan@email.com">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Trạng thái tài khoản</label>
                        <select name="status" class="form-select">
                            <option value="active" <?= $patient['status'] === 'active' ? 'selected' : '' ?>>Hoạt động</option>
                            <option value="locked" <?= $patient['status'] === 'locked' ? 'selected' : '' ?>>Đã khóa</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Địa chỉ liên hệ</label>
                        <input type="text" name="address" class="form-control" value="<?= e($patient['address']) ?>" placeholder="Số nhà, tên đường, quận/huyện, tỉnh/thành phố">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Ghi chú y tế / Lưu ý (tiền sử dị ứng, bệnh nền...)</label>
                        <textarea name="notes" rows="3" class="form-control" placeholder="Nhập ghi chú liên quan..."><?= e($patient['notes'] ?? '') ?></textarea>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="cc-card mb-3">
            <div class="cc-card-header">
                <h2 class="cc-card-title"><i class="bi bi-key text-primary"></i> Tài khoản đăng nhập</h2>
            </div>
            <div class="cc-card-body">
                <?php if (!$isEdit): ?>
                    <div class="mb-3">
                        <label class="form-label">Tên đăng nhập (Username) <span class="text-danger">*</span></label>
                        <input type="text" name="username" class="form-control" required placeholder="nguyenvana">
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Mật khẩu khởi tạo <span class="text-danger">*</span></label>
                        <input type="password" name="password" class="form-control" required minlength="6" placeholder="Tối thiểu 6 ký tự">
                    </div>
                    <div class="small text-muted">Mật khẩu sẽ được mã hóa an toàn bằng <code>password_hash</code>.</div>
                <?php else: ?>
                    <p class="small text-muted mb-3">Tài khoản đăng nhập của bệnh nhân đang liên kết với email <strong><?= e($patient['email']) ?></strong>.</p>
                    <a href="<?= url('admin/accounts/index.php?q=' . urlencode($patient['email'])) ?>" class="btn btn-light btn-sm w-100">
                        <i class="bi bi-shield-lock"></i> Quản lý mật khẩu tại Tài khoản
                    </a>
                <?php endif; ?>
            </div>
        </div>

        <div class="cc-card">
            <div class="cc-card-body d-grid gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check2-circle"></i> <?= $isEdit ? 'Lưu thay đổi' : 'Tạo hồ sơ bệnh nhân' ?>
                </button>
                <a href="<?= url('admin/patients/index.php') ?>" class="btn btn-light">Hủy bỏ</a>
            </div>
        </div>
    </div>
</form>
