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
            <h3 class="card-title">Rekap Peserta PRB APOL</h3>
        </div>
        <div class="card-body">
            <form id="formRekapPrb" method="post">
                <div class="row">
                    <div class="col-md-3">
                        <label>Tahun</label>
                        <?= $helper->text_('tahun', date('Y'), '4', '', 'Tahun') ?>
                    </div>
                    <div class="col-md-3">
                        <label>Bulan</label>
                        <?= $helper->select_keyval('bulan', $bulanSekarang, $helper->bulan_apol(), '', 'Bulan') ?>
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button class="btn btn-sm btn-primary btn-block" type="submit" id="btnCari">
                            <i class="fa fa-search"></i> Cari
                        </button>
                    </div>
                </div>
            </form>

            <div class="row mt-4">
                <div class="col-md-3">
                    <div class="small-box bg-info">
                        <div class="inner">
                            <h4 id="jumlahData">0</h4>
                            <p>Jumlah Peserta</p>
                        </div>
                    </div>
                </div>
            </div>

            <table class="table table-bordered table-striped table-hover" id="tabelRekapPrb" style="width:100%">
                <thead class="bg-gradient-cyan">
                    <tr>
                        <th>No</th>
                        <th>Nama Peserta</th>
                        <th>Nomor Kartu</th>
                        <th>Alamat</th>
                        <th>Tgl SRB</th>
                        <th>Diagnosa</th>
                        <th>Obat</th>
                        <th>DPJP</th>
                        <th>Asal Faskes</th>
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
let tabelRekapPrb;
$(document).ready(function() {
    tabelRekapPrb = $('#tabelRekapPrb').DataTable({
        data: [],
        columns: [
            { data: 'No', defaultContent: '' },
            { data: 'NamaPeserta', defaultContent: '' },
            { data: 'NomorKaPst', defaultContent: '' },
            { data: 'Alamat', defaultContent: '' },
            { data: 'TglSRB', defaultContent: '' },
            { data: 'Diagnosa', defaultContent: '' },
            { data: 'Obat', defaultContent: '' },
            { data: 'DPJP', defaultContent: '' },
            { data: 'AsalFaskes', defaultContent: '' }
        ],
        order: [[0, 'asc']]
    });

    $('#formRekapPrb').on('submit', function(e) {
        e.preventDefault();
        loadRekapPrb();
    });

    loadRekapPrb();
});

function loadRekapPrb() {
    loading_start();
    postFetch("<?= base_url('bpjsapol/rekappesertaprb_data') ?>", new FormData(document.getElementById('formRekapPrb')))
    .then(response => {
        $('#jumlahData').text(formatAngka(response.jumlahdata || 0, 0));
        tabelRekapPrb.clear().rows.add(response.data || []).draw();
    })
    .catch(error => {
        let msg = error?.error || error?.message || 'Gagal mengambil data rekap peserta PRB';
        toastr.error(msg);
        $('#jumlahData').text('0');
        tabelRekapPrb.clear().draw();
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
