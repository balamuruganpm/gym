<?php
$stats = $stats ?? ['total' => 0, 'members_added' => 0, 'updated' => 0, 'deleted' => 0, 'created' => 0, 'others' => 0];
$modules = $modules ?? [];
$currentModule = $currentModule ?? 'all';
$search = $search ?? '';
?>
<div class="mb-4">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div>
            <h2 class="fw-bold mb-1"><i class="bi bi-shield-check text-primary me-2"></i>Audit Logs</h2>
            <p class="text-muted small mb-0">Track and monitor all important activities in your gym system.</p>
        </div>
    </div>
</div>

<!-- 4 Audit KPI Cards -->
<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="gf-card p-3 d-flex align-items-center gap-3">
            <div class="gf-metric-icon blue" style="width: 42px; height: 42px; font-size: 18px;"><i class="bi bi-activity"></i></div>
            <div><div class="text-muted small fw-semibold">Total Activities</div><div class="h4 fw-bold mb-0 tabular-nums"><?= (int) $stats['total'] ?></div></div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="gf-card p-3 d-flex align-items-center gap-3">
            <div class="gf-metric-icon green" style="width: 42px; height: 42px; font-size: 18px;"><i class="bi bi-person-plus"></i></div>
            <div><div class="text-muted small fw-semibold">Members Added</div><div class="h4 fw-bold mb-0 tabular-nums"><?= (int) $stats['members_added'] ?></div></div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="gf-card p-3 d-flex align-items-center gap-3">
            <div class="gf-metric-icon amber" style="width: 42px; height: 42px; font-size: 18px;"><i class="bi bi-pencil-square"></i></div>
            <div><div class="text-muted small fw-semibold">Records Updated</div><div class="h4 fw-bold mb-0 tabular-nums"><?= (int) $stats['updated'] ?></div></div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="gf-card p-3 d-flex align-items-center gap-3">
            <div class="gf-metric-icon rose" style="width: 42px; height: 42px; font-size: 18px;"><i class="bi bi-trash"></i></div>
            <div><div class="text-muted small fw-semibold">Voided / Deleted</div><div class="h4 fw-bold mb-0 tabular-nums"><?= (int) $stats['deleted'] ?></div></div>
        </div>
    </div>
</div>

<!-- Filter Bar -->
<div class="gf-card p-3 mb-4">
    <form action="<?= url('audit-logs') ?>" method="GET" class="row g-2 align-items-center">
        <div class="col-md-5">
            <input type="text" name="search" class="gf-form-control w-100" placeholder="Search by user, action or details..." value="<?= e($search) ?>">
        </div>
        <div class="col-md-3">
            <select name="module" class="gf-form-select w-100" onchange="this.form.submit()">
                <option value="all">All Modules</option>
                <?php foreach ($modules as $mod): ?>
                    <option value="<?= e($mod) ?>" <?= $currentModule === $mod ? 'selected' : '' ?>><?= e(ucfirst($mod)) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2">
            <select name="action" class="gf-form-select w-100" onchange="this.form.submit()">
                <option value="all">All Actions</option>
                <?php foreach ($actions as $act): ?>
                    <option value="<?= e($act) ?>" <?= $currentAction === $act ? 'selected' : '' ?>><?= e($act) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2 d-flex gap-2">
            <button type="submit" class="btn gf-btn-primary w-100">Filter</button>
            <?php if ($currentAction !== 'all' || $currentModule !== 'all' || $search !== ''): ?>
                <a href="<?= url('audit-logs') ?>" class="btn gf-btn-outline">Reset</a>
            <?php endif; ?>
        </div>
    </form>
</div>

<div class="row g-4">
    <!-- Left Table -->
    <div class="col-lg-8">
        <div class="gf-card p-0 overflow-hidden">
            <?php if (empty($logs)): ?>
                <div class="text-center py-5 text-muted">
                    <i class="bi bi-shield-check fs-1 text-success d-block mb-2"></i>
                    <h5 class="fw-bold text-dark">No Audit Records Found</h5>
                    <p class="small text-muted mb-0">No actions recorded matching this filter.</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light small">
                            <tr>
                                <th class="ps-3">#</th>
                                <th>Date &amp; Time</th>
                                <th>User</th>
                                <th>Action</th>
                                <th>Module</th>
                                <th>Details</th>
                                <th class="pe-3">IP Address</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($logs as $idx => $log): ?>
                                <?php
                                $details = json_decode($log['details'] ?? '{}', true);
                                $actLower = strtolower((string) $log['action']);
                                $badgeClass = str_contains($actLower, 'void') || str_contains($actLower, 'delete')
                                    ? 'bg-danger-subtle text-danger border-danger-subtle'
                                    : (str_contains($actLower, 'create') || str_contains($actLower, 'add')
                                        ? 'bg-success-subtle text-success border-success-subtle'
                                        : 'bg-primary-subtle text-primary border-primary-subtle');
                                ?>
                                <tr>
                                    <td class="ps-3 small text-muted"><?= $idx + 1 ?></td>
                                    <td class="small text-muted">
                                        <div><?= date('d M Y', strtotime($log['created_at'])) ?></div>
                                        <div style="font-size: 11px;"><?= date('h:i A', strtotime($log['created_at'])) ?></div>
                                    </td>
                                    <td>
                                        <div class="fw-semibold text-dark small"><?= e($log['actor_name'] ?? 'System') ?></div>
                                        <div class="text-muted" style="font-size: 11px;"><?= e($log['actor_email'] ?? 'cli/system') ?></div>
                                    </td>
                                    <td>
                                        <span class="badge <?= $badgeClass ?> border font-monospace" style="font-size: 11px;">
                                            <?= e($log['action']) ?>
                                        </span>
                                    </td>
                                    <td class="small text-capitalize"><?= e($log['entity_type']) ?></td>
                                    <td class="small text-muted" style="max-width: 220px;">
                                        <span class="d-inline-block text-truncate" style="max-width: 210px;" title="<?= e(json_encode($details, JSON_UNESCAPED_SLASHES)) ?>">
                                            <?= e(json_encode($details, JSON_UNESCAPED_SLASHES)) ?>
                                        </span>
                                    </td>
                                    <td class="pe-3 small text-muted font-monospace"><?= e($log['ip_address'] ?? '127.0.0.1') ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Right Info & Activity Summary Donut -->
    <div class="col-lg-4">
        <div class="gf-card p-4 mb-4" style="background: #eff6ff;">
            <h6 class="fw-bold text-dark mb-2"><i class="bi bi-info-circle text-primary me-1"></i> What is Audit Logs?</h6>
            <p class="small text-muted mb-3">Audit Logs keep a detailed record of all key activities (add, update, void, login, settings changes) performed in your gym.</p>
            <div class="fw-semibold small text-dark mb-2">Purpose &amp; Benefits</div>
            <ul class="list-unstyled small text-muted mb-0 d-flex flex-column gap-1">
                <li><i class="bi bi-check-circle-fill text-success me-1"></i> Track who did what and when</li>
                <li><i class="bi bi-check-circle-fill text-success me-1"></i> Ensure data security &amp; accountability</li>
                <li><i class="bi bi-check-circle-fill text-success me-1"></i> Help in dispute resolution</li>
            </ul>
        </div>

        <div class="gf-card p-4">
            <h6 class="fw-bold text-dark mb-3">Activity Summary</h6>
            <div style="height: 180px; position: relative;">
                <canvas id="auditSummaryChart"></canvas>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const ctx = document.getElementById('auditSummaryChart');
    if (ctx && typeof Chart !== 'undefined') {
        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['Members Added', 'Updated', 'Created', 'Voided/Deleted', 'Others'],
                datasets: [{
                    data: [
                        <?= (int) $stats['members_added'] ?>,
                        <?= (int) $stats['updated'] ?>,
                        <?= (int) $stats['created'] ?>,
                        <?= (int) $stats['deleted'] ?>,
                        <?= (int) $stats['others'] ?>
                    ],
                    backgroundColor: ['#10b981', '#2563eb', '#7c3aed', '#ef4444', '#38bdf8'],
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
});
</script>
