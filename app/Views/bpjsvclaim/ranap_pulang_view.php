<?php
use App\Models\Mapp;
use App\Models\Mreg;
use App\Libraries\Lsimrs;
use App\Helpers\BpjsHelper;
$this->request = \Config\Services::request();
$this->mapp = new Mapp();
$this->mreg = new Mreg();
$this->simrs = new Lsimrs();
$this->bpjshelper = new BpjsHelper();

// pulang
$kartu = $this->request->getGet('kartu') ?? 0;
// histori
$bulan = $this->request->getGet('bulan') ?? date('m');
$tahun = $this->request->getGet('tahun') ?? date('Y');
?>
<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<section class="content">
    <div class="card card-outline card-success card-outline-tabs">
        <div class="card-header p-0 border-bottom-0">
            <ul class="nav nav-tabs nav-justify" id="myTab" role="tablist">
                <li class="nav-item">
                    <a href="#updatepulang" class="nav-link" id="updatepulang-tab" data-toggle="tab">Update Tanggal Pulang</a>
                </li>
                <li class="nav-item">
                    <a href="#historipulang" class="nav-link" id="historipulang-tab" data-toggle="tab">Histori Pulang</a>
                </li>
            </ul>
        </div>
        <div class="card-body">
            <div class="tab-content" id="myTabContent">
                <div class="tab-pane fade" id="updatepulang" role="tabpanel" aria-labelledby="updatepulang-tab">
                    Loading...
                </div>
                <div class="tab-pane fade" id="historipulang" role="tabpanel" aria-labelledby="historipulang-tab">
                    Loading...
                </div>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
<?= $this->section('add_script') ?>
<script type="text/javascript" src="<?=PLUGIN_URL?>moment/moment-timezone-with-data.min.js"></script>
<script src="<?= JS_URL ?>helper.farmasi.js"></script>
<script>
    function loadTabContent(tabId, url) {
        $.ajax({
            url: url,
            method: 'GET',
            success: function (data) {
                $(tabId).html(data);
                if ($(tabId).find('table').length) {
                    var oTable =  $(tabId).find('table').dataTable({
                        select: {
                            style: 'single'  
                        },
                        "order": [[ 0, "asc" ]]
                    });
                }
            },
            error: function (xhr, status, error) {
                $(tabId).html("Gagal mengambil data");
            }
        });
    }
    function loadTarget(target) {
        if (target === "#updatepulang") {
            loadTabContent(target, "<?=base_url()?>bpjsvclaim/pulang_update/<?=@$kartu?>");
        } else if (target === "#historipulang") {
            loadTabContent(target, "<?=base_url()?>bpjsvclaim/pulang_histori/<?=@$bulan?>/<?=@$tahun?>");
        }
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
        if (activeTab && activeTab !== '' && $.inArray(activeTab, ['#updatepulang', '#historipulang']) !== -1) {
            loadTarget(activeTab);
            $('a[href="' + activeTab + '"]').tab('show');
        } else {
            loadTarget('#updatepulang');
            $('#updatepulang-tab').tab('show');
        }
    });
</script>
<?= $this->endSection() ?>
