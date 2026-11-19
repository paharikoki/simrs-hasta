<?php
$tglMulaiVclaim = $tglMulaiVclaim ?? date('d-m-Y', strtotime('-7 days'));
$tglAkhirVclaim = $tglAkhirVclaim ?? date('d-m-Y');
$method = $method ?? '';
$status = $status ?? '';
$keyword = $keyword ?? '';
?>
<style>
    .vclaim-log-monitor .bridge-log-code {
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

    .vclaim-log-monitor #table-vclaim-log {
        margin-bottom: 0 !important;
        min-width: 2220px;
        table-layout: fixed;
        width: 2220px !important;
    }

    .vclaim-log-monitor .vclaim-table-wrap {
        background: #fff;
        overflow: visible;
    }

    .vclaim-log-monitor .vclaim-table-scroll {
        overflow-x: auto;
        overflow-y: hidden;
        width: 100%;
    }

    .vclaim-log-monitor #table-vclaim-log thead th,
    .vclaim-log-monitor #table-vclaim-log tfoot th {
        font-size: .72rem;
        letter-spacing: .03em;
        text-transform: uppercase;
        vertical-align: middle;
        white-space: nowrap;
    }

    .vclaim-log-monitor #table-vclaim-log tbody td {
        font-size: .8rem;
        vertical-align: top;
    }
</style>
<div class="vclaim-log-monitor">
    <div class="card">
        <form method="post">
            <div class="card-body" style="background-color: #F4F6F6;">
                <div class="row align-items-center">
                    <label class="col-sm-2 col-form-label my-label">Tanggal Log</label>
                    <div class="col-sm-2">
                        <?= text_date('tglmulaivclaim', $tglMulaiVclaim, '20', 'tgl-format', '[dd-mm-yyyy]') ?>
                    </div>
                    <div class="col-sm-1 text-center">sampai</div>
                    <div class="col-sm-2">
                        <?= text_date('tglakhirvclaim', $tglAkhirVclaim, '20', 'tgl-format', '[dd-mm-yyyy]') ?>
                    </div>
                    <div class="col-sm-2">
                        <select name="method" id="methodvclaim" class="form-control form-control-sm">
                            <option value="">Semua Aksi</option>
                            <option value="SAVE" <?= $method === 'SAVE' ? 'selected' : '' ?>>SAVE</option>
                            <option value="UPDATE" <?= $method === 'UPDATE' ? 'selected' : '' ?>>UPDATE</option>
                            <option value="DELETE" <?= $method === 'DELETE' ? 'selected' : '' ?>>DELETE</option>
                        </select>
                    </div>
                    <div class="col-sm-2">
                        <select name="status" id="statusvclaim" class="form-control form-control-sm">
                            <option value="">Semua Status</option>
                            <option value="1" <?= $status === '1' ? 'selected' : '' ?>>Sukses</option>
                            <option value="0" <?= $status === '0' ? 'selected' : '' ?>>Gagal</option>
                        </select>
                    </div>
                    <div class="col-sm-1">
                        <button type="submit" class="btn btn-sm btn-primary w-100"><i class="fas fa-search"></i> Cari</button>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <div class="vclaim-table-wrap">
        <table id="table-vclaim-log" class="table table-bordered table-striped table-hover server-side-table" width="100%">
            <thead class="bg-gradient-lightblue">
                <tr>
                    <th width="4%">No</th>
                    <th width="9%">Waktu</th>
                    <th width="8%">No. RM</th>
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
            <tfoot class="bg-gradient-lightblue">
                <tr>
                    <th>No</th>
                    <th>Waktu</th>
                    <th>No. RM</th>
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
<script>
    function vclaimExportFormat(data) {
        return $('<div>').html(data == null ? '' : data).text().trim();
    }

    function vclaimDisplayDate(value) {
        if (!value) return value;
        const match = value.match(/^(\d{4})-(\d{2})-(\d{2})$/);
        if (match) return `${match[3]}-${match[2]}-${match[1]}`;
        return value;
    }

    $(document).ready(function () {
        const storedMulai = vclaimDisplayDate(localStorage.getItem('tglmulaivclaim'));
        const storedAkhir = vclaimDisplayDate(localStorage.getItem('tglakhirvclaim'));
        const storedTgl = vclaimDisplayDate(localStorage.getItem('tglvclaim'));

        if (storedMulai) $('#tglmulaivclaim').val(storedMulai);
        if (storedAkhir) $('#tglakhirvclaim').val(storedAkhir);
        if (!storedMulai && !storedAkhir && storedTgl) {
            $('#tglmulaivclaim').val(storedTgl);
            $('#tglakhirvclaim').val(storedTgl);
        }

        initDatepicker({ fromSel: '#tglmulaivclaim', toSel: '#tglakhirvclaim', yearRange: '-100:+1' });

        const vclaimLogTable = $('#table-vclaim-log').DataTable({
            dom: '<"container-fluid px-0"<"row align-items-center mb-2"<"col-md-3"l><"col-md-5"B><"col-md-4"f>>>rt<"container-fluid px-0"<"row align-items-center mt-2"<"col-md-5"i><"col-md-7"p>>>',
            processing: true,
            responsive: false,
            autoWidth: false,
            ajax: {
                url: '<?= base_url('bpjsvclaim/log_vclaim_data') ?>',
                type: 'POST',
                beforeSend: function () {
                    if (typeof loading_start === 'function') {
                        loading_start();
                    }
                },
                data: function (data) {
                    data.tglmulaivclaim = $('#tglmulaivclaim').val();
                    data.tglakhirvclaim = $('#tglakhirvclaim').val();
                    data.method = $('#methodvclaim').val();
                    data.status = $('#statusvclaim').val();
                },
                dataType: 'json',
                dataSrc: function (json) {
                    return json && Array.isArray(json.data) ? json.data : [];
                },
                error: function () {
                    $('#table-vclaim-log_processing').hide();
                },
                complete: function () {
                    if (typeof loading_stop === 'function') {
                        loading_stop();
                    }
                }
            },
            order: [[1, 'desc']],
            lengthMenu: [[10, 25, 50, -1], [10, 25, 50, 'All']],
            columns: [
                { width: '40px' },
                { width: '115px' },
                { width: '100px' },
                { width: '120px' },
                { width: '55px' },
                { width: '120px' },
                { width: '75px' },
                { width: '55px' },
                { width: '115px' },
                { width: '110px' },
                { width: '110px' },
                { width: '70px' },
                { width: '400px' },
                { width: '400px' },
                { width: '240px' }
            ],
            buttons: [
                {
                    extend: 'collection',
                    text: '<i class="fas fa-file-export mr-1"></i> Export',
                    className: 'btn btn-primary btn-xs rounded',
                    buttons: [
                        { extend: 'copyHtml5', exportOptions: { format: { body: vclaimExportFormat } } },
                        { extend: 'excelHtml5', exportOptions: { format: { body: vclaimExportFormat } } },
                        { extend: 'csvHtml5', exportOptions: { format: { body: vclaimExportFormat } } }
                    ]
                },
                {
                    extend: 'colvis',
                    text : '<i class="fas fa-columns mr-1"></i> Kolom',
                    className: 'btn btn-xs btn-primary rounded'
                }
            ],
            columnDefs: [
                { targets: [0, 4, 6, 7], className: 'text-center align-top' },
                { targets: [12, 13, 14], orderable: false, searchable: false }
            ]
        });

        if (!$('#table-vclaim-log').parent().hasClass('vclaim-table-scroll')) {
            $('#table-vclaim-log').wrap('<div class="vclaim-table-scroll"></div>');
        }
    });
</script>
