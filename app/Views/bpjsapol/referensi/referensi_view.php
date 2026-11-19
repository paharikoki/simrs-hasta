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
            <h3 class="card-title">Referensi BPJS APOL</h3>
        </div>
        <div class="card-body">
            <ul class="nav nav-tabs" id="tabReferensiApol" role="tablist">
                <li class="nav-item"><a class="nav-link active" data-toggle="pill" href="#pane-dpho" role="tab">DPHO</a></li>
                <li class="nav-item"><a class="nav-link" data-toggle="pill" href="#pane-poli" role="tab">Poli</a></li>
                <li class="nav-item"><a class="nav-link" data-toggle="pill" href="#pane-ppk" role="tab">PPK</a></li>
                <li class="nav-item"><a class="nav-link" data-toggle="pill" href="#pane-setting" role="tab">Setting Apotek</a></li>
                <li class="nav-item"><a class="nav-link" data-toggle="pill" href="#pane-spesialistik" role="tab">Spesialistik</a></li>
                <li class="nav-item"><a class="nav-link" data-toggle="pill" href="#pane-obat" role="tab">Obat</a></li>
            </ul>

            <div class="tab-content pt-3">
                <div class="tab-pane fade show active" id="pane-dpho" role="tabpanel">
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label>Filter DPHO</label>
                            <?= $helper->text_('filterDpho', '', '100', '', 'Kode, nama obat, generik, atau obat SIMRS') ?>
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <button class="btn btn-sm btn-primary btn-block" type="button" id="btnCariDpho"><i class="fa fa-search"></i> Cari</button>
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <button class="btn btn-sm btn-secondary btn-block" type="button" id="btnResetDpho"><i class="fa fa-undo"></i> Reset</button>
                        </div>
                    </div>
                    <div class="mb-3">
                        <button class="btn btn-sm btn-info" type="button" id="btnLoadDpho"><i class="fa fa-sync"></i> Ambil BPJS</button>
                        <button class="btn btn-sm btn-info" type="button" id="btnLoadDphoLokal"><i class="fa fa-database"></i> Ambil SIMRS</button>
                        <button class="btn btn-sm btn-success" type="button" id="btnSimpanDpho"><i class="fa fa-save"></i> Sinkron BPJS ke SIMRS</button>
                        <button class="btn btn-sm btn-warning" type="button" id="btnSimpanUlangDpho"><i class="fa fa-save"></i> Sinkron & Hapus Obat Usang</button>
                    </div>

                    <ul class="nav nav-tabs" id="tabDphoSource" role="tablist">
                        <li class="nav-item"><a class="nav-link active" data-toggle="pill" href="#pane-dpho-bpjs" role="tab">BPJS</a></li>
                        <li class="nav-item"><a class="nav-link" data-toggle="pill" href="#pane-dpho-lokal" role="tab">SIMRS</a></li>
                    </ul>
                    <div class="tab-content pt-3">
                        <div class="tab-pane fade show active" id="pane-dpho-bpjs" role="tabpanel">
                            <table class="table table-bordered table-striped table-hover" id="tabelDphoServer" style="width:100%">
                                <thead class="bg-gradient-cyan">
                                    <tr>
                                        <th>No</th>
                                        <th>Kode Obat</th>
                                        <th>Nama Obat</th>
                                        <th>PRB</th>
                                        <th>Kronis</th>
                                        <th>Kemoterapi</th>
                                        <th>Harga</th>
                                        <th>Restriksi</th>
                                        <th>Generik</th>
                                        <th>Aktif</th>
                                        <th>Sedia</th>
                                        <th>Stok</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                        <div class="tab-pane fade" id="pane-dpho-lokal" role="tabpanel">
                            <table class="table table-bordered table-striped table-hover" id="tabelDphoLokal" style="width:100%">
                                <thead class="bg-gradient-cyan">
                                    <tr>
                                        <th>No</th>
                                        <th>Kode Obat</th>
                                        <th>Nama Obat</th>
                                        <th>Obat SIMRS</th>
                                        <th>Tanggal Update</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="tab-pane fade" id="pane-poli" role="tabpanel">
                    <form id="formPoli" class="row mb-3">
                        <div class="col-md-4">
                            <label>Kode / Nama Poli</label>
                            <?= $helper->text_('parameter', '', '100', '', 'Kode / Nama Poli', 'id="parameter_poli"') ?>
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <button type="submit" class="btn btn-sm btn-primary btn-block"><i class="fa fa-search"></i> Cari</button>
                        </div>
                    </form>
                    <table class="table table-bordered table-striped table-hover" id="tabelPoli" style="width:100%">
                        <thead class="bg-gradient-cyan">
                            <tr>
                                <th>No</th>
                                <th>Kode</th>
                                <th>Nama</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>

                <div class="tab-pane fade" id="pane-ppk" role="tabpanel">
                    <form id="formPpk" class="row mb-3">
                        <div class="col-md-2">
                            <label>Jenis Faskes</label>
                            <?= $helper->select_keyval('jenis', '2', $helper->jenis_faskes_apol(), '', 'Jenis Faskes') ?>
                        </div>
                        <div class="col-md-4">
                            <label>Nama Faskes</label>
                            <?= $helper->text_('parameter', '', '100', '', 'Nama Faskes', 'id="parameter_ppk"') ?>
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <button type="submit" class="btn btn-sm btn-primary btn-block"><i class="fa fa-search"></i> Cari</button>
                        </div>
                    </form>
                    <table class="table table-bordered table-striped table-hover" id="tabelPpk" style="width:100%">
                        <thead class="bg-gradient-cyan">
                            <tr>
                                <th>No</th>
                                <th>Kode</th>
                                <th>Nama</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>

                <div class="tab-pane fade" id="pane-setting" role="tabpanel">
                    <form id="formSetting" class="row mb-3">
                        <div class="col-md-4">
                            <label>Kode Apotek</label>
                            <?= $helper->text_('kode', esc($kode_apotek ?? ''), '20', '', 'Kode Apotek') ?>
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <button type="submit" class="btn btn-sm btn-primary btn-block"><i class="fa fa-search"></i> Cari</button>
                        </div>
                    </form>
                    <table class="table table-bordered table-striped" id="tabelSetting" style="width:100%">
                        <tbody></tbody>
                    </table>
                </div>

                <div class="tab-pane fade" id="pane-spesialistik" role="tabpanel">
                    <div class="mb-3">
                        <button type="button" class="btn btn-sm btn-primary" id="btnSpesialistik"><i class="fa fa-sync"></i> Ambil Data</button>
                    </div>
                    <table class="table table-bordered table-striped table-hover" id="tabelSpesialistik" style="width:100%">
                        <thead class="bg-gradient-cyan">
                            <tr>
                                <th>No</th>
                                <th>Kode</th>
                                <th>Nama</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>

                <div class="tab-pane fade" id="pane-obat" role="tabpanel">
                    <form id="formObat" class="row mb-3">
                        <div class="col-md-2">
                            <label>Jenis Obat</label>
                            <?= $helper->select_keyval('jenis_obat', '1', $helper->jenis_obat_apol(false), '', 'Jenis Obat') ?>
                        </div>
                        <div class="col-md-2">
                            <label>Tgl Resep</label>
                            <?= $helper->text_date('tgl_resep', 'tgl_resep', date('d-m-Y'), '10', 'tgl-format', '[Tgl Resep]') ?>
                        </div>
                        <div class="col-md-4">
                            <label>Kode / Nama Obat</label>
                            <?= $helper->text_('filter', '', '100', '', 'Kode / Nama Obat') ?>
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <button type="submit" class="btn btn-sm btn-primary btn-block"><i class="fa fa-search"></i> Cari</button>
                        </div>
                    </form>
                    <table class="table table-bordered table-striped table-hover" id="tabelObat" style="width:100%">
                        <thead class="bg-gradient-cyan">
                            <tr>
                                <th>No</th>
                                <th>Kode</th>
                                <th>Nama</th>
                                <th>Harga</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('add_script') ?>
<script src="<?= JS_URL ?>helper.farmasi.js"></script>
<script>
const loadedTabs = {};
let tabelDphoServer;
let tabelDphoLokal;
let tabelPoli;
let tabelPpk;
let tabelSpesialistik;
let tabelObat;

$(document).ready(function() {
    initDatepicker();

    tabelDphoServer = $('#tabelDphoServer').DataTable({
        data: [],
        scrollX: true,
        columns: [
            { data: null, render: (data, type, row, meta) => meta.row + 1 },
            { data: 'kodeobat', defaultContent: '' },
            { data: 'namaobat', defaultContent: '' },
            { data: 'prb', defaultContent: '' },
            { data: 'kronis', defaultContent: '' },
            { data: 'kemo', defaultContent: '' },
            { data: 'harga', render: data => formatAngkaApol(data) },
            { data: 'restriksi', defaultContent: '' },
            { data: 'generik', defaultContent: '' },
            { data: 'aktif', defaultContent: '' },
            { data: 'sedia', defaultContent: '' },
            { data: 'stok', defaultContent: '' }
        ],
        order: [[1, 'asc']]
    });
    tabelDphoLokal = $('#tabelDphoLokal').DataTable({
        data: [],
        scrollX: true,
        columns: [
            { data: null, render: (data, type, row, meta) => meta.row + 1 },
            { data: 'KODE', defaultContent: '' },
            { data: 'NAMA', defaultContent: '' },
            { data: 'OBAT_SIMRS', defaultContent: '' },
            { data: 'TANGGAL_UPDATE', defaultContent: '' },
            {
                data: 'ID_ENC',
                orderable: false,
                render: data => '<button type="button" class="btn btn-xs btn-info btn-dpho-detail" data-id="' + escapeHtml(data) + '"><i class="fa fa-info-circle"></i></button>'
            }
        ],
        order: [[1, 'asc']]
    });
    tabelPoli = initKodeNamaTable('#tabelPoli');
    tabelPpk = initKodeNamaTable('#tabelPpk');
    tabelSpesialistik = initKodeNamaTable('#tabelSpesialistik');
    tabelObat = $('#tabelObat').DataTable({
        data: [],
        columns: [
            { data: null, render: (data, type, row, meta) => meta.row + 1 },
            { data: 'kode', defaultContent: '' },
            { data: 'nama', defaultContent: '' },
            { data: 'harga', render: data => formatAngkaApol(data) }
        ],
        order: [[1, 'asc']]
    });

    $('#btnLoadDpho').on('click', () => loadDphoServer(true));
    $('#btnLoadDphoLokal').on('click', () => loadDphoLokal(true));
    $('#btnCariDpho').on('click', applyDphoFilter);
    $('#btnResetDpho').on('click', function() {
        $('#filterDpho').val('');
        applyDphoFilter();
    });
    $('#filterDpho').on('keypress', function(e) {
        if (e.which === 13) {
            applyDphoFilter();
        }
    });
    $('#btnSimpanDpho').on('click', () => simpanDpho(0));
    $('#btnSimpanUlangDpho').on('click', () => simpanDpho(1));
    $('#tabelDphoLokal tbody').on('click', '.btn-dpho-detail', function() {
        popUp("<?= base_url('bpjsapol/dphoobat_detail') ?>?id=" + $(this).data('id'));
    });

    $('#formPoli').on('submit', function(e) {
        e.preventDefault();
        loadTable("<?= base_url('bpjsapol/referensi_poli_data') ?>", new FormData(this), tabelPoli, 'referensi poli');
    });
    $('#formPpk').on('submit', function(e) {
        e.preventDefault();
        loadTable("<?= base_url('bpjsapol/referensi_ppk_data') ?>", new FormData(this), tabelPpk, 'referensi faskes');
    });
    $('#formSetting').on('submit', function(e) {
        e.preventDefault();
        loadSetting(new FormData(this));
    });
    $('#btnSpesialistik').on('click', () => loadSpesialistik(true));
    $('#formObat').on('submit', function(e) {
        e.preventDefault();
        const fd = new FormData(this);
        fd.set('tgl_resep', apolDateToIso(fd.get('tgl_resep')));
        loadTable("<?= base_url('bpjsapol/referensi_obat_data') ?>", fd, tabelObat, 'referensi obat');
    });
    $('a[data-toggle="pill"]').on('shown.bs.tab', function(e) {
        const target = $(e.target).attr('href');
        loadActiveTab(target);
        loadDphoSubTab(target);
    });

    loadActiveTab('#pane-dpho');
});

function initKodeNamaTable(selector) {
    return $(selector).DataTable({
        data: [],
        columns: [
            { data: null, render: (data, type, row, meta) => meta.row + 1 },
            { data: 'kode', defaultContent: '' },
            { data: 'nama', defaultContent: '' }
        ],
        order: [[1, 'asc']]
    });
}

function loadActiveTab(tabId) {
    if (tabId === '#pane-dpho') loadDphoServer();
    if (tabId === '#pane-spesialistik') loadSpesialistik();
    if (tabId === '#pane-setting' && !loadedTabs.setting && $('#formSetting [name="kode"]').val()) {
        $('#formSetting').trigger('submit');
        loadedTabs.setting = true;
    }
}

function loadDphoSubTab(tabId) {
    if (tabId === '#pane-dpho-bpjs') loadDphoServer();
    if (tabId === '#pane-dpho-lokal') loadDphoLokal();
}

function loadDphoServer(force = false) {
    if (loadedTabs.dphoServer && !force) return;
    loadTable("<?= base_url('bpjsapol/referensi_dpho_data') ?>", new FormData(), tabelDphoServer, 'DPHO')
        .then(success => {
            loadedTabs.dphoServer = success;
            applyDphoFilter();
        });
}

function loadDphoLokal(force = false) {
    if (loadedTabs.dphoLokal && !force) return;
    loadTable("<?= base_url('bpjsapol/referensi_dpho_lokal_data') ?>", new FormData(), tabelDphoLokal, 'DPHO SIMRS')
        .then(success => {
            loadedTabs.dphoLokal = success;
            applyDphoFilter();
        });
}

function loadSpesialistik(force = false) {
    if (loadedTabs.spesialistik && !force) return;
    loadTable("<?= base_url('bpjsapol/referensi_spesialistik_data') ?>", new FormData(), tabelSpesialistik, 'referensi spesialistik')
        .then(success => loadedTabs.spesialistik = success);
}

function loadTable(url, body, table, label) {
    loading_start();
    return postFetch(url, body)
        .then(response => {
            table.clear().rows.add(response.data || []).draw();
            toastr.success('Data ' + label + ': ' + (response.jumlahdata || 0));
            return true;
        })
        .catch(error => {
            table.clear().draw();
            toastr.error(error?.error || error?.message || 'Gagal mengambil ' + label);
            return false;
        })
        .finally(() => loading_stop());
}

function applyDphoFilter() {
    const keyword = $('#filterDpho').val();
    tabelDphoServer.search(keyword).draw();
    tabelDphoLokal.search(keyword).draw();
}

function loadSetting(body) {
    loading_start();
    postFetch("<?= base_url('bpjsapol/referensi_settingapotek_data') ?>", body)
        .then(response => {
            const data = response.data || {};
            const rows = Object.keys(data).map(key => '<tr><th style="width:220px">' + escapeHtml(key) + '</th><td>' + escapeHtml(data[key]) + '</td></tr>');
            $('#tabelSetting tbody').html(rows.join(''));
            toastr.success('Setting apotek ditemukan');
        })
        .catch(error => {
            $('#tabelSetting tbody').empty();
            toastr.error(error?.error || error?.message || 'Gagal mengambil setting apotek');
        })
        .finally(() => loading_stop());
}

function simpanDpho(fresh) {
    const confirmText = fresh === 0
        ? 'Sinkronkan data DPHO dari BPJS? Obat baru ditambahkan, harga obat lama diperbarui.'
        : 'Sinkronkan data DPHO dan hapus obat yang sudah tidak ada di daftar BPJS?';
    if (!confirm(confirmText)) return;

    loading_start();
    postFetch("<?= base_url('bpjsapol/save_dpho') ?>", new URLSearchParams({ fresh }))
        .then(result => {
            toastr.success(result.message);
            loadedTabs.dphoLokal = false;
        })
        .catch(error => {
            toastr.error(error?.error || error?.message || 'Gagal menyimpan data DPHO');
        })
        .finally(() => loading_stop());
}

function formatAngkaApol(angka) {
    let num = parseFloat(angka) || 0;
    return num.toLocaleString('id-ID', {
        minimumFractionDigits: 0,
        maximumFractionDigits: 2
    });
}

function escapeHtml(value) {
    return $('<div>').text(value ?? '').html();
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
