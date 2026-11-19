<?php
use App\Helpers\BpjsHelper;

$helper = new BpjsHelper();
$bulanSekarang = (string) ((int) date('n'));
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
            <h3 class="card-title">Monitoring Klaim APOL</h3>
        </div>
        <div class="card-body">
            <form id="formMonitoringKlaim" method="post">
                <div class="row">
                    <div class="col-md-2">
                        <label>Bulan</label>
                        <?= $helper->select_keyval('bulan', $bulanSekarang, $helper->bulan_apol(), '', 'Bulan') ?>
                    </div>
                    <div class="col-md-2">
                        <label>Tahun</label>
                        <?= $helper->text_('tahun', date('Y'), '4', '', 'Tahun') ?>
                    </div>
                    <div class="col-md-3">
                        <label>Jenis Obat</label>
                        <?= $helper->select_keyval('jenis_obat', '0', $helper->jenis_obat_apol(), '', 'Jenis Obat') ?>
                    </div>
                    <div class="col-md-3">
                        <label>Status</label>
                        <?= $helper->select_keyval('status', '0', $helper->status_klaim_apol(), '', 'Status') ?>
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button class="btn btn-sm btn-primary btn-block" type="submit" id="btnCari">
                            <i class="fa fa-search"></i> Cari
                        </button>
                    </div>
                </div>
            </form>

            <div class="row mt-4">
                <div class="col-md-4">
                    <div class="small-box bg-info">
                        <div class="inner">
                            <h4 id="jumlahData">0</h4>
                            <p>Jumlah Data</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="small-box bg-warning">
                        <div class="inner">
                            <h4 id="totalPengajuan">0</h4>
                            <p>Total Biaya Pengajuan</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="small-box bg-success">
                        <div class="inner">
                            <h4 id="totalSetuju">0</h4>
                            <p>Total Biaya Setuju</p>
                        </div>
                    </div>
                </div>
            </div>

            <table class="table table-bordered table-striped table-hover" id="tabelKlaim" style="width:100%">
                <thead class="bg-gradient-cyan">
                    <tr>
                        <th>No</th>
                        <th>No SEP Apotek</th>
                        <th>No SEP Asal</th>
                        <th>No Kartu</th>
                        <th>Nama Peserta</th>
                        <th>No Resep</th>
                        <th>Jenis Obat</th>
                        <th>Tgl Pelayanan</th>
                        <th>Biaya Pengajuan</th>
                        <th>Biaya Setuju</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('add_script') ?>
<script src="<?= JS_URL ?>helper.farmasi.js"></script>
<script>
let tabelKlaim;
$(document).ready(function() {
    tabelKlaim = $('#tabelKlaim').DataTable({
        data: [],
        columns: [
            {
                data: null,
                render: function(data, type, row, meta) {
                    return meta.row + 1;
                }
            },
            { data: 'nosepapotek', defaultContent: '' },
            { data: 'nosepasal', defaultContent: '' },
            { data: 'nokartu', defaultContent: '' },
            { data: 'namapeserta', defaultContent: '' },
            { data: 'noresep', defaultContent: '' },
            { data: 'jnsobat', defaultContent: '' },
            { data: 'tglpelayanan', defaultContent: '' },
            {
                data: 'biayapengajuan',
                render: function(data) {
                    return formatAngka(data);
                }
            },
            {
                data: 'biayasetuju',
                render: function(data) {
                    return formatAngka(data);
                }
            }
        ],
        order: [[7, 'desc']]
    });

    $('#formMonitoringKlaim').on('submit', function(e) {
        e.preventDefault();
        loadKlaim();
    });

    loadKlaim();
});

function loadKlaim() {
    loading_start();
    postFetch("<?= base_url('bpjsapol/monitoringklaim_data') ?>", new FormData(document.getElementById('formMonitoringKlaim')))
    .then(response => {
        const rekap = response.rekap || {};
        $('#jumlahData').text(formatAngka(rekap.jumlahdata || 0, 0));
        $('#totalPengajuan').text(formatAngka(rekap.totalbiayapengajuan || 0));
        $('#totalSetuju').text(formatAngka(rekap.totalbiayasetuju || 0));
        tabelKlaim.clear().rows.add(response.data || []).draw();
    })
    .catch(error => {
        let msg = error?.error || error?.message || 'Gagal mengambil data monitoring klaim';
        toastr.error(msg);
        $('#jumlahData').text('0');
        $('#totalPengajuan').text('0');
        $('#totalSetuju').text('0');
        tabelKlaim.clear().draw();
    })
    .finally(() => {
        loading_stop();
    });
}

function formatAngka(angka, max = 2) {
    let num = parseFloat(angka) || 0;
    return num.toLocaleString('id-ID', {
        minimumFractionDigits: 0,
        maximumFractionDigits: max
    });
}

function loading_start() {
    document.getElementById("overlay").style.display = "flex";
}
function loading_stop() {
    document.getElementById("overlay").style.display = "none";
}
</script>
<?= $this->endSection() ?>
