<div class="modal fade" id="ccConfirmModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-semibold text-dark" data-confirm-title>Xác nhận thao tác</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
            </div>
            <form method="POST" action="#" data-confirm-form>
                <?= csrf_field() ?>
                <input type="hidden" name="id" value="" data-confirm-id>
                <input type="hidden" name="intent" value="" data-confirm-intent>
                <div class="modal-body">
                    <p class="mb-0 text-secondary" data-confirm-message>Bạn có chắc chắn muốn thực hiện thao tác này?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Hủy bỏ</button>
                    <button type="submit" class="btn btn-danger" data-confirm-submit>Xác nhận</button>
                </div>
            </form>
        </div>
    </div>
</div>
