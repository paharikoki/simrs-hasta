<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<?php

use App\Libraries\Lantrian;

$this->antrean = new Lantrian();

$antrianBesar = $displayMax[0]['ANTRIAN'] ?? '0';
?>
<link rel="stylesheet" href="<?=CSS_URL?>montserrat.css">

<style>
.video-container {
    position: relative;
    width: 100%;
    height: 100%;
    object-fit: contain; /* atau cover */
    display: block;
}

.card-loket {
    background-color: #004e96;
    text-align: center;
    padding: 10px;
    border-right: 1px solid #FFF;
    border-radius: 8px;
}

.title-loket {
    font-size: 30px;
    font-family: Montserrat, sans-serif;
    font-weight: 1000;
    color: #FFF;
}

.text-antrian {
    font-size: 90px;
    font-family: Montserrat, sans-serif;
    font-weight: 1000;
    color: #FFF;
}
</style>
<section class="content">
    <div class="card card-outline card-info">
        <div class="card-header">
            <h3 class="card-title"><?= METATITLE ?></h3>
            <?= card_element() ?>
        </div>
        <div class="card-body">
            
            <audio id="bell" src="<?= base_url('assets/audio/Airport_Bell.mp3'); ?>"></audio>
            <audio id="nomor-antrian" src="<?= base_url('assets/audio/antrian/female-vero/nomor-antrian.mp3'); ?>"></audio>
            <audio id="silakan-menuju" src="<?= base_url('assets/audio/antrian/female-vero/silakan-menuju.mp3'); ?>"></audio>
            <audio id="loket" src="<?= base_url('assets/audio/antrian/female-vero/loket.mp3'); ?>"></audio>

            <div class="row">
                <div class="col-md-6">
                    <div class="card card-primary">
                        <div class="card-body">
                            <div
                                style="border:1px solid #DDD;text-align: center;vertical-align: middle;background-color:#004e96;">
                                <p style="font-size: 70px;color:#FFF;font-family: 'Montserrat', sans-serif;font-weight: 700;">
                                    LOKET <span id="no_loket"><?= $displayMax[0]['ID_LOKET'] ?? ''; ?></span>
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="card card-info">
                        <div class="card-header" style="background:#004e96;">
                            <h3 class="card-title" style="font-size: 20px;color:#FFF;font-family: 'Montserrat', sans-serif;font-weight: bold;">No. Antrian</h3>
                        </div>
                        <div class="card-body">
                            <div style="border:1px solid #DDD;text-align: center;vertical-align: middle;">
                                <p style="font-size: 180px;font-family: 'Montserrat', sans-serif;font-weight:1000;" id="nomor_antrian">
                                    <?= $antrianBesar ?>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card">
                        <div class="card-body" style="padding:0;">
                            <video
                                id="localVideo"
                                class="video-container"
                                width="640"
                                height="390"
                                autoplay
                                muted
                                loop
                                playsinline
                                controls="false"
                                disablepictureinpicture
                                controlslist="nodownload noplaybackrate nofullscreen"
                            >
                                <source src="<?= base_url('assets/video/RSHASTA1.mp4') ?>" type="video/mp4">
                            </video>
                            <!-- <div class="video-container" id="play">
                            </div> -->
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <?php foreach ($this->antrean->get_loket() as $key => $row) : ?>
                <div class="col-md-3">
                    <div class="card-loket">
                        <p class="title-loket"><?= $row; ?></p>
                        <p class="text-antrian" id="loket_nomor<?= $key; ?>">
                            <?php
                            $antrean = '0';
                            foreach($loketMax as $value) {
                                if($key == $value['ID_LOKET']) {
                                    $antrean = $value['ANTRIAN'];
                                    break;
                                }
                            }
                            echo $antrean;
                            ?>
                        </p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

        </div>
    </div>
</section>

<?= $this->endSection() ?>

<?= $this->section('add_script') ?>
<?= $js_global ?>
<script>
socket.on('updateQueue', (data) => {
    console.log('Data received from server:', data);
    updateQueueDisplay(data);
});

function updateQueueDisplay(data) {
    if (data.action === 'call-register') {
        let antrean = data.code + '-' + data.nomor;
        $('#loket_nomor' + data.loket).text(antrean);
        $('#no_loket').text(data.loket);
        $('#nomor_antrian').text(antrean);
        panggil(data.nomor, data.loket, data.code);
    }
}

const video = document.getElementById('localVideo');
video.play().catch(err => {
    console.log('Autoplay diblokir browser:', err);
});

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

// ===============================
// FUNGSI PANGGIL YANG SUDAH DIGABUNG
// ===============================
function panggil(antrian, loket, code) {
    // KECILKAN VOLUME YOUTUBE
    if (video) {
        video.muted = false;
        video.volume = 0.1;
        video.play().catch(() => {});
    }
    // if (player && player.setVolume) {
    //     player.setVolume(10);
    // }

    const audioBell  = document.getElementById("bell");
    const audioNomor  = document.getElementById("nomor-antrian");
    const audioMenuju = document.getElementById("silakan-menuju");
    const audioLoket  = document.getElementById("loket");

    let asset_audio = "<?php echo base_url('assets/audio/antrian/female-vero/'); ?>";
    // RESET & PLAY "nomor antrian"
    audioBell.currentTime = 0;
    audioBell.play();
    // Tunggu kalau durasi belum ready
    audioBell.onloadedmetadata = () => mulaiPanggilan();
    if (audioBell.readyState >= 1) mulaiPanggilan();

    function mulaiPanggilan() {
        let totalWaktu = audioBell.duration * 700;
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
        // SILAKAN MENUJU
        totalWaktu += 700;
        setTimeout(() => {
            audioMenuju.currentTime = 0;
            audioMenuju.play();
        }, totalWaktu);
        // LOKET
        totalWaktu += 1200;
        setTimeout(() => {
            audioLoket.currentTime = 0;
            audioLoket.play();
        }, totalWaktu);
        // NOMOR LOKET (PECAH)
        totalWaktu += 700;
        setTimeout(() => {
            new Audio(`${asset_audio}${loket}.mp3`).play();
        }, totalWaktu);
        // const audioLoketList = pecahAngka(loket);
        // playAudioList(audioLoketList, asset_audio, totalWaktu);

        // setelah total audio selesai
        setTimeout(() => {
            if (video) {
                video.muted = false;
                video.volume = 1;
                video.play().catch(() => {});
            }
            // if (player && player.setVolume) {
            //     player.setVolume(100); // volume kembali normal
            // }
        }, totalWaktu + 1000);
    }
}
</script>
<?= $this->endSection() ?>