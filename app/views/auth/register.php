<h1 class="h4 fw-bold text-dark mb-1 text-center">Đăng ký tài khoản bệnh nhân</h1>
<p class="small text-muted text-center mb-4">Tạo tài khoản miễn phí để đặt lịch khám và theo dõi hồ sơ sức khỏe trực tuyến.</p>

<form method="POST" class="row g-3">
    <?= csrf_field() ?>
    <div class="col-md-6">
        <label class="form-label">Họ và tên <span class="text-danger">*</span></label>
        <input type="text" name="full_name" class="form-control" required placeholder="Nguyễn Văn A">
    </div>
    <div class="col-md-6">
        <label class="form-label">Số điện thoại <span class="text-danger">*</span></label>
        <input type="tel" name="phone" class="form-control" required pattern="[0-9]{10,11}" placeholder="0912345678">
    </div>
    <div class="col-md-6">
        <label class="form-label">Email <span class="text-danger">*</span></label>
        <input type="email" name="email" class="form-control" required placeholder="email@example.com">
    </div>
    <div class="col-md-6">
        <label class="form-label">Tên đăng nhập (Username) <span class="text-danger">*</span></label>
        <input type="text" name="username" class="form-control" required minlength="4" placeholder="nguyenvana">
    </div>
    <div class="col-md-6">
        <label class="form-label">Ngày sinh <span class="text-danger">*</span></label>
        <input type="date" name="date_of_birth" class="form-control" required max="<?= date('Y-m-d') ?>">
    </div>
    <div class="col-md-6">
        <label class="form-label">Giới tính <span class="text-danger">*</span></label>
        <select name="gender" class="form-select" required>
            <option value="male">Nam</option>
            <option value="female">Nữ</option>
            <option value="other">Khác</option>
        </select>
    </div>
    <div class="col-12">
        <label class="form-label">Địa chỉ</label>
        <input type="text" name="address" class="form-control" placeholder="Số nhà, đường, quận/huyện, thành phố">
    </div>
    <div class="col-md-6">
        <label class="form-label">Mật khẩu <span class="text-danger">*</span></label>
        <div class="input-group">
            <input type="password" id="regPassword" name="password" class="form-control" required minlength="6" placeholder="Tối thiểu 6 ký tự">
            <button type="button" class="btn btn-light border" data-toggle-password="regPassword"><i class="bi bi-eye"></i></button>
        </div>
    </div>
    <div class="col-md-6">
        <label class="form-label">Xác nhận mật khẩu <span class="text-danger">*</span></label>
        <div class="input-group">
            <input type="password" id="regConfirm" name="confirm_password" class="form-control" required minlength="6" placeholder="Nhập lại mật khẩu">
            <button type="button" class="btn btn-light border" data-toggle-password="regConfirm"><i class="bi bi-eye"></i></button>
        </div>
    </div>
    <div class="col-12 mt-2">
        <button type="submit" class="btn btn-primary btn-lg w-100"><i class="bi bi-person-check"></i> Tạo tài khoản bệnh nhân</button>
    </div>
</form>

<div class="text-center small text-muted mt-4 pt-3 border-top">
    Đã có tài khoản? <a href="<?= url('auth/login.php') ?>" class="fw-semibold">Đăng nhập ngay</a>
</div>
