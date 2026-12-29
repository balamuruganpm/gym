<?php
$tables = $tables ?? [];
$selectedTable = $selectedTable ?? '';
$columns = $columns ?? [];
$rows = $rows ?? [];
$exactCount = (int) ($exactCount ?? 0);
?>
<div class="container-fluid p-0">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <span class="badge" style="background: rgba(139, 92, 246, 0.15); color: #7c3aed; border: 1px solid rgba(139, 92, 246, 0.25); border-radius: 9999px; font-weight: 700; padding: 4px 10px; font-size: 11px; text-transform: uppercase;">
                    <i class="bi bi-database me-1"></i> Database Inspector
                </span>
                <span class="text-muted small"><?= count($tables) ?> Tables in Main Database</span>
            </div>
            <h2 class="h3 fw-bold mb-0 text-dark">All Database Tables &amp; Live Records</h2>
        </div>
        <a href="<?= url('admin/system') ?>" class="btn gf-btn-outline">
            <i class="bi bi-arrow-left me-1"></i> Back to System Console
        </a>
    </div>

    <div class="row g-4">
        <!-- Left: All Tables List -->
        <div class="col-lg-3">
            <div class="gf-card p-3">
                <div class="d-flex align-items-center justify-content-between mb-2 px-1">
                    <h6 class="fw-bold mb-0">Tables (<?= count($tables) ?>)</h6>
                    <span class="text-muted" style="font-size: 11px;">Click to view</span>
                </div>
                <div class="d-flex flex-column gap-1" style="max-height: 70vh; overflow-y: auto;">
                    <?php foreach ($tables as $t): ?>
                        <?php $tName = (string) $t['table_name']; $isSel = $tName === $selectedTable; ?>
                        <a href="<?= url('admin/database?table=' . urlencode($tName)) ?>"
                           class="d-flex align-items-center justify-content-between px-3 py-2 rounded-3 text-decoration-none <?= $isSel ? 'bg-primary text-white fw-semibold' : 'text-dark bg-light' ?>"
                           style="font-size: 13px; border: 1px solid <?= $isSel ? '#2563eb' : 'rgba(0,0,0,0.06)' ?>;">
                            <span class="text-truncate me-2"><i class="bi bi-table me-1"></i><?= e($tName) ?></span>
                            <span class="badge <?= $isSel ? 'bg-white text-primary' : 'bg-white text-dark border' ?> rounded-pill tabular-nums" style="font-size: 11px;">
                                <?= (int) $t['approx_rows'] ?>
                            </span>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- Right: Selected Table Data -->
        <div class="col-lg-9">
            <div class="gf-card p-4">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                    <div>
                        <h5 class="fw-bold mb-0 font-monospace text-primary">
                            <i class="bi bi-table me-1"></i> <?= e($selectedTable ?: 'No Table Selected') ?>
                        </h5>
                        <p class="small text-muted mb-0">
                            Exact rows: <strong><?= number_format($exactCount) ?></strong> &bull;
                            Showing latest <?= count($rows) ?> row(s) &bull;
                            Columns: <?= count($columns) ?> (sensitive hashes masked)
                        </p>
                    </div>
                </div>

                <?php if (empty($rows)): ?>
                    <?= render_component('empty_state', [
                        'icon' => 'bi-inbox',
                        'title' => 'Table is Empty',
                        'message' => 'No rows currently exist in ' . $selectedTable . '.',
                    ]) ?>
                <?php else: ?>
                    <div class="table-responsive" style="max-height: 68vh; overflow: auto;">
                        <table class="table table-sm table-hover align-middle mb-0" style="font-size: 12px;">
                            <thead style="position: sticky; top: 0; background: #f8fafc; z-index: 2;">
                                <tr>
                                    <?php foreach ($columns as $col): ?>
                                        <th class="text-nowrap font-monospace"><?= e($col['Field']) ?></th>
                                    <?php endforeach; ?>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($rows as $row): ?>
                                    <tr>
                                        <?php foreach ($columns as $col): ?>
                                            <?php
                                            $val = $row[$col['Field']] ?? null;
                                            $display = $val === null ? '<span class="text-muted fst-italic">NULL</span>' : e(mb_strimwidth((string) $val, 0, 80, '...'));
                                            ?>
                                            <td class="text-nowrap"><?= $display ?></td>
                                        <?php endforeach; ?>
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
