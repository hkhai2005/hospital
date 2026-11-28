<h1 class="h4 fw-bold text-dark mb-1 text-center">Đăng nhập tài khoản</h1>
<p class="small text-muted text-center mb-4">Nhập email hoặc tên đăng nhập để truy cập hệ thống ClinicCare.</p>

<form method="POST" class="d-grid gap-3">
    <?= csrf_field() ?>
    <div>
        <label class="form-label">Email hoặc Username <span class="text-danger">*</span></label>
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-person"></i></span>
            <input type="text" name="identity" class="form-control" required placeholder="VD: an.nguyen@demo.vn hoặc admin">
        </div>
    </div>

    <div>
        <label class="form-label">Mật khẩu <span class="text-danger">*</span></label>
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-lock"></i></span>
            <input type="password" id="loginPassword" name="password" class="form-control" required placeholder="Nhập mật khẩu">
            <button type="button" class="btn btn-light border" data-toggle-password="loginPassword" aria-label="Hiện mật khẩu">
                <i class="bi bi-eye"></i>
            </button>
        </div>
    </div>

    <div class="d-flex justify-content-between align-items-center small">
        <div class="form-check">
            <input class="form-check-input" type="checkbox" name="remember" id="rememberMe">
            <label class="form-check-label text-secondary" for="rememberMe">Ghi nhớ đăng nhập</label>
        </div>
        <span class="text-muted">Hỗ trợ: 1900 6868</span>
    </div>

    <button type="submit" class="btn btn-primary btn-lg mt-1"><i class="bi bi-box-arrow-in-right"></i> Đăng nhập</button>
</form>

<div class="text-center small text-muted mt-4 pt-3 border-top">
    Chưa có tài khoản bệnh nhân? <a href="<?= url('auth/register.php') ?>" class="fw-semibold">Đăng ký ngay</a>
</div>
