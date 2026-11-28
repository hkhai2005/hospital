<?php
/**
 * ClinicCare - Thư viện trợ giúp truy vấn MySQLi Prepared Statements
 *
 * Toàn bộ truy vấn có tham số đầu vào đều đi qua prepare -> bind_param -> execute
 * sử dụng biến kết nối $conn (mysqli) để chống SQL Injection.
 */

/**
 * Chuẩn bị và thực thi MySQLi Prepared Statement.
 *
 * @param mysqli $conn   Biến kết nối MySQLi chính
 * @param string $sql    Câu lệnh SQL có placeholder '?'
 * @param string $types  Chuỗi kiểu dữ liệu bind_param (VD: 'ssi', 'i', '')
 * @param array  $params Danh sách giá trị tương ứng
 * @return mysqli_stmt
 */
function db_stmt(mysqli $conn, string $sql, string $types = '', array $params = []): mysqli_stmt
{
    $stmt = $conn->prepare($sql);
    if ($stmt === false) {
        error_log('[ClinicCare SQL Prepare Error] ' . $conn->error . ' | SQL: ' . $sql);
        throw new RuntimeException('Lỗi chuẩn bị truy vấn cơ sở dữ liệu.');
    }

    if ($types !== '' && !empty($params)) {
        $stmt->bind_param($types, ...$params);
    }

    $stmt->execute();
    return $stmt;
}

/**
 * Lấy toàn bộ danh sách dòng (mảng kết hợp) từ câu SELECT dùng Prepared Statement.
 */
function db_fetch_all(mysqli $conn, string $sql, string $types = '', array $params = []): array
{
    $stmt = db_stmt($conn, $sql, $types, $params);
    $result = $stmt->get_result();
    $rows = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    $stmt->close();
    return $rows;
}

/**
 * Lấy 1 bản ghi duy nhất từ câu SELECT dùng Prepared Statement.
 */
function db_fetch_one(mysqli $conn, string $sql, string $types = '', array $params = []): ?array
{
    $stmt = db_stmt($conn, $sql, $types, $params);
    $result = $stmt->get_result();
    $row = $result ? $result->fetch_assoc() : null;
    $stmt->close();
    return $row ?: null;
}

/**
 * Lấy giá trị đơn (VD: COUNT(*)) từ câu SELECT.
 */
function db_fetch_value(mysqli $conn, string $sql, string $types = '', array $params = [], mixed $default = null): mixed
{
    $stmt = db_stmt($conn, $sql, $types, $params);
    $result = $stmt->get_result();
    $row = $result ? $result->fetch_row() : null;
    $stmt->close();
    return $row !== null ? $row[0] : $default;
}

/**
 * Thực thi INSERT / UPDATE / DELETE bằng Prepared Statement.
 * Trả về ['affected_rows' => int, 'insert_id' => int].
 */
function db_execute(mysqli $conn, string $sql, string $types = '', array $params = []): array
{
    $stmt = db_stmt($conn, $sql, $types, $params);
    $info = [
        'affected_rows' => $stmt->affected_rows,
        'insert_id'     => (int)$conn->insert_id,
    ];
    $stmt->close();
    return $info;
}
