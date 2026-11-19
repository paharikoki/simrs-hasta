<?php
$tglStart = date('Y-m-d', strtotime('-7 days'));
$tglEnd = date('Y-m-d');
?>
<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<style>
    .vclaim-log-page .filter-grid {
        display: flex;
        flex-wrap: wrap;
        gap: 8px 12px;
        align-items: flex-end;
    }

    .vclaim-log-page .filter-field {
        width: 190px;
        max-width: 100%;
    }

    .vclaim-log-page .filter-keyword {
        width: 300px;
        max-width: 100%;
    }

    .vclaim-log-page #table-vclaim-log {
        table-layout: fixed;
    }

    .vclaim-log-page #table-vclaim-log thead th,
    .vclaim-log-page #table-vclaim-log tfoot th {
        background: #f4f6f9;
        color: #212529;
        border-color: #dbe4ee;
        font-size: .72rem;
        letter-spacing: .03em;
        text-transform: uppercase;
        vertical-align: middle;
        white-space: nowrap;
    }

    .vclaim-log-page #table-vclaim-log tbody td {
        font-size: .8rem;
        vertical-align: top;
    }

    .vclaim-log-page .bridge-log-code {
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

    .vclaim-log-page .dt-buttons {
        display: flex;
        flex-wrap: wrap;
        gap: 5px;
        justify-content: center;
    }

    .vclaim-log-page .dataTables_filter input {
        min-width: 230px;
    }
</style>
<section class="content">
    <div class="vclaim-log-page">
        <div class="card card-outline card-info">
            <div class="card-body">
                <form id="form-filter-log">
                    <div class="filter-grid">
                        <div class="filter-field"><?= text_date('tgl_start', $tglStart, '12', '', '[Tanggal Awal]'); ?></div>
                        <div class="filter-field"><?= text_date('tgl_end', $tglEnd, '12', '', '[Tanggal Akhir]'); ?></div>
                        <div class="filter-field">
                            <select name="method" id="method" class="form-control form-control-sm">
                                <option value="">Semua Aksi</option>
                                <option value="SAVE">SAVE</option>
                                <option value="UPDATE">UPDATE</option>
                                <option value="DELETE">DELETE</option>
                            </select>
                        </div>
                        <div class="filter-field">
                            <select name="status" id="status" class="form-control form-control-sm">
                                <option value="">Semua Status</option>
                                <option value="1">Sukses</option>
                                <option value="0">Gagal</option>
                            </select>
                        </div>
                        <div class="filter-keyword">
                            <input type="text" name="keyword" id="keyword" class="form-control form-control-sm" placeholder="SEP / kartu / rujukan / nama pasien">
                        </div>
                        <div>
                            <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-search mr-1"></i> Filter</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="card card-outline card-secondary">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-code mr-1"></i> Payload & Response VClaim</h3>
            </div>
            <div class="card-body">
                <table id="table-vclaim-log" class="table table-bordered table-striped table-hover" width="100%">
                    <thead>
                        <tr>
                            <th width="4%">No</th>
                            <th width="9%">Waktu</th>
                            <th width="12%">Nama Pasien</th>
                            <th width="7%">Aksi</th>
                            <th width="13%">Endpoint</th>
                            <th width="7%">Status</th>
                            <th width="6%">Durasi</th>
                            <th width="10%">No. SEP</th>
                            <th width="9%">No. Kartu</th>
                            <th width="9%">No. Surat</th>
                            <th width="8%">User</th>
                            <th width="15%">Payload</th>
                            <th width="15%">Response</th>
                            <th width="12%">Error</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                    <tfoot>
                        <tr>
                            <th>No</th>
                            <th>Waktu</th>
                            <th>Nama Pasien</th>
                            <th>Aksi</th>
                            <th>Endpoint</th>
                            <th>Status</th>
                            <th>Durasi</th>
                            <th>No. SEP</th>
                            <th>No. Kartu</th>
                            <th>No. Surat</th>
                            <th>User</th>
                            <th>Payload</th>
                            <th>Response</th>
                            <th>Error</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
<?= $this->section('add_script') ?>
<script>
    let vclaimLogTable;

    function exportFormat(data) {
        return $('<div>').html(data == null ? '' : data).text().trim();
    }

    function loadLogTable() {
        if (vclaimLogTable) {
            vclaimLogTable.ajax.reload(null, false);
            return;
        }

        vclaimLogTable = $('#table-vclaim-log').DataTable({
            dom: '<"container-fluid px-0"<"row align-items-center mb-2"<"col-md-3"l><"col-md-5"B><"col-md-4"f>>>rt<"container-fluid px-0"<"row align-items-center mt-2"<"col-md-5"i><"col-md-7"p>>>',
            processing: true,
            responsive: false,
            autoWidth: false,
            ajax: {
                url: '<?= base_url('bpjsvclaim/log_vclaim_data') ?>',
                type: 'POST',
                data: function (data) {
                    const formData = $('#form-filter-log').serializeArray();
                    formData.forEach(function (item) {
                        data[item.name] = item.value;
                    });
                },
                dataType: 'json'
            },
            order: [[1, 'desc']],
            lengthMenu: [[10, 25, 50, -1], [10, 25, 50, 'All']],
            buttons: [
                {
                    extend: 'collection',
                    text: '<i class="fas fa-file-export mr-1"></i> Export',
                    className: 'btn btn-primary btn-xs rounded',
                    buttons: [
                        {
                            extend: 'copyHtml5',
                            exportOptions: { format: { body: exportFormat } }
                        },
                        {
                            extend: 'excelHtml5',
                            exportOptions: { format: { body: exportFormat } }
                        },
                        {
                            extend: 'csvHtml5',
                            exportOptions: { format: { body: exportFormat } }
                        }
                    ]
                },
                {
                    extend: 'colvis',
                    text : '<i class="fas fa-columns mr-1"></i> Kolom',
                    className: 'btn btn-xs btn-primary rounded'
                }
            ],
            columnDefs: [
                { targets: [0, 3, 5, 6], className: 'text-center align-top' },
                { targets: [11, 12, 13], orderable: false, searchable: false }
            ]
        });
    }

    $(document).ready(function () {
        $('#tgl_start, #tgl_end').datepicker({
            format: 'yyyy-mm-dd',
            autoclose: true
        });

        loadLogTable();

        $('#form-filter-log').on('submit', function (e) {
            e.preventDefault();
            loadLogTable();
        });
    });
</script>
<?= $this->endSection() ?>
