<div class="container-fluid p-0">
    <!-- Top Action Bar -->
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <span class="badge" style="background: rgba(139, 92, 246, 0.15); color: #7c3aed; border: 1px solid rgba(139, 92, 246, 0.25); border-radius: 9999px; font-weight: 700; padding: 4px 10px; font-size: 11px; text-transform: uppercase; letter-spacing: 0.05em;">
                    <i class="bi bi-shield-lock me-1"></i> SupremeLeader Console
                </span>
                <span class="text-muted" style="font-size: 13px;">Single-Gym Dedicated Platform</span>
            </div>
            <h2 class="h3 fw-bold mb-0 text-dark">System Health & Operations</h2>
        </div>
        <div class="d-flex flex-wrap align-items-center gap-2">
            <form method="POST" action="<?= url('admin/migrate') ?>" class="m-0">
                <?= csrf_field() ?>
                <button type="submit" class="gf-btn gf-btn-outline">
                    <i class="bi bi-database-up text-primary"></i> Run DB Migrations
                </button>
            </form>
            <form method="POST" action="<?= url('admin/backup/monthly') ?>" class="m-0">
                <?= csrf_field() ?>
                <button type="submit" class="gf-btn gf-btn-outline">
                    <i class="bi bi-cloud-arrow-down text-success"></i> Monthly Backup &amp; Email Owner
                </button>
            </form>
            <a href="<?= url('admin/logs') ?>" class="gf-btn gf-btn-outline">
                <i class="bi bi-file-earmark-text text-primary"></i> Application Logs
            </a>
            <a href="<?= url('admin/provision-owner') ?>" class="gf-btn gf-btn-primary">
                <i class="bi bi-person-plus-fill"></i> Provision Gym Owner
            </a>
        </div>
    </div>

    <?php if (!empty($migrationNeeded)): ?>
        <div class="alert alert-warning d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4" style="border: 1px solid rgba(245, 158, 11, 0.35); border-radius: 14px;">
            <div class="small">
                <strong><i class="bi bi-exclamation-triangle-fill me-1"></i> Pending Database Schema Updates:</strong>
                Some newer columns (such as <code>can_register_members</code> or <code>branches</code>) are missing in this database. Click <strong>Run DB Migrations</strong> to apply them now.
            </div>
            <form method="POST" action="<?= url('admin/migrate') ?>" class="m-0">
                <?= csrf_field() ?>
                <button type="submit" class="btn btn-sm btn-warning fw-semibold">
                    <i class="bi bi-database-up me-1"></i> Apply Migrations Now
                </button>
            </form>
        </div>
    <?php endif; ?>

    <!-- Health Metrics Grid -->
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="gf-card p-3 h-100">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="text-muted small fw-semibold">PHP Environment</span>
                    <div class="gf-metric-icon blue" style="width: 36px; height: 36px; font-size: 16px;">
                        <i class="bi bi-cpu"></i>
                    </div>
                </div>
                <div class="h4 fw-bold mb-1 text-dark">v<?= e($phpVersion) ?></div>
                <div class="small text-muted">Memory Limit: <?= e($memoryLimit) ?></div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="gf-card p-3 h-100">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="text-muted small fw-semibold">Database Engine</span>
                    <div class="gf-metric-icon purple" style="width: 36px; height: 36px; font-size: 16px;">
                        <i class="bi bi-database"></i>
                    </div>
                </div>
                <div class="h4 fw-bold mb-1 text-dark">MySQL Active</div>
                <div class="small text-muted text-truncate" title="<?= e($dbVersion) ?>"><?= e(explode('-', $dbVersion)[0] ?? $dbVersion) ?></div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="gf-card p-3 h-100">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="text-muted small fw-semibold">Active Gym Installation</span>
                    <div class="gf-metric-icon green" style="width: 36px; height: 36px; font-size: 16px;">
                        <i class="bi bi-building"></i>
                    </div>
                </div>
                <div class="h5 fw-bold mb-1 text-dark text-truncate"><?= e($activeGym['name'] ?? company_info('gym_name', 'Gym')) ?></div>
                <div class="small text-muted"><?= e((string) $membersCount) ?> members &bull; <?= e((string) ($branchesCount ?? 1)) ?> branch(es)</div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="gf-card p-3 h-100">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="text-muted small fw-semibold">Log Storage</span>
                    <div class="gf-metric-icon amber" style="width: 36px; height: 36px; font-size: 16px;">
                        <i class="bi bi-journal-text"></i>
                    </div>
                </div>
                <div class="h4 fw-bold mb-1 text-dark"><?= e($totalLogSize) ?></div>
                <div class="small text-muted">Disk Free: <?= e($diskFree ?? 'N/A') ?> &bull; <?= count($logFiles) ?> daily logs</div>
            </div>
        </div>
    </div>

    <!-- Single-Gym Installation & Plan Control -->
    <div class="gf-card mb-4">
        <div class="p-3 d-flex flex-wrap align-items-center justify-content-between gap-2" style="background: rgba(0, 0, 0, 0.02);">
            <div>
                <h5 class="fw-bold mb-0 text-dark">Single-Gym Package &amp; Support Control</h5>
                <p class="small text-muted mb-0">Switch this installation between <strong>Basic Plan</strong> and <strong>Advance Plan</strong>, or enter audited Support Mode.</p>
            </div>
            <span class="badge bg-light text-dark border">
                <i class="bi bi-sliders text-primary me-1"></i> Config: <code>config/companyInfoDetails.php</code>
            </span>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light text-muted small text-uppercase">
                    <tr>
                        <th style="padding-left: 20px;">Gym ID</th>
                        <th>Name</th>
                        <th>Plan Tier</th>
                        <th>Branches / QR</th>
                        <th>Status</th>
                        <th class="text-end" style="padding-right: 20px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($gyms)): ?>
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">No gyms found in database.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($gyms as $g): ?>
                            <?php
                            $gTier = ($g['plan_tier'] ?? 'basic') === 'advance' ? 'advance' : 'basic';
                            $gMaxB = (int) ($g['max_branches'] ?? ($gTier === 'advance' ? 2 : 1));
                            $gQr = $gTier === 'advance' || !empty($g['qr_attendance_enabled']);
                            $gBm = $gTier === 'advance' || !empty($g['branch_manager_enabled']);
                            ?>
                            <tr>
                                <td style="padding-left: 20px;" class="fw-semibold">#<?= e((string)$g['id']) ?></td>
                                <td>
                                    <div class="fw-bold text-dark"><?= e($g['name']) ?></div>
                                    <div class="small text-muted"><code><?= e($g['slug']) ?></code> &bull; <?= e($g['email'] ?? 'No email') ?></div>
                                </td>
                                <td>
                                    <?php if ($gTier === 'advance'): ?>
                                        <span class="badge rounded-pill" style="background: rgba(124, 58, 237, 0.14); color: #6d28d9; border: 1px solid rgba(124, 58, 237, 0.25); padding: 5px 10px;">
                                            <i class="bi bi-stars me-1"></i> Advance Plan
                                        </span>
                                    <?php else: ?>
                                        <span class="badge rounded-pill bg-primary-subtle text-primary border border-primary-subtle" style="padding: 5px 10px;">
                                            <i class="bi bi-box me-1"></i> Basic Plan
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td class="small">
                                    <div class="fw-semibold text-dark">Max <?= $gMaxB ?> Branch<?= $gMaxB > 1 ? 'es' : '' ?></div>
                                    <div class="text-muted">
                                        QR: <span class="<?= $gQr ? 'text-success fw-semibold' : 'text-secondary' ?>"><?= $gQr ? 'On' : 'Off' ?></span>
                                        &bull;
                                        BM: <span class="<?= $gBm ? 'text-success fw-semibold' : 'text-secondary' ?>"><?= $gBm ? 'On' : 'Off' ?></span>
                                    </div>
                                </td>
                                <td>
                                    <?php if (($g['status'] ?? 'active') === 'active'): ?>
                                        <span class="gf-badge active"><i class="bi bi-check-circle-fill"></i> Active</span>
                                    <?php else: ?>
                                        <span class="gf-badge expired"><?= e(ucfirst($g['status'] ?? 'inactive')) ?></span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end" style="padding-right: 20px;">
                                    <div class="d-inline-flex gap-2">
                                        <button type="button" class="gf-btn gf-btn-outline btn-sm py-1 px-3" data-bs-toggle="modal" data-bs-target="#planModal<?= e((string)$g['id']) ?>">
                                            <i class="bi bi-sliders text-primary me-1"></i> Plan
                                        </button>
                                        <button type="button" class="gf-btn gf-btn-outline btn-sm py-1 px-3" data-bs-toggle="modal" data-bs-target="#supportModal<?= e((string)$g['id']) ?>">
                                            <i class="bi bi-box-arrow-in-right text-primary me-1"></i> Enter Support
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- All System Users & Permissions -->
    <div class="gf-card mb-4">
        <div class="p-3 d-flex flex-wrap align-items-center justify-content-between gap-2" style="background: rgba(0, 0, 0, 0.02);">
            <div>
                <h5 class="fw-bold mb-0 text-dark">All Users &amp; Role Access</h5>
                <p class="small text-muted mb-0">Complete directory of SupremeLeader, Owner, Trainers, and Members.</p>
            </div>
            <span class="badge bg-light text-dark border"><?= count($allUsers ?? []) ?> Users</span>
        </div>
        <div class="table-responsive" style="max-height: 320px; overflow-y: auto;">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light text-muted small text-uppercase">
                    <tr>
                        <th style="padding-left: 20px;">User</th>
                        <th>Role</th>
                        <th>Branch</th>
                        <th>Member Add</th>
                        <th>Status</th>
                        <th style="padding-right: 20px;">Last Login</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach (($allUsers ?? []) as $u): ?>
                        <?php $uRole = !empty($u['is_supreme_leader']) ? 'supreme_leader' : ($u['role'] ?? 'user'); ?>
                        <tr>
                            <td style="padding-left: 20px;">
                                <div class="fw-bold text-dark"><?= e($u['name']) ?></div>
                                <div class="small text-muted"><?= e($u['email']) ?></div>
                            </td>
                            <td><span class="badge bg-primary-subtle text-primary border border-primary-subtle text-capitalize"><?= e(str_replace('_', ' ', $uRole)) ?></span></td>
                            <td class="small text-muted"><?= e($u['branch_name'] ?? '-') ?></td>
                            <td>
                                <?php if ($uRole === 'trainer'): ?>
                                    <span class="badge <?= !empty($u['can_register_members']) ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-light text-muted border' ?>">
                                        <?= !empty($u['can_register_members']) ? 'Enabled' : 'View Only' ?>
                                    </span>
                                <?php else: ?>
                                    <span class="text-muted small">-</span>
                                <?php endif; ?>
                            </td>
                            <td><span class="badge <?= ($u['status'] ?? '') === 'active' ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' ?>"><?= e(ucfirst($u['status'] ?? 'active')) ?></span></td>
                            <td class="small text-muted" style="padding-right: 20px;"><?= e($u['last_login_at'] ?? 'Never') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- User Login & Logout Activity (JSON File Log) -->
    <div class="gf-card mb-4">
        <div class="p-3 d-flex flex-wrap align-items-center justify-content-between gap-2" style="background: rgba(0, 0, 0, 0.02);">
            <div>
                <h5 class="fw-bold mb-0 text-dark">User Login &amp; Logout Activity (JSON Log)</h5>
                <p class="small text-muted mb-0">Stored in <code>storage/logs/user-activity-<?= date('Y-m') ?>.json</code></p>
            </div>
            <span class="badge bg-light text-dark border"><?= count($activityLogs ?? []) ?> Sessions</span>
        </div>
        <div class="table-responsive" style="max-height: 280px; overflow-y: auto;">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light text-muted small text-uppercase">
                    <tr>
                        <th style="padding-left: 20px;">User</th>
                        <th>Role</th>
                        <th>Login Time</th>
                        <th>Logout Time</th>
                        <th>Duration</th>
                        <th style="padding-right: 20px;">IP</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($activityLogs)): ?>
                        <tr><td colspan="6" class="text-center py-3 text-muted small">No login/logout sessions recorded yet.</td></tr>
                    <?php else: ?>
                        <?php foreach ($activityLogs as $act): ?>
                            <tr>
                                <td style="padding-left: 20px;">
                                    <div class="fw-semibold text-dark small"><?= e($act['name'] ?? '') ?></div>
                                    <div class="text-muted" style="font-size: 11px;"><?= e($act['email'] ?? '') ?></div>
                                </td>
                                <td><span class="badge bg-light text-dark border text-capitalize"><?= e(str_replace('_', ' ', (string) ($act['role'] ?? ''))) ?></span></td>
                                <td class="small tabular-nums"><?= e($act['login_at'] ?? '-') ?></td>
                                <td class="small tabular-nums"><?= !empty($act['logout_at']) ? e($act['logout_at']) : '<span class="badge bg-success-subtle text-success">Active</span>' ?></td>
                                <td class="small tabular-nums"><?= isset($act['duration_seconds']) && $act['duration_seconds'] !== null ? ((int) $act['duration_seconds']) . 's' : '-' ?></td>
                                <td class="small text-muted font-monospace" style="padding-right: 20px;"><?= e($act['ip_address'] ?? '-') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Monthly Backups -->
    <div class="gf-card mb-4">
        <div class="p-3 d-flex flex-wrap align-items-center justify-content-between gap-2" style="background: rgba(0, 0, 0, 0.02);">
            <div>
                <h5 class="fw-bold mb-0 text-dark">Monthly Database Backups</h5>
                <p class="small text-muted mb-0">Stored in <code><?= e(company_info('monthly_backup_dir', 'storage/backups/monthly')) ?></code> &amp; emailed to Owner dynamically.</p>
            </div>
            <span class="badge bg-light text-dark border"><?= count($monthlyBackups ?? []) ?> Archive(s)</span>
        </div>
        <div class="p-3">
            <?php if (empty($monthlyBackups)): ?>
                <div class="text-muted small">No monthly backup archive created yet. Click <strong>Monthly Backup &amp; Email Owner</strong> above to generate one now.</div>
            <?php else: ?>
                <div class="d-flex flex-wrap gap-2">
                    <?php foreach ($monthlyBackups as $mb): ?>
                        <div class="px-3 py-2 rounded-3 small" style="background: #f8fafc; border: var(--gf-border);">
                            <i class="bi bi-file-earmark-zip text-success me-1"></i>
                            <strong><?= e($mb['filename']) ?></strong>
                            <span class="text-muted ms-1">(<?= e((string) $mb['size_kb']) ?> KB &bull; <?= e($mb['modified_at']) ?>)</span>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Recent Security Audit Trail Preview -->
    <div class="gf-card">
        <div class="p-3 d-flex align-items-center justify-content-between" style="background: rgba(0, 0, 0, 0.02);">
            <div>
                <h5 class="fw-bold mb-0 text-dark">Security Events & Audit Stream</h5>
                <p class="small text-muted mb-0">Live security logging stream for today (<?= date('Y-m-d') ?>)</p>
            </div>
            <a href="<?= url('admin/logs?file=security-' . date('Y-m-d') . '.log') ?>" class="gf-btn gf-btn-outline btn-sm">
                <i class="bi bi-shield-check me-1"></i> Full Security Logs
            </a>
        </div>
        <div class="p-3">
            <?php if (empty($recentSecLogs)): ?>
                <div class="text-center py-4 text-muted">
                    <i class="bi bi-shield-check text-success display-6 d-block mb-2"></i>
                    No security alerts or violations recorded today. System is operating normally.
                </div>
            <?php else: ?>
                <div style="background: #0f172a; color: #e2e8f0; border: var(--gf-border); border-radius: var(--gf-radius-md); padding: 16px; font-family: monospace; font-size: 13px; max-height: 360px; overflow-y: auto;">
                    <?php foreach ($recentSecLogs as $log): ?>
                        <?php
                        $line = is_string($log) ? $log : (string) ($log['message'] ?? json_encode($log));
                        ?>
                        <div class="mb-2 pb-1" style="color: #e2e8f0;">
                            <?= e($line) ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- All Main Database Tables Overview (Click to inspect rows) -->
    <?php if (!empty($dbTables)): ?>
    <div class="gf-card p-4 mb-4">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
            <div>
                <h5 class="fw-bold mb-0 text-dark"><i class="bi bi-database-check text-primary me-1"></i> Main Database Tables (<?= count($dbTables) ?>)</h5>
                <p class="small text-muted mb-0">Click any table to inspect live rows, verify test data, and audit records.</p>
            </div>
            <a href="<?= url('admin/database') ?>" class="btn btn-sm gf-btn-primary">
                <i class="bi bi-table me-1"></i> Open Full DB Inspector
            </a>
        </div>
        <div class="row g-2">
            <?php foreach ($dbTables as $tbl): ?>
                <div class="col-6 col-md-4 col-lg-3 col-xl-2">
                    <a href="<?= url('admin/database?table=' . urlencode((string) $tbl['table_name'])) ?>"
                       class="d-flex align-items-center justify-content-between p-2 rounded-3 text-decoration-none bg-light text-dark h-100"
                       style="border: 1px solid rgba(0,0,0,0.07); font-size: 12px;">
                        <span class="text-truncate fw-semibold me-1" title="<?= e($tbl['table_name']) ?>">
                            <i class="bi bi-table text-primary me-1"></i><?= e($tbl['table_name']) ?>
                        </span>
                        <span class="badge bg-white text-dark border rounded-pill tabular-nums"><?= (int) $tbl['approx_rows'] ?></span>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>
</div>

<?php if (!empty($gyms)): ?>
    <?php foreach ($gyms as $g): ?>
        <?php
        $gTier = ($g['plan_tier'] ?? 'basic') === 'advance' ? 'advance' : 'basic';
        $gMaxB = max(2, (int) ($g['max_branches'] ?? 5));
        ?>
        <!-- Plan Control Modal (This or That: Basic vs Advance) -->
        <div class="modal fade" id="planModal<?= e((string)$g['id']) ?>" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content" style="border: var(--gf-border); border-radius: var(--gf-radius-lg); box-shadow: var(--gf-shadow-hover);">
                    <form method="POST" action="<?= url('admin/gyms/' . $g['id'] . '/plan') ?>">
                        <?= csrf_field() ?>
                        <div class="modal-header border-0 pb-0">
                            <h5 class="modal-title fw-bold">
                                <i class="bi bi-sliders text-primary me-1"></i> Select Plan — <?= e($g['name']) ?>
                            </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body p-4">
                            <p class="small text-muted mb-3">Choose either <strong>Basic Plan</strong> or <strong>Advance Plan</strong>. Switching plans immediately updates all features, navigation, and permissions for this gym.</p>
                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label class="d-block h-100 p-3 rounded-3" style="cursor: pointer; border: 2px solid <?= $gTier === 'basic' ? '#dc2626' : '#e2e8f0' ?>; background: <?= $gTier === 'basic' ? '#fef2f2' : '#ffffff' ?>;" onclick="this.closest('.row').querySelectorAll('label').forEach(l=>{l.style.borderColor='#e2e8f0';l.style.background='#ffffff';}); this.style.borderColor='#dc2626'; this.style.background='#fef2f2'; document.getElementById('maxBrWrap<?= (int)$g['id'] ?>').style.display='none';">
                                        <div class="d-flex align-items-center justify-content-between mb-2">
                                            <span class="fw-bold text-dark"><i class="bi bi-box me-1 text-danger"></i> Basic Plan</span>
                                            <input type="radio" name="plan_tier" value="basic" class="form-check-input" <?= $gTier === 'basic' ? 'checked' : '' ?>>
                                        </div>
                                        <div class="small fw-semibold text-danger mb-2">₹15,000 one-time &bull; Single Gym</div>
                                        <ul class="small text-muted ps-3 mb-0">
                                            <li>1 gym location only</li>
                                            <li>Manual Check-In &amp; Check-Out</li>
                                            <li>Members, Plans, Payments, Renewals</li>
                                            <li>Basic Dashboard &amp; CSV Reports</li>
                                        </ul>
                                    </label>
                                </div>
                                <div class="col-md-6">
                                    <label class="d-block h-100 p-3 rounded-3" style="cursor: pointer; border: 2px solid <?= $gTier === 'advance' ? '#7c3aed' : '#e2e8f0' ?>; background: <?= $gTier === 'advance' ? '#f5f3ff' : '#ffffff' ?>;" onclick="this.closest('.row').querySelectorAll('label').forEach(l=>{l.style.borderColor='#e2e8f0';l.style.background='#ffffff';}); this.style.borderColor='#7c3aed'; this.style.background='#f5f3ff'; document.getElementById('maxBrWrap<?= (int)$g['id'] ?>').style.display='block';">
                                        <div class="d-flex align-items-center justify-content-between mb-2">
                                            <span class="fw-bold text-dark"><i class="bi bi-stars me-1 text-primary"></i> Advance Plan</span>
                                            <input type="radio" name="plan_tier" value="advance" class="form-check-input" <?= $gTier === 'advance' ? 'checked' : '' ?>>
                                        </div>
                                        <div class="small fw-semibold text-primary mb-2">₹30,000 one-time &bull; Multi-Branch</div>
                                        <ul class="small text-muted ps-3 mb-0">
                                            <li>Multi-Branch &amp; Central Branch Filter</li>
                                            <li>QR Check-In/Out + Manual Fallback</li>
                                            <li>Trainer Management &amp; Branch Manager</li>
                                            <li>Expanded Finance &amp; Branch Reports</li>
                                        </ul>
                                    </label>
                                </div>
                            </div>

                            <div id="maxBrWrap<?= (int)$g['id'] ?>" style="display: <?= $gTier === 'advance' ? 'block' : 'none' ?>;">
                                <label class="form-label fw-semibold small text-muted">Allowed Branches (Advance Plan)</label>
                                <input type="number" name="max_branches" class="form-control" min="2" max="50" value="<?= $gMaxB ?>" style="border: var(--gf-border); border-radius: var(--gf-radius-md);">
                            </div>
                        </div>
                        <div class="modal-footer border-0 pt-0">
                            <button type="button" class="gf-btn gf-btn-outline" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="gf-btn gf-btn-primary">
                                <i class="bi bi-check2-circle me-1"></i> Apply Plan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Support Mode Modal -->
        <div class="modal fade" id="supportModal<?= e((string)$g['id']) ?>" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content" style="border: var(--gf-border); border-radius: var(--gf-radius-lg); box-shadow: var(--gf-shadow-hover);">
                    <form method="POST" action="<?= url('admin/support/' . $g['id']) ?>">
                        <?= csrf_field() ?>
                        <div class="modal-header border-0 pb-0">
                            <h5 class="modal-title fw-bold">
                                <i class="bi bi-shield-shaded text-primary me-1"></i> Support Access Confirmation
                            </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body p-4">
                            <div class="alert alert-info border d-flex gap-2 mb-3" style="border-radius: var(--gf-radius-md);">
                                <i class="bi bi-info-circle-fill flex-shrink-0 mt-1"></i>
                                <div class="small">
                                    You are accessing <strong><?= e($g['name']) ?></strong> (ID: <?= e((string)$g['id']) ?>) as SupremeLeader. Your identity will be preserved, and this session will be logged.
                                </div>
                            </div>
                            <div class="mb-0">
                                <label class="form-label fw-semibold small text-muted">Mandatory Support Reason <span class="text-danger">*</span></label>
                                <textarea name="reason" class="form-control" rows="3" placeholder="e.g., Inspecting plan configuration..." required minlength="6" style="border: var(--gf-border); border-radius: var(--gf-radius-md);"></textarea>
                            </div>
                        </div>
                        <div class="modal-footer border-0 pt-0">
                            <button type="button" class="gf-btn gf-btn-outline" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="gf-btn gf-btn-primary">
                                <i class="bi bi-box-arrow-in-right me-1"></i> Confirm &amp; Enter Support
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
<?php endif; ?>
