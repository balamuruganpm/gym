<div class="container-fluid py-3">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Attendance &amp; Daily Closing</h2>
            <p class="text-muted mb-0">Today: <?= htmlspecialchars($today, ENT_QUOTES, 'UTF-8') ?></p>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-5">
            <div class="card p-4">
                <h5 class="fw-semibold mb-3">Quick Member Check-In</h5>
                <form method="POST" action="<?= url('attendance/check-in') ?>">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label">Select Member</label>
                        <select name="member_id" class="form-select" required>
                            <option value="">-- Choose member --</option>
                            <?php foreach ($members as $m): ?>
                                <option value="<?= (int) $m['id'] ?>">
                                    <?= htmlspecialchars($m['member_number'] . ' — ' . $m['first_name'] . ' ' . ($m['last_name'] ?? ''), ENT_QUOTES, 'UTF-8') ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Notes (optional)</label>
                        <input type="text" name="notes" class="form-control" maxlength="255" placeholder="Morning session / locker key">
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Record Check-In</button>
                </form>
            </div>

            <div class="card p-4 mt-4">
                <h5 class="fw-semibold mb-3">Daily Collection Closing</h5>
                <?php if (empty($closingSummary)): ?>
                    <p class="text-muted mb-0">No payments recorded today.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-sm align-middle mb-0">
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
                                        <td><?= htmlspecialchars(strtoupper($row['payment_method']), ENT_QUOTES, 'UTF-8') ?></td>
                                        <td class="text-end"><?= (int) $row['tx_count'] ?></td>
                                        <td class="text-end text-success fw-semibold"><?= htmlspecialchars((string) $row['paid_total'], ENT_QUOTES, 'UTF-8') ?></td>
                                        <td class="text-end text-danger"><?= htmlspecialchars((string) $row['voided_total'], ENT_QUOTES, 'UTF-8') ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card p-4">
                <h5 class="fw-semibold mb-3">Today's Check-Ins (<?= count($checkIns) ?>)</h5>
                <?php if (empty($checkIns)): ?>
                    <p class="text-muted mb-0">No members checked in yet today.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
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
                                        <td><?= htmlspecialchars($ci['first_name'] . ' ' . ($ci['last_name'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                                        <td><span class="badge bg-light text-dark"><?= htmlspecialchars($ci['member_number'], ENT_QUOTES, 'UTF-8') ?></span></td>
                                        <td><?= htmlspecialchars(date('h:i A', strtotime($ci['check_in_time'])), ENT_QUOTES, 'UTF-8') ?></td>
                                        <td><?= htmlspecialchars((string) ($ci['notes'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

