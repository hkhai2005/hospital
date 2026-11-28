<section class="py-5 bg-light border-bottom">
    <div class="container">
        <span class="cc-section-badge">Hướng dẫn người bệnh</span>
        <h1 class="cc-section-title">Quy trình đặt lịch & Đi khám tại ClinicCare</h1>
        <p class="text-muted mb-0">Những thông tin cần biết trước khi đặt lịch và đến phòng khám.</p>
    </div>
</section>
<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="cc-card p-4 mb-4">
                    <h2 class="h5 fw-bold text-dark mb-3">1. Hướng dẫn đặt lịch trực tuyến</h2>
                    <ol class="text-secondary d-grid gap-2">
                        <li>Đăng ký hoặc đăng nhập vào tài khoản bệnh nhân ClinicCare.</li>
                        <li>Vào mục <strong>Đặt lịch khám</strong>, chọn chuyên khoa, bác sĩ và ngày khám mong muốn.</li>
                        <li>Chọn một khung giờ còn trống (các khung giờ đã kín sẽ tự động ẩn/vô hiệu hóa để tránh trùng lịch).</li>
                        <li>Nhập lý do khám / triệu chứng ngắn gọn và bấm <strong>Xác nhận đặt lịch</strong>.</li>
                        <li>Theo dõi trạng thái xác nhận tại trang <strong>Lịch khám của tôi</strong>.</li>
                    </ol>
                </div>
                <div class="cc-card p-4">
                    <h2 class="h5 fw-bold text-dark mb-3">2. Lưu ý khi đi khám & Chính sách hủy lịch</h2>
                    <ul class="text-secondary d-grid gap-2 mb-0">
                        <li>Vui lòng có mặt trước giờ hẹn <strong>10–15 phút</strong> để hoàn tất thủ tục tiếp đón.</li>
                        <li>Mang theo CCCD/giấy tờ tùy thân và kết quả khám/đơn thuốc cũ (nếu có).</li>
                        <li>Bệnh nhân có thể tự hủy lịch trực tuyến tối thiểu trước <strong><?= e($settings['cancel_before_hours']) ?> giờ</strong> so với thời điểm khám.</li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="cc-card p-4">
                    <h3 class="h6 fw-bold text-dark mb-3">Giờ làm việc phòng khám</h3>
                    <p class="small text-secondary mb-2"><i class="bi bi-clock text-primary me-2"></i>Thứ 2 – Thứ 7: <?= e($settings['work_start_time']) ?> – <?= e($settings['work_end_time']) ?></p>
                    <p class="small text-secondary mb-3"><i class="bi bi-cup-hot text-primary me-2"></i>Nghỉ trưa: <?= e($settings['lunch_start_time']) ?> – <?= e($settings['lunch_end_time']) ?></p>
                    <a href="<?= url('patient/booking.php') ?>" class="btn btn-primary w-100">Bắt đầu đặt lịch ngay</a>
                </div>
            </div>
        </div>
    </div>
</section>
