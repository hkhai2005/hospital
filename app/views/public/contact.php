<section class="py-5 bg-light border-bottom">
    <div class="container">
        <span class="cc-section-badge">Liên hệ & Hỗ trợ</span>
        <h1 class="cc-section-title">Kết nối với <?= e($settings['clinic_name']) ?></h1>
        <p class="text-muted mb-0">Chúng tôi sẵn sàng giải đáp thắc mắc về lịch khám, chuyên khoa và dịch vụ phòng khám.</p>
    </div>
</section>
<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-5">
                <div class="cc-card p-4 h-100 d-grid gap-3 align-content-start">
                    <h2 class="h5 fw-bold text-dark">Thông tin liên hệ</h2>
                    <div class="d-flex gap-3"><span class="cc-stat-icon cc-icon-primary"><i class="bi bi-geo-alt"></i></span><div><div class="fw-semibold">Địa chỉ</div><div class="small text-muted"><?= e($settings['clinic_address']) ?></div></div></div>
                    <div class="d-flex gap-3"><span class="cc-stat-icon cc-icon-teal"><i class="bi bi-telephone"></i></span><div><div class="fw-semibold">Hotline đặt khám</div><div class="small text-muted"><?= e($settings['clinic_phone']) ?></div></div></div>
                    <div class="d-flex gap-3"><span class="cc-stat-icon cc-icon-info"><i class="bi bi-envelope"></i></span><div><div class="fw-semibold">Email</div><div class="small text-muted"><?= e($settings['clinic_email']) ?></div></div></div>
                    <div class="d-flex gap-3"><span class="cc-stat-icon cc-icon-success"><i class="bi bi-clock"></i></span><div><div class="fw-semibold">Giờ làm việc</div><div class="small text-muted">Thứ 2 – Thứ 7: <?= e($settings['work_start_time']) ?> – <?= e($settings['work_end_time']) ?></div></div></div>
                </div>
            </div>
            <div class="col-lg-7">
                <div class="cc-card p-4">
                    <h2 class="h5 fw-bold text-dark mb-3">Gửi yêu cầu hỗ trợ</h2>
                    <form method="POST" class="row g-3">
                        <?= csrf_field() ?>
                        <div class="col-md-6"><label class="form-label">Họ và tên <span class="text-danger">*</span></label><input type="text" name="name" class="form-control" required placeholder="Nguyễn Văn A"></div>
                        <div class="col-md-6"><label class="form-label">Số điện thoại <span class="text-danger">*</span></label><input type="tel" name="phone" class="form-control" required placeholder="09xxxxxxxx"></div>
                        <div class="col-12"><label class="form-label">Email</label><input type="email" name="email" class="form-control" placeholder="email@example.com"></div>
                        <div class="col-12"><label class="form-label">Nội dung cần tư vấn <span class="text-danger">*</span></label><textarea name="message" rows="4" class="form-control" required placeholder="Nhập nội dung câu hỏi của bạn..."></textarea></div>
                        <div class="col-12"><button type="submit" class="btn btn-primary"><i class="bi bi-send"></i> Gửi yêu cầu</button></div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
