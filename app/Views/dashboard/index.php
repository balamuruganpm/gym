<?php
$gym = current_gym();
$currency = $gym['currency_symbol'] ?? '₹';
$stats = $stats ?? [];
$ent = $entitlements ?? plan_entitlements();
$isAdvance = !empty($ent['is_advance']);
$branches = $branches ?? [];
$selectedBranchId = $selectedBranchId ?? null;
$growthPct = (float) ($stats['growth_pct'] ?? 0);
?>

<!-- Header -->
<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h2 class="fw-bold mb-1">Dashboard</h2>
        <p class="text-muted small mb-0">
            <?= $isAdvance ? 'Complete gym insights &amp; performance' : 'Overview of your gym performance' ?>
        </p>
    </div>
    <div class="d-flex flex-wrap align-items-center gap-2">
        <?php if ($isAdvance && !empty($branches) && user_role() !== 'branch_manager'): ?>
            <form method="GET" action="<?= url('dashboard') ?>" class="m-0">
                <select name="branch_id" class="form-select form-select-sm" onchange="this.form.submit()" style="min-width: 160px;">
                    <option value="0" <?= !$selectedBranchId ? 'selected' : '' ?>>All Branches</option>
                    <?php foreach ($branches as $b): ?>
                        <option value="<?= (int) $b['id'] ?>" <?= (int) $selectedBranchId === (int) $b['id'] ? 'selected' : '' ?>>
                            <?= e($b['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </form>
        <?php endif; ?>
        <span class="badge bg-white text-dark border px-3 py-2 fw-semibold">
            <i class="bi bi-calendar3 me-1 text-primary"></i> <?= date('M Y') ?>
        </span>
        <?php if ($isAdvance && !empty($ent['features']['qr_attendance'])): ?>
            <button type="button" class="btn btn-sm gf-btn-primary" data-bs-toggle="modal" data-bs-target="#ownerEntranceQrModal">
                <i class="bi bi-qr-code me-1"></i> Entrance QR
            </button>
        <?php endif; ?>
    </div>
</div>

<?php if ($isAdvance && !empty($ent['features']['qr_attendance'])):
    $dashQrPath = 'qr-checkin?gym=' . urlencode((string) ($gym['slug'] ?? '')) . ($selectedBranchId ? '&branch=' . (int) $selectedBranchId : '');
    $dashQrFullUrl = url($dashQrPath);
    $dashQrImg = 'https://api.qrserver.com/v1/create-qr-code/?size=260x260&data=' . urlencode($dashQrFullUrl);
?>
<div class="modal fade" id="ownerEntranceQrModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 20px;">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold"><i class="bi bi-qr-code-scan text-primary me-2"></i>Gym Entrance QR Code</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center p-4">
                <p class="small text-muted mb-3">Members &amp; Trainers can scan this QR with any phone camera to Check-In or Check-Out.</p>
                <div class="p-3 bg-light rounded-4 border d-inline-block mb-3" id="dashEntrancePoster">
                    <img src="<?= e($dashQrImg) ?>" alt="Gym Entrance QR" width="210" height="210" class="rounded-3 bg-white p-2 border mb-2">
                    <div class="fw-bold small text-dark"><?= e($gym['name'] ?? 'GymFlow') ?></div>
                    <div class="text-muted font-monospace text-truncate mx-auto" style="font-size: 11px; max-width: 240px;"><?= e($dashQrFullUrl) ?></div>
                </div>
                <div class="d-flex gap-2 justify-content-center">
                    <button type="button" id="dashDownloadQrBtn" class="btn gf-btn-primary" data-qr-url="<?= e($dashQrImg) ?>">
                        <i class="bi bi-download me-1"></i> Download QR
                    </button>
                    <a href="<?= url('attendance?mode=qr') ?>" class="btn gf-btn-outline">
                        <i class="bi bi-upc-scan me-1"></i> Attendance &amp; Print
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function() {
    var btn = document.getElementById('dashDownloadQrBtn');
    if (btn) {
        btn.addEventListener('click', function() {
            var qrUrl = btn.getAttribute('data-qr-url');
            fetch(qrUrl)
                .then(function(r) { return r.blob(); })
                .then(function(blob) {
                    var a = document.createElement('a');
                    a.href = URL.createObjectURL(blob);
                    a.download = 'gym-entrance-qr.png';
                    document.body.appendChild(a);
                    a.click();
                    a.remove();
                })
                .catch(function() { window.open(qrUrl, '_blank'); });
        });
    }
});
</script>
<?php endif; ?>

<!-- Row 1 & 2: 6 KPI Cards (3x2 Grid matching Screenshot) -->
<div class="row g-3 mb-3">
    <div class="col-sm-6 col-lg-4">
        <div class="gf-card p-3 h-100 d-flex align-items-center gap-3">
            <div class="gf-metric-icon purple" style="width: 44px; height: 44px; font-size: 18px;">
                <i class="bi bi-people"></i>
            </div>
            <div>
                <div class="text-muted small fw-semibold">Total Members</div>
                <div class="h4 fw-bold mb-0 tabular-nums"><?= number_format((int) ($stats['total_members'] ?? 0)) ?></div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-4">
        <div class="gf-card p-3 h-100 d-flex align-items-center gap-3">
            <div class="gf-metric-icon green" style="width: 44px; height: 44px; font-size: 18px;">
                <i class="bi bi-person-check"></i>
            </div>
            <div>
                <div class="text-muted small fw-semibold">Active Members</div>
                <div class="h4 fw-bold mb-0 tabular-nums"><?= number_format((int) ($stats['active_members'] ?? 0)) ?></div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-4">
        <div class="gf-card p-3 h-100 d-flex align-items-center gap-3">
            <div class="gf-metric-icon amber" style="width: 44px; height: 44px; font-size: 18px;">
                <i class="bi bi-calendar-event"></i>
            </div>
            <div>
                <div class="text-muted small fw-semibold">Expiring Soon</div>
                <div class="h4 fw-bold mb-0 tabular-nums"><?= number_format((int) ($stats['expiring_soon'] ?? 0)) ?></div>
                <div class="text-muted" style="font-size: 11px;">Next 7 Days</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-4">
        <div class="gf-card p-3 h-100 d-flex align-items-center gap-3">
            <div class="gf-metric-icon rose" style="width: 44px; height: 44px; font-size: 18px;">
                <i class="bi bi-person-x"></i>
            </div>
            <div>
                <div class="text-muted small fw-semibold">Expired Members</div>
                <div class="h4 fw-bold mb-0 tabular-nums"><?= number_format((int) ($stats['expired_members'] ?? 0)) ?></div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-4">
        <div class="gf-card p-3 h-100 d-flex align-items-center gap-3">
            <div class="gf-metric-icon amber" style="width: 44px; height: 44px; font-size: 18px;">
                <i class="bi bi-wallet2"></i>
            </div>
            <div>
                <div class="text-muted small fw-semibold">Outstanding Dues</div>
                <div class="h4 fw-bold mb-0 tabular-nums"><?= format_currency($stats['outstanding_dues'] ?? 0, $currency) ?></div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-4">
        <div class="gf-card p-3 h-100 d-flex align-items-center gap-3">
            <div class="gf-metric-icon green" style="width: 44px; height: 44px; font-size: 18px;">
                <i class="bi bi-currency-rupee"></i>
            </div>
            <div>
                <div class="text-muted small fw-semibold">This Month Collection</div>
                <div class="h4 fw-bold mb-0 tabular-nums"><?= format_currency($stats['month_collections'] ?? 0, $currency) ?></div>
            </div>
        </div>
    </div>
</div>

<?php if ($isAdvance): ?>
    <!-- Advance Plan 4-Card Secondary Strip -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-xl-3">
            <div class="gf-card p-3 d-flex align-items-center gap-3">
                <div class="gf-metric-icon green" style="width: 38px; height: 38px; font-size: 16px;">
                    <i class="bi bi-person-plus"></i>
                </div>
                <div>
                    <div class="text-muted" style="font-size: 11px;">Total Branches</div>
                    <div class="h5 fw-bold mb-0 tabular-nums"><?= count($branches) ?></div>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="gf-card p-3 d-flex align-items-center gap-3">
                <div class="gf-metric-icon green" style="width: 38px; height: 38px; font-size: 16px;">
                    <i class="bi bi-arrow-repeat"></i>
                </div>
                <div>
                    <div class="text-muted" style="font-size: 11px;">Active Rate</div>
                    <?php $activeRate = ($stats['total_members'] ?? 0) > 0 ? round((($stats['active_members'] ?? 0) / $stats['total_members']) * 100) : 0; ?>
                    <div class="h5 fw-bold mb-0 tabular-nums"><?= $activeRate ?>%</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="gf-card p-3 d-flex align-items-center gap-3">
                <div class="gf-metric-icon blue" style="width: 38px; height: 38px; font-size: 16px;">
                    <i class="bi bi-box-arrow-in-right"></i>
                </div>
                <div>
                    <div class="text-muted" style="font-size: 11px;">Today Check-Ins</div>
                    <div class="h5 fw-bold mb-0 tabular-nums"><?= (int) ($stats['today_check_ins'] ?? 0) ?></div>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="gf-card p-3 d-flex align-items-center gap-3">
                <div class="gf-metric-icon purple" style="width: 38px; height: 38px; font-size: 16px;">
                    <i class="bi bi-graph-up-arrow"></i>
                </div>
                <div>
                    <div class="text-muted" style="font-size: 11px;">Revenue Growth</div>
                    <div class="h5 fw-bold mb-0 <?= $growthPct >= 0 ? 'text-success' : 'text-danger' ?> tabular-nums">
                        <?= $growthPct >= 0 ? '+' : '' ?><?= $growthPct ?>%
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

<!-- Charts & Attendance Row -->
<div class="row g-4 mb-4">
    <div class="col-lg-7">
        <div class="gf-card p-4 h-100">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <h5 class="fw-bold mb-0"><?= $isAdvance ? 'This Month Revenue' : 'Members &amp; Revenue Overview' ?></h5>
                <span class="badge <?= $growthPct >= 0 ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' ?> border">
                    <?= $growthPct >= 0 ? '↑ +' : '↓ ' ?><?= $growthPct ?>% vs last month
                </span>
            </div>
            <div style="height: 220px; position: relative;">
                <canvas id="collectionsChart"></canvas>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="gf-card p-4 h-100">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <h5 class="fw-bold mb-0"><i class="bi bi-people me-1 text-primary"></i> Today's Attendance</h5>
                <a href="<?= url('attendance') ?>" class="small fw-semibold">View All &rarr;</a>
            </div>
            <div class="row g-3 mb-3">
                <div class="col-6">
                    <div class="p-3 rounded-3 text-center" style="background: #ecfdf5; border: 1px solid #a7f3d0;">
                        <i class="bi bi-box-arrow-in-right fs-4 text-success d-block mb-1"></i>
                        <div class="small text-success fw-semibold">Check-Ins</div>
                        <div class="h3 fw-bold mb-0 tabular-nums text-dark"><?= (int) ($stats['today_check_ins'] ?? 0) ?></div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="p-3 rounded-3 text-center" style="background: #fef2f2; border: 1px solid #fecaca;">
                        <i class="bi bi-box-arrow-right fs-4 text-danger d-block mb-1"></i>
                        <div class="small text-danger fw-semibold">Check-Outs</div>
                        <div class="h3 fw-bold mb-0 tabular-nums text-dark"><?= (int) ($stats['today_check_outs'] ?? 0) ?></div>
                    </div>
                </div>
            </div>
            <?php if ($isAdvance && !empty($charts['planLabels'])): ?>
                <div style="height: 115px; position: relative;">
                    <canvas id="planDonutChart"></canvas>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Bottom Row: Recent Payments & Upcoming Renewals -->
<div class="row g-4">
    <div class="col-lg-6">
        <div class="gf-card p-4 h-100">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <h5 class="fw-bold mb-0">Recent Payments</h5>
                <a href="<?= url('payments') ?>" class="small fw-semibold text-danger">View All</a>
            </div>
            <?php if (empty($recentPayments)): ?>
                <p class="text-muted small mb-0">No payments recorded yet.</p>
            <?php else: ?>
                <div class="d-flex flex-column gap-3">
                    <?php foreach ($recentPayments as $p): ?>
                        <div class="d-flex align-items-center justify-content-between">
                            <div class="d-flex align-items-center gap-3">
                                <?= avatar_html(!empty($p['photo_path']) ? url("members/{$p['member_id']}/photo") : null, (string) $p['first_name'], 36) ?>
                                <div>
                                    <div class="fw-semibold text-dark small"><?= e($p['first_name'] . ' ' . ($p['last_name'] ?? '')) ?></div>
                                    <div class="text-muted" style="font-size: 11px;">
                                        <?= e($p['plan_name_snapshot']) ?>
                                        <?= ($isAdvance && !empty($p['branch_name'])) ? ' &bull; ' . e($p['branch_name']) : '' ?>
                                    </div>
                                </div>
                            </div>
                            <div class="fw-bold text-success small tabular-nums">
                                <?= format_currency((float) $p['amount'], $currency) ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="gf-card p-4 h-100">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <h5 class="fw-bold mb-0">Upcoming Renewals</h5>
                <a href="<?= url('renewals') ?>" class="small fw-semibold text-danger">View All</a>
            </div>
            <?php if (empty($expiringList)): ?>
                <p class="text-muted small mb-0">No memberships expiring in the next 7 days.</p>
            <?php else: ?>
                <div class="d-flex flex-column gap-3">
                    <?php foreach ($expiringList as $item): ?>
                        <div class="d-flex align-items-center justify-content-between">
                            <div class="d-flex align-items-center gap-3">
                                <?= avatar_html(!empty($item['photo_path']) ? url("members/{$item['member_id']}/photo") : null, (string) $item['first_name'], 36) ?>
                                <div>
                                    <a href="<?= url('members/' . (int) $item['member_id']) ?>" class="fw-semibold text-dark text-decoration-none small d-block">
                                        <?= e($item['first_name'] . ' ' . ($item['last_name'] ?? '')) ?>
                                    </a>
                                    <div class="text-muted" style="font-size: 11px;">Expires: <?= e(date('d M Y', strtotime($item['expiry_date']))) ?></div>
                                </div>
                            </div>
                            <span class="badge rounded-pill <?= $item['days_left'] <= 2 ? 'bg-danger-subtle text-danger border border-danger-subtle' : 'bg-warning-subtle text-warning border border-warning-subtle' ?>">
                                <?= $item['days_left'] == 0 ? 'Today' : $item['days_left'] . ' Days' ?>
                            </span>
                        </div>
                    <?php endforeach; ?>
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
            type: '<?= $isAdvance ? 'line' : 'bar' ?>',
            data: {
                labels: <?= json_encode($charts['trendLabels'] ?? []) ?>,
                datasets: [{
                    label: 'Revenue',
                    data: <?= json_encode($charts['trendData'] ?? []) ?>,
                    borderColor: '<?= $isAdvance ? '#7c3aed' : '#10b981' ?>',
                    backgroundColor: '<?= $isAdvance ? 'rgba(124, 58, 237, 0.14)' : '#10b981' ?>',
                    borderRadius: 6,
                    fill: true,
                    tension: 0.35,
                    borderWidth: 2.5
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

    <?php if ($isAdvance && !empty($charts['planLabels'])): ?>
    const pCtx = document.getElementById('planDonutChart');
    if (pCtx && typeof Chart !== 'undefined') {
        new Chart(pCtx, {
            type: 'doughnut',
            data: {
                labels: <?= json_encode($charts['planLabels']) ?>,
                datasets: [{
                    data: <?= json_encode($charts['planCounts']) ?>,
                    backgroundColor: ['#2563eb', '#10b981', '#f59e0b', '#7c3aed', '#dc2626'],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '62%',
                plugins: { legend: { position: 'right', labels: { boxWidth: 10, font: { size: 11 } } } }
            }
        });
    }
    <?php endif; ?>
});
</script>
