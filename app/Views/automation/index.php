<?php
$settings = $settings ?? [];
$stats = $stats ?? ['email_count' => 0, 'whatsapp_count' => 0, 'upcoming_targets' => 0];
$emailOn = ($settings['auto_email_enabled'] ?? '1') !== '0';
$waOn = ($settings['auto_whatsapp_enabled'] ?? '1') !== '0';
?>
<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <div class="d-flex align-items-center gap-2">
            <h2 class="fw-bold mb-0">Email &amp; WhatsApp Automation</h2>
            <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill">ADVANCE ONLY</span>
        </div>
        <p class="text-muted small mb-0">Automate membership expiry and overdue reminders via Email and WhatsApp.</p>
    </div>
    <form method="POST" action="<?= url('automation/run') ?>" class="m-0">
        <?= csrf_field() ?>
        <button type="submit" class="btn gf-btn-primary">
            <i class="bi bi-lightning-charge-fill me-1"></i> Run Automation Now
        </button>
    </form>
</div>

<!-- 4 Automation KPI Cards -->
<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="gf-card p-3 d-flex align-items-center gap-3">
            <div class="gf-metric-icon blue" style="width: 42px; height: 42px; font-size: 18px;"><i class="bi bi-envelope-check"></i></div>
            <div><div class="text-muted small fw-semibold">Email Reminders</div><div class="h4 fw-bold mb-0 tabular-nums"><?= (int) $stats['email_count'] ?></div></div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="gf-card p-3 d-flex align-items-center gap-3">
            <div class="gf-metric-icon green" style="width: 42px; height: 42px; font-size: 18px;"><i class="bi bi-whatsapp"></i></div>
            <div><div class="text-muted small fw-semibold">WhatsApp Queued</div><div class="h4 fw-bold mb-0 tabular-nums"><?= (int) $stats['whatsapp_count'] ?></div></div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="gf-card p-3 d-flex align-items-center gap-3">
            <div class="gf-metric-icon amber" style="width: 42px; height: 42px; font-size: 18px;"><i class="bi bi-people"></i></div>
            <div><div class="text-muted small fw-semibold">Expiring (15d)</div><div class="h4 fw-bold mb-0 tabular-nums"><?= (int) $stats['upcoming_targets'] ?></div></div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="gf-card p-3 d-flex align-items-center gap-3">
            <div class="gf-metric-icon purple" style="width: 42px; height: 42px; font-size: 18px;"><i class="bi bi-toggle-on"></i></div>
            <div>
                <div class="text-muted small fw-semibold">Status</div>
                <div class="h5 fw-bold mb-0 <?= ($emailOn || $waOn) ? 'text-success' : 'text-muted' ?>">
                    <?= ($emailOn || $waOn) ? 'Active' : 'Paused' ?>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Left: Channel Toggles & Template -->
    <div class="col-lg-5">
        <div class="gf-card p-4">
            <h5 class="fw-bold mb-3"><i class="bi bi-sliders text-primary me-1"></i> Channel Controls</h5>
            <form method="POST" action="<?= url('automation/settings') ?>">
                <?= csrf_field() ?>

                <div class="p-3 rounded-3 mb-3" style="background: #f8fafc; border: var(--gf-border);">
                    <div class="form-check form-switch mb-1">
                        <input class="form-check-input" type="checkbox" role="switch" id="autoEmailToggle" name="auto_email_enabled" value="1" <?= $emailOn ? 'checked' : '' ?>>
                        <label class="form-check-label fw-bold text-dark" for="autoEmailToggle">
                            <i class="bi bi-envelope text-primary me-1"></i> Enable Email Automation
                        </label>
                    </div>
                    <div class="small text-muted">Sends automated expiry &amp; overdue reminder emails at 15, 10, 5, 2, 1, 0 days and overdue.</div>
                </div>

                <div class="p-3 rounded-3 mb-3" style="background: #f8fafc; border: var(--gf-border);">
                    <div class="form-check form-switch mb-1">
                        <input class="form-check-input" type="checkbox" role="switch" id="autoWaToggle" name="auto_whatsapp_enabled" value="1" <?= $waOn ? 'checked' : '' ?>>
                        <label class="form-check-label fw-bold text-dark" for="autoWaToggle">
                            <i class="bi bi-whatsapp text-success me-1"></i> Enable WhatsApp Automation
                        </label>
                    </div>
                    <div class="small text-muted">Generates &amp; queues personalized WhatsApp reminders for expiring and overdue members.</div>
                </div>

                <div class="mb-3">
                    <label class="form-label">WhatsApp Message Template</label>
                    <textarea name="whatsapp_reminder_template" class="form-control" rows="3"><?= e($settings['whatsapp_reminder_template'] ?? '') ?></textarea>
                    <div class="form-text small">Placeholders: <code>{name}</code>, <code>{gym_name}</code>, <code>{expiry_date}</code></div>
                </div>

                <button type="submit" class="btn gf-btn-primary w-100">
                    <i class="bi bi-check2-circle me-1"></i> Save Automation Settings
                </button>
            </form>
        </div>
    </div>

    <!-- Right: Recent Reminder Logs -->
    <div class="col-lg-7">
        <div class="gf-card p-0 overflow-hidden">
            <div class="p-3 d-flex align-items-center justify-content-between" style="background: rgba(0,0,0,0.02);">
                <h5 class="fw-bold mb-0">Recent Automation Logs</h5>
                <span class="badge bg-light text-dark border"><?= count($logs) ?> Entries</span>
            </div>
            <?php if (empty($logs)): ?>
                <div class="text-center py-5 text-muted">
                    <i class="bi bi-bell fs-1 d-block mb-2"></i>
                    <p class="small mb-0">No reminders sent yet. Click <strong>Run Automation Now</strong> to process due milestones.</p>
                </div>
            <?php else: ?>
                <div class="table-responsive" style="max-height: 440px; overflow-y: auto;">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light small">
                            <tr>
                                <th class="ps-3">Member</th>
                                <th>Channel</th>
                                <th>Milestone</th>
                                <th>Status</th>
                                <th class="pe-3">Sent At</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($logs as $lg): ?>
                                <tr>
                                    <td class="ps-3">
                                        <div class="fw-semibold small text-dark"><?= e($lg['first_name'] . ' ' . ($lg['last_name'] ?? '')) ?></div>
                                        <div class="text-muted" style="font-size: 11px;"><?= e($lg['recipient']) ?></div>
                                    </td>
                                    <td>
                                        <?php if ($lg['channel'] === 'whatsapp'): ?>
                                            <span class="badge bg-success-subtle text-success border border-success-subtle"><i class="bi bi-whatsapp me-1"></i>WhatsApp</span>
                                        <?php else: ?>
                                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle"><i class="bi bi-envelope me-1"></i>Email</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="small">
                                        <?= $lg['milestone_days'] === null ? 'Manual' : ((int) $lg['milestone_days'] < 0 ? abs((int) $lg['milestone_days']) . 'd overdue' : $lg['milestone_days'] . 'd left') ?>
                                    </td>
                                    <td>
                                        <span class="badge <?= $lg['status'] === 'failed' ? 'bg-danger-subtle text-danger' : 'bg-success-subtle text-success' ?> border">
                                            <?= e(ucfirst($lg['status'])) ?>
                                        </span>
                                    </td>
                                    <td class="pe-3 small text-muted tabular-nums"><?= e(date('d M, h:i A', strtotime($lg['sent_at']))) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
