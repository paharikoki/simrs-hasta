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
                    <a href="#lap_penerimaanbarang" class="nav-link" id="lap_penerimaanbarang-tab" data-toggle="tab">Penerimaan Barang</a>
                </li>
            </ul>
        </div>
        <div class="card-body">
            <div class="tab-content" id="myTabContent">
                <div class="tab-pane fade" id="lap_penerimaanbarang" role="tabpanel" aria-labelledby="lap_penerimaanbarang-tab">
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
    if (target === "#lap_penerimaanbarang") {
        loadTabContent(target, "<?=base_url()?>farmasilogistik/laporan_penerimaanbarang");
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
    if (activeTab && activeTab !== '' && $.inArray(activeTab, ['#lap_penerimaanbarang']) !== -1) {
        loadTarget(activeTab);
        $('a[href="' + activeTab + '"]').tab('show');
    } else {
        loadTarget('#lap_penerimaanbarang');
        $('#lap_penerimaanbarang-tab').tab('show');
    }
});
</script>
<?= $this->endSection() ?>