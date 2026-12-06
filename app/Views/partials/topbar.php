<?php
$gym = current_gym();
$isSupreme = is_supreme_leader();
$isSupportMode = (bool) \App\Services\Session::get('support_mode', false);
?>
<header class="gf-topbar <?= $isSupportMode ? '' : 'd-lg-none' ?>">
    <div class="d-flex align-items-center gap-2">
        <!-- Mobile Toggle Button -->
        <button type="button" class="gf-icon-btn d-lg-none" id="gfSidebarToggle" aria-label="Toggle Navigation">
            <i class="bi bi-list fs-4"></i>
        </button>
        <span class="fw-bold d-lg-none" style="font-size: 16px;">GymFlow</span>
    </div>

    <div class="gf-topbar-actions">
        <?php if ($isSupportMode): ?>
            <!-- Audited Support Mode Pill -->
            <div class="d-flex align-items-center gap-2 px-3 py-1 bg-warning-subtle text-warning-emphasis border border-warning rounded-pill small fw-semibold shadow-sm">
                <i class="bi bi-eye-fill"></i>
                <span>Support Mode: <?= e($gym['name'] ?? 'Gym #' . \App\Services\Session::get('gym_id')) ?></span>
                <form action="<?= url('admin/exit-support') ?>" method="POST" class="d-inline m-0 p-0">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-sm btn-danger py-0 px-2 rounded-pill ms-2" style="font-size: 11px;">
                        Exit
                    </button>
                </form>
            </div>
        <?php endif; ?>

        <!-- Current Context / Gym Badge -->
        <div class="gf-gym-badge">
            <div class="rounded-circle d-flex align-items-center justify-content-center bg-primary text-white" style="width: 24px; height: 24px; font-size: 11px;">
                <?php if ($isSupreme && !$isSupportMode): ?>
                    <i class="bi bi-shield-shaded"></i>
                <?php elseif (user_role() === 'trainer'): ?>
                    <i class="bi bi-person-workspace"></i>
                <?php elseif (user_role() === 'member'): ?>
                    <i class="bi bi-person"></i>
                <?php else: ?>
                    <i class="bi bi-building"></i>
                <?php endif; ?>
            </div>
            <span>
                <?php if ($isSupreme && !$isSupportMode): ?>
                    System Console
                <?php else: ?>
                    <?= e($gym['name'] ?? 'GymFlow Hub') ?>
                <?php endif; ?>
            </span>
        </div>
    </div>
</header>
