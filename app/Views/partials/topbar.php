<?php
$gym = current_gym();
$isSupreme = is_supreme_leader();
$isSupportMode = (bool) \App\Services\Session::get('support_mode', false);
$ent = plan_entitlements();
$isAdvance = !empty($ent['is_advance']);
$activeGymId = (int) (\App\Services\Session::get('gym_id') ?? 0);
$topbarBranches = ($isAdvance && $activeGymId > 0 && !in_array(user_role(), ['trainer', 'member'], true))
    ? \App\Services\BranchService::allForGym($activeGymId, true)
    : [];
$topbarSelectedBranch = (int) (\App\Services\Session::get('selected_branch_id') ?? 0);
?>
<header class="gf-topbar">
    <div class="d-flex align-items-center gap-2">
        <button type="button" class="gf-icon-btn d-lg-none" id="gfSidebarToggle" aria-label="Toggle Navigation">
            <i class="bi bi-list fs-4"></i>
        </button>
        <span class="fw-bold d-lg-none" style="font-size: 16px;"><?= e(company_info('brand_name', 'G7 Gym OS')) ?></span>
        <?php if (!$isSupreme || $isSupportMode): ?>
            <span class="badge rounded-pill d-none d-lg-inline-flex align-items-center gap-1"
                  style="<?= $isAdvance
                      ? 'background: rgba(124, 58, 237, 0.12); color: #6d28d9; border: 1px solid rgba(124, 58, 237, 0.25); padding: 6px 12px;'
                      : 'background: rgba(220, 38, 38, 0.1); color: #b91c1c; border: 1px solid rgba(220, 38, 38, 0.2); padding: 6px 12px;' ?>">
                <i class="bi <?= $isAdvance ? 'bi-stars' : 'bi-box' ?>"></i>
                <?= $isAdvance ? 'Advance Plan' : 'Basic Plan' ?>
            </span>
        <?php endif; ?>
    </div>

    <div class="gf-topbar-actions">
        <?php if ($isSupportMode): ?>
            <div class="d-flex align-items-center gap-2 px-3 py-1 bg-warning-subtle text-warning-emphasis border border-warning rounded-pill small fw-semibold shadow-sm">
                <i class="bi bi-eye-fill"></i>
                <span>Support: <?= e($gym['name'] ?? 'Gym #' . $activeGymId) ?></span>
                <form action="<?= url('admin/exit-support') ?>" method="POST" class="d-inline m-0 p-0">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-sm btn-danger py-0 px-2 rounded-pill ms-1" style="font-size: 11px;">Exit</button>
                </form>
            </div>
        <?php endif; ?>

        <?php if ($isAdvance && !empty($topbarBranches) && user_role() !== 'branch_manager'): ?>
            <form method="GET" action="<?= e(parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?: url('dashboard')) ?>" class="d-none d-md-inline-flex m-0">
                <select name="branch_id" class="form-select form-select-sm rounded-pill" onchange="this.form.submit()" style="min-width: 155px; border: var(--gf-border); padding-left: 12px;">
                    <option value="0" <?= $topbarSelectedBranch === 0 ? 'selected' : '' ?>>All Branches</option>
                    <?php foreach ($topbarBranches as $tb): ?>
                        <option value="<?= (int) $tb['id'] ?>" <?= $topbarSelectedBranch === (int) $tb['id'] ? 'selected' : '' ?>>
                            <?= e($tb['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </form>
        <?php endif; ?>

        <div class="gf-gym-badge">
            <div class="rounded-circle d-flex align-items-center justify-content-center text-white" style="width: 24px; height: 24px; font-size: 11px; background: <?= user_role() === 'trainer' ? '#16a34a' : '#2563eb' ?>;">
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
                    <?= e($gym['name'] ?? 'G7 Gym OS') ?>
                <?php endif; ?>
            </span>
        </div>
    </div>
</header>
