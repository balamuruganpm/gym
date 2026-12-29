<div class="container-fluid p-0">
    <!-- Emerald Trainer Welcome Banner (Matches Reference Design) -->
    <div class="gf-card p-4 mb-4" style="background: linear-gradient(135deg, #0f172a 0%, #14532d 100%); color: #ffffff;">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div>
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="badge rounded-pill" style="background: rgba(34, 197, 94, 0.22); color: #86efac; border: 1px solid rgba(74, 222, 128, 0.35); font-size: 11px; padding: 4px 10px;">
                        <i class="bi bi-person-badge me-1"></i> Trainer Portal — <?= is_advance_plan() ? 'Advanced' : 'Basic' ?>
                    </span>
                    <span class="small" style="color: #cbd5e1;"><?= e($gym['name'] ?? 'G7 Gym OS') ?></span>
                </div>
                <h2 class="h3 fw-bold mb-1 text-white">Welcome Back, <span style="color: #4ade80;"><?= e($user['name'] ?? 'Coach') ?>!</span></h2>
                <p class="small mb-0" style="color: #cbd5e1;">
                    <?= trainer_can_register_members() ? 'You have member registration &amp; attendance access.' : 'Manage your daily attendance and assigned member view.' ?>
                </p>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <span class="badge bg-white text-dark px-3 py-2 fw-semibold">
                    <i class="bi bi-calendar3 me-1 text-success"></i> <?= date('D, d M Y') ?>
                </span>
                <a href="<?= url('trainer/attendance') ?>" class="btn btn-success fw-semibold">
                    <i class="bi bi-calendar-check me-1"></i> My Attendance
                </a>
                <?php if (trainer_can_register_members()): ?>
                    <a href="<?= url('trainer/members/create') ?>" class="btn btn-light text-success fw-bold">
                        <i class="bi bi-person-plus-fill me-1"></i> Add New Member
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- My Daily Attendance (Trainer Self Check-In / Check-Out) -->
    <?php
    $att = $myAttendance ?? null;
    $isCheckedIn = $att !== null;
    $isCheckedOut = $att && ($att['status'] ?? '') === 'checked_out';
    ?>
    <div class="gf-card p-4 mb-4">
        <div class="row g-3 align-items-center">
            <div class="col-md-4">
                <h5 class="fw-bold mb-1"><i class="bi bi-calendar-check text-success me-1"></i> My Daily Attendance</h5>
                <p class="text-muted small mb-0">
                    <?php if ($isCheckedOut): ?>
                        <span class="badge bg-secondary-subtle text-dark border">Checked Out</span>
                    <?php elseif ($isCheckedIn): ?>
                        <span class="badge bg-success-subtle text-success border border-success-subtle">Checked In</span>
                    <?php else: ?>
                        <span class="badge bg-light text-muted border">Not Checked In</span>
                    <?php endif; ?>
                </p>
            </div>
            <div class="col-md-3">
                <div class="d-flex gap-3">
                    <div class="p-2 px-3 rounded-3 flex-grow-1" style="background: #f8fafc; border: var(--gf-border);">
                        <div class="text-muted" style="font-size: 11px;">Check-In</div>
                        <div class="fw-bold text-dark tabular-nums"><?= $isCheckedIn ? e(date('h:i A', strtotime($att['check_in_time']))) : '--:--' ?></div>
                    </div>
                    <div class="p-2 px-3 rounded-3 flex-grow-1" style="background: #f8fafc; border: var(--gf-border);">
                        <div class="text-muted" style="font-size: 11px;">Check-Out</div>
                        <div class="fw-bold text-dark tabular-nums"><?= ($isCheckedOut && !empty($att['check_out_time'])) ? e(date('h:i A', strtotime($att['check_out_time']))) : '--:--' ?></div>
                    </div>
                </div>
            </div>
            <div class="col-md-5 d-flex gap-2 justify-content-md-end">
                <form method="POST" action="<?= url('trainer/self-check-in') ?>" class="flex-grow-1 flex-md-grow-0 m-0">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-success fw-bold w-100 px-4" style="min-height: 52px; font-size: 16px;" <?= $isCheckedIn ? 'disabled' : '' ?>>
                        <i class="bi bi-box-arrow-in-right me-1"></i> Check-In
                    </button>
                </form>
                <form method="POST" action="<?= url('trainer/self-check-out') ?>" class="flex-grow-1 flex-md-grow-0 m-0">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-outline-danger fw-bold w-100 px-4" style="min-height: 52px; font-size: 16px;" <?= (!$isCheckedIn || $isCheckedOut) ? 'disabled' : '' ?>>
                        <i class="bi bi-box-arrow-right me-1"></i> Check-Out
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Trainer Metric Cards -->
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="gf-card p-3 h-100">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="text-muted small fw-semibold">Assigned Trainees</span>
                    <div class="gf-metric-icon blue" style="width: 38px; height: 38px; font-size: 16px;">
                        <i class="bi bi-people-fill"></i>
                    </div>
                </div>
                <div class="h3 fw-bold mb-1 text-dark"><?= e((string) $assignedCount) ?></div>
                <div class="small text-muted">Exclusively assigned to you</div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="gf-card p-3 h-100">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="text-muted small fw-semibold">Today's Sessions</span>
                    <div class="gf-metric-icon green" style="width: 38px; height: 38px; font-size: 16px;">
                        <i class="bi bi-calendar-check-fill"></i>
                    </div>
                </div>
                <div class="h3 fw-bold mb-1 text-dark"><?= e((string) $todaySessionsCount) ?></div>
                <div class="small text-muted">Sessions booked for today</div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="gf-card p-3 h-100">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="text-muted small fw-semibold">Upcoming Sessions</span>
                    <div class="gf-metric-icon purple" style="width: 38px; height: 38px; font-size: 16px;">
                        <i class="bi bi-calendar-week"></i>
                    </div>
                </div>
                <div class="h3 fw-bold mb-1 text-dark"><?= count($upcomingSessions) ?></div>
                <div class="small text-muted">Next upcoming bookings</div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="gf-card p-3 h-100">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="text-muted small fw-semibold">Progress Logs</span>
                    <div class="gf-metric-icon amber" style="width: 38px; height: 38px; font-size: 16px;">
                        <i class="bi bi-journal-check"></i>
                    </div>
                </div>
                <div class="h3 fw-bold mb-1 text-dark"><?= count($recentProgress) ?></div>
                <div class="small text-muted">Recent workouts logged</div>
            </div>
        </div>
    </div>

    <!-- Quick Navigation Tiles -->
    <div class="row g-3 mb-4">
        <div class="col-sm-4">
            <a href="<?= url('trainer/members') ?>" class="gf-quick-action text-decoration-none">
                <div class="gf-quick-action-icon" style="background: #e0f2fe; color: #0284c7;">
                    <i class="bi bi-person-lines-fill"></i>
                </div>
                <h6 class="fw-bold mb-1">My Trainees (<?= $assignedCount ?>)</h6>
                <p class="small text-muted mb-0">View member profiles, contacts, and progress histories</p>
            </a>
        </div>
        <div class="col-sm-4">
            <a href="<?= url('trainer/sessions') ?>" class="gf-quick-action text-decoration-none">
                <div class="gf-quick-action-icon" style="background: #ecfdf5; color: #10b981;">
                    <i class="bi bi-calendar-date"></i>
                </div>
                <h6 class="fw-bold mb-1">Schedule & Agenda</h6>
                <p class="small text-muted mb-0">Book training slots and mark session attendance</p>
            </a>
        </div>
        <div class="col-sm-4">
            <a href="<?= url('trainer/progress') ?>" class="gf-quick-action text-decoration-none">
                <div class="gf-quick-action-icon" style="background: #f5f3ff; color: #8b5cf6;">
                    <i class="bi bi-graph-up-arrow"></i>
                </div>
                <h6 class="fw-bold mb-1">Workout & Body Progress</h6>
                <p class="small text-muted mb-0">Log exercises, feedback, weight, and body fat</p>
            </a>
        </div>
    </div>

    <div class="row g-4">
        <!-- Today's Sessions Agenda -->
        <div class="col-lg-7">
            <div class="gf-card h-100">
                <div class="p-3 d-flex align-items-center justify-content-between" style="background: rgba(0, 0, 0, 0.02);">
                    <div>
                        <h5 class="fw-bold mb-0 text-dark">Today's Sessions Agenda</h5>
                        <p class="small text-muted mb-0"><?= date('l, F j, Y') ?></p>
                    </div>
                    <a href="<?= url('trainer/sessions') ?>" class="gf-btn gf-btn-outline btn-sm">
                        View All
                    </a>
                </div>
                <div class="p-3">
                    <?php if (empty($todaySessions)): ?>
                        <div class="text-center py-5 text-muted">
                            <i class="bi bi-calendar2-check display-6 d-block mb-2 text-secondary"></i>
                            <div class="fw-semibold text-dark mb-1">No Sessions Scheduled For Today</div>
                            <span class="small">Use the schedule button to book workouts with your assigned trainees.</span>
                        </div>
                    <?php else: ?>
                        <div class="list-group list-group-flush border-0">
                            <?php foreach ($todaySessions as $s): ?>
                                <div class="list-group-item d-flex flex-wrap align-items-center justify-content-between gap-2 px-0 py-3 border-0">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="p-2 bg-light border rounded-3 text-center" style="min-width: 70px;">
                                            <div class="fw-bold text-dark small"><?= e(date('h:i A', strtotime($s['start_time']))) ?></div>
                                            <div class="text-muted" style="font-size: 10px;"><?= e(date('h:i A', strtotime($s['end_time']))) ?></div>
                                        </div>
                                        <div>
                                            <div class="fw-bold text-dark"><?= e($s['first_name'] . ' ' . $s['last_name']) ?></div>
                                            <div class="small text-muted">
                                                <code><?= e($s['member_number']) ?></code> &bull; <?= e($s['phone'] ?? 'No phone') ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-center gap-2">
                                        <?php if ($s['status'] === 'scheduled'): ?>
                                            <form method="POST" action="<?= url('trainer/sessions/' . $s['id'] . '/status') ?>" class="d-inline">
                                                <?= csrf_field() ?>
                                                <input type="hidden" name="status" value="completed">
                                                <button type="submit" class="btn btn-sm btn-outline-success py-1 px-2 fw-semibold">
                                                    <i class="bi bi-check-lg"></i> Complete
                                                </button>
                                            </form>
                                            <form method="POST" action="<?= url('trainer/sessions/' . $s['id'] . '/status') ?>" class="d-inline">
                                                <?= csrf_field() ?>
                                                <input type="hidden" name="status" value="no_show">
                                                <button type="submit" class="btn btn-sm btn-outline-secondary py-1 px-2">
                                                    No-Show
                                                </button>
                                            </form>
                                        <?php else: ?>
                                            <span class="gf-badge active"><?= e(ucfirst($s['status'])) ?></span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Recent Trainees -->
        <div class="col-lg-5">
            <div class="gf-card h-100">
                <div class="p-3 d-flex align-items-center justify-content-between" style="background: rgba(0, 0, 0, 0.02);">
                    <div>
                        <h5 class="fw-bold mb-0 text-dark">My Assigned Trainees</h5>
                        <p class="small text-muted mb-0">Active members under your coaching</p>
                    </div>
                    <a href="<?= url('trainer/members') ?>" class="gf-btn gf-btn-outline btn-sm">
                        All Trainees
                    </a>
                </div>
                <div class="p-3">
                    <?php if (empty($activeMembers)): ?>
                        <div class="text-center py-5 text-muted">
                            <i class="bi bi-person-x display-6 d-block mb-2 text-secondary"></i>
                            <div class="fw-semibold text-dark mb-1">No Members Assigned</div>
                            <span class="small">The gym owner will assign members to your coaching roster.</span>
                        </div>
                    <?php else: ?>
                        <div class="list-group list-group-flush border-0">
                            <?php foreach (array_slice($activeMembers, 0, 5) as $m): ?>
                                <div class="list-group-item d-flex align-items-center justify-content-between px-0 py-2 border-0">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="gf-user-avatar">
                                            <?= strtoupper(substr($m['first_name'], 0, 1) . substr($m['last_name'], 0, 1)) ?>
                                        </div>
                                        <div>
                                            <a href="<?= url('trainer/members/' . $m['id']) ?>" class="fw-bold text-dark text-decoration-none">
                                                <?= e($m['first_name'] . ' ' . $m['last_name']) ?>
                                            </a>
                                            <div class="small text-muted">
                                                <code><?= e($m['member_number']) ?></code>
                                            </div>
                                        </div>
                                    </div>
                                    <a href="<?= url('trainer/members/' . $m['id']) ?>" class="btn btn-sm btn-light border py-1 px-2 text-primary">
                                        <i class="bi bi-chevron-right"></i>
                                    </a>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
