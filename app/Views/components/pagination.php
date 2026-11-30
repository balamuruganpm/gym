<?php
/**
 * Reusable Pagination Component
 * Expected: $currentPage (int), $totalPages (int), $baseUrl (string)
 */
$currentPage = max(1, (int) ($currentPage ?? 1));
$totalPages = max(1, (int) ($totalPages ?? 1));
if ($totalPages <= 1) {
    return;
}
$sep = str_contains((string) $baseUrl, '?') ? '&' : '?';
?>
<nav aria-label="Pagination" class="d-flex justify-content-between align-items-center mt-3">
    <span class="small text-muted">Page <?= $currentPage ?> of <?= $totalPages ?></span>
    <ul class="pagination pagination-sm mb-0">
        <li class="page-item <?= $currentPage <= 1 ? 'disabled' : '' ?>">
            <a class="page-link" href="<?= e($baseUrl . $sep . 'page=' . ($currentPage - 1)) ?>">Previous</a>
        </li>
        <li class="page-item <?= $currentPage >= $totalPages ? 'disabled' : '' ?>">
            <a class="page-link" href="<?= e($baseUrl . $sep . 'page=' . ($currentPage + 1)) ?>">Next</a>
        </li>
    </ul>
</nav>

