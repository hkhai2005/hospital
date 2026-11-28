<section class="py-4 py-lg-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-3">
                <?php render_component('patient_portal_nav', ['portalActive' => 'profile', 'patient' => $patient]); ?>
            </div>
            <div class="col-lg-9">
                <h1 class="h4 fw-bold text-dark mb-1">Hồ sơ cá nhân</h1>
                <p class="small text-muted mb-4">Cập nhật thông tin liên hệ và bảo mật tài khoản bệnh nhân.</p>

                <!-- Personal Info Form -->
                <div class="cc-card mb-4">
                    <div class="cc-card-header"><h2 class="cc-card-title"><i class="bi bi-person-lines-fill text-primary"></i> Thông tin hành chính</h2></div>
                    <div class="cc-card-body">
                        <form method="POST" class="row g-3">
                            <?= csrf_field() ?>
                            <input type="hidden" name="form_type" value="profile">
                            <div class="col-md-4">
                                <label class="form-label">Mã bệnh nhân</label>
                                <input type="text" class="form-control bg-light" value="<?= e($patient['patient_code']) ?>" readonly>
                            </div>
                            <div class="col-md-8">
                                <label class="form-label">Họ và tên <span class="text-danger">*</span></label>
                                <input type="text" name="full_name" class="form-control" required value="<?= e($patient['full_name']) ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Ngày sinh</label>
                                <input type="date" name="date_of_birth" class="form-control" value="<?= e($patient['date_of_birth']) ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Giới tính</label>
                                <select name="gender" class="form-select">
                                    <option value="male" <?= $patient['gender'] === 'male' ? 'selected' : '' ?>>Nam</option>
                                    <option value="female" <?= $patient['gender'] === 'female' ? 'selected' : '' ?>>Nữ</option>
                                    <option value="other" <?= $patient['gender'] === 'other' ? 'selected' : '' ?>>Khác</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Số điện thoại <span class="text-danger">*</span></label>
                                <input type="tel" name="phone" class="form-control" required value="<?= e($patient['phone']) ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control bg-light" value="<?= e($patient['email']) ?>" readonly>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Địa chỉ</label>
                                <input type="text" name="address" class="form-control" value="<?= e($patient['address']) ?>">
                            </div>
                            <div class="col-12 d-flex justify-content-end">
                                <button type="submit" class="btn btn-primary"><i class="bi bi-check2-circle"></i> Lưu thông tin</button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Change Password Form -->
                <div class="cc-card">
                    <div class="cc-card-header"><h2 class="cc-card-title"><i class="bi bi-shield-lock text-primary"></i> Đổi mật khẩu</h2></div>
                    <div class="cc-card-body">
                        <form method="POST" class="row g-3">
                            <?= csrf_field() ?>
                            <input type="hidden" name="form_type" value="password">
                            <div class="col-md-4">
                                <label class="form-label">Mật khẩu hiện tại <span class="text-danger">*</span></label>
                                <input type="password" name="current_password" class="form-control" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Mật khẩu mới <span class="text-danger">*</span></label>
                                <input type="password" name="new_password" class="form-control" required minlength="6">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Xác nhận mật khẩu mới <span class="text-danger">*</span></label>
                                <input type="password" name="confirm_password" class="form-control" required minlength="6">
                            </div>
                            <div class="col-12 d-flex justify-content-end">
                                <button type="submit" class="btn btn-outline-primary"><i class="bi bi-key"></i> Cập nhật mật khẩu</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
