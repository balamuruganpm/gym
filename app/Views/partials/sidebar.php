<?php
$currentUri = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?: '';
$user = auth_user();
$gym = current_gym();
$role = user_role();
$isSupreme = is_supreme_leader();
$isSupportMode = (bool) \App\Services\Session::get('support_mode', false);
$ent = plan_entitlements();
$isAdvance = !empty($ent['is_advance']);

if (!function_exists('is_active_route')) {
    function is_active_route(string $keyword, string $uri): string {
        return str_contains($uri, $keyword) ? 'active' : '';
    }
}

$brandName = (string) company_info('brand_name', 'G7 Gym OS');
$brandShort = (string) company_info('brand_short', 'G7');
$logoPath = (string) company_info('logo_path', '');
$gymSubtitle = ($isSupreme && !$isSupportMode)
    ? 'System Administration'
    : ($role === 'trainer'
        ? 'Gym Management System'
        : ($role === 'member' ? 'Member Portal' : ($gym['name'] ?? company_info('gym_name', 'Gold Fitness Gym'))));
?>
<aside class="gf-sidebar" id="gfSidebar">
    <!-- Brand Header -->
    <div class="gf-sidebar-brand">
        <div class="gf-brand-icon" style="<?= $role === 'trainer' ? 'background: linear-gradient(135deg, #16a34a, #15803d);' : 'background: linear-gradient(135deg, #2563eb, #1d4ed8);' ?>">
            <?php if ($logoPath !== ''): ?>
                <img src="<?= asset($logoPath) ?>" alt="<?= e($brandShort) ?>" style="width: 24px; height: 24px; object-fit: contain;">
            <?php else: ?>
                <span class="fw-bold" style="font-size: 14px;"><?= e($brandShort) ?></span>
            <?php endif; ?>
        </div>
        <div>
            <h1 class="gf-brand-name"><?= e($brandName) ?></h1>
            <span class="gf-brand-subtitle text-truncate d-block" style="max-width: 160px;"><?= e($gymSubtitle) ?></span>
        </div>
    </div>

    <!-- Navigation Menu -->
    <ul class="gf-sidebar-menu">
        <?php if ($isSupreme && !$isSupportMode): ?>
            <li>
                <a href="<?= url('admin/system') ?>" class="gf-nav-link <?= is_active_route('admin/system', $currentUri) ?>">
                    <i class="bi bi-cpu-fill"></i>
                    <span>System Console</span>
                </a>
            </li>
            <li>
                <a href="<?= url('admin/database') ?>" class="gf-nav-link <?= is_active_route('admin/database', $currentUri) ?>">
                    <i class="bi bi-database-fill"></i>
                    <span>Database Tables</span>
                </a>
            </li>
            <li>
                <a href="<?= url('admin/logs') ?>" class="gf-nav-link <?= is_active_route('admin/logs', $currentUri) ?>">
                    <i class="bi bi-journal-code"></i>
                    <span>Application Logs</span>
                </a>
            </li>
            <li>
                <a href="<?= url('admin/provision-owner') ?>" class="gf-nav-link <?= is_active_route('admin/provision-owner', $currentUri) ?>">
                    <i class="bi bi-person-plus-fill"></i>
                    <span>Provision Owner</span>
                </a>
            </li>
            <li>
                <a href="<?= url('profile') ?>" class="gf-nav-link <?= is_active_route('profile', $currentUri) ?>">
                    <i class="bi bi-person-circle"></i>
                    <span>My Profile</span>
                </a>
            </li>

        <?php elseif ($role === 'trainer'): ?>
            <li class="mt-1 mb-2 px-2">
                <span class="badge w-100 py-1 rounded-pill" style="background: rgba(22, 163, 74, 0.22); color: #86efac; border: 1px solid rgba(74, 222, 128, 0.35); font-size: 11px;">
                    Trainer Portal — <?= $isAdvance ? 'Advanced' : 'Basic' ?>
                </span>
            </li>
            <li>
                <a href="<?= url('trainer/dashboard') ?>" class="gf-nav-link <?= is_active_route('trainer/dashboard', $currentUri) ?>" style="<?= is_active_route('trainer/dashboard', $currentUri) ? 'background: #16a34a; color: #fff; border-color: rgba(74,222,128,0.4);' : '' ?>">
                    <i class="bi bi-grid-fill" style="<?= is_active_route('trainer/dashboard', $currentUri) ? 'color:#fff;' : '' ?>"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li>
                <a href="<?= url('trainer/attendance') ?>" class="gf-nav-link <?= is_active_route('trainer/attendance', $currentUri) ?>" style="<?= is_active_route('trainer/attendance', $currentUri) ? 'background: #16a34a; color: #fff; border-color: rgba(74,222,128,0.4);' : '' ?>">
                    <i class="bi bi-calendar-check-fill" style="<?= is_active_route('trainer/attendance', $currentUri) ? 'color:#fff;' : '' ?>"></i>
                    <span>My Attendance</span>
                </a>
            </li>
            <?php if (trainer_can_register_members()): ?>
                <li>
                    <a href="<?= url('trainer/members/create') ?>" class="gf-nav-link <?= is_active_route('trainer/members/create', $currentUri) ?>" style="<?= is_active_route('trainer/members/create', $currentUri) ? 'background: #16a34a; color: #fff; border-color: rgba(74,222,128,0.4);' : '' ?>">
                        <i class="bi bi-person-plus-fill" style="<?= is_active_route('trainer/members/create', $currentUri) ? 'color:#fff;' : '' ?>"></i>
                        <span>Add Member</span>
                    </a>
                </li>
            <?php endif; ?>
            <li>
                <a href="<?= url('trainer/members') ?>" class="gf-nav-link <?= is_active_route('trainer/members', $currentUri) && !str_contains($currentUri, 'create') ? 'active' : '' ?>" style="<?= is_active_route('trainer/members', $currentUri) && !str_contains($currentUri, 'create') ? 'background: #16a34a; color: #fff; border-color: rgba(74,222,128,0.4);' : '' ?>">
                    <i class="bi bi-people-fill" style="<?= is_active_route('trainer/members', $currentUri) && !str_contains($currentUri, 'create') ? 'color:#fff;' : '' ?>"></i>
                    <span>Members</span>
                </a>
            </li>
            <?php if ($isAdvance): ?>
                <li>
                    <a href="<?= url('trainer/sessions') ?>" class="gf-nav-link <?= is_active_route('trainer/sessions', $currentUri) || is_active_route('trainer/schedule', $currentUri) ? 'active' : '' ?>" style="<?= is_active_route('trainer/sessions', $currentUri) || is_active_route('trainer/schedule', $currentUri) ? 'background: #16a34a; color: #fff; border-color: rgba(74,222,128,0.4);' : '' ?>">
                        <i class="bi bi-calendar-event-fill" style="<?= is_active_route('trainer/sessions', $currentUri) || is_active_route('trainer/schedule', $currentUri) ? 'color:#fff;' : '' ?>"></i>
                        <span>Sessions</span>
                    </a>
                </li>
                <li>
                    <a href="<?= url('trainer/progress') ?>" class="gf-nav-link <?= is_active_route('trainer/progress', $currentUri) ?>" style="<?= is_active_route('trainer/progress', $currentUri) ? 'background: #16a34a; color: #fff; border-color: rgba(74,222,128,0.4);' : '' ?>">
                        <i class="bi bi-graph-up-arrow" style="<?= is_active_route('trainer/progress', $currentUri) ? 'color:#fff;' : '' ?>"></i>
                        <span>Progress</span>
                    </a>
                </li>
            <?php endif; ?>
            <li>
                <a href="<?= url('profile') ?>" class="gf-nav-link <?= is_active_route('profile', $currentUri) ?>" style="<?= is_active_route('profile', $currentUri) ? 'background: #16a34a; color: #fff; border-color: rgba(74,222,128,0.4);' : '' ?>">
                    <i class="bi bi-person-circle" style="<?= is_active_route('profile', $currentUri) ? 'color:#fff;' : '' ?>"></i>
                    <span>My Profile</span>
                </a>
            </li>

        <?php elseif ($role === 'member'): ?>
            <li>
                <a href="<?= url('portal/dashboard') ?>" class="gf-nav-link <?= is_active_route('portal/dashboard', $currentUri) ?>">
                    <i class="bi bi-grid-fill"></i>
                    <span>Member Home</span>
                </a>
            </li>
            <li>
                <a href="<?= url('portal/membership') ?>" class="gf-nav-link <?= is_active_route('portal/membership', $currentUri) ?>">
                    <i class="bi bi-card-heading"></i>
                    <span>Pass &amp; Benefits</span>
                </a>
            </li>
            <li>
                <a href="<?= url('portal/payments') ?>" class="gf-nav-link <?= is_active_route('portal/payments', $currentUri) ?>">
                    <i class="bi bi-receipt"></i>
                    <span>Receipts &amp; Dues</span>
                </a>
            </li>
            <li>
                <a href="<?= url('portal/schedule') ?>" class="gf-nav-link <?= is_active_route('portal/schedule', $currentUri) ?>">
                    <i class="bi bi-calendar-event"></i>
                    <span>Training Sessions</span>
                </a>
            </li>
            <li>
                <a href="<?= url('portal/payment-request') ?>" class="gf-nav-link <?= is_active_route('portal/payment-request', $currentUri) ?>">
                    <i class="bi bi-wallet2"></i>
                    <span>Submit Payment</span>
                </a>
            </li>
            <li>
                <a href="<?= url('profile') ?>" class="gf-nav-link <?= is_active_route('profile', $currentUri) ?>">
                    <i class="bi bi-person-circle"></i>
                    <span>My Profile</span>
                </a>
            </li>

        <?php else: ?>
            <!-- Owner / Staff / Branch Manager Sidebar (Exact PDF Basic & Advance Items) -->
            <li>
                <a href="<?= url('dashboard') ?>" class="gf-nav-link <?= is_active_route('dashboard', $currentUri) ?>">
                    <i class="bi bi-grid-fill"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li>
                <a href="<?= url('members') ?>" class="gf-nav-link <?= is_active_route('members', $currentUri) ?>">
                    <i class="bi bi-people"></i>
                    <span>Members</span>
                </a>
            </li>
            <li>
                <a href="<?= url('plans') ?>" class="gf-nav-link <?= is_active_route('plans', $currentUri) ?>">
                    <i class="bi bi-layers"></i>
                    <span>Membership Plans</span>
                </a>
            </li>
            <li>
                <a href="<?= url('payments') ?>" class="gf-nav-link <?= is_active_route('payments', $currentUri) && !str_contains($currentUri, 'payment-requests') ? 'active' : '' ?>">
                    <i class="bi bi-credit-card"></i>
                    <span>Payments</span>
                </a>
            </li>
            <li>
                <a href="<?= url('renewals') ?>" class="gf-nav-link <?= is_active_route('renewals', $currentUri) ?>">
                    <i class="bi bi-arrow-repeat"></i>
                    <span>Renewals</span>
                </a>
            </li>
            <li>
                <a href="<?= url('attendance') ?>" class="gf-nav-link <?= is_active_route('attendance', $currentUri) ?>">
                    <i class="bi bi-calendar-check"></i>
                    <span>Attendance</span>
                </a>
            </li>
            <li>
                <a href="<?= url('reports') ?>" class="gf-nav-link <?= is_active_route('reports', $currentUri) ?>">
                    <i class="bi bi-bar-chart-line"></i>
                    <span><?= $isAdvance ? 'Reports & Analytics' : 'Reports' ?></span>
                </a>
            </li>
            <?php if ($role === 'owner' || $isSupportMode): ?>
                <li>
                    <a href="<?= url('staff') ?>" class="gf-nav-link <?= is_active_route('staff', $currentUri) || is_active_route('trainers', $currentUri) ? 'active' : '' ?>">
                        <i class="bi bi-person-badge"></i>
                        <span>Staff &amp; Trainers</span>
                    </a>
                </li>
                <?php if ($isAdvance): ?>
                    <li>
                        <a href="<?= url('branches') ?>" class="gf-nav-link <?= is_active_route('branches', $currentUri) ?>">
                            <i class="bi bi-buildings"></i>
                            <span>Multi-Branch</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?= url('automation') ?>" class="gf-nav-link <?= is_active_route('automation', $currentUri) ?>">
                            <i class="bi bi-lightning-charge"></i>
                            <span>Automation</span>
                        </a>
                    </li>
                <?php endif; ?>
                <li>
                    <a href="<?= url('audit-logs') ?>" class="gf-nav-link <?= is_active_route('audit-logs', $currentUri) ?>">
                        <i class="bi bi-journal-text"></i>
                        <span>Audit Logs</span>
                    </a>
                </li>
                <li>
                    <a href="<?= url('settings') ?>" class="gf-nav-link <?= is_active_route('settings', $currentUri) ?>">
                        <i class="bi bi-gear"></i>
                        <span>Settings</span>
                    </a>
                </li>
            <?php endif; ?>
        <?php endif; ?>
    </ul>

    <!-- Sidebar Footer with Red Avatar & Profile Link -->
    <div class="gf-sidebar-footer">
        <?php if ($isSupportMode): ?>
            <div class="p-2 mb-2 bg-warning-subtle text-warning-emphasis rounded-3 border border-warning small text-center">
                <i class="bi bi-exclamation-triangle-fill me-1"></i> Support Mode
                <form action="<?= url('admin/exit-support') ?>" method="POST" class="mt-1">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-xs btn-outline-danger w-100 py-1" style="font-size:11px;">Exit Support</button>
                </form>
            </div>
        <?php endif; ?>

        <div class="gf-user-card">
            <a href="<?= url('profile') ?>" class="d-flex align-items-center gap-2 overflow-hidden text-decoration-none" title="My Profile & Password">
                <?= avatar_html(!empty($user['avatar_url']) ? $user['avatar_url'] : null, (string) ($user['name'] ?? 'User'), 36) ?>
                <div class="overflow-hidden">
                    <div class="fw-bold text-truncate small" style="max-width: 130px; color: #f8fafc;">
                        <?= e($user['name'] ?? 'Gym Owner') ?>
                    </div>
                    <div class="small text-truncate" style="font-size: 11px; color: #94a3b8;">
                        <?php if ($isSupreme && !$isSupportMode): ?>
                            SupremeLeader
                        <?php else: ?>
                            <?= e(ucwords(str_replace('_', ' ', (string) ($role ?? 'Owner')))) ?>
                        <?php endif; ?>
                    </div>
                </div>
            </a>

            <form action="<?= url('logout') ?>" method="POST" class="m-0 p-0">
                <?= csrf_field() ?>
                <button type="submit" class="btn btn-sm btn-link p-1" title="Log out" style="text-decoration: none; color: #94a3b8;">
                    <i class="bi bi-box-arrow-right fs-5"></i>
                </button>
            </form>
        </div>
    </div>
</aside>
