<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h2 class="fw-bold mb-1">Attendance &amp; Daily Closing</h2>
        <p class="text-muted small mb-0">Today: <?= htmlspecialchars($today, ENT_QUOTES, 'UTF-8') ?></p>
    </div>
</div>

<?= render_component('alert') ?>

<div class="row g-4">
    <div class="col-lg-5">
        <div class="gf-card p-4">
            <h5 class="fw-bold mb-3 d-flex align-items-center gap-2">
                <i class="bi bi-person-check text-primary"></i> Quick Member Check-In
            </h5>
            <form method="POST" action="<?= url('attendance/check-in') ?>">
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label class="form-label">Select Member</label>
                    <select name="member_id" class="gf-form-select" required>
                        <option value="">-- Choose member --</option>
                        <?php foreach ($members as $m): ?>
                            <option value="<?= (int) $m['id'] ?>">
                                <?= htmlspecialchars($m['member_number'] . ' - ' . $m['first_name'] . ' ' . ($m['last_name'] ?? ''), ENT_QUOTES, 'UTF-8') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Notes (optional)</label>
                    <input type="text" name="notes" class="gf-form-control" maxlength="255" placeholder="Morning session / locker key">
                </div>
                <button type="submit" class="btn gf-btn-primary w-100">
                    <i class="bi bi-check2-circle me-1"></i> Record Check-In
                </button>
            </form>
        </div>

        <div class="gf-card p-4 mt-4">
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
                                    <td><span class="badge bg-light text-dark border"><?= htmlspecialchars(strtoupper($row['payment_method']), ENT_QUOTES, 'UTF-8') ?></span></td>
                                    <td class="text-end tabular-nums"><?= (int) $row['tx_count'] ?></td>
                                    <td class="text-end text-success fw-semibold tabular-nums"><?= htmlspecialchars((string) $row['paid_total'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td class="text-end text-danger tabular-nums"><?= htmlspecialchars((string) $row['voided_total'], ENT_QUOTES, 'UTF-8') ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="gf-card p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0 d-flex align-items-center gap-2">
                    <i class="bi bi-people text-primary"></i> Today's Check-Ins
                </h5>
                <span class="badge bg-light text-dark border rounded-pill px-3 py-1"><?= count($checkIns) ?></span>
            </div>
            <?php if (empty($checkIns)): ?>
                <?= render_component('empty_state', [
                    'icon' => 'bi-person-check',
                    'title' => 'No Check-Ins Yet',
                    'message' => 'Use Quick Member Check-In to log arrivals for today.',
                ]) ?>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Member</th>
                                <th>Number</th>
                                <th>Time</th>
                                <th>Notes</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($checkIns as $ci): ?>
                                <tr>
                                    <td class="fw-semibold"><?= htmlspecialchars($ci['first_name'] . ' ' . ($ci['last_name'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><span class="badge bg-light text-dark border font-monospace"><?= htmlspecialchars($ci['member_number'], ENT_QUOTES, 'UTF-8') ?></span></td>
                                    <td class="tabular-nums"><?= htmlspecialchars(date('h:i A', strtotime($ci['check_in_time'])), ENT_QUOTES, 'UTF-8') ?></td>
                                    <td class="text-muted"><?= htmlspecialchars((string) ($ci['notes'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
