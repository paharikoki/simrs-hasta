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
<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<section class="content">
    <div class="card card-outline card-info">
        <div class="card-header">
            <h3 class="card-title">Panggil Antrean Pendaftaran</h3>
            <?= card_element() ?>
        </div>
        <div class="card-body">
            <form role="form" id="formLoket" method="post">
                <div class="row match-height pb-2">
                    <div class="col-lg-2 col-md-2"><?= $this->helper->select_keyval('selloket', '', $this->antrean->get_loket(), 'required', 'Loket') ?></div>
                    <div class="col-lg-2 col-md-2"><?= $this->helper->select_keyval('selchannel', '', $this->antrean->get_channel_display(), 'required', 'Channel') ?></div>
                    <div class="col-lg-2 col-md-2 selpoli"><?= $this->helper->select_keyval('selpoli', '', $this->antrean->get_poli_array(), '', 'Poli/Klinik') ?></div>
                    <div class="col-lg-2 col-md-2"><?= $this->helper->select_keyval('selbayar', '', $this->antrean->get_bayar_array(), '', 'Cara Bayar') ?></div>
                    <div class="col-lg-2 col-md-2"><?= $this->helper->select_keyval('selkedatangan', '', ['1' => 'Datang Langsung', '2' => 'Reservasi'], '', 'Cara Kedatangan') ?></div>
                    <div class="col-lg-2 col-md-2"><button id="refresh" type="submit" class="btn btn-sm btn-primary"><i class="fa fa-spinner"></i> Refresh </button></div>
                </div>
            </form>
            <div class="row align-items-stretch">
                <div class="col-md-8 d-flex">
                    <div class="card card-info loket-display w-100">
                        <!-- isi card -->
                    </div>
                </div>

                <div class="col-md-4 d-flex">
                    <div class="btn-proccess mb-5 mt-auto w-100">
                        <!-- tombol process -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('add_script') ?>
<?= $js_global ?>
<script>
    socket.on('updateAntreanChannel', (data) => {
        console.log('Data received from server:', data);
        updateAntreanChannelDisplay(data);
    });

    function updateAntreanChannelDisplay(data) {
        if (data.action === 'take') {
            let activeChannel = localStorage.getItem('activeChannel');
            if (data.data.id == activeChannel) {
                updateDisplay();
            }
        }
    }
</script>
<script type="text/javascript">
    $(document).ready(function() {
        $('#selchannel').on('change', function() {
            let channel = $(this).val();
            if (channel != 1) {
                $('.selpoli').html('<?= $this->helper->select_keyval('selpoli', '', $this->antrean->get_penunjang_array(), '', 'Poli/Klinik') ?>');
                localStorage.setItem('activePoliReg', '');
            } else {
                $('.selpoli').html('<?= $this->helper->select_keyval('selpoli', '', $this->antrean->get_poli_array(), '', 'Poli/Klinik') ?>');
            }
        });

        $('#formLoket').validate({
            onkeyup: false,
            submitHandler: function(form) {
                let $this = $('button#refresh');
                $this.button('loading');
                let loket = $('#selloket').val();
                let channel = $('#selchannel').val();
                let poli = $('#selpoli').val();
                let bayar = $('#selbayar').val();
                let kedatangan = $('#selkedatangan').val();
                localStorage.setItem('activeLoket', loket);
                localStorage.setItem('activeChannel', channel);
                localStorage.setItem('activePoliReg', poli);
                localStorage.setItem('activeBayarReg', bayar);
                localStorage.setItem('activeKedatanaganReg', kedatangan);
                $('.loket-display').html(`
                <div class='col-12 text-center py-5'>
                    <div class='spinner-border text-success'></div>
                    <p>Memuat panggilan...</p>
                </div>
            `);
                updateDisplay();
                $this.button('reset');
                return false;
            },
            errorElement: 'span',
            errorPlacement: function(error, element) {
                error.addClass('invalid-feedback');
                element.closest('.form-group').append(error);
            },
            highlight: function(element, errorClass, validClass) {
                $(element).addClass('is-invalid');
            },
            unhighlight: function(element, errorClass, validClass) {
                $(element).removeClass('is-invalid');
            }
        });

        updateDisplay();
    });

    function updateDisplay() {
        let activeLoket = localStorage.getItem('activeLoket');
        let activeChannel = localStorage.getItem('activeChannel');
        let activePoliReg = localStorage.getItem('activePoliReg');
        let activeBayarReg = localStorage.getItem('activeBayarReg');
        let activeKedatanaganReg = localStorage.getItem('activeKedatanaganReg');
        if (activeLoket != null && activeChannel != null && activePoliReg != null) {
            if (activeChannel != 1) $('.selpoli').html('<?= $this->helper->select_keyval('selpoli', '', $this->antrean->get_penunjang_array(), '', 'Poli/Klinik') ?>');
            else $('.selpoli').html('<?= $this->helper->select_keyval('selpoli', '', $this->antrean->get_poli_array(), '', 'Poli/Klinik') ?>');
            $('#selloket').val(activeLoket);
            $('#selchannel').val(activeChannel);
            $('#selpoli').val(activePoliReg);
            $('#selbayar').val(activeBayarReg);
            $('#selkedatangan').val(activeKedatanaganReg);
            let namaLoket = <?= json_encode($this->antrean->get_loket()) ?>[activeLoket];
            let namaChannel = <?= json_encode($this->antrean->get_channel_display()) ?>[activeChannel];
            let codeChannel = <?= json_encode($this->antrean->get_code_channel_display()) ?>[activeChannel];

            const url = "<?= base_url('antrian/panggilan_register_channel') ?>";
            let request = $.ajax({
                url: url,
                type: "POST",
                data: {
                    channel: activeChannel,
                    poli: activePoliReg,
                    loket: activeLoket,
                    bayar: activeBayarReg,
                    kedatangan: activeKedatanaganReg,
                },
                dataType: "json"
            });

            request.done(function(result) {
                let isi = '';
                let disabled = false;
                if (result.status == 'success') {
                    let id_before;
                    result.data.forEach(function(value, index) {
                        let code = value.ANTRIAN.split('-')[0];
                        if (index == 0) {
                            let poliorpenunjang = activeChannel == 1 ? <?= json_encode($this->antrean->get_poli_array()) ?> : <?= json_encode($this->antrean->get_penunjang_array()) ?>;
                            let klinik = value.IDPOLY != null ? '<br>' + poliorpenunjang[value.IDPOLY] : '';
                            let dpjp = value.fullname != null ? `<p style="font-size: 20px;" id="dokter">${value.fullname}</p>` : '';
                            let namaPasien = value.NAMAPASIEN && value.NAMAPASIEN.trim() !== '' ?
                                `<div style="font-size:24px; font-weight:600;" class="mt-1">${$('<div>').text(value.NAMAPASIEN).html()}</div>` :
                                '';
                            let alert = (value.STATUS == 'terpanggil' || value.STATUS == 'selesai') ? 'alert-info' : (value.STATUS == 'lewati' ? 'alert-warning' : 'alert-danger');
                            let message = (value.STATUS == 'terpanggil' || value.STATUS == 'selesai') ? 'Sudah dipanggil' : (value.STATUS == 'lewati' ? 'Sudah dipanggil tapi dilewati' : 'Belum dipanggil');
                            let messageNext = result.data.length > 1 && (value.STATUS == 'terpanggil' || value.STATUS == 'selesai') ? ', silahkan panggilan selanjutnya' : (value.STATUS == 'lewati' ? ', silahkan panggil ulang' : '');
                            let btnActive = value.STATUS == 'terpanggil' ? (value.IDXDAFTAR == null ? 1 : 0) : 0;
                            id_before = value.ID_REG;
                            let link = activeChannel == 1 ? '<?= base_url('registrasi/pendaftaranrajal') ?>' : '<?= base_url('registrasi/pendaftaran_penunjang') ?>';
                            let ja = '';
                            let jp = '';
                            if (value.JAM_AMBIL != null && value.JAM_PANGGIL != null) {
                                let DateAmbil = new Date(value.JAM_AMBIL.replace(" ", "T"));
                                let DatePanggil = new Date(value.JAM_PANGGIL.replace(" ", "T"));
                                let jamAmbil = String(DateAmbil.getHours()).padStart(2, "0");
                                let menitAmbil = String(DateAmbil.getMinutes()).padStart(2, "0");
                                let detikAmbil = String(DateAmbil.getSeconds()).padStart(2, "0");
                                let jamPanggil = String(DatePanggil.getHours()).padStart(2, "0");
                                let menitPanggil = String(DatePanggil.getMinutes()).padStart(2, "0");
                                let detikPanggil = String(DatePanggil.getSeconds()).padStart(2, "0");
                                ja = `${jamAmbil}:${menitAmbil}:${detikAmbil}`;
                                jp = `${jamPanggil}:${menitPanggil}:${detikPanggil}`;
                            }
                            isi += `<div class="card-header">
                            <h3 class="text-center text-bold">${namaLoket}</h3>
                        </div>
                        <div class="card-body d-flex flex-column">
                            <div class="alert ${alert}" role="alert">
                                <i class="fa fa-info-circle mr-1"></i>
                                ${message}${messageNext}
                            </div>
                            <!-- Statistik -->
                            <div class="row text-center mb-3">
                                <div class="col-6">
                                    <div class="alert alert-info h-100 mb-0">
                                        <div>Total Antrian</div>
                                        <div class="h4 mb-0">${value.TOTAL_ANTRIAN}</div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="alert alert-danger h-100 mb-0">
                                        <div>Belum Diproses</div>
                                        <div class="h4 mb-0">${value.BELUM_PROSES}</div>
                                    </div>
                                </div>
                            </div>
                            <!-- Nomor Antrian -->
                            <div class="text-center border py-3 mb-3">
                                <div style="font-size:80px; font-weight:bold;" id="nomor">
                                    ${value.ANTRIAN}
                                </div>
                                ${namaPasien}
                                <div style="font-size:30px;" id="channel_value">
                                    ${namaChannel} ${klinik}
                                </div>
                                ${dpjp}
                            </div>
                            <!-- Tombol Proses -->
                            <div class="row text-center">
                                <div class="col-md-3 mb-2">
                                    <button type="button" class="btn btn-secondary btn-block"
                                        id="btn-panggil" data-id="${value.ID_REG}" data-antrean="${value.ANTRIAN}">
                                        <i class="fa fa-volume-up mr-1"></i>
                                        Panggil
                                    </button>
                                </div>
                                <div class="col-md-3 mb-2">
                                    <button type="button" class="btn btn-warning btn-block"
                                        id="btn-just-skip" data-id="${value.ID_REG}" data-antrean="${value.ANTRIAN}">
                                        <i class="fa fa-angle-double-right mr-1"></i>
                                        Lewati
                                    </button>
                                </div>`;
                            if (value.STATUS == 'belum') disabled = true;
                            let href = `${link}?ant=${value.ANTRIAN}&ja=${ja}&jp=${jp}&selisih=${value.SELISIH_VALUE}&poly=${value.IDPOLY}&dpjp=${value.DPJP}&idant=${value.ID_REG}`;
                            let btn = `<a href="${href}" target="_blank" class="btn btn-lg btn-primary col-md-12"><span style="font-size: 30px"><i class="fa fa-chevron-right mr-1"></i> Proses Pendaftaran</span></a>`;
                            if (btnActive == 1) $('.btn-proccess').html(btn);
                            else $('.btn-proccess').html('');
                        } else {
                            isi += `<div class="col-md-3 mb-2">
                            <button type="button" class="btn btn-info btn-block"
                                id="btn-skip" data-id="${value.ID_REG}" data-before="${id_before}" data-antrean="${value.ANTRIAN}">
                                <i class="fa fa-angle-double-right mr-1"></i> <i class="fa fa-volume-up mr-1"></i>
                                Lewati & Panggil Selanjutnya
                            </button>
                        </div>
                        <div class="col-md-3 mb-2">
                            <button type="button" class="btn btn-success btn-block"
                                id="btn-next" data-id="${value.ID_REG}" data-before="${id_before}" data-antrean="${value.ANTRIAN}">
                                <i class="fa fa-check mr-1"></i> <i class="fa fa-volume-up mr-1"></i>
                                Selesai & Panggil Selanjutnya
                            </button>
                        </div>`;
                        }
                    });
                    isi += `</div>
                <!-- Spacer -->
                <div class="flex-grow-1"></div>
                <!-- List Dilewati -->
                <button class="btn btn-default btn-block mt-3"
                    id="btn-list"
                    data-loket="${activeLoket}"
                    data-channel="${activeChannel}"
                    data-poli="${activePoliReg}">
                    <i class="fa fa-list mr-1"></i>
                    List Antrian Dilewati
                </button>
                </div>`;
                } else {
                    let poliorpenunjang = activeChannel == 1 ? <?= json_encode($this->antrean->get_poli_array()) ?> : <?= json_encode($this->antrean->get_penunjang_array()) ?>;
                    let klinik = result.poli != null ? '<br>' + poliorpenunjang[result.poli] : '';
                    let dpjp = result.dpjp != null ? `<p style="font-size: 20px;" id="dokter">${result.dpjp}</p>` : '';
                    let message = result.antrean == '0' ? 'Tidak ada antrian' : 'Sudah dipanggil';
                    isi += `<div class="card-header">
                    <h3 class="text-center text-bold">${namaLoket}</h3>
                </div>
                <div class="card-body d-flex flex-column">
                    <div class="alert alert-info" role="alert">
                        <i class="fa fa-info-circle mr-1"></i>
                        ${message}
                    </div>
                    <div class="text-center border py-3 mb-3">
                        <div style="font-size:80px; font-weight:bold;" id="nomor">
                            ${result.antrean}
                        </div>
                        <div style="font-size:30px;" id="channel_value">
                            ${namaChannel} ${klinik}
                        </div>
                        ${dpjp}
                    </div>
                    <div class="row mt-3">
                        <div class="col-md-12">
                            <button type="button" class="btn btn-default btn-block"
                                id="btn-list" data-loket="${activeLoket}" data-channel="${activeChannel}" data-poli="${activePoliReg}">
                                <i class="fa fa-list mr-1"></i>
                                List Antrian Dilewati
                            </button>
                        </div>
                    </div>
                </div>`;
                }
                $('.loket-display').html(isi);
                if (disabled == true) {
                    $('#btn-skip').prop('disabled', true);
                    $('#btn-next').prop('disabled', true);
                }
            });

            request.fail(function(xhr) {
                isi = `<div class="card-header">
                        <h3 class="text-center text-bold">${namaLoket}</h3>
                    </div>
                    <div class="card-body">
                        <div style="border:1px solid #DDD;text-align: center;vertical-align: middle;">
                            <p style="font-size: 80px;">0</p>
                        </div>
                        <div class="flex-grow-1"></div>
                        <button class="btn btn-default btn-block mt-3"
                            id="btn-list"
                            data-loket="${activeLoket}"
                            data-channel="${activeChannel}"
                            data-poli="${activePoliReg}">
                            <i class="fa fa-list mr-1"></i>
                            List Antrian Dilewati
                        </button>
                    </div>`;
                $('.loket-display').html(isi);
                let msg = xhr.responseJSON?.error || "Gagal Mengambil Data";
                toastr.error(msg);
            })
        }
    }

    $(document).on('click', '#btn-panggil', function() {
        const antrean = $(this).data('antrean');
        const split = antrean.split('-');
        const code = split[0];
        const nomor = split[1];
        const id = $(this).data('id');
        updatepanggil(id, null, antrean, nomor, code, 'panggil');
    });

    $(document).on('click', '#btn-just-skip', function() {
        const antrean = $(this).data('antrean');
        const split = antrean.split('-');
        const code = split[0];
        const nomor = split[1];
        const id = $(this).data('id');
        updatepanggil(id, null, antrean, nomor, code, 'just-skip');
    });

    $(document).on('click', '#btn-skip', function() {
        const antrean = $(this).data('antrean');
        const split = antrean.split('-');
        const code = split[0];
        const nomor = split[1];
        const id = $(this).data('id');
        const before = $(this).data('before');
        updatepanggil(id, before, antrean, nomor, code, 'skip');
    });

    $(document).on('click', '#btn-next', function() {
        const antrean = $(this).data('antrean');
        const split = antrean.split('-');
        const code = split[0];
        const nomor = split[1];
        const id = $(this).data('id');
        const before = $(this).data('before');
        updatepanggil(id, before, antrean, nomor, code, 'next');
    });

    $(document).on('click', '#btn-list', function() {
        open_modal('List Antrean Dilewati', '<?= base_url() ?>antrian/listantreanskip?loket=' + $(this).data('loket') + '&channel=' + $(this).data('channel') + '&poli=' + $(this).data('poli'), '<img src="<?= IMG_URL ?>loading_1.gif">');
    });

    function updatepanggil(id, before, antrean, nomor, code, action) {
        const loket = localStorage.getItem('activeLoket');
        const channel = localStorage.getItem('activeChannel');
        const url = "<?= base_url('antrian/update_panggilan_register') ?>";
        let request = $.ajax({
            url: url,
            type: "POST",
            data: {
                id,
                before,
                code,
                loket,
                channel,
                nomor,
                antrean,
                action
            },
            dataType: "json"
        });

        request.done(function(result) {
            toastr.success(result.message);
            updateDisplay();
        });

        request.fail(function(xhr) {
            let msg = xhr.responseJSON?.error;
            toastr.error(msg);
        });
    }
</script>
<?= $this->endSection() ?>