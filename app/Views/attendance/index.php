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
$trainerAttendances = $trainerAttendances ?? [];
$gym = current_gym();
$entranceQrPath = 'qr-checkin?gym=' . urlencode((string) ($gym['slug'] ?? '')) . ($selectedBranchId ? '&branch=' . (int) $selectedBranchId : '');
$entranceQrFullUrl = url($entranceQrPath);
$entranceQrImg = 'https://api.qrserver.com/v1/create-qr-code/?size=240x240&data=' . urlencode($entranceQrFullUrl);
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

<?php
$insideCount = max(0, (int) $todayStats['check_ins'] - (int) $todayStats['check_outs']);
$qrCount = count(array_filter($checkIns, fn($c) => ($c['method'] ?? 'manual') === 'qr'));
$manualCount = count($checkIns) - $qrCount;
?>
<!-- 4 Attendance KPI Cards (Matches Reference Design) -->
<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="gf-card p-3 d-flex align-items-center gap-3">
            <div class="gf-metric-icon blue" style="width: 42px; height: 42px; font-size: 18px;"><i class="bi bi-people"></i></div>
            <div><div class="text-muted small fw-semibold">Total Check-Ins</div><div class="h4 fw-bold mb-0 tabular-nums"><?= (int) $todayStats['check_ins'] ?></div></div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="gf-card p-3 d-flex align-items-center gap-3">
            <div class="gf-metric-icon green" style="width: 42px; height: 42px; font-size: 18px;"><i class="bi bi-box-arrow-in-right"></i></div>
            <div><div class="text-muted small fw-semibold">Currently Inside</div><div class="h4 fw-bold mb-0 tabular-nums"><?= $insideCount ?></div></div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="gf-card p-3 d-flex align-items-center gap-3">
            <div class="gf-metric-icon amber" style="width: 42px; height: 42px; font-size: 18px;"><i class="bi bi-box-arrow-right"></i></div>
            <div><div class="text-muted small fw-semibold">Checked-Out</div><div class="h4 fw-bold mb-0 tabular-nums"><?= (int) $todayStats['check_outs'] ?></div></div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="gf-card p-3 d-flex align-items-center gap-3">
            <div class="gf-metric-icon purple" style="width: 42px; height: 42px; font-size: 18px;"><i class="bi bi-qr-code-scan"></i></div>
            <div><div class="text-muted small fw-semibold">QR / Manual</div><div class="h4 fw-bold mb-0 tabular-nums"><?= $qrCount ?> / <?= $manualCount ?></div></div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-5">
        <?php if ($isAdvance && $qrEnabled && !$isTrainer): ?>
            <!-- Gym Entrance Printable & Downloadable QR Poster -->
            <div class="gf-card p-4 mb-4">
                <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                    <div>
                        <h5 class="fw-bold mb-1 d-flex align-items-center gap-2">
                            <i class="bi bi-qr-code text-primary"></i> Gym Entrance QR
                        </h5>
                        <p class="small text-muted mb-0">Place this QR at the entrance. Members &amp; Trainers scan with any camera app to Check-In or Check-Out.</p>
                    </div>
                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill">Advance</span>
                </div>
                <div class="text-center p-3 my-3 bg-light rounded-4 border" id="gymEntrancePoster">
                    <img id="gymEntranceQrImg" src="<?= e($entranceQrImg) ?>" alt="Gym Entrance QR" width="170" height="170" class="rounded-3 bg-white p-2 border mb-2">
                    <div class="fw-bold small text-dark"><?= e($gym['name'] ?? 'GymFlow') ?></div>
                    <div class="text-muted font-monospace text-truncate mx-auto" style="font-size: 11px; max-width: 260px;" title="<?= e($entranceQrFullUrl) ?>"><?= e($entranceQrFullUrl) ?></div>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <button type="button" id="downloadEntranceQrBtn" class="btn gf-btn-primary btn-sm flex-fill" data-qr-url="<?= e($entranceQrImg) ?>" data-filename="gym-entrance-qr.png">
                        <i class="bi bi-download me-1"></i> Download QR
                    </button>
                    <button type="button" id="printEntranceQrBtn" class="btn gf-btn-outline btn-sm flex-fill">
                        <i class="bi bi-printer me-1"></i> Print Poster
                    </button>
                    <a href="<?= url($entranceQrPath) ?>" class="btn gf-btn-outline btn-sm" title="Test QR Check-In">
                        <i class="bi bi-box-arrow-up-right"></i>
                    </a>
                </div>
            </div>
        <?php endif; ?>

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
                                        <div class="d-flex align-items-center gap-2">
                                            <?= avatar_html(null, (string) $ci['first_name'], 32) ?>
                                            <div>
                                                <div class="fw-semibold"><?= e($ci['first_name'] . ' ' . ($ci['last_name'] ?? '')) ?></div>
                                                <span class="text-muted font-monospace" style="font-size: 11px;"><?= e($ci['member_number']) ?></span>
                                            </div>
                                        </div>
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

        <?php if (!$isTrainer): ?>
        <!-- Today's Trainer Attendance Log -->
        <div class="gf-card p-4 mt-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0 d-flex align-items-center gap-2">
                    <i class="bi bi-person-badge text-success"></i> Today's Trainer Check-In &amp; Check-Out
                </h5>
                <span class="badge bg-light text-dark border rounded-pill px-3 py-1"><?= count($trainerAttendances) ?></span>
            </div>
            <?php if (empty($trainerAttendances)): ?>
                <?= render_component('empty_state', [
                    'icon' => 'bi-person-badge',
                    'title' => 'No Trainer Check-Ins Yet',
                    'message' => 'Trainers can check in from their portal or by scanning the Gym Entrance QR.',
                ]) ?>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Trainer</th>
                                <?php if ($isAdvance): ?><th>Branch</th><?php endif; ?>
                                <th>Check-In</th>
                                <th>Check-Out</th>
                                <th class="text-end">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($trainerAttendances as $ta): ?>
                                <?php $taOut = !empty($ta['check_out_time']) || ($ta['status'] ?? '') === 'checked_out'; ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <?= avatar_html(null, (string) $ta['trainer_name'], 32) ?>
                                            <div>
                                                <div class="fw-semibold"><?= e($ta['trainer_name']) ?></div>
                                                <span class="text-muted" style="font-size: 11px;"><?= e($ta['trainer_email'] ?? '') ?></span>
                                            </div>
                                        </div>
                                    </td>
                                    <?php if ($isAdvance): ?>
                                        <td class="small text-muted"><?= e($ta['branch_name'] ?? 'Main Branch') ?></td>
                                    <?php endif; ?>
                                    <td class="tabular-nums small"><?= e(date('h:i A', strtotime($ta['check_in_time']))) ?></td>
                                    <td class="tabular-nums small">
                                        <?= !empty($ta['check_out_time']) ? e(date('h:i A', strtotime($ta['check_out_time']))) : '<span class="text-muted">-</span>' ?>
                                    </td>
                                    <td class="text-end">
                                        <?php if ($taOut): ?>
                                            <span class="badge bg-light text-dark border">Checked Out</span>
                                        <?php else: ?>
                                            <span class="badge bg-success-subtle text-success border border-success-subtle">On Duty</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php if ($isAdvance && $qrEnabled && !$isTrainer): ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    var dlBtn = document.getElementById('downloadEntranceQrBtn');
    if (dlBtn) {
        dlBtn.addEventListener('click', function() {
            var qrUrl = dlBtn.getAttribute('data-qr-url');
            var filename = dlBtn.getAttribute('data-filename') || 'gym-entrance-qr.png';
            fetch(qrUrl)
                .then(function(r) { return r.blob(); })
                .then(function(blob) {
                    var a = document.createElement('a');
                    a.href = URL.createObjectURL(blob);
                    a.download = filename;
                    document.body.appendChild(a);
                    a.click();
                    a.remove();
                })
                .catch(function() {
                    window.open(qrUrl, '_blank');
                });
        });
    }
    var printBtn = document.getElementById('printEntranceQrBtn');
    if (printBtn) {
        printBtn.addEventListener('click', function() {
            var poster = document.getElementById('gymEntrancePoster');
            if (!poster) return;
            var w = window.open('', '_blank', 'width=520,height=640');
            if (!w) { window.print(); return; }
            w.document.write('<!doctype html><html><head><title>Gym Entrance QR Poster</title><style>body{font-family:system-ui,-apple-system,sans-serif;text-align:center;padding:40px;}img{width:260px;height:260px;border:1px solid #e2e8f0;border-radius:16px;padding:12px;margin:20px 0;}h2{margin:0 0 8px;}p{color:#475569;margin:0 0 12px;}</style></head><body><h2><?= e($gym['name'] ?? 'GymFlow') ?></h2><p>Scan with your phone camera to Check-In or Check-Out</p>' + poster.innerHTML + '<script>window.onload=function(){window.print();};<\/script></body></html>');
            w.document.close();
        });
    }
});
</script>
<?php endif; ?>
