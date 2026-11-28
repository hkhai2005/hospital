<section class="py-4 py-lg-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-3">
                <?php render_component('patient_portal_nav', ['portalActive' => 'booking', 'patient' => $patient]); ?>
            </div>

            <div class="col-lg-9">
                <div class="mb-4">
                    <h1 class="h4 fw-bold text-dark mb-1">Đặt lịch khám bệnh trực tuyến</h1>
                    <p class="small text-muted mb-0">Thực hiện lần lượt 6 bước bên dưới để đặt lịch nhanh chóng và đảm bảo không trùng khung giờ.</p>
                </div>

                <form id="bookingWizard" method="POST">
                    <?= csrf_field() ?>
                    <input type="hidden" name="specialty_id" id="hiddenSpecialtyId">
                    <input type="hidden" name="doctor_id" id="hiddenDoctorId">
                    <input type="hidden" name="appointment_date" id="hiddenDate">
                    <input type="hidden" name="start_time" id="hiddenStartTime">
                    <input type="hidden" name="end_time" id="hiddenEndTime">

                    <!-- 6-Step Progress Pills -->
                    <div class="cc-booking-stepper">
                        <div class="cc-booking-step-pill active" data-step-pill="1"><span class="step-idx">1</span><span>Chuyên khoa</span></div>
                        <div class="cc-booking-step-pill" data-step-pill="2"><span class="step-idx">2</span><span>Bác sĩ</span></div>
                        <div class="cc-booking-step-pill" data-step-pill="3"><span class="step-idx">3</span><span>Ngày khám</span></div>
                        <div class="cc-booking-step-pill" data-step-pill="4"><span class="step-idx">4</span><span>Giờ trống</span></div>
                        <div class="cc-booking-step-pill" data-step-pill="5"><span class="step-idx">5</span><span>Lý do khám</span></div>
                        <div class="cc-booking-step-pill" data-step-pill="6"><span class="step-idx">6</span><span>Xác nhận</span></div>
                    </div>

                    <div class="cc-card">
                        <div class="cc-card-body">
                            <!-- STEP 1: SPECIALTY -->
                            <div data-step-panel="1">
                                <h2 class="h5 fw-bold text-dark mb-1">Bước 1: Chọn chuyên khoa khám</h2>
                                <p class="small text-muted mb-3">Chọn chuyên khoa phù hợp với nhu cầu thăm khám của bạn.</p>
                                <div class="row g-3 mb-4">
                                    <?php foreach ($specialties as $sp): ?>
                                        <div class="col-sm-6 col-md-4">
                                            <div class="cc-select-card" data-pick-specialty="<?= (int)$sp['id'] ?>">
                                                <div class="d-flex align-items-center gap-2 mb-2">
                                                    <span class="cc-stat-icon cc-icon-primary" style="width:36px;height:36px;font-size:17px;"><i class="bi <?= e($sp['icon']) ?>"></i></span>
                                                    <div class="fw-semibold text-dark"><?= e($sp['specialty_name']) ?></div>
                                                </div>
                                                <div class="small text-muted"><?= (int)$sp['doctor_count'] ?> bác sĩ đang tiếp nhận</div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                                <div class="d-flex justify-content-end">
                                    <button type="button" class="btn btn-primary" data-next-step>Tiếp tục chọn bác sĩ <i class="bi bi-arrow-right"></i></button>
                                </div>
                            </div>

                            <!-- STEP 2: DOCTOR -->
                            <div data-step-panel="2" class="d-none">
                                <h2 class="h5 fw-bold text-dark mb-1">Bước 2: Chọn bác sĩ phụ trách</h2>
                                <p class="small text-muted mb-3">Danh sách bác sĩ đang hoạt động thuộc chuyên khoa bạn vừa chọn.</p>
                                <div id="bookingDoctorList" class="row g-3 mb-4"></div>
                                <div class="d-flex justify-content-between">
                                    <button type="button" class="btn btn-light" data-prev-step><i class="bi bi-arrow-left"></i> Quay lại</button>
                                    <button type="button" class="btn btn-primary" data-next-step>Tiếp tục chọn ngày <i class="bi bi-arrow-right"></i></button>
                                </div>
                            </div>

                            <!-- STEP 3: DATE -->
                            <div data-step-panel="3" class="d-none">
                                <h2 class="h5 fw-bold text-dark mb-1">Bước 3: Chọn ngày khám</h2>
                                <p class="small text-muted mb-3">Chỉ cho phép chọn ngày từ hôm nay trở đi (Thứ 2 – Thứ 7).</p>
                                <div class="row g-3 mb-4">
                                    <div class="col-md-6">
                                        <label class="form-label">Ngày khám mong muốn <span class="text-danger">*</span></label>
                                        <input type="date" id="bookingDateInput" class="form-control form-control-lg" min="<?= date('Y-m-d') ?>" value="<?= date('Y-m-d', strtotime('+1 day')) ?>">
                                    </div>
                                    <div class="col-md-6">
                                        <div class="p-3 rounded-3 bg-light border small text-secondary h-100 d-flex align-items-center">
                                            <div><i class="bi bi-info-circle text-primary me-1"></i> Phòng khám làm việc từ <strong>08:00 – 12:00</strong> và <strong>13:30 – 17:30</strong>. Hệ thống sẽ hiển thị chính xác khung giờ còn trống ở bước tiếp theo.</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <button type="button" class="btn btn-light" data-prev-step><i class="bi bi-arrow-left"></i> Quay lại</button>
                                    <button type="button" class="btn btn-primary" data-next-step>Tiếp tục chọn giờ <i class="bi bi-arrow-right"></i></button>
                                </div>
                            </div>

                            <!-- STEP 4: TIME SLOTS -->
                            <div data-step-panel="4" class="d-none">
                                <h2 class="h5 fw-bold text-dark mb-1">Bước 4: Chọn khung giờ còn trống</h2>
                                <p class="small text-muted mb-3">Mỗi khung giờ kéo dài 30 phút. Khung giờ gạch ngang đã có bệnh nhân khác đặt.</p>
                                <div id="bookingSlotGrid" class="cc-slot-grid mb-4"></div>
                                <div class="d-flex justify-content-between">
                                    <button type="button" class="btn btn-light" data-prev-step><i class="bi bi-arrow-left"></i> Quay lại</button>
                                    <button type="button" class="btn btn-primary" data-next-step>Tiếp tục nhập lý do <i class="bi bi-arrow-right"></i></button>
                                </div>
                            </div>

                            <!-- STEP 5: REASON -->
                            <div data-step-panel="5" class="d-none">
                                <h2 class="h5 fw-bold text-dark mb-1">Bước 5: Nhập lý do khám / Triệu chứng</h2>
                                <p class="small text-muted mb-3">Mô tả ngắn gọn tình trạng sức khỏe để bác sĩ chuẩn bị tốt nhất cho buổi khám.</p>
                                <div class="mb-4">
                                    <label class="form-label">Lý do khám <span class="text-danger">*</span></label>
                                    <textarea id="bookingReasonInput" name="reason" rows="4" class="form-control" placeholder="VD: Đau đầu nhẹ vào buổi sáng, kiểm tra huyết áp định kỳ..."></textarea>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <button type="button" class="btn btn-light" data-prev-step><i class="bi bi-arrow-left"></i> Quay lại</button>
                                    <button type="button" class="btn btn-primary" data-next-step>Xem lại & Xác nhận <i class="bi bi-arrow-right"></i></button>
                                </div>
                            </div>

                            <!-- STEP 6: CONFIRM -->
                            <div data-step-panel="6" class="d-none">
                                <h2 class="h5 fw-bold text-dark mb-1">Bước 6: Xác nhận thông tin đặt lịch</h2>
                                <p class="small text-muted mb-3">Vui lòng kiểm tra kỹ thông tin trước khi hoàn tất đặt lịch khám.</p>
                                <div class="p-4 rounded-3 bg-light border mb-4">
                                    <div class="row g-3 small">
                                        <div class="col-sm-6"><span class="text-muted d-block">Bệnh nhân</span><strong><?= e($patient['full_name']) ?> (<?= e($patient['patient_code']) ?>)</strong></div>
                                        <div class="col-sm-6"><span class="text-muted d-block">Số điện thoại</span><strong><?= e($patient['phone']) ?></strong></div>
                                        <div class="col-sm-6"><span class="text-muted d-block">Chuyên khoa</span><strong id="sumSpecialty" class="text-primary">—</strong></div>
                                        <div class="col-sm-6"><span class="text-muted d-block">Bác sĩ phụ trách</span><strong id="sumDoctor">—</strong></div>
                                        <div class="col-sm-6"><span class="text-muted d-block">Ngày khám</span><strong id="sumDate">—</strong></div>
                                        <div class="col-sm-6"><span class="text-muted d-block">Khung giờ</span><strong id="sumTime" class="text-primary">—</strong></div>
                                        <div class="col-12 border-top pt-2"><span class="text-muted d-block">Lý do khám</span><strong id="sumReason">—</strong></div>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <button type="button" class="btn btn-light" data-prev-step><i class="bi bi-arrow-left"></i> Chỉnh sửa</button>
                                    <button type="submit" class="btn btn-primary btn-lg"><i class="bi bi-check2-circle"></i> Xác nhận đặt lịch khám</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<script>
window.CC_BOOKING_DATA = {
    specialties: <?= json_encode($specialties, JSON_UNESCAPED_UNICODE) ?>,
    doctors: <?= json_encode($doctors, JSON_UNESCAPED_UNICODE) ?>,
    bookedMap: <?= json_encode($bookedMap, JSON_UNESCAPED_UNICODE) ?>,
    preselectedDoctorId: <?= (int)$preselectedDoctorId ?>
};
</script>
