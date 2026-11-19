<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<?php

use App\Helpers\BpjsHelper;
use App\Libraries\Lantrian;
use App\Models\Mdt_antrian;

$this->mdt = new Mdt_antrian();
$this->helper = new BpjsHelper();
$this->lib = new Lantrian();
$this->request = \Config\Services::request();
?>
<link href="<?= CSS_URL ?>spinner-overlay.css" rel="stylesheet" type="text/css">
<style>
    .monitoring-antrean-page {
        --monitor-border: #d9e2ec;
        --monitor-muted: #64748b;
        --monitor-bg: #f8fafc;
    }

    .monitoring-antrean-page .filter-card .card-body {
        padding: 12px 16px;
    }

    .monitoring-antrean-page .filter-grid,
    .monitoring-antrean-page .bulk-actions,
    .monitoring-antrean-page .status-legend {
        display: flex;
        flex-wrap: wrap;
        gap: 8px 12px;
        align-items: flex-end;
    }

    .monitoring-antrean-page .filter-field {
        width: 190px;
        max-width: 100%;
    }

    .monitoring-antrean-page .filter-action {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        min-width: 320px;
    }

    .monitoring-antrean-page .bulk-actions {
        align-items: center;
        padding-top: 12px;
        margin-top: 12px;
        border-top: 1px dashed var(--monitor-border);
    }

    .monitoring-antrean-page .bulk-actions-label {
        color: var(--monitor-muted);
        font-size: .78rem;
        font-weight: 700;
        letter-spacing: .04em;
        margin-right: 2px;
        text-transform: uppercase;
    }

    .monitoring-antrean-page .bulk-actions .btn {
        font-weight: 500;
        padding: .35rem .6rem;
        white-space: nowrap;
    }

    .monitoring-antrean-page .table-title {
        font-size: .95rem;
        font-weight: 600;
        margin: 0;
    }

    .monitoring-antrean-page .status-legend {
        justify-content: flex-end;
    }

    .monitoring-antrean-page .status-legend .badge {
        border-radius: 999px;
        font-size: .72rem;
        font-weight: 600;
        padding: .38rem .55rem;
    }

    .monitoring-antrean-page .table-scroll-wrap {
        background: #fff;
        overflow: visible;
    }

    .monitoring-antrean-page .monitoring-table-scroll {
        overflow-x: auto;
        overflow-y: hidden;
        width: 100%;
    }

    .monitoring-antrean-page #listdata {
        margin-bottom: 0 !important;
        min-width: 2260px;
        width: 2260px !important;
    }

    .monitoring-antrean-page #listdata thead th,
    .monitoring-antrean-page #listdata tfoot th {
        background: #f4f6f9;
        color: #212529;
        border-color: #dbe4ee;
        font-size: .72rem;
        letter-spacing: .03em;
        text-transform: uppercase;
        vertical-align: middle;
        white-space: nowrap;
    }

    .monitoring-antrean-page #listdata tbody td {
        color: #1f2937;
        font-size: .82rem;
        line-height: 1.35;
        vertical-align: middle;
    }

    .monitoring-antrean-page #listdata tbody tr:hover {
        background-color: var(--monitor-bg);
    }

    .monitoring-antrean-page #listdata tbody td.task-cell-success {
        background: #effdf4 !important;
        border-left: 2px solid #28a745;
    }

    .monitoring-antrean-page #listdata tbody td.task-cell-warning {
        background: #fff9e6 !important;
        border-left: 2px solid #ffc107;
    }

    .monitoring-antrean-page #listdata tbody td.task-cell-danger {
        background: #fff5f5 !important;
        border-left: 2px solid #dc3545;
    }

    .monitoring-antrean-page #listdata tbody td.task-cell-secondary {
        background: #f8fafc !important;
        border-left: 2px solid #6c757d;
    }

    .monitoring-antrean-page #listdata .btn-xs {
        border-radius: 5px;
        margin: 2px 1px;
        padding: .2rem .38rem;
    }

    .monitoring-antrean-page .queue-actions {
        display: grid;
        grid-template-columns: repeat(2, 30px);
        gap: 4px;
        justify-content: center;
    }

    .monitoring-antrean-page .queue-actions .btn {
        align-items: center;
        display: inline-flex;
        height: 28px;
        justify-content: center;
        margin: 0 !important;
        padding: 0 !important;
        width: 30px;
    }

    .monitoring-antrean-page .queue-actions .btn i+i {
        margin-left: 2px;
    }

    .monitoring-antrean-page .task-status {
        display: inline-flex;
        flex-direction: column;
        gap: 4px;
        align-items: center;
        width: 100%;
        max-width: 210px;
    }

    .monitoring-antrean-page .task-pill,
    .monitoring-antrean-page .task-duration {
        border-radius: .2rem;
        display: inline-block;
        color: #fff;
        font-size: .68rem;
        font-weight: 700;
        line-height: 1.2;
        padding: .32rem .5rem;
        white-space: normal;
    }

    .monitoring-antrean-page .task-duration {
        background: #17a2b8;
    }

    .monitoring-antrean-page .task-meta,
    .monitoring-antrean-page .task-error {
        border-radius: 6px;
        font-size: .69rem;
        line-height: 1.25;
        text-align: left;
        width: 100%;
    }

    .monitoring-antrean-page .task-meta {
        background: #f8fbff;
        border: 1px solid #cfe2ff;
        color: #1f4e79;
        padding: 5px 6px;
    }

    .monitoring-antrean-page .task-meta-row {
        display: grid;
        grid-template-columns: 32px minmax(0, 1fr);
        gap: 4px;
        align-items: start;
    }

    .monitoring-antrean-page .task-meta-row+.task-meta-row {
        border-top: 1px dashed #bfdbfe;
        margin-top: 4px;
        padding-top: 4px;
    }

    .monitoring-antrean-page .task-meta strong {
        color: #1d4ed8;
        font-size: .62rem;
        line-height: 1.2;
    }

    .monitoring-antrean-page .task-meta span {
        font-family: Consolas, "Courier New", monospace;
        min-width: 0;
    }

    .monitoring-antrean-page .task-meta em {
        display: block;
        font-style: normal;
        line-height: 1.18;
        overflow-wrap: normal;
        white-space: nowrap;
    }

    .monitoring-antrean-page .task-error {
        background: #fff5f5;
        border: 1px solid #f5c6cb;
        color: #b02a37;
        max-height: 76px;
        overflow: auto;
        padding: 6px 7px;
        word-break: break-word;
    }

    .monitoring-antrean-page .task-status-secondary .task-pill {
        background: #6c757d !important;
    }

    .monitoring-antrean-page #bridgelogdata {
        margin-bottom: 0 !important;
        min-width: 2320px;
        width: 2320px !important;
    }

    .monitoring-antrean-page #bridgelogdata thead th,
    .monitoring-antrean-page #bridgelogdata tfoot th {
        background: #f4f6f9;
        color: #212529;
        border-color: #dbe4ee;
        font-size: .72rem;
        letter-spacing: .03em;
        text-transform: uppercase;
        vertical-align: middle;
        white-space: nowrap;
    }

    .monitoring-antrean-page #bridgelogdata tbody td {
        font-size: .8rem;
        vertical-align: top;
    }

    .monitoring-antrean-page .bridge-log-code {
        background: #0f172a;
        border-radius: 6px;
        color: #e2e8f0;
        font-size: .72rem;
        line-height: 1.35;
        margin: 0;
        max-height: 180px;
        overflow: auto;
        padding: 8px;
        white-space: pre-wrap;
        word-break: break-word;
    }

    .monitoring-antrean-page .task-status-warning .task-pill {
        color: #212529;
    }

    .monitoring-antrean-page .dataTables_wrapper {
        padding: 12px;
    }

    .monitoring-antrean-page .dt-buttons {
        display: flex;
        flex-wrap: wrap;
        gap: 5px;
        justify-content: center;
    }

    .monitoring-antrean-page .dt-buttons .btn,
    .monitoring-antrean-page .dt-buttons .dt-button {
        flex: 0 0 auto;
        min-width: 0;
        width: auto !important;
    }

    .monitoring-antrean-page .dataTables_wrapper .dt-buttons .btn,
    .monitoring-antrean-page .dataTables_length select,
    .monitoring-antrean-page .dataTables_filter input {
        border-radius: .2rem;
    }

    .monitoring-antrean-page .dataTables_filter input {
        border: 1px solid var(--monitor-border);
        margin-left: 8px;
        min-width: 230px;
    }

    @media (max-width: 767.98px) {
        .monitoring-antrean-page .filter-card .card-body {
            padding: 12px;
        }

        .monitoring-antrean-page .filter-field,
        .monitoring-antrean-page .filter-action {
            width: 100%;
        }

        .monitoring-antrean-page .bulk-actions .btn,
        .monitoring-antrean-page .filter-action .btn {
            width: 100%;
        }

        .monitoring-antrean-page .status-legend {
            justify-content: flex-start;
            margin-top: 8px;
        }

        .monitoring-antrean-page .dataTables_filter input {
            min-width: 0;
            width: 100%;
        }
    }
</style>
<section class="content">
    <div class="monitoring-antrean-page">
        <div class="card card-outline card-info filter-card">
            <div class="card-header">
                <h3 class="card-title">Monitoring Waktu Antrean</h3>
                <?= card_element() ?>
            </div>
            <div id="overlay">
                <div class="w-100 d-flex justify-content-center align-items-center">
                    <div class="spinner"></div>
                </div>
            </div>
            <div class="card-body">
                <form role="form" name="myform1" id="myform1" method="post">
                    <div class="filter-grid">
                        <div class="filter-field"><?= text_date('tglmulai', date('d-m-Y'), '20', '', 'Tanggal Mulai') ?></div>
                        <div class="filter-field"><?= text_date('tglakhir', date('d-m-Y'), '20', '', 'Tanggal Akhir') ?></div>
                        <div class="filter-field">
                            <select name="carabayar" id="carabayar" class="form-control form-control-sm" data-toggle="tooltip" data-placement="top" title="Cara Bayar">
                                <option value="">[Pilih Cara Bayar]</option>
                                <?php foreach ($this->lib->get_bayar_array() as $id => $nama) : ?>
                                    <option value="<?= $id ?>"><?= $nama ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="filter-field">
                            <select name="statussync" id="statussync" class="form-control form-control-sm" data-toggle="tooltip" data-placement="top" title="Status BPJS">
                                <option value="">[Semua Status]</option>
                                <option value="sukses">Sukses</option>
                                <option value="gagal">Gagal</option>
                            </select>
                        </div>
                        <div class="filter-action">
                            <?= btn_filter_small() ?>
                            <button type="button" class="btn btn-info btn-sm" id="btn-sync-run-log">
                                <i class="fas fa-history mr-1"></i> Log Cronjob Sync Antrol
                            </button>
                        </div>
                    </div>
                    <div class="bulk-actions">
                        <span class="bulk-actions-label">Aksi Massal</span>
                        <button type="button" class="btn btn-primary btn-sm" id="adds"><i class="fas fa-plus mr-1"></i> Lengkapi Data</button>
                        <button type="button" class="btn btn-success btn-sm" id="syncs"><i class="fas fa-paper-plane mr-1"></i> Kirim BPJS</button>
                        <button type="button" class="btn btn-outline-warning btn-sm" id="freshadds"><i class="fas fa-sync-alt mr-1"></i> Lengkapi Ulang & Kirim BPJS</i></button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Statistics Panel -->
        <div class="row mb-3">
            <!-- Booking (Add Antrean) Card -->
            <div class="col-lg-4 col-12">
                <div class="card card-outline card-primary h-100 mb-0">
                    <div class="card-header py-2">
                        <h3 class="card-title text-bold" style="font-size: 0.9rem;"><i class="fas fa-plus-circle text-primary mr-1"></i> ADD ANTREAN (BOOKING)</h3>
                    </div>
                    <div class="card-body py-3 d-flex flex-column justify-content-between">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <span class="text-muted font-weight-bold" style="font-size: 0.82rem;">TOTAL DATA REGISTERED</span>
                            <span class="badge badge-primary px-3 py-2 font-weight-bold" id="stat-booking-total" style="font-size: 1.1rem; border-radius: 6px;">0</span>
                        </div>
                        <div class="row text-center px-1">
                            <div class="col-3 px-1">
                                <div class="p-1 border rounded" style="background: #effdf4; border-color: #28a745 !important;">
                                    <div class="text-success font-weight-bold" id="stat-booking-sukses" style="font-size: 1rem;">0</div>
                                    <div class="text-muted" style="font-size: 0.6rem; text-transform: uppercase;">Sukses</div>
                                    <div class="text-success font-weight-bold" id="stat-booking-sukses-pct" style="font-size: 0.65rem;">(0%)</div>
                                </div>
                            </div>
                            <div class="col-3 px-1">
                                <div class="p-1 border rounded" style="background: #fff5f5; border-color: #dc3545 !important;">
                                    <div class="text-danger font-weight-bold" id="stat-booking-gagal" style="font-size: 1rem;">0</div>
                                    <div class="text-muted" style="font-size: 0.6rem; text-transform: uppercase;">Gagal</div>
                                    <div class="text-danger font-weight-bold" id="stat-booking-gagal-pct" style="font-size: 0.65rem;">(0%)</div>
                                </div>
                            </div>
                            <div class="col-3 px-1">
                                <div class="p-1 border rounded" style="background: #fff9e6; border-color: #ffc107 !important;">
                                    <div class="text-warning font-weight-bold" id="stat-booking-belum" style="font-size: 1rem;">0</div>
                                    <div class="text-muted" style="font-size: 0.6rem; text-transform: uppercase;">Belum</div>
                                    <div class="text-warning font-weight-bold" id="stat-booking-belum-pct" style="font-size: 0.65rem;">(0%)</div>
                                </div>
                            </div>
                            <div class="col-3 px-1">
                                <div class="p-1 border rounded" style="background: #f8fafc; border-color: #6c757d !important;">
                                    <div class="text-secondary font-weight-bold" id="stat-booking-tidak-ada" style="font-size: 1rem;">0</div>
                                    <div class="text-muted" style="font-size: 0.6rem; text-transform: uppercase;">Tdk Ada</div>
                                    <div class="text-secondary font-weight-bold" id="stat-booking-tidak-ada-pct" style="font-size: 0.65rem;">(0%)</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tasks 1-7 Card -->
            <div class="col-lg-8 col-12 mt-lg-0 mt-3">
                <div class="card card-outline card-success h-100 mb-0">
                    <div class="card-header py-2">
                        <h3 class="card-title text-bold" style="font-size: 0.9rem;"><i class="fas fa-tasks text-success mr-1"></i> STATISTIK TASK 1 - 7 (UPDATE WAKTU)</h3>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-sm table-striped table-hover mb-0" style="font-size: 0.76rem; min-width: 500px;">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="text-center font-weight-bold py-2" width="10%">Task</th>
                                        <th class="font-weight-bold py-2" width="35%">Nama Alur Pelayanan</th>
                                        <th class="text-center font-weight-bold py-2" width="15%">Total Ada</th>
                                        <th class="text-center font-weight-bold py-2" width="15%">Sukses (Sync)</th>
                                        <th class="text-center font-weight-bold py-2" width="15%">Gagal (Error)</th>
                                        <th class="text-center font-weight-bold py-2" width="10%">Belum Sync</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $task_names = [
                                        1 => "Mulai Waktu Tunggu Admisi",
                                        2 => "Akhir Admisi / Mulai Layan Admisi",
                                        3 => "Akhir Layan Admisi / Mulai Tunggu Poli",
                                        4 => "Akhir Tunggu Poli / Mulai Periksa Dokter",
                                        5 => "Selesai Periksa Dokter / Mulai Tunggu Farmasi",
                                        6 => "Mulai Layan Farmasi (Siapkan Obat)",
                                        7 => "Selesai Penyiapan Obat / Penyerahan"
                                    ];
                                    foreach ($task_names as $k => $name):
                                    ?>
                                        <tr style="height: 32px; vertical-align: middle;">
                                            <td class="text-center text-bold font-weight-bold py-1">Task <?= $k ?></td>
                                            <td class="text-muted py-1"><?= $name ?></td>
                                            <td class="text-center font-weight-bold py-1" id="stat-t<?= $k ?>-total">0</td>
                                            <td class="text-center text-success py-1">
                                                <span class="font-weight-bold" id="stat-t<?= $k ?>-sukses">0</span>
                                                <span style="font-size: 0.65rem;" id="stat-t<?= $k ?>-sukses-pct">(0%)</span>
                                            </td>
                                            <td class="text-center text-danger py-1">
                                                <span class="font-weight-bold" id="stat-t<?= $k ?>-gagal">0</span>
                                                <span style="font-size: 0.65rem;" id="stat-t<?= $k ?>-gagal-pct">(0%)</span>
                                            </td>
                                            <td class="text-center text-warning py-1">
                                                <span class="font-weight-bold" id="stat-t<?= $k ?>-belum">0</span>
                                                <span style="font-size: 0.65rem;" id="stat-t<?= $k ?>-belum-pct">(0%)</span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card card-outline card-secondary table-card">
            <div class="card-header">
                <div class="row align-items-center">
                    <div class="col-md-5">
                        <h3 class="card-title table-title"><i class="fas fa-stream mr-1"></i> Daftar Task Antrean</h3>
                    </div>
                    <div class="col-md-7">
                        <div class="status-legend">
                            <span class="badge badge-success">Sync</span>
                            <span class="badge badge-warning">Belum Sync</span>
                            <span class="badge badge-secondary">Tidak Ada</span>
                            <span class="badge badge-danger">Error</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-body p-0 table-scroll-wrap">
                <table id="listdata" class="table table-bordered table-striped table-hover" width="100%">
                    <thead>
                        <tr>
                            <th width="5%">
                                <div class="custom-control custom-checkbox d-inline-block"><input type="checkbox" class="custom-control-input" id="check-all"><label class="custom-control-label font-weight-normal" for="check-all">No</label></div>
                            </th>
                            <th>Nama Pasien</th>
                            <th>No. RM</th>
                            <th>Klinik</th>
                            <th>Cara Bayar</th>
                            <th>Tanggal</th>
                            <th>Antrean</th>
                            <th>Kode Booking</th>
                            <th>Task 1</th>
                            <th>Task 2</th>
                            <th>Task 3</th>
                            <th>Task 4</th>
                            <th>Task 5</th>
                            <th>Task 6</th>
                            <th>Task 7</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                    <tfoot>
                        <tr>
                            <th width="5%">
                                <div class="custom-control custom-checkbox d-inline-block"><input type="checkbox" class="custom-control-input check-all-footer" id="check-all-footer"><label class="custom-control-label font-weight-normal" for="check-all-footer">No</label></div>
                            </th>
                            <th>Nama Pasien</th>
                            <th>No. RM</th>
                            <th>Klinik</th>
                            <th>Cara Bayar</th>
                            <th>Tanggal</th>
                            <th>Antrean</th>
                            <th>Kode Booking</th>
                            <th>Task 1</th>
                            <th>Task 2</th>
                            <th>Task 3</th>
                            <th>Task 4</th>
                            <th>Task 5</th>
                            <th>Task 6</th>
                            <th>Task 7</th>
                            <th>Action</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <div class="card card-outline card-secondary table-card mt-3">
            <div class="card-header">
                <h3 class="card-title table-title"><i class="fas fa-code mr-1"></i> Payload & Response Antrean</h3>
            </div>
            <div class="card-body p-0 table-scroll-wrap">
                <table id="bridgelogdata" class="table table-bordered table-striped table-hover" width="100%">
                    <thead>
                        <tr>
                            <th width="4%">No</th>
                            <th width="14%">Nama Pasien</th>
                            <th width="10%">No. RM</th>
                            <th width="12%">Klinik</th>
                            <th width="8%">Cara Bayar</th>
                            <th width="8%">Tanggal</th>
                            <th width="8%">Antrean</th>
                            <th width="10%">Kode Booking</th>
                            <th width="8%">Sumber</th>
                            <th width="8%">Status</th>
                            <th width="10%">Send Date</th>
                            <th width="11%">Payload</th>
                            <th width="11%">Response</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                    <tfoot>
                        <tr>
                            <th>No</th>
                            <th>Nama Pasien</th>
                            <th>No. RM</th>
                            <th>Klinik</th>
                            <th>Cara Bayar</th>
                            <th>Tanggal</th>
                            <th>Antrean</th>
                            <th>Kode Booking</th>
                            <th>Sumber</th>
                            <th>Status</th>
                            <th>Send Date</th>
                            <th>Payload</th>
                            <th>Response</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <div class="card card-outline card-info table-card mt-3">
            <div class="card-header">
                <h3 class="card-title table-title"><i class="fas fa-server mr-1"></i> Log Service API (MJKN)</h3>
            </div>
            <div class="card-body p-0 table-scroll-wrap">
                <table id="apiservicelogdata" class="table table-bordered table-striped table-hover" width="100%">
                    <thead>
                        <tr>
                            <th width="4%">No</th>
                            <th width="18%">Endpoint</th>
                            <th width="7%">Method</th>
                            <th width="7%">Status Code</th>
                            <th width="10%">Status</th>
                            <th width="10%">IP Address</th>
                            <th width="12%">Waktu</th>
                            <th width="14%">Error Message</th>
                            <th width="9%">Payload</th>
                            <th width="9%">Response</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                    <tfoot>
                        <tr>
                            <th>No</th>
                            <th>Endpoint</th>
                            <th>Method</th>
                            <th>Status Code</th>
                            <th>Status</th>
                            <th>IP Address</th>
                            <th>Waktu</th>
                            <th>Error Message</th>
                            <th>Payload</th>
                            <th>Response</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
<?= $this->section('add_script') ?>
<script type="text/javascript">
    $(document).ready(function() {
        otable();
        bridgeLogTable();
        apiServiceLogTable();
        syncRunLogEvents();
        $("#tglmulai").datepicker({
            changeMonth: true,
            changeYear: true,
            dateFormat: "dd-mm-yy",
            yearRange: "-1:+0",
            defaultDate: "+1w",
            changeMonth: true,
            numberOfMonths: 1,
            onClose: function(selectedDate) {
                $("#tglakhir").datepicker("option", "minDate", selectedDate);
            }
        });
        $("#tglakhir").datepicker({
            changeMonth: true,
            changeYear: true,
            dateFormat: "dd-mm-yy",
            yearRange: "-1:+0",
            defaultDate: "+1w",
            changeMonth: true,
            numberOfMonths: 1,
            onClose: function(selectedDate) {
                $("#tglmulai").datepicker("option", "maxDate", selectedDate);
            }
        });
    });
    var table;
    var bridgelogtable;
    var loadingRequestCount = 0;

    function syncRunLogEvents() {
        $('#btn-sync-run-log').on('click', function() {
            const params = new URLSearchParams({
                tglmulai: $('#tglmulai').val(),
                tglakhir: $('#tglakhir').val()
            });
            window.open(
                "<?= base_url('antrian/monitoringwaktuantrean_sync_run_log') ?>?" + params.toString(),
                'AntrolSyncRunLog',
                'toolbar=no,scrollbars=yes,resizable=yes,width=1280,height=850'
            );
        });
    }

    function otable() {
        $('#listdata')
            .on('preXhr.dt', function() {
                monitoring_loading_start();
            })
            .on('xhr.dt error.dt', function() {
                monitoring_loading_stop();
            });

        table = $("#listdata").DataTable({
            dom: '<"container-fluid px-0"<"row align-items-center mb-2"<"col-md-3"l><"col-md-5"B><"col-md-4"f>>>rt<"container-fluid px-0"<"row align-items-center mt-2"<"col-md-5"i><"col-md-7"p>>>',
            "processing": true,
            "serverSide": true,
            "responsive": false,
            "autoWidth": false,
            "scrollX": false,
            orderCellsTop: "true",
            fixedHeader: false,
            select: "true",
            buttons: [{
                    extend: 'collection',
                    text: '<i class="fas fa-file-export mr-1"></i> Export',
                    className: 'btn btn-primary btn-xs rounded',
                    buttons: ['copyHtml5', 'excelHtml5', 'csvHtml5', 'pdfHtml5']
                },
                {
                    text: '<i class="fas fa-check-double mr-1"></i> Pilih Semua',
                    className: 'btn btn-info btn-xs rounded',
                    action: function() {
                        table.rows().select();
                    }
                },
                {
                    text: '<i class="fas fa-times mr-1"></i> Batal Pilih',
                    className: 'btn btn-secondary btn-xs rounded',
                    action: function() {
                        table.rows().deselect();
                    }
                },
                {
                    extend: 'colvis',
                    text: '<i class="fas fa-columns mr-1"></i> Kolom',
                    className: 'btn btn-xs btn-primary rounded'
                }
            ],
            "ajax": {
                "url": "<?= base_url('antrian/monitoringwaktuantrean_getdata') ?>",
                "type": "POST",
                "data": function(data) {
                    data.tglmulai = $('#tglmulai').val();
                    data.tglakhir = $('#tglakhir').val();
                    data.carabayar = $('#carabayar').val();
                    data.statussync = $('#statussync').val();
                },
                "dataType": "json"
            },
            "order": [
                [5, "desc"],
                [1, "asc"]
            ],
            "lengthMenu": [
                [15, 30, 50, -1],
                [15, 30, 50, "All"]
            ],
            "columns": [{
                    "width": "55px"
                },
                {
                    "width": "180px"
                },
                {
                    "width": "100px"
                },
                {
                    "width": "170px"
                },
                {
                    "width": "105px"
                },
                {
                    "width": "105px"
                },
                {
                    "width": "120px"
                },
                {
                    "width": "190px"
                },
                {
                    "width": "210px"
                },
                {
                    "width": "210px"
                },
                {
                    "width": "210px"
                },
                {
                    "width": "210px"
                },
                {
                    "width": "210px"
                },
                {
                    "width": "210px"
                },
                {
                    "width": "210px"
                },
                {
                    "width": "110px"
                }
            ],
            "columnDefs": [{
                    className: 'text-center align-middle',
                    targets: [6, 7, 8, 9, 10, 11, 12, 13, 14, 15]
                },
                {
                    "targets": [0],
                    "searchable": false,
                    "orderable": false,
                    "visible": true
                }, {
                    "targets": [15],
                    "searchable": false,
                    "orderable": false
                }
            ],
            "initComplete": function() {
                if (!$('#listdata').parent().hasClass('monitoring-table-scroll')) {
                    $('#listdata').wrap('<div class="monitoring-table-scroll"></div>');
                }
                $("#listdata").show();
                adjustMonitoringTable();
            },
            "drawCallback": function() {
                $('#check-all, .check-all-footer').prop('checked', false);
                applyTaskCellColors();
                adjustMonitoringTable();
                var json = this.api().ajax.json();
                if (json && json.stats) {
                    updateStatsPanel(json.stats);
                }
            }
        });

        $(document).on('change', '#check-all, .check-all-footer', function() {
            var checked = $(this).is(':checked');
            $('#check-all, .check-all-footer').prop('checked', checked);
            $('.row-checkbox').prop('checked', checked);
        });

        $(document).on('change', '.row-checkbox', function() {
            var allChecked = $('.row-checkbox').length > 0 && $('.row-checkbox').length === $('.row-checkbox:checked').length;
            $('#check-all, .check-all-footer').prop('checked', allChecked);
        });

        $('#btn-filter,#btnreload').on('click', function() {
            table.draw();
            reloadBridgeLogTable();
            reloadApiServiceLogTable();
        });
        $('#adds').on('click', function() {
            antreanadd();
        });
        $('#freshadds').on('click', function() {
            antreanadd(1);
        });
        $('#syncs').on('click', function() {
            antreansync();
        });
        $('#listdata tbody').on('click', '#btndetail', function() {
            popUp('<?= base_url() ?>bpjsantrean/detailantrean?kode=' + $(this).data('booking') + '&nik=' + $(this).data('nik'));
        });
        $('#listdata tbody').on('click', '#add', function() {
            antreanadd(0, $(this).data('id'), $(this).data('nama'));
        });
        $('#listdata tbody').on('click', '#addfresh', function() {
            antreanadd(1, $(this).data('id'), $(this).data('nama'));
        });
        $('#listdata tbody').on('click', '#sync', function() {
            antreansync($(this).data('booking'));
        });

        let searchWait = 0;
        let searchWaitInterval;
        $('.dataTables_filter input')
            .unbind() // leave empty here
            .bind('input', function(e) { //leave input
                var item = $(this);
                searchWait = 0;
                if (!searchWaitInterval) searchWaitInterval = setInterval(function() {
                    if (searchWait >= 3) {
                        clearInterval(searchWaitInterval);
                        searchWaitInterval = '';
                        searchTerm = $(item).val();
                        table.search(searchTerm).draw(); // change to new api
                        searchWait = 0;
                    }
                    searchWait++;
                }, 200);
            });
    }

    function adjustMonitoringTable() {
        if (!table) return;
        setTimeout(function() {
            table.columns.adjust();
        }, 50);
    }

    $(window).on('resize', function() {
        adjustMonitoringTable();
    });

    function applyTaskCellColors() {
        $('#listdata tbody td')
            .removeClass('task-cell-success task-cell-warning task-cell-danger task-cell-secondary');

        $('#listdata tbody .task-status').each(function() {
            const task = $(this);
            const cell = task.closest('td');
            let color = 'secondary';

            if (task.hasClass('task-status-success')) color = 'success';
            else if (task.hasClass('task-status-danger')) color = 'danger';
            else if (task.hasClass('task-status-warning')) color = 'warning';

            if (color === 'warning' && task.find('.task-error').length > 0) {
                color = 'danger';
            }

            cell.addClass('task-cell-' + color);
        });
    }

    function loading_start() {
        document.getElementById("overlay").style.display = "flex";
    }

    function loading_stop() {
        document.getElementById("overlay").style.display = "none";
    }

    function monitoring_loading_start() {
        loadingRequestCount++;
        loading_start();
    }

    function monitoring_loading_stop() {
        loadingRequestCount = Math.max(loadingRequestCount - 1, 0);
        if (loadingRequestCount === 0) {
            loading_stop();
        }
    }

    function antreanadd(fresh = 0, id = '', nama = '') {
        let ids = [];
        if (id === '') {
            $('.row-checkbox:checked').each(function() {
                ids.push($(this).val());
            });
        }
        const confirmtext = fresh === 0 ?
            (id !== '' ? 'Apakah anda yakin ingin melengkapi antrean dengan pasien ' + nama + ' ?' : (ids.length > 0 ? 'Apakah anda yakin ingin melengkapi ' + ids.length + ' antrean yang dipilih?' : 'Apakah anda yakin ingin melengkapi antrean dengan filter tanggal ini ?')) :
            (id !== '' ? 'Apakah anda yakin ingin melengkapi ulang & kirim bpjs antrean dengan pasien ' + nama + ' ?' : (ids.length > 0 ? 'Apakah anda yakin ingin melengkapi ulang & kirim bpjs ' + ids.length + ' antrean yang dipilih?' : 'Apakah anda yakin ingin melengkapi ulang & kirim bpjs antrean dengan filter tanggal ini ?'));
        if (confirm(confirmtext)) {
            monitoring_loading_start();
            const url = fresh === 0 ? "<?= base_url('antrian/antreanadd') ?>" : "<?= base_url('antrian/antreanaddfresh') ?>";
            const datestart = $('#tglmulai').val();
            const dateend = $('#tglakhir').val();
            const bodyParams = {
                id,
                datestart,
                dateend
            };
            if (ids.length > 0) {
                bodyParams.ids = ids.join(',');
            }
            fetch(url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded'
                    },
                    body: new URLSearchParams(bodyParams)
                })
                .then(async response => {
                    const data = await response.json();
                    if (!response.ok) {
                        throw data;
                    }
                    return data;
                })
                .then(result => {
                    const message = fresh === 0 ?
                        (id !== '' ? 'Antrean dengan pasien ' + nama + ' berhasil dilengkapi' : result.eksekusi + ' antrean berhasil dilengkapi dari total ' + result.total + ' antrean') :
                        (id !== '' ? 'Antrean dengan pasien ' + nama + ' berhasil dilengkapi ulang & dikirim ke bpjs' : result.eksekusi + ' antrean berhasil dilengkapi ulang & dikirim ke bpjs dari total ' + result.total + ' antrean');
                    toastr.success(message);
                })
                .catch(xhr => {
                    let msg = xhr?.error || "Gagal melengkapi data antrean";
                    toastr.error(msg);
                })
                .finally(() => {
                    monitoring_loading_stop();
                    table.draw();
                    reloadBridgeLogTable();
                });
        }
    }

    function antreansync(booking = '') {
        let ids = [];
        if (booking === '') {
            $('.row-checkbox:checked').each(function() {
                ids.push($(this).val());
            });
        }
        const confirmtext = booking !== '' ? 'Apakah anda yakin ingin mengirim antrean dengan kode booking ' + booking + ' ?' : (ids.length > 0 ? 'Apakah anda yakin ingin mengirim ' + ids.length + ' antrean yang dipilih ke bpjs?' : 'Apakah anda yakin ingin mengirim antrean dengan filter tanggal ini ?');
        if (confirm(confirmtext)) {
            monitoring_loading_start();
            const url = "<?= base_url('antrian/antreansync') ?>";
            const datestart = $('#tglmulai').val();
            const dateend = $('#tglakhir').val();
            const bodyParams = {
                booking,
                datestart,
                dateend
            };
            if (ids.length > 0) {
                bodyParams.ids = ids.join(',');
            }
            fetch(url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded'
                    },
                    body: new URLSearchParams(bodyParams)
                })
                .then(async response => {
                    const data = await response.json();
                    if (!response.ok) {
                        throw data;
                    }
                    return data;
                })
                .then(result => {
                    const message = booking !== '' ? 'Antrean dengan kode booking ' + booking + ' berhasil dikirim ke bpjs' : result.eksekusi + ' antrean berhasil dikirim ke bpjs dari total ' + result.total + ' antrean';
                    toastr.success(message);
                })
                .catch(xhr => {
                    let msg = xhr?.error || "Gagal mengirim data antrean";
                    toastr.error(msg);
                })
                .finally(() => {
                    monitoring_loading_stop();
                    table.draw();
                    reloadBridgeLogTable();
                });
        }
    }

    function bridgeLogTable() {
        $('#bridgelogdata')
            .on('preXhr.dt', function() {
                monitoring_loading_start();
            })
            .on('xhr.dt error.dt', function() {
                monitoring_loading_stop();
            });

        bridgelogtable = $("#bridgelogdata").DataTable({
            dom: '<"container-fluid px-0"<"row align-items-center mb-2"<"col-md-3"l><"col-md-5"B><"col-md-4"f>>>rt<"container-fluid px-0"<"row align-items-center mt-2"<"col-md-5"i><"col-md-7"p>>>',
            processing: true,
            responsive: false,
            autoWidth: false,
            buttons: [{
                    extend: 'collection',
                    text: '<i class="fas fa-file-export mr-1"></i> Export',
                    className: 'btn btn-primary btn-xs rounded',
                    buttons: ['copyHtml5', 'excelHtml5', 'csvHtml5']
                },
                {
                    extend: 'colvis',
                    text: '<i class="fas fa-columns mr-1"></i> Kolom',
                    className: 'btn btn-xs btn-primary rounded'
                }
            ],
            ajax: {
                url: "<?= base_url('antrian/monitoringwaktuantrean_bridge_getdata') ?>",
                type: "POST",
                data: function(data) {
                    data.tglmulai = $('#tglmulai').val();
                    data.tglakhir = $('#tglakhir').val();
                    data.carabayar = $('#carabayar').val();
                    data.statussync = $('#statussync').val();
                },
                dataType: "json"
            },
            order: [
                [5, "desc"],
                [1, "asc"],
                [8, "asc"]
            ],
            lengthMenu: [
                [10, 25, 50, -1],
                [10, 25, 50, "All"]
            ],
            columns: [{
                    width: "55px"
                },
                {
                    width: "180px"
                },
                {
                    width: "100px"
                },
                {
                    width: "170px"
                },
                {
                    width: "110px"
                },
                {
                    width: "105px"
                },
                {
                    width: "120px"
                },
                {
                    width: "190px"
                },
                {
                    width: "110px"
                },
                {
                    width: "100px"
                },
                {
                    width: "140px"
                },
                {
                    width: "400px"
                },
                {
                    width: "400px"
                }
            ],
            columnDefs: [{
                    targets: [0, 6, 7, 8, 9, 10],
                    className: 'text-center align-top'
                },
                {
                    targets: [0, 11, 12],
                    orderable: false
                },
                {
                    targets: [11, 12],
                    searchable: false
                }
            ],
            initComplete: function() {
                if (!$('#bridgelogdata').parent().hasClass('monitoring-table-scroll')) {
                    $('#bridgelogdata').wrap('<div class="monitoring-table-scroll"></div>');
                }
                bridgelogtable.columns.adjust();
            }
        });
    }

    function reloadBridgeLogTable() {
        if (bridgelogtable) {
            bridgelogtable.ajax.reload(null, false);
        }
    }

    var apiservicelogtable;

    function apiServiceLogTable() {
        $('#apiservicelogdata')
            .on('preXhr.dt', function() {
                monitoring_loading_start();
            })
            .on('xhr.dt error.dt', function() {
                monitoring_loading_stop();
            });

        apiservicelogtable = $("#apiservicelogdata").DataTable({
            dom: '<"container-fluid px-0"<"row align-items-center mb-2"<"col-md-3"l><"col-md-5"B><"col-md-4"f>>>rt<"container-fluid px-0"<"row align-items-center mt-2"<"col-md-5"i><"col-md-7"p>>>',
            processing: true,
            serverSide: true,
            responsive: false,
            autoWidth: false,
            buttons: [{
                    extend: 'collection',
                    text: '<i class="fas fa-file-export mr-1"></i> Export',
                    className: 'btn btn-primary btn-xs rounded',
                    buttons: ['copyHtml5', 'excelHtml5', 'csvHtml5']
                },
                {
                    extend: 'colvis',
                    text: '<i class="fas fa-columns mr-1"></i> Kolom',
                    className: 'btn btn-xs btn-primary rounded'
                }
            ],
            ajax: {
                url: "<?= base_url('antrian/monitoringwaktuantrean_api_getdata') ?>",
                type: "POST",
                data: function(data) {
                    data.tglmulai = $('#tglmulai').val();
                    data.tglakhir = $('#tglakhir').val();
                    data.statussync = $('#statussync').val();
                },
                dataType: "json"
            },
            order: [
                [0, "desc"]
            ],
            columns: [{
                    width: "45px"
                },
                {
                    width: "200px"
                },
                {
                    width: "70px"
                },
                {
                    width: "90px"
                },
                {
                    width: "110px"
                },
                {
                    width: "110px"
                },
                {
                    width: "130px"
                },
                {
                    width: "200px"
                },
                {
                    width: "350px"
                },
                {
                    width: "350px"
                }
            ],
            columnDefs: [{
                    targets: [0, 2, 3, 4, 5, 6],
                    className: 'text-center align-top'
                },
                {
                    targets: [8, 9],
                    orderable: false,
                    searchable: false
                }
            ],
            initComplete: function() {
                if (!$('#apiservicelogdata').parent().hasClass('monitoring-table-scroll')) {
                    $('#apiservicelogdata').wrap('<div class="monitoring-table-scroll"></div>');
                }
                apiservicelogtable.columns.adjust();
            }
        });
    }

    function reloadApiServiceLogTable() {
        if (apiservicelogtable) {
            apiservicelogtable.ajax.reload(null, false);
        }
    }

    function updateStatsPanel(stats) {
        // 1. Update Booking Stats
        var total_rows = parseInt(stats.total_rows) || 0;
        var b_sukses = parseInt(stats.booking_sukses) || 0;
        var b_gagal = parseInt(stats.booking_gagal) || 0;
        var b_belum = parseInt(stats.booking_belum_sync) || 0;
        var b_tidak_ada = parseInt(stats.booking_tidak_ada) || 0;

        $('#stat-booking-total').text(total_rows);
        $('#stat-booking-sukses').text(b_sukses);
        $('#stat-booking-gagal').text(b_gagal);
        $('#stat-booking-belum').text(b_belum);
        $('#stat-booking-tidak-ada').text(b_tidak_ada);

        var pctBookingSukses = total_rows > 0 ? ((b_sukses / total_rows) * 100).toFixed(1) : '0.0';
        var pctBookingGagal = total_rows > 0 ? ((b_gagal / total_rows) * 100).toFixed(1) : '0.0';
        var pctBookingBelum = total_rows > 0 ? ((b_belum / total_rows) * 100).toFixed(1) : '0.0';
        var pctBookingTidakAda = total_rows > 0 ? ((b_tidak_ada / total_rows) * 100).toFixed(1) : '0.0';

        $('#stat-booking-sukses-pct').text('(' + pctBookingSukses + '%)');
        $('#stat-booking-gagal-pct').text('(' + pctBookingGagal + '%)');
        $('#stat-booking-belum-pct').text('(' + pctBookingBelum + '%)');
        $('#stat-booking-tidak-ada-pct').text('(' + pctBookingTidakAda + '%)');

        // 2. Update Tasks 1-7 Stats
        for (var i = 1; i <= 7; i++) {
            var t_total = parseInt(stats['t' + i + '_total']) || 0;
            var t_sukses = parseInt(stats['t' + i + '_sukses']) || 0;
            var t_gagal = parseInt(stats['t' + i + '_gagal']) || 0;
            var t_belum = parseInt(stats['t' + i + '_belum_sync']) || 0;

            $('#stat-t' + i + '-total').text(t_total);
            $('#stat-t' + i + '-sukses').text(t_sukses);
            $('#stat-t' + i + '-gagal').text(t_gagal);
            $('#stat-t' + i + '-belum').text(t_belum);

            var pctSukses = t_total > 0 ? ((t_sukses / t_total) * 100).toFixed(1) : '0.0';
            var pctGagal = t_total > 0 ? ((t_gagal / t_total) * 100).toFixed(1) : '0.0';
            var pctBelum = t_total > 0 ? ((t_belum / t_total) * 100).toFixed(1) : '0.0';

            $('#stat-t' + i + '-sukses-pct').text('(' + pctSukses + '%)');
            $('#stat-t' + i + '-gagal-pct').text('(' + pctGagal + '%)');
            $('#stat-t' + i + '-belum-pct').text('(' + pctBelum + '%)');
        }
    }
</script>
<?= $this->endSection() ?>