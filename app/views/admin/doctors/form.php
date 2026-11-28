<?php
$isEdit = ($mode ?? 'create') === 'edit';
render_component('page_header', [
    'title'       => $isEdit ? 'Chỉnh sửa thông tin bác sĩ' : 'Thêm bác sĩ mới',
    'breadcrumbs' => [
        ['label' => 'Quản trị', 'url' => url('admin/dashboard.php')],
        ['label' => 'Bác sĩ', 'url' => url('admin/doctors/index.php')],
        ['label' => $isEdit ? 'Chỉnh sửa' : 'Thêm mới'],
    ],
    'actions'     => '<a href="' . url('admin/doctors/index.php') . '" class="btn btn-light btn-sm"><i class="bi bi-arrow-left"></i> Quay lại</a>',
]);
?>

<form method="POST" enctype="multipart/form-data" class="row g-4">
    <?= csrf_field() ?>
    <div class="col-lg-8">
        <div class="cc-card">
            <div class="cc-card-header">
                <h2 class="cc-card-title"><i class="bi bi-person-vcard text-primary"></i> Hồ sơ bác sĩ</h2>
            </div>
            <div class="cc-card-body">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Mã bác sĩ</label>
                        <input type="text" class="form-control bg-light" value="<?= e($doctor['doctor_code']) ?>" readonly>
                    </div>
                    <div class="col-md-8">
                        <label class="form-label">Họ và tên <span class="text-danger">*</span></label>
                        <input type="text" name="full_name" class="form-control" required value="<?= e($doctor['full_name']) ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Chuyên khoa <span class="text-danger">*</span></label>
                        <select name="specialty_id" class="form-select" required>
                            <?php foreach ($specialties as $sp): ?>
                                <option value="<?= (int)$sp['id'] ?>" <?= (int)$doctor['specialty_id'] === (int)$sp['id'] ? 'selected' : '' ?>><?= e($sp['specialty_name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Trình độ <span class="text-danger">*</span></label>
                        <input type="text" name="degree" class="form-control" required value="<?= e($doctor['degree']) ?>" placeholder="ThS. BS / BS. CKII">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Số năm KN</label>
                        <input type="number" name="experience_years" min="0" max="60" class="form-control" value="<?= (int)$doctor['experience_years'] ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Giới tính</label>
                        <select name="gender" class="form-select">
                            <option value="male" <?= $doctor['gender'] === 'male' ? 'selected' : '' ?>>Nam</option>
                            <option value="female" <?= $doctor['gender'] === 'female' ? 'selected' : '' ?>>Nữ</option>
                            <option value="other" <?= $doctor['gender'] === 'other' ? 'selected' : '' ?>>Khác</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Ngày sinh</label>
                        <input type="date" name="date_of_birth" class="form-control" value="<?= e($doctor['date_of_birth']) ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Trạng thái làm việc</label>
                        <select name="status" class="form-select">
                            <option value="active" <?= $doctor['status'] === 'active' ? 'selected' : '' ?>>Hoạt động</option>
                            <option value="inactive" <?= $doctor['status'] === 'inactive' ? 'selected' : '' ?>>Ngừng hoạt động</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Số điện thoại <span class="text-danger">*</span></label>
                        <input type="tel" name="phone" class="form-control" required value="<?= e($doctor['phone']) ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Email công việc <span class="text-danger">*</span></label>
                        <input type="email" name="email" class="form-control" required value="<?= e($doctor['email']) ?>">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Giới thiệu & Quá trình công tác</label>
                        <textarea name="description" rows="4" class="form-control" placeholder="Mô tả kinh nghiệm, lĩnh vực thế mạnh của bác sĩ..."><?= e($doctor['description']) ?></textarea>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="cc-card mb-3">
            <div class="cc-card-header">
                <h2 class="cc-card-title"><i class="bi bi-image text-primary"></i> Ảnh đại diện</h2>
            </div>
            <div class="cc-card-body text-center">
                <img id="avatarPreview" src="<?= url($doctor['avatar']) ?>" alt="Preview" class="cc-avatar cc-avatar-xl mb-3">
                <input type="file" name="avatar" accept="image/jpeg,image/png,image/webp" class="form-control form-control-sm" data-avatar-input data-avatar-preview="avatarPreview">
                <div class="small text-muted mt-2">Hỗ trợ JPG, PNG, WEBP. Tối đa 2MB.</div>
            </div>
        </div>

        <div class="cc-card">
            <div class="cc-card-body d-grid gap-2">
                <button type="submit" class="btn btn-primary"><i class="bi bi-check2-circle"></i> <?= $isEdit ? 'Lưu thay đổi' : 'Thêm bác sĩ' ?></button>
                <a href="<?= url('admin/doctors/index.php') ?>" class="btn btn-light">Hủy bỏ</a>
            </div>
        </div>
    </div>
</form>
