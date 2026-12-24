<?php
$currentUri = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?: '';
$user = auth_user();
$gym = current_gym();
$role = user_role();
$isSupreme = is_supreme_leader();
$isSupportMode = (bool) \App\Services\Session::get('support_mode', false);
$ent = plan_entitlements();
$isAdvance = !empty($ent['is_advance']);
$qrEnabled = !empty($ent['features']['qr_attendance']);

if (!function_exists('is_active_route')) {
    function is_active_route(string $keyword, string $uri): string {
        return str_contains($uri, $keyword) ? 'active' : '';
    }
}
?>
<aside class="gf-sidebar" id="gfSidebar">
    <!-- Brand Header -->
    <?php
    $brandName = (string) company_info('brand_name', 'G7 Gym OS');
    $brandShort = (string) company_info('brand_short', 'G7');
    $logoPath = (string) company_info('logo_path', '');
    ?>
    <div class="gf-sidebar-brand">
        <div class="gf-brand-icon" style="<?= $isAdvance ? 'background: linear-gradient(135deg, #2563eb, #7c3aed);' : 'background: linear-gradient(135deg, #dc2626, #b91c1c);' ?>">
            <?php if ($logoPath !== ''): ?>
                <img src="<?= asset($logoPath) ?>" alt="<?= e($brandShort) ?>" style="width: 24px; height: 24px; object-fit: contain;">
            <?php else: ?>
                <span class="fw-bold" style="font-size: 14px;"><?= e($brandShort) ?></span>
            <?php endif; ?>
        </div>
        <div>
            <h1 class="gf-brand-name"><?= e($brandName) ?></h1>
            <span class="gf-brand-subtitle">
                <?php if ($isSupreme && !$isSupportMode): ?>
                    System Administration
                <?php elseif ($role === 'trainer'): ?>
                    Trainer Portal
                <?php elseif ($role === 'member'): ?>
                    Member Self-Service
                <?php elseif ($isAdvance): ?>
                    Gym Management
                <?php else: ?>
                    Gym Management — Basic
                <?php endif; ?>
            </span>
        </div>
    </div>

    <?php if (!$isSupreme || $isSupportMode): ?>
        <?php if (!in_array($role, ['trainer', 'member'], true)): ?>
            <div class="px-3 pb-2">
                <div class="rounded-pill px-3 py-1 text-center small fw-semibold"
                     style="<?= $isAdvance
                         ? 'background: rgba(124, 58, 237, 0.22); color: #ddd6fe; border: 1px solid rgba(167, 139, 250, 0.35); font-size: 11px;'
                         : 'background: rgba(255, 255, 255, 0.08); color: #cbd5e1; border: 1px solid rgba(255, 255, 255, 0.14); font-size: 11px;' ?>">
                    <i class="bi <?= $isAdvance ? 'bi-stars' : 'bi-box' ?> me-1"></i>
                    <?= $isAdvance ? 'Advance Plan (Multi-Branch)' : 'Basic Plan (Single Gym)' ?>
                </div>
            </div>
        <?php endif; ?>
    <?php endif; ?>

    <!-- Navigation Menu -->
    <ul class="gf-sidebar-menu">
        <?php if ($isSupreme && !$isSupportMode): ?>
            <li class="mt-2 mb-1 px-3">
                <span class="small text-uppercase fw-bold" style="color: #64748b; font-size: 10px; letter-spacing: 0.06em;">System Operations</span>
            </li>
            <li>
                <a href="<?= url('admin/system') ?>" class="gf-nav-link <?= is_active_route('admin/system', $currentUri) ?>">
                    <i class="bi bi-cpu-fill"></i>
                    <span>System Console</span>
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

        <?php elseif ($role === 'trainer'): ?>
            <li class="mt-2 mb-1 px-3">
                <span class="small text-uppercase fw-bold" style="color: #64748b; font-size: 10px; letter-spacing: 0.06em;">Attendance &amp; Training</span>
            </li>
            <li>
                <a href="<?= url('trainer/dashboard') ?>" class="gf-nav-link <?= is_active_route('trainer/dashboard', $currentUri) ?>">
                    <i class="bi bi-grid-fill"></i>
                    <span>Trainer Home</span>
                </a>
            </li>
            <li>
                <a href="<?= url('trainer/attendance') ?>" class="gf-nav-link <?= is_active_route('trainer/attendance', $currentUri) ?>">
                    <i class="bi bi-calendar-check-fill"></i>
                    <span>Attendance</span>
                </a>
            </li>
            <li>
                <a href="<?= url('trainer/members') ?>" class="gf-nav-link <?= is_active_route('trainer/members', $currentUri) ?>">
                    <i class="bi bi-people-fill"></i>
                    <span>Members</span>
                </a>
            </li>
            <?php if ($isAdvance): ?>
                <li>
                    <a href="<?= url('trainer/sessions') ?>" class="gf-nav-link <?= is_active_route('trainer/sessions', $currentUri) || is_active_route('trainer/schedule', $currentUri) ? 'active' : '' ?>">
                        <i class="bi bi-calendar-check-fill"></i>
                        <span>Session Calendar</span>
                    </a>
                </li>
                <li>
                    <a href="<?= url('trainer/availability') ?>" class="gf-nav-link <?= is_active_route('trainer/availability', $currentUri) ?>">
                        <i class="bi bi-clock-history"></i>
                        <span>My Availability</span>
                    </a>
                </li>
                <li>
                    <a href="<?= url('trainer/progress') ?>" class="gf-nav-link <?= is_active_route('trainer/progress', $currentUri) ?>">
                        <i class="bi bi-graph-up-arrow"></i>
                        <span>Progress Tracker</span>
                    </a>
                </li>
            <?php endif; ?>

        <?php elseif ($role === 'member'): ?>
            <li class="mt-2 mb-1 px-3">
                <span class="small text-uppercase fw-bold" style="color: #64748b; font-size: 10px; letter-spacing: 0.06em;">My Membership</span>
            </li>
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

        <?php else: ?>
            <?php
            $pendingReqCount = 0;
            $activeGymId = (int) (\App\Services\Session::get('gym_id') ?? 0);
            if ($activeGymId > 0) {
                try {
                    $pendingReqCount = (int) \App\Services\Database::query(
                        "SELECT COUNT(*) FROM `member_payment_requests` WHERE `gym_id` = :g AND `status` = 'pending'",
                        [':g' => $activeGymId]
                    )->fetchColumn();
                } catch (\Throwable $e) {
                    $pendingReqCount = 0;
                }
            }
            ?>
            <!-- 1. Dashboard -->
            <li>
                <a href="<?= url('dashboard') ?>" class="gf-nav-link <?= is_active_route('dashboard', $currentUri) ?>">
                    <i class="bi bi-grid-fill"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            <!-- 2. Branches (Advance Plan Only) -->
            <?php if ($isAdvance): ?>
                <li>
                    <a href="<?= url('branches') ?>" class="gf-nav-link <?= is_active_route('branches', $currentUri) ?>">
                        <i class="bi bi-buildings"></i>
                        <span>Branches</span>
                    </a>
                </li>
            <?php endif; ?>

            <!-- 3. Members -->
            <li>
                <a href="<?= url('members') ?>" class="gf-nav-link <?= is_active_route('members', $currentUri) ?>">
                    <i class="bi bi-people"></i>
                    <span>Members</span>
                </a>
            </li>

            <!-- 4. Membership Plans -->
            <li>
                <a href="<?= url('plans') ?>" class="gf-nav-link <?= is_active_route('plans', $currentUri) ?>">
                    <i class="bi bi-layers"></i>
                    <span>Membership Plans</span>
                </a>
            </li>

            <!-- 5. Payments -->
            <li>
                <a href="<?= url('payments') ?>" class="gf-nav-link <?= is_active_route('payments', $currentUri) && !str_contains($currentUri, 'payment-requests') ? 'active' : '' ?>">
                    <i class="bi bi-credit-card"></i>
                    <span>Payments</span>
                </a>
            </li>

            <!-- 6. Renewals -->
            <li>
                <a href="<?= url('renewals') ?>" class="gf-nav-link <?= is_active_route('renewals', $currentUri) ?>">
                    <i class="bi bi-arrow-repeat"></i>
                    <span>Renewals</span>
                </a>
            </li>

            <!-- 7. Payment Requests -->
            <li>
                <a href="<?= url('payment-requests') ?>" class="gf-nav-link d-flex align-items-center justify-content-between <?= is_active_route('payment-requests', $currentUri) ?>">
                    <span class="d-flex align-items-center gap-2"><i class="bi bi-wallet2"></i><span>Payment Requests</span></span>
                    <?php if ($pendingReqCount > 0): ?>
                        <span class="badge rounded-pill bg-warning text-dark"><?= $pendingReqCount ?></span>
                    <?php endif; ?>
                </a>
            </li>

            <!-- 8. Attendance (Sub-items differ by Basic vs Advance) -->
            <li>
                <a href="<?= url('attendance') ?>" class="gf-nav-link <?= is_active_route('attendance', $currentUri) ?>">
                    <i class="bi bi-calendar-check"></i>
                    <span>Attendance</span>
                </a>
                <ul class="list-unstyled ps-4 mb-1 mt-1">
                    <?php if ($qrEnabled): ?>
                        <li>
                            <a href="<?= url('attendance?mode=qr') ?>" class="gf-nav-link py-1 small" style="font-size: 12.5px;">
                                <span class="rounded-circle bg-success d-inline-block" style="width: 6px; height: 6px;"></span>
                                <span>QR Check-In / Out</span>
                            </a>
                        </li>
                    <?php endif; ?>
                    <li>
                        <a href="<?= url('attendance?mode=manual') ?>" class="gf-nav-link py-1 small" style="font-size: 12.5px;">
                            <span class="rounded-circle <?= $isAdvance ? 'bg-info' : 'bg-success' ?> d-inline-block" style="width: 6px; height: 6px;"></span>
                            <span><?= $isAdvance ? 'Manual Check-In / Out' : 'Check-In' ?></span>
                        </a>
                    </li>
                    <?php if (!$isAdvance): ?>
                        <li>
                            <a href="<?= url('attendance?mode=manual') ?>" class="gf-nav-link py-1 small" style="font-size: 12.5px;">
                                <span class="rounded-circle bg-danger d-inline-block" style="width: 6px; height: 6px;"></span>
                                <span>Check-Out</span>
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </li>

            <!-- 9. Trainers & 10. Finance Reports (Advance Plan Only) -->
            <?php if ($isAdvance): ?>
                <li>
                    <a href="<?= url('trainers') ?>" class="gf-nav-link <?= is_active_route('trainers', $currentUri) ?>">
                        <i class="bi bi-person-workspace"></i>
                        <span>Trainers</span>
                    </a>
                </li>
                <li>
                    <a href="<?= url('reports') ?>" class="gf-nav-link <?= is_active_route('reports', $currentUri) ?>">
                        <i class="bi bi-bar-chart-line"></i>
                        <span>Finance Reports</span>
                    </a>
                    <ul class="list-unstyled ps-4 mb-1 mt-1">
                        <li>
                            <a href="<?= url('reports?tab=collections') ?>" class="gf-nav-link py-1 small" style="font-size: 12.5px;">
                                <span class="rounded-circle bg-light d-inline-block" style="width: 5px; height: 5px; opacity: 0.6;"></span>
                                <span>Monthly Report</span>
                            </a>
                        </li>
                        <li>
                            <a href="<?= url('reports?tab=plans') ?>" class="gf-nav-link py-1 small" style="font-size: 12.5px;">
                                <span class="rounded-circle bg-light d-inline-block" style="width: 5px; height: 5px; opacity: 0.6;"></span>
                                <span>Yearly / Plan Summary</span>
                            </a>
                        </li>
                    </ul>
                </li>
            <?php endif; ?>

            <!-- Settings (Owner / Support Mode) -->
            <?php if ($role === 'owner' || $isSupportMode): ?>
                <li>
                    <a href="<?= url('settings') ?>" class="gf-nav-link <?= is_active_route('settings', $currentUri) ?>">
                        <i class="bi bi-gear"></i>
                        <span>Settings</span>
                    </a>
                </li>
                <li class="mt-2 mb-1 px-3">
                    <span class="small text-uppercase fw-bold" style="color: #64748b; font-size: 10px; letter-spacing: 0.06em;">Administration</span>
                </li>
                <?php if (!$isAdvance): ?>
                    <li>
                        <a href="<?= url('reports') ?>" class="gf-nav-link <?= is_active_route('reports', $currentUri) ?>">
                            <i class="bi bi-file-earmark-bar-graph"></i>
                            <span>Reports</span>
                        </a>
                    </li>
                <?php endif; ?>
                <li>
                    <a href="<?= url('staff') ?>" class="gf-nav-link <?= is_active_route('staff', $currentUri) ?>">
                        <i class="bi bi-person-badge"></i>
                        <span>Staff &amp; Trainers</span>
                    </a>
                </li>
                <li>
                    <a href="<?= url('imports') ?>" class="gf-nav-link <?= is_active_route('imports', $currentUri) ?>">
                        <i class="bi bi-cloud-arrow-up"></i>
                        <span>Import / Export</span>
                    </a>
                </li>
                <li>
                    <a href="<?= url('audit-logs') ?>" class="gf-nav-link <?= is_active_route('audit-logs', $currentUri) ?>">
                        <i class="bi bi-shield-check"></i>
                        <span>Audit Logs</span>
                    </a>
                </li>
            <?php endif; ?>
        <?php endif; ?>
    </ul>

    <!-- Sidebar Footer with User Profile -->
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
            <div class="d-flex align-items-center gap-2 overflow-hidden">
                <div class="gf-user-avatar">
                    <?= strtoupper(substr($user['name'] ?? 'U', 0, 1)) ?>
                </div>
                <div class="overflow-hidden">
                    <div class="fw-bold text-truncate small" style="max-width: 130px; color: #0f172a;">
                        <?= e($gym['name'] ?? ($user['name'] ?? 'User')) ?>
                    </div>
                    <div class="text-muted small text-truncate" style="font-size: 11px;">
                        <?php if ($isSupreme && !$isSupportMode): ?>
                            SupremeLeader
                        <?php else: ?>
                            <?= e(ucwords(str_replace('_', ' ', (string) ($role ?? 'Owner')))) ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <form action="<?= url('logout') ?>" method="POST" class="m-0 p-0">
                <?= csrf_field() ?>
                <button type="submit" class="btn btn-sm btn-link text-muted p-1" title="Log out" style="text-decoration: none;">
                    <i class="bi bi-box-arrow-right fs-5"></i>
                </button>
            </form>
        </div>
    </div>
</aside>
