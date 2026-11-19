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
                    <a href="#lap_harian_rajal" class="nav-link" id="lap_harian_rajal-tab" data-toggle="tab">Laporan Harian Rawat Jalan</a>
                </li>
                <li class="nav-item">
                    <a href="#lap_harian_ranap" class="nav-link" id="lap_harian_ranap-tab" data-toggle="tab">Laporan Harian Rawat Inap</a>
                </li>
                <li class="nav-item">
                    <a href="#lap_harian_perpetugas_rajal" class="nav-link" id="lap_harian_perpetugas_rajal-tab" data-toggle="tab">Laporan Harian per Petugas Rawat Jalan</a>
                </li>
                <li class="nav-item">
                    <a href="#lap_harian_perpetugas_ranap" class="nav-link" id="lap_harian_perpetugas_ranap-tab" data-toggle="tab">Laporan Harian per Petugas Rawat Inap</a>
                </li>
            </ul>
        </div>
        <div class="card-body">
            <div class="tab-content" id="myTabContent">
                <div class="tab-pane fade" id="lap_harian_rajal" role="tabpanel" aria-labelledby="lap_harian_rajal-tab">
                    Loading...
                </div>
                <div class="tab-pane fade" id="lap_harian_ranap" role="tabpanel" aria-labelledby="lap_harian_ranap-tab">
                    Loading...
                </div>
                <div class="tab-pane fade" id="lap_harian_perpetugas_rajal" role="tabpanel" aria-labelledby="lap_harian_perpetugas_rajal-tab">
                    Loading...
                </div>
                <div class="tab-pane fade" id="lap_harian_perpetugas_ranap" role="tabpanel" aria-labelledby="lap_harian_perpetugas_ranap-tab">
                    Loading...
                </div>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
<?= $this->section('add_script') ?>
<link href="<?=PLUGIN_URL?>jquery-ui/jquery-ui-timepicker-addon.min.css" rel="stylesheet" type="text/css">
<script src="<?=PLUGIN_URL?>jquery-ui/jquery-ui-timepicker-addon.min.js"></script>
<script src="<?= JS_URL ?>helper.farmasi.js"></script>
<script>
function initSelect2Datepicker(tabId) {
    $(tabId + ' .select2').select2();
    $(tabId + ' input[id^="txttgl"]').each(function() {
        if ($(this).hasClass('hasDatepicker')) return;
        $(this).datetimepicker({
            changeMonth: true,
            changeYear: true,
            dateFormat: "dd-mm-yy",
            timeFormat: "HH:mm:ss",
            showTime: true,
            stepTime: 15,
            yearRange: "-1:+0",
            numberOfMonths: 1,
            onClose: function(selectedDate) {
                const other = $(this).attr('id') === 'txttgl1' ? '#txttgl2' : '#txttgl1';
                $(other).datetimepicker("option", $(this).attr('id') === 'txttgl1' ? "minDate" : "maxDate", selectedDate);
            }
        });
    });
}
function loadTabContent(tabId, url) {
    $.ajax({
        url: url,
        method: 'GET',
        success: function (data) {
            $(tabId).html(data);
            initSelect2Datepicker(tabId);
        },
        error: function (xhr, status, error) {
            $(tabId).html("Gagal mengambil data");
        }
    });
}
function loadTarget(target) {
    if (loadedTabs[target]) return;
    loadedTabs[target] = true;
    if (target === "#lap_harian_rajal") {
        loadTabContent(target, "<?=base_url()?>pembayaran/laporan_harian_rajal");
    } else if (target === "#lap_harian_ranap") {
        loadTabContent(target, "<?=base_url()?>pembayaran/laporan_harian_ranap");
    } else if (target === "#lap_harian_perpetugas_rajal") {
        loadTabContent(target, "<?=base_url()?>pembayaran/laporan_harian_perpetugas_rajal");
    } else if (target === "#lap_harian_perpetugas_ranap") {
        loadTabContent(target, "<?=base_url()?>pembayaran/laporan_harian_perpetugas_ranap");
    }
}
function loading_start() {
    document.getElementById("overlay").style.display = "flex";
}
function loading_stop() {
    document.getElementById("overlay").style.display = "none";
}
let loadedTabs = {};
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
    let tabs = ['#lap_harian_rajal', '#lap_harian_ranap', '#lap_harian_perpetugas_rajal', '#lap_harian_perpetugas_ranap'];
    if (activeTab && $.inArray(activeTab, tabs) !== -1) {
        loadTarget(activeTab);
        $('a[href="' + activeTab + '"]').tab('show');
    } else {
        loadTarget('#lap_harian_rajal');
        $('#lap_harian_rajal-tab').tab('show');
    }
});
</script>
<?= $this->endSection() ?>
