<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<?php

use App\Helpers\BpjsHelper;
use App\Libraries\Lantrian;
use App\Models\Mapp;
use App\Libraries\Lapp;

$this->mapp = new Mapp();
$this->lapp = new Lapp();
$this->request = \Config\Services::request();
$this->antrean = new Lantrian();
$this->helper = new BpjsHelper();

?>
<link rel="stylesheet" href="<?=CSS_URL?>montserrat.css">

<style>
.video-container {
    position: relative;
    width: 100%;
}

.video {
    width: 100%;
    height: 355px;

}

.card-loket {
    background-color: #004e96;
    text-align: center;
    padding: 10px;
    border-right: 1px solid #FFF;
    border-radius: 8px;
}

.title-loket {
    font-size: 20px;
    font-family: Montserrat, sans-serif;
    font-weight: 600;
    color: #FFF;
}

.text-antrian {
    font-size: 30px;
    font-family: Montserrat, sans-serif;
    font-weight: 800;
    color: #FFF;
}

.farmasi-antrian {
    font-size: 64px;
    font-weight: 800;
    line-height: 1;
}

.farmasi-pasien {
    font-size: 30px;
    font-weight: 700;
    line-height: 1.15;
    min-height: 70px;
}

.farmasi-resep {
    font-size: 14px;
    font-weight: 700;
    letter-spacing: 0;
}

.farmasi-stat-label {
    font-size: 12px;
    line-height: 1.2;
}

.farmasi-stat-value {
    font-size: 22px;
    font-weight: 800;
    line-height: 1;
}
</style>
<section class="content">
    <div class="card card-outline card-info">
        <div class="card-header">
            <h3 class="card-title"><?= METATITLE ?></h3>
            <?= card_element() ?>
        </div>
        <div class="card-body">
            <audio id="bell" src="<?php echo base_url('assets/audio/Airport_Bell.mp3'); ?>"></audio>
            <audio id="nomor-antrian" src="<?php echo base_url('assets/audio/antrian/female-vero/nomor-antrian.mp3'); ?>"></audio>
            <audio id="silakan-menuju" src="<?php echo base_url('assets/audio/antrian/female-vero/silakan-menuju.mp3'); ?>"></audio>
            <audio id="bgAudio" loop autoplay>
                <source src="<?= base_url('assets/audio/background.mp3') ?>" type="audio/mpeg">
            </audio>
            <div class="row display-farmasi">
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>

<?= $this->section('add_script') ?>
<?= $js_global ?>
<link rel="stylesheet" href="<?=PLUGIN_URL?>bs-multiselect/css/bootstrap-multiselect.css" type="text/css">
<script type="text/javascript" src="<?=PLUGIN_URL?>bs-multiselect/js/bootstrap-multiselect.js"></script>
<script>
socket.on('updateQueueFarmasi', (data) => {
    console.log('Data received from server:', data);
    updateQueueDisplay(data);
});

function updateQueueDisplay(data) {
    if (data.action === 'call-farmasi') {
        updateDisplay();
        enqueuePanggil(data.nomor, data.code);
    }
}
</script>
<script type="text/javascript">
$(document).ready( function () {
    updateDisplay();
});

function updateDisplay() {
    const bgAudio = document.getElementById('bgAudio');
    bgAudio.volume = 0.01; // 1%
    bgAudio.play().catch(() => {});

    let isi = '';
    const url = "<?= base_url('antrian/update_farmasi_display') ?>";
    let request = $.ajax({
        url: url,
        type: "POST",
        dataType: "json"
    });

    request.done(function(result) {
        let lebar = 6;
        const displayData = getUniqueDisplayData(result.data || []);
        displayData.forEach(function(value, index) {
            const jenisResep = formatJenisResep(value.JENIS_RESEP);
            const isRacikan = jenisResep.toLowerCase() === 'racikan';
            const totalAntrian = formatNumber(value.TOTAL_ANTRIAN);
            const totalRacik = formatNumber(value.TOTAL_RACIK);
            const totalNonRacik = formatNumber(value.TOTAL_NONRACIK);
            const resepClass = isRacikan ? 'badge-warning' : 'badge-success';

            isi += `<div class="col-md-${lebar} mb-3">
                <div class="card h-100 shadow-sm">
                    <!-- Header Poli / Dokter -->
                    <div class="card-header text-center text-white" style="background:#004e96;">
                        <div class="font-weight-bold" style="font-size:22px;">
                            ${value.NAMAPOLY}
                        </div>
                        <div style="font-size:16px;">
                            ${value.NAMADPJP} (${value.JAM_MULAI} - ${value.JAM_SELESAI})
                        </div>
                    </div>
                    <!-- Nomor Antrian -->
                    <div class="card-body text-center d-flex flex-column">
                        <div class="border mb-3 py-3">
                            <div class="farmasi-antrian">
                                ${value.ANTRIAN}
                            </div>
                            <div class="farmasi-pasien px-2 mt-2">
                                ${escapeHtml(value.NAMAPASIEN || '-')}
                            </div>
                            <div class="mt-2">
                                <span class="badge ${resepClass} farmasi-resep">${jenisResep}</span>
                            </div>
                        </div>
                        <!-- Statistik -->
                        <div class="row mt-auto">
                            <div class="col-4">
                                <div class="bg-info text-white py-2 rounded">
                                    <div class="farmasi-stat-label">Total Resep</div>
                                    <div class="farmasi-stat-value">
                                        ${totalAntrian}
                                    </div>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="bg-info text-white py-2 rounded">
                                    <div class="farmasi-stat-label">Racikan</div>
                                    <div class="farmasi-stat-value">
                                        ${totalRacik}
                                    </div>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="bg-info text-white py-2 rounded">
                                    <div class="farmasi-stat-label">Non Racikan</div>
                                    <div class="farmasi-stat-value">
                                        ${totalNonRacik}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>`;
        });
        $('.display-farmasi').html(isi);
    });
}

function getUniqueDisplayData(data) {
    const seen = {};

    return data.filter(function(value) {
        const key = value.ID || value.IDREG_ANTRIAN || value.ANTRIAN;
        if(seen[key]) {
            return false;
        }

        seen[key] = true;
        return true;
    });
}

function formatNumber(value) {
    const number = parseInt(value, 10);
    return isNaN(number) ? 0 : number;
}

function formatJenisResep(value) {
    if(!value) {
        return '-';
    }

    return value
        .toString()
        .replace(/_/g, ' ')
        .replace(/\b\w/g, function(char) {
            return char.toUpperCase();
        });
}

function escapeHtml(value) {
    return value
        .toString()
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
}

// ===============================
// PEMECAH ANGKA SESUAI AUDIO ANDA
// ===============================
function pecahAngka(n) {
    const list = [];
    // RIBUAN (2000–9000)
    if (n >= 2000) {
        let ribu = Math.floor(n / 1000) * 1000;
        list.push(ribu + ".mp3");
        n = n % 1000;
    }
    // KHUSUS 1000
    if (n >= 1000) {
        list.push("1000.mp3");
        n = n % 1000;
    }
    // RATUSAN (200–900)
    if (n >= 200) {
        let ratus = Math.floor(n / 100) * 100;
        list.push(ratus + ".mp3");
        n = n % 100;
    }
    // KHUSUS 100
    if (n >= 100) {
        list.push("100.mp3");
        n = n % 100;
    }
    // 1–20 (langsung play)
    if (n > 0 && n <= 20) {
        list.push(n + ".mp3");
        return list;
    }
    // PULUHAN BULAT (30,40,...)
    if (n >= 30 && n % 10 === 0) {
        list.push(n + ".mp3");
        return list;
    }
    // PULUHAN TIDAK BULAT (misal 23 → 20 + 3)
    if (n > 20) {
        let puluh = Math.floor(n / 10) * 10;
        let satuan = n % 10;
        if (puluh >= 20) list.push(puluh + ".mp3");
        if (satuan > 0) list.push(satuan + ".mp3");
    }
    return list;
}

// ===============================
// PEMAIN AUDIO BERURUTAN
// ===============================
function playAudioList(files, base_path, startDelay) {
    let delay = startDelay;
    files.forEach(file => {
        setTimeout(() => {
            new Audio(base_path + file).play();
        }, delay);
        delay += 700; // jeda antar suara
    });
    return delay;
}

let panggilQueue = [];
let isPanggilRunning = false;

function enqueuePanggil(antrian, code) {
    panggilQueue.push({ antrian, code });
    processPanggilQueue();
}

function processPanggilQueue() {
    if(isPanggilRunning || panggilQueue.length === 0) {
        return;
    }

    isPanggilRunning = true;
    const item = panggilQueue.shift();
    const totalWaktu = panggil(item.antrian, item.code);

    setTimeout(function() {
        isPanggilRunning = false;
        processPanggilQueue();
    }, totalWaktu + 1000);
}

// ===============================
// FUNGSI PANGGIL YANG SUDAH DIGABUNG
// ===============================
function panggil(antrian, code) {
    const audioBell  = document.getElementById("bell");
    const audioNomor  = document.getElementById("nomor-antrian");
    const audioMenuju = document.getElementById("silakan-menuju");

    let asset_audio = "<?php echo base_url('assets/audio/antrian/female-vero/'); ?>";
    // RESET & PLAY "nomor antrian"
    audioBell.currentTime = 0;
    audioBell.play();

    let totalWaktu = (audioBell.duration || 2) * 1000;
    // NOMOR ANTRIAN
    setTimeout(() => {
        audioNomor.currentTime = 0;
        audioNomor.play();
    }, totalWaktu);
    totalWaktu += 1200;
    // PUTAR KODE HURUF/ANGKA
    let kode = code.split('');
    kode.forEach(c => {
        setTimeout(() => {
            new Audio(`${asset_audio}${c}.mp3`).play();
        }, totalWaktu);
        totalWaktu += 700;
    });
    // PUTAR ANGKA ANTRIAN (PECAH)
    const audioAntrianList = pecahAngka(antrian);
    totalWaktu = playAudioList(audioAntrianList, asset_audio, totalWaktu);

    return totalWaktu;
}
</script>
<?= $this->endSection() ?>
