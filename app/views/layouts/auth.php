<?php
/**
 * Layout Xác thực (Đăng nhập / Đăng ký)
 */
$pageTitle = $pageTitle ?? 'Đăng nhập';
$cardMaxWidth = $cardMaxWidth ?? '440px';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> – <?= e(APP_NAME) ?></title>
    <link rel="icon" type="image/svg+xml" href="<?= asset('images/favicon.svg') ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= asset('css/design-system.css') ?>" rel="stylesheet">
</head>
<body>
<div class="cc-auth-page">
    <div class="text-center mb-4">
        <a href="<?= url('') ?>" class="d-inline-block">
            <img src="<?= asset('images/logo.svg') ?>" alt="<?= e(APP_NAME) ?>" height="46">
        </a>
    </div>

    <div class="cc-auth-card" style="max-width: <?= e($cardMaxWidth) ?>;">
        <?= $content ?>
    </div>

    <div class="text-center mt-4 small text-muted">
        <a href="<?= url('') ?>" class="text-muted"><i class="bi bi-arrow-left"></i> Quay lại trang chủ phòng khám</a>
    </div>
</div>

<?php render_component('flash_toast'); ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= asset('js/app.js') ?>"></script>
</body>
</html>
