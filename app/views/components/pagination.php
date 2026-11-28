<?php
/**
 * Component: Pagination giữ nguyên query params hiện tại
 * Props: pagination (array from paginate_items)
 */
if (empty($pagination) || $pagination['total'] <= 0) {
    return;
}
$current = (int)$pagination['current'];
$totalPages = (int)$pagination['total_pages'];
$query = $_GET;

$buildUrl = function (int $p) use ($query): string {
    $query['page'] = $p;
    return '?' . http_build_query($query);
};
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
    <div class="small text-muted">
        Hiển thị <strong><?= $pagination['from'] ?>–<?= $pagination['to'] ?></strong> trên tổng <strong><?= $pagination['total'] ?></strong> kết quả
    </div>
    <?php if ($totalPages > 1): ?>
        <nav aria-label="Phân trang">
            <ul class="pagination pagination-sm cc-pagination mb-0">
                <li class="page-item <?= $current <= 1 ? 'disabled' : '' ?>">
                    <a class="page-link" href="<?= $current > 1 ? e($buildUrl($current - 1)) : '#' ?>"><i class="bi bi-chevron-left"></i></a>
                </li>
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <li class="page-item <?= $i === $current ? 'active' : '' ?>">
                        <a class="page-link" href="<?= e($buildUrl($i)) ?>"><?= $i ?></a>
                    </li>
                <?php endfor; ?>
                <li class="page-item <?= $current >= $totalPages ? 'disabled' : '' ?>">
                    <a class="page-link" href="<?= $current < $totalPages ? e($buildUrl($current + 1)) : '#' ?>"><i class="bi bi-chevron-right"></i></a>
                </li>
            </ul>
        </nav>
    <?php endif; ?>
</div>
