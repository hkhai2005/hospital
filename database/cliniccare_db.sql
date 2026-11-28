-- ============================================================================
-- CLINICCARE - CƠ SỞ DỮ LIỆU HỆ THỐNG QUẢN LÝ BỆNH NHÂN & LỊCH KHÁM
-- Hệ quản trị: MySQL 8.x / MariaDB 10.11 (XAMPP)
-- Bảng mã: utf8mb4_unicode_ci | Engine: InnoDB
-- Hướng dẫn: Import trực tiếp tệp này trong phpMyAdmin.
-- ============================================================================

CREATE DATABASE IF NOT EXISTS `cliniccare_db`
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE `cliniccare_db`;

SET NAMES utf8mb4;
SET time_zone = '+07:00';
SET FOREIGN_KEY_CHECKS = 0;

-- Xóa bảng cũ theo thứ tự ngược khóa ngoại để hỗ trợ import lại sạch sẽ
DROP TABLE IF EXISTS `medical_records`;
DROP TABLE IF EXISTS `appointments`;
DROP TABLE IF EXISTS `doctor_schedules`;
DROP TABLE IF EXISTS `doctors`;
DROP TABLE IF EXISTS `specialties`;
DROP TABLE IF EXISTS `patients`;
DROP TABLE IF EXISTS `clinic_settings`;
DROP TABLE IF EXISTS `users`;

-- ============================================================================
-- 1. BẢNG users (Tài khoản & Phân quyền: admin, staff, patient)
-- ============================================================================
CREATE TABLE `users` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `username` VARCHAR(50) NOT NULL,
    `email` VARCHAR(120) NOT NULL,
    `password` VARCHAR(255) NOT NULL,
    `full_name` VARCHAR(120) NOT NULL,
    `role` ENUM('admin', 'staff', 'patient') NOT NULL DEFAULT 'patient',
    `status` ENUM('active', 'locked') NOT NULL DEFAULT 'active',
    `remember_token` VARCHAR(64) DEFAULT NULL,
    `last_login_at` DATETIME DEFAULT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_users_username` (`username`),
    UNIQUE KEY `uq_users_email` (`email`),
    KEY `idx_users_role_status` (`role`, `status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 2. BẢNG patients (Hồ sơ bệnh nhân - quan hệ 1-1 với users)
-- ============================================================================
CREATE TABLE `patients` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` INT UNSIGNED NOT NULL,
    `patient_code` VARCHAR(20) NOT NULL,
    `full_name` VARCHAR(120) NOT NULL,
    `date_of_birth` DATE NOT NULL,
    `gender` ENUM('male', 'female', 'other') NOT NULL DEFAULT 'other',
    `phone` VARCHAR(20) NOT NULL,
    `address` VARCHAR(255) DEFAULT NULL,
    `notes` TEXT DEFAULT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_patients_user_id` (`user_id`),
    UNIQUE KEY `uq_patients_code` (`patient_code`),
    KEY `idx_patients_full_name` (`full_name`),
    KEY `idx_patients_phone` (`phone`),
    KEY `idx_patients_gender` (`gender`),
    CONSTRAINT `fk_patients_user`
        FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
        ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 3. BẢNG specialties (Danh mục chuyên khoa)
-- ============================================================================
CREATE TABLE `specialties` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `specialty_code` VARCHAR(20) NOT NULL,
    `specialty_name` VARCHAR(100) NOT NULL,
    `description` TEXT DEFAULT NULL,
    `icon` VARCHAR(50) NOT NULL DEFAULT 'bi-heart-pulse',
    `status` ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_specialties_code` (`specialty_code`),
    UNIQUE KEY `uq_specialties_name` (`specialty_name`),
    KEY `idx_specialties_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 4. BẢNG doctors (Đội ngũ bác sĩ)
-- ============================================================================
CREATE TABLE `doctors` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `doctor_code` VARCHAR(20) NOT NULL,
    `user_id` INT UNSIGNED DEFAULT NULL,
    `specialty_id` INT UNSIGNED NOT NULL,
    `full_name` VARCHAR(120) NOT NULL,
    `gender` ENUM('male', 'female', 'other') NOT NULL DEFAULT 'male',
    `date_of_birth` DATE DEFAULT NULL,
    `phone` VARCHAR(20) NOT NULL,
    `email` VARCHAR(120) NOT NULL,
    `avatar` VARCHAR(255) DEFAULT NULL,
    `degree` VARCHAR(100) NOT NULL,
    `experience_years` TINYINT UNSIGNED NOT NULL DEFAULT 0,
    `description` TEXT DEFAULT NULL,
    `status` ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_doctors_code` (`doctor_code`),
    UNIQUE KEY `uq_doctors_email` (`email`),
    UNIQUE KEY `uq_doctors_user_id` (`user_id`),
    KEY `idx_doctors_specialty` (`specialty_id`),
    KEY `idx_doctors_status` (`status`),
    KEY `idx_doctors_full_name` (`full_name`),
    CONSTRAINT `fk_doctors_user`
        FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
        ON DELETE SET NULL ON UPDATE CASCADE,
    CONSTRAINT `fk_doctors_specialty`
        FOREIGN KEY (`specialty_id`) REFERENCES `specialties` (`id`)
        ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 5. BẢNG doctor_schedules (Lịch làm việc định kỳ theo thứ của bác sĩ)
-- weekday: 1 = Thứ 2 ... 7 = Chủ nhật (chuẩn ISO-8601)
-- ============================================================================
CREATE TABLE `doctor_schedules` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `doctor_id` INT UNSIGNED NOT NULL,
    `weekday` TINYINT UNSIGNED NOT NULL,
    `start_time` TIME NOT NULL,
    `end_time` TIME NOT NULL,
    `slot_duration` SMALLINT UNSIGNED NOT NULL DEFAULT 30,
    `status` ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_schedules_doctor_day` (`doctor_id`, `weekday`, `status`),
    CONSTRAINT `fk_schedules_doctor`
        FOREIGN KEY (`doctor_id`) REFERENCES `doctors` (`id`)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `chk_schedules_weekday` CHECK (`weekday` BETWEEN 1 AND 7),
    CONSTRAINT `chk_schedules_time` CHECK (`start_time` < `end_time`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 6. BẢNG appointments (Lịch khám bệnh)
-- ============================================================================
CREATE TABLE `appointments` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `appointment_code` VARCHAR(25) NOT NULL,
    `patient_id` INT UNSIGNED NOT NULL,
    `doctor_id` INT UNSIGNED NOT NULL,
    `specialty_id` INT UNSIGNED NOT NULL,
    `appointment_date` DATE NOT NULL,
    `start_time` TIME NOT NULL,
    `end_time` TIME NOT NULL,
    `reason` TEXT NOT NULL,
    `note` TEXT DEFAULT NULL,
    `cancel_reason` VARCHAR(255) DEFAULT NULL,
    `status` ENUM('pending', 'confirmed', 'in_progress', 'completed', 'cancelled', 'no_show') NOT NULL DEFAULT 'pending',
    `created_by` INT UNSIGNED DEFAULT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_appointments_code` (`appointment_code`),
    KEY `idx_appt_doctor_date_status` (`doctor_id`, `appointment_date`, `status`),
    KEY `idx_appt_patient_date` (`patient_id`, `appointment_date`),
    KEY `idx_appt_date_status` (`appointment_date`, `status`),
    KEY `idx_appt_specialty` (`specialty_id`),
    CONSTRAINT `fk_appointments_patient`
        FOREIGN KEY (`patient_id`) REFERENCES `patients` (`id`)
        ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT `fk_appointments_doctor`
        FOREIGN KEY (`doctor_id`) REFERENCES `doctors` (`id`)
        ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT `fk_appointments_specialty`
        FOREIGN KEY (`specialty_id`) REFERENCES `specialties` (`id`)
        ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT `fk_appointments_created_by`
        FOREIGN KEY (`created_by`) REFERENCES `users` (`id`)
        ON DELETE SET NULL ON UPDATE CASCADE,
    CONSTRAINT `chk_appointments_time` CHECK (`start_time` < `end_time`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 7. BẢNG medical_records (Hồ sơ bệnh án - quan hệ 1-1 với lịch khám hợp lệ)
-- ============================================================================
CREATE TABLE `medical_records` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `record_code` VARCHAR(25) NOT NULL,
    `appointment_id` INT UNSIGNED NOT NULL,
    `patient_id` INT UNSIGNED NOT NULL,
    `doctor_id` INT UNSIGNED NOT NULL,
    `examination_date` DATE NOT NULL,
    `reason` TEXT DEFAULT NULL,
    `symptoms` TEXT NOT NULL,
    `diagnosis` TEXT NOT NULL,
    `treatment` TEXT NOT NULL,
    `notes` TEXT DEFAULT NULL,
    `created_by` INT UNSIGNED DEFAULT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_medical_records_code` (`record_code`),
    UNIQUE KEY `uq_medical_records_appointment` (`appointment_id`),
    KEY `idx_records_patient_date` (`patient_id`, `examination_date`),
    KEY `idx_records_doctor_date` (`doctor_id`, `examination_date`),
    CONSTRAINT `fk_records_appointment`
        FOREIGN KEY (`appointment_id`) REFERENCES `appointments` (`id`)
        ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT `fk_records_patient`
        FOREIGN KEY (`patient_id`) REFERENCES `patients` (`id`)
        ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT `fk_records_doctor`
        FOREIGN KEY (`doctor_id`) REFERENCES `doctors` (`id`)
        ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT `fk_records_created_by`
        FOREIGN KEY (`created_by`) REFERENCES `users` (`id`)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 8. BẢNG clinic_settings (Cấu hình chung của phòng khám)
-- ============================================================================
CREATE TABLE `clinic_settings` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `setting_key` VARCHAR(100) NOT NULL,
    `setting_value` TEXT DEFAULT NULL,
    `description` VARCHAR(255) DEFAULT NULL,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_clinic_settings_key` (`setting_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;

-- ============================================================================
-- DỮ LIỆU MẪU (SEED DATA - 100% DỮ LIỆU GIẢ LẬP PHỤC VỤ HỌC TẬP & DEMO)
-- Mật khẩu đã mã hóa bằng password_hash(..., PASSWORD_BCRYPT):
--   Admin  : Admin@123
--   Staff  : Staff@123
--   Patient: Patient@123
-- ============================================================================

-- 1. Tài khoản hệ thống (1 Admin, 2 Staff, 15 Bệnh nhân)
INSERT INTO `users` (`id`, `username`, `email`, `password`, `full_name`, `role`, `status`, `created_at`) VALUES
(1,  'admin',           'admin@cliniccare.vn',    '$2y$12$60JU3UlHV6DZOiNQjOK12ejD0eIRXBoHCXcL1SXELWWBGL5z0F.FK', 'Quản trị viên Hệ thống', 'admin',   'active', DATE_SUB(NOW(), INTERVAL 150 DAY)),
(2,  'staff_lan',       'lan.le@cliniccare.vn',   '$2y$12$g5GKnlDwOQZEeoT9wKkMu.NyuMMgQLg7VE3jNb20af4gR4RFpEJ9a', 'Lê Thị Hương Lan',       'staff',   'active', DATE_SUB(NOW(), INTERVAL 140 DAY)),
(3,  'staff_hung',      'hung.do@cliniccare.vn',  '$2y$12$g5GKnlDwOQZEeoT9wKkMu.NyuMMgQLg7VE3jNb20af4gR4RFpEJ9a', 'Đỗ Mạnh Hùng',           'staff',   'active', DATE_SUB(NOW(), INTERVAL 135 DAY)),
(4,  'nguyenvanan',     'an.nguyen@demo.vn',      '$2y$12$dcyGO3jV2LCihU5uDhBmnOhjxQKIkec7UbIXzUOPqBoTL5hjMe3eu', 'Nguyễn Văn An',          'patient', 'active', DATE_SUB(NOW(), INTERVAL 120 DAY)),
(5,  'tranthibichngoc', 'ngoc.tran@demo.vn',      '$2y$12$dcyGO3jV2LCihU5uDhBmnOhjxQKIkec7UbIXzUOPqBoTL5hjMe3eu', 'Trần Thị Bích Ngọc',     'patient', 'active', DATE_SUB(NOW(), INTERVAL 112 DAY)),
(6,  'leminhtuan',      'tuan.le@demo.vn',        '$2y$12$dcyGO3jV2LCihU5uDhBmnOhjxQKIkec7UbIXzUOPqBoTL5hjMe3eu', 'Lê Minh Tuấn',           'patient', 'active', DATE_SUB(NOW(), INTERVAL 98 DAY)),
(7,  'phamquynhanh',    'anh.pham@demo.vn',       '$2y$12$dcyGO3jV2LCihU5uDhBmnOhjxQKIkec7UbIXzUOPqBoTL5hjMe3eu', 'Phạm Quỳnh Anh',         'patient', 'active', DATE_SUB(NOW(), INTERVAL 90 DAY)),
(8,  'hoanggiabao',     'bao.hoang@demo.vn',      '$2y$12$dcyGO3jV2LCihU5uDhBmnOhjxQKIkec7UbIXzUOPqBoTL5hjMe3eu', 'Hoàng Gia Bảo',          'patient', 'active', DATE_SUB(NOW(), INTERVAL 76 DAY)),
(9,  'vuthithanhmai',   'mai.vu@demo.vn',         '$2y$12$dcyGO3jV2LCihU5uDhBmnOhjxQKIkec7UbIXzUOPqBoTL5hjMe3eu', 'Vũ Thị Thanh Mai',       'patient', 'active', DATE_SUB(NOW(), INTERVAL 68 DAY)),
(10, 'doquockhanh',     'khanh.do@demo.vn',       '$2y$12$dcyGO3jV2LCihU5uDhBmnOhjxQKIkec7UbIXzUOPqBoTL5hjMe3eu', 'Đỗ Quốc Khánh',          'patient', 'active', DATE_SUB(NOW(), INTERVAL 55 DAY)),
(11, 'buihaiyen',       'yen.bui@demo.vn',        '$2y$12$dcyGO3jV2LCihU5uDhBmnOhjxQKIkec7UbIXzUOPqBoTL5hjMe3eu', 'Bùi Hải Yến',            'patient', 'active', DATE_SUB(NOW(), INTERVAL 48 DAY)),
(12, 'dinhtrongnghia',  'nghia.dinh@demo.vn',     '$2y$12$dcyGO3jV2LCihU5uDhBmnOhjxQKIkec7UbIXzUOPqBoTL5hjMe3eu', 'Đinh Trọng Nghĩa',       'patient', 'locked', DATE_SUB(NOW(), INTERVAL 40 DAY)),
(13, 'ngophuongthao',   'thao.ngo@demo.vn',       '$2y$12$dcyGO3jV2LCihU5uDhBmnOhjxQKIkec7UbIXzUOPqBoTL5hjMe3eu', 'Ngô Phương Thảo',        'patient', 'active', DATE_SUB(NOW(), INTERVAL 28 DAY)),
(14, 'trinhquangvinh',  'vinh.trinh@demo.vn',     '$2y$12$dcyGO3jV2LCihU5uDhBmnOhjxQKIkec7UbIXzUOPqBoTL5hjMe3eu', 'Trịnh Quang Vinh',       'patient', 'active', DATE_SUB(NOW(), INTERVAL 20 DAY)),
(15, 'luongthikimoanh', 'oanh.luong@demo.vn',     '$2y$12$dcyGO3jV2LCihU5uDhBmnOhjxQKIkec7UbIXzUOPqBoTL5hjMe3eu', 'Lương Thị Kim Oanh',     'patient', 'active', DATE_SUB(NOW(), INTERVAL 14 DAY)),
(16, 'phanhoangphuc',   'phuc.phan@demo.vn',      '$2y$12$dcyGO3jV2LCihU5uDhBmnOhjxQKIkec7UbIXzUOPqBoTL5hjMe3eu', 'Phan Hoàng Phúc',        'patient', 'active', DATE_SUB(NOW(), INTERVAL 9 DAY)),
(17, 'duongngocdiem',   'diem.duong@demo.vn',     '$2y$12$dcyGO3jV2LCihU5uDhBmnOhjxQKIkec7UbIXzUOPqBoTL5hjMe3eu', 'Dương Ngọc Diễm',        'patient', 'active', DATE_SUB(NOW(), INTERVAL 5 DAY)),
(18, 'truongminhduc',   'duc.truong@demo.vn',     '$2y$12$dcyGO3jV2LCihU5uDhBmnOhjxQKIkec7UbIXzUOPqBoTL5hjMe3eu', 'Trương Minh Đức',        'patient', 'active', DATE_SUB(NOW(), INTERVAL 2 DAY));

-- 2. Danh sách bệnh nhân (15 hồ sơ)
INSERT INTO `patients` (`id`, `user_id`, `patient_code`, `full_name`, `date_of_birth`, `gender`, `phone`, `address`, `notes`, `created_at`) VALUES
(1,  4,  'BN0001', 'Nguyễn Văn An',      '1994-03-12', 'male',   '0912345001', '45 Lê Lợi, Quận 1, TP.HCM',             'Dị ứng nhẹ phấn hoa theo mùa.',         DATE_SUB(NOW(), INTERVAL 120 DAY)),
(2,  5,  'BN0002', 'Trần Thị Bích Ngọc', '1991-08-24', 'female', '0912345002', '112 Hai Bà Trưng, Quận 3, TP.HCM',      'Theo dõi huyết áp định kỳ.',            DATE_SUB(NOW(), INTERVAL 112 DAY)),
(3,  6,  'BN0003', 'Lê Minh Tuấn',       '1988-11-05', 'male',   '0912345003', '78 Nguyễn Trãi, Quận 5, TP.HCM',        'Tiền sử đau lưng do ngồi văn phòng.',   DATE_SUB(NOW(), INTERVAL 98 DAY)),
(4,  7,  'BN0004', 'Phạm Quỳnh Anh',     '1997-01-19', 'female', '0912345004', '204 Cách Mạng Tháng 8, Quận 10, TP.HCM','Làn da nhạy cảm khi giao mùa.',         DATE_SUB(NOW(), INTERVAL 90 DAY)),
(5,  8,  'BN0005', 'Hoàng Gia Bảo',      '2018-06-15', 'male',   '0912345005', '19 Phan Xích Long, Phú Nhuận, TP.HCM',  'Người giám hộ: Hoàng Minh Quân.',       DATE_SUB(NOW(), INTERVAL 76 DAY)),
(6,  9,  'BN0006', 'Vũ Thị Thanh Mai',   '1985-10-30', 'female', '0912345006', '88 Điện Biên Phủ, Bình Thạnh, TP.HCM',  'Không dung nạp lactose.',               DATE_SUB(NOW(), INTERVAL 68 DAY)),
(7,  10, 'BN0007', 'Đỗ Quốc Khánh',      '1976-04-09', 'male',   '0912345007', '310 Võ Văn Ngân, TP. Thủ Đức',          'Tăng huyết áp giai đoạn 1.',            DATE_SUB(NOW(), INTERVAL 55 DAY)),
(8,  11, 'BN0008', 'Bùi Hải Yến',        '1999-12-02', 'female', '0912345008', '55 Nguyễn Thị Minh Khai, Quận 1, TP.HCM','Cận thị 2.5 độ.',                      DATE_SUB(NOW(), INTERVAL 48 DAY)),
(9,  12, 'BN0009', 'Đinh Trọng Nghĩa',   '1993-07-22', 'male',   '0912345009', '142 Cộng Hòa, Tân Bình, TP.HCM',        'Tài khoản tạm khóa theo yêu cầu.',      DATE_SUB(NOW(), INTERVAL 40 DAY)),
(10, 13, 'BN0010', 'Ngô Phương Thảo',    '1996-05-08', 'female', '0912345010', '90 Hoàng Diệu, Quận 4, TP.HCM',         NULL,                                    DATE_SUB(NOW(), INTERVAL 28 DAY)),
(11, 14, 'BN0011', 'Trịnh Quang Vinh',   '1982-09-16', 'male',   '0912345011', '27 Sư Vạn Hạnh, Quận 10, TP.HCM',       'Khám sức khỏe tổng quát 6 tháng/lần.',  DATE_SUB(NOW(), INTERVAL 20 DAY)),
(12, 15, 'BN0012', 'Lương Thị Kim Oanh', '1990-02-27', 'female', '0912345012', '63 Nguyễn Oanh, Gò Vấp, TP.HCM',        NULL,                                    DATE_SUB(NOW(), INTERVAL 14 DAY)),
(13, 16, 'BN0013', 'Phan Hoàng Phúc',    '1995-06-11', 'male',   '0912345013', '15 Nguyễn Hữu Thọ, Quận 7, TP.HCM',     'Chơi thể thao thường xuyên.',           DATE_SUB(NOW(), INTERVAL 9 DAY)),
(14, 17, 'BN0014', 'Dương Ngọc Diễm',    '1992-11-29', 'female', '0912345014', '221 Lý Thường Kiệt, Quận 11, TP.HCM',   NULL,                                    DATE_SUB(NOW(), INTERVAL 5 DAY)),
(15, 18, 'BN0015', 'Trương Minh Đức',    '1987-01-08', 'male',   '0912345015', '84 Lạc Long Quân, Tân Bình, TP.HCM',    'Khám định kỳ răng miệng.',              DATE_SUB(NOW(), INTERVAL 2 DAY));

-- 3. Chuyên khoa (8 chuyên khoa)
INSERT INTO `specialties` (`id`, `specialty_code`, `specialty_name`, `description`, `icon`, `status`) VALUES
(1, 'CK01', 'Nội tổng quát',  'Khám, tầm soát và điều trị các bệnh lý nội khoa thường gặp, tư vấn sức khỏe định kỳ.',             'bi-heart-pulse',     'active'),
(2, 'CK02', 'Tim mạch',       'Chẩn đoán, theo dõi huyết áp, rối loạn nhịp tim và phòng ngừa bệnh lý mạch vành.',                 'bi-activity',        'active'),
(3, 'CK03', 'Da liễu',        'Khám và điều trị các bệnh lý về da, viêm da dị ứng, mụn và chăm sóc da y khoa.',                   'bi-bandaid',         'active'),
(4, 'CK04', 'Nhi khoa',       'Chăm sóc sức khỏe toàn diện cho trẻ sơ sinh và trẻ nhỏ, tư vấn dinh dưỡng phát triển.',           'bi-emoji-smile',     'active'),
(5, 'CK05', 'Tai mũi họng',   'Nội soi chẩn đoán và điều trị viêm xoang, viêm họng, viêm tai giữa và bệnh lý thanh quản.',       'bi-ear',             'active'),
(6, 'CK06', 'Cơ xương khớp',  'Khám và phục hồi các bệnh lý cột sống, thoái hóa khớp, đau vai gáy và chấn thương nhẹ.',          'bi-person-arms-up',  'active'),
(7, 'CK07', 'Mắt',            'Đo khúc xạ, khám tật cận – viễn – loạn thị và theo dõi bệnh lý giác mạc, võng mạc.',              'bi-eye',             'active'),
(8, 'CK08', 'Răng hàm mặt',   'Khám răng định kỳ, lấy cao răng, điều trị sâu răng, nha chu và thẩm mỹ nha khoa.',                 'bi-brightness-high', 'active');

-- 4. Bác sĩ (10 bác sĩ; BS010 ở trạng thái inactive để kiểm thử nghiệp vụ)
INSERT INTO `doctors` (`id`, `doctor_code`, `user_id`, `specialty_id`, `full_name`, `gender`, `date_of_birth`, `phone`, `email`, `avatar`, `degree`, `experience_years`, `description`, `status`) VALUES
(1,  'BS001', NULL, 1, 'Nguyễn Minh Khang', 'male',   '1980-05-14', '0901234501', 'khang.nguyen@cliniccare.vn',    'assets/images/doctors/doc-1.svg',  'BS. CKII',     16, 'Hơn 16 năm kinh nghiệm khám chữa bệnh Nội tổng quát, quản lý bệnh mạn tính (tăng huyết áp, đái tháo đường, rối loạn mỡ máu).', 'active'),
(2,  'BS002', NULL, 2, 'Trần Thảo Vy',      'female', '1983-09-21', '0901234502', 'vy.tran@cliniccare.vn',         'assets/images/doctors/doc-2.svg',  'ThS. BS',      13, 'Chuyên sâu về siêu âm tim, điện tâm đồ và điều trị dự phòng bệnh lý tim mạch cho người trưởng thành và người cao tuổi.',        'active'),
(3,  'BS003', NULL, 6, 'Lê Hoàng Nam',      'male',   '1981-02-11', '0901234503', 'nam.le@cliniccare.vn',          'assets/images/doctors/doc-3.svg',  'BS. CKI',      14, 'Giàu kinh nghiệm điều trị bảo tồn thoái hóa khớp, thoát vị đĩa đệm và tư vấn phục hồi chức năng vận động.',                    'active'),
(4,  'BS004', NULL, 4, 'Phạm Ngọc Lan',     'female', '1986-11-03', '0901234504', 'lan.pham@cliniccare.vn',        'assets/images/doctors/doc-4.svg',  'ThS. BS',      11, 'Tận tâm trong chăm sóc nhi khoa tổng quát, điều trị bệnh hô hấp trẻ em và tư vấn phác đồ dinh dưỡng theo độ tuổi.',             'active'),
(5,  'BS005', NULL, 5, 'Võ Quốc Huy',       'male',   '1985-04-28', '0901234505', 'huy.vo@cliniccare.vn',          'assets/images/doctors/doc-5.svg',  'BS. CKI',      10, 'Chuyên nội soi Tai Mũi Họng ống mềm, điều trị viêm mũi xoang mạn tính và rối loạn giấc ngủ do đường thở.',                      'active'),
(6,  'BS006', NULL, 3, 'Đặng Thu Hà',       'female', '1988-07-19', '0901234506', 'ha.dang@cliniccare.vn',         'assets/images/doctors/doc-6.svg',  'BS. CKI',      9,  'Điều trị hiệu quả viêm da cơ địa, mụn trứng cá, nấm da và tư vấn chăm sóc phục hồi hàng rào bảo vệ da.',                        'active'),
(7,  'BS007', NULL, 7, 'Bùi Đức Anh',       'male',   '1984-12-08', '0901234507', 'anh.bui@cliniccare.vn',         'assets/images/doctors/doc-7.svg',  'ThS. BS',      12, 'Chuyên khám tật khúc xạ học đường, điều trị khô mắt văn phòng và tầm soát đục thủy tinh thể.',                                  'active'),
(8,  'BS008', NULL, 8, 'Hoàng Mỹ Linh',     'female', '1989-03-17', '0901234508', 'linh.hoang@cliniccare.vn',      'assets/images/doctors/doc-8.svg',  'BS. RHM',      8,  'Bác sĩ nha khoa nhẹ nhàng, chuyên điều trị nội nha, chăm sóc nha chu và phục hình răng thẩm mỹ.',                               'active'),
(9,  'BS009', NULL, 2, 'Ngô Thành Đạt',     'male',   '1979-08-25', '0901234509', 'dat.ngo@cliniccare.vn',         'assets/images/doctors/doc-9.svg',  'TS. BS',       18, 'Tiến sĩ chuyên ngành Tim mạch, tư vấn chuyên sâu quản lý suy tim, tăng huyết áp kháng trị và phục hồi tim mạch.',               'active'),
(10, 'BS010', NULL, 1, 'Lý Khánh Linh',     'female', '1990-01-30', '0901234510', 'khanhlinh.ly@cliniccare.vn',    'assets/images/doctors/doc-10.svg', 'BS. Nội khoa', 7,  'Khám tổng quát sức khỏe định kỳ, tư vấn dinh dưỡng và theo dõi sức khỏe tiêu hóa – gan mật (hiện tạm ngừng nhận lịch).',        'inactive');

-- 5. Lịch làm việc của bác sĩ (Thứ 2 -> Thứ 7, ca sáng & ca chiều, slot 30 phút)
INSERT INTO `doctor_schedules` (`doctor_id`, `weekday`, `start_time`, `end_time`, `slot_duration`, `status`) VALUES
-- BS001 (Thứ 2-6 sáng & chiều, Thứ 7 sáng)
(1, 1, '08:00:00', '12:00:00', 30, 'active'), (1, 1, '13:30:00', '17:30:00', 30, 'active'),
(1, 2, '08:00:00', '12:00:00', 30, 'active'), (1, 2, '13:30:00', '17:30:00', 30, 'active'),
(1, 3, '08:00:00', '12:00:00', 30, 'active'), (1, 3, '13:30:00', '17:30:00', 30, 'active'),
(1, 4, '08:00:00', '12:00:00', 30, 'active'), (1, 4, '13:30:00', '17:30:00', 30, 'active'),
(1, 5, '08:00:00', '12:00:00', 30, 'active'), (1, 5, '13:30:00', '17:30:00', 30, 'active'),
(1, 6, '08:00:00', '12:00:00', 30, 'active'),
-- BS002
(2, 1, '08:00:00', '12:00:00', 30, 'active'), (2, 1, '13:30:00', '17:30:00', 30, 'active'),
(2, 2, '08:00:00', '12:00:00', 30, 'active'), (2, 2, '13:30:00', '17:30:00', 30, 'active'),
(2, 3, '08:00:00', '12:00:00', 30, 'active'), (2, 3, '13:30:00', '17:30:00', 30, 'active'),
(2, 4, '08:00:00', '12:00:00', 30, 'active'), (2, 4, '13:30:00', '17:30:00', 30, 'active'),
(2, 5, '08:00:00', '12:00:00', 30, 'active'), (2, 5, '13:30:00', '17:30:00', 30, 'active'),
(2, 6, '08:00:00', '12:00:00', 30, 'active'),
-- BS003
(3, 1, '08:00:00', '12:00:00', 30, 'active'), (3, 1, '13:30:00', '17:30:00', 30, 'active'),
(3, 2, '08:00:00', '12:00:00', 30, 'active'), (3, 2, '13:30:00', '17:30:00', 30, 'active'),
(3, 4, '08:00:00', '12:00:00', 30, 'active'), (3, 4, '13:30:00', '17:30:00', 30, 'active'),
(3, 5, '08:00:00', '12:00:00', 30, 'active'), (3, 5, '13:30:00', '17:30:00', 30, 'active'),
(3, 6, '08:00:00', '12:00:00', 30, 'active'),
-- BS004
(4, 1, '08:00:00', '12:00:00', 30, 'active'), (4, 1, '13:30:00', '17:30:00', 30, 'active'),
(4, 2, '08:00:00', '12:00:00', 30, 'active'), (4, 2, '13:30:00', '17:30:00', 30, 'active'),
(4, 3, '08:00:00', '12:00:00', 30, 'active'), (4, 3, '13:30:00', '17:30:00', 30, 'active'),
(4, 5, '08:00:00', '12:00:00', 30, 'active'), (4, 5, '13:30:00', '17:30:00', 30, 'active'),
(4, 6, '08:00:00', '12:00:00', 30, 'active'), (4, 6, '13:30:00', '17:00:00', 30, 'active'),
-- BS005
(5, 1, '08:00:00', '12:00:00', 30, 'active'), (5, 1, '13:30:00', '17:30:00', 30, 'active'),
(5, 2, '08:00:00', '12:00:00', 30, 'active'), (5, 2, '13:30:00', '17:30:00', 30, 'active'),
(5, 3, '08:00:00', '12:00:00', 30, 'active'), (5, 3, '13:30:00', '17:30:00', 30, 'active'),
(5, 4, '08:00:00', '12:00:00', 30, 'active'), (5, 4, '13:30:00', '17:30:00', 30, 'active'),
(5, 6, '08:00:00', '12:00:00', 30, 'active'), (5, 6, '13:30:00', '17:00:00', 30, 'active'),
-- BS006
(6, 1, '08:00:00', '12:00:00', 30, 'active'), (6, 1, '13:30:00', '17:30:00', 30, 'active'),
(6, 3, '08:00:00', '12:00:00', 30, 'active'), (6, 3, '13:30:00', '17:30:00', 30, 'active'),
(6, 4, '08:00:00', '12:00:00', 30, 'active'), (6, 4, '13:30:00', '17:30:00', 30, 'active'),
(6, 5, '08:00:00', '12:00:00', 30, 'active'), (6, 5, '13:30:00', '17:30:00', 30, 'active'),
(6, 6, '08:00:00', '12:00:00', 30, 'active'), (6, 6, '13:30:00', '17:00:00', 30, 'active'),
-- BS007
(7, 1, '08:00:00', '12:00:00', 30, 'active'), (7, 1, '13:30:00', '17:30:00', 30, 'active'),
(7, 2, '08:00:00', '12:00:00', 30, 'active'), (7, 2, '13:30:00', '17:30:00', 30, 'active'),
(7, 4, '08:00:00', '12:00:00', 30, 'active'), (7, 4, '13:30:00', '17:30:00', 30, 'active'),
(7, 5, '08:00:00', '12:00:00', 30, 'active'), (7, 5, '13:30:00', '17:30:00', 30, 'active'),
(7, 6, '08:00:00', '12:00:00', 30, 'active'),
-- BS008
(8, 1, '08:00:00', '12:00:00', 30, 'active'), (8, 1, '13:30:00', '17:30:00', 30, 'active'),
(8, 2, '08:00:00', '12:00:00', 30, 'active'), (8, 2, '13:30:00', '17:30:00', 30, 'active'),
(8, 3, '08:00:00', '12:00:00', 30, 'active'), (8, 3, '13:30:00', '17:30:00', 30, 'active'),
(8, 5, '08:00:00', '12:00:00', 30, 'active'), (8, 5, '13:30:00', '17:30:00', 30, 'active'),
(8, 6, '08:00:00', '12:00:00', 30, 'active'),
-- BS009
(9, 1, '08:00:00', '12:00:00', 30, 'active'), (9, 2, '08:00:00', '12:00:00', 30, 'active'),
(9, 3, '08:00:00', '12:00:00', 30, 'active'), (9, 4, '13:30:00', '17:30:00', 30, 'active'),
(9, 5, '08:00:00', '12:00:00', 30, 'active'), (9, 6, '08:00:00', '12:00:00', 30, 'active'),
-- BS010 (tạm ngừng)
(10, 2, '08:00:00', '12:00:00', 30, 'inactive'), (10, 4, '13:30:00', '17:30:00', 30, 'inactive');

-- 6. Lịch khám (28 lịch khám trải đều 5 tháng gần đây, hôm nay và tuần tới, không trùng khung giờ bác sĩ)
INSERT INTO `appointments` (`id`, `appointment_code`, `patient_id`, `doctor_id`, `specialty_id`, `appointment_date`, `start_time`, `end_time`, `reason`, `note`, `cancel_reason`, `status`, `created_by`, `created_at`) VALUES
-- Hôm nay (6 lịch khám với đa dạng trạng thái)
(1,  'LK2026-0001', 1,  1, 1, CURDATE(),                             '08:30:00', '09:00:00', 'Khám sức khỏe định kỳ và kiểm tra chỉ số đường huyết',          'Nhịn ăn sáng trước khi đến', NULL, 'completed',   4,  DATE_SUB(NOW(), INTERVAL 2 DAY)),
(2,  'LK2026-0002', 2,  2, 2, CURDATE(),                             '09:30:00', '10:00:00', 'Tái khám kiểm tra huyết áp và đo điện tâm đồ',                  'Mang theo đơn thuốc cũ',     NULL, 'in_progress', 5,  DATE_SUB(NOW(), INTERVAL 2 DAY)),
(3,  'LK2026-0003', 3,  3, 6, CURDATE(),                             '10:30:00', '11:00:00', 'Đau mỏi vùng cổ vai gáy kéo dài 2 tuần',                        NULL,                         NULL, 'confirmed',   6,  DATE_SUB(NOW(), INTERVAL 1 DAY)),
(4,  'LK2026-0004', 4,  6, 3, CURDATE(),                             '14:00:00', '14:30:00', 'Kích ứng da mặt và nổi mẩn đỏ khi thay đổi thời tiết',          NULL,                         NULL, 'pending',     7,  DATE_SUB(NOW(), INTERVAL 5 HOUR)),
(5,  'LK2026-0005', 5,  4, 4, CURDATE(),                             '15:00:00', '15:30:00', 'Bé ho nhẹ và sổ mũi 3 ngày',                                    'Phụ huynh đi cùng',          NULL, 'pending',     8,  DATE_SUB(NOW(), INTERVAL 3 HOUR)),
(6,  'LK2026-0006', 10, 5, 5, CURDATE(),                             '16:00:00', '16:30:00', 'Đau rát họng, nghẹt mũi vào buổi sáng',                         NULL,                         NULL, 'confirmed',   13, DATE_SUB(NOW(), INTERVAL 1 DAY)),
-- Sắp tới (6 lịch khám)
(7,  'LK2026-0007', 1,  7, 7, DATE_ADD(CURDATE(), INTERVAL 1 DAY),   '09:00:00', '09:30:00', 'Đo lại độ cận và khám khô mắt do dùng máy tính nhiều',          NULL,                         NULL, 'confirmed',   4,  NOW()),
(8,  'LK2026-0008', 7,  9, 2, DATE_ADD(CURDATE(), INTERVAL 1 DAY),   '10:00:00', '10:30:00', 'Tư vấn điều chỉnh phác đồ hạ huyết áp',                         NULL,                         NULL, 'pending',     10, NOW()),
(9,  'LK2026-0009', 8,  8, 8, DATE_ADD(CURDATE(), INTERVAL 2 DAY),   '14:30:00', '15:00:00', 'Lấy cao răng và kiểm tra răng hàm dưới',                        NULL,                         NULL, 'pending',     11, NOW()),
(10, 'LK2026-0010', 13, 3, 6, DATE_ADD(CURDATE(), INTERVAL 3 DAY),   '08:30:00', '09:00:00', 'Đau cổ chân nhẹ sau khi chạy bộ',                               NULL,                         NULL, 'confirmed',   16, NOW()),
(11, 'LK2026-0011', 14, 6, 3, DATE_ADD(CURDATE(), INTERVAL 4 DAY),   '15:00:00', '15:30:00', 'Tư vấn chăm sóc da và điều trị mụn nội tiết',                   NULL,                         NULL, 'pending',     17, NOW()),
(12, 'LK2026-0012', 1,  8, 8, DATE_ADD(CURDATE(), INTERVAL 5 DAY),   '10:00:00', '10:30:00', 'Kiểm tra răng định kỳ 6 tháng',                                 NULL,                         NULL, 'pending',     4,  NOW()),
-- Quá khứ gần & các tháng trước (phục vụ biểu đồ thống kê & lịch sử bệnh án)
(13, 'LK2026-0013', 6,  1, 1, DATE_SUB(CURDATE(), INTERVAL 1 DAY),   '09:00:00', '09:30:00', 'Đau thượng vị nhẹ sau ăn, đầy hơi',                             NULL,                         NULL, 'completed',   9,  DATE_SUB(NOW(), INTERVAL 4 DAY)),
(14, 'LK2026-0014', 11, 3, 6, DATE_SUB(CURDATE(), INTERVAL 2 DAY),   '15:00:00', '15:30:00', 'Đau khớp gối phải khi leo cầu thang',                           NULL,                         NULL, 'completed',   14, DATE_SUB(NOW(), INTERVAL 5 DAY)),
(15, 'LK2026-0015', 1,  5, 5, DATE_SUB(CURDATE(), INTERVAL 6 DAY),   '10:00:00', '10:30:00', 'Nội soi mũi xoang do nghẹt mũi kéo dài',                        NULL,                         NULL, 'completed',   4,  DATE_SUB(NOW(), INTERVAL 10 DAY)),
(16, 'LK2026-0016', 12, 6, 3, DATE_SUB(CURDATE(), INTERVAL 7 DAY),   '14:30:00', '15:00:00', 'Khám viêm da dị ứng vùng cánh tay',                             NULL, 'Bệnh nhân bận công tác đột xuất', 'cancelled', 15, DATE_SUB(NOW(), INTERVAL 12 DAY)),
(17, 'LK2026-0017', 9,  1, 1, DATE_SUB(CURDATE(), INTERVAL 14 DAY),  '11:00:00', '11:30:00', 'Khám mệt mỏi, khó ngủ ban đêm',                                 'Không liên lạc được',        NULL, 'no_show',     12, DATE_SUB(NOW(), INTERVAL 18 DAY)),
(18, 'LK2026-0018', 1,  2, 2, DATE_SUB(CURDATE(), INTERVAL 16 DAY),  '15:30:00', '16:00:00', 'Kiểm tra nhịp tim nhanh sau vận động',                          NULL, 'Thay đổi lịch làm việc cá nhân', 'cancelled', 4,  DATE_SUB(NOW(), INTERVAL 20 DAY)),
(19, 'LK2026-0019', 2,  2, 2, DATE_SUB(CURDATE(), INTERVAL 22 DAY),  '09:00:00', '09:30:00', 'Đo huyết áp và kiểm tra mỡ máu định kỳ',                        NULL,                         NULL, 'completed',   5,  DATE_SUB(NOW(), INTERVAL 25 DAY)),
(20, 'LK2026-0020', 5,  4, 4, DATE_SUB(CURDATE(), INTERVAL 28 DAY),  '10:30:00', '11:00:00', 'Khám dinh dưỡng và kiểm tra cân nặng định kỳ cho bé',           NULL,                         NULL, 'completed',   8,  DATE_SUB(NOW(), INTERVAL 32 DAY)),
(21, 'LK2026-0021', 7,  9, 2, DATE_SUB(CURDATE(), INTERVAL 38 DAY),  '08:30:00', '09:00:00', 'Khám chuyên sâu tim mạch và tư vấn chế độ ăn giảm muối',        NULL,                         NULL, 'completed',   10, DATE_SUB(NOW(), INTERVAL 42 DAY)),
(22, 'LK2026-0022', 8,  7, 7, DATE_SUB(CURDATE(), INTERVAL 45 DAY),  '14:00:00', '14:30:00', 'Mỏi mắt và nhức đầu khi đọc sách buổi tối',                     NULL,                         NULL, 'completed',   11, DATE_SUB(NOW(), INTERVAL 49 DAY)),
(23, 'LK2026-0023', 15, 8, 8, DATE_SUB(CURDATE(), INTERVAL 52 DAY),  '09:30:00', '10:00:00', 'Ê buốt răng hàm trên bên trái khi uống nước lạnh',              NULL,                         NULL, 'completed',   18, DATE_SUB(NOW(), INTERVAL 56 DAY)),
(24, 'LK2026-0024', 4,  6, 3, DATE_SUB(CURDATE(), INTERVAL 64 DAY),  '15:00:00', '15:30:00', 'Khám mẩn ngứa da vùng cổ',                                      NULL,                         NULL, 'completed',   7,  DATE_SUB(NOW(), INTERVAL 68 DAY)),
(25, 'LK2026-0025', 3,  3, 6, DATE_SUB(CURDATE(), INTERVAL 78 DAY),  '10:00:00', '10:30:00', 'Đau thắt lưng sau khi ngồi làm việc nhiều giờ',                 NULL,                         NULL, 'completed',   6,  DATE_SUB(NOW(), INTERVAL 82 DAY)),
(26, 'LK2026-0026', 10, 5, 5, DATE_SUB(CURDATE(), INTERVAL 92 DAY),  '09:00:00', '09:30:00', 'Khàn tiếng kéo dài 1 tuần',                                     NULL,                         NULL, 'completed',   13, DATE_SUB(NOW(), INTERVAL 96 DAY)),
(27, 'LK2026-0027', 6,  1, 1, DATE_SUB(CURDATE(), INTERVAL 108 DAY), '08:30:00', '09:00:00', 'Khám sức khỏe tổng quát đầu quý',                               NULL,                         NULL, 'completed',   9,  DATE_SUB(NOW(), INTERVAL 112 DAY)),
(28, 'LK2026-0028', 11, 1, 1, DATE_SUB(CURDATE(), INTERVAL 122 DAY), '14:00:00', '14:30:00', 'Đặt lịch tư vấn xét nghiệm tổng quát',                          NULL, 'Đổi sang khám tại chi nhánh khác', 'cancelled', 2, DATE_SUB(NOW(), INTERVAL 125 DAY));

-- 7. Hồ sơ bệnh án mẫu (12 hồ sơ gắn 1-1 với 12 lịch khám đã hoàn thành - dữ liệu giả lập)
INSERT INTO `medical_records` (`id`, `record_code`, `appointment_id`, `patient_id`, `doctor_id`, `examination_date`, `reason`, `symptoms`, `diagnosis`, `treatment`, `notes`, `created_by`, `created_at`) VALUES
(1,  'BA2026-0001', 1,  1,  1, CURDATE(),                            'Khám sức khỏe định kỳ và kiểm tra đường huyết',       'Thể trạng ổn định, không sốt, không đau đầu, huyết áp 120/78 mmHg.',                              'Sức khỏe tổng quát ổn định; đường huyết lúc đói trong ngưỡng bình thường (mô phỏng).',  'Duy trì chế độ ăn cân bằng, tập thể dục 30 phút/ngày, hạn chế đồ ngọt.',                        'Hẹn tái khám định kỳ sau 6 tháng.',                 2, NOW()),
(2,  'BA2026-0002', 13, 6,  1, DATE_SUB(CURDATE(), INTERVAL 1 DAY),  'Đau thượng vị nhẹ sau ăn, đầy hơi',                   'Đau âm ỉ vùng thượng vị sau bữa ăn khoảng 1 giờ, ợ hơi nhẹ, không buồn nôn.',                     'Viêm dạ dày mức độ nhẹ (dữ liệu mô phỏng học tập).',                                    'Điều chỉnh ăn uống đúng giờ, tránh đồ cay nóng và caffeine; theo dõi 14 ngày.',                 'Tái khám nếu triệu chứng kéo dài quá 2 tuần.',      2, DATE_SUB(NOW(), INTERVAL 1 DAY)),
(3,  'BA2026-0003', 14, 11, 3, DATE_SUB(CURDATE(), INTERVAL 2 DAY),  'Đau khớp gối phải khi leo cầu thang',                 'Đau mặt trước khớp gối phải khi vận động mạnh, không sưng nóng đỏ, biên độ gấp duỗi bình thường.','Căng cơ quanh khớp gối / dấu hiệu sớm thoái hóa khớp gối mức độ nhẹ (mô phỏng).',        'Chườm ấm 15 phút mỗi tối, tập tăng sức mạnh cơ tứ đầu đùi, tránh mang vác nặng.',               'Tái khám đánh giá lại sau 4 tuần.',                 2, DATE_SUB(NOW(), INTERVAL 2 DAY)),
(4,  'BA2026-0004', 15, 1,  5, DATE_SUB(CURDATE(), INTERVAL 6 DAY),  'Nội soi mũi xoang do nghẹt mũi kéo dài',              'Nghẹt mũi 2 bên buổi sáng, hắt hơi khi gặp bụi, niêm mạc mũi phù nề nhẹ.',                        'Viêm mũi dị ứng thời tiết (dữ liệu mô phỏng).',                                         'Rửa mũi nước muối sinh lý 2 lần/ngày, giữ ấm cổ họng, đeo khẩu trang khi ra ngoài.',            'Đã thuyên giảm tốt, tái khám khi cần.',             3, DATE_SUB(NOW(), INTERVAL 6 DAY)),
(5,  'BA2026-0005', 19, 2,  2, DATE_SUB(CURDATE(), INTERVAL 22 DAY), 'Đo huyết áp và kiểm tra mỡ máu định kỳ',              'Huyết áp đo tại phòng khám 132/84 mmHg, nhịp tim đều 76 lần/phút, không đau ngực.',               'Tiền tăng huyết áp mức độ nhẹ (mô phỏng).',                                              'Giảm muối dưới 5g/ngày, đi bộ nhanh 30 phút mỗi ngày, theo dõi huyết áp tại nhà.',              'Tái khám sau 3–4 tuần để đánh giá lại.',            2, DATE_SUB(NOW(), INTERVAL 22 DAY)),
(6,  'BA2026-0006', 20, 5,  4, DATE_SUB(CURDATE(), INTERVAL 28 DAY), 'Khám dinh dưỡng và kiểm tra cân nặng định kỳ cho bé', 'Bé hoạt bát, ăn uống bình thường, chiều cao và cân nặng nằm trong chuẩn phát triển.',             'Phát triển thể chất bình thường theo độ tuổi (mô phỏng).',                              'Bổ sung đa dạng rau xanh, sữa và đạm tự nhiên, đảm bảo ngủ đủ giấc.',                           'Theo dõi định kỳ mỗi 6 tháng.',                     3, DATE_SUB(NOW(), INTERVAL 28 DAY)),
(7,  'BA2026-0007', 21, 7,  9, DATE_SUB(CURDATE(), INTERVAL 38 DAY), 'Khám chuyên sâu tim mạch và tư vấn giảm muối',        'Huyết áp 138/86 mmHg, không khó thở, điện tâm đồ nhịp xoang đều.',                                'Tăng huyết áp giai đoạn 1 ổn định (mô phỏng).',                                         'Duy trì chế độ dinh dưỡng DASH, đo huyết áp sáng – tối và ghi chép sổ theo dõi.',               'Tái khám sau 1 tháng.',                             2, DATE_SUB(NOW(), INTERVAL 38 DAY)),
(8,  'BA2026-0008', 22, 8,  7, DATE_SUB(CURDATE(), INTERVAL 45 DAY), 'Mỏi mắt và nhức đầu khi đọc sách buổi tối',           'Thị lực 2 mắt giảm nhẹ khi nhìn xa, mắt khô nhẹ vào cuối ngày.',                                  'Cận thị nhẹ kèm hội chứng mỏi mắt điều tiết (mô phỏng).',                               'Áp dụng quy tắc 20-20-20 khi dùng màn hình, nhỏ nước mắt nhân tạo không chất bảo quản.',        'Đo lại khúc xạ sau 6 tháng.',                       3, DATE_SUB(NOW(), INTERVAL 45 DAY)),
(9,  'BA2026-0009', 23, 15, 8, DATE_SUB(CURDATE(), INTERVAL 52 DAY), 'Ê buốt răng hàm trên bên trái khi uống lạnh',         'Có mảng bám vôi răng vùng kẽ răng, tổn thương men răng nông tại răng hàm trên.',                  'Sâu men răng giai đoạn sớm và viêm nướu nhẹ (mô phỏng).',                               'Lấy cao răng sạch, hướng dẫn chải răng đúng kỹ thuật và dùng chỉ nha khoa mỗi tối.',            'Kiểm tra lại sau 6 tháng.',                         2, DATE_SUB(NOW(), INTERVAL 52 DAY)),
(10, 'BA2026-0010', 24, 4,  6, DATE_SUB(CURDATE(), INTERVAL 64 DAY), 'Khám mẩn ngứa da vùng cổ',                            'Mảng hồng ban nhẹ vùng cổ, ngứa ít, không rỉ dịch, không sốt.',                                   'Viêm da tiếp xúc kích ứng nhẹ (mô phỏng).',                                             'Tránh mỹ phẩm có hương liệu mạnh, dưỡng ẩm phục hồi hàng rào da dịu nhẹ.',                      'Tái khám nếu không giảm sau 10 ngày.',              3, DATE_SUB(NOW(), INTERVAL 64 DAY)),
(11, 'BA2026-0011', 25, 3,  3, DATE_SUB(CURDATE(), INTERVAL 78 DAY), 'Đau thắt lưng sau khi ngồi làm việc nhiều giờ',       'Co cứng nhẹ cơ cạnh sống thắt lưng, không tê lan xuống chân, vận động cúi ngửa bình thường.',     'Căng cơ thắt lưng do tư thế ngồi kéo dài (mô phỏng).',                                  'Điều chỉnh ghế công thái học, đứng dậy vận động mỗi 45 phút, tập giãn cơ lưng.',                'Theo dõi thêm tại nhà.',                            2, DATE_SUB(NOW(), INTERVAL 78 DAY)),
(12, 'BA2026-0012', 26, 10, 5, DATE_SUB(CURDATE(), INTERVAL 92 DAY), 'Khàn tiếng kéo dài 1 tuần',                           'Giọng khàn nhẹ, niêm mạc họng hơi đỏ, không sốt cao, không khó nuốt.',                            'Viêm thanh quản cấp mức độ nhẹ (mô phỏng).',                                            'Hạn chế nói lớn, uống đủ nước ấm, súc họng nước muối loãng sáng và tối.',                       'Tái khám nếu khàn tiếng kéo dài hơn 2 tuần.',       3, DATE_SUB(NOW(), INTERVAL 92 DAY));

-- 8. Cấu hình hệ thống phòng khám (10 thiết lập)
INSERT INTO `clinic_settings` (`setting_key`, `setting_value`, `description`) VALUES
('clinic_name',           'Phòng khám Đa khoa ClinicCare',                  'Tên hiển thị chính thức của phòng khám'),
('clinic_phone',          '1900 6868',                                      'Số điện thoại / Hotline hỗ trợ bệnh nhân'),
('clinic_email',          'contact@cliniccare.vn',                          'Email liên hệ chính thức'),
('clinic_address',        '128 Nguyễn Văn Cừ, Quận 5, TP. Hồ Chí Minh',     'Địa chỉ trụ sở phòng khám'),
('work_start_time',       '08:00',                                          'Giờ bắt đầu làm việc hằng ngày'),
('work_end_time',         '17:30',                                          'Giờ kết thúc làm việc hằng ngày'),
('lunch_start_time',      '12:00',                                          'Giờ bắt đầu nghỉ trưa'),
('lunch_end_time',        '13:30',                                          'Giờ kết thúc nghỉ trưa'),
('default_slot_duration', '30',                                             'Thời lượng mặc định mỗi khung khám (phút)'),
('cancel_before_hours',   '2',                                              'Số giờ tối thiểu trước giờ hẹn mà bệnh nhân được phép hủy lịch');
