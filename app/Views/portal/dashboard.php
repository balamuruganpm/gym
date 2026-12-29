<?php
/**
 * GymFlow - Member Self-Service Portal
 * Split-section views: each sidebar menu item opens its dedicated feature cleanly.
 * Strictly uniform all-around borders, soft shadows, both Online & Offline Pay options.
 */
$section = $activeSection ?? 'home';
$gymUpiId = trim((string) ($gym['upi_id'] ?? ''));
$rzpEnabled = !empty($razorpay['enabled']);
?>
<div>
    <!-- Top Action Bar -->
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
        <div>
            <h2 class="fw-bold mb-1">
                <?php if ($section === 'membership'): ?>
                    Pass &amp; Benefits
                <?php elseif ($section === 'payments'): ?>
                    Receipts &amp; Dues
                <?php elseif ($section === 'schedule'): ?>
                    Training Sessions
                <?php elseif ($section === 'payment-request'): ?>
                    Online &amp; Offline Payments
                <?php else: ?>
                    Welcome, <?= htmlspecialchars($member ? ($member['first_name'] . ' ' . $member['last_name']) : ($user['name'] ?? 'Member')) ?>
                <?php endif; ?>
            </h2>
            <p class="text-muted small mb-0">
                <?= htmlspecialchars($gym['name'] ?? 'GymFlow') ?>
                <?php if ($member): ?>
                    &bull; Member ID: <span class="font-monospace fw-semibold text-dark"><?= htmlspecialchars($member['member_number']) ?></span>
                <?php endif; ?>
            </p>
        </div>
        <div class="d-flex flex-wrap align-items-center gap-2">
            <?php if ($member): ?>
                <button type="button" class="btn gf-btn-outline" data-bs-toggle="modal" data-bs-target="#editProfileModal">
                    <i class="bi bi-person-gear"></i>
                    <span>Edit Profile</span>
                </button>
                <?php if ($rzpEnabled): ?>
                    <button type="button" id="rzpPortalPayBtn"
                            data-membership-id="<?= (int) ($activeMembership['id'] ?? 0) ?>"
                            data-due="<?= number_format((float) ($outstandingBalance ?? 0), 2, '.', '') ?>"
                            class="btn btn-success">
                        <i class="bi bi-lightning-charge-fill"></i>
                        <span>Pay Online</span>
                    </button>
                <?php else: ?>
                    <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#onlinePayInfoModal">
                        <i class="bi bi-lightning-charge-fill"></i>
                        <span>Pay Online</span>
                    </button>
                <?php endif; ?>
                <button type="button" class="btn gf-btn-primary" data-bs-toggle="modal" data-bs-target="#submitPaymentModal">
                    <i class="bi bi-wallet2"></i>
                    <span>Pay Offline (Cash / UPI)</span>
                </button>
            <?php endif; ?>
        </div>
    </div>

    <?php if (!$member): ?>
        <div class="gf-card p-5 text-center mb-4">
            <div class="bg-warning-subtle text-warning rounded-circle d-inline-flex align-items-center justify-content-center mx-auto mb-3" style="width: 56px; height: 56px; font-size: 24px;">
                <i class="bi bi-person-exclamation"></i>
            </div>
            <h4 class="fw-bold mb-2">Member Profile Pending Linking</h4>
            <p class="text-muted mx-auto mb-0" style="max-width: 520px;">
                Your portal account is active, but it has not been linked to an enrolled member profile at <strong><?= htmlspecialchars($gym['name'] ?? 'GymFlow') ?></strong>.
                Please contact gym management with your email (<code><?= htmlspecialchars($user['email'] ?? '') ?></code>).
            </p>
        </div>
    <?php else: ?>
        <?php
        $currSym = $gym['currency_symbol'] ?? '₹';
        $expiryText = '-';
        $expirySub = 'No active expiry date';
        if ($activeMembership && !empty($activeMembership['expiry_date'])) {
            $expiryTime = strtotime($activeMembership['expiry_date']);
            $daysLeft = (int) ceil(($expiryTime - time()) / 86400);
            $expiryText = date('M d, Y', $expiryTime);
            $expirySub = $daysLeft > 0 ? "{$daysLeft} days remaining" : 'Pass Expired';
        }
        $mAtt = $myAttendance ?? null;
        $mCheckedIn = $mAtt !== null;
        $mCheckedOut = $mAtt && (($mAtt['status'] ?? '') === 'checked_out' || !empty($mAtt['check_out_time']));
        ?>

        <?php if ($section === 'home'): ?>
            <!-- KPI Metric Summary Cards -->
            <div class="row g-3 mb-4">
                <div class="col-12 col-sm-6 col-xl-3">
                    <?= render_component('metric_card', [
                        'title' => 'Current Plan',
                        'value' => $activeMembership['plan_name_snapshot'] ?? 'No Plan',
                        'subtext' => $activeMembership ? ('Agreed: ' . $currSym . number_format((float) $activeMembership['agreed_price'], 2)) : 'Enrolled membership required',
                        'icon' => 'bi-card-checklist',
                        'tone' => ($activeMembership && $activeMembership['status'] === 'active') ? 'success' : 'primary',
                    ]) ?>
                </div>
                <div class="col-12 col-sm-6 col-xl-3">
                    <?= render_component('metric_card', [
                        'title' => 'Pass Expiry',
                        'value' => $expiryText,
                        'subtext' => $expirySub,
                        'icon' => 'bi-calendar-check',
                        'tone' => 'primary',
                    ]) ?>
                </div>
                <div class="col-12 col-sm-6 col-xl-3">
                    <?= render_component('metric_card', [
                        'title' => 'Outstanding Dues',
                        'value' => $currSym . number_format($outstandingBalance, 2),
                        'subtext' => $outstandingBalance > 0 ? 'Pending balance' : 'All fees settled in full',
                        'icon' => 'bi-hourglass-split',
                        'tone' => $outstandingBalance > 0 ? 'danger' : 'success',
                    ]) ?>
                </div>
                <div class="col-12 col-sm-6 col-xl-3">
                    <?= render_component('metric_card', [
                        'title' => 'Total Paid',
                        'value' => $currSym . number_format($totalPaid, 2),
                        'subtext' => 'Verified transactions',
                        'icon' => 'bi-receipt',
                        'tone' => 'success',
                    ]) ?>
                </div>
            </div>

            <!-- Big Self Check-In / Check-Out Card -->
            <div class="gf-card p-4 mb-4">
                <div class="row g-3 align-items-center">
                    <div class="col-lg-4">
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <h5 class="fw-bold mb-0"><i class="bi bi-calendar-check text-primary me-1"></i> Today's Attendance</h5>
                            <?php if ($mCheckedOut): ?>
                                <span class="badge bg-secondary-subtle text-dark border">Checked Out</span>
                            <?php elseif ($mCheckedIn): ?>
                                <span class="badge bg-success-subtle text-success border border-success-subtle">In Gym</span>
                            <?php else: ?>
                                <span class="badge bg-light text-muted border">Not Checked In</span>
                            <?php endif; ?>
                        </div>
                        <p class="text-muted small mb-0">
                            <?= is_advance_plan() ? 'Scan the gym entrance QR or tap Check-In / Check-Out below.' : 'Tap Check-In when you arrive and Check-Out when you leave.' ?>
                        </p>
                    </div>
                    <div class="col-lg-4">
                        <div class="d-flex gap-3">
                            <div class="p-3 rounded-3 flex-grow-1" style="background: #f8fafc; border: var(--gf-border);">
                                <div class="text-muted" style="font-size: 11px;">Check-In Time</div>
                                <div class="h5 fw-bold mb-0 text-dark tabular-nums"><?= $mCheckedIn ? e(date('h:i A', strtotime($mAtt['check_in_time']))) : '--:--' ?></div>
                            </div>
                            <div class="p-3 rounded-3 flex-grow-1" style="background: #f8fafc; border: var(--gf-border);">
                                <div class="text-muted" style="font-size: 11px;">Check-Out Time</div>
                                <div class="h5 fw-bold mb-0 text-dark tabular-nums"><?= ($mCheckedOut && !empty($mAtt['check_out_time'])) ? e(date('h:i A', strtotime($mAtt['check_out_time']))) : '--:--' ?></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 d-flex gap-2">
                        <form method="POST" action="<?= url('portal/self-check-in') ?>" class="flex-grow-1 m-0">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn btn-success w-100 fw-bold" style="min-height: 52px; font-size: 16px;" <?= $mCheckedIn ? 'disabled' : '' ?>>
                                <i class="bi bi-box-arrow-in-right me-1"></i> Check-In
                            </button>
                        </form>
                        <form method="POST" action="<?= url('portal/self-check-out') ?>" class="flex-grow-1 m-0">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn btn-outline-danger w-100 fw-bold" style="min-height: 52px; font-size: 16px;" <?= (!$mCheckedIn || $mCheckedOut) ? 'disabled' : '' ?>>
                                <i class="bi bi-box-arrow-right me-1"></i> Check-Out
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Quick Feature Shortcuts -->
            <div class="row g-3">
                <div class="col-sm-6 col-xl-3">
                    <a href="<?= url('portal/membership') ?>" class="gf-card p-4 d-block text-decoration-none text-dark h-100">
                        <div class="gf-metric-icon blue mb-3" style="width: 42px; height: 42px;"><i class="bi bi-card-heading"></i></div>
                        <h6 class="fw-bold mb-1">Pass &amp; Benefits</h6>
                        <p class="small text-muted mb-0">View your active plan, validity dates, and membership history.</p>
                    </a>
                </div>
                <div class="col-sm-6 col-xl-3">
                    <a href="<?= url('portal/payments') ?>" class="gf-card p-4 d-block text-decoration-none text-dark h-100">
                        <div class="gf-metric-icon green mb-3" style="width: 42px; height: 42px;"><i class="bi bi-receipt"></i></div>
                        <h6 class="fw-bold mb-1">Receipts &amp; Dues</h6>
                        <p class="small text-muted mb-0">Download official payment receipts and check dues balance.</p>
                    </a>
                </div>
                <div class="col-sm-6 col-xl-3">
                    <a href="<?= url('portal/schedule') ?>" class="gf-card p-4 d-block text-decoration-none text-dark h-100">
                        <div class="gf-metric-icon purple mb-3" style="width: 42px; height: 42px;"><i class="bi bi-calendar-event"></i></div>
                        <h6 class="fw-bold mb-1">Training Sessions</h6>
                        <p class="small text-muted mb-0">See your assigned coach, upcoming sessions, and progress.</p>
                    </a>
                </div>
                <div class="col-sm-6 col-xl-3">
                    <a href="<?= url('portal/payment-request') ?>" class="gf-card p-4 d-block text-decoration-none text-dark h-100">
                        <div class="gf-metric-icon amber mb-3" style="width: 42px; height: 42px;"><i class="bi bi-wallet2"></i></div>
                        <h6 class="fw-bold mb-1">Submit Payment</h6>
                        <p class="small text-muted mb-0">Pay online via Razorpay/UPI or submit offline cash/UPI proof.</p>
                    </a>
                </div>
            </div>

        <?php elseif ($section === 'membership'): ?>
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <?= render_component('metric_card', [
                        'title' => 'Current Plan',
                        'value' => $activeMembership['plan_name_snapshot'] ?? 'No Plan',
                        'subtext' => $activeMembership ? ('Agreed: ' . $currSym . number_format((float) $activeMembership['agreed_price'], 2)) : 'Enrolled membership required',
                        'icon' => 'bi-card-checklist',
                        'tone' => ($activeMembership && $activeMembership['status'] === 'active') ? 'success' : 'primary',
                    ]) ?>
                </div>
                <div class="col-md-6">
                    <?= render_component('metric_card', [
                        'title' => 'Pass Expiry',
                        'value' => $expiryText,
                        'subtext' => $expirySub,
                        'icon' => 'bi-calendar-check',
                        'tone' => 'primary',
                    ]) ?>
                </div>
            </div>

            <div class="gf-card p-4">
                <h5 class="fw-bold mb-1">Membership History &amp; Passes</h5>
                <p class="small text-muted mb-3">All active and past membership subscriptions linked to your account.</p>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Plan</th>
                                <th>Start Date</th>
                                <th>Expiry Date</th>
                                <th>Agreed Price</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($allMemberships)): ?>
                                <tr><td colspan="5" class="text-center py-4 text-muted small">No membership records found.</td></tr>
                            <?php else: ?>
                                <?php foreach ($allMemberships as $m): ?>
                                    <tr>
                                        <td class="fw-semibold"><?= htmlspecialchars($m['plan_name_snapshot'] ?? 'Plan') ?></td>
                                        <td class="small tabular-nums"><?= htmlspecialchars(date('M d, Y', strtotime($m['start_date']))) ?></td>
                                        <td class="small tabular-nums"><?= htmlspecialchars(date('M d, Y', strtotime($m['expiry_date']))) ?></td>
                                        <td class="fw-semibold tabular-nums"><?= htmlspecialchars($currSym) ?><?= number_format((float) $m['agreed_price'], 2) ?></td>
                                        <td><?= render_component('status_badge', ['status' => $m['status'] ?? 'active']) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        <?php elseif ($section === 'payments'): ?>
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <?= render_component('metric_card', [
                        'title' => 'Outstanding Dues',
                        'value' => $currSym . number_format($outstandingBalance, 2),
                        'subtext' => $outstandingBalance > 0 ? 'Pending balance' : 'All fees settled in full',
                        'icon' => 'bi-hourglass-split',
                        'tone' => $outstandingBalance > 0 ? 'danger' : 'success',
                    ]) ?>
                </div>
                <div class="col-md-6">
                    <?= render_component('metric_card', [
                        'title' => 'Total Paid',
                        'value' => $currSym . number_format($totalPaid, 2),
                        'subtext' => 'Verified transactions',
                        'icon' => 'bi-receipt',
                        'tone' => 'success',
                    ]) ?>
                </div>
            </div>

            <div class="gf-card p-4">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <div>
                        <h5 class="fw-bold mb-0">Official Receipts &amp; Payments</h5>
                        <span class="text-muted small">Verified payments registered by <?= htmlspecialchars($gym['name'] ?? 'GymFlow') ?></span>
                    </div>
                    <a href="<?= url('portal/payment-request') ?>" class="btn btn-sm gf-btn-primary">
                        <i class="bi bi-wallet2 me-1"></i> Make a Payment
                    </a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Receipt #</th>
                                <th>Date</th>
                                <th>Plan</th>
                                <th>Method</th>
                                <th>Amount</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($recentPayments)): ?>
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted">
                                        <i class="bi bi-receipt fs-3 d-block mb-1 text-muted"></i>
                                        <span class="small">No payment receipts on record yet.</span>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($recentPayments as $p): ?>
                                    <tr>
                                        <td class="ps-3"><code class="fw-bold text-primary"><?= htmlspecialchars($p['receipt_number']) ?></code></td>
                                        <td class="small text-muted"><?= htmlspecialchars(date('M d, Y', strtotime($p['payment_date']))) ?></td>
                                        <td class="small fw-medium"><?= htmlspecialchars($p['plan_name_snapshot'] ?? 'Membership') ?></td>
                                        <td><span class="badge bg-light text-dark border rounded-pill px-2 py-1 text-uppercase"><?= htmlspecialchars($p['payment_method']) ?></span></td>
                                        <td><strong class="text-success"><?= htmlspecialchars($currSym) ?><?= number_format((float) $p['amount'], 2) ?></strong></td>
                                        <td class="text-end pe-3">
                                            <?php if ($p['status'] === 'paid'): ?>
                                                <a href="<?= url("portal/receipts/{$p['id']}") ?>" target="_blank" class="btn btn-sm btn-outline-secondary rounded-pill px-2 py-1 text-decoration-none">
                                                    <i class="bi bi-printer me-1"></i> View Receipt
                                                </a>
                                            <?php else: ?>
                                                <span class="badge bg-secondary-subtle text-secondary border px-2 py-1 rounded-pill"><?= htmlspecialchars(ucfirst($p['status'])) ?></span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        <?php elseif ($section === 'schedule'): ?>
            <div class="row g-4">
                <div class="col-lg-5">
                    <div class="gf-card p-4 mb-4">
                        <h5 class="fw-bold mb-3">Personal Trainer</h5>
                        <?php if ($assignedTrainer): ?>
                            <div class="d-flex align-items-center gap-3">
                                <div class="bg-primary-subtle text-primary fw-bold rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 44px; height: 44px; font-size: 16px;">
                                    <?= htmlspecialchars(strtoupper(substr($assignedTrainer['trainer_name'], 0, 2))) ?>
                                </div>
                                <div class="min-w-0">
                                    <div class="fw-bold text-truncate"><?= htmlspecialchars($assignedTrainer['trainer_name']) ?></div>
                                    <div class="text-muted small"><?= htmlspecialchars($assignedTrainer['trainer_phone'] ?? 'No phone listed') ?></div>
                                    <div class="text-muted small text-truncate"><?= htmlspecialchars($assignedTrainer['trainer_email']) ?></div>
                                </div>
                            </div>
                        <?php else: ?>
                            <p class="text-muted small mb-0">No dedicated trainer assigned yet. Speak with front desk to book a coach.</p>
                        <?php endif; ?>
                    </div>

                    <div class="gf-card p-4">
                        <h5 class="fw-bold mb-3">Upcoming Training Sessions</h5>
                        <?php if (empty($upcomingSessions)): ?>
                            <?= render_component('empty_state', [
                                'icon' => 'bi-calendar-event',
                                'title' => 'No Upcoming Sessions',
                                'message' => 'Scheduled sessions with your trainer will appear here.',
                            ]) ?>
                        <?php else: ?>
                            <div class="d-flex flex-column gap-2">
                                <?php foreach ($upcomingSessions as $sess): ?>
                                    <div class="p-3 rounded-3 border bg-light d-flex align-items-center justify-content-between gap-2">
                                        <div>
                                            <div class="fw-semibold"><?= htmlspecialchars(date('D, M d, Y', strtotime($sess['session_date']))) ?></div>
                                            <div class="text-muted small">
                                                <i class="bi bi-clock me-1"></i> <?= htmlspecialchars(date('h:i A', strtotime($sess['start_time']))) ?> - <?= htmlspecialchars(date('h:i A', strtotime($sess['end_time']))) ?>
                                            </div>
                                        </div>
                                        <div class="text-end">
                                            <?= render_component('status_badge', ['status' => 'scheduled']) ?>
                                            <div class="text-muted small mt-1"><?= htmlspecialchars($sess['trainer_name'] ?? 'Trainer') ?></div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="col-lg-7">
                    <div class="gf-card p-4 h-100">
                        <h5 class="fw-bold mb-3">Trainer Feedback &amp; Progress</h5>
                        <?php if (empty($progressRecords)): ?>
                            <?= render_component('empty_state', [
                                'icon' => 'bi-graph-up',
                                'title' => 'No Progress Logged',
                                'message' => 'Your trainer workout summaries and body stats will appear here.',
                            ]) ?>
                        <?php else: ?>
                            <div class="d-flex flex-column gap-3">
                                <?php foreach ($progressRecords as $pr): ?>
                                    <div class="p-3 rounded-3 border bg-light">
                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                            <span class="fw-semibold"><?= htmlspecialchars(date('M d, Y', strtotime($pr['record_date'] ?? $pr['created_at']))) ?></span>
                                            <span class="text-muted small"><?= htmlspecialchars($pr['trainer_name']) ?></span>
                                        </div>
                                        <p class="mb-2 small text-dark"><?= nl2br(htmlspecialchars($pr['workout_summary'])) ?></p>
                                        <?php if (!empty($pr['trainer_feedback'])): ?>
                                            <div class="p-2 bg-white border rounded-2 small text-muted mb-2">
                                                <i class="bi bi-chat-quote-fill me-1 text-primary"></i> <?= htmlspecialchars($pr['trainer_feedback']) ?>
                                            </div>
                                        <?php endif; ?>
                                        <div class="d-flex flex-wrap gap-3 small text-muted">
                                            <?php if (!empty($pr['weight_kg'])): ?>
                                                <span>Weight: <strong class="tabular-nums"><?= number_format((float) $pr['weight_kg'], 1) ?> kg</strong></span>
                                            <?php endif; ?>
                                            <?php if (!empty($pr['body_fat_percentage'])): ?>
                                                <span>Body Fat: <strong class="tabular-nums"><?= number_format((float) $pr['body_fat_percentage'], 1) ?>%</strong></span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

        <?php elseif ($section === 'payment-request'): ?>
            <div class="row g-4 mb-4">
                <!-- Online Pay Card -->
                <div class="col-lg-5">
                    <div class="gf-card p-4 h-100 d-flex flex-column justify-content-between">
                        <div>
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <h5 class="fw-bold mb-0"><i class="bi bi-lightning-charge-fill text-success me-1"></i> Pay Online</h5>
                                <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill">Instant Receipt</span>
                            </div>
                            <p class="small text-muted mb-3">Pay your outstanding membership dues instantly using UPI, Credit/Debit Card, or NetBanking.</p>
                            <div class="p-3 rounded-3 bg-light border mb-3">
                                <div class="small text-muted">Current Outstanding Due</div>
                                <div class="h3 fw-bold mb-0 tabular-nums <?= $outstandingBalance > 0 ? 'text-danger' : 'text-success' ?>">
                                    <?= htmlspecialchars($currSym) ?><?= number_format($outstandingBalance, 2) ?>
                                </div>
                            </div>
                            <?php if (!$rzpEnabled): ?>
                                <div class="alert alert-info small border mb-3" style="border-radius: 12px;">
                                    <i class="bi bi-info-circle me-1"></i>
                                    <?php if ($gymUpiId !== ''): ?>
                                        Direct Razorpay checkout is not active. You can pay via Gym UPI ID: <strong class="font-monospace"><?= htmlspecialchars($gymUpiId) ?></strong> and submit the UTR number on the right.
                                    <?php else: ?>
                                        Online Razorpay gateway is not enabled in Gym Settings yet. Use the Offline Cash / UPI form to record your payment proof.
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                        <?php if ($rzpEnabled): ?>
                            <button type="button" id="rzpSectionPayBtn"
                                    onclick="document.getElementById('rzpPortalPayBtn')?.click()"
                                    class="btn btn-success w-100 fw-bold py-2">
                                <i class="bi bi-shield-check me-1"></i> Pay Now with Razorpay
                            </button>
                        <?php else: ?>
                            <button type="button" class="btn btn-success w-100 fw-bold py-2" data-bs-toggle="modal" data-bs-target="#onlinePayInfoModal">
                                <i class="bi bi-qr-code me-1"></i> View Online / UPI Pay Options
                            </button>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Offline Payment Request Form -->
                <div class="col-lg-7">
                    <div class="gf-card p-4 h-100">
                        <h5 class="fw-bold mb-1"><i class="bi bi-wallet2 text-primary me-1"></i> Submit Offline Payment Proof</h5>
                        <p class="small text-muted mb-3">Paid via UPI, cash, or bank transfer? Submit details for verification and receipt.</p>
                        <form method="POST" action="<?= url('portal/payments/request') ?>">
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token) ?>">
                            <div class="mb-3">
                                <label class="form-label fw-bold small">Membership Subscription <span class="text-danger">*</span></label>
                                <select name="membership_id" class="form-select rounded-3" required>
                                    <?php if (empty($allMemberships)): ?>
                                        <option value="">No memberships found</option>
                                    <?php else: ?>
                                        <?php foreach ($allMemberships as $m): ?>
                                            <option value="<?= (int) $m['id'] ?>">
                                                <?= htmlspecialchars($m['plan_name_snapshot']) ?> &bull; (<?= htmlspecialchars($m['start_date']) ?> to <?= htmlspecialchars($m['expiry_date']) ?>)
                                            </option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                            </div>
                            <div class="row g-2 mb-3">
                                <div class="col-6">
                                    <label class="form-label fw-bold small">Amount (<?= htmlspecialchars($currSym) ?>) <span class="text-danger">*</span></label>
                                    <input type="number" step="0.01" min="1" name="amount" class="form-control rounded-3" required placeholder="e.g. 1500" value="<?= $outstandingBalance > 0 ? htmlspecialchars((string) $outstandingBalance) : '' ?>">
                                </div>
                                <div class="col-6">
                                    <label class="form-label fw-bold small">Payment Method <span class="text-danger">*</span></label>
                                    <select name="payment_method" class="form-select rounded-3" required>
                                        <option value="upi" selected>UPI (GPay, PhonePe, Paytm)</option>
                                        <option value="cash">Cash at Desk</option>
                                        <option value="bank_transfer">Bank Transfer (NEFT/IMPS)</option>
                                        <option value="other">Other Method</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row g-2 mb-3">
                                <div class="col-6">
                                    <label class="form-label fw-bold small">Payment Date <span class="text-danger">*</span></label>
                                    <input type="date" name="payment_date" class="form-control rounded-3" required value="<?= date('Y-m-d') ?>">
                                </div>
                                <div class="col-6">
                                    <label class="form-label fw-bold small">Transaction / UTR #</label>
                                    <input type="text" name="reference_number" class="form-control rounded-3" placeholder="e.g. UPI Ref: 312384992">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold small">Notes / Remarks</label>
                                <textarea name="notes" class="form-control rounded-3" rows="2" placeholder="Optional notes for the gym owner..."></textarea>
                            </div>
                            <button type="submit" class="btn gf-btn-primary w-100">
                                <i class="bi bi-send-check me-1"></i> Submit Payment Request
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Payment Requests History -->
            <div class="gf-card p-4">
                <div class="mb-3">
                    <h5 class="fw-bold mb-0">Submitted Payment Requests</h5>
                    <span class="text-muted small">Track approval status of your offline cash, UPI, or bank transfers</span>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Req #</th>
                                <th>Amount</th>
                                <th>Method</th>
                                <th>Date</th>
                                <th>Status</th>
                                <th class="text-end">Details</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($paymentRequests)): ?>
                                <tr><td colspan="6" class="text-center py-4 text-muted small">No offline payment requests submitted yet.</td></tr>
                            <?php else: ?>
                                <?php foreach ($paymentRequests as $req): ?>
                                    <tr>
                                        <td class="font-monospace small">#<?= (int) $req['id'] ?></td>
                                        <td class="fw-semibold tabular-nums"><?= htmlspecialchars($currSym) ?><?= number_format((float) $req['amount'], 2) ?></td>
                                        <td><span class="badge bg-light text-dark border text-uppercase"><?= htmlspecialchars($req['payment_method']) ?></span></td>
                                        <td class="small text-muted tabular-nums"><?= htmlspecialchars(date('M d, Y', strtotime($req['payment_date']))) ?></td>
                                        <td><?= render_component('status_badge', ['status' => $req['status']]) ?></td>
                                        <td class="text-end small">
                                            <?php if ($req['status'] === 'approved' && !empty($req['payment_id'])): ?>
                                                <a href="<?= url("portal/receipts/{$req['payment_id']}") ?>" target="_blank" class="btn btn-sm btn-outline-success">Receipt</a>
                                            <?php elseif ($req['status'] === 'rejected' && !empty($req['rejection_reason'])): ?>
                                                <span class="text-danger"><?= htmlspecialchars($req['rejection_reason']) ?></span>
                                            <?php elseif ($req['status'] === 'pending'): ?>
                                                <span class="text-muted">Awaiting review</span>
                                            <?php else: ?>
                                                <span class="text-muted">-</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>

        <!-- Online Pay Info Modal (when Razorpay keys are not yet configured) -->
        <div class="modal fade" id="onlinePayInfoModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content rounded-4 shadow">
                    <div class="modal-header border-0 px-4 pt-4 pb-2">
                        <h5 class="modal-title fw-bold"><i class="bi bi-lightning-charge-fill text-success me-1"></i> Online Payment Options</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body px-4 py-3">
                        <p class="small text-muted mb-3">
                            <?php if ($gymUpiId !== ''): ?>
                                Pay via any UPI app (GPay, PhonePe, Paytm) to the gym UPI ID below, then submit your UTR number in Offline Payment Proof.
                            <?php else: ?>
                                Direct Razorpay online checkout can be enabled by the Gym Owner in <strong>Settings &rarr; Razorpay Online Payment Gateway</strong>.
                            <?php endif; ?>
                        </p>
                        <?php if ($gymUpiId !== ''): ?>
                            <div class="p-3 bg-light rounded-3 border text-center mb-3">
                                <div class="small text-muted mb-1">Official Gym UPI ID</div>
                                <div class="h5 fw-bold font-monospace text-primary mb-0"><?= htmlspecialchars($gymUpiId) ?></div>
                            </div>
                        <?php endif; ?>
                        <div class="p-3 bg-light rounded-3 border d-flex justify-content-between align-items-center">
                            <span class="small text-muted">Outstanding Due</span>
                            <strong class="h5 mb-0 tabular-nums"><?= htmlspecialchars($currSym) ?><?= number_format($outstandingBalance, 2) ?></strong>
                        </div>
                    </div>
                    <div class="modal-footer border-0 px-4 pb-4 pt-2">
                        <button type="button" class="btn gf-btn-outline" data-bs-dismiss="modal">Close</button>
                        <button type="button" class="btn gf-btn-primary" data-bs-dismiss="modal" data-bs-toggle="modal" data-bs-target="#submitPaymentModal">
                            Submit UPI / Cash Proof
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Submit Offline Payment Request Modal -->
        <div class="modal fade" id="submitPaymentModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content rounded-4 shadow">
                    <form method="POST" action="<?= url('portal/payments/request') ?>">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token) ?>">
                        <div class="modal-header border-0 px-4 pt-4 pb-2">
                            <h5 class="modal-title fw-bold">Submit Offline Payment</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body px-4 py-3">
                            <p class="text-muted small mb-3">
                                Paid via UPI, cash, or bank transfer? Submit the details below for gym owner verification and receipt generation.
                            </p>
                            <div class="mb-3">
                                <label class="form-label fw-bold small">Membership Subscription <span class="text-danger">*</span></label>
                                <select name="membership_id" class="form-select rounded-3" required>
                                    <?php if (empty($allMemberships)): ?>
                                        <option value="">No memberships found</option>
                                    <?php else: ?>
                                        <?php foreach ($allMemberships as $m): ?>
                                            <option value="<?= (int) $m['id'] ?>">
                                                <?= htmlspecialchars($m['plan_name_snapshot']) ?> &bull; (<?= htmlspecialchars($m['start_date']) ?> to <?= htmlspecialchars($m['expiry_date']) ?>)
                                            </option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                            </div>
                            <div class="row g-2 mb-3">
                                <div class="col-6">
                                    <label class="form-label fw-bold small">Amount (<?= htmlspecialchars($currSym) ?>) <span class="text-danger">*</span></label>
                                    <input type="number" step="0.01" min="1" name="amount" class="form-control rounded-3" required
                                           placeholder="e.g. 1500" value="<?= $outstandingBalance > 0 ? htmlspecialchars((string) $outstandingBalance) : '' ?>">
                                </div>
                                <div class="col-6">
                                    <label class="form-label fw-bold small">Payment Method <span class="text-danger">*</span></label>
                                    <select name="payment_method" class="form-select rounded-3" required>
                                        <option value="upi" selected>UPI (GPay, PhonePe, Paytm)</option>
                                        <option value="cash">Cash at Desk</option>
                                        <option value="bank_transfer">Bank Transfer (NEFT/IMPS)</option>
                                        <option value="other">Other Method</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row g-2 mb-3">
                                <div class="col-6">
                                    <label class="form-label fw-bold small">Payment Date <span class="text-danger">*</span></label>
                                    <input type="date" name="payment_date" class="form-control rounded-3" required value="<?= date('Y-m-d') ?>">
                                </div>
                                <div class="col-6">
                                    <label class="form-label fw-bold small">Transaction / UTR #</label>
                                    <input type="text" name="reference_number" class="form-control rounded-3" placeholder="e.g. UPI Ref: 312384992">
                                </div>
                            </div>
                            <div class="mb-2">
                                <label class="form-label fw-bold small">Notes / Remarks</label>
                                <textarea name="notes" class="form-control rounded-3" rows="2" placeholder="Optional notes for the gym owner..."></textarea>
                            </div>
                        </div>
                        <div class="modal-footer border-0 px-4 pb-4 pt-2">
                            <button type="button" class="btn btn-outline-secondary rounded-pill px-3" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary rounded-pill px-4">
                                <i class="bi bi-send-check me-1"></i> Submit Payment Request
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Edit Profile Modal -->
        <div class="modal fade" id="editProfileModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content rounded-4 shadow">
                    <form method="POST" action="<?= url('portal/profile') ?>">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token) ?>">
                        <div class="modal-header border-0 px-4 pt-4 pb-2">
                            <h5 class="modal-title fw-bold">Update Contact Information</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body px-4 py-3">
                            <div class="mb-3">
                                <label class="form-label fw-bold small">Full Name</label>
                                <input type="text" class="form-control rounded-3 bg-light" disabled value="<?= htmlspecialchars($member['first_name'] . ' ' . $member['last_name']) ?>">
                                <span class="text-muted" style="font-size: 11px;">Name changes must be verified at the gym front desk.</span>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold small">Phone Number</label>
                                <input type="text" name="phone" class="form-control rounded-3" value="<?= htmlspecialchars($member['phone'] ?? '') ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold small">Home Address</label>
                                <textarea name="address" class="form-control rounded-3" rows="2"><?= htmlspecialchars($member['address'] ?? '') ?></textarea>
                            </div>
                            <div class="row g-2 mb-2">
                                <div class="col-6">
                                    <label class="form-label fw-bold small">Emergency Contact Name</label>
                                    <input type="text" name="emergency_contact_name" class="form-control rounded-3" value="<?= htmlspecialchars($member['emergency_contact_name'] ?? '') ?>">
                                </div>
                                <div class="col-6">
                                    <label class="form-label fw-bold small">Emergency Contact Phone</label>
                                    <input type="text" name="emergency_contact_phone" class="form-control rounded-3" value="<?= htmlspecialchars($member['emergency_contact_phone'] ?? '') ?>">
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer border-0 px-4 pb-4 pt-2">
                            <button type="button" class="btn btn-outline-secondary rounded-pill px-3" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary rounded-pill px-4">
                                <i class="bi bi-save me-1"></i> Save Contact Details
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php if ($rzpEnabled && !empty($activeMembership)): ?>
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const payBtn = document.getElementById('rzpPortalPayBtn');
    if (!payBtn) return;

    payBtn.addEventListener('click', async function () {
        const dueAmount = parseFloat(payBtn.getAttribute('data-due') || '0');
        if (dueAmount <= 0) {
            alert('All fees are currently settled (₹0.00 due). Online payment will activate automatically when your next renewal or due is generated.');
            return;
        }
        payBtn.disabled = true;
        try {
            const form = new FormData();
            form.append('csrf_token', <?= json_encode($csrf_token ?? '') ?>);
            form.append('membership_id', payBtn.getAttribute('data-membership-id'));

            const res = await fetch(<?= json_encode(url('portal/razorpay/create-order')) ?>, { method: 'POST', body: form });
            const data = await res.json();
            if (!res.ok || !data.order) {
                throw new Error(data.error || 'Could not create Razorpay order.');
            }

            const ord = data.order;
            const rzp = new Razorpay({
                key: ord.key_id,
                amount: ord.amount_paise,
                currency: ord.currency,
                name: ord.name,
                description: ord.description,
                order_id: ord.order_id,
                prefill: ord.prefill || {},
                theme: { color: '#dc2626' },
                handler: async function (resp) {
                    const vForm = new FormData();
                    vForm.append('csrf_token', <?= json_encode($csrf_token ?? '') ?>);
                    vForm.append('razorpay_order_id', resp.razorpay_order_id);
                    vForm.append('razorpay_payment_id', resp.razorpay_payment_id);
                    vForm.append('razorpay_signature', resp.razorpay_signature);
                    const vRes = await fetch(<?= json_encode(url('portal/razorpay/verify')) ?>, { method: 'POST', body: vForm });
                    const vData = await vRes.json();
                    if (vRes.ok && vData.redirect) {
                        window.location.href = vData.redirect;
                    } else {
                        alert(vData.error || 'Payment verification failed.');
                        payBtn.disabled = false;
                    }
                },
                modal: { ondismiss: () => { payBtn.disabled = false; } }
            });
            rzp.open();
        } catch (err) {
            alert(err.message);
            payBtn.disabled = false;
        }
    });
});
</script>
<?php endif; ?>
