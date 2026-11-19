<?= $this->extend('tpl/main_popup') ?>
<?= $this->section('content') ?>
<?php
$statusClass = static function ($status): string {
    return [
        'success' => 'success',
        'partial' => 'warning',
        'failed' => 'danger',
        'running' => 'info',
        'skipped' => 'secondary',
    ][strtolower((string) $status)] ?? 'secondary';
};
$formatDateTime = static function ($value): string {
    return empty($value) ? '-' : date('d-m-Y H:i:s', strtotime($value));
};
$decodeJson = static function ($value): array {
    $decoded = json_decode((string) $value, true);
    return is_array($decoded) ? $decoded : [];
};
?>
<style>
    .sync-log-window {
        --sync-border: #dbe4ee;
        --sync-muted: #64748b;
        background: #f4f7fb;
        min-height: calc(100vh - 120px);
        padding: 14px;
    }

    .sync-log-filter {
        position: sticky;
        top: 0;
        z-index: 20;
    }

    .sync-log-filter .filter-row,
    .run-meta,
    .run-summary,
    .step-grid,
    .step-counts {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }

    .sync-log-filter .filter-field {
        width: 190px;
    }

    .run-modal {
        background: #fff;
        border: 1px solid var(--sync-border);
        border-radius: 10px;
        box-shadow: 0 8px 24px rgba(15, 23, 42, .08);
        margin-bottom: 18px;
        overflow: hidden;
    }

    .run-modal-header {
        align-items: center;
        background: #f8fafc;
        border-bottom: 1px solid var(--sync-border);
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        justify-content: space-between;
        padding: 13px 16px;
    }

    .run-modal-header code {
        font-size: .85rem;
        word-break: break-all;
    }

    .run-modal-body {
        padding: 15px 16px;
    }

    .run-meta-item,
    .summary-item {
        background: #f8fafc;
        border: 1px solid var(--sync-border);
        border-radius: 7px;
        min-width: 145px;
        padding: 8px 10px;
    }

    .run-meta-item span,
    .summary-item span {
        color: var(--sync-muted);
        display: block;
        font-size: .68rem;
        font-weight: 700;
        letter-spacing: .03em;
        text-transform: uppercase;
    }

    .run-meta-item strong,
    .summary-item strong {
        color: #1f2937;
        display: block;
        font-size: .86rem;
        margin-top: 3px;
    }

    .run-summary {
        margin: 12px 0 16px;
    }

    .summary-item {
        border-left: 4px solid #17a2b8;
        flex: 1 1 130px;
    }

    .step-grid {
        align-items: stretch;
    }

    .step-card {
        border: 1px solid var(--sync-border);
        border-left: 5px solid #6c757d;
        border-radius: 8px;
        flex: 1 1 300px;
        min-width: 280px;
        padding: 11px 12px;
    }

    .step-card.step-success { border-left-color: #28a745; }
    .step-card.step-warning { border-left-color: #ffc107; }
    .step-card.step-danger { border-left-color: #dc3545; }
    .step-card.step-info { border-left-color: #17a2b8; }

    .step-header {
        align-items: center;
        display: flex;
        gap: 8px;
        justify-content: space-between;
        margin-bottom: 9px;
    }

    .step-title {
        font-size: .92rem;
        font-weight: 700;
        text-transform: uppercase;
    }

    .step-counts > div {
        background: #f8fafc;
        border-radius: 5px;
        flex: 1;
        min-width: 70px;
        padding: 6px;
        text-align: center;
    }

    .step-counts small {
        color: var(--sync-muted);
        display: block;
    }

    .step-time {
        color: var(--sync-muted);
        font-size: .75rem;
        line-height: 1.6;
        margin-top: 8px;
    }

    .step-result {
        background: #111827;
        border-radius: 6px;
        color: #d1fae5;
        font-size: .72rem;
        margin: 9px 0 0;
        max-height: 170px;
        overflow: auto;
        padding: 8px;
        white-space: pre-wrap;
    }

    .run-error,
    .step-error {
        background: #fff5f5;
        border: 1px solid #fecaca;
        border-radius: 6px;
        color: #b91c1c;
        margin-top: 10px;
        padding: 8px 10px;
    }

    @media (max-width: 576px) {
        .sync-log-window { padding: 8px; }
        .sync-log-filter .filter-field { width: 100%; }
        .step-card { min-width: 100%; }
    }
</style>

<section class="content sync-log-window">
    <div class="card card-outline card-info sync-log-filter">
        <div class="card-header py-2">
            <h3 class="card-title font-weight-bold"><i class="fas fa-history mr-1"></i> Log Sinkronisasi Antrean BPJS</h3>
            <div class="card-tools">
                <?= btn_custom_small('btnclose', 'Tutup', 'btn-primary', '<i class="fa fa-times"></i>') ?>
            </div>
        </div>
        <div class="card-body py-2">
            <form method="get" action="<?= base_url('antrian/monitoringwaktuantrean_sync_run_log') ?>">
                <div class="filter-row align-items-end">
                    <div class="filter-field">
                        <label class="small mb-1" for="tglmulai">Created At Dari</label>
                        <input type="text" class="form-control form-control-sm" id="tglmulai" name="tglmulai" value="<?= esc($tglmulai, 'attr') ?>" autocomplete="off">
                    </div>
                    <div class="filter-field">
                        <label class="small mb-1" for="tglakhir">Created At Sampai</label>
                        <input type="text" class="form-control form-control-sm" id="tglakhir" name="tglakhir" value="<?= esc($tglakhir, 'attr') ?>" autocomplete="off">
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-filter mr-1"></i> Filter</button>
                    <a href="<?= base_url('antrian/monitoringwaktuantrean_sync_run_log') ?>" class="btn btn-warning btn-sm">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <?php if ($runs === []) : ?>
        <div class="alert alert-info">
            <i class="fas fa-info-circle mr-1"></i>
            Tidak ada log berdasarkan Created At <?= esc($tglmulai) ?> sampai <?= esc($tglakhir) ?>.
        </div>
    <?php endif; ?>

    <?php foreach ($runs as $run) : ?>
        <?php
        $summary = $decodeJson($run['SUMMARY'] ?? null);
        $runStatus = strtolower((string) ($run['STATUS'] ?? 'running'));
        $runBadge = $statusClass($runStatus);
        $steps = $stepsByRun[$run['RUN_ID']] ?? [];
        ?>
        <article class="run-modal">
            <header class="run-modal-header">
                <div>
                    <span class="text-muted small d-block">RUN ID</span>
                    <code><?= esc($run['RUN_ID']) ?></code>
                </div>
                <span class="badge badge-<?= esc($runBadge, 'attr') ?> px-3 py-2"><?= strtoupper(esc($runStatus)) ?></span>
            </header>
            <div class="run-modal-body">
                <div class="run-meta">
                    <div class="run-meta-item"><span>Created At</span><strong><?= esc($formatDateTime($run['CREATED_AT'] ?? null)) ?></strong></div>
                    <div class="run-meta-item"><span>Tanggal Proses</span><strong><?= esc(dateformatindo($run['PROCESS_DATE'], 71)) ?></strong></div>
                    <div class="run-meta-item"><span>Tanggal Expired</span><strong><?= esc(dateformatindo($run['EXPIRED_DATE'], 71)) ?></strong></div>
                    <div class="run-meta-item"><span>Mulai</span><strong><?= esc($formatDateTime($run['STARTED_AT'] ?? null)) ?></strong></div>
                    <div class="run-meta-item"><span>Selesai</span><strong><?= esc($formatDateTime($run['FINISHED_AT'] ?? null)) ?></strong></div>
                    <div class="run-meta-item"><span>Durasi</span><strong><?= (int) ($run['DURATION_MS'] ?? 0) ?> ms</strong></div>
                    <div class="run-meta-item"><span>Trigger / Host</span><strong><?= esc(($run['TRIGGER_SOURCE'] ?? '-') . ' / ' . ($run['HOSTNAME'] ?? '-')) ?></strong></div>
                </div>

                <div class="run-summary">
                    <div class="summary-item"><span>IDX diperbarui</span><strong><?= (int) ($summary['idxdaftar_diperbarui'] ?? 0) ?></strong></div>
                    <div class="summary-item"><span>Lengkapi</span><strong><?= (int) ($summary['lengkapi_sukses'] ?? 0) ?> / <?= (int) ($summary['lengkapi_total'] ?? 0) ?></strong></div>
                    <div class="summary-item"><span>Kirim</span><strong><?= (int) ($summary['kirim_diproses'] ?? 0) ?> / <?= (int) ($summary['kirim_total'] ?? 0) ?></strong></div>
                    <div class="summary-item"><span>Retry</span><strong><?= (int) ($summary['retry_diproses'] ?? 0) ?> / <?= (int) ($summary['retry_total'] ?? 0) ?></strong></div>
                    <div class="summary-item"><span>Expired</span><strong><?= (int) ($summary['expired_diproses'] ?? 0) ?></strong></div>
                    <div class="summary-item"><span>Error tersisa</span><strong><?= (int) ($summary['error_tersisa'] ?? 0) ?></strong></div>
                </div>

                <h6 class="font-weight-bold mb-2"><i class="fas fa-stream mr-1"></i> Tahapan Proses</h6>
                <div class="step-grid">
                    <?php foreach ($steps as $step) : ?>
                        <?php
                        $stepStatus = strtolower((string) ($step['STATUS'] ?? 'running'));
                        $stepBadge = $statusClass($stepStatus);
                        $result = $decodeJson($step['RESULT'] ?? null);
                        ?>
                        <section class="step-card step-<?= esc($stepBadge, 'attr') ?>">
                            <div class="step-header">
                                <div class="step-title"><?= esc($step['STEP_NAME']) ?> <small class="text-muted">#<?= (int) $step['ATTEMPT_NO'] ?></small></div>
                                <span class="badge badge-<?= esc($stepBadge, 'attr') ?>"><?= strtoupper(esc($stepStatus)) ?></span>
                            </div>
                            <div class="step-counts">
                                <div><small>Total</small><strong><?= (int) $step['TOTAL_COUNT'] ?></strong></div>
                                <div><small>Sukses</small><strong class="text-success"><?= (int) $step['SUCCESS_COUNT'] ?></strong></div>
                                <div><small>Gagal</small><strong class="text-danger"><?= (int) $step['FAILED_COUNT'] ?></strong></div>
                            </div>
                            <div class="step-time">
                                <div>Tanggal proses: <strong><?= esc(dateformatindo($step['PROCESS_DATE'], 71)) ?></strong></div>
                                <div><?= esc($formatDateTime($step['STARTED_AT'] ?? null)) ?> → <?= esc($formatDateTime($step['FINISHED_AT'] ?? null)) ?></div>
                                <div>Durasi: <?= (int) ($step['DURATION_MS'] ?? 0) ?> ms</div>
                            </div>
                            <?php if ($result !== []) : ?>
                                <pre class="step-result"><?= esc(json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)) ?></pre>
                            <?php endif; ?>
                            <?php if (!empty($step['ERROR_MESSAGE'])) : ?>
                                <div class="step-error"><?= esc($step['ERROR_MESSAGE']) ?></div>
                            <?php endif; ?>
                        </section>
                    <?php endforeach; ?>
                    <?php if ($steps === []) : ?>
                        <div class="text-muted">Belum ada step yang tercatat untuk run ini.</div>
                    <?php endif; ?>
                </div>

                <?php if (!empty($run['ERROR_MESSAGE'])) : ?>
                    <div class="run-error"><strong>Error run:</strong> <?= esc($run['ERROR_MESSAGE']) ?></div>
                <?php endif; ?>
            </div>
        </article>
    <?php endforeach; ?>
</section>
<?= $this->endSection() ?>

<?= $this->section('add_script') ?>
<script>
    $(function() {
        $('#btnclose').on('click', function() {
            window.close();
        });
        $('#tglmulai, #tglakhir').datepicker({
            changeMonth: true,
            changeYear: true,
            dateFormat: 'dd-mm-yy',
            yearRange: '-2:+0'
        });
    });
</script>
<?= $this->endSection() ?>
