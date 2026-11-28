<?php
/**
 * Component: Statistic Card
 * Props: label, value, sub (opt), icon, tone (primary|teal|success|warning|danger|info)
 */
$tone = $tone ?? 'primary';
?>
<div class="cc-stat-card">
    <div>
        <div class="cc-stat-label"><?= e($label ?? '') ?></div>
        <div class="cc-stat-value"><?= e((string)($value ?? 0)) ?></div>
        <?php if (!empty($sub)): ?>
            <div class="cc-stat-sub"><?= e($sub) ?></div>
        <?php endif; ?>
    </div>
    <div class="cc-stat-icon cc-icon-<?= e($tone) ?>">
        <i class="bi <?= e($icon ?? 'bi-bar-chart') ?>"></i>
    </div>
</div>
