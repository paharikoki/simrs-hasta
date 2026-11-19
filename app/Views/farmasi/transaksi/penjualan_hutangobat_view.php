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
                    <a href="#penjualan_hutang" class="nav-link" id="penjualan_hutang-tab" data-toggle="tab">Penjualan Hutang Obat</a>
                </li>
                <li class="nav-item">
                    <a href="#history_hutang" class="nav-link" id="history_hutang-tab" data-toggle="tab">History Hutang Obat</a>
                </li>
            </ul>
        </div>
        <div class="card-body">
            <div class="tab-content" id="myTabContent">
                <div class="tab-pane fade" id="penjualan_hutang" role="tabpanel" aria-labelledby="penjualan_hutang-tab">
                    Loading...
                </div>
                <div class="tab-pane fade" id="history_hutang" role="tabpanel" aria-labelledby="history_hutang-tab">
                    Loading...
                </div>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
<?= $this->section('add_script') ?>
<script type="text/javascript" src="<?= PLUGIN_URL ?>sweetalert2/sweetalert2.all.min.js"></script>
<script src="<?= JS_URL ?>helper.farmasi.js"></script>
<script>
function destroyTabDatatables(tabId) {
    $(tabId).find('table').each(function () {
        if ($.fn.DataTable.isDataTable(this)) {
            $(this).DataTable().destroy();
        }
    });
}
function loadTabContent(tabId, url) {
    let $tab = $(tabId);
    if ($tab.data('loading') === true) {
        return;
    }
    $tab.data('loading', true);
    $.ajax({
        url: url,
        method: 'GET',
        success: function (data) {
            destroyTabDatatables(tabId);
            $tab.html(data);
            $tab.data('loaded', true);
        },
        error: function (xhr, status, error) {
            $tab.html("Gagal mengambil data");
            $tab.data('loaded', false);
        },
        complete: function () {
            $tab.data('loading', false);
        }
    });
}
function loadTarget(target) {
    if (target === "#penjualan_hutang") {
        loadTabContent(target, "<?=base_url()?>farmasilogistik/penjualan_hutangobat");
    } else if (target === "#history_hutang") {
        loadTabContent(target, "<?=base_url()?>farmasilogistik/history_hutangobat");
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
        if ($(target).data('loaded') !== true) { 
            loadTarget(target);
        }
        localStorage.setItem('activeTab', target);
    });
    let activeTab = localStorage.getItem('activeTab');
    if (activeTab && activeTab !== '' && $.inArray(activeTab, ['#penjualan_hutang', '#history_hutang']) !== -1) {
        loadTarget(activeTab);
        $('a[href="' + activeTab + '"]').tab('show');
    } else {
        loadTarget('#penjualan_hutang');
        $('#penjualan_hutang-tab').tab('show');
    }
});
</script>
<?= $this->endSection() ?>
