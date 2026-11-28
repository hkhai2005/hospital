<?php
render_component('page_header', [
    'title'       => 'Quản lý bệnh nhân',
    'subtitle'    => 'Tra cứu hồ sơ bệnh nhân, quản lý tài khoản và theo dõi lịch sử khám bệnh.',
    'breadcrumbs' => [
        ['label' => 'Quản trị', 'url' => url('admin/dashboard.php')],
        ['label' => 'Quản lý bệnh nhân'],
    ],
    'actions'     => '<a href="' . url('admin/patients/create.php') . '" class="btn btn-primary btn-sm"><i class="bi bi-person-plus"></i> Thêm bệnh nhân</a>',
]);
?>

<!-- Search & Filter Bar -->
<div class="cc-filter-bar">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-5">
            <label class="form-label">Tìm kiếm bệnh nhân</label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-search"></i></span>
                <input type="text" name="q" value="<?= e($filters['q']) ?>" class="form-control" placeholder="Nhập họ tên, mã BN (VD: BN0001) hoặc số điện thoại...">
            </div>
        </div>
        <div class="col-6 col-md-2">
            <label class="form-label">Giới tính</label>
            <select name="gender" class="form-select">
                <option value="">Tất cả</option>
                <option value="male" <?= $filters['gender'] === 'male' ? 'selected' : '' ?>>Nam</option>
                <option value="female" <?= $filters['gender'] === 'female' ? 'selected' : '' ?>>Nữ</option>
                <option value="other" <?= $filters['gender'] === 'other' ? 'selected' : '' ?>>Khác</option>
            </select>
        </div>
        <div class="col-6 col-md-2">
            <label class="form-label">Trạng thái tài khoản</label>
            <select name="status" class="form-select">
                <option value="">Tất cả</option>
                <option value="active" <?= $filters['status'] === 'active' ? 'selected' : '' ?>>Hoạt động</option>
                <option value="locked" <?= $filters['status'] === 'locked' ? 'selected' : '' ?>>Đã khóa</option>
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-primary flex-grow-1"><i class="bi bi-funnel"></i> Lọc dữ liệu</button>
            <a href="<?= url('admin/patients/index.php') ?>" class="btn btn-light" title="Đặt lại bộ lọc"><i class="bi bi-arrow-counterclockwise"></i></a>
        </div>
    </form>
</div>

<!-- Table Card -->
<div class="cc-card">
    <?php if (empty($patients)): ?>
        <?php render_component('empty_state', [
            'icon'        => 'bi-people',
            'title'       => 'Không tìm thấy bệnh nhân nào',
            'message'     => 'Thử thay đổi từ khóa tìm kiếm hoặc đặt lại bộ lọc.',
            'actionUrl'   => url('admin/patients/create.php'),
            'actionLabel' => 'Thêm bệnh nhân mới',
        ]); ?>
    <?php else: ?>
        <div class="cc-table-wrap">
            <table class="cc-table">
                <thead>
                    <tr>
                        <th>Mã BN</th>
                        <th>Họ và tên</th>
                        <th>Ngày sinh / Giới tính</th>
                        <th>Liên hệ</th>
                        <th>Ngày tạo</th>
                        <th>Trạng thái</th>
                        <th class="text-end">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($patients as $p): ?>
                        <tr>
                            <td><span class="cc-code"><?= e($p['patient_code']) ?></span></td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <?= render_avatar(null, $p['full_name'], 'sm') ?>
                                    <div>
                                        <a href="<?= url('admin/patients/detail.php?id=' . $p['id']) ?>" class="fw-semibold text-dark"><?= e($p['full_name']) ?></a>
                                        <div class="small text-muted text-truncate" style="max-width:210px;"><?= e($p['address']) ?></div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div><?= format_date($p['date_of_birth']) ?></div>
                                <div class="small text-muted"><?= format_gender($p['gender']) ?></div>
                            </td>
                            <td>
                                <div><?= e($p['phone']) ?></div>
                                <div class="small text-muted"><?= e($p['email']) ?></div>
                            </td>
                            <td class="small text-muted"><?= format_date($p['created_at']) ?></td>
                            <td><?= render_active_badge($p['status']) ?></td>
                            <td class="text-end text-nowrap">
                                <a href="<?= url('admin/patients/detail.php?id=' . $p['id']) ?>" class="btn btn-light btn-icon btn-sm" title="Xem chi tiết & Lịch sử khám"><i class="bi bi-eye"></i></a>
                                <a href="<?= url('admin/appointments/by_patient.php?patient_id=' . $p['id']) ?>" class="btn btn-soft-primary btn-icon btn-sm" title="Xem lịch khám của bệnh nhân"><i class="bi bi-calendar2-week"></i></a>
                                <a href="<?= url('admin/patients/edit.php?id=' . $p['id']) ?>" class="btn btn-light btn-icon btn-sm" title="Chỉnh sửa thông tin"><i class="bi bi-pencil"></i></a>
                                <button type="button" class="btn btn-soft-warning btn-icon btn-sm"
                                    title="<?= $p['status'] === 'active' ? 'Khóa tài khoản' : 'Mở khóa tài khoản' ?>"
                                    data-confirm
                                    data-confirm-title="<?= $p['status'] === 'active' ? 'Khóa tài khoản bệnh nhân' : 'Mở khóa tài khoản bệnh nhân' ?>"
                                    data-confirm-message="Bạn có chắc muốn <?= $p['status'] === 'active' ? 'khóa' : 'mở khóa' ?> tài khoản của bệnh nhân <?= e($p['full_name']) ?>?"
                                    data-confirm-variant="warning"
                                    data-confirm-btn="<?= $p['status'] === 'active' ? 'Khóa tài khoản' : 'Mở khóa' ?>"
                                    data-confirm-action="<?= url('admin/patients/index.php') ?>"
                                    data-confirm-id="<?= (int)$p['id'] ?>"
                                    data-confirm-intent="toggle_status">
                                    <i class="bi <?= $p['status'] === 'active' ? 'bi-lock' : 'bi-unlock' ?>"></i>
                                </button>
                                <button type="button" class="btn btn-soft-danger btn-icon btn-sm"
                                    title="Xóa bệnh nhân"
                                    data-confirm
                                    data-confirm-title="Xóa hồ sơ bệnh nhân"
                                    data-confirm-message="Xác nhận xóa bệnh nhân <?= e($p['full_name']) ?> (<?= e($p['patient_code']) ?>)? Hệ thống chỉ cho phép xóa nếu chưa có lịch khám hoặc bệnh án ràng buộc."
                                    data-confirm-variant="danger"
                                    data-confirm-btn="Xóa hồ sơ"
                                    data-confirm-action="<?= url('admin/patients/index.php') ?>"
                                    data-confirm-id="<?= (int)$p['id'] ?>"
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
