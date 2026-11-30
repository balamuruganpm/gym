<?php
/**
 * Reusable Status Pill Badge
 * Expected: $status (string), $label (optional override)
 */
$st = strtolower(trim((string) ($status ?? 'active')));
$text = $label ?? ucwords(str_replace('_', ' ', $st));
$cls = match ($st) {
    'active', 'paid', 'approved', 'completed' => 'gf-badge-success',
    'expiring', 'expiring_soon', 'pending', 'scheduled' => 'gf-badge-warning',
    'expired', 'voided', 'rejected', 'locked', 'cancelled', 'no_show' => 'gf-badge-danger',
    default => 'gf-badge-muted',
};
?>
<span class="gf-badge <?= $cls ?>"><?= e((string) $text) ?></span>
