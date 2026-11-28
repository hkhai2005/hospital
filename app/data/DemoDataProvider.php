<?php
/**
 * ClinicCare - Tầng dữ liệu Demo có cấu trúc (Phase 2)
 *
 * Mọi cấu trúc mảng và tên trường đều khớp chính xác với thiết kế MySQL (cliniccare_db)
 * để các giai đoạn tiếp theo chỉ cần thay bằng các lớp MySQLi Model (dùng $conn) mà không phải chỉnh sửa lại tầng View.
 */

class DemoDataProvider
{
    public static function getSettings(): array
    {
        return [
            'clinic_name'           => 'Phòng khám Đa khoa ClinicCare',
            'clinic_phone'          => '1900 6868',
            'clinic_email'          => 'contact@cliniccare.vn',
            'clinic_address'        => '128 Nguyễn Văn Cừ, Quận 5, TP. Hồ Chí Minh',
            'work_start_time'       => '08:00',
            'work_end_time'         => '17:30',
            'lunch_start_time'      => '12:00',
            'lunch_end_time'        => '13:30',
            'default_slot_duration' => '30',
            'cancel_before_hours'   => '2',
        ];
    }

    public static function getSpecialties(): array
    {
        return [
            ['id' => 1, 'specialty_code' => 'CK01', 'specialty_name' => 'Nội tổng quát',  'description' => 'Khám, tầm soát và điều trị các bệnh lý nội khoa thường gặp, tư vấn sức khỏe định kỳ.', 'icon' => 'bi-heart-pulse',  'status' => 'active',   'doctor_count' => 2],
            ['id' => 2, 'specialty_code' => 'CK02', 'specialty_name' => 'Tim mạch',       'description' => 'Chẩn đoán, theo dõi huyết áp, rối loạn nhịp tim và phòng ngừa bệnh lý mạch vành.',   'icon' => 'bi-activity',     'status' => 'active',   'doctor_count' => 2],
            ['id' => 3, 'specialty_code' => 'CK03', 'specialty_name' => 'Da liễu',        'description' => 'Khám và điều trị các bệnh lý về da, viêm da dị ứng, mụn và chăm sóc da y khoa.',    'icon' => 'bi-bandaid',      'status' => 'active',   'doctor_count' => 1],
            ['id' => 4, 'specialty_code' => 'CK04', 'specialty_name' => 'Nhi khoa',       'description' => 'Chăm sóc sức khỏe toàn diện cho trẻ sơ sinh và trẻ nhỏ, tư vấn dinh dưỡng phát triển.', 'icon' => 'bi-emoji-smile',  'status' => 'active',   'doctor_count' => 1],
            ['id' => 5, 'specialty_code' => 'CK05', 'specialty_name' => 'Tai mũi họng',   'description' => 'Nội soi chẩn đoán và điều trị viêm xoang, viêm họng, viêm tai giữa và bệnh lý thanh quản.', 'icon' => 'bi-ear',          'status' => 'active',   'doctor_count' => 1],
            ['id' => 6, 'specialty_code' => 'CK06', 'specialty_name' => 'Cơ xương khớp',  'description' => 'Khám và phục hồi các bệnh lý cột sống, thoái hóa khớp, đau vai gáy và chấn thương nhẹ.', 'icon' => 'bi-person-arms-up','status' => 'active',  'doctor_count' => 1],
            ['id' => 7, 'specialty_code' => 'CK07', 'specialty_name' => 'Mắt',            'description' => 'Đo khúc xạ, khám tật cận – viễn – loạn thị và theo dõi bệnh lý giác mạc, võng mạc.',  'icon' => 'bi-eye',          'status' => 'active',   'doctor_count' => 1],
            ['id' => 8, 'specialty_code' => 'CK08', 'specialty_name' => 'Răng hàm mặt',   'description' => 'Khám răng định kỳ, lấy cao răng, điều trị sâu răng, nha chu và thẩm mỹ nha khoa.',    'icon' => 'bi-brightness-high','status' => 'active', 'doctor_count' => 1],
        ];
    }

    public static function getDoctors(): array
    {
        return [
            [
                'id' => 1, 'doctor_code' => 'BS001', 'full_name' => 'Nguyễn Minh Khang', 'specialty_id' => 1, 'specialty_name' => 'Nội tổng quát',
                'gender' => 'male', 'date_of_birth' => '1980-05-14', 'phone' => '0901234501', 'email' => 'khang.nguyen@cliniccare.vn',
                'avatar' => 'assets/images/doctors/doc-1.svg', 'degree' => 'BS. CKII', 'experience_years' => 16, 'status' => 'active',
                'description' => 'Hơn 16 năm kinh nghiệm khám chữa bệnh Nội tổng quát, quản lý bệnh mạn tính (tăng huyết áp, đái tháo đường, rối loạn mỡ máu).',
            ],
            [
                'id' => 2, 'doctor_code' => 'BS002', 'full_name' => 'Trần Thảo Vy', 'specialty_id' => 2, 'specialty_name' => 'Tim mạch',
                'gender' => 'female', 'date_of_birth' => '1983-09-21', 'phone' => '0901234502', 'email' => 'vy.tran@cliniccare.vn',
                'avatar' => 'assets/images/doctors/doc-2.svg', 'degree' => 'ThS. BS', 'experience_years' => 13, 'status' => 'active',
                'description' => 'Chuyên sâu về siêu âm tim, điện tâm đồ và điều trị dự phòng bệnh lý tim mạch cho người trưởng thành và người cao tuổi.',
            ],
            [
                'id' => 3, 'doctor_code' => 'BS003', 'full_name' => 'Lê Hoàng Nam', 'specialty_id' => 6, 'specialty_name' => 'Cơ xương khớp',
                'gender' => 'male', 'date_of_birth' => '1981-02-11', 'phone' => '0901234503', 'email' => 'nam.le@cliniccare.vn',
                'avatar' => 'assets/images/doctors/doc-3.svg', 'degree' => 'BS. CKI', 'experience_years' => 14, 'status' => 'active',
                'description' => 'Giàu kinh nghiệm điều trị bảo tồn thoái hóa khớp, thoát vị đĩa đệm và tư vấn phục hồi chức năng vận động.',
            ],
            [
                'id' => 4, 'doctor_code' => 'BS004', 'full_name' => 'Phạm Ngọc Lan', 'specialty_id' => 4, 'specialty_name' => 'Nhi khoa',
                'gender' => 'female', 'date_of_birth' => '1986-11-03', 'phone' => '0901234504', 'email' => 'lan.pham@cliniccare.vn',
                'avatar' => 'assets/images/doctors/doc-4.svg', 'degree' => 'ThS. BS', 'experience_years' => 11, 'status' => 'active',
                'description' => 'Tận tâm trong chăm sóc nhi khoa tổng quát, điều trị bệnh hô hấp trẻ em và tư vấn phác đồ dinh dưỡng theo độ tuổi.',
            ],
            [
                'id' => 5, 'doctor_code' => 'BS005', 'full_name' => 'Võ Quốc Huy', 'specialty_id' => 5, 'specialty_name' => 'Tai mũi họng',
                'gender' => 'male', 'date_of_birth' => '1985-04-28', 'phone' => '0901234505', 'email' => 'huy.vo@cliniccare.vn',
                'avatar' => 'assets/images/doctors/doc-5.svg', 'degree' => 'BS. CKI', 'experience_years' => 10, 'status' => 'active',
                'description' => 'Chuyên nội soi Tai Mũi Họng ống mềm, điều trị viêm mũi xoang mạn tính và rối loạn giấc ngủ do đường thở.',
            ],
            [
                'id' => 6, 'doctor_code' => 'BS006', 'full_name' => 'Đặng Thu Hà', 'specialty_id' => 3, 'specialty_name' => 'Da liễu',
                'gender' => 'female', 'date_of_birth' => '1988-07-19', 'phone' => '0901234506', 'email' => 'ha.dang@cliniccare.vn',
                'avatar' => 'assets/images/doctors/doc-6.svg', 'degree' => 'BS. CKI', 'experience_years' => 9, 'status' => 'active',
                'description' => 'Điều trị hiệu quả viêm da cơ địa, mụn trứng cá, nấm da và tư vấn chăm sóc phục hồi hàng rào bảo vệ da.',
            ],
            [
                'id' => 7, 'doctor_code' => 'BS007', 'full_name' => 'Bùi Đức Anh', 'specialty_id' => 7, 'specialty_name' => 'Mắt',
                'gender' => 'male', 'date_of_birth' => '1984-12-08', 'phone' => '0901234507', 'email' => 'anh.bui@cliniccare.vn',
                'avatar' => 'assets/images/doctors/doc-7.svg', 'degree' => 'ThS. BS', 'experience_years' => 12, 'status' => 'active',
                'description' => 'Chuyên khám tật khúc xạ học đường, điều trị khô mắt văn phòng và tầm soát đục thủy tinh thể.',
            ],
            [
                'id' => 8, 'doctor_code' => 'BS008', 'full_name' => 'Hoàng Mỹ Linh', 'specialty_id' => 8, 'specialty_name' => 'Răng hàm mặt',
                'gender' => 'female', 'date_of_birth' => '1989-03-17', 'phone' => '0901234508', 'email' => 'linh.hoang@cliniccare.vn',
                'avatar' => 'assets/images/doctors/doc-8.svg', 'degree' => 'BS. RHM', 'experience_years' => 8, 'status' => 'active',
                'description' => 'Bác sĩ nha khoa nhẹ nhàng, chuyên điều trị nội nha, chăm sóc nha chu và phục hình răng thẩm mỹ.',
            ],
            [
                'id' => 9, 'doctor_code' => 'BS009', 'full_name' => 'Ngô Thành Đạt', 'specialty_id' => 2, 'specialty_name' => 'Tim mạch',
                'gender' => 'male', 'date_of_birth' => '1979-08-25', 'phone' => '0901234509', 'email' => 'dat.ngo@cliniccare.vn',
                'avatar' => 'assets/images/doctors/doc-9.svg', 'degree' => 'TS. BS', 'experience_years' => 18, 'status' => 'active',
                'description' => 'Tiến sĩ chuyên ngành Tim mạch, tư vấn chuyên sâu quản lý suy tim, tăng huyết áp kháng trị và phục hồi tim mạch.',
            ],
            [
                'id' => 10, 'doctor_code' => 'BS010', 'full_name' => 'Lý Khánh Linh', 'specialty_id' => 1, 'specialty_name' => 'Nội tổng quát',
                'gender' => 'female', 'date_of_birth' => '1990-01-30', 'phone' => '0901234510', 'email' => 'khanhlinh.ly@cliniccare.vn',
                'avatar' => 'assets/images/doctors/doc-10.svg', 'degree' => 'BS. Nội khoa', 'experience_years' => 7, 'status' => 'inactive',
                'description' => 'Khám tổng quát sức khỏe định kỳ, tư vấn dinh dưỡng và theo dõi sức khỏe tiêu hóa – gan mật (hiện đang nghỉ phép).',
            ],
        ];
    }

    public static function getDoctorSchedules(int $doctorId = 0): array
    {
        $all = [];
        for ($d = 1; $d <= 10; $d++) {
            for ($w = 1; $w <= 6; $w++) {
                // Nghỉ luân phiên 1 ngày trong tuần cho thực tế
                if (($d % 6) === $w) {
                    continue;
                }
                $all[] = [
                    'id'            => ($d * 20) + ($w * 2) - 1,
                    'doctor_id'     => $d,
                    'weekday'       => $w,
                    'start_time'    => '08:00:00',
                    'end_time'      => '12:00:00',
                    'slot_duration' => 30,
                    'status'        => 'active',
                ];
                if ($w < 6) {
                    $all[] = [
                        'id'            => ($d * 20) + ($w * 2),
                        'doctor_id'     => $d,
                        'weekday'       => $w,
                        'start_time'    => '13:30:00',
                        'end_time'      => '17:30:00',
                        'slot_duration' => 30,
                        'status'        => 'active',
                    ];
                }
            }
        }
        if ($doctorId > 0) {
            return array_values(array_filter($all, fn($s) => $s['doctor_id'] === $doctorId));
        }
        return $all;
    }

    public static function getPatients(): array
    {
        return [
            ['id' => 1,  'user_id' => 4,  'patient_code' => 'BN0001', 'full_name' => 'Nguyễn Văn An',     'date_of_birth' => '1994-03-12', 'gender' => 'male',   'phone' => '0912345001', 'email' => 'an.nguyen@demo.vn',     'address' => '45 Lê Lợi, Quận 1, TP.HCM',           'status' => 'active', 'notes' => 'Dị ứng nhẹ phấn hoa theo mùa.', 'created_at' => '2026-07-10 09:15:00'],
            ['id' => 2,  'user_id' => 5,  'patient_code' => 'BN0002', 'full_name' => 'Trần Thị Bích Ngọc','date_of_birth' => '1991-08-24', 'gender' => 'female', 'phone' => '0912345002', 'email' => 'ngoc.tran@demo.vn',     'address' => '112 Hai Bà Trưng, Quận 3, TP.HCM',    'status' => 'active', 'notes' => 'Theo dõi huyết áp định kỳ.',     'created_at' => '2026-07-18 14:20:00'],
            ['id' => 3,  'user_id' => 6,  'patient_code' => 'BN0003', 'full_name' => 'Lê Minh Tuấn',      'date_of_birth' => '1988-11-05', 'gender' => 'male',   'phone' => '0912345003', 'email' => 'tuan.le@demo.vn',       'address' => '78 Nguyễn Trãi, Quận 5, TP.HCM',      'status' => 'active', 'notes' => 'Tiền sử đau lưng do ngồi văn phòng.', 'created_at' => '2026-08-02 10:05:00'],
            ['id' => 4,  'user_id' => 7,  'patient_code' => 'BN0004', 'full_name' => 'Phạm Quỳnh Anh',    'date_of_birth' => '1997-01-19', 'gender' => 'female', 'phone' => '0912345004', 'email' => 'anh.pham@demo.vn',      'address' => '204 Cách Mạng Tháng 8, Quận 10, TP.HCM','status' => 'active','notes' => '',                               'created_at' => '2026-08-19 16:40:00'],
            ['id' => 5,  'user_id' => 8,  'patient_code' => 'BN0005', 'full_name' => 'Hoàng Gia Bảo',     'date_of_birth' => '2018-06-15', 'gender' => 'male',   'phone' => '0912345005', 'email' => 'bao.hoang@demo.vn',     'address' => '19 Phan Xích Long, Phú Nhuận, TP.HCM','status' => 'active', 'notes' => 'Người giám hộ: Hoàng Minh Quân.','created_at' => '2026-09-05 08:30:00'],
            ['id' => 6,  'user_id' => 9,  'patient_code' => 'BN0006', 'full_name' => 'Vũ Thị Thanh Mai',  'date_of_birth' => '1985-10-30', 'gender' => 'female', 'phone' => '0912345006', 'email' => 'mai.vu@demo.vn',        'address' => '88 Điện Biên Phủ, Bình Thạnh, TP.HCM','status' => 'active', 'notes' => 'Không dung nạp lactose.',        'created_at' => '2026-09-14 11:12:00'],
            ['id' => 7,  'user_id' => 10, 'patient_code' => 'BN0007', 'full_name' => 'Đỗ Quốc Khánh',     'date_of_birth' => '1976-04-09', 'gender' => 'male',   'phone' => '0912345007', 'email' => 'khanh.do@demo.vn',      'address' => '310 Võ Văn Ngân, TP. Thủ Đức',        'status' => 'active', 'notes' => 'Tăng huyết áp giai đoạn 1.',     'created_at' => '2026-10-01 09:50:00'],
            ['id' => 8,  'user_id' => 11, 'patient_code' => 'BN0008', 'full_name' => 'Bùi Hải Yến',       'date_of_birth' => '1999-12-02', 'gender' => 'female', 'phone' => '0912345008', 'email' => 'yen.bui@demo.vn',       'address' => '55 Nguyễn Thị Minh Khai, Quận 1, TP.HCM','status' => 'active','notes' => 'Cận thị 2.5 độ.',              'created_at' => '2026-10-15 15:25:00'],
            ['id' => 9,  'user_id' => 12, 'patient_code' => 'BN0009', 'full_name' => 'Đinh Trọng Nghĩa',  'date_of_birth' => '1993-07-22', 'gender' => 'male',   'phone' => '0912345009', 'email' => 'nghia.dinh@demo.vn',    'address' => '142 Cộng Hòa, Tân Bình, TP.HCM',      'status' => 'locked', 'notes' => 'Tài khoản tạm khóa theo yêu cầu.','created_at' => '2026-10-28 13:10:00'],
            ['id' => 10, 'user_id' => 13, 'patient_code' => 'BN0010', 'full_name' => 'Ngô Phương Thảo',   'date_of_birth' => '1996-05-08', 'gender' => 'female', 'phone' => '0912345010', 'email' => 'thao.ngo@demo.vn',      'address' => '90 Hoàng Diệu, Quận 4, TP.HCM',       'status' => 'active', 'notes' => '',                               'created_at' => '2026-11-08 08:45:00'],
            ['id' => 11, 'user_id' => 14, 'patient_code' => 'BN0011', 'full_name' => 'Trịnh Quang Vinh',  'date_of_birth' => '1982-09-16', 'gender' => 'male',   'phone' => '0912345011', 'email' => 'vinh.trinh@demo.vn',    'address' => '27 Sư Vạn Hạnh, Quận 10, TP.HCM',     'status' => 'active', 'notes' => 'Khám sức khỏe tổng quát 6 tháng/lần.', 'created_at' => '2026-11-16 10:30:00'],
            ['id' => 12, 'user_id' => 15, 'patient_code' => 'BN0012', 'full_name' => 'Lương Thị Kim Oanh','date_of_birth' => '1990-02-27', 'gender' => 'female', 'phone' => '0912345012', 'email' => 'oanh.luong@demo.vn',    'address' => '63 Nguyễn Oanh, Gò Vấp, TP.HCM',      'status' => 'active', 'notes' => '',                               'created_at' => '2026-11-24 16:05:00'],
        ];
    }

    public static function getAppointments(): array
    {
        $today = date('Y-m-d');
        $tomorrow = date('Y-m-d', strtotime('+1 day'));
        $dayAfter = date('Y-m-d', strtotime('+2 days'));
        $nextWeek = date('Y-m-d', strtotime('+5 days'));
        $yesterday = date('Y-m-d', strtotime('-1 day'));
        $lastWeek = date('Y-m-d', strtotime('-6 days'));
        $twoWeeksAgo = date('Y-m-d', strtotime('-14 days'));

        return [
            ['id' => 1,  'appointment_code' => 'LK20261128001', 'patient_id' => 1,  'patient_code' => 'BN0001', 'patient_name' => 'Nguyễn Văn An',      'patient_phone' => '0912345001', 'doctor_id' => 1, 'doctor_code' => 'BS001', 'doctor_name' => 'Nguyễn Minh Khang', 'specialty_id' => 1, 'specialty_name' => 'Nội tổng quát', 'appointment_date' => $today,       'start_time' => '08:30:00', 'end_time' => '09:00:00', 'reason' => 'Khám sức khỏe định kỳ và kiểm tra chỉ số đường huyết', 'note' => 'Nhịn ăn sáng trước khi đến', 'cancel_reason' => null, 'status' => 'completed',   'created_at' => $yesterday . ' 10:15:00'],
            ['id' => 2,  'appointment_code' => 'LK20261128002', 'patient_id' => 2,  'patient_code' => 'BN0002', 'patient_name' => 'Trần Thị Bích Ngọc', 'patient_phone' => '0912345002', 'doctor_id' => 2, 'doctor_code' => 'BS002', 'doctor_name' => 'Trần Thảo Vy',      'specialty_id' => 2, 'specialty_name' => 'Tim mạch',      'appointment_date' => $today,       'start_time' => '09:30:00', 'end_time' => '10:00:00', 'reason' => 'Tái khám kiểm tra huyết áp và đo điện tâm đồ',          'note' => 'Mang theo đơn thuốc cũ',     'cancel_reason' => null, 'status' => 'in_progress', 'created_at' => $yesterday . ' 15:00:00'],
            ['id' => 3,  'appointment_code' => 'LK20261128003', 'patient_id' => 3,  'patient_code' => 'BN0003', 'patient_name' => 'Lê Minh Tuấn',       'patient_phone' => '0912345003', 'doctor_id' => 3, 'doctor_code' => 'BS003', 'doctor_name' => 'Lê Hoàng Nam',      'specialty_id' => 6, 'specialty_name' => 'Cơ xương khớp', 'appointment_date' => $today,       'start_time' => '10:30:00', 'end_time' => '11:00:00', 'reason' => 'Đau mỏi vùng cổ vai gáy kéo dài 2 tuần',               'note' => '',                           'cancel_reason' => null, 'status' => 'confirmed',   'created_at' => $yesterday . ' 16:40:00'],
            ['id' => 4,  'appointment_code' => 'LK20261128004', 'patient_id' => 4,  'patient_code' => 'BN0004', 'patient_name' => 'Phạm Quỳnh Anh',     'patient_phone' => '0912345004', 'doctor_id' => 6, 'doctor_code' => 'BS006', 'doctor_name' => 'Đặng Thu Hà',       'specialty_id' => 3, 'specialty_name' => 'Da liễu',       'appointment_date' => $today,       'start_time' => '14:00:00', 'end_time' => '14:30:00', 'reason' => 'Kích ứng da mặt và nổi mẩn đỏ khi thay đổi thời tiết', 'note' => '',                           'cancel_reason' => null, 'status' => 'pending',     'created_at' => $today . ' 07:30:00'],
            ['id' => 5,  'appointment_code' => 'LK20261128005', 'patient_id' => 5,  'patient_code' => 'BN0005', 'patient_name' => 'Hoàng Gia Bảo',      'patient_phone' => '0912345005', 'doctor_id' => 4, 'doctor_code' => 'BS004', 'doctor_name' => 'Phạm Ngọc Lan',     'specialty_id' => 4, 'specialty_name' => 'Nhi khoa',      'appointment_date' => $today,       'start_time' => '15:00:00', 'end_time' => '15:30:00', 'reason' => 'Bé ho nhẹ và sổ mũi 3 ngày',                           'note' => 'Phụ huynh đi cùng',          'cancel_reason' => null, 'status' => 'pending',     'created_at' => $today . ' 08:10:00'],
            ['id' => 6,  'appointment_code' => 'LK20261128006', 'patient_id' => 10, 'patient_code' => 'BN0010', 'patient_name' => 'Ngô Phương Thảo',    'patient_phone' => '0912345010', 'doctor_id' => 5, 'doctor_code' => 'BS005', 'doctor_name' => 'Võ Quốc Huy',       'specialty_id' => 5, 'specialty_name' => 'Tai mũi họng',  'appointment_date' => $today,       'start_time' => '16:00:00', 'end_time' => '16:30:00', 'reason' => 'Đau rát họng, nghẹt mũi buổi sáng',                    'note' => '',                           'cancel_reason' => null, 'status' => 'confirmed',   'created_at' => $yesterday . ' 19:20:00'],
            ['id' => 7,  'appointment_code' => 'LK20261129001', 'patient_id' => 1,  'patient_code' => 'BN0001', 'patient_name' => 'Nguyễn Văn An',      'patient_phone' => '0912345001', 'doctor_id' => 7, 'doctor_code' => 'BS007', 'doctor_name' => 'Bùi Đức Anh',       'specialty_id' => 7, 'specialty_name' => 'Mắt',           'appointment_date' => $tomorrow,    'start_time' => '09:00:00', 'end_time' => '09:30:00', 'reason' => 'Đo lại độ cận và khám khô mắt do dùng máy tính nhiều',  'note' => '',                           'cancel_reason' => null, 'status' => 'confirmed',   'created_at' => $today . ' 09:05:00'],
            ['id' => 8,  'appointment_code' => 'LK20261129002', 'patient_id' => 7,  'patient_code' => 'BN0007', 'patient_name' => 'Đỗ Quốc Khánh',      'patient_phone' => '0912345007', 'doctor_id' => 9, 'doctor_code' => 'BS009', 'doctor_name' => 'Ngô Thành Đạt',     'specialty_id' => 2, 'specialty_name' => 'Tim mạch',      'appointment_date' => $tomorrow,    'start_time' => '10:00:00', 'end_time' => '10:30:00', 'reason' => 'Tư vấn điều chỉnh thuốc hạ huyết áp',                  'note' => '',                           'cancel_reason' => null, 'status' => 'pending',     'created_at' => $today . ' 10:22:00'],
            ['id' => 9,  'appointment_code' => 'LK20261130001', 'patient_id' => 8,  'patient_code' => 'BN0008', 'patient_name' => 'Bùi Hải Yến',        'patient_phone' => '0912345008', 'doctor_id' => 8, 'doctor_code' => 'BS008', 'doctor_name' => 'Hoàng Mỹ Linh',     'specialty_id' => 8, 'specialty_name' => 'Răng hàm mặt',  'appointment_date' => $dayAfter,    'start_time' => '14:30:00', 'end_time' => '15:00:00', 'reason' => 'Lấy cao răng và kiểm tra răng hàm dưới',               'note' => '',                           'cancel_reason' => null, 'status' => 'pending',     'created_at' => $today . ' 11:45:00'],
            ['id' => 10, 'appointment_code' => 'LK20261203001', 'patient_id' => 1,  'patient_code' => 'BN0001', 'patient_name' => 'Nguyễn Văn An',      'patient_phone' => '0912345001', 'doctor_id' => 8, 'doctor_code' => 'BS008', 'doctor_name' => 'Hoàng Mỹ Linh',     'specialty_id' => 8, 'specialty_name' => 'Răng hàm mặt',  'appointment_date' => $nextWeek,    'start_time' => '10:00:00', 'end_time' => '10:30:00', 'reason' => 'Kiểm tra răng định kỳ 6 tháng',                        'note' => '',                           'cancel_reason' => null, 'status' => 'pending',     'created_at' => $today . ' 12:15:00'],
            ['id' => 11, 'appointment_code' => 'LK20261127001', 'patient_id' => 6,  'patient_code' => 'BN0006', 'patient_name' => 'Vũ Thị Thanh Mai',   'patient_phone' => '0912345006', 'doctor_id' => 1, 'doctor_code' => 'BS001', 'doctor_name' => 'Nguyễn Minh Khang', 'specialty_id' => 1, 'specialty_name' => 'Nội tổng quát', 'appointment_date' => $yesterday,   'start_time' => '09:00:00', 'end_time' => '09:30:00', 'reason' => 'Đau thượng vị nhẹ sau ăn, đầy hơi',                     'note' => '',                           'cancel_reason' => null, 'status' => 'completed',   'created_at' => $lastWeek . ' 14:00:00'],
            ['id' => 12, 'appointment_code' => 'LK20261127002', 'patient_id' => 11, 'patient_code' => 'BN0011', 'patient_name' => 'Trịnh Quang Vinh',   'patient_phone' => '0912345011', 'doctor_id' => 3, 'doctor_code' => 'BS003', 'doctor_name' => 'Lê Hoàng Nam',      'specialty_id' => 6, 'specialty_name' => 'Cơ xương khớp', 'appointment_date' => $yesterday,   'start_time' => '15:00:00', 'end_time' => '15:30:00', 'reason' => 'Đau khớp gối phải khi leo cầu thang',                  'note' => '',                           'cancel_reason' => null, 'status' => 'completed',   'created_at' => $lastWeek . ' 09:30:00'],
            ['id' => 13, 'appointment_code' => 'LK20261122001', 'patient_id' => 1,  'patient_code' => 'BN0001', 'patient_name' => 'Nguyễn Văn An',      'patient_phone' => '0912345001', 'doctor_id' => 5, 'doctor_code' => 'BS005', 'doctor_name' => 'Võ Quốc Huy',       'specialty_id' => 5, 'specialty_name' => 'Tai mũi họng',  'appointment_date' => $lastWeek,    'start_time' => '10:00:00', 'end_time' => '10:30:00', 'reason' => 'Nội soi mũi xoang do nghẹt mũi kéo dài',               'note' => '',                           'cancel_reason' => null, 'status' => 'completed',   'created_at' => $twoWeeksAgo . ' 11:00:00'],
            ['id' => 14, 'appointment_code' => 'LK20261122002', 'patient_id' => 12, 'patient_code' => 'BN0012', 'patient_name' => 'Lương Thị Kim Oanh', 'patient_phone' => '0912345012', 'doctor_id' => 6, 'doctor_code' => 'BS006', 'doctor_name' => 'Đặng Thu Hà',       'specialty_id' => 3, 'specialty_name' => 'Da liễu',       'appointment_date' => $lastWeek,    'start_time' => '14:30:00', 'end_time' => '15:00:00', 'reason' => 'Khám viêm da dị ứng vùng cánh tay',                    'note' => '',                           'cancel_reason' => 'Bệnh nhân bận công tác đột xuất', 'status' => 'cancelled', 'created_at' => $twoWeeksAgo . ' 16:00:00'],
            ['id' => 15, 'appointment_code' => 'LK20261114001', 'patient_id' => 9,  'patient_code' => 'BN0009', 'patient_name' => 'Đinh Trọng Nghĩa',   'patient_phone' => '0912345009', 'doctor_id' => 1, 'doctor_code' => 'BS001', 'doctor_name' => 'Nguyễn Minh Khang', 'specialty_id' => 1, 'specialty_name' => 'Nội tổng quát', 'appointment_date' => $twoWeeksAgo, 'start_time' => '11:00:00', 'end_time' => '11:30:00', 'reason' => 'Khám mệt mỏi, mất ngủ',                                'note' => 'Không liên lạc được',        'cancel_reason' => null, 'status' => 'no_show',     'created_at' => '2026-11-10 08:20:00'],
            ['id' => 16, 'appointment_code' => 'LK20261114002', 'patient_id' => 1,  'patient_code' => 'BN0001', 'patient_name' => 'Nguyễn Văn An',      'patient_phone' => '0912345001', 'doctor_id' => 2, 'doctor_code' => 'BS002', 'doctor_name' => 'Trần Thảo Vy',      'specialty_id' => 2, 'specialty_name' => 'Tim mạch',      'appointment_date' => $twoWeeksAgo, 'start_time' => '15:30:00', 'end_time' => '16:00:00', 'reason' => 'Kiểm tra nhịp tim nhanh sau vận động',                 'note' => '',                           'cancel_reason' => 'Thay đổi lịch làm việc', 'status' => 'cancelled',   'created_at' => '2026-11-11 10:00:00'],
        ];
    }

    public static function getMedicalRecords(): array
    {
        $today = date('Y-m-d');
        $yesterday = date('Y-m-d', strtotime('-1 day'));
        $lastWeek = date('Y-m-d', strtotime('-6 days'));

        return [
            [
                'id' => 1, 'record_code' => 'BA20261128001', 'appointment_id' => 1, 'appointment_code' => 'LK20261128001',
                'patient_id' => 1, 'patient_code' => 'BN0001', 'patient_name' => 'Nguyễn Văn An',
                'doctor_id' => 1, 'doctor_name' => 'BS. CKII Nguyễn Minh Khang', 'specialty_name' => 'Nội tổng quát',
                'examination_date' => $today, 'reason' => 'Khám sức khỏe định kỳ và kiểm tra chỉ số đường huyết',
                'symptoms' => 'Thể trạng ổn định, không sốt, không đau đầu, huyết áp 120/78 mmHg.',
                'diagnosis' => 'Sức khỏe tổng quát ổn định; đường huyết lúc đói trong giới hạn bình thường.',
                'treatment' => 'Duy trì chế độ ăn cân bằng, tập thể dục 30 phút/ngày, hạn chế đồ ngọt.',
                'notes' => 'Hẹn tái khám định kỳ sau 6 tháng.', 'created_at' => $today . ' 09:05:00',
            ],
            [
                'id' => 2, 'record_code' => 'BA20261127001', 'appointment_id' => 11, 'appointment_code' => 'LK20261127001',
                'patient_id' => 6, 'patient_code' => 'BN0006', 'patient_name' => 'Vũ Thị Thanh Mai',
                'doctor_id' => 1, 'doctor_name' => 'BS. CKII Nguyễn Minh Khang', 'specialty_name' => 'Nội tổng quát',
                'examination_date' => $yesterday, 'reason' => 'Đau thượng vị nhẹ sau ăn, đầy hơi',
                'symptoms' => 'Đau âm ỉ vùng thượng vị sau bữa ăn khoảng 1 giờ, ợ hơi nhẹ, không buồn nôn.',
                'diagnosis' => 'Viêm dạ dày mức độ nhẹ (dữ liệu mô phỏng học tập).',
                'treatment' => 'Điều chỉnh thói quen ăn uống đúng giờ, tránh đồ cay nóng và caffeine; theo dõi triệu chứng 14 ngày.',
                'notes' => 'Tái khám nếu cơn đau tăng hoặc kéo dài quá 2 tuần.', 'created_at' => $yesterday . ' 09:40:00',
            ],
            [
                'id' => 3, 'record_code' => 'BA20261127002', 'appointment_id' => 12, 'appointment_code' => 'LK20261127002',
                'patient_id' => 11, 'patient_code' => 'BN0011', 'patient_name' => 'Trịnh Quang Vinh',
                'doctor_id' => 3, 'doctor_name' => 'BS. CKI Lê Hoàng Nam', 'specialty_name' => 'Cơ xương khớp',
                'examination_date' => $yesterday, 'reason' => 'Đau khớp gối phải khi leo cầu thang',
                'symptoms' => 'Đau mặt trước khớp gối phải khi vận động mạnh, không sưng nóng đỏ, biên độ gấp duỗi bình thường.',
                'diagnosis' => 'Căng cơ quanh khớp gối / dấu hiệu sớm thoái hóa khớp gối mức độ nhẹ.',
                'treatment' => 'Chườm ấm 15 phút mỗi tối, tập bài tập tăng sức mạnh cơ tứ đầu đùi, giảm mang vác nặng.',
                'notes' => 'Tái khám đánh giá lại sau 4 tuần.', 'created_at' => $yesterday . ' 15:35:00',
            ],
            [
                'id' => 4, 'record_code' => 'BA20261122001', 'appointment_id' => 13, 'appointment_code' => 'LK20261122001',
                'patient_id' => 1, 'patient_code' => 'BN0001', 'patient_name' => 'Nguyễn Văn An',
                'doctor_id' => 5, 'doctor_name' => 'BS. CKI Võ Quốc Huy', 'specialty_name' => 'Tai mũi họng',
                'examination_date' => $lastWeek, 'reason' => 'Nội soi mũi xoang do nghẹt mũi kéo dài',
                'symptoms' => 'Nghẹt mũi 2 bên vào buổi sáng, hắt hơi khi tiếp xúc bụi, niêm mạc mũi phù nề nhẹ.',
                'diagnosis' => 'Viêm mũi dị ứng thời tiết (dữ liệu mô phỏng).',
                'treatment' => 'Rửa mũi bằng nước muối sinh lý 2 lần/ngày, giữ ấm cổ họng, đeo khẩu trang khi ra ngoài.',
                'notes' => 'Đã thuyên giảm tốt, tái khám khi cần thiết.', 'created_at' => $lastWeek . ' 10:35:00',
            ],
        ];
    }

    public static function getAccounts(): array
    {
        return [
            ['id' => 1,  'username' => 'admin',        'email' => 'admin@cliniccare.vn',  'full_name' => 'Quản trị viên Hệ thống', 'role' => 'admin',   'status' => 'active', 'created_at' => '2026-06-01 08:00:00'],
            ['id' => 2,  'username' => 'staff_lan',    'email' => 'lan.le@cliniccare.vn', 'full_name' => 'Lê Thị Hương Lan',       'role' => 'staff',   'status' => 'active', 'created_at' => '2026-06-15 08:30:00'],
            ['id' => 3,  'username' => 'staff_hung',   'email' => 'hung.do@cliniccare.vn','full_name' => 'Đỗ Mạnh Hùng',           'role' => 'staff',   'status' => 'active', 'created_at' => '2026-06-20 09:00:00'],
            ['id' => 4,  'username' => 'nguyenvanan',  'email' => 'an.nguyen@demo.vn',    'full_name' => 'Nguyễn Văn An',          'role' => 'patient', 'status' => 'active', 'created_at' => '2026-07-10 09:15:00'],
            ['id' => 5,  'username' => 'tranthibich',  'email' => 'ngoc.tran@demo.vn',    'full_name' => 'Trần Thị Bích Ngọc',     'role' => 'patient', 'status' => 'active', 'created_at' => '2026-07-18 14:20:00'],
            ['id' => 6,  'username' => 'leminhtuan',   'email' => 'tuan.le@demo.vn',      'full_name' => 'Lê Minh Tuấn',           'role' => 'patient', 'status' => 'active', 'created_at' => '2026-08-02 10:05:00'],
            ['id' => 7,  'username' => 'phamquynhanh', 'email' => 'anh.pham@demo.vn',     'full_name' => 'Phạm Quỳnh Anh',         'role' => 'patient', 'status' => 'active', 'created_at' => '2026-08-19 16:40:00'],
            ['id' => 12, 'username' => 'dinhtrongnghia','email' => 'nghia.dinh@demo.vn',  'full_name' => 'Đinh Trọng Nghĩa',       'role' => 'patient', 'status' => 'locked', 'created_at' => '2026-10-28 13:10:00'],
        ];
    }

    public static function getDashboardStats(): array
    {
        $patients = self::getPatients();
        $doctors = self::getDoctors();
        $appointments = self::getAppointments();
        $today = date('Y-m-d');

        return [
            'total_patients'       => count($patients),
            'total_doctors'        => count($doctors),
            'today_appointments'   => count(array_filter($appointments, fn($a) => $a['appointment_date'] === $today)),
            'pending_appointments' => count(array_filter($appointments, fn($a) => $a['status'] === 'pending')),
            'completed_appointments' => count(array_filter($appointments, fn($a) => $a['status'] === 'completed')),
            'cancelled_appointments' => count(array_filter($appointments, fn($a) => $a['status'] === 'cancelled')),
        ];
    }

    public static function getChartData(): array
    {
        return [
            'months'               => ['Tháng 6', 'Tháng 7', 'Tháng 8', 'Tháng 9', 'Tháng 10', 'Tháng 11'],
            'monthly_appointments' => [34, 48, 52, 61, 58, 74],
            'monthly_patients'     => [12, 19, 16, 24, 21, 29],
            'status_labels'        => ['Chờ xác nhận', 'Đã xác nhận', 'Đang khám', 'Hoàn thành', 'Đã hủy', 'Không đến'],
            'status_counts'        => [4, 3, 1, 5, 2, 1],
            'by_specialty_labels'  => ['Nội tổng quát', 'Tim mạch', 'Cơ xương khớp', 'Da liễu', 'Tai mũi họng', 'Nhi khoa', 'Mắt', 'Răng hàm mặt'],
            'by_specialty_counts'  => [24, 19, 14, 12, 11, 10, 8, 9],
            'by_doctor_labels'     => ['BS. Nguyễn Minh Khang', 'BS. Trần Thảo Vy', 'BS. Lê Hoàng Nam', 'BS. Phạm Ngọc Lan', 'BS. Võ Quốc Huy', 'BS. Đặng Thu Hà'],
            'by_doctor_counts'     => [18, 15, 14, 12, 11, 10],
        ];
    }

    public static function findById(array $list, int $id): ?array
    {
        foreach ($list as $item) {
            if ((int)($item['id'] ?? 0) === $id) {
                return $item;
            }
        }
        return $list[0] ?? null;
    }

    /**
     * Sinh các khung giờ khám demo (khớp logic SlotService ở Phase 5/6).
     */
    public static function getTimeSlotsForDoctor(int $doctorId, string $date): array
    {
        $allSlots = [
            ['start' => '08:00', 'end' => '08:30'],
            ['start' => '08:30', 'end' => '09:00'],
            ['start' => '09:00', 'end' => '09:30'],
            ['start' => '09:30', 'end' => '10:00'],
            ['start' => '10:00', 'end' => '10:30'],
            ['start' => '10:30', 'end' => '11:00'],
            ['start' => '11:00', 'end' => '11:30'],
            ['start' => '13:30', 'end' => '14:00'],
            ['start' => '14:00', 'end' => '14:30'],
            ['start' => '14:30', 'end' => '15:00'],
            ['start' => '15:00', 'end' => '15:30'],
            ['start' => '15:30', 'end' => '16:00'],
            ['start' => '16:00', 'end' => '16:30'],
            ['start' => '16:30', 'end' => '17:00'],
        ];

        $booked = [];
        foreach (self::getAppointments() as $appt) {
            if (
                (int)$appt['doctor_id'] === $doctorId
                && $appt['appointment_date'] === $date
                && in_array($appt['status'], ['pending', 'confirmed', 'in_progress'], true)
            ) {
                $booked[substr($appt['start_time'], 0, 5)] = $appt;
            }
        }

        $result = [];
        foreach ($allSlots as $slot) {
            $appt = $booked[$slot['start']] ?? null;
            $result[] = [
                'start'       => $slot['start'],
                'end'         => $slot['end'],
                'available'   => $appt === null,
                'appointment' => $appt,
            ];
        }
        return $result;
    }
}
