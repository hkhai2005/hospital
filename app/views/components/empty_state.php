<?php
/**
 * Component: Empty State
 * Props: icon, title, message, actionUrl (opt), actionLabel (opt)
 */
?>
<div class="cc-empty-state">
    <div class="cc-empty-icon">
        <i class="bi <?= e($icon ?? 'bi-inbox') ?>"></i>
    </div>
    <h6 class="fw-semibold text-dark mb-1"><?= e($title ?? 'Chưa có dữ liệu') ?></h6>
    <p class="text-muted small mb-3"><?= e($message ?? 'Không tìm thấy bản ghi nào phù hợp với điều kiện lọc hiện tại.') ?></p>
    <?php if (!empty($actionUrl) && !empty($actionLabel)): ?>
        <a href="<?= e($actionUrl) ?>" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg"></i> <?= e($actionLabel) ?>
        </a>
    <?php endif; ?>
</div>
