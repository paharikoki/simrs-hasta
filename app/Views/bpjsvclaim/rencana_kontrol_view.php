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

// list
$filter = $this->request->getGet('filter') ?? 1;
$kartuL = $this->request->getGet('kartuL') ?? 0;
$noka = $this->request->getGet('noka') ?? 0;
$tglStart = $this->request->getGet('tglStart') ?? date('d-m-Y');
$tglEnd = $this->request->getGet('tglEnd') ?? date('d-m-Y');
$bulan = $this->request->getGet('bulan') ?? date('m');
$tahun = $this->request->getGet('tahun') ?? date('Y');
?>
<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<link href="<?= CSS_URL ?>spinner-overlay.css" rel="stylesheet" type="text/css">
<section class="content">
    <div class="card card-outline card-success card-outline-tabs">
        <div class="card-header p-0 border-bottom-0">
            <ul class="nav nav-tabs nav-justify" id="myTab" role="tablist">
                <li class="nav-item">
                    <a href="#buatkontrol" class="nav-link active" id="buatkontrol-tab" data-toggle="tab">Buat Rencana Kontrol / Inap</a>
                </li>
                <li class="nav-item">
                    <a href="#listkontrol" class="nav-link" id="listkontrol-tab" data-toggle="tab">List Rencana Kontrol / Inap</a>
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
                <div class="tab-pane fade show active" id="buatkontrol" role="tabpanel" aria-labelledby="buatkontrol-tab">
                    <div class="card">
                        <div class="card-body" style="background-color: #F4F6F6;">
                            <div class="row">
                                <label class="col-md-2 col-form-label my-label">Pilih Rencana</label>
                                <div class="col-md-8">
                                    <?php echo radio_keyval('selrencana_cari', '2', ['Kontrol' => '2', 'Rawat Inap' => '1'], ''); ?>
                                </div>
                            </div>
                            <?php  ?>
                            <div class="row">
                                <div class="col-md-5">
                                    <div id="div-kontrol">
                                        <div class="form-group row">
                                            <label class="col-md-5 col-form-label my-label">No. SEP</label>
                                            <div class="col-md-7">
                                                <?php echo text_('txtno_sep_cari', '', '20', '', 'Nomor SEP') ?>
                                            </div>
                                        </div>
                                    </div>

                                    <div id="div-ranap" style="display: none;">
                                        <div class="form-group row">
                                            <label class="col-md-5 col-form-label my-label">Tanggal Rencana Inap</label>
                                            <div class="col-md-7">
                                                <?php echo text_date('txttgl_rencana_cari', date('Y-m-d'), '20', 'required', '') ?>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-md-5 col-form-label my-label">No. Peserta</label>
                                            <div class="col-md-7">
                                                <?php echo text_('txtno_peserta_cari', '', '20', '', '[Nomor Peserta]') ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <button id="btn-cari-kontrol" type="button" class="btn btn-primary btn-sm"><i class="fas fa-search"></i> Cari</button> &nbsp;
                                    <button id="btn-open-cari" type="button" class="btn btn-default btn-sm"><i class="fas fa-list"></i> Cari By Surat Kontrol</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card card-success card-outline body-kontrol">
                        <div class="card-body" style="background-color: #EAFAF1;">
                            <form id="formKontrol" method="POST" action="">
                                <div class="row">
                                    <div class="col-md-6" style="padding: 10px;">
                                        <div class="row border-bottom">
                                            <div class="col-md-3">Nama</div>
                                            <div class="col-md-9"><span id="bpjs-nama" class="header-info" style="font-size: larger; font-weight: bold"></span></div>
                                        </div>
                                        <div class="row border-bottom">
                                            <div class="col-md-3">No. Peserta</div>
                                            <div class="col-md-9"><span id="bpjs-noKartu" class="header-info" style="font-weight: bold"></span></div>
                                        </div>
                                        <div class="row border-bottom">
                                            <div class="col-md-3">Jenis Kelamin</div>
                                            <div class="col-md-9"><span id="bpjs-sex" class="header-info" style="font-weight: bold"></span></div>
                                        </div>
                                        <div class="row border-bottom">
                                            <div class="col-md-3">Tanggal Lahir</div>
                                            <div class="col-md-9"><span id="bpjs-tglLahir" class="header-info" style="font-weight: bold"></span></div>
                                        </div>
                                        <div class="row border-bottom">
                                            <div class="col-md-3">Hak Kelas</div>
                                            <div class="col-md-9"><span id="bpjs-hakKelas" class="header-info" style="font-weight: bold"></span></div>
                                        </div>
                                    </div>

                                    <div class="col-md-6" style="padding: 10px;">
                                        <div class="row border-bottom">
                                            <div class="col-md-3">No. SEP</div>
                                            <div class="col-md-9"><span id="bpjs-nosep" class="header-info" style="font-size: larger; font-weight: bold"></span></div>
                                        </div>
                                        <!--div class="row border-bottom">
                                            <div class="col-md-3">No. Kartu</div>
                                            <div class="col-md-9"><span id="bpjs-nosurat" style="font-size: larger; font-weight: bold"></span></div>
                                        </div-->
                                        <div class="row border-bottom">
                                            <div class="col-md-3">Tanggal</div>
                                            <div class="col-md-9"><span id="bpjs-tglsep" class="header-info" style="font-weight: bold"></span></div>
                                        </div>
                                        <div class="row border-bottom">
                                            <div class="col-md-3">Jenis Pelayanan</div>
                                            <div class="col-md-9"><span id="bpjs-pelayanan" class="header-info" style="font-weight: bold"></span></div>
                                        </div>
                                        <div class="row border-bottom">
                                            <div class="col-md-3">Poli</div>
                                            <div class="col-md-9"><span id="bpjs-poli" class="header-info" style="font-weight: bold"></span></div>
                                        </div>
                                        <div class="row border-bottom">
                                            <div class="col-md-3">Diagnosa</div>
                                            <div class="col-md-9"><span id="bpjs-diagnosa" class="header-info" style="font-weight: bold"></span></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row border-bottom">
                                    <div class="col-md-1"> </div>
                                    <div class="col-md-11">
                                        <strong>Rujukan : </strong>  
                                        Nomor : <span id="bpjs-norujukan" class="header-info" style="font-weight: bold"></span>   
                                        Asal : <span id="bpjs-asalrujukan" class="header-info" style="font-weight: bold"></span>   
                                        Tanggal : <span id="bpjs-tglrujukan" class="header-info" style="font-weight: bold"></span>
                                    </div>
                                </div>
                                <hr>

                                <div class="row">
                                    <label for="tgl_rencana" class="col-md-3 col-form-label my-label">Tanggal Rencana Kontrol / Inap</label>
                                    <div class="col-md-3">
                                        <?php echo text_date('txttgl_rencana', date('Y-m-d'), '20', 'required', '') ?>
                                    </div>
                                </div>
                                <div class="row">
                                    <label for="rad_pilih" class="col-md-3 col-form-label my-label">Pilih Rencana</label>
                                    <div class="col-md-5">
                                        <?php echo select_keyval('selrencana', '2', $this->bpjshelper->pelayanan(), 'required', 'Rencana') ?>
                                    </div>
                                </div>
                                <div class="row">
                                    <label for="txt_nosurat" class="col-md-3 col-form-label my-label">No. Surat Kontrol</label>
                                    <div class="col-md-5">
                                        <div class="input-group">
                                            <?php echo $this->bpjshelper->text_readonly('txtno_surat','','20','','[Nomor Surat Kontrol]') ?>
                                        </div>
                                    </div>
                                    <div class="col-md-3 print" style="display: none;">
                                        <button id="printSurkon" type="button" class="btn btn-info btn-sm"><i class="fas fa-print"></i> Cetak Surat Kontrol</button>
                                    </div>
                                </div>
                                <div class="row">
                                    <label for="txt_nosurat" class="col-md-3 col-form-label my-label">Spesialis / SubSpesialis</label>
                                    <div class="col-md-5">
                                        <?= $this->bpjshelper->text_('txtpoli','','100','autocomplate','[Spesialis / SubSpesialis]', 'data-search="poli" data-input="poli"'); ?>
                                        <?php //echo text_icon('txtpoli', '', '255', '', 'Spesialis / SubSpesialis', 'fas fa-search') ?>
                                    </div>
                                    <div class="col-md-2"><?php echo $this->bpjshelper->text_readonly('txtkode_poli', '', '20', '', '[Kode Poli]') ?></div>
                                </div>
                                <div class="row">
                                    <label for="txt_dpjp" class="col-md-3 col-form-label my-label">DPJP Tujuan Kontrol / Inap</label>
                                    <div class="col-md-5">
                                        <?= $this->bpjshelper->text_('txtdpjp','','100','required autocomplate','[DPJP Tujuan Kontrol / Inap]', 'data-search="dpjp" data-input="dpjp"'); ?>
                                        <?php //echo text_icon_readonly('txtdpjp', '', '255', '', 'DPJP Tujuan Kontrol / Inap', 'fas fa-list') ?>
                                    </div>
                                    <div class="col-md-2"><?php echo $this->bpjshelper->text_readonly('txtkode_dpjp', '', '20', 'required', '[Kode DPJP]') ?></div>
                                </div>
                                <?= hidden_('txtno', '') ?>
                            </form>
                            <div class="row">
                                <div class="col-md-3"> </div>
                                <div class="col-md-9">
                                    <button id="save" type="submit" class="btn btn-sm btn-primary" name="save" value="save"><i class="fa fa-save"></i> Simpan </button> &nbsp;
                                    <button id="delete" class="btn btn-sm btn-danger delete" style="display: none;" name="delete" value="delete"><i class="fa fa-trash"></i> Hapus </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="tab-pane fade" id="listkontrol" role="tabpanel" aria-labelledby="listkontrol-tab">
                    Loading...
                </div>
            </div>
        </div>
    </div>
</section>
<!------ Modal Search ----->
<div class="modal fade" id="modal-search" tabindex="-1" role="dialog" aria-labelledby="search-modal" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-body text-center">
                <h3>Masukkan Nomor Surat Kontrol</h3>
                <?php echo text_('txtnosurat', '', '20', '', 'Nomor Surat Kontrol'); ?>
            </div>
            <div class="modal-footer">
                <button id="btn-search-surat" type="button" class="btn btn-primary" data-dismiss="modal"><i class="fas fa-search"></i> Cari Data Surat Kontrol</button>
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
<?= $this->section('add_script') ?>
<script type="text/javascript" src="<?=PLUGIN_URL?>moment/moment-timezone-with-data.min.js"></script>
<script src="<?= JS_URL ?>helper.farmasi.js"></script>
<script>
    let status_input = null;
    function toDisplayDate(value) {
        if (!value) return value;
        const match = value.match(/^(\d{4})-(\d{2})-(\d{2})$/);
        if (match) return `${match[3]}-${match[2]}-${match[1]}`;
        return value;
    }

    function defaultKontrolPostData() {
        return {
            filter: "<?= esc($filter) ?>",
            tglStart: toDisplayDate(localStorage.getItem('tglmulaivclaim')) || "<?= esc($tglStart) ?>",
            tglEnd: toDisplayDate(localStorage.getItem('tglakhirvclaim')) || "<?= esc($tglEnd) ?>",
            noka: "<?= esc($noka) ?>",
            kartuL: "<?= esc($kartuL) ?>",
            bulan: "<?= esc($bulan) ?>",
            tahun: "<?= esc($tahun) ?>"
        };
    }

    function saveKontrolDateFilters(data) {
        if (data.tglStart) localStorage.setItem('tglmulaivclaim', data.tglStart);
        if (data.tglEnd) localStorage.setItem('tglakhirvclaim', data.tglEnd);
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
                $(tabId).html(xhr.responseText+ "Gagal mengambil data");
            },
            complete: function () {
                loading_stop();
            }
        });
    }
    function loadTarget(target, data = null) {
        if (target === "#listkontrol") {
            loadTabContent(target, "<?=base_url()?>bpjsvclaim/kontrol_list", data || defaultKontrolPostData());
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
        if (activeTab && activeTab !== '' && $.inArray(activeTab, ['#listkontrol']) !== -1) {
            $(activeTab +'-tab').tab('show');
            loadTarget(activeTab);
        } else {
            $('#buatkontrol-tab').tab('show');
        }

        $('#myTabContent').on('submit', '#listkontrol form', function(event) {
            event.preventDefault();
            const data = {};
            $(this).serializeArray().forEach(function(item) {
                data[item.name] = item.value;
            });
            saveKontrolDateFilters(data);
            loadTarget('#listkontrol', data);
        });

        $("input[name='selrencana_cari']").on('change', function() {
            let val = $("input[name='selrencana_cari']:checked").val();
            if(val == 1) {
                $("#div-kontrol").hide();
                $("#div-ranap").show();
            } else {
                $("#div-kontrol").show();
                $("#div-ranap").hide();
            }
        });

        $("#btn-open-cari").on('click', function() {
            $("#modal-search").modal({backdrop: 'static',keyboard: false});
        });

        initDatepicker({
            selector: '#txttgl_rencana_cari, #txttgl_rencana',
            yearRange: '-100:+1',
            dateFormat: 'yy-mm-dd'
        });

        $("#btn-search-surat").on('click', function() {
            setKontrol($('#txtnosurat').val());
        });

        $('#btn-cari-kontrol').on('click', function() {
            const rencana = $("input[name='selrencana_cari']:checked").val();
            let data, url;
            if(rencana == 1) {
                url =  '<?=base_url()?>bpjsvclaim/get_peserta';
                data = { jenis : 2, no : $('#txtno_peserta_cari').val(), tgl : $('#txttgl_rencana_cari').val() };
            } else {
                url =  '<?=base_url()?>bpjsvclaim/get_kontrolBySep';
                data = { no : $('#txtno_sep_cari').val() };
            }
            setKontrolBySepNoka(url, data, rencana);
        });
        
        $(".autocomplate").autocomplete({
            minLength: 3,
            delay: 400, // 400ms
            source: debounce(function (request, response) {
                const el = $(this.element);
                const search = el.data('search');
                const tgl = $('#txttgl_rencana').val();
                const poli = $('#txtkode_poli').val();
                const pelayanan = poli == 'IGD' ? '1' : $('#selrencana').val();
                const key = request.term + tgl + poli + pelayanan;
                if (autocompleteCache[key]) {
                    response(autocompleteCache[key]);
                    return;
                }
                const params = new URLSearchParams({
                    search,
                    tgl,
                    pelayanan,
                    poli,
                    kode: request.term
                });
                fetch("<?= base_url('bpjsvclaim/autocomplete_search'); ?>?" + params)
                    .then(async res => {
                        if (!res.ok) {
                            const err = await res.json();
                            throw err;
                        }
                        return res.json();
                    })
                    .then(result => {
                        autocompleteCache[key] = result.data;
                        response(result.data);
                    })
                    .catch(err => {
                        let msg = err?.error || "Terjadi kesalahan server";
                        toastr.error(msg);
                        response([]);
                    });
            }, 500),
            select: function (event, ui) {
                const input = $(this).data('input');
                $("#txtkode_" + input).val(ui.item.value);
                $("#txt" + input).val(ui.item.label);
                return false;
            }
        });

        $('.body-kontrol #save').on('click', function() {
            if (!validateForm()) {
                return;
            }
            const kartu = $('#bpjs-noKartu').text();
            const no = $('#txtno').val();
            if(no == '') {
                toastr.error('No Kartu atau SEP tidak boleh kosong');
                return;
            }
            const rencana = $('#selrencana').val();
            let url = '';
            if(rencana == 2) {
                if(status_input == 'add') url = '<?=base_url()?>bpjsvclaim/save_rencana_kontrol';
                else url = '<?=base_url()?>bpjsvclaim/update_rencana_kontrol';
            } else {
                if(status_input == 'add') url = '<?=base_url()?>bpjsvclaim/save_spri';
                else url = '<?=base_url()?>bpjsvclaim/update_spri';
            }
            saveKontrol(url, kartu);
        })

        $('#delete').on('click', function() {
            let no = $('#txtno_surat').val();
            if (confirm("Apakah Anda yakin ingin menghapus Surat Kontrol dengan nomor: " + no + "?")) {
                deleteKontrol(no);
            }
        });
    });

    const today = new Date().toISOString().split('T')[0];
    function loading_start() {
        document.getElementById("overlay").style.display = "flex";
    }

    function loading_stop() {
        document.getElementById("overlay").style.display = "none";
    }

    function reset() {
        $('#buatkontrol-tab').tab('show');
        $('#formKontrol input, #formKontrol textarea, #formKontrol select').val('');
        $('#modal-search').modal('hide');
        $('.header-info').html('-');
        $('.print').hide();
        $('.delete').hide();
        $('#save').html('<i class="fa fa-save"></i> Simpan');
    }

    function setDataBySep(data) {
        status_input = 'add';
        // peserta
        $('#bpjs-nama').html(data.peserta.nama);
        $('#bpjs-noKartu').html(data.peserta.noKartu);
        $('#bpjs-sex').html(
            data.peserta.kelamin == 'L' ? 'Laki-laki' : 'Perempuan'
        );
        $('#bpjs-tglLahir').html(data.peserta.tglLahir);
        $('#bpjs-hakKelas').html(data.peserta.hakKelas);
        // sep
        $('#bpjs-nosep').html(data.noSep);
        $('#bpjs-tglsep').html(data.tglSep);
        $('#bpjs-pelayanan').html(data.jnsPelayanan);
        $('#bpjs-poli').html(data.poli);
        $('#bpjs-diagnosa').html(data.diagnosa);
        // rujukan
        $('#bpjs-norujukan').html(data.provPerujuk.noRujukan);
        $('#bpjs-asalrujukan').html(
            data.provPerujuk.kdProviderPerujuk + ' - ' + data.provPerujuk.nmProviderPerujuk
        );
        $('#bpjs-tglrujukan').html(data.provPerujuk.tglRujukan);
        // form
        $('#txttgl_rencana').val(today);
        $('#selrencana').val(data.jnsPelayanan == 'Rawat Jalan' ? 2 : 1);
        const poli = data.poli.split(' - ');
        $('#txtkode_poli').val(poli[0]);
        $('#txtpoli').val(poli[1]);
        const no = data.noSep || '';
        $('#txtno').val(no);
    }

    function setDataByPeserta(data) {
        status_input = 'add';
        // peserta
        $('#bpjs-nama').html(data.peserta.nama);
        $('#bpjs-noKartu').html(data.peserta.noKartu);
        $('#bpjs-sex').html(
            data.peserta.sex == 'L' ? 'Laki-laki' : 'Perempuan'
        );
        $('#bpjs-tglLahir').html(data.peserta.tglLahir);
        $('#bpjs-hakKelas').html(data.peserta.hakKelas.keterangan);
        // form
        $('#txttgl_rencana').val($('#txttgl_rencana_cari').val());
        $('#selrencana').val(1);
        const no = data.peserta.noKartu;
        $('#txtno').val(no);
    }
    
    function setDataByKontrol(data) {
        status_input = 'print';
        $('.print').show();
        if(data.namaJnsKontrol == 'Kontrol') $('.delete').show();
        else $('.delete').hide();
        $('#save').html('<i class="fa fa-save"></i> Edit & Simpan');
        // peserta
        $('#bpjs-nama').html(data.peserta?.nama);
        $('#bpjs-noKartu').html(data.peserta?.noKartu);
        $('#bpjs-sex').html(
            data.peserta?.sex == 'L' ? 'Laki-laki' : 'Perempuan'
        );
        $('#bpjs-tglLahir').html(data.peserta?.tglLahir);
        $('#bpjs-hakKelas').html(data.peserta?.hakKelas?.keterangan);
        // sep
        $('#bpjs-nosep').html(data.sep?.noSep || '-');
        $('#bpjs-tglsep').html(data.sep?.tglSep || '-');
        $('#bpjs-pelayanan').html(data.sep?.jnsPelayanan || '-');
        $('#bpjs-poli').html(data.sep?.poli || '-');
        $('#bpjs-diagnosa').html(data.sep?.diagnosa || '-');
        // rujukan
        $('#bpjs-norujukan').html(data.sep?.provPerujuk?.noRujukan || '-');
        $('#bpjs-asalrujukan').html(
            data.sep?.provPerujuk
                ? data.sep.provPerujuk.kdProviderPerujuk + ' - ' + data.sep.provPerujuk.nmProviderPerujuk
                : '-'
        );
        $('#bpjs-tglrujukan').html(data.sep?.provPerujuk.tglRujukan || '-');
        // form
        $('#txttgl_rencana').val(data.tglRencanaKontrol);
        $('#selrencana').val(data.namaJnsKontrol == 'Kontrol' ? 2 : 1);
        $('#txtno_surat').val(data.noSuratKontrol);
        $('#printSurkon').attr(
            'onclick', 
            `popUp('<?=base_url()?>bpjsvclaim/print_surkon?no=${data.noSuratKontrol}&kartu=${data.peserta?.noKartu}')`
        );
        $('#txtkode_poli').val(data.poliTujuan);
        $('#txtpoli').val(data.namaPoliTujuan);
        $('#txtkode_dpjp').val(data.kodeDokter);
        $('#txtdpjp').val(data.namaDokter);
        const no = data.sep?.noSep || '';
        $('#txtno').val(no);
    }

    async function setKontrolBySepNoka(url, data, rencana) {
        loading_start();
        try {
            const result = await postFetch(url, new URLSearchParams(data));
            reset();
            if (rencana == 1) {
                setDataByPeserta(result.data);
            } else {
                setDataBySep(result.data);
            }
            toastr.success(result.message);
        } catch (xhr) {
            let msg = xhr?.error || 'Terjadi kesalahan';
            toastr.error(msg);
        } finally {
            loading_stop();
        }
    }

    async function setKontrol(no, kartu = '') {
        loading_start();
        const url = "<?= base_url('bpjsvclaim/get_kontrolByKontrol') ?>";
        try {
            const result = await postFetch(url, new URLSearchParams({no, kartu}));
            reset();
            setDataByKontrol(result.data);
            toastr.success(result.message);
        } catch (xhr) {
            let msg = xhr?.error || 'Terjadi kesalahan';
            toastr.error(msg);
        } finally {
            loading_stop();
        }
    }

    async function saveKontrol(url, kartu) {
        loading_start();
        try {
            const form = document.getElementById('formKontrol');
            const result = await postFetch(url, new FormData(form));
            toastr.success(result.message);
            $('#printSurkon')
                .attr(
                    'onclick',
                    `popUp('<?=base_url()?>bpjsvclaim/print_surkon?no=${result.data}&kartu=${kartu}')`
                )
                .click();
        } catch (xhr) {
            let msg = xhr?.error || 'Terjadi kesalahan';
            toastr.error(msg);
        } finally {
            loading_stop();
        }
    }

    async function deleteKontrol(no) {
        loading_start();
        const url = "<?= base_url('bpjsvclaim/delete_rencana_kontrol') ?>";
        try {
            const result = await postFetch(url, new URLSearchParams({no}));
            toastr.success(result.message);
        } catch (xhr) {
            let msg = xhr?.error || 'Terjadi kesalahan';
            toastr.error(msg);
        } finally {
            loading_stop();
        }
    }

    function validateForm() {
        let isValid = true;
        document.querySelectorAll('.is-invalid').forEach(el => {
            el.classList.remove('is-invalid');
        });
        document.querySelectorAll('#formKontrol .required').forEach(input => {
            if (!input.value.trim()) {
                isValid = false;
                input.classList.add('is-invalid');
            }
        });
        return isValid;
    }
</script>
<?= $this->endSection() ?>
