<?php
$ent = $entitlements ?? plan_entitlements();
$isAdvance = !empty($ent['is_advance']);
$qrEnabled = !empty($ent['features']['qr_attendance']);
$activeMode = $mode ?? 'manual';
$checkIns = $checkIns ?? [];
$todayStats = $todayStats ?? ['check_ins' => count($checkIns), 'check_outs' => 0];
$branches = $branches ?? [];
$selectedBranchId = $selectedBranchId ?? null;
$attendanceBase = $attendanceBase ?? 'attendance';
$isTrainer = !empty($isTrainer);
?>
<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h2 class="fw-bold mb-1">Attendance</h2>
        <p class="text-muted small mb-0">
            Today: <?= e($today) ?> &bull;
            <span class="text-success fw-semibold"><?= (int) $todayStats['check_ins'] ?> Check-ins</span> &bull;
            <span class="text-primary fw-semibold"><?= (int) $todayStats['check_outs'] ?> Check-outs</span>
        </p>
    </div>
    <div class="d-flex flex-wrap align-items-center gap-2">
        <?php if ($isAdvance && !empty($branches)): ?>
            <form method="GET" action="<?= url($attendanceBase) ?>" class="d-flex align-items-center gap-2">
                <input type="hidden" name="mode" value="<?= e($activeMode) ?>">
                <select name="branch_id" class="form-select form-select-sm" onchange="this.form.submit()" style="min-width: 170px;">
                    <option value="0">All Branches</option>
                    <?php foreach ($branches as $b): ?>
                        <option value="<?= (int) $b['id'] ?>" <?= (int) $selectedBranchId === (int) $b['id'] ? 'selected' : '' ?>>
                            <?= e($b['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </form>
        <?php endif; ?>
        <div class="btn-group" role="group">
            <a href="<?= url($attendanceBase . '?mode=manual') ?>" class="btn btn-sm <?= $activeMode === 'manual' ? 'gf-btn-primary' : 'gf-btn-outline' ?>">
                <i class="bi bi-hand-index-thumb me-1"></i> Manual
            </a>
            <?php if ($qrEnabled): ?>
                <a href="<?= url($attendanceBase . '?mode=qr') ?>" class="btn btn-sm <?= $activeMode === 'qr' ? 'gf-btn-primary' : 'gf-btn-outline' ?>">
                    <i class="bi bi-qr-code-scan me-1"></i> QR Scanner
                </a>
            <?php endif; ?>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-5">
        <?php if ($activeMode === 'qr' && $qrEnabled): ?>
            <!-- Advance Plan QR Check-in / Check-out -->
            <div class="gf-card p-4 mb-4">
                <h5 class="fw-bold mb-2 d-flex align-items-center gap-2">
                    <i class="bi bi-qr-code-scan text-primary"></i> QR Check-In / Check-Out
                </h5>
                <p class="small text-muted mb-3">
                    Scan or enter a member's QR token / Member ID. Active members without an open check-in will be checked in; checked-in members will be checked out.
                </p>
                <form method="POST" action="<?= url($attendanceBase . '/qr') ?>" id="qrAttendanceForm">
                    <?= csrf_field() ?>
                    <?php if ($isAdvance && !empty($branches)): ?>
                        <div class="mb-3">
                            <label class="form-label">Branch</label>
                            <select name="branch_id" class="form-select">
                                <?php foreach ($branches as $b): ?>
                                    <option value="<?= (int) $b['id'] ?>" <?= (int) $selectedBranchId === (int) $b['id'] ? 'selected' : '' ?>>
                                        <?= e($b['name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    <?php endif; ?>
                    <div class="mb-3">
                        <label class="form-label">QR Token or Member Number</label>
                        <input type="text" name="qr_code" id="qrCodeInput" class="form-control font-monospace" placeholder="G7M-... or MEM-0001" autofocus required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Action Mode</label>
                        <select name="action" class="form-select">
                            <option value="auto">Auto-detect (Check-In / Check-Out)</option>
                            <option value="checkin">Force Check-In</option>
                            <option value="checkout">Force Check-Out</option>
                        </select>
                    </div>
                    <button type="submit" class="btn gf-btn-primary w-100">
                        <i class="bi bi-qr-code me-1"></i> Validate &amp; Record QR Attendance
                    </button>
                </form>
            </div>
        <?php else: ?>
            <!-- Manual Check-In -->
            <div class="gf-card p-4 mb-4">
                <h5 class="fw-bold mb-3 d-flex align-items-center gap-2">
                    <i class="bi bi-box-arrow-in-right text-success"></i> Manual Check-In
                </h5>
                <form method="POST" action="<?= url($attendanceBase . '/check-in') ?>">
                    <?= csrf_field() ?>
                    <?php if ($isAdvance && !empty($branches)): ?>
                        <div class="mb-3">
                            <label class="form-label">Branch</label>
                            <select name="branch_id" class="form-select">
                                <?php foreach ($branches as $b): ?>
                                    <option value="<?= (int) $b['id'] ?>" <?= (int) $selectedBranchId === (int) $b['id'] ? 'selected' : '' ?>>
                                        <?= e($b['name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    <?php endif; ?>
                    <div class="mb-3">
                        <label class="form-label">Select Member</label>
                        <select name="member_id" class="form-select" required>
                            <option value="">-- Choose member --</option>
                            <?php foreach ($members as $m): ?>
                                <option value="<?= (int) $m['id'] ?>">
                                    <?= e($m['member_number'] . ' - ' . $m['first_name'] . ' ' . ($m['last_name'] ?? '')) ?>
                                    <?= ($isAdvance && !empty($m['branch_name'])) ? ' (' . e($m['branch_name']) . ')' : '' ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Notes (optional)</label>
                        <input type="text" name="notes" class="form-control" maxlength="255" placeholder="Morning session / locker key">
                    </div>
                    <button type="submit" class="btn gf-btn-primary w-100">
                        <i class="bi bi-check2-circle me-1"></i> Record Check-In
                    </button>
                </form>
            </div>

            <!-- Manual Check-Out -->
            <div class="gf-card p-4 mb-4">
                <h5 class="fw-bold mb-3 d-flex align-items-center gap-2">
                    <i class="bi bi-box-arrow-right text-primary"></i> Manual Check-Out
                </h5>
                <form method="POST" action="<?= url($attendanceBase . '/check-out') ?>">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label">Currently Checked-In Member</label>
                        <select name="member_id" class="form-select" required>
                            <option value="">-- Choose checked-in member --</option>
                            <?php foreach ($checkIns as $ci): ?>
                                <?php if (($ci['status'] ?? 'checked_in') === 'checked_in'): ?>
                                    <option value="<?= (int) $ci['member_id'] ?>">
                                        <?= e($ci['member_number'] . ' - ' . $ci['first_name'] . ' ' . ($ci['last_name'] ?? '')) ?> (In: <?= e(date('h:i A', strtotime($ci['check_in_time']))) ?>)
                                    </option>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <button type="submit" class="btn gf-btn-outline w-100">
                        <i class="bi bi-box-arrow-right me-1"></i> Record Check-Out
                    </button>
                </form>
            </div>
        <?php endif; ?>

        <?php if (!$isTrainer): ?>
        <!-- Daily Collection Closing (Owner/Staff/BM only) -->
        <div class="gf-card p-4">
            <h5 class="fw-bold mb-3 d-flex align-items-center gap-2">
                <i class="bi bi-cash-coin text-success"></i> Daily Collection Closing
            </h5>
            <?php if (empty($closingSummary)): ?>
                <?= render_component('empty_state', [
                    'icon' => 'bi-wallet2',
                    'title' => 'No Payments Today',
                    'message' => 'Verified receipts for today will appear here.',
                ]) ?>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Method</th>
                                <th class="text-end">Txns</th>
                                <th class="text-end">Paid</th>
                                <th class="text-end">Voided</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($closingSummary as $row): ?>
                                <tr>
                                    <td><span class="badge bg-light text-dark border"><?= e(strtoupper($row['payment_method'])) ?></span></td>
                                    <td class="text-end tabular-nums"><?= (int) $row['tx_count'] ?></td>
                                    <td class="text-end text-success fw-semibold tabular-nums"><?= e((string) $row['paid_total']) ?></td>
                                    <td class="text-end text-danger tabular-nums"><?= e((string) $row['voided_total']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
        <?php endif; ?>
    </div>

    <!-- Today's Attendance Log -->
    <div class="col-lg-7">
        <div class="gf-card p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0 d-flex align-items-center gap-2">
                    <i class="bi bi-people text-primary"></i> Today's Attendance Log
                </h5>
                <span class="badge bg-light text-dark border rounded-pill px-3 py-1"><?= count($checkIns) ?></span>
            </div>
            <?php if (empty($checkIns)): ?>
                <?= render_component('empty_state', [
                    'icon' => 'bi-person-check',
                    'title' => 'No Check-Ins Yet',
                    'message' => 'Record a manual or QR check-in to see today\'s live attendance.',
                ]) ?>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Member</th>
                                <?php if ($isAdvance): ?><th>Branch</th><?php endif; ?>
                                <th>Method</th>
                                <th>Check-In</th>
                                <th>Check-Out</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($checkIns as $ci): ?>
                                <?php $isOut = ($ci['status'] ?? 'checked_in') === 'checked_out' || !empty($ci['check_out_time']); ?>
                                <tr>
                                    <td>
                                        <div class="fw-semibold"><?= e($ci['first_name'] . ' ' . ($ci['last_name'] ?? '')) ?></div>
                                        <span class="text-muted font-monospace" style="font-size: 11px;"><?= e($ci['member_number']) ?></span>
                                    </td>
                                    <?php if ($isAdvance): ?>
                                        <td class="small text-muted"><?= e($ci['branch_name'] ?? 'Main Branch') ?></td>
                                    <?php endif; ?>
                                    <td>
                                        <?php if (($ci['method'] ?? 'manual') === 'qr'): ?>
                                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle"><i class="bi bi-qr-code me-1"></i>QR</span>
                                        <?php else: ?>
                                            <span class="badge bg-light text-dark border">Manual</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="tabular-nums small"><?= e(date('h:i A', strtotime($ci['check_in_time']))) ?></td>
                                    <td class="tabular-nums small">
                                        <?= !empty($ci['check_out_time']) ? e(date('h:i A', strtotime($ci['check_out_time']))) : '<span class="badge bg-success-subtle text-success border border-success-subtle">In Gym</span>' ?>
                                    </td>
                                    <td class="text-end">
                                        <?php if (!$isOut): ?>
                                            <form method="POST" action="<?= url($attendanceBase . '/check-out') ?>" class="d-inline">
                                                <?= csrf_field() ?>
                                                <input type="hidden" name="member_id" value="<?= (int) $ci['member_id'] ?>">
                                                <button type="submit" class="btn btn-sm gf-btn-outline py-0 px-2">Check-Out</button>
                                            </form>
                                        <?php else: ?>
                                            <span class="text-muted small">Done</span>
                                        <?php endif; ?>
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
