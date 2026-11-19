<?php
use App\Libraries\Lantrian;
use App\Models\Mapp;
$this->mapp = new Mapp();
use App\Libraries\Lapp;

$this->lapp = new Lapp();
$this->request = \Config\Services::request();
$this->antrean = new Lantrian();

$queueId = uniqid('antrean_', true);
?>
<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<style>
.kiosk-header {
    text-align: center;
    margin-bottom: 40px;
}

.logo-kiosk {
    width: 120px;
    margin-bottom: 15px;
}

.kiosk-title {
    font-size: 2.6rem;
    font-weight: 700;
    text-align: center;
    margin-bottom: 30px;
    letter-spacing: 1.5px;
    color: #0d572c;
    text-transform: uppercase;
    background: linear-gradient(90deg, #0f8a3c, #0d572c);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    padding-bottom: 10px;
    border-bottom: 3px solid rgba(13, 87, 44, 0.3);
    width: fit-content;
    margin-left: auto;
    margin-right: auto;
}

.card-body.center-content {
    min-height: 70vh;
    display: grid;
    place-items: center;
    gap: 20px;
}

.center-content .row {
    width: 100%;
}

.center-content .col-md-12 {
    width: 100%;
}

.btn-custom {
    outline: none;
    cursor: pointer;
    border: none;
    display: block;
    width: 100%;
    padding: 20px 20px;
    border-radius: 25px;
    font-size: 28px;
    font-weight: 600;
    height: 150px;
    background: rgba(255,255,255,0.10);
    backdrop-filter: blur(10px);
    color: #fff;
    position: relative;
    overflow: hidden;
    transition: 0.25s ease;
    box-shadow: 0 10px 25px rgba(0,0,0,0.18);
}

.btn-custom:hover {
    transform: translateY(-2px);
    box-shadow: 0 12px 30px rgba(0,0,0,0.25);
}

.btn-custom:active {
    transform: translateY(0px);
}

.btn-custom span {
    font-size: 44px;
    display: block;
    margin-top: 10px;
    font-weight: bold;
    letter-spacing: 1px;
}

.btn-success {
    background: linear-gradient(135deg, #1b8f3d, #14692d);
}
.btn-danger {
    background: linear-gradient(135deg, #c0392b, #8e241a);
}

.btn-custom-detail {
    outline: none;
    cursor: pointer;
    border: none;
    display: flex;
    flex-direction: column;
    justify-content: center;
    height: 125px;
    width: 100%;
    padding: 10px;
    border-radius: 16px;
    font-size: 13px;
    font-weight: 600;
    color: #fff;
    letter-spacing: 0.5px;
    transition: 0.25s ease;
    box-shadow: 0 6px 18px rgba(0,0,0,0.15);
}

.btn-custom-detail:hover {
    transform: translateY(-2px);
}

.modal-content {
    border-radius: 20px;
    overflow: hidden;
    border: none;
    box-shadow: 0 15px 40px rgba(0,0,0,0.25);
}

.modal-body {
    padding: 32px 28px;
    background: #f4f7fa;
}

.nama-poli {
    font-size: 15px;
    font-weight: 700;
    letter-spacing: .3px;
    margin-bottom: 3px;
}

.nama-dokter {
    font-size: 12px;
    font-weight: 400;
    line-height: 1.35;
    min-height: 32px;
    margin-bottom: 4px;
}

.jadwal {
    font-size: 12px;
    opacity: 0.9;
    line-height: 1.3;
    margin-top: 4px;
}

.row,
.col-sm-3 {
    animation: fadeInUp 0.35s ease;
}

@keyframes fadeInUp {
    from { opacity: 0; transform: translateY(12px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>

<section class="content">
    <div class="card card-outline card-info">
        <div class="card-header">
            <h3 class="card-title"><?= METATITLE ?> </h3>
            <div class="card-tools">
                <button type="button" class="btn btn-tool btn-xs" data-card-widget="maximize">
                    <i class="fas fa-expand"></i>
                </button>
            </div>
        </div>

        <div class="card-body center-content">

            <div class="kiosk-header">
                <img src="<?=UPLOAD_URL?>images/logo/<?=LOGO_KECIL?>" class="logo-kiosk">
                <h2 class="kiosk-title">Silakan Pilih Layanan</h2>
            </div>
            <?php foreach ($display as $row) : ?>
                <div class="row">
                    <div class="col-md-12">
                        <button 
                            class="btn-custom btn-success btn-block btn-channel" 
                            data-channel="<?= $row['ID'] ?>" 
                            data-code="<?= $row['CODE'] ?>"
                        >
                            <p class="title-channel"><?= $row['NAME'] ?></p>
                        </button>
                    </div>
                </div>
            <?php endforeach; ?>

        </div>
    </div>
</section>

<!-- Modal Detail Antrean -->
<div class="modal fade" id="detail-antrean">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-body">

                <div class="row" id="list-poli">
                </div>

            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
<?= $this->section('add_script') ?>
<?= $js_global ?>
<script type="text/javascript">
function load() {
    $("#list-poli").html(`
        <div class='col-12 text-center py-5'>
            <div class='spinner-border text-success'></div>
            <p>Memuat jadwal...</p>
        </div>
    `);
}
function close_load() {
    $("#detail-antrean").modal('hide');
}
async function cek_deviceId() {
    if(localStorage.getItem('deviceId') != null) return true;
    load();
    const url = "<?= base_url('antrian/getDeviceId') ?>";
    try {
        const socketPromise = waitSocketEvent('deviceId', '<?= $queueId ?>');
        await $.ajax({
            url: url,
            type: "POST",
            data: { id: '<?= $queueId ?>' },
            dataType: "json"
        });
        const socketData = await socketPromise;
        console.log('Data from socket:', socketData);
        localStorage.setItem('deviceId', socketData.deviceId);
        return true;
    } catch (err) {
        if (err.message === 'SOCKET_TIMEOUT') {
            toastr.error('Socket user mati (timeout)');
        } else {
            toastr.error(err.responseJSON?.error || "Socket user mati");
        }
        close_load();
        return false;
    }
}

$(document).ready(function() {
    $('.btn-channel').click(function() {
        const channel_id = $(this).data('channel');
        if(channel_id == '1' || channel_id == '2') {
            $("#detail-antrean").modal({backdrop: 'static',keyboard: false});
            loadDetail(channel_id);
        }
    })
});
function loadDetail(channel) {
    load();
    const url = "<?= base_url('antrian/get_jadwal') ?>";
    let request = $.ajax({
        url: url,
        type: "POST",
        data: {
            jenis: channel,
        },
        dataType: "json"
    });

    request.done(function(res) {
        if (!res.data || res.data.length === 0) {
            $("#list-poli").html(`
                <div class="col-sm-12">
                    <button class="btn-custom-detail btn-danger btn-out" style="height: 55px;">
                        <span>Mohon maaf, jadwal tidak ada</span>
                    </button>
                </div>
            `);
            return;
        }

        let html = "";

        res.data.forEach(row => {
            html += `<div class="col-sm-3 mb-3">
                        <button class="btn-custom-detail btn-success btn-poli" 
                            data-channel="${channel}"
                            data-jadwal="${row.ID}"
                            data-poli="${row.IDPOLY}"
                            data-dpjp="${row.DPJP}">
                            <div class="nama-poli">${row.NAMA}</div>
                            <div class="nama-dokter">${(row.fullname || '')}</div>
                            <div class="jadwal">(${row.JAM_MULAI} - ${row.JAM_SELESAI})</div>
                    </button>
                </div>`;
        });

        html += `
            <div class="col-sm-12">
                <button class="btn-custom-detail btn-danger btn-out" style="height: 55px;">
                    <span>Close</span>
                </button>
            </div>
        `;

        $("#list-poli").html(html);
    });

    request.fail(function(xhr) {
        $("#list-poli").html(`
            <div class="col-sm-12">
                <button class="btn-custom-detail btn-danger btn-out" style="height: 55px;">
                    <span>Error</span>
                </button>
            </div>
        `);
        let msg = xhr.responseJSON?.error || "Gagal Mengambil Data";
		toastr.error(msg);
    });
}

$(document).on('click', '.btn-poli', function() {
    const channel = $(this).data('channel');
    const jadwal = $(this).data('jadwal');
    const poli = $(this).data('poli');
    const dpjp = $(this).data('dpjp');
    prosesPrint(channel, jadwal, poli, dpjp);
});

$(document).on('click', '.btn-out', function() {
    $("#detail-antrean").modal('hide');
});

async function prosesPrint(channel, jadwal, poli, dpjp) {
    let device = true;
    if (localStorage.getItem('deviceId') == null) {
        device = await cek_deviceId();
    }
    if (device) {
        await print_antrian(channel, jadwal, poli, dpjp);
    }
}

async function print_antrian(channel, jadwal, poli, dpjp) {
    load();
    const deviceId = localStorage.getItem('deviceId');
    const queueId = '<?= $queueId ?>';
    const url = "<?= base_url('antrian/send_antrean_register') ?>";
    try {
        const socketPromise = waitSocketEvent('printantrean', queueId, deviceId);

        const result = await $.ajax({
            url: url,
            type: "POST",
            data: {
                channel,
                jadwal,
                poli,
                dpjp,
                deviceId,
                queueId
            },
            dataType: "json"
        });
        
        const socketData = await socketPromise;

        console.log('Data from socket:', socketData);
        if (socketData.success == true) {
            saveAntrean(channel, jadwal, poli, dpjp);
            close_load();
            return true;
        } else {
            let msg = socketData.error || "Gagal Ambil Tiket";
            toastr.error(msg);
            close_load();
            return false;
        }
    } catch (err) {
        if (err.message === 'SOCKET_TIMEOUT') {
            toastr.error('Gagal Tersambung ke printer');
        } else {
            toastr.error(err.responseJSON?.error || "Gagal Tersambung ke printer");
        }
        close_load();
        return false;
    }
}

function saveAntrean(channel, jadwal, poli, dpjp) {
    const url = "<?= base_url('antrian/create_antrian_regular') ?>";
    let request = $.ajax({
        url: url,
        type: "POST",
        data: {
            channel: channel,
            jadwal: jadwal,
            poli: poli,
            dpjp: dpjp,
        },
        dataType: "json"
    });

    request.done(function(result) {
        toastr.success(result.message);
    });

    request.fail(function(xhr) {
        let msg = xhr.responseJSON?.error || "Gagal Ambil Tiket";
		toastr.error(msg);
    });
}
</script>
<?= $this->endSection() ?>