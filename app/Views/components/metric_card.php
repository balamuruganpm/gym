<?php
/**
 * Reusable Compact Metric Card (Phase 18 Design System)
 * Supports both ('title','color') and ('label','tone') props.
 */
$heading = $title ?? $label ?? '';
$colorKey = strtolower((string) ($tone ?? $color ?? 'primary'));
$toneClass = match ($colorKey) {
    'green', 'success' => 'text-success bg-success-subtle',
    'amber', 'warning' => 'text-warning bg-warning-subtle',
    'rose', 'red', 'danger' => 'text-danger bg-danger-subtle',
    default => 'text-primary bg-primary-subtle',
};
?>
<div class="gf-card p-3 h-100">
    <div class="d-flex justify-content-between align-items-start gap-2">
        <div class="min-w-0">
            <div class="text-muted fw-semibold text-uppercase" style="font-size: 11px; letter-spacing: 0.04em;">
                <?= e((string) $heading) ?>
            </div>
            <div class="fw-bold mt-1" style="font-size: clamp(1.1rem, 1.35vw, 1.45rem); color: var(--gf-text-dark); line-height: 1.25; word-break: break-word;">
                <?= e((string) ($value ?? '0')) ?>
            </div>
            <?php if (!empty($subtext)): ?>
                <div class="text-muted mt-1" style="font-size: 12px;">
                    <?= e((string) $subtext) ?>
                </div>
            <?php endif; ?>
        </div>
        <?php if (!empty($icon)): ?>
            <div class="rounded-3 d-flex align-items-center justify-content-center <?= $toneClass ?>" style="width: 36px; height: 36px; flex-shrink: 0;">
                <i class="bi <?= e((string) $icon) ?>"></i>
            </div>
        <?php endif; ?>
    </div>
    <?php if (!empty($href)): ?>
        <a href="<?= e((string) $href) ?>" class="stretched-link" aria-label="<?= e((string) $heading) ?>"></a>
    <?php endif; ?>
</div>
