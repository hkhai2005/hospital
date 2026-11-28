<?php
/**
 * Component: Loading State
 */
?>
<div class="cc-loading-overlay">
    <div class="spinner-border text-primary" role="status" style="width:2rem;height:2rem;">
        <span class="visually-hidden">Đang tải...</span>
    </div>
    <div class="small"><?= e($message ?? 'Đang tải dữ liệu...') ?></div>
</div>
