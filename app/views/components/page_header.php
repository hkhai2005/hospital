<?php
/**
 * Component: Page Header + Breadcrumb + Action Buttons
 * Props: title, subtitle (opt), breadcrumbs (array of ['label' => ..., 'url' => ...]), actions (HTML string opt)
 */
$title = $title ?? '';
$subtitle = $subtitle ?? '';
$breadcrumbs = $breadcrumbs ?? [];
$actions = $actions ?? '';
?>
<div class="cc-page-header">
    <div>
        <?php if (!empty($breadcrumbs)): ?>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb cc-breadcrumb">
                    <?php foreach ($breadcrumbs as $idx => $crumb): ?>
                        <?php $isLast = $idx === count($breadcrumbs) - 1; ?>
                        <li class="breadcrumb-item <?= $isLast ? 'active' : '' ?>" <?= $isLast ? 'aria-current="page"' : '' ?>>
                            <?php if (!$isLast && !empty($crumb['url'])): ?>
                                <a href="<?= e($crumb['url']) ?>"><?= e($crumb['label']) ?></a>
                            <?php else: ?>
                                <?= e($crumb['label']) ?>
                            <?php endif; ?>
                        </li>
                    <?php endforeach; ?>
                </ol>
            </nav>
        <?php endif; ?>
        <h1 class="cc-page-title"><?= e($title) ?></h1>
        <?php if ($subtitle !== ''): ?>
            <p class="text-muted small mb-0 mt-1"><?= e($subtitle) ?></p>
        <?php endif; ?>
    </div>
    <?php if ($actions !== ''): ?>
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <?= $actions ?>
        </div>
    <?php endif; ?>
</div>
