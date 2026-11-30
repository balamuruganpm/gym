<?php
/**
 * Reusable Empty State Component
 * Expected: $title, $message, $icon (optional), $actionLabel (optional), $actionUrl (optional)
 */
?>
<div class="text-center py-5 px-3">
    <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-light text-muted mb-3" style="width: 48px; height: 48px;">
        <i class="bi <?= e((string) ($icon ?? 'bi-inbox')) ?> fs-4"></i>
    </div>
    <h6 class="fw-semibold mb-1"><?= e((string) ($title ?? 'No records found')) ?></h6>
    <p class="text-muted small mb-3"><?= e((string) ($message ?? 'Nothing to display yet.')) ?></p>
    <?php if (!empty($actionLabel) && !empty($actionUrl)): ?>
        <a href="<?= e((string) $actionUrl) ?>" class="gf-btn gf-btn-primary">
            <?= e((string) $actionLabel) ?>
        </a>
    <?php endif; ?>
</div>

