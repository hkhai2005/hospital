<?php
render_component('page_header', [
    'title'       => 'Quản lý chuyên khoa',
    'subtitle'    => 'Danh mục các chuyên khoa khám bệnh và mô tả dịch vụ của phòng khám.',
    'breadcrumbs' => [
        ['label' => 'Quản trị', 'url' => url('admin/dashboard.php')],
        ['label' => 'Chuyên khoa'],
    ],
    'actions'     => '<button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#specialtyModal" onclick="resetSpecialtyModal()"><i class="bi bi-plus-lg"></i> Thêm chuyên khoa</button>',
]);
?>

<div class="cc-filter-bar">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-8">
            <label class="form-label">Tìm kiếm chuyên khoa</label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-search"></i></span>
                <input type="text" name="q" value="<?= e($q) ?>" class="form-control" placeholder="Nhập tên chuyên khoa hoặc mã chuyên khoa...">
            </div>
        </div>
        <div class="col-md-4 d-flex gap-2">
            <button type="submit" class="btn btn-primary flex-grow-1"><i class="bi bi-search"></i> Tìm kiếm</button>
            <a href="<?= url('admin/specialties/index.php') ?>" class="btn btn-light"><i class="bi bi-arrow-counterclockwise"></i></a>
        </div>
    </form>
</div>

<div class="cc-card">
    <div class="cc-table-wrap">
        <table class="cc-table">
            <thead>
                <tr>
                    <th>Mã CK</th>
                    <th>Tên chuyên khoa</th>
                    <th>Mô tả</th>
                    <th>Số bác sĩ</th>
                    <th>Trạng thái</th>
                    <th class="text-end">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($specialties as $sp): ?>
                    <tr>
                        <td><span class="cc-code"><?= e($sp['specialty_code']) ?></span></td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <span class="cc-stat-icon cc-icon-primary" style="width:36px;height:36px;font-size:16px;"><i class="bi <?= e($sp['icon']) ?>"></i></span>
                                <span class="fw-semibold text-dark"><?= e($sp['specialty_name']) ?></span>
                            </div>
                        </td>
                        <td class="small text-secondary" style="max-width:340px;"><?= e($sp['description']) ?></td>
                        <td><span class="badge bg-light text-dark border"><?= (int)$sp['doctor_count'] ?> bác sĩ</span></td>
                        <td><?= render_active_badge($sp['status']) ?></td>
                        <td class="text-end text-nowrap">
                            <button type="button" class="btn btn-light btn-icon btn-sm" title="Chỉnh sửa"
                                data-bs-toggle="modal" data-bs-target="#specialtyModal"
                                onclick='editSpecialtyModal(<?= json_encode($sp, JSON_UNESCAPED_UNICODE) ?>)'>
                                <i class="bi bi-pencil"></i>
                            </button>
                            <button type="button" class="btn btn-soft-danger btn-icon btn-sm" title="Xóa chuyên khoa"
                                data-confirm
                                data-confirm-title="Xóa chuyên khoa"
                                data-confirm-message="Xác nhận xóa chuyên khoa <?= e($sp['specialty_name']) ?>? Chỉ xóa được nếu chưa có bác sĩ thuộc chuyên khoa này."
                                data-confirm-action="<?= url('admin/specialties/index.php') ?>"
                                data-confirm-id="<?= (int)$sp['id'] ?>"
                                data-confirm-intent="delete">
                                <i class="bi bi-trash"></i>
                            </button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Add / Edit Specialty Modal -->
<div class="modal fade" id="specialtyModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form method="POST">
                <?= csrf_field() ?>
                <input type="hidden" name="id" id="spId" value="">
                <div class="modal-header">
                    <h5 class="modal-title fw-semibold" id="spModalTitle">Thêm chuyên khoa mới</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body d-grid gap-3">
                    <div class="row g-2">
                        <div class="col-4">
                            <label class="form-label">Mã chuyên khoa</label>
                            <input type="text" name="specialty_code" id="spCode" class="form-control" placeholder="CK09" required>
                        </div>
                        <div class="col-8">
                            <label class="form-label">Tên chuyên khoa <span class="text-danger">*</span></label>
                            <input type="text" name="specialty_name" id="spName" class="form-control" placeholder="VD: Sản phụ khoa" required>
                        </div>
                    </div>
                    <div>
                        <label class="form-label">Mô tả chuyên khoa</label>
                        <textarea name="description" id="spDesc" rows="3" class="form-control" placeholder="Mô tả phạm vi khám chữa bệnh..."></textarea>
                    </div>
                    <div class="row g-2">
                        <div class="col-6">
                            <label class="form-label">Icon (Bootstrap Icons)</label>
                            <input type="text" name="icon" id="spIcon" class="form-control" value="bi-heart-pulse">
                        </div>
                        <div class="col-6">
                            <label class="form-label">Trạng thái</label>
                            <select name="status" id="spStatus" class="form-select">
                                <option value="active">Hoạt động</option>
                                <option value="inactive">Ngừng hoạt động</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Đóng</button>
                    <button type="submit" class="btn btn-primary"><i class="bi bi-check2"></i> Lưu chuyên khoa</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function resetSpecialtyModal() {
    document.getElementById('spModalTitle').textContent = 'Thêm chuyên khoa mới';
    document.getElementById('spId').value = '';
    document.getElementById('spCode').value = '';
    document.getElementById('spName').value = '';
    document.getElementById('spDesc').value = '';
    document.getElementById('spIcon').value = 'bi-heart-pulse';
    document.getElementById('spStatus').value = 'active';
}
function editSpecialtyModal(sp) {
    document.getElementById('spModalTitle').textContent = 'Chỉnh sửa chuyên khoa';
    document.getElementById('spId').value = sp.id;
    document.getElementById('spCode').value = sp.specialty_code;
    document.getElementById('spName').value = sp.specialty_name;
    document.getElementById('spDesc').value = sp.description || '';
    document.getElementById('spIcon').value = sp.icon || 'bi-heart-pulse';
    document.getElementById('spStatus').value = sp.status;
}
</script>
