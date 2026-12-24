<?php
$gym = current_gym();
$currency = $gym['currency_symbol'] ?? '₹';
$stats = $stats ?? [];
$ent = $entitlements ?? plan_entitlements();
$isAdvance = !empty($ent['is_advance']);
$qrEnabled = !empty($ent['features']['qr_attendance']);
$branches = $branches ?? [];
$selectedBranchId = $selectedBranchId ?? null;
$growthPct = (float) ($stats['growth_pct'] ?? 0);
$primaryChartColor = $isAdvance ? '#7c3aed' : '#dc2626';
?>

<!-- Header -->
<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h2 class="fw-bold mb-1">Dashboard</h2>
        <p class="text-muted small mb-0">
            Welcome back, <?= e($gym['name'] ?? 'G7 Gym OS') ?>
            <?php if ($isAdvance): ?>
                &bull; <?= count($branches) ?> Active Branch<?= count($branches) === 1 ? '' : 'es' ?>
            <?php endif; ?>
        </p>
    </div>
    <div class="d-flex flex-wrap align-items-center gap-2">
        <?php if ($isAdvance && !empty($branches) && user_role() !== 'branch_manager'): ?>
            <form method="GET" action="<?= url('dashboard') ?>" class="m-0">
                <select name="branch_id" class="form-select form-select-sm" onchange="this.form.submit()" style="min-width: 170px;">
                    <option value="0" <?= !$selectedBranchId ? 'selected' : '' ?>>All Branches</option>
                    <?php foreach ($branches as $b): ?>
                        <option value="<?= (int) $b['id'] ?>" <?= (int) $selectedBranchId === (int) $b['id'] ? 'selected' : '' ?>>
                            <?= e($b['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </form>
        <?php endif; ?>
        <a href="<?= url('members/create') ?>" class="btn gf-btn-primary">
            <i class="bi bi-person-plus"></i> Add Member
        </a>
    </div>
</div>

<!-- Row 1: 5 KPI Cards (Matches Basic & Advance Visual References) -->
<div class="row g-3 mb-4">
    <div class="col-6 col-xl">
        <div class="gf-card p-3 h-100">
            <div class="d-flex align-items-center gap-2 mb-2">
                <div class="gf-metric-icon blue" style="width: 38px; height: 38px; font-size: 16px;">
                    <i class="bi bi-people"></i>
                </div>
                <span class="text-muted small fw-semibold">Total Members</span>
            </div>
            <div class="h3 fw-bold mb-0 tabular-nums"><?= number_format((int) ($stats['total_members'] ?? 0)) ?></div>
            <div class="text-muted" style="font-size: 11px;">
                <?= $isAdvance ? ($selectedBranchId ? 'Selected Branch' : 'Across ' . max(1, count($branches)) . ' Branches') : 'All Registered Members' ?>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl">
        <div class="gf-card p-3 h-100">
            <div class="d-flex align-items-center gap-2 mb-2">
                <div class="gf-metric-icon green" style="width: 38px; height: 38px; font-size: 16px;">
                    <i class="bi bi-person-check"></i>
                </div>
                <span class="text-muted small fw-semibold">Active Members</span>
            </div>
            <div class="h3 fw-bold mb-0 tabular-nums"><?= number_format((int) ($stats['active_members'] ?? 0)) ?></div>
            <div class="text-muted" style="font-size: 11px;">Valid Memberships</div>
        </div>
    </div>
    <div class="col-6 col-xl">
        <div class="gf-card p-3 h-100">
            <div class="d-flex align-items-center gap-2 mb-2">
                <div class="gf-metric-icon amber" style="width: 38px; height: 38px; font-size: 16px;">
                    <i class="bi bi-calendar-event"></i>
                </div>
                <span class="text-muted small fw-semibold">Expiring Soon</span>
            </div>
            <div class="h3 fw-bold mb-0 tabular-nums"><?= number_format((int) ($stats['expiring_soon'] ?? 0)) ?></div>
            <div class="text-muted" style="font-size: 11px;">Next 7 Days</div>
        </div>
    </div>
    <div class="col-6 col-xl">
        <div class="gf-card p-3 h-100">
            <div class="d-flex align-items-center gap-2 mb-2">
                <div class="gf-metric-icon rose" style="width: 38px; height: 38px; font-size: 16px;">
                    <i class="bi bi-exclamation-triangle"></i>
                </div>
                <span class="text-muted small fw-semibold">Expired Members</span>
            </div>
            <div class="h3 fw-bold mb-0 tabular-nums"><?= number_format((int) ($stats['expired_members'] ?? 0)) ?></div>
            <div class="text-muted" style="font-size: 11px;">Need Renewal</div>
        </div>
    </div>
    <div class="col-12 col-xl">
        <div class="gf-card p-3 h-100">
            <div class="d-flex align-items-center gap-2 mb-2">
                <div class="gf-metric-icon purple" style="width: 38px; height: 38px; font-size: 16px;">
                    <i class="bi bi-currency-rupee"></i>
                </div>
                <span class="text-muted small fw-semibold">This Month Revenue</span>
            </div>
            <div class="h3 fw-bold mb-0 tabular-nums"><?= format_currency($stats['month_collections'] ?? 0, $currency) ?></div>
            <div class="text-muted" style="font-size: 11px;">
                <span class="<?= $growthPct >= 0 ? 'text-success' : 'text-danger' ?> fw-semibold">
                    <?= $growthPct >= 0 ? '↑ +' : '↓ ' ?><?= $growthPct ?>%
                </span> vs last month
            </div>
        </div>
    </div>
</div>

<!-- Row 2: Revenue Overview + (Advance: Branch Wise Revenue) + Quick Actions -->
<div class="row g-4 mb-4">
    <div class="<?= $isAdvance ? 'col-lg-5' : 'col-lg-8' ?>">
        <div class="gf-card p-4 h-100">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <div>
                    <h5 class="fw-bold mb-1">Revenue Overview</h5>
                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        <span class="h4 fw-bold mb-0 tabular-nums"><?= format_currency($stats['month_collections'] ?? 0, $currency) ?></span>
                        <span class="badge rounded-pill <?= $growthPct >= 0 ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' ?> border">
                            <?= $growthPct >= 0 ? '↑ +' : '↓ ' ?><?= $growthPct ?>% vs last month
                        </span>
                    </div>
                </div>
                <span class="badge bg-light text-dark border px-2 py-1">6 Months</span>
            </div>
            <div style="height: 220px; position: relative;" class="mt-3">
                <canvas id="collectionsChart"></canvas>
            </div>
        </div>
    </div>

    <?php if ($isAdvance): ?>
        <div class="col-lg-4">
            <div class="gf-card p-4 h-100">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <h5 class="fw-bold mb-0">Branch Wise Revenue</h5>
                    <a href="<?= url('branches') ?>" class="small fw-semibold">Manage</a>
                </div>
                <?php
                $totalBranchRev = array_sum(array_map(fn($r) => (float) $r['revenue'], $branchRevenue));
                $bColors = ['#2563eb', '#10b981', '#f59e0b', '#7c3aed', '#dc2626'];
                ?>
                <div style="height: 145px; position: relative;" class="mb-3">
                    <canvas id="branchRevChart"></canvas>
                </div>
                <div class="d-flex flex-column gap-2">
                    <?php foreach ($branchRevenue as $idx => $br): ?>
                        <?php $pct = $totalBranchRev > 0 ? round(((float) $br['revenue'] / $totalBranchRev) * 100) : 0; ?>
                        <a href="<?= url('dashboard?branch_id=' . (int) $br['id']) ?>" class="d-flex align-items-center justify-content-between text-decoration-none text-dark small">
                            <span class="d-flex align-items-center gap-2">
                                <span class="rounded-circle d-inline-block" style="width: 8px; height: 8px; background: <?= $bColors[$idx % count($bColors)] ?>;"></span>
                                <span class="fw-semibold"><?= e($br['name']) ?></span>
                            </span>
                            <span class="tabular-nums">
                                <strong><?= format_currency((float) $br['revenue'], $currency) ?></strong>
                                <span class="text-muted ms-1"><?= $pct ?>%</span>
                            </span>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <!-- Quick Actions & Alerts -->
    <div class="<?= $isAdvance ? 'col-lg-3' : 'col-lg-4' ?>">
        <div class="gf-card p-4 mb-4">
            <h5 class="fw-bold mb-3">Quick Actions</h5>
            <div class="row g-2">
                <div class="col-6">
                    <a href="<?= url('members/create') ?>" class="d-flex flex-column align-items-center justify-content-center p-3 rounded-3 text-decoration-none h-100" style="background: #fef2f2; color: #b91c1c; border: 1px solid #fecaca;">
                        <i class="bi bi-person-plus fs-4 mb-1"></i>
                        <span class="small fw-semibold text-center">Add Member</span>
                    </a>
                </div>
                <div class="col-6">
                    <a href="<?= url('attendance?mode=' . ($qrEnabled ? 'qr' : 'manual')) ?>" class="d-flex flex-column align-items-center justify-content-center p-3 rounded-3 text-decoration-none h-100" style="background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0;">
                        <i class="bi <?= $qrEnabled ? 'bi-qr-code-scan' : 'bi-box-arrow-in-right' ?> fs-4 mb-1"></i>
                        <span class="small fw-semibold text-center"><?= $qrEnabled ? 'QR Check-In' : 'Check-In' ?></span>
                    </a>
                </div>
                <div class="col-6">
                    <a href="<?= url('attendance?mode=' . ($qrEnabled ? 'qr' : 'manual')) ?>" class="d-flex flex-column align-items-center justify-content-center p-3 rounded-3 text-decoration-none h-100" style="background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe;">
                        <i class="bi bi-box-arrow-right fs-4 mb-1"></i>
                        <span class="small fw-semibold text-center"><?= $qrEnabled ? 'QR Check-Out' : 'Check-Out' ?></span>
                    </a>
                </div>
                <div class="col-6">
                    <a href="<?= url('renewals') ?>" class="d-flex flex-column align-items-center justify-content-center p-3 rounded-3 text-decoration-none h-100" style="background: #f5f3ff; color: #6d28d9; border: 1px solid #ddd6fe;">
                        <i class="bi bi-arrow-repeat fs-4 mb-1"></i>
                        <span class="small fw-semibold text-center">Add Renewal</span>
                    </a>
                </div>
            </div>
        </div>

        <div class="gf-card p-4">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <h5 class="fw-bold mb-0"><i class="bi bi-bell text-danger me-1"></i> Alerts</h5>
                <a href="<?= url('renewals') ?>" class="small fw-semibold">View All</a>
            </div>
            <div class="d-flex flex-column gap-2">
                <a href="<?= url('renewals') ?>" class="d-flex align-items-center justify-content-between p-2 rounded-3 text-decoration-none" style="background: #fffbeb; border: 1px solid #fde68a;">
                    <span class="small fw-semibold text-dark"><?= (int) ($stats['expiring_soon'] ?? 0) ?> Expiring Soon</span>
                    <span class="badge bg-warning text-dark">Expiring</span>
                </a>
                <a href="<?= url('payment-requests') ?>" class="d-flex align-items-center justify-content-between p-2 rounded-3 text-decoration-none" style="background: #fef2f2; border: 1px solid #fecaca;">
                    <span class="small fw-semibold text-dark">Dues: <?= format_currency($stats['outstanding_dues'] ?? 0, $currency) ?></span>
                    <span class="badge bg-danger">Payment Due</span>
                </a>
                <a href="<?= url('members') ?>" class="d-flex align-items-center justify-content-between p-2 rounded-3 text-decoration-none" style="background: #f8fafc; border: var(--gf-border);">
                    <span class="small fw-semibold text-dark"><?= (int) ($stats['expired_members'] ?? 0) ?> Expired Members</span>
                    <span class="badge bg-secondary">Renew</span>
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Advance Mini Revenue Strip -->
<?php if ($isAdvance): ?>
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="gf-card p-3">
                <div class="text-muted small">This Month</div>
                <div class="h5 fw-bold mb-0 tabular-nums"><?= format_currency($stats['month_collections'] ?? 0, $currency) ?></div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="gf-card p-3">
                <div class="text-muted small">Last Month</div>
                <div class="h5 fw-bold mb-0 tabular-nums"><?= format_currency($stats['last_month_collections'] ?? 0, $currency) ?></div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="gf-card p-3">
                <div class="text-muted small">Growth</div>
                <div class="h5 fw-bold mb-0 <?= $growthPct >= 0 ? 'text-success' : 'text-danger' ?> tabular-nums">
                    <?= $growthPct >= 0 ? '+' : '' ?><?= $growthPct ?>%
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="gf-card p-3">
                <div class="text-muted small">This Year</div>
                <div class="h5 fw-bold mb-0 tabular-nums"><?= format_currency($stats['year_collections'] ?? 0, $currency) ?></div>
            </div>
        </div>
    </div>
<?php endif; ?>

<!-- Row 3: Today's Attendance + (Advance: Branch Attendance, Plan Summary, Trainers Overview) -->
<div class="row g-4 mb-4">
    <div class="<?= $isAdvance ? 'col-lg-4' : 'col-lg-12' ?>">
        <div class="gf-card p-4 h-100">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <h5 class="fw-bold mb-0">Today's Attendance</h5>
                <a href="<?= url('attendance') ?>" class="small fw-semibold">View All &rarr;</a>
            </div>
            <div class="row g-3">
                <div class="col-6">
                    <div class="p-3 rounded-3 d-flex align-items-center gap-3" style="background: #ecfdf5; border: 1px solid #a7f3d0;">
                        <i class="bi bi-box-arrow-in-right fs-3 text-success"></i>
                        <div>
                            <div class="small text-muted">Check-In</div>
                            <div class="h3 fw-bold mb-0 tabular-nums"><?= (int) ($stats['today_check_ins'] ?? 0) ?></div>
                        </div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="p-3 rounded-3 d-flex align-items-center gap-3" style="background: #fef2f2; border: 1px solid #fecaca;">
                        <i class="bi bi-box-arrow-right fs-3 text-danger"></i>
                        <div>
                            <div class="small text-muted">Check-Out</div>
                            <div class="h3 fw-bold mb-0 tabular-nums"><?= (int) ($stats['today_check_outs'] ?? 0) ?></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php if ($isAdvance): ?>
        <div class="col-lg-4">
            <div class="gf-card p-4 h-100">
                <h5 class="fw-bold mb-3">Branch Attendance (Today)</h5>
                <div class="d-flex flex-column gap-3">
                    <?php foreach ($branchAttendance as $ba): ?>
                        <?php
                        $tm = max(1, (int) $ba['total_members']);
                        $ci = (int) $ba['checked_in_today'];
                        $pct = min(100, (int) round(($ci / $tm) * 100));
                        ?>
                        <div>
                            <div class="d-flex justify-content-between small mb-1">
                                <span class="fw-semibold"><?= e($ba['name']) ?></span>
                                <span class="text-muted tabular-nums"><?= $ci ?> / <?= (int) $ba['total_members'] ?> (<?= $pct ?>%)</span>
                            </div>
                            <div class="progress" style="height: 8px; border-radius: 999px;">
                                <div class="progress-bar bg-primary" style="width: <?= $pct ?>%; border-radius: 999px;"></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="gf-card p-4 h-100">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <h5 class="fw-bold mb-0">Trainers Overview</h5>
                    <a href="<?= url('trainers') ?>" class="small fw-semibold">View All &rarr;</a>
                </div>
                <?php if (empty($trainersOverview)): ?>
                    <p class="text-muted small mb-0">No active trainers assigned yet.</p>
                <?php else: ?>
                    <div class="d-flex flex-column gap-2">
                        <?php foreach ($trainersOverview as $tr): ?>
                            <div class="d-flex align-items-center justify-content-between p-2 rounded-3" style="background: #f8fafc; border: var(--gf-border);">
                                <div>
                                    <div class="fw-semibold small"><?= e($tr['name']) ?></div>
                                    <div class="text-muted" style="font-size: 11px;"><?= e($tr['branch_name'] ?? 'Main Branch') ?></div>
                                </div>
                                <span class="badge bg-success-subtle text-success border border-success-subtle">
                                    <?= (int) $tr['active_members'] ?> Active
                                </span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>
</div>

<!-- Row 4: Recent Payments & Upcoming Renewals -->
<div class="row g-4">
    <div class="col-lg-6">
        <div class="gf-card p-4 h-100">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <h5 class="fw-bold mb-0">Recent Payments</h5>
                <a href="<?= url('payments') ?>" class="small fw-semibold">View All &rarr;</a>
            </div>
            <?php if (empty($recentPayments)): ?>
                <p class="text-muted small mb-0">No payments recorded yet.</p>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Member</th>
                                <?php if ($isAdvance): ?><th>Branch</th><?php endif; ?>
                                <th>Plan</th>
                                <th>Method</th>
                                <th class="text-end">Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recentPayments as $p): ?>
                                <tr>
                                    <td>
                                        <div class="fw-semibold"><?= e($p['first_name'] . ' ' . ($p['last_name'] ?? '')) ?></div>
                                        <div class="text-muted" style="font-size: 11px;"><?= e($p['payment_date']) ?></div>
                                    </td>
                                    <?php if ($isAdvance): ?>
                                        <td class="small text-muted"><?= e($p['branch_name'] ?? 'Main') ?></td>
                                    <?php endif; ?>
                                    <td class="small"><?= e($p['plan_name_snapshot']) ?></td>
                                    <td><span class="badge bg-light text-dark border text-uppercase" style="font-size: 10px;"><?= e($p['payment_method']) ?></span></td>
                                    <td class="text-end fw-bold tabular-nums <?= $p['status'] === 'voided' ? 'text-decoration-line-through text-muted' : 'text-success' ?>">
                                        <?= format_currency((float) $p['amount'], $currency) ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="gf-card p-4 h-100">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <h5 class="fw-bold mb-0">Upcoming Renewals</h5>
                <a href="<?= url('renewals') ?>" class="small fw-semibold">View All &rarr;</a>
            </div>
            <?php if (empty($expiringList)): ?>
                <p class="text-muted small mb-0">No memberships expiring in the next 7 days.</p>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Member</th>
                                <th>Renewal Date</th>
                                <th class="text-end">Due In</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($expiringList as $item): ?>
                                <tr>
                                    <td>
                                        <a href="<?= url('members/' . (int) $item['member_id']) ?>" class="fw-semibold text-dark text-decoration-none">
                                            <?= e($item['first_name'] . ' ' . ($item['last_name'] ?? '')) ?>
                                        </a>
                                        <div class="text-muted" style="font-size: 11px;"><?= e($item['plan_name_snapshot']) ?></div>
                                    </td>
                                    <td class="small tabular-nums"><?= e($item['expiry_date']) ?></td>
                                    <td class="text-end">
                                        <span class="badge <?= $item['days_left'] <= 2 ? 'bg-danger-subtle text-danger border border-danger-subtle' : 'bg-warning-subtle text-warning border border-warning-subtle' ?>">
                                            <?= $item['days_left'] == 0 ? 'Today' : $item['days_left'] . ' Days' ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const revCtx = document.getElementById('collectionsChart');
    if (revCtx && typeof Chart !== 'undefined') {
        new Chart(revCtx, {
            type: 'line',
            data: {
                labels: <?= json_encode($charts['trendLabels'] ?? []) ?>,
                datasets: [{
                    label: 'Revenue',
                    data: <?= json_encode($charts['trendData'] ?? []) ?>,
                    borderColor: '<?= $primaryChartColor ?>',
                    backgroundColor: '<?= $isAdvance ? 'rgba(124, 58, 237, 0.12)' : 'rgba(220, 38, 38, 0.12)' ?>',
                    fill: true,
                    tension: 0.35,
                    borderWidth: 2.5,
                    pointRadius: 4,
                    pointBackgroundColor: '<?= $primaryChartColor ?>'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, grid: { color: 'rgba(15,23,42,0.05)' } },
                    x: { grid: { display: false } }
                }
            }
        });
    }

    <?php if ($isAdvance && !empty($branchRevenue)): ?>
    const brCtx = document.getElementById('branchRevChart');
    if (brCtx && typeof Chart !== 'undefined') {
        new Chart(brCtx, {
            type: 'doughnut',
            data: {
                labels: <?= json_encode(array_column($branchRevenue, 'name')) ?>,
                datasets: [{
                    data: <?= json_encode(array_map(fn($r) => (float) $r['revenue'], $branchRevenue)) ?>,
                    backgroundColor: ['#2563eb', '#10b981', '#f59e0b', '#7c3aed', '#dc2626'],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '65%',
                plugins: { legend: { display: false } }
            }
        });
    }
    <?php endif; ?>
});
</script>
