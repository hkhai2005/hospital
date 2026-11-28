<section class="py-5 bg-light border-bottom">
    <div class="container">
        <span class="cc-section-badge">Đội ngũ y bác sĩ</span>
        <h1 class="cc-section-title">Tìm kiếm bác sĩ chuyên khoa</h1>
        <p class="text-muted mb-4">Tra cứu thông tin chuyên môn, kinh nghiệm và đặt lịch khám trực tiếp với bác sĩ bạn tin tưởng.</p>

        <form method="GET" class="cc-card p-3">
            <div class="row g-2 align-items-end">
                <div class="col-md-5">
                    <label class="form-label">Tìm theo tên bác sĩ</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-search"></i></span>
                        <input type="text" name="q" value="<?= e($filters['q']) ?>" class="form-control" placeholder="Nhập tên bác sĩ...">
                    </div>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Lọc theo chuyên khoa</label>
                    <select name="specialty_id" class="form-select">
                        <option value="0">Tất cả chuyên khoa</option>
                        <?php foreach ($specialties as $sp): ?>
                            <option value="<?= (int)$sp['id'] ?>" <?= $filters['specialtyId'] === (int)$sp['id'] ? 'selected' : '' ?>><?= e($sp['specialty_name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-grow-1"><i class="bi bi-search"></i> Tìm kiếm</button>
                    <a href="<?= url('public/doctors.php') ?>" class="btn btn-light"><i class="bi bi-arrow-counterclockwise"></i></a>
                </div>
            </div>
        </form>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <?php if (empty($doctors)): ?>
            <div class="cc-card">
                <?php render_component('empty_state', [
                    'icon' => 'bi-person-vcard',
                    'title' => 'Không tìm thấy bác sĩ phù hợp',
                    'message' => 'Hãy thử chọn chuyên khoa khác hoặc xóa từ khóa tìm kiếm.',
                ]); ?>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($doctors as $d): ?>
                    <div class="col-sm-6 col-lg-4">
                        <div class="cc-doctor-card">
                            <div class="cc-doctor-photo-box">
                                <img src="<?= url($d['avatar']) ?>" alt="<?= e($d['full_name']) ?>" class="cc-doctor-photo">
                            </div>
                            <div class="p-4 d-flex flex-column flex-grow-1">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="cc-badge cc-badge-primary"><?= e($d['specialty_name']) ?></span>
                                    <span class="small text-muted"><i class="bi bi-award text-primary me-1"></i><?= (int)$d['experience_years'] ?> năm KN</span>
                                </div>
                                <h2 class="h5 fw-bold text-dark mb-2"><?= e($d['degree']) ?> <?= e($d['full_name']) ?></h2>
                                <p class="small text-secondary flex-grow-1 mb-3"><?= e($d['description']) ?></p>
                                <div class="d-flex gap-2">
                                    <a href="<?= url('public/doctor_detail.php?id=' . $d['id']) ?>" class="btn btn-light flex-grow-1">Xem chi tiết</a>
                                    <a href="<?= url('patient/booking.php?doctor_id=' . $d['id']) ?>" class="btn btn-primary flex-grow-1">Đặt lịch</a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
