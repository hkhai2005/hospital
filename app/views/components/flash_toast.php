<?php
$flashes = get_flashes();
?>
<div id="ccToastContainer" class="cc-toast-container">
    <?php foreach ($flashes as $flash): ?>
        <?php
        $type = $flash['type'] ?? 'info';
        $icon = match ($type) {
            'success' => 'bi-check-circle-fill text-success',
            'danger'  => 'bi-exclamation-triangle-fill text-danger',
            'warning' => 'bi-exclamation-circle-fill text-warning',
            default   => 'bi-info-circle-fill text-primary',
        };
        ?>
        <div class="cc-toast cc-toast-<?= e($type) ?>" role="alert">
            <i class="bi <?= $icon ?> fs-5"></i>
            <div class="flex-grow-1"><?= e($flash['message']) ?></div>
            <button type="button" class="btn-close btn-sm" data-toast-close aria-label="Đóng"></button>
        </div>
    <?php endforeach; ?>
</div>
