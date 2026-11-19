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

// cek
$kartu = $this->request->getGet('kartu') ?? 0;
$tgl = $this->request->getGet('tgl') ?? date('d-m-Y');
// list
$tglL = $this->request->getGet('tglL') ?? date('d-m-Y');
?>
<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<link href="<?= CSS_URL ?>spinner-overlay.css" rel="stylesheet" type="text/css">
<section class="content">
    <div class="card card-outline card-success card-outline-tabs">
        <div class="card-header p-0 border-bottom-0">
            <ul class="nav nav-tabs nav-justify" id="myTab" role="tablist">
                <li class="nav-item">
                    <a href="#fingercek" class="nav-link" id="fingercek-tab" data-toggle="tab"><i class="fas fa-search"></i> Cek Finger Print</a>
                </li>
                <li class="nav-item">
                    <a href="#fingerlist" class="nav-link" id="fingerlist-tab" data-toggle="tab"><i class="fas fa-list"></i> List Finger Print</a>
                </li>
            </ul>
        </div>
        <div class="card-body">
            <div id="overlay">
                <div class="w-100 d-flex justify-content-center align-items-center">
                    <div class="spinner"></div>
                </div>
            </div>
            <div class="tab-content" id="myTabContent">
                <div class="tab-pane fade" id="fingercek" role="tabpanel" aria-labelledby="fingercek-tab">
                    Loading...
                </div>
                <div class="tab-pane fade" id="fingerlist" role="tabpanel" aria-labelledby="fingerlist-tab">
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
    function toDisplayDate(value) {
        if (!value) return value;
        const match = value.match(/^(\d{4})-(\d{2})-(\d{2})$/);
        if (match) return `${match[3]}-${match[2]}-${match[1]}`;
        return value;
    }

    function defaultFingerPostData(target) {
        const tgl = toDisplayDate(localStorage.getItem('tglvclaim'));
        if (target === "#fingercek") {
            return {
                kartu: "<?= esc($kartu) ?>",
                tgl: tgl || "<?= esc($tgl) ?>"
            };
        }
        if (target === "#fingerlist") {
            return {
                tglL: tgl || "<?= esc($tglL) ?>"
            };
        }
        return {};
    }

    function saveFingerDateFilters(data) {
        const tgl = data.tglvclaim || data.tgl || data.tglL;
        if (tgl) localStorage.setItem('tglvclaim', tgl);
    }

    function loading_start() {
        document.getElementById("overlay").style.display = "flex";
    }

    function loading_stop() {
        document.getElementById("overlay").style.display = "none";
    }

    function loadTabContent(tabId, url, data = {}) {
        loading_start();
        $.ajax({
            url: url,
            method: 'POST',
            data: data,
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
                $(tabId).html(xhr.responseText);
            },
            complete: function () {
                loading_stop();
            }
        });
    }
    function loadTarget(target, data = null) {
        if (target === "#fingercek") {
            loadTabContent(target, "<?=base_url()?>bpjsvclaim/finger_cek", data || defaultFingerPostData(target));
        } else if (target === "#fingerlist") {
            loadTabContent(target, "<?=base_url()?>bpjsvclaim/finger_list", data || defaultFingerPostData(target));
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
        if (activeTab && activeTab !== '' && $.inArray(activeTab, ['#fingercek', '#fingerlist']) !== -1) {
            $('a[href="' + activeTab + '"]').tab('show');
            loadTarget(activeTab);
        } else {
            $('#fingercek-tab').tab('show');
            loadTarget('#fingercek');
        }

        $('#myTabContent').on('submit', 'form', function(event) {
            event.preventDefault();
            const target = '#' + $(this).closest('.tab-pane').attr('id');
            const data = {};
            $(this).serializeArray().forEach(function(item) {
                data[item.name] = item.value;
            });
            saveFingerDateFilters(data);
            loadTarget(target, data);
        });
    });
</script>
<?= $this->endSection() ?>
