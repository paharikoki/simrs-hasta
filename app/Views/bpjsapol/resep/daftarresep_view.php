<?php
use App\Helpers\BpjsHelper;

$helper = new BpjsHelper();
?>
<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<link href="<?= CSS_URL ?>spinner-overlay.css" rel="stylesheet" type="text/css">
<section class="content">
    <div class="card card-outline card-info">
        <div id="overlay">
            <div class="w-100 d-flex justify-content-center align-items-center">
                <div class="spinner"></div>
            </div>
        </div>
        <div class="card-header">
            <h3 class="card-title">Daftar Resep APOL</h3>
        </div>
        <div class="card-body">
            <form id="formDaftarResep" method="post">
                <div class="row">
                    <div class="col-md-2">
                        <label>Kode PPK</label>
                        <?= $helper->text_('kdppk', esc(KODE_BPJS ?? ''), '20', '', 'Kode PPK') ?>
                    </div>
                    <div class="col-md-2">
                        <label>Jenis Obat</label>
                        <?= $helper->select_keyval('jenis_obat', '1', $helper->jenis_obat_apol(false), '', 'Jenis Obat') ?>
                    </div>
                    <div class="col-md-2">
                        <label>Tanggal Bridge</label>
                        <?= $helper->select_keyval('jenis_tanggal_bridge', 'TGLPELSJP', $helper->tanggal_bridge_resep_apol(), '', 'Tanggal Bridge') ?>
                    </div>
                    <div class="col-md-2">
                        <label>Mulai</label>
                        <?= $helper->text_date('tgl_mulai', 'tgl_mulai', date('d-m-Y'), '10', 'tgl-format', '[Tgl Mulai]') ?>
                    </div>
                    <div class="col-md-2">
                        <label>Akhir</label>
                        <?= $helper->text_date('tgl_akhir', 'tgl_akhir', date('d-m-Y'), '10', 'tgl-format', '[Tgl Akhir]') ?>
                    </div>
                </div>
                <div class="row mt-2">
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="button" class="btn btn-sm btn-info btn-block" id="btnCariSimrs">
                            <i class="fa fa-database"></i> SIMRS
                        </button>
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="button" class="btn btn-sm btn-primary btn-block" id="btnCariBridge">
                            <i class="fa fa-cloud-download-alt"></i> BPJS
                        </button>
                    </div>
                </div>
            </form>

            <ul class="nav nav-tabs mt-4" id="tabDaftarResep" role="tablist">
                <li class="nav-item">
                    <a class="nav-link active" id="tab-simrs" data-toggle="pill" href="#pane-simrs" role="tab">SIMRS</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="tab-bridge" data-toggle="pill" href="#pane-bridge" role="tab">BPJS APOL</a>
                </li>
            </ul>
            <div class="tab-content pt-3">
                <div class="tab-pane fade show active" id="pane-simrs" role="tabpanel">
                    <table class="table table-bordered table-striped table-hover" id="tabelSimrs" style="width:100%">
                        <thead class="bg-gradient-cyan">
                            <tr>
                                <th>No</th>
                                <th>Aksi</th>
                                <th>ID Billing</th>
                                <th>No Resep</th>
                                <th>No Nota</th>
                                <th>No SEP</th>
                                <th>No RM</th>
                                <th>Pasien</th>
                                <th>Unit</th>
                                <th>Rawat</th>
                                <th>Status Jual</th>
                                <th>Total APOL</th>
                                <th>Status APOL</th>
                                <th>No Apotik</th>
                                <th>Tgl Penjualan</th>
                                <th>Tgl Kirim</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
                <div class="tab-pane fade" id="pane-bridge" role="tabpanel">
                    <table class="table table-bordered table-striped table-hover" id="tabelBridge" style="width:100%">
                        <thead class="bg-gradient-cyan">
                            <tr>
                                <th>No</th>
                                <th>No Resep</th>
                                <th>No Apotik</th>
                                <th>No SEP</th>
                                <th>No Kartu</th>
                                <th>Nama</th>
                                <th>Tgl Entry</th>
                                <th>Tgl Resep</th>
                                <th>Tgl Pelayanan</th>
                                <th>Jenis</th>
                                <th>Biaya Tag</th>
                                <th>Biaya Ver</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="modal fade" id="modalDetailApol" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header py-2">
                <h5 class="modal-title">Detail Item APOL SIMRS</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <table class="table table-bordered table-striped table-hover" id="tabelDetailSimrs" style="width:100%">
                        <thead class="bg-gradient-cyan">
                            <tr>
                                <th>No</th>
                                <th>Kode SIMRS</th>
                                <th>Kode BPJS</th>
                                <th>Obat</th>
                                <th>Satuan</th>
                                <th>Jumlah</th>
                                <th>Jumlah APOL</th>
                                <th>Harga</th>
                                <th>Harga BPJS</th>
                                <th>Total</th>
                                <th>Total APOL</th>
                                <th>Total BPJS</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                        <tfoot>
                            <tr>
                                <th colspan="9" class="text-right">Total</th>
                                <th class="text-right"></th>
                                <th class="text-right"></th>
                                <th class="text-right"></th>
                            </tr>
                        </tfoot>
                    </table>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('add_script') ?>
<script src="<?= JS_URL ?>helper.farmasi.js"></script>
<script>
let tabelBridge;
let tabelSimrs;
let tabelDetailSimrs;

$(document).ready(function() {
    initDatepicker({
        fromSel: '#tgl_mulai',
        toSel: '#tgl_akhir'
    });

    tabelSimrs = $('#tabelSimrs').DataTable({
        data: [],
        scrollX: true,
        columns: [
            { data: null, render: (data, type, row, meta) => meta.row + 1 },
            { data: null, orderable: false, render: renderAksiSimrs },
            { data: 'ID_BILLING_OBAT', defaultContent: '' },
            { data: 'NORESEP', defaultContent: '' },
            { data: 'NOTRX_PENJUALAN', defaultContent: '' },
            { data: 'NO_SEP', defaultContent: '' },
            { data: 'NOMR', defaultContent: '' },
            { data: 'PASIEN', defaultContent: '' },
            { data: 'UNIT_ASAL', defaultContent: '' },
            { data: 'JENIS_RAWAT_LABEL', defaultContent: '' },
            { data: 'STATUS_PENJUALAN', defaultContent: '' },
            { data: 'TOTAL_APOL', render: data => formatAngkaApol(data) },
            { data: 'APOL_STATUS', render: data => labelStatusApol(data) },
            { data: 'NOAPOTIK_APOL', defaultContent: '' },
            { data: 'TGL_PENJUALAN', defaultContent: '' },
            { data: 'APOL_SENT_AT', defaultContent: '' }
        ],
        order: [[14, 'desc']]
    });

    tabelBridge = $('#tabelBridge').DataTable({
        data: [],
        scrollX: true,
        columns: [
            { data: null, render: (data, type, row, meta) => meta.row + 1 },
            { data: 'NORESEP', defaultContent: '' },
            { data: 'NOAPOTIK', defaultContent: '' },
            { data: 'NOSEP_KUNJUNGAN', defaultContent: '' },
            { data: 'NOKARTU', defaultContent: '' },
            { data: 'NAMA', defaultContent: '' },
            { data: 'TGLENTRY', defaultContent: '' },
            { data: 'TGLRESEP', defaultContent: '' },
            { data: 'TGLPELRSP', defaultContent: '' },
            { data: 'KDJNSOBAT', render: data => labelJenisObat(data) },
            { data: 'BYTAGRSP', render: data => formatAngkaApol(data) },
            { data: 'BYVERRSP', render: data => formatAngkaApol(data) }
        ],
        order: [[8, 'desc']]
    });

    tabelDetailSimrs = $('#tabelDetailSimrs').DataTable({
        data: [],
        scrollX: true,
        columns: [
            { data: null, render: (data, type, row, meta) => meta.row + 1 },
            { data: 'KODE_SIMRS', defaultContent: '' },
            { data: 'KODEBPJS_OBAT', defaultContent: '' },
            { data: 'NAMA_OBAT', defaultContent: '' },
            { data: 'SATUAN', defaultContent: '' },
            { data: 'JUMLAH', render: data => formatAngkaApol(data) },
            { data: 'JUMLAH_APOL', render: data => formatAngkaApol(data) },
            { data: 'HARGA', render: data => formatAngkaApol(data) },
            { data: 'HARGA_BPJS', render: data => formatAngkaApol(data) },
            { data: 'TOTAL', render: data => formatAngkaApol(data) },
            { data: 'TOTAL_APOL', render: data => formatAngkaApol(data) },
            { data: 'TOTAL_BPJS', render: data => formatAngkaApol(data) }
        ],
        footerCallback: function() {
            const api = this.api();
            const total = sumDataTableColumn(api.column(9, { search: 'applied' }).data().toArray());
            const totalApol = sumDataTableColumn(api.column(10, { search: 'applied' }).data().toArray());
            const totalBpjs = sumDataTableColumn(api.column(11, { search: 'applied' }).data().toArray());
            $(api.column(9).footer()).html(formatAngkaApol(total));
            $(api.column(10).footer()).html(formatAngkaApol(totalApol));
            $(api.column(11).footer()).html(formatAngkaApol(totalBpjs));
        }
    });

    $('#btnCariBridge').on('click', loadBridge);
    $('#btnCariSimrs').on('click', loadSimrs);
    $('#tabelSimrs').on('click', '.btn-detail-apol', function() {
        loadDetailSimrs($(this).data('id'));
    });
    $('#tabelSimrs').on('click', '.btn-kirim-apol', function() {
        prosesResepApol("<?= base_url('bpjsapol/resep_kirim') ?>", $(this).data('id'), 'Kirim resep ini ke APOL?');
    });
    $('#tabelSimrs').on('click', '.btn-hapus-apol', function() {
        prosesResepApol("<?= base_url('bpjsapol/resep_hapus') ?>", $(this).data('id'), 'Hapus resep ini dari APOL?');
    });
    loadSimrs();
});

function getBaseFormData() {
    const fd = new FormData();
    fd.append('jenis_obat', $('#jenis_obat').val());
    fd.append('tgl_mulai', apolDateToIso($('#tgl_mulai').val()));
    fd.append('tgl_akhir', apolDateToIso($('#tgl_akhir').val()));
    return fd;
}

function loadBridge() {
    const fd = getBaseFormData();
    fd.append('kdppk', $('#kdppk').val());
    fd.append('jenis_tanggal', $('#jenis_tanggal_bridge').val());
    loading_start();
    postFetch("<?= base_url('bpjsapol/daftarresep_bridge_data') ?>", fd)
        .then(response => {
            $('#tab-bridge').tab('show');
            tabelBridge.clear().rows.add(response.data || []).draw();
            toastr.success('Data bridge APOL ditemukan: ' + (response.jumlahdata || 0));
        })
        .catch(error => {
            tabelBridge.clear().draw();
            toastr.error(error?.error || error?.message || 'Gagal mengambil daftar resep bridge');
        })
        .finally(() => loading_stop());
}

function loadSimrs() {
    const fd = getBaseFormData();
    loading_start();
    postFetch("<?= base_url('bpjsapol/daftarresep_simrs_data') ?>", fd)
        .then(response => {
            $('#tab-simrs').tab('show');
            tabelSimrs.clear().rows.add(response.data || []).draw();
            toastr.success('Data SIMRS ditemukan: ' + (response.jumlahdata || 0));
        })
        .catch(error => {
            tabelSimrs.clear().draw();
            toastr.error(error?.error || error?.message || 'Gagal mengambil daftar resep SIMRS');
        })
        .finally(() => loading_stop());
}

function loadDetailSimrs(idBilling) {
    loading_start();
    postFetch("<?= base_url('bpjsapol/daftarresep_simrs_detail_data') ?>", new URLSearchParams({ id_billing_obat: idBilling }))
        .then(response => {
            tabelDetailSimrs.clear().rows.add(response.data || []).draw();
            $('#modalDetailApol').modal({backdrop: 'static', keyboard: false});
            setTimeout(() => tabelDetailSimrs.columns.adjust(), 200);
        })
        .catch(error => {
            tabelDetailSimrs.clear().draw();
            toastr.error(error?.error || error?.message || 'Gagal mengambil detail APOL SIMRS');
        })
        .finally(() => loading_stop());
}

function prosesResepApol(url, idBilling, confirmText) {
    if (!confirm(confirmText)) return;
    const fd = new FormData();
    fd.append('id_billing_obat', idBilling);
    loading_start();
    postFetch(url, fd)
        .then(response => {
            toastr.success(response.message);
            if (response.no_apotik) {
                toastr.info('No Apotik: ' + response.no_apotik);
            }
            loadSimrs();
        })
        .catch(error => {
            toastr.error(error?.error || error?.message || 'Gagal memproses resep APOL');
        })
        .finally(() => loading_stop());
}

function renderAksiSimrs(data, type, row) {
    if (type !== 'display') return '';
    const id = row.ID_BILLING_OBAT || '';
    const status = row.APOL_STATUS || '';
    const canDelete = status === 'success';
    return `
        <button type="button" class="btn btn-xs btn-info btn-detail-apol" data-id="${id}" title="Detail APOL"><i class="fa fa-list"></i></button>
        <button type="button" class="btn btn-xs btn-success btn-kirim-apol" data-id="${id}" title="Kirim APOL"><i class="fa fa-paper-plane"></i></button>
        <button type="button" class="btn btn-xs btn-warning btn-hapus-apol" data-id="${id}" title="Hapus APOL" ${canDelete ? '' : 'disabled'}><i class="fa fa-trash"></i></button>
    `;
}

function labelJenisObat(value) {
    const labels = {
        '0': 'Semua',
        '1': 'PRB',
        '2': 'Kronis',
        '3': 'Kemoterapi'
    };
    return labels[String(value)] || (value || '');
}

function labelStatusApol(value) {
    const labels = {
        success: '<span class="badge badge-success">Success</span>',
        failed: '<span class="badge badge-danger">Failed</span>',
        deleted: '<span class="badge badge-secondary">Deleted</span>',
        delete_failed: '<span class="badge badge-warning">Delete Failed</span>'
    };
    return labels[value] || (value || '');
}

function formatAngkaApol(angka) {
    let num = parseFloat(angka) || 0;
    return num.toLocaleString('id-ID', {
        minimumFractionDigits: 0,
        maximumFractionDigits: 2
    });
}

function parseApolNumber(value) {
    if (typeof value === 'number') return value;
    if (!value) return 0;
    let cleaned = String(value).replace(/<[^>]*>/g, '').trim();
    if (cleaned.includes(',') && cleaned.includes('.')) {
        cleaned = cleaned.replace(/\./g, '').replace(',', '.');
    } else if (cleaned.includes(',')) {
        cleaned = cleaned.replace(',', '.');
    }
    return parseFloat(cleaned) || 0;
}

function sumDataTableColumn(values) {
    return (values || []).reduce((total, value) => total + parseApolNumber(value), 0);
}

function apolDateToIso(value) {
    if (!value) return '';
    if (/^\d{4}-\d{2}-\d{2}$/.test(value)) return value;
    const parts = value.split('-');
    if (parts.length === 3) {
        return parts[2] + '-' + parts[1] + '-' + parts[0];
    }
    return value;
}

function loading_start() {
    document.getElementById("overlay").style.display = "flex";
}

function loading_stop() {
    document.getElementById("overlay").style.display = "none";
}
</script>
<?= $this->endSection() ?>
