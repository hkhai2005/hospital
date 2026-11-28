<?php
render_component('page_header', [
    'title'       => 'Quản lý bác sĩ',
    'subtitle'    => 'Danh sách đội ngũ bác sĩ chuyên khoa, thông tin liên hệ và lịch làm việc.',
    'breadcrumbs' => [
        ['label' => 'Quản trị', 'url' => url('admin/dashboard.php')],
        ['label' => 'Quản lý bác sĩ'],
    ],
    'actions'     => '<a href="' . url('admin/doctors/create.php') . '" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Thêm bác sĩ</a>',
]);
?>

<div class="cc-filter-bar">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-4">
            <label class="form-label">Tìm kiếm bác sĩ</label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-search"></i></span>
                <input type="text" name="q" value="<?= e($filters['q']) ?>" class="form-control" placeholder="Tên bác sĩ, mã BS, SĐT hoặc email...">
            </div>
        </div>
        <div class="col-6 col-md-3">
            <label class="form-label">Chuyên khoa</label>
            <select name="specialty_id" class="form-select">
                <option value="0">Tất cả chuyên khoa</option>
                <?php foreach ($specialties as $sp): ?>
                    <option value="<?= (int)$sp['id'] ?>" <?= $filters['specialty_id'] === (int)$sp['id'] ? 'selected' : '' ?>><?= e($sp['specialty_name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-6 col-md-2">
            <label class="form-label">Trạng thái</label>
            <select name="status" class="form-select">
                <option value="">Tất cả</option>
                <option value="active" <?= $filters['status'] === 'active' ? 'selected' : '' ?>>Hoạt động</option>
                <option value="inactive" <?= $filters['status'] === 'inactive' ? 'selected' : '' ?>>Ngừng hoạt động</option>
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-primary flex-grow-1"><i class="bi bi-funnel"></i> Lọc</button>
            <a href="<?= url('admin/doctors/index.php') ?>" class="btn btn-light"><i class="bi bi-arrow-counterclockwise"></i></a>
        </div>
    </form>
</div>

<div class="cc-card">
    <?php if (empty($doctors)): ?>
        <?php render_component('empty_state', [
            'icon'        => 'bi-person-vcard',
            'title'       => 'Không tìm thấy bác sĩ phù hợp',
            'actionUrl'   => url('admin/doctors/create.php'),
            'actionLabel' => 'Thêm bác sĩ mới',
        ]); ?>
    <?php else: ?>
        <div class="cc-table-wrap">
            <table class="cc-table">
                <thead>
                    <tr>
                        <th>Mã BS</th>
                        <th>Bác sĩ</th>
                        <th>Chuyên khoa</th>
                        <th>Số điện thoại</th>
                        <th>Email</th>
                        <th>Trạng thái</th>
                        <th class="text-end">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($doctors as $d): ?>
                        <tr>
                            <td><span class="cc-code"><?= e($d['doctor_code']) ?></span></td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <?= render_avatar($d['avatar'], $d['full_name'], 'md') ?>
                                    <div>
                                        <a href="<?= url('admin/doctors/detail.php?id=' . $d['id']) ?>" class="fw-semibold text-dark"><?= e($d['degree']) ?> <?= e($d['full_name']) ?></a>
                                        <div class="small text-muted"><?= (int)$d['experience_years'] ?> năm kinh nghiệm</div>
                                    </div>
                                </div>
                            </td>
                            <td><span class="cc-badge cc-badge-primary"><?= e($d['specialty_name']) ?></span></td>
                            <td><?= e($d['phone']) ?></td>
                            <td class="small text-muted"><?= e($d['email']) ?></td>
                            <td><?= render_active_badge($d['status']) ?></td>
                            <td class="text-end text-nowrap">
                                <a href="<?= url('admin/doctors/detail.php?id=' . $d['id']) ?>" class="btn btn-light btn-icon btn-sm" title="Chi tiết bác sĩ"><i class="bi bi-eye"></i></a>
                                <a href="<?= url('admin/doctors/schedules.php?doctor_id=' . $d['id']) ?>" class="btn btn-soft-primary btn-icon btn-sm" title="Lịch làm việc"><i class="bi bi-clock"></i></a>
                                <a href="<?= url('admin/appointments/by_doctor.php?doctor_id=' . $d['id']) ?>" class="btn btn-light btn-icon btn-sm" title="Xem lịch khám của BS"><i class="bi bi-calendar-check"></i></a>
                                <a href="<?= url('admin/doctors/edit.php?id=' . $d['id']) ?>" class="btn btn-light btn-icon btn-sm" title="Chỉnh sửa"><i class="bi bi-pencil"></i></a>
                                <button type="button" class="btn btn-soft-danger btn-icon btn-sm"
                                    title="Xóa bác sĩ"
                                    data-confirm
                                    data-confirm-title="Xóa hồ sơ bác sĩ"
                                    data-confirm-message="Xác nhận xóa <?= e($d['degree'] . ' ' . $d['full_name']) ?>? Chỉ xóa được nếu bác sĩ chưa có lịch khám hoặc bệnh án liên kết."
                                    data-confirm-variant="danger"
                                    data-confirm-btn="Xóa"
                                    data-confirm-action="<?= url('admin/doctors/index.php') ?>"
                                    data-confirm-id="<?= (int)$d['id'] ?>"
                                    data-confirm-intent="delete">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div class="cc-card-footer">
            <?php render_component('pagination', ['pagination' => $pagination]); ?>
        </div>
    <?php endif; ?>
</div>
