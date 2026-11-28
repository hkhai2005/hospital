<?php
/**
 * Layout Chính: Phân hệ Bệnh nhân & Trang công khai
 */
$pageTitle = $pageTitle ?? 'Trang chủ';
$activeNav = $activeNav ?? 'home';
$isPortal = $isPortal ?? false;
$extraScripts = $extraScripts ?? [];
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
    <link href="<?= asset('css/patient.css') ?>" rel="stylesheet">
</head>
<body class="<?= $isPortal ? 'cc-portal-body' : 'cc-patient-body' ?>">

<?php render_component('patient_navbar', ['activeNav' => $activeNav]); ?>

<main class="flex-grow-1">
    <?= $content ?>
</main>

<?php render_component('patient_footer'); ?>
<?php render_component('flash_toast'); ?>
<?php render_component('confirm_modal'); ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= asset('js/app.js') ?>"></script>
<?php foreach ($extraScripts as $script): ?>
    <script src="<?= asset($script) ?>"></script>
<?php endforeach; ?>
</body>
</html>
