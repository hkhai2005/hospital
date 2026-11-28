<?php
render_component('page_header', [
    'title'       => 'Quản lý tài khoản & Phân quyền',
    'subtitle'    => 'Quản trị tài khoản Admin, Nhân viên (Staff) và Bệnh nhân; phân quyền truy cập và khóa/mở khóa tài khoản.',
    'breadcrumbs' => [
        ['label' => 'Quản trị', 'url' => url('admin/dashboard.php')],
        ['label' => 'Quản lý tài khoản'],
    ],
    'actions'     => '<a href="' . url('admin/accounts/create.php') . '" class="btn btn-primary btn-sm"><i class="bi bi-person-plus"></i> Thêm tài khoản</a>',
]);
?>

<div class="cc-filter-bar">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-5">
            <label class="form-label">Tìm kiếm tài khoản</label>
            <input type="text" name="q" value="<?= e($filters['q']) ?>" class="form-control" placeholder="Username, email hoặc họ tên...">
        </div>
        <div class="col-6 col-md-2">
            <label class="form-label">Vai trò</label>
            <select name="role" class="form-select">
                <option value="">Tất cả</option>
                <option value="admin" <?= $filters['role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
                <option value="staff" <?= $filters['role'] === 'staff' ? 'selected' : '' ?>>Nhân viên (Staff)</option>
                <option value="patient" <?= $filters['role'] === 'patient' ? 'selected' : '' ?>>Bệnh nhân</option>
            </select>
        </div>
        <div class="col-6 col-md-2">
            <label class="form-label">Trạng thái</label>
            <select name="status" class="form-select">
                <option value="">Tất cả</option>
                <option value="active" <?= $filters['status'] === 'active' ? 'selected' : '' ?>>Hoạt động</option>
                <option value="locked" <?= $filters['status'] === 'locked' ? 'selected' : '' ?>>Đã khóa</option>
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-primary flex-grow-1"><i class="bi bi-funnel"></i> Lọc</button>
            <a href="<?= url('admin/accounts/index.php') ?>" class="btn btn-light"><i class="bi bi-arrow-counterclockwise"></i></a>
        </div>
    </form>
</div>

<div class="cc-card">
    <div class="cc-table-wrap">
        <table class="cc-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Username / Họ tên</th>
                    <th>Email</th>
                    <th>Vai trò</th>
                    <th>Trạng thái</th>
                    <th>Ngày tạo</th>
                    <th class="text-end">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($accounts as $u): ?>
                    <tr>
                        <td><span class="cc-code">#<?= (int)$u['id'] ?></span></td>
                        <td>
                            <div class="fw-semibold text-dark"><?= e($u['username']) ?></div>
                            <div class="small text-muted"><?= e($u['full_name']) ?></div>
                        </td>
                        <td><?= e($u['email']) ?></td>
                        <td><?= render_role_badge($u['role']) ?></td>
                        <td><?= render_active_badge($u['status']) ?></td>
                        <td class="small text-muted"><?= format_datetime($u['created_at']) ?></td>
                        <td class="text-end text-nowrap">
                            <a href="<?= url('admin/accounts/edit.php?id=' . $u['id']) ?>" class="btn btn-light btn-icon btn-sm" title="Chỉnh sửa / Đổi mật khẩu"><i class="bi bi-pencil"></i></a>
                            <?php if ($u['username'] !== 'admin'): ?>
                                <button type="button" class="btn btn-soft-warning btn-icon btn-sm"
                                    title="<?= $u['status'] === 'active' ? 'Khóa tài khoản' : 'Mở khóa tài khoản' ?>"
                                    data-confirm
                                    data-confirm-title="<?= $u['status'] === 'active' ? 'Khóa tài khoản' : 'Mở khóa tài khoản' ?>"
                                    data-confirm-message="Xác nhận <?= $u['status'] === 'active' ? 'khóa' : 'mở khóa' ?> tài khoản <?= e($u['username']) ?>?"
                                    data-confirm-variant="warning"
                                    data-confirm-btn="<?= $u['status'] === 'active' ? 'Khóa' : 'Mở khóa' ?>"
                                    data-confirm-action="<?= url('admin/accounts/index.php') ?>"
                                    data-confirm-id="<?= (int)$u['id'] ?>"
                                    data-confirm-intent="toggle_status">
                                    <i class="bi <?= $u['status'] === 'active' ? 'bi-lock' : 'bi-unlock' ?>"></i>
                                </button>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="cc-card-footer"><?php render_component('pagination', ['pagination' => $pagination]); ?></div>
</div>
