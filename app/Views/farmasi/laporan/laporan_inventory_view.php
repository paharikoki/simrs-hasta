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
                    <a href="#lap_kartustok" class="nav-link" id="lap_kartustok-tab" data-toggle="tab">Kartu Stok</a>
                </li>
                <li class="nav-item">
                    <a href="#lap_stokopname" class="nav-link" id="lap_stokopname-tab" data-toggle="tab">Stok Opname</a>
                </li>
                <li class="nav-item">
                    <a href="#lap_fastslow" class="nav-link" id="lap_fastslow-tab" data-toggle="tab">Fast / Slow Moving</a>
                </li>
            </ul>
        </div>
        <div class="card-body">
            <div class="tab-content" id="myTabContent">
                <div class="tab-pane fade" id="lap_kartustok" role="tabpanel" aria-labelledby="lap_kartustok-tab">
                    Loading...
                </div>
                <div class="tab-pane fade" id="lap_stokopname" role="tabpanel" aria-labelledby="lap_stokopname-tab">
                    Loading...
                </div>
                <div class="tab-pane fade" id="lap_fastslow" role="tabpanel" aria-labelledby="lap_fastslow-tab">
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
    if (target === "#lap_kartustok") {
        loadTabContent(target, "<?=base_url()?>farmasilogistik/laporan_kartustok");
    } else if (target === "#lap_stokopname") {
        loadTabContent(target, "<?=base_url()?>farmasilogistik/laporan_stokopname");
    } else if (target === "#lap_fastslow") {
        loadTabContent(target, "<?=base_url()?>farmasilogistik/laporan_fastslow");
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
    if (activeTab && activeTab !== '' && $.inArray(activeTab, ['#lap_kartustok', '#lap_stokopname', '#lap_fastslow']) !== -1) {
        loadTarget(activeTab);
        $('a[href="' + activeTab + '"]').tab('show');
    } else {
        loadTarget('#lap_kartustok');
        $('#lap_kartustok-tab').tab('show');
    }
});
</script>
<?= $this->endSection() ?>
