<?php
use App\Helpers\BpjsHelper;

$this->helper = new BpjsHelper();
?>
<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<link href="<?= CSS_URL ?>spinner-overlay.css" rel="stylesheet" type="text/css">
<section class="content">
    <div class="card card-outline card-success card-outline-tabs">
        <div id="overlay">
            <div class="w-100 d-flex justify-content-center align-items-center">
                <div class="spinner"></div>
            </div>
        </div>
        <div class="card-header p-0 border-bottom-0">
            <ul class="nav nav-tabs nav-justify" id="myTab" role="tablist">
                <li class="nav-item">
                    <a href="#lap_penjualanbarang" class="nav-link" id="lap_penjualanbarang-tab" data-toggle="tab">Penjualan Barang</a>
                </li>
                <li class="nav-item">
                    <a href="#lap_penjualannota" class="nav-link" id="lap_penjualannota-tab" data-toggle="tab">Penjualan Nota</a>
                </li>
                <li class="nav-item">
                    <a href="#lap_penjualankronis" class="nav-link" id="lap_penjualankronis-tab" data-toggle="tab">Penjualan Obat Kronis</a>
                </li>
                <li class="nav-item">
                    <a href="#lap_penjualanklaimrajal" class="nav-link" id="lap_penjualanklaimrajal-tab" data-toggle="tab">Penjualan Klaim Rajal</a>
                </li>
                <li class="nav-item">
                    <a href="#lap_penjualannarkotika" class="nav-link" id="lap_penjualannarkotika-tab" data-toggle="tab">Penjualan Obat Narkotika & Psikotropika</a>
                </li>
                <li class="nav-item">
                    <a href="#lap_penjualandpjp" class="nav-link" id="lap_penjualandpjp-tab" data-toggle="tab">Penjualan Dokter</a>
                </li>
                <li class="nav-item">
                    <a href="#lap_penjualanbayar" class="nav-link" id="lap_penjualanbayar-tab" data-toggle="tab">Penjualan Cara Bayar</a>
                </li>
                <li class="nav-item">
                    <a href="#lap_penjualanrajal" class="nav-link" id="lap_penjualanrajal-tab" data-toggle="tab">Penjualan Rawat Jalan</a>
                </li>
                <li class="nav-item">
                    <a href="#lap_penjualanranap" class="nav-link" id="lap_penjualanranap-tab" data-toggle="tab">Penjualan Rawat Inap</a>
                </li>
                <li class="nav-item">
                    <a href="#lap_kunjunganresep" class="nav-link" id="lap_kunjunganresep-tab" data-toggle="tab">Kunjungan Resep</a>
                </li>
            </ul>
        </div>
        <div class="card-body">
            <div class="tab-content" id="myTabContent">
                <div class="tab-pane fade" id="lap_penjualanbarang" role="tabpanel" aria-labelledby="lap_penjualanbarang-tab">
                    Loading...
                </div>
                <div class="tab-pane fade" id="lap_penjualannota" role="tabpanel" aria-labelledby="lap_penjualannota-tab">
                    Loading...
                </div>
                <div class="tab-pane fade" id="lap_penjualankronis" role="tabpanel" aria-labelledby="lap_penjualankronis-tab">
                    Loading...
                </div>
                <div class="tab-pane fade" id="lap_penjualanklaimrajal" role="tabpanel" aria-labelledby="lap_penjualanklaimrajal-tab">
                    Loading...
                </div>
                <div class="tab-pane fade" id="lap_penjualannarkotika" role="tabpanel" aria-labelledby="lap_penjualannarkotika-tab">
                    Loading...
                </div>
                <div class="tab-pane fade" id="lap_penjualandpjp" role="tabpanel" aria-labelledby="lap_penjualandpjp-tab">
                    Loading...
                </div>
                <div class="tab-pane fade" id="lap_penjualanbayar" role="tabpanel" aria-labelledby="lap_penjualanbayar-tab">
                    Loading...
                </div>
                <div class="tab-pane fade" id="lap_penjualanrajal" role="tabpanel" aria-labelledby="lap_penjualanrajal-tab">
                    Loading...
                </div>
                <div class="tab-pane fade" id="lap_penjualanranap" role="tabpanel" aria-labelledby="lap_penjualanranap-tab">
                    Loading...
                </div>
                <div class="tab-pane fade" id="lap_kunjunganresep" role="tabpanel" aria-labelledby="lap_kunjunganresep-tab">
                    Loading...
                </div>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
<?= $this->section('add_script') ?>
<script src="<?= JS_URL ?>helper.farmasi.js"></script>
<script>
function loadTabContent(tabId, url) {
    $.ajax({
        url: url,
        method: 'GET',
        success: function (data) {
            $(tabId).html(data);
        },
        error: function (xhr, status, error) {
            $(tabId).html("Gagal mengambil data");
        }
    });
}
function loadTarget(target) {
    if (target === "#lap_penjualanbarang") {
        loadTabContent(target, "<?=base_url()?>farmasilogistik/laporan_penjualanbarang");
    } else if (target === "#lap_penjualannota") {
        loadTabContent(target, "<?=base_url()?>farmasilogistik/laporan_penjualannota");
    } else if (target === "#lap_penjualankronis") {
        loadTabContent(target, "<?=base_url()?>farmasilogistik/laporan_penjualankronis");
    } else if (target === "#lap_penjualanklaimrajal") {
        loadTabContent(target, "<?=base_url()?>farmasilogistik/laporan_penjualanklaimrajal");
    } else if (target === "#lap_penjualannarkotika") {
        loadTabContent(target, "<?=base_url()?>farmasilogistik/laporan_penjualannarkotika");
    } else if (target === "#lap_penjualandpjp") {
        loadTabContent(target, "<?=base_url()?>farmasilogistik/laporan_penjualandpjp");
    } else if (target === "#lap_penjualanbayar") {
        loadTabContent(target, "<?=base_url()?>farmasilogistik/laporan_penjualanbayar");
    } else if (target === "#lap_penjualanrajal") {
        loadTabContent(target, "<?=base_url()?>farmasilogistik/laporan_penjualanrajal");
    } else if (target === "#lap_penjualanranap") {
        loadTabContent(target, "<?=base_url()?>farmasilogistik/laporan_penjualanranap");
    } else if (target === "#lap_kunjunganresep") {
        loadTabContent(target, "<?=base_url()?>farmasilogistik/laporan_kunjunganresep");
    }
}
function loading_start() {
    document.getElementById("overlay").style.display = "flex";
}
function loading_stop() {
    document.getElementById("overlay").style.display = "none";
}
$(document).ready(function(){
    let url = window.location.href;
    let urlObject = new URL(url);
    let params = new URLSearchParams(urlObject.search);
    $('ul#myTab li a[data-toggle="tab"]').on('shown.bs.tab', function () {
        let target = $(this).attr("href");
        if ($(target).html().includes("Loading...")) { 
            loadTarget(target);
        }
        localStorage.setItem('activeTab', target);
    });
    let activeTab = localStorage.getItem('activeTab');
    if (activeTab && activeTab !== '' && $.inArray(activeTab, ['#lap_penjualanbarang', '#lap_penjualannota', '#lap_penjualankronis', '#lap_penjualanklaimrajal', '#lap_penjualannarkotika', '#lap_penjualandpjp', '#lap_penjualanbayar', '#lap_penjualanrajal', '#lap_penjualanranap', '#lap_kunjunganresep']) !== -1) {
        loadTarget(activeTab);
        $('a[href="' + activeTab + '"]').tab('show');
    } else {
        loadTarget('#lap_penjualanbarang');
        $('#lap_penjualanbarang-tab').tab('show');
    }
});
</script>
<?= $this->endSection() ?>
