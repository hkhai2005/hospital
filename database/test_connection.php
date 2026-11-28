<?php
/**
 * ClinicCare - Trang kiểm tra kết nối MySQLi & Toàn vẹn cơ sở dữ liệu
 * Truy cập: http://localhost/hospital/database/test_connection.php
 */

define('DB_SILENT_FAIL', true);
require_once dirname(__DIR__) . '/config/config.php';
require_once dirname(__DIR__) . '/config/database.php';

$connected = ($conn instanceof mysqli) && !$conn->connect_error;
$serverInfo = $connected ? $conn->server_info : null;
$charset = $connected ? $conn->character_set_name() : null;

$expectedTables = [
    'users'            => 'Tài khoản hệ thống (Admin / Staff / Patient)',
    'patients'         => 'Hồ sơ bệnh nhân',
    'specialties'      => 'Chuyên khoa',
    'doctors'          => 'Đội ngũ bác sĩ',
    'doctor_schedules' => 'Lịch làm việc bác sĩ',
    'appointments'     => 'Lịch khám bệnh',
    'medical_records'  => 'Hồ sơ bệnh án',
    'clinic_settings'  => 'Cấu hình phòng khám',
];

$tableResults = [];
$preparedCheck = null;
$integrityChecks = [];
$missingTables = 0;

if ($connected) {
    foreach ($expectedTables as $table => $label) {
        $exists = db_fetch_one(
            $conn,
            "SELECT TABLE_NAME FROM information_schema.TABLES WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ?",
            's',
            [$table]
        );
        if ($exists) {
            $count = (int)db_fetch_value($conn, "SELECT COUNT(*) FROM `{$table}`");
            $tableResults[$table] = ['label' => $label, 'exists' => true, 'count' => $count];
        } else {
            $missingTables++;
            $tableResults[$table] = ['label' => $label, 'exists' => false, 'count' => 0];
        }
    }

    if ($missingTables === 0) {
        // Kiểm tra thực tế MySQLi Prepared Statement (prepare -> bind_param -> execute -> get_result)
        $sampleDoctor = db_fetch_one(
            $conn,
            "SELECT d.doctor_code, d.degree, d.full_name, s.specialty_name
             FROM doctors d
             INNER JOIN specialties s ON s.id = d.specialty_id
             WHERE d.status = ? AND d.id = ?
             LIMIT 1",
            'si',
            ['active', 1]
        );

        $adminRow = db_fetch_one(
            $conn,
            "SELECT username, role, password FROM users WHERE username = ? LIMIT 1",
            's',
            ['admin']
        );
        $adminHashValid = $adminRow ? password_verify('Admin@123', $adminRow['password']) : false;

        $preparedCheck = [
            'sample_doctor' => $sampleDoctor,
            'hash_verified' => $adminHashValid,
        ];

        // Kiểm tra toàn vẹn nghiệp vụ dữ liệu mẫu
        $overlapCount = (int)db_fetch_value(
            $conn,
            "SELECT COUNT(*)
             FROM appointments a1
             INNER JOIN appointments a2
               ON a1.doctor_id = a2.doctor_id
              AND a1.appointment_date = a2.appointment_date
              AND a1.id < a2.id
              AND a1.status IN ('pending','confirmed','in_progress')
              AND a2.status IN ('pending','confirmed','in_progress')
              AND a1.start_time < a2.end_time
              AND a1.end_time > a2.start_time"
        );

        $recordMismatchCount = (int)db_fetch_value(
            $conn,
            "SELECT COUNT(*)
             FROM medical_records mr
             INNER JOIN appointments a ON a.id = mr.appointment_id
             WHERE mr.patient_id <> a.patient_id OR mr.doctor_id <> a.doctor_id"
        );

        $todayAppts = (int)db_fetch_value(
            $conn,
            "SELECT COUNT(*) FROM appointments WHERE appointment_date = CURDATE()"
        );

        $integrityChecks = [
            ['label' => 'Kiểm tra trùng khung giờ lịch khám bác sĩ (đang chiếm chỗ)', 'ok' => $overlapCount === 0, 'detail' => $overlapCount === 0 ? '0 xung đột (Hợp lệ)' : "$overlapCount xung đột"],
            ['label' => 'Đồng bộ patient_id & doctor_id giữa medical_records và appointments', 'ok' => $recordMismatchCount === 0, 'detail' => $recordMismatchCount === 0 ? 'Khớp 100%' : "$recordMismatchCount bản ghi lệch"],
            ['label' => 'Dữ liệu lịch khám hôm nay (CURDATE()) sẵn sàng cho Dashboard', 'ok' => $todayAppts > 0, 'detail' => "$todayAppts lịch khám hôm nay"],
        ];
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kiểm tra kết nối MySQLi – ClinicCare</title>
    <link rel="icon" type="image/svg+xml" href="<?= asset('images/favicon.svg') ?>">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= asset('css/design-system.css') ?>" rel="stylesheet">
</head>
<body class="py-5">
<div class="container" style="max-width:920px;">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div class="d-flex align-items-center gap-3">
            <img src="<?= asset('images/logo.svg') ?>" alt="ClinicCare" height="40">
            <div>
                <h1 class="h4 fw-bold text-dark mb-0">Kiểm tra kết nối MySQLi & Cơ sở dữ liệu</h1>
                <div class="small text-muted">Công cụ kiểm thử thực tế kết nối <code>$conn = new mysqli(...)</code> trên XAMPP</div>
            </div>
        </div>
        <div class="d-flex gap-2">
            <a href="<?= url('') ?>" class="btn btn-light btn-sm"><i class="bi bi-house"></i> Trang chủ</a>
            <a href="<?= url('admin/dashboard.php') ?>" class="btn btn-primary btn-sm"><i class="bi bi-speedometer2"></i> Admin</a>
        </div>
    </div>

    <!-- Trạng thái kết nối chính -->
    <div class="cc-card mb-4">
        <div class="cc-card-header">
            <h2 class="cc-card-title"><i class="bi bi-database-check text-primary"></i> 1. Trạng thái kết nối MySQLi</h2>
            <?php if ($connected): ?>
                <span class="cc-badge cc-badge-success"><i class="bi bi-check-circle-fill"></i> Kết nối thành công</span>
            <?php else: ?>
                <span class="cc-badge cc-badge-danger"><i class="bi bi-x-circle-fill"></i> Kết nối thất bại</span>
            <?php endif; ?>
        </div>
        <div class="cc-card-body">
            <?php if ($connected): ?>
                <div class="row g-3 small">
                    <div class="col-sm-4">
                        <div class="p-3 rounded-3 bg-light border">
                            <span class="text-muted d-block">Driver sử dụng</span>
                            <strong>PHP MySQLi (<code>new mysqli</code>)</strong>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="p-3 rounded-3 bg-light border">
                            <span class="text-muted d-block">Phiên bản MariaDB / MySQL</span>
                            <strong><?= e($serverInfo) ?></strong>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="p-3 rounded-3 bg-light border">
                            <span class="text-muted d-block">Bảng mã (Charset)</span>
                            <strong class="<?= $charset === 'utf8mb4' ? 'text-success' : 'text-warning' ?>"><?= e($charset) ?></strong>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <div class="alert alert-danger mb-0">
                    <div class="fw-semibold mb-1"><i class="bi bi-exclamation-triangle me-1"></i> Không thể kết nối tới cơ sở dữ liệu</div>
                    <div class="small"><?= e($dbConnectionError) ?></div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <?php if ($connected): ?>
        <!-- Danh sách 8 bảng -->
        <div class="cc-card mb-4">
            <div class="cc-card-header">
                <h2 class="cc-card-title"><i class="bi bi-table text-primary"></i> 2. Kiểm tra cấu trúc 8 bảng & Số lượng dữ liệu mẫu</h2>
                <span class="cc-badge <?= $missingTables === 0 ? 'cc-badge-success' : 'cc-badge-warning' ?>">
                    <?= (count($expectedTables) - $missingTables) . '/' . count($expectedTables) ?> bảng sẵn sàng
                </span>
            </div>
            <div class="cc-table-wrap">
                <table class="cc-table">
                    <thead><tr><th>Tên bảng</th><th>Mô tả</th><th>Trạng thái</th><th class="text-end">Số bản ghi</th></tr></thead>
                    <tbody>
                        <?php foreach ($tableResults as $tbl => $info): ?>
                            <tr>
                                <td><span class="cc-code"><?= e($tbl) ?></span></td>
                                <td class="small text-secondary"><?= e($info['label']) ?></td>
                                <td>
                                    <?= $info['exists']
                                        ? '<span class="cc-badge cc-badge-success"><span class="cc-dot"></span> Tồn tại</span>'
                                        : '<span class="cc-badge cc-badge-danger"><span class="cc-dot"></span> Chưa tạo</span>' ?>
                                </td>
                                <td class="text-end fw-semibold"><?= (int)$info['count'] ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <?php if ($missingTables === 0 && $preparedCheck): ?>
            <!-- Prepared Statements & Integrity -->
            <div class="cc-card">
                <div class="cc-card-header">
                    <h2 class="cc-card-title"><i class="bi bi-shield-check text-primary"></i> 3. Kiểm thử MySQLi Prepared Statements & Toàn vẹn dữ liệu</h2>
                </div>
                <div class="cc-card-body d-grid gap-3 small">
                    <div class="p-3 rounded-3 bg-light border d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <div>
                            <div class="fw-semibold text-dark">Truy vấn JOIN bằng <code>$conn->prepare()</code> + <code>bind_param('si', ...)</code></div>
                            <?php if ($preparedCheck['sample_doctor']): ?>
                                <?php $sd = $preparedCheck['sample_doctor']; ?>
                                <div class="text-muted">Kết quả trả về: <strong><?= e($sd['doctor_code'] . ' – ' . $sd['degree'] . ' ' . $sd['full_name']) ?></strong> (Chuyên khoa: <?= e($sd['specialty_name']) ?>)</div>
                            <?php endif; ?>
                        </div>
                        <span class="cc-badge <?= $preparedCheck['sample_doctor'] ? 'cc-badge-success' : 'cc-badge-danger' ?>">
                            <?= $preparedCheck['sample_doctor'] ? 'Đạt' : 'Lỗi' ?>
                        </span>
                    </div>

                    <div class="p-3 rounded-3 bg-light border d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <div>
                            <div class="fw-semibold text-dark">Xác thực mật khẩu mã hóa <code>password_verify()</code> cho tài khoản <code>admin</code></div>
                            <div class="text-muted">Đảm bảo mật khẩu trong bảng <code>users</code> được lưu dạng bcrypt hash hợp lệ.</div>
                        </div>
                        <span class="cc-badge <?= $preparedCheck['hash_verified'] ? 'cc-badge-success' : 'cc-badge-danger' ?>">
                            <?= $preparedCheck['hash_verified'] ? 'Hợp lệ' : 'Không khớp' ?>
                        </span>
                    </div>

                    <?php foreach ($integrityChecks as $chk): ?>
                        <div class="p-3 rounded-3 bg-light border d-flex justify-content-between align-items-center flex-wrap gap-2">
                            <div>
                                <div class="fw-semibold text-dark"><?= e($chk['label']) ?></div>
                                <div class="text-muted"><?= e($chk['detail']) ?></div>
                            </div>
                            <span class="cc-badge <?= $chk['ok'] ? 'cc-badge-success' : 'cc-badge-danger' ?>">
                                <?= $chk['ok'] ? 'Đạt' : 'Cần kiểm tra' ?>
                            </span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</div>
</body>
</html>
