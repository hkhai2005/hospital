<?php
require_once dirname(__DIR__, 2) . '/config/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    set_flash('info', 'Thao tác quản lý tài khoản đã được ghi nhận (sẽ thực thi trên MySQL ở Phase 4–5).');
    header('Location: ' . url('admin/accounts/index.php'));
    exit;
}

$q = trim($_GET['q'] ?? '');
$role = $_GET['role'] ?? '';
$status = $_GET['status'] ?? '';
$page = max(1, (int)($_GET['page'] ?? 1));

$accounts = DemoDataProvider::getAccounts();
$filtered = array_values(array_filter($accounts, function ($u) use ($q, $role, $status) {
    if ($q !== '') {
        $hay = mb_strtolower($u['username'] . ' ' . $u['email'] . ' ' . $u['full_name'], 'UTF-8');
        if (!str_contains($hay, mb_strtolower($q, 'UTF-8'))) return false;
    }
    if ($role !== '' && $u['role'] !== $role) return false;
    if ($status !== '' && $u['status'] !== $status) return false;
    return true;
}));

$pagination = paginate_items($filtered, $page, 8);

render_view('admin/accounts/index.php', [
    'pageTitle'  => 'Quản lý tài khoản',
    'activeMenu' => 'accounts',
    'accounts'   => $pagination['items'],
    'pagination' => $pagination,
    'filters'    => compact('q', 'role', 'status'),
], 'admin');
