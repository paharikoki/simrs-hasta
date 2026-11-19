<?php
use App\Models\Mapp;
use App\Models\Mreg;
use App\Libraries\Lsimrs;
$this->request = \Config\Services::request();
$this->mapp = new Mapp();
$this->mreg = new Mreg();
$this->simrs = new Lsimrs();

// kunjungan
$pelayanan = $this->request->getGet('pelayanan') ?? 1;
$tgl = $this->request->getGet('tgl') ?? date('d-m-Y');
// histori
$kartu = $this->request->getGet('kartu') ?? 0;
$tglStart = $this->request->getGet('tglStart') ?? date('d-m-Y');
$tglEnd = $this->request->getGet('tglEnd') ?? date('d-m-Y');
// klaim
$pelayananK = $this->request->getGet('pelayananK') ?? 1;
$klaim = $this->request->getGet('klaim') ?? 1;
$tglK = $this->request->getGet('tglK') ?? date('d-m-Y');
// raharja
$pelayananR = $this->request->getGet('pelayananR') ?? 1;
$tglStartR = $this->request->getGet('tglStartR') ?? date('d-m-Y');
$tglEndR = $this->request->getGet('tglEndR') ?? date('d-m-Y');
// simrs
$tglMulaiVclaim = $this->request->getGet('tglmulaivclaim') ?? date('d-m-Y', strtotime('-7 days'));
$tglAkhirVclaim = $this->request->getGet('tglakhirvclaim') ?? date('d-m-Y');
?>

<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<link href="<?= CSS_URL ?>spinner-overlay.css" rel="stylesheet" type="text/css">
<section class="content">
    <div class="card card-outline card-success card-outline-tabs">
        <div class="card-header p-0 border-bottom-0">
            <ul class="nav nav-tabs nav-justify" id="myTab" role="tablist">
                <li class="nav-item">
                    <a href="#monitoringkunjungan" class="nav-link" id="monitoringkunjungan-tab" data-toggle="tab">Kunjungan </a>
                </li>
                <li class="nav-item">
                    <a href="#monitoringhistori" class="nav-link" id="monitoringhistori-tab" data-toggle="tab">Histori Pelayanan Peserta</a>
                </li>
                <li class="nav-item">
                    <a href="#monitoringklaim" class="nav-link" id="monitoringklaim-tab" data-toggle="tab">Klaim</a>
                </li>
                <li class="nav-item">
                    <a href="#monitoringraharja" class="nav-link" id="monitoringraharja-tab" data-toggle="tab">Jasa Raharja</a>
                </li>
                <li class="nav-item">
                    <a href="#monitoringsimrs" class="nav-link" id="monitoringsimrs-tab" data-toggle="tab">SIMRS</a>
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
                <div class="tab-pane fade" id="monitoringkunjungan" role="tabpanel" aria-labelledby="monitoringkunjungan-tab">
                    Loading...
                </div>
                <div class="tab-pane fade" id="monitoringhistori" role="tabpanel" aria-labelledby="monitoringhistori-tab">
                    Loading...
                </div>
                <div class="tab-pane fade" id="monitoringklaim" role="tabpanel" aria-labelledby="monitoringklaim-tab">
                    Loading...
                </div>
                <div class="tab-pane fade" id="monitoringraharja" role="tabpanel" aria-labelledby="monitoringraharja-tab">
                    Loading...
                </div>
                <div class="tab-pane fade" id="monitoringsimrs" role="tabpanel" aria-labelledby="monitoringsimrs-tab">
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
    let monitoringLoadingCounter = 0;

    function storedValue(key, fallback) {
        return toDisplayDate(localStorage.getItem(key) || fallback);
    }

    function toDisplayDate(value) {
        if (!value) return value;
        const match = value.match(/^(\d{4})-(\d{2})-(\d{2})$/);
        if (match) return `${match[3]}-${match[2]}-${match[1]}`;
        return value;
    }

    function defaultPostData(target) {
        if (target === "#monitoringkunjungan") {
            return {
                pelayanan: "<?= esc($pelayanan) ?>",
                tgl: storedValue('tglvclaim', "<?= esc($tgl) ?>")
            };
        }
        if (target === "#monitoringhistori") {
            return {
                kartu: "<?= esc($kartu) ?>",
                tglStart: storedValue('tglmulaivclaim', "<?= esc($tglStart) ?>"),
                tglEnd: storedValue('tglakhirvclaim', "<?= esc($tglEnd) ?>")
            };
        }
        if (target === "#monitoringklaim") {
            return {
                pelayananK: "<?= esc($pelayananK) ?>",
                klaim: "<?= esc($klaim) ?>",
                tglK: storedValue('tglvclaim', "<?= esc($tglK) ?>")
            };
        }
        if (target === "#monitoringraharja") {
            return {
                pelayananR: "<?= esc($pelayananR) ?>",
                tglStartR: storedValue('tglmulaivclaim', "<?= esc($tglStartR) ?>"),
                tglEndR: storedValue('tglakhirvclaim', "<?= esc($tglEndR) ?>")
            };
        }
        if (target === "#monitoringsimrs") {
            const tglVclaim = toDisplayDate(localStorage.getItem('tglvclaim'));
            return {
                tglmulaivclaim: toDisplayDate(localStorage.getItem('tglmulaivclaim')) || tglVclaim || "<?= esc($tglMulaiVclaim) ?>",
                tglakhirvclaim: toDisplayDate(localStorage.getItem('tglakhirvclaim')) || tglVclaim || "<?= esc($tglAkhirVclaim) ?>"
            };
        }
        return {};
    }

    function saveMonitoringDateFilters(data) {
        const singleDate = data.tglvclaim || data.tgl || data.tglK;
        const startDate = data.tglmulaivclaim || data.tglStart || data.tglStartR;
        const endDate = data.tglakhirvclaim || data.tglEnd || data.tglEndR;

        if (singleDate) {
            localStorage.setItem('tglvclaim', singleDate);
        }
        if (startDate) {
            localStorage.setItem('tglmulaivclaim', startDate);
        }
        if (endDate) {
            localStorage.setItem('tglakhirvclaim', endDate);
        }
    }

    function loading_start() {
        monitoringLoadingCounter++;
        document.getElementById("overlay").style.display = "flex";
    }

    function loading_stop() {
        monitoringLoadingCounter = Math.max(0, monitoringLoadingCounter - 1);
        if (monitoringLoadingCounter === 0) {
            document.getElementById("overlay").style.display = "none";
        }
    }

    function loadTabContent(tabId, url, data = {}) {
        const $tab = $(tabId);
        if ($tab.data('loading') === true) return;
        $tab.data('loading', true);
        loading_start();

        fetch(url, {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: new URLSearchParams(data)
        })
            .then(function (response) {
                if (!response.ok) throw response;
                return response.text();
            })
            .then(function (html) {
                $tab.html(html);
                if ($tab.find('table').length && !$tab.find('table.server-side-table').length) {
                    var oTable =  $tab.find('table').dataTable({
                        select: {
                            style: 'single'  
                        },
                        "order": [[ 0, "asc" ]]
                    });
                }
            })
            .catch(function () {
                $tab.html("Gagal mengambil data");
            })
            .finally(function () {
                $tab.data('loading', false);
                loading_stop();
            });
    }
    function loadTarget(target, data = null) {
        const postData = data || defaultPostData(target);
        if (target === "#monitoringkunjungan") {
            loadTabContent(target, "<?=base_url()?>bpjsvclaim/monitoring_kunjungan", postData);
        } else if (target === "#monitoringhistori") {
            loadTabContent(target, "<?=base_url()?>bpjsvclaim/monitoring_histori", postData);
        } else if (target === "#monitoringklaim") {
            loadTabContent(target, "<?=base_url()?>bpjsvclaim/monitoring_klaim", postData);
        } else if (target === "#monitoringraharja") {
            loadTabContent(target, "<?=base_url()?>bpjsvclaim/monitoring_raharja", postData);
        } else if (target === "#monitoringsimrs") {
            loadTabContent(target, "<?=base_url()?>bpjsvclaim/monitoring_simrs", postData);
        }
    }
    $(document).ready(function(){
        let url = window.location.href;
        let urlObject = new URL(url);
        let params = new URLSearchParams(urlObject.search);
        if (params.get('tab') === 'simrs') {
            localStorage.setItem('activeTab', '#monitoringsimrs');
        }
        $('ul#myTab li a[data-toggle="tab"]').on('shown.bs.tab', function () {
            let target = $(this).attr("href");
            if ($(target).html().includes("Loading...")) { 
                loadTarget(target);
            }
            localStorage.setItem('activeTab', target);
        });
        let activeTab = localStorage.getItem('activeTab');
        if (activeTab && activeTab !== '' && $.inArray(activeTab, ['#monitoringkunjungan', '#monitoringhistori', '#monitoringklaim', '#monitoringraharja', '#monitoringsimrs']) !== -1) {
            $('a[href="' + activeTab + '"]').tab('show');
            loadTarget(activeTab);
        } else {
            $('#monitoringkunjungan-tab').tab('show');
            loadTarget('#monitoringkunjungan');
        }

        $('#myTabContent').on('submit', 'form', function (event) {
            event.preventDefault();
            const target = '#' + $(this).closest('.tab-pane').attr('id');
            const data = {};
            $(this).serializeArray().forEach(function (item) {
                data[item.name] = item.value;
            });
            saveMonitoringDateFilters(data);
            loadTarget(target, data);
        });
    });
</script>
<?= $this->endSection() ?>
