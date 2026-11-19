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

// rujukan
$tglStart1 = $this->request->getGet('tglStart1') ?? date('Y-m-d');
$tglEnd1 = $this->request->getGet('tglEnd1') ?? date('Y-m-d');
// prb
$tglStart2 = $this->request->getGet('tglStart2') ?? date('Y-m-d');
$tglEnd2 = $this->request->getGet('tglEnd2') ?? date('Y-m-d');
// sarana
$ppk1 = $this->request->getGet('ppk1') ?? 0;
// spesialis
$ppk2 = $this->request->getGet('ppk2') ?? 0;
$tgl = $this->request->getGet('tgl') ?? date('Y-m-d');
// rujukan khusus
$bulan = $this->request->getGet('bulan') ?? date('m');
$tahun = $this->request->getGet('tahun') ?? date('Y');
?>
<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<section class="content">
    <div class="card card-outline card-success card-outline-tabs">
        <div class="card-header p-0 border-bottom-0">
            <ul class="nav nav-tabs nav-fill" id="myTab" role="tablist">
                <li class="nav-item">
                    <a href="#rujukanbaru" class="nav-link" id="rujukanbaru-tab" data-toggle="tab">Rujukan Baru</a>
                </li>
                <li class="nav-item">
                    <a href="#rujukanbalik" class="nav-link" id="rujukanbalik-tab" data-toggle="tab">Rujukan Balik (PRB)</a>
                </li>
                <li class="nav-item">
                    <a href="#rujukankhusus" class="nav-link" id="rujukankhusus-tab" data-toggle="tab">Rujukan Khusus</a>
                </li>
                <li class="nav-item">
                    <a href="#listrujukan" class="nav-link" id="listrujukan-tab" data-toggle="tab">List Rujukan</a>
                </li>
                <li class="nav-item">
                    <a href="#listrujukanbalik" class="nav-link" id="listrujukanbalik-tab" data-toggle="tab">List Rujukan Balik (PRB)</a>
                </li>
                <li class="nav-item">
                    <a href="#listsaranarujukan" class="nav-link" id="listsaranarujukan-tab" data-toggle="tab">List Sarana Rujukan</a>
                </li>
                <li class="nav-item">
                    <a href="#listspesialistikrujukan" class="nav-link" id="listspesialistikrujukan-tab" data-toggle="tab">List Spesialistik Rujukan</a>
                </li>
                <li class="nav-item">
                    <a href="#listrujukankhusus" class="nav-link" id="listrujukankhusus-tab" data-toggle="tab">List Rujukan Khusus</a>
                </li>
            </ul>
        </div>
        <div class="card-body">
            <div class="tab-content" id="myTabContent">
                <div class="tab-pane fade" id="rujukanbaru" role="tabpanel" aria-labelledby="rujukanbaru-tab">
                    <button class="btn btn-success btn-sm" id="rujukan-baru"><i class="fa fa-plus-circle"></i> Rujukan Baru</button>
                    <button class="btn btn-primary btn-sm" id="update-rujukan"><i class="fa fa-edit"></i> Update Rujukan</button>
                    <p class="mt-3">*) Pilih salah satu menu di atas dengan cara klik tombol</p>
                    <div id="rujukan-cari" style="display:none">
                        <h5 class="font-weight-bold"><i class="fas fa-sign-in-alt"></i> Form Rujukan</h5>
                        <hr>
                        <form action="" id="form-rujukan" method="POST">
                            <div class="row edit" style="display: none;">
                                <label class="col-md-3 col-form-label font-weight-normal">No. Rujukan</label>
                                <div class="col-md-5">
                                    <?php echo $this->bpjshelper->text_readonly('txtno_rujukan', '', '255', '', '[No. Rujukan]') ?>
                                </div>
                            </div>
                            <div class="row">
                                <label class="col-md-3 col-form-label font-weight-normal">No. SEP</label>
                                <div class="col-md-5">
                                    <?php echo text_icon('txtsep_rujukan', '', '50', '', 'Masukkan kode SEP disini ...', 'fa fa-search'); ?>
                                </div>
                            </div>
                            <div class="row">
                                <label class="col-md-3 col-form-label font-weight-normal">Nomor Peserta</label>
                                <div class="col-md-5">
                                    <?php echo $this->bpjshelper->text_readonly('txtno_peserta_rujuk', '', '255', '', '[Nomor Peserta]') ?>
                                </div>
                            </div>
                            <div class="row">
                                <label class="col-md-3 col-form-label font-weight-normal">Nama Peserta</label>
                                <div class="col-md-5">
                                    <?php echo $this->bpjshelper->text_readonly('txtnama_peserta_rujuk', '', '255', '', '[Nama Pasien]') ?>
                                </div>
                            </div>
                            <div class="row">
                                <label class="col-md-3 col-form-label font-weight-normal">Pelayanan</label>
                                <div class="col-md-3">
                                    <?php echo select_keyval('selpelayanan_rujukan','2',$this->bpjshelper->pelayanan(),'','Pelayanan'); ?>
                                </div>
                            </div>
                            <?php echo hidden_('no_rujukan', ''); echo hidden_('kode_ppk_rujuk', ''); echo hidden_('nama_ppk_rujuk', ''); ?>
                            <div class="row">
                                <label class="col-md-3 col-form-label font-weight-normal">Tanggal Rujukan</label>
                                <div class="col-md-3">
                                    <?php echo text_date('txttgl_rujukan',date('Y-m-d'),'20','required','[yyyy-mm-dd]') ?>
                                </div>
                            </div>
                            <div class="row">
                                <label class="col-md-3 col-form-label font-weight-normal">Tanggal Kunjungan</label>
                                <div class="col-md-3">
                                    <?php echo text_date('txttgl_kunjungan_rujukan',date('Y-m-d'),'20','required','[yyyy-mm-dd]') ?>
                                </div>
                            </div>
                            <div class="row">
                                <label class="col-md-3 col-form-label font-weight-normal">Jenis Rujukan</label>
                                <div class="col-md-2">
                                    <?php echo select_keyval('seljenis_rujukan','0', $this->bpjshelper->tipe_rujukan(),'','Jenis Rujukan'); ?>
                                </div>
                            </div>
                            <div class="row">
                                <label class="col-md-3 col-form-label font-weight-normal">PPK Rujukan</label>
                                <div class="col-md-2">
                                    <?php echo $this->bpjshelper->text_readonly('txtkode_ppk_rujukan','','20','required','[Kode PPK]') ?>
                                </div>
                                <div class="col-md-3">
                                    <?php echo text_icon('txtnama_ppk_rujukan', '', '50', '', 'Masukkan kode/ nama PPK min 3 digit ...', 'fa fa-search'); ?>
                                </div>
                            </div>
                            <div class="row penuh">
                                <label class="col-md-3 col-form-label font-weight-normal">Poli Tujuan</label>
                                <div class="col-md-2">
                                    <?php echo $this->bpjshelper->text_readonly('txtkode_poli_rujukan','','20','required','[Kode Poli]') ?>
                                </div>
                                <div class="col-md-3">
                                    <?php echo text_icon('txtnama_poli_rujukan', '', '50', '', 'Masukkan kode/ nama poli min 3 digit ...', 'fa fa-search'); ?>
                                </div>
                            </div>
                            <div class="row">
                                <label class="col-md-3 col-form-label font-weight-normal">Diagnosa</label>
                                <div class="col-md-2">
                                    <?php echo $this->bpjshelper->text_readonly('txtkode_diagnosa_rujukan','','20','required','[Kode Diagnosa]') ?>
                                </div>
                                <div class="col-md-3">
                                    <?php echo text_icon('txtnama_diagnosa_rujukan', '', '50', '', 'Masukkan kode/ nama diagnosa min 3 digit ...', 'fa fa-search'); ?>
                                </div>
                            </div>
                            <div class="row">
                                <label class="col-sm-3 col-form-label font-weight-normal">Catatan</label>
                                <div class="col-sm-9">
                                    <?php echo textarea_('txtcatatan_rujukan','','255','','[Catatan Rujukan]') ?>
                                </div>
                            </div>
                        </form>
                        <hr>
                        <div class="row">
                            <div class="col-sm-12">
                                <button id="save" class="btn btn-sm btn-primary" name="save" value="save"><i class="fa fa-save"></i> Simpan</button> &nbsp;
                                <button id="delete" class="btn btn-sm btn-danger edit" name="delete" value="delete" style="display: none;"><i class="fa fa-trash"></i> Hapus </button> &nbsp;
                                <button id="printRujukan" type="button" class="btn btn-sm btn-secondary edit" style="display: none;"><i class="fa fa-print"></i> Print </button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="tab-pane fade" id="rujukanbalik" role="tabpanel" aria-labelledby="rujukanbalik-tab">
                    <form id="form-srb" method="POST">
                        <div class="row edit" style="display: none;">
                            <label class="col-md-3 col-form-label font-weight-normal">No. SRB</label>
                            <div class="col-md-6">
                                <?php echo $this->bpjshelper->text_readonly('txtsrb','','20','required','[No. SRB]'); ?>
                            </div>
                        </div>
                        <div class="row">
                            <label class="col-md-3 col-form-label font-weight-normal">No. SEP</label>
                            <div class="col-md-6">
                                <?php echo text_icon('txtsep_prb', '', '50', 'required', 'Masukkan nomor SEP disini ...', 'fa fa-search'); ?>
                            </div>
                        </div>
                        <div class="row">
                            <label class="col-md-3 col-form-label font-weight-normal">No. Kartu Peserta</label>
                            <div class="col-md-5">
                                <?php echo $this->bpjshelper->text_readonly('txtkartu_prb','','20','required','[No. Kartu Peserta]'); ?>
                            </div>
                        </div>
                        <div class="row">
                            <label class="col-md-3 col-form-label font-weight-normal">Nama Peserta</label>
                            <div class="col-md-5">
                                <?php echo $this->bpjshelper->text_readonly('txtnama_prb','','100','required','[Nama Peserta]'); ?>
                            </div>
                        </div>
                        <div class="row">
                            <label class="col-md-3 col-form-label font-weight-normal">DPJP</label>
                            <div class="col-md-2">
                                <?php echo $this->bpjshelper->text_readonly('txtkode_dpjp_prb','','20','required','[Kode DPJP]'); ?>
                            </div>
                            <div class="col-md-3">
                                <?php echo text_icon('txtnama_dpjp_prb', '', '50', '', 'Masukkan kode / nama DPJP min 3 digit ...', 'fa fa-search'); ?>
                            </div>
                        </div>
                        <div class="row mb-1">
                            <label class="col-md-3 col-form-label font-weight-normal">Alamat</label>
                            <div class="col-md-9">
                                <?php echo textarea_('txtalamat_prb','','255','required','[Alamat]') ?>
                            </div>
                        </div>
                        <div class="row">
                            <label class="col-md-3 col-form-label font-weight-normal">Email</label>
                            <div class="col-md-5">
                                <?php echo text_('txtemail_prb','','255','required','[Email]') ?>
                            </div>
                        </div>
                        <div class="row">
                            <label class="col-md-3 col-form-label font-weight-normal">Program PRB</label>
                            <div class="col-md-2">
                                <?php echo $this->bpjshelper->text_readonly('txtkode_program_prb','','20','required','[Kode Program PRB]'); ?>
                            </div>
                            <div class="col-md-3">
                                <?php echo text_icon_readonly('txtnama_program_prb', '', '50', '', '[Nama Program PRB]', 'fa fa-list'); ?>
                            </div>
                        </div>
                        <div class="row mb-1">
                            <label class="col-md-3 col-form-label font-weight-normal">Keterangan</label>
                            <div class="col-md-9">
                                <?php echo textarea_('txtketerangan_prb','','255','required','[Keterangan]'); ?>
                            </div>
                        </div>
                        <div class="row mb-1">
                            <label class="col-md-3 col-form-label font-weight-normal">Saran</label>
                            <div class="col-md-9">
                                <?php echo textarea_('txtsaran_prb','','255','required','[Saran]'); ?>
                            </div>
                        </div>
                        <div class="row">
                            <label class="col-md-3 col-form-label font-weight-normal">Obat</label>
                            <div class="col-md-9">
                                <div class="row">
                                    <div class="col-md-2">
                                        <?php echo $this->bpjshelper->text_readonly('txtkode_obat_prb', '', '20', '', '[Kode Obat]'); ?>
                                    </div>
                                    <div class="col-md-4">
                                        <?php echo text_icon('txtnama_obat_prb', '', '50', '', 'Masukkan kode/ nama obat min. 3 karakter ...', 'fa fa-search'); ?>
                                    </div>
                                    <div class="col-md-1">
                                        <?php echo $this->bpjshelper->text_number('txtsigna1_prb', '', '1', '1', '5', 'required', '[Signa 1]'); ?>
                                    </div>
                                    <div class="col-md-1">
                                        <?php echo $this->bpjshelper->text_number('txtsigna2_prb', '', '1', '1', '5', 'required', '[Signa 2]'); ?>
                                    </div>
                                    <div class="col-md-2">
                                        <?php echo $this->bpjshelper->text_number('txtjumlah_obat_prb', '', '100', '1', '100', 'required', 'Jumlah Obat'); ?>
                                    </div>
                                    <div class="col-md-2">
                                        <button id="addObat" type="button" class="btn btn-sm btn-primary"><i class="fas fa-plus-circle"></i> Tambah Obat</button>
                                    </div>
                                </div>
                                <hr>
                                <table id="list-obat" style="width:100%"></table>
                            </div>
                        </div>
                    </form>
                    <div class="row">
                        <button id="save" class="btn btn-sm btn-primary" name="save" value="save"><i class="fa fa-save"></i> Simpan </button> &nbsp;
                        <button id="delete" class="btn btn-sm btn-danger edit" name="delete" value="delete" style="display: none;"><i class="fa fa-trash"></i> Hapus </button> &nbsp;
                        <button id="printSrb" type="button" class="btn btn-sm btn-secondary edit" style="display: none;"><i class="fa fa-print"></i> Print </button>
                    </div>
                </div>
                <div class="tab-pane fade" id="rujukankhusus" role="tabpanel" aria-labelledby="rujukankhusus-tab">
                    <form id="formRK" method="POST">
                        <?php echo hidden_('id_rk', ''); ?>
                        <div class="form-group row mb-1">
                            <label class="col-md-3 col-form-label font-weight-normal">No. Rujukan</label>
                            <div class="col-md-6">
                                <?php echo text_icon('txtno_rk', '', '50', 'required', 'Masukkan nomor rujukan disini ...', 'fa fa-search') ?>
                            </div>
                        </div>
                        <div class="form-group row mb-1">
                            <label class="col-md-3 col-form-label font-weight-normal">No. Kartu Peserta</label>
                            <div class="col-md-5">
                                <?php echo $this->bpjshelper->text_readonly('txtno_kartu_rk', '', '50', '', '[Kode Peserta]'); ?>
                            </div>
                        </div>
                        <div class="form-group row mb-1">
                            <label class="col-md-3 col-form-label font-weight-normal">Nama Peserta</label>
                            <div class="col-md-5">
                                <?php echo $this->bpjshelper->text_readonly('txtnama_rk', '', '50', '', '[Nama Peserta]'); ?>
                            </div>
                        </div>
                        <div class="form-group row mb-1">
                            <label class="col-md-3 col-form-label font-weight-normal">Diagnosa</label>
                            <div class="col-md-5">
                                <div class="mb-2">
                                    <?php echo hidden_('txtkode_diag1_rk', ''); ?>
                                    <?php echo text_icon('txtnama_diag1_rk', '', '100', '', 'Diagnosa Primer', 'fa fa-search'); ?>
                                </div>
                                <div class="mb-2">
                                    <?php echo hidden_('txtkode_diag2_rk', ''); ?>
                                    <?php echo text_icon('txtnama_diag2_rk', '', '100', '', 'Diagnosa Sekunder', 'fa fa-search'); ?>
                                </div>
                            </div>
                        </div>
                        <div class="form-group row mb-1">
                            <label class="col-md-3 col-form-label font-weight-normal">Prosedur</label>
                            <div class="col-md-5">
                                <?php echo hidden_('txtkode_proce_rk', ''); ?>
                                <?php echo text_icon('txtnama_proce_rk', '', '100', '', 'Diagnosa Primer', 'fa fa-search'); ?>
                            </div>
                        </div>
                    </form>
                    <div class="row">
                        <?php echo btn_submit_small(); ?>
                    </div>
                </div>
                <div class="tab-pane fade" id="listrujukan" role="tabpanel" aria-labelledby="listrujukan-tab">
                    Loading...
                </div>
                <div class="tab-pane fade" id="listrujukanbalik" role="tabpanel" aria-labelledby="listrujukanbalik-tab">
                    Loading...
                </div>
                <div class="tab-pane fade" id="listsaranarujukan" role="tabpanel" aria-labelledby="listsaranarujukan-tab">
                    Loading...
                </div>
                <div class="tab-pane fade" id="listspesialistikrujukan" role="tabpanel" aria-labelledby="listspesialistikrujukan-tab">
                    Loading...
                </div>
                <div class="tab-pane fade" id="listrujukankhusus" role="tabpanel" aria-labelledby="listrujukankhusus-tab">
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
                <h3>Masukkan Nomor Rujukan</h3>
                <?php echo text_('txtnorujukan', '', '20', '', 'Nomor Rujukan'); ?>
            </div>
            <div class="modal-footer">
                <button id="btn-search-rujukan" type="button" class="btn btn-primary" data-dismiss="modal"><i class="fas fa-search"></i> Cari Data Rujukan</button>
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
<!------ Modal search ref ----->
<div class="modal fade" id="modal-searchRef" tabindex="-1" role="dialog" aria-labelledby="searchRef-modal" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header" style="padding-top:5px; padding-bottom:5px">
                <h5 class="modal-title"></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">
                <table id="table-searchRef" class="table table-bordered table-striped table-hover nowrap mt-4">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Kode</th>
                            <th>Nama</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
<?= $this->section('add_script') ?>
<script type="text/javascript" src="<?=PLUGIN_URL?>moment/moment-timezone-with-data.min.js"></script>
<script>
    let diagnosaRk = null;
    let search = null;
    let obat = [];
    let status_input = 'add';
    let status_input_prb = 'add';
    let rujukan_edit = null;
    let srb_edit = null;
    let sep_edit = null;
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
                $(tabId).html(xhr.responseText+ "Gagal mengambil data");
            }
        });
    }
    function loadTarget(target) {
        if (target === "#listrujukan") {
            loadTabContent(target, "<?=base_url()?>bpjsvclaim/rujukan_list/<?=@$tglStart1?>/<?=@$tglEnd1?>");
        } else if (target === "#listrujukanbalik") {
            loadTabContent(target, "<?=base_url()?>bpjsvclaim/prb_list/<?=@$tglStart2?>/<?=@$tglEnd2?>");
        } else if (target === "#listsaranarujukan") {
            loadTabContent(target, "<?=base_url()?>bpjsvclaim/rujukan_sarana_list/<?=@$ppk1?>");
        } else if (target === "#listspesialistikrujukan") {
            loadTabContent(target, "<?=base_url()?>bpjsvclaim/rujukan_spesialis_list/<?=@$ppk2?>/<?=@$tgl?>");
        } else if (target === "#listrujukankhusus") {
            loadTabContent(target, "<?=base_url()?>bpjsvclaim/rujukan_khusus_list/<?=@$bulan?>/<?=@$tahun?>");
        }
    }
    $(document).ready(function() {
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
        if (activeTab && activeTab !== '' && $.inArray(activeTab, ['#listrujukan', '#listrujukanbalik', '#listsaranarujukan', '#listspesialistikrujukan', '#listrujukankhusus']) !== -1) {
            $(activeTab +'-tab').tab('show');
        } else {
            if($.inArray(activeTab, ['#rujukanbaru', '#rujukanbalik', '#rujukankhusus']) !== -1) {
                $(activeTab +'-tab').tab('show');
            } else {
                $('#rujukanbaru-tab').tab('show');
            }
        }

        $("#txttgl_rujukan, #txttgl_kunjungan_rujukan").datepicker({
            changeMonth: true,
            changeYear: true,
            yearRange: "-100:+1",
            dateFormat: "yy-mm-dd"
        });

        // rujukan
        $("#rujukan-baru").click(function(){
            $("#rujukan-cari").show();
        });

        $("#update-rujukan").click(function(){
            $("#modal-search").modal({backdrop: 'static',keyboard: false});
        });

        $("#btn-search-rujukan").click(function(){
            editRujukan($("#txtnorujukan").val());
        });

        $("label[for='txtsep_rujukan']").on("click", function() {
            if(!$(this).hasClass('disabled')) {
                rujukan_edit = null;
                status_input = 'add';
                if($(this).html() == '<i class="fa fa-trash"></i>') {
                    $('#form-rujukan input, #form-rujukan textarea, #form-rujukan select').val('');
                    $('#txtsep_rujukan').prop('readonly', false);
                    $(this).html('<i class="fa fa-search"></i>');
                    $("#txttgl_rujukan").val('').prop('disabled', false);
                    $("#txttgl_kunjungan_rujukan").val('');
                    $("#kode_ppk_rujuk").val('');
                    $("#nama_ppk_rujuk").val('');
                    $("#txtno_peserta_rujuk").val('');
                    $("#txtnama_peserta_rujuk").val('');
                    $("#selpelayanan_rujukan").prop('disabled', false);
                    $('#txtnama_ppk_rujukan').prop('readonly', false);
                    $("label[for='txtnama_ppk_rujukan']").html('<i class="fa fa-search"></i>');
                    $('#txtnama_poli_rujukan').prop('readonly', false);
                    $("label[for='txtnama_poli_rujukan']").html('<i class="fa fa-search"></i>');
                    $('#txtnama_diagnosa_rujukan').prop('readonly', false);
                    $("label[for='txtnama_diagnosa_rujukan']").html('<i class="fa fa-search"></i>');
                    $('#rujukan-cari .edit').hide();
                    $('#rujukan-cari #save').html('<i class="fa fa-save"></i> Simpan');
                } else {
                    $(this).addClass('disabled').html('<i class="fa fa-spinner fa-spin"></i>');
                    let no = $('#txtsep_rujukan').val();
                    $.post('<?=base_url()?>bpjsvclaim/get_sep', {no: no})
                    .done(function(data) {
                        let res = JSON.parse(data);
                        if(res.code != '200') {
                            toastr.error(res.response);
                            $("label[for='txtsep_rujukan']").removeClass('disabled').html('<i class="fa fa-search"></i>');
                        } else {
                            $('#txtsep_rujukan').prop('readonly', true);
                            $("#txttgl_rujukan").val(res.response.tglSep).prop('disabled', true);
                            $("#kode_ppk_rujuk").val(res.response.tambahan.peserta.kdProvider);
                            $("#nama_ppk_rujuk").val(res.response.tambahan.peserta.nmProvider);
                            $("#txtno_peserta_rujuk").val(res.response.peserta.noKartu);
                            $("#txtnama_peserta_rujuk").val(res.response.peserta.nama);
                            $("label[for='txtsep_rujukan']").removeClass('disabled').html('<i class="fa fa-trash"></i>');
                            $('#rujukan-cari .edit').hide();
                            $('#rujukan-cari #save').html('<i class="fa fa-save"></i> Simpan');
                        }
                    })
                    .fail(function(xhr, status, error){
                        $("label[for='txtsep_rujukan']").removeClass('disabled').html('<i class="fa fa-search"></i>');
                        toastr.error('Terjadi kesalahan saat memuat data. Silakan coba lagi.');
                    });
                }
            }
        });
        
        $("#txtnama_ppk_rujukan").autocomplete({
            source: function(request, response) {
                $.ajax({
                    url: "<?= base_url('bpjsvclaim/autocomplete_search'); ?>", // Ganti dengan URL API yang sesuai
                    dataType: "json",
                    data: {
                        search: 'faskes2',
                        kode: request.term
                    },
                    success: function(result) {
                        response(result.data); // Mengembalikan data ke fungsi autocomplete
                    },
                    error: function(xhr, status, error) {
                        console.log("Error: " + error);
                    }
                });
            },
            minLength: 3, // Jumlah karakter minimal sebelum autocomplete dipicu
            select: function(event, ui) {
                let id = $(this).data('id');
                $("#txtkode_ppk_rujukan").val(ui.item.value);
                $("#txtnama_ppk_rujukan").val(ui.item.label).prop('readonly', true);
                $("label[for='txtnama_ppk_rujukan']").html('<i class="fa fa-trash"></i>');
                return false;
            }
        });
        $("label[for='txtnama_ppk_rujukan']").on("click", function() {
            if(!$(this).hasClass('disabled')) {
                if($('#txtkode_ppk_rujukan').val() != '') {
                    $('#txtnama_ppk_rujukan').val('').prop('readonly', false);
                    $('#txtkode_ppk_rujukan').val('');
                    $(this).html('<i class="fa fa-search"></i>');
                } else {
                    $(this).addClass('disabled').html('<i class="fa fa-spinner fa-spin"></i>');
                    let kode = $('#txtnama_ppk_rujukan').val();
                    search = 'faskes2';
                    $.post('<?=base_url()?>bpjsvclaim/get_search', {search: search, kode: kode})
                    .done(function(data) {
                        let res = JSON.parse(data);
                        if(res.code != '200') {
                            toastr.error(res.response);
                        } else {
                            $('#table-searchRef tbody').html(res.response);
                            $('#modal-searchRef .modal-title').html('PPK Rujukan');
                            $('#modal-searchRef').modal({backdrop: 'static',keyboard: false});
                        }
                        $("label[for='txtnama_ppk_rujukan']").removeClass('disabled').html('<i class="fa fa-search"></i>');
                    })
                    .fail(function(xhr, status, error){
                        $("label[for='txtnama_ppk_rujukan']").removeClass('disabled').html('<i class="fa fa-search"></i>');
                        toastr.error('Terjadi kesalahan saat memuat data. Silakan coba lagi.');
                    });
                }
            }
        });
        
        $("#txtnama_poli_rujukan").autocomplete({
            source: function(request, response) {
                $.ajax({
                    url: "<?= base_url('bpjsvclaim/autocomplete_search'); ?>", // Ganti dengan URL API yang sesuai
                    dataType: "json",
                    data: {
                        search: 'poli',
                        kode: request.term
                    },
                    success: function(result) {
                        response(result.data); // Mengembalikan data ke fungsi autocomplete
                    },
                    error: function(xhr, status, error) {
                        console.log("Error: " + error);
                    }
                });
            },
            minLength: 3, // Jumlah karakter minimal sebelum autocomplete dipicu
            select: function(event, ui) {
                let id = $(this).data('id');
                $("#txtkode_poli_rujukan").val(ui.item.value);
                $("#txtnama_poli_rujukan").val(ui.item.label).prop('readonly', true);
                $("label[for='txtnama_poli_rujukan']").html('<i class="fa fa-trash"></i>');
                return false;
            }
        });
        $("label[for='txtnama_poli_rujukan']").on("click", function() {
            if(!$(this).hasClass('disabled')) {
                if($('#txtkode_poli_rujukan').val() != '') {
                    $('#txtnama_poli_rujukan').val('').prop('readonly', false);
                    $('#txtkode_poli_rujukan').val('');
                    $(this).html('<i class="fa fa-search"></i>');
                } else {
                    $(this).addClass('disabled').html('<i class="fa fa-spinner fa-spin"></i>');
                    let kode = $('#txtnama_poli_rujukan').val();
                    search = 'poli';
                    $.post('<?=base_url()?>bpjsvclaim/get_search', {search: search, kode: kode})
                    .done(function(data) {
                        let res = JSON.parse(data);
                        if(res.code != '200') {
                            toastr.error(res.response);
                        } else {
                            $('#table-searchRef tbody').html(res.response);
                            $('#modal-searchRef .modal-title').html('PPK Rujukan');
                            $('#modal-searchRef').modal({backdrop: 'static',keyboard: false});
                        }
                        $("label[for='txtnama_poli_rujukan']").removeClass('disabled').html('<i class="fa fa-search"></i>');
                    })
                    .fail(function(xhr, status, error){
                        $("label[for='txtnama_poli_rujukan']").removeClass('disabled').html('<i class="fa fa-search"></i>');
                        toastr.error('Terjadi kesalahan saat memuat data. Silakan coba lagi.');
                    });
                }
            }
        });
        
        $("#txtnama_diagnosa_rujukan").autocomplete({
            source: function(request, response) {
                $.ajax({
                    url: "<?= base_url('bpjsvclaim/autocomplete_search'); ?>", // Ganti dengan URL API yang sesuai
                    dataType: "json",
                    data: {
                        search: 'diagnosa',
                        kode: request.term
                    },
                    success: function(result) {
                        response(result.data); // Mengembalikan data ke fungsi autocomplete
                    },
                    error: function(xhr, status, error) {
                        console.log("Error: " + error);
                    }
                });
            },
            minLength: 3, // Jumlah karakter minimal sebelum autocomplete dipicu
            select: function(event, ui) {
                let id = $(this).data('id');
                $("#txtkode_diagnosa_rujukan").val(ui.item.value);
                $("#txtnama_diagnosa_rujukan").val(ui.item.label).prop('readonly', true);
                $("label[for='txtnama_diagnosa_rujukan']").html('<i class="fa fa-trash"></i>');
                return false;
            }
        });
        $("label[for='txtnama_diagnosa_rujukan']").on("click", function() {
            if(!$(this).hasClass('disabled')) {
                if($('#txtkode_diagnosa_rujukan').val() != '') {
                    $('#txtnama_diagnosa_rujukan').val('').prop('readonly', false);
                    $('#txtkode_diagnosa_rujukan').val('');
                    $(this).html('<i class="fa fa-search"></i>');
                } else {
                    $(this).addClass('disabled').html('<i class="fa fa-spinner fa-spin"></i>');
                    let kode = $('#txtnama_diagnosa_rujukan').val();
                    search = 'diagnosa';
                    diagnosaRk = 3;
                    $.post('<?=base_url()?>bpjsvclaim/get_search', {search: search, kode: kode})
                    .done(function(data) {
                        let res = JSON.parse(data);
                        if(res.code != '200') {
                            toastr.error(res.response);
                        } else {
                            $('#table-searchRef tbody').html(res.response);
                            $('#modal-searchRef .modal-title').html('PPK Rujukan');
                            $('#modal-searchRef').modal({backdrop: 'static',keyboard: false});
                        }
                        $("label[for='txtnama_diagnosa_rujukan']").removeClass('disabled').html('<i class="fa fa-search"></i>');
                    })
                    .fail(function(xhr, status, error){
                        $("label[for='txtnama_diagnosa_rujukan']").removeClass('disabled').html('<i class="fa fa-search"></i>');
                        toastr.error('Terjadi kesalahan saat memuat data. Silakan coba lagi.');
                    });
                }
            }
        });

        $('#seljenis_rujukan').on('change', function() {
            let val = $(this).val();
            if(val == '0') {
                $(".penuh").show();
                $("#txtkode_ppk_rujukan").val('');
                $("#txtnama_ppk_rujukan").val('').prop('readonly', false);
                $("label[for='txtnama_ppk_rujukan']").removeClass('disabled');
            } else if(val == '1') {
                $(".penuh").hide();
                $("#txtkode_ppk_rujukan").val('');
                $("#txtnama_ppk_rujukan").val('').prop('readonly', false);
                $("label[for='txtnama_ppk_rujukan']").removeClass('disabled');
            } else if(val == '2') {
                $(".penuh").hide();
                $("#txtkode_ppk_rujukan").val($("#kode_ppk_rujuk").val());
                $("#txtnama_ppk_rujukan").val($("#nama_ppk_rujuk").val()).prop('readonly', true);
                $("label[for='txtnama_ppk_rujukan']").addClass('disabled');
            }
        });

        $('#rujukan-cari #save').click(function() {
            $('#form-rujukan').find(':disabled').prop('disabled', false);
            let params = $('#form-rujukan').serialize();
            let url = '<?=base_url()?>bpjsvclaim/save_rujukan';
            let pesan = 'disimpan';
            if(status_input == 'edit') {
                url = '<?=base_url()?>bpjsvclaim/update_rujukan';
                pesan = 'diubah';
            }
            $.post(url, {params: params})
            .done(function(data){
                let res = JSON.parse(data);
                if(res.code != '200') {
                    toastr.error(res.response);
                } else {
                    res = JSON.parse(res.response);
                    $('#printRujukan').attr(
                        'onclick',
                        `popUp('<?=base_url()?>bpjsvclaim/print_rujukan?rujukan=${res.rujukan.noRujukan}')`
                    ).click();
                    location.reload();
                    toastr.success('Data Rujukan berhasil ' + pesan);
                }
            })
            .fail(function(xhr, status, error){
                toastr.error('Terjadi kesalahan saat memuat data. Silakan coba lagi.');
            });
        });

        $('#rujukan-cari #delete').click(function() {
            let no = $('#no_rujukan').val();
            if (confirm("Apakah Anda yakin ingin menghapus rujukan dengan nomor: " + no + "?")) {
                $.post('<?=base_url()?>bpjsvclaim/delete_rujukan', {rujukan: no})
                .done(function(data){
                    let res = JSON.parse(data);
                    if(res.code != '200') {
                        toastr.error(res.response);
                    } else {
                        location.reload();
                        toastr.success('Data Rujukan berhasil dihapus');
                    }
                })
                .fail(function(xhr, status, error){
                    toastr.error('Terjadi kesalahan saat memuat data. Silakan coba lagi.');
                });
            }
        });
        // end rujukan

        // rujukan prb
        $("label[for='txtsep_prb']").on("click", function() {
            if(!$(this).hasClass('disabled')) {
                srb_edit = null;
                sep_edit = null;
                status_input_prb = 'add';
                if($(this).html() == '<i class="fa fa-trash"></i>') {
                    $('#form-srb input, #form-srb textarea, #form-srb select').val('');
                    $('#txtsep_prb').prop('readonly', false);
                    $(this).html('<i class="fa fa-search"></i>');
                    $('#rujukanbalik .edit').hide();
                    $('#rujukanbalik #save').html('<i class="fa fa-save"></i> Simpan');
                    obat = [];
                    listObat();
                } else {
                    $(this).addClass('disabled').html('<i class="fa fa-spinner fa-spin"></i>');
                    let no = $('#txtsep_prb').val();
                    $.post('<?=base_url()?>bpjsvclaim/get_sep', {no: no})
                    .done(function(data) {
                        let res = JSON.parse(data);
                        if(res.code != '200') {
                            toastr.error(res.response);
                            $("label[for='txtsep_prb']").removeClass('disabled').html('<i class="fa fa-search"></i>');
                        } else {
                            $('#txtsep_prb').prop('readonly', true);
                            $("#txtkartu_prb").val(res.response.peserta.noKartu);
                            $("#txtnama_prb").val(res.response.peserta.nama);
                            $("label[for='txtsep_prb']").removeClass('disabled').html('<i class="fa fa-trash"></i>');
                        }
                    })
                    .fail(function(xhr, status, error){
                        $("label[for='txtsep_prb']").removeClass('disabled').html('<i class="fa fa-search"></i>');
                        toastr.error('Terjadi kesalahan saat memuat data. Silakan coba lagi.');
                    });
                }
            }
        });

        $("#txtnama_dpjp_prb").autocomplete({
            source: function(request, response) {
                $.ajax({
                    url: "<?= base_url('bpjsvclaim/autocomplete_search'); ?>", // Ganti dengan URL API yang sesuai
                    dataType: "json",
                    data: {
                        search: 'dpjp_rjtl',
                        kode: request.term
                    },
                    success: function(result) {
                        response(result.data); // Mengembalikan data ke fungsi autocomplete
                    },
                    error: function(xhr, status, error) {
                        console.log("Error: " + error);
                    }
                });
            },
            minLength: 3, // Jumlah karakter minimal sebelum autocomplete dipicu
            select: function(event, ui) {
                let id = $(this).data('id');
                $("#txtkode_dpjp_prb").val(ui.item.value);
                $("#txtnama_dpjp_prb").val(ui.item.label).prop('readonly', true);
                $("label[for='txtnama_dpjp_prb']").html('<i class="fa fa-trash"></i>');
                return false;
            }
        });
        $("label[for='txtnama_dpjp_prb']").on("click", function() {
            if(!$(this).hasClass('disabled')) {
                if($('#txtkode_dpjp_prb').val() != '') {
                    $('#txtnama_dpjp_prb').val('').prop('readonly', false);
                    $('#txtkode_dpjp_prb').val('');
                    $(this).html('<i class="fa fa-search"></i>');
                } else {
                    $(this).addClass('disabled').html('<i class="fa fa-spinner fa-spin"></i>');
                    let kode = $('#txtnama_dpjp_prb').val();
                    search = 'dpjp_rjtl';
                    $.post('<?=base_url()?>bpjsvclaim/get_search', {search: search, kode: kode})
                    .done(function(data) {
                        let res = JSON.parse(data);
                        if(res.code != '200') {
                            toastr.error(res.response);
                        } else {
                            $('#table-searchRef tbody').html(res.response);
                            $('#modal-searchRef .modal-title').html('DPJP Rawat Jalan');
                            $('#modal-searchRef').modal({backdrop: 'static',keyboard: false});
                        }
                        $("label[for='txtnama_dpjp_prb']").removeClass('disabled').html('<i class="fa fa-search"></i>');
                    })
                    .fail(function(xhr, status, error){
                        $("label[for='txtnama_dpjp_prb']").removeClass('disabled').html('<i class="fa fa-search"></i>');
                        toastr.error('Terjadi kesalahan saat memuat data. Silakan coba lagi.');
                    });
                }
            }
        });

        $("label[for='txtnama_program_prb']").on("click", function() {
            $(this).addClass('disabled').html('<i class="fa fa-spinner fa-spin"></i>');
            let kode = $('#txtnama_program_prb').val();
            search = 'diagnosa_prb';
            $.post('<?=base_url()?>bpjsvclaim/get_search', {search: search, kode: kode})
            .done(function(data) {
                let res = JSON.parse(data);
                if(res.code != '200') {
                    toastr.error(res.response);
                } else {
                    $('#table-searchRef tbody').html(res.response);
                    $('#modal-searchRef .modal-title').html('Program PRB');
                    $('#modal-searchRef').modal({backdrop: 'static',keyboard: false});
                }
                $("label[for='txtnama_program_prb']").removeClass('disabled').html('<i class="fa fa-list"></i>');
            })
            .fail(function(xhr, status, error){
                $("label[for='txtnama_program_prb']").removeClass('disabled').html('<i class="fa fa-list"></i>');
                toastr.error('Terjadi kesalahan saat memuat data. Silakan coba lagi.');
            });
        });

        $("#txtnama_obat_prb").autocomplete({
            source: function(request, response) {
                $.ajax({
                    url: "<?= base_url('bpjsvclaim/autocomplete_search'); ?>", // Ganti dengan URL API yang sesuai
                    dataType: "json",
                    data: {
                        search: 'obat_prb',
                        kode: request.term
                    },
                    success: function(result) {
                        response(result.data); // Mengembalikan data ke fungsi autocomplete
                    },
                    error: function(xhr, status, error) {
                        console.log("Error: " + error);
                    }
                });
            },
            minLength: 3, // Jumlah karakter minimal sebelum autocomplete dipicu
            select: function(event, ui) {
                let id = $(this).data('id');
                $("#txtkode_obat_prb").val(ui.item.value);
                $("#txtnama_obat_prb").val(ui.item.label).prop('readonly', true);
                $("label[for='txtnama_obat_prb']").html('<i class="fa fa-trash"></i>');
                return false;
            }
        });
        $("label[for='txtnama_obat_prb']").on("click", function() {
            if(!$(this).hasClass('disabled')) {
                if($('#txtkode_obat_prb').val() != '') {
                    $('#txtnama_obat_prb').val('').prop('readonly', false);
                    $('#txtkode_obat_prb').val('');
                    $(this).html('<i class="fa fa-search"></i>');
                } else {
                    $(this).addClass('disabled').html('<i class="fa fa-spinner fa-spin"></i>');
                    let kode = $('#txtnama_obat_prb').val();
                    search = 'obat_prb';
                    $.post('<?=base_url()?>bpjsvclaim/get_search', {search: search, kode: kode})
                    .done(function(data) {
                        let res = JSON.parse(data);
                        if(res.code != '200') {
                            toastr.error(res.response);
                        } else {
                            $('#table-searchRef tbody').html(res.response);
                            $('#modal-searchRef .modal-title').html('Obat');
                            $('#modal-searchRef').modal({backdrop: 'static',keyboard: false});
                        }
                        $("label[for='txtnama_obat_prb']").removeClass('disabled').html('<i class="fa fa-search"></i>');
                    })
                    .fail(function(xhr, status, error){
                        $("label[for='txtnama_obat_prb']").removeClass('disabled').html('<i class="fa fa-search"></i>');
                        toastr.error('Terjadi kesalahan saat memuat data. Silakan coba lagi.');
                    });
                }
            }
        });

        $('#addObat').on('click', function() {
            let kode = $('#txtkode_obat_prb').val();
            let nama = $('#txtnama_obat_prb').val();
            let signa1 = $('#txtsigna1_prb').val();
            let signa2 = $('#txtsigna2_prb').val();
            let jumlah = $('#txtjumlah_obat_prb').val();
            if(!kode || !nama || !signa1 || !signa2 || !jumlah) {
                toastr.error('Detail obat harus diisi semua');
            } else {
                obat.push({
                    kode : kode,
                    nama : nama,
                    signa1 : signa1,
                    signa2 : signa2,
                    jumlah : jumlah,
                });
                listObat();
            }
        })

        $('#rujukanbalik #save').on('click', function() {
            $('#form-rujukan').find(':disabled').prop('disabled', false);
            let params = $('#form-rujukan').serialize();
            let url = '<?=base_url()?>bpjsvclaim/save_prb';
            let pesan = 'disimpan';
            if(status_input_prb == 'edit') {
                url = '<?=base_url()?>bpjsvclaim/update_prb';
                pesan = 'diubah';
            }
            $.post(url, {params: params, obat: obat})
            .done(function(data){
                let res = JSON.parse(data);
                if(res.code != '200') {
                    toastr.error(res.response);
                } else {
                    res = JSON.parse(res.response);
                    $('#printSrb').attr(
                        'onclick',
                        `popUp('<?=base_url()?>bpjsvclaim/print_srb?no=${res.noSRB}&sep=${$('#txtsep_prb').val()}')`
                    ).click();
                    location.reload();
                    toastr.success('Data Rujukan Balik berhasil ' + pesan);
                }
            })
            .fail(function(xhr, status, error){
                toastr.error('Terjadi kesalahan saat memuat data. Silakan coba lagi.');
            });
        });

        $('#rujukanbalik #delete').click(function() {
            let srb = $('#txtsrb').val();
            let sep = $('#txtsep_prb').val();
            if (confirm("Apakah Anda yakin ingin menghapus SRB dengan nomor SEP: " + sep + " dan SRB: " + no + "?")) {
                $.post('<?=base_url()?>bpjsvclaim/delete_prb', {srb: srb, sep: sep})
                .done(function(data){
                    let res = JSON.parse(data);
                    if(res.code != '200') {
                        toastr.error(res.response);
                    } else {
                        location.reload();
                        toastr.success('Data SRB berhasil dihapus');
                    }
                })
                .fail(function(xhr, status, error){
                    toastr.error('Terjadi kesalahan saat memuat data. Silakan coba lagi.');
                });
            }
        });
        // end rujukan prb

        // rujukan khusus
        $("label[for='txtno_rk']").on("click", function() {
            if(!$(this).hasClass('disabled')) {
                if($(this).html() == '<i class="fa fa-trash"></i>') {
                    $('#txtno_rk').val('').prop('readonly', false);
                    $('#txtno_kartu_rk').val('');
                    $('#txtnama_rk').val('');
                    $(this).html('<i class="fa fa-search"></i>');
                } else {
                    $(this).prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i>');
                    let no = $('#txtno_rk').val();
                    $.post('<?=base_url()?>bpjsvclaim/get_rujukan', {no: no})
                    .done(function(data) {
                        let res = JSON.parse(data);
                        if(res.code != '200') {
                            toastr.error(res.response);
                            $("label[for='txtno_rk']").removeClass('disabled').html('<i class="fa fa-search"></i>');
                        } else {
                            $('#txtno_rk').prop('readonly', true);
                            $('#txtno_kartu_rk').val(res.response.noKartu);
                            $('#txtnama_rk').val(res.response.nama);
                            $("label[for='txtno_rk']").removeClass('disabled').html('<i class="fa fa-trash"></i>');
                        }
                    })
                    .fail(function(xhr, status, error){
                        $("label[for='txtno_rk']").removeClass('disabled').html('<i class="fa fa-search"></i>');
                        toastr.error('Terjadi kesalahan saat memuat data. Silakan coba lagi.');
                    });
                }
            }
        });

        $("#txtnama_diag1_rk").autocomplete({
            source: function(request, response) {
                $.ajax({
                    url: "<?= base_url('bpjsvclaim/autocomplete_search'); ?>", // Ganti dengan URL API yang sesuai
                    dataType: "json",
                    data: {
                        search: 'diagnosa',
                        kode: request.term
                    },
                    success: function(result) {
                        response(result.data); // Mengembalikan data ke fungsi autocomplete
                    },
                    error: function(xhr, status, error) {
                        console.log("Error: " + error);
                    }
                });
            },
            minLength: 3, // Jumlah karakter minimal sebelum autocomplete dipicu
            select: function(event, ui) {
                let id = $(this).data('id');
                $("#txtkode_diag1_rk").val(ui.item.value);
                $("#txtnama_diag1_rk").val(ui.item.label).prop('readonly', true);
                $("label[for='txtnama_diag1_rk']").html('<i class="fa fa-trash"></i>');
                return false;
            }
        });
        $("label[for='txtnama_diag1_rk']").on("click", function() {
            if(!$(this).hasClass('disabled')) {
                if($(this).html() == '<i class="fa fa-trash"></i>') {
                    $('#txtkode_diag1_rk').val('');
                    $('#txtnama_diag1_rk').val('').prop('readonly', false);
                    $(this).html('<i class="fa fa-search"></i>');
                } else {
                    $(this).prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i>');
                    let kode = $('#txtnama_diag1_rk').val();
                    search = 'diagnosa';
                    diagnosaRk = 1;
                    $.post('<?=base_url()?>bpjsvclaim/get_search', {search: search, kode: kode})
                    .done(function(data) {
                        let res = JSON.parse(data);
                        if(res.code != '200') {
                            toastr.error(res.response);
                            $("label[for='txtnama_diag1_rk']").removeClass('disabled').html('<i class="fa fa-search"></i>');
                        } else {
                            $('#txtnama_diag1_rk').prop('readonly', true);
                            $('#table-searchRef tbody').html(res.response);
                            $('#modal-searchRef .modal-title').html('Diagnosa');
                            $('#modal-searchRef').modal({backdrop: 'static',keyboard: false});
                            $("label[for='txtnama_diag1_rk']").removeClass('disabled').html('<i class="fa fa-trash"></i>');
                        }
                    })
                    .fail(function(xhr, status, error){
                        $("label[for='txtnama_diag1_rk']").removeClass('disabled').html('<i class="fa fa-search"></i>');
                        toastr.error('Terjadi kesalahan saat memuat data. Silakan coba lagi.');
                    });
                }
            }
        });
        
        $("#txtnama_diag2_rk").autocomplete({
            source: function(request, response) {
                $.ajax({
                    url: "<?= base_url('bpjsvclaim/autocomplete_search'); ?>", // Ganti dengan URL API yang sesuai
                    dataType: "json",
                    data: {
                        search: 'diagnosa',
                        kode: request.term
                    },
                    success: function(result) {
                        response(result.data); // Mengembalikan data ke fungsi autocomplete
                    },
                    error: function(xhr, status, error) {
                        console.log("Error: " + error);
                    }
                });
            },
            minLength: 3, // Jumlah karakter minimal sebelum autocomplete dipicu
            select: function(event, ui) {
                let id = $(this).data('id');
                $("#txtkode_diag2_rk").val(ui.item.value);
                $("#txtnama_diag2_rk").val(ui.item.label).prop('readonly', true);
                $("label[for='txtnama_diag2_rk']").html('<i class="fa fa-trash"></i>');
                return false;
            }
        });
        $("label[for='txtnama_diag2_rk']").on("click", function() {
            if(!$(this).hasClass('disabled')) {
                if($(this).html() == '<i class="fa fa-trash"></i>') {
                    $('#txtkode_diag2_rk').val('');
                    $('#txtnama_diag2_rk').val('').prop('readonly', false);
                    $(this).html('<i class="fa fa-search"></i>');
                } else {
                    $(this).prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i>');
                    let kode = $('#txtnama_diag2_rk').val();
                    search = 'diagnosa';
                    diagnosaRk = 2;
                    $.post('<?=base_url()?>bpjsvclaim/get_search', {search: search, kode: kode})
                    .done(function(data) {
                        let res = JSON.parse(data);
                        if(res.code != '200') {
                            toastr.error(res.response);
                            $("label[for='txtnama_diag2_rk']").removeClass('disabled').html('<i class="fa fa-search"></i>');
                        } else {
                            $('#txtnama_diag2_rk').prop('readonly', true);
                            $('#table-searchRef tbody').html(res.response);
                            $('#modal-searchRef .modal-title').html('Diagnosa');
                            $('#modal-searchRef').modal({backdrop: 'static',keyboard: false});
                            $("label[for='txtnama_diag2_rk']").removeClass('disabled').html('<i class="fa fa-trash"></i>');
                        }
                    })
                    .fail(function(xhr, status, error){
                        $("label[for='txtnama_diag2_rk']").removeClass('disabled').html('<i class="fa fa-search"></i>');
                        toastr.error('Terjadi kesalahan saat memuat data. Silakan coba lagi.');
                    });
                }
            }
        });
        
        $("#txtnama_proce_rk").autocomplete({
            source: function(request, response) {
                $.ajax({
                    url: "<?= base_url('bpjsvclaim/autocomplete_search'); ?>", // Ganti dengan URL API yang sesuai
                    dataType: "json",
                    data: {
                        search: 'procedure',
                        kode: request.term
                    },
                    success: function(result) {
                        response(result.data); // Mengembalikan data ke fungsi autocomplete
                    },
                    error: function(xhr, status, error) {
                        console.log("Error: " + error);
                    }
                });
            },
            minLength: 3, // Jumlah karakter minimal sebelum autocomplete dipicu
            select: function(event, ui) {
                let id = $(this).data('id');
                $("#txtkode_proce_rk").val(ui.item.value);
                $("#txtnama_proce_rk").val(ui.item.label).prop('readonly', true);
                $("label[for='txtnama_proce_rk']").html('<i class="fa fa-trash"></i>');
                return false;
            }
        });
        $("label[for='txtnama_proce_rk']").on("click", function() {
            if(!$(this).hasClass('disabled')) {
                if($(this).html() == '<i class="fa fa-trash"></i>') {
                    $('#txtnama_proce_rk').val('').prop('readonly', false);
                    $(this).html('<i class="fa fa-search"></i>');
                } else {
                    $(this).prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i>');
                    let kode = $('#txtnama_proce_rk').val();
                    search = 'procedure';
                    diagnosaRk = 2;
                    $.post('<?=base_url()?>bpjsvclaim/get_search', {search: search, kode: kode})
                    .done(function(data) {
                        let res = JSON.parse(data);
                        if(res.code != '200') {
                            toastr.error(res.response);
                            $("label[for='txtnama_proce_rk']").removeClass('disabled').html('<i class="fa fa-search"></i>');
                        } else {
                            $('#txtnama_proce_rk').prop('readonly', true);
                            $('#table-searchRef tbody').html(res.response);
                            $('#modal-searchRef .modal-title').html('Procedure');
                            $('#modal-searchRef').modal({backdrop: 'static',keyboard: false});
                            $("label[for='txtnama_proce_rk']").removeClass('disabled').html('<i class="fa fa-trash"></i>');
                        }
                    })
                    .fail(function(xhr, status, error){
                        $("label[for='txtnama_proce_rk']").removeClass('disabled').html('<i class="fa fa-search"></i>');
                        toastr.error('Terjadi kesalahan saat memuat data. Silakan coba lagi.');
                    });
                }
            }
        });

        $('#rujukankhusus #save').click(function() {
            $('#formRK').find(':disabled').prop('disabled', false);
            let params = $('#formRK').serialize();
            $.post('<?=base_url()?>bpjsvclaim/save_rk', {params: params})
            .done(function(data){
                let res = JSON.parse(data);
                if(res.code != '200') {
                    toastr.error(res.response);
                } else {
                    location.reload();
                    toastr.success('Data berhasil disimpan');
                }
            })
            .fail(function(xhr, status, error){
                toastr.error('Terjadi kesalahan saat memuat data. Silakan coba lagi.');
            });
        });
        // end rujukan khusus
    });

    function setSearch(kode, nama) {
        if(search == 'diagnosa') {
            if(diagnosaRk == 1) {
                $('#txtkode_diag1_rk').val(kode);
                $('#txtnama_diag1_rk').val(nama);
            } else if(diagnosaRk == 2) {
                $('#txtkode_diag2_rk').val(kode);
                $('#txtnama_diag2_rk').val(nama);
            } else {
                $('#txtkode_diagnosa_rujukan').val(kode);
                $('#txtnama_diagnosa_rujukan').val(nama).prop('readonly', true);
                $("label[for='txtnama_diagnosa_rujukan']").html('<i class="fa fa-trash"></i>');
            }
        } else if(search == 'procedure') {
            $('#txtkode_proce_rk').val(kode);
            $('#txtnama_proce_rk').val(nama);
        } else if(search == 'faskes2') {
            $('#txtkode_ppk_rujukan').val(kode);
            $('#txtnama_ppk_rujukan').val(nama).prop('readonly', true);
            $("label[for='txtnama_ppk_rujukan']").html('<i class="fa fa-trash"></i>');
        } else if(search == 'poli') {
            $('#txtkode_poli_rujukan').val(kode);
            $('#txtnama_poli_rujukan').val(nama).prop('readonly', true);
            $("label[for='txtnama_poli_rujukan']").html('<i class="fa fa-trash"></i>');
        } else if(search == 'dpjp_rjtl') {
            $('#txtkode_dpjp_prb').val(kode);
            $('#txtnama_dpjp_prb').val(nama).prop('readonly', true);
            $("label[for='txtnama_dpjp_prb']").html('<i class="fa fa-trash"></i>');
        } else if(search == 'diagnosa_prb') {
            $('#txtkode_program_prb').val(kode);
            $('#txtnama_program_prb').val(nama);
        } else if(search == 'obat_prb') {
            $('#txtkode_obat_prb').val(kode);
            $('#txtnama_obat_prb').val(nama).prop('readonly', true);
            $("label[for='txtnama_obat_prb']").html('<i class="fa fa-trash"></i>');
        }
        $('#modal-searchRef').modal('hide');
    }
    function deleteObat(index) {
        obat.splice(index, 1);
        listObat();
    }
    function listObat() {
        if(obat.length > 0) {
            $('#list-obat').addClass('table table-bordered table-striped table-hover');
            let list = '<thead><tr><th>Action</th><th>Kode</th><th>Obat</th><th>Signa</th><th>Jumlah</th></tr></thead>';
            list += '<tbody>';
            obat.forEach((obat, index) => {
                list += `<tr><td><button onClick="deleteObat(${index})" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button></td><td>${obat.kode}</td><td>${obat.nama}</td><td>${obat.signa1}x${obat.signa2}</td><td>${obat.jumlah}</td></tr>`;
            });
            list += '</tbody>';
            $('#list-obat').html(list);
        } else {
            $('#list-obat').removeClass();
            $('#list-obat').html('');
        }
    }
    function editRujukan(rujukan) {
        $.post('<?=base_url()?>bpjsvclaim/get_rujukan_keluar', {no: rujukan})
        .done(function(data) {
            let res = JSON.parse(data);
            if(res.code != '200') {
                toastr.error(res.response);
            } else {
                $('#rujukanbaru-tab').tab('show');
                $("#modal-search").modal("hide");
                $("#rujukan-cari").show();
                $('#form-rujukan input, #form-rujukan textarea, #form-rujukan select').val('');
                $('#txtno_rujukan').val(res.response.rujukan.noRujukan);
                $('#txtsep_rujukan').val(res.response.rujukan.noSep).prop('readonly', true);
                $("label[for='txtsep_rujukan']").removeClass('disabled').html('<i class="fa fa-trash"></i>');
                $("#selpelayanan_rujukan").val(res.response.rujukan.jnsPelayanan).prop('disabled', true);
                $("#txttgl_rujukan").val(res.response.rujukan.tglRujukan).prop('disabled', true);
                $("#txttgl_kunjungan_rujukan").val(res.response.rujukan.tglRencanaKunjungan);
                $("#no_rujukan").val(res.response.rujukan.noRujukan);
                $("#seljenis_rujukan").val(res.response.rujukan.tipeRujukan);
                $("#kode_ppk_rujuk").val(res.response.tambahan.peserta.kdProvider);
                $("#nama_ppk_rujuk").val(res.response.tambahan.peserta.nmProvider);
                $("#txtno_peserta_rujuk").val(res.response.rujukan.noKartu);
                $("#txtnama_peserta_rujuk").val(res.response.rujukan.nama);
                $("#txtkode_ppk_rujukan").val(res.response.rujukan.ppkDirujuk);
                $('#txtnama_ppk_rujukan').val(res.response.rujukan.namaPpkDirujuk).prop('readonly', true);
                $("label[for='txtnama_ppk_rujukan']").removeClass('disabled').html('<i class="fa fa-trash"></i>');
                $("#txtkode_poli_rujukan").val(res.response.rujukan.poliRujukan);
                $('#txtnama_poli_rujukan').val(res.response.rujukan.namaPoliRujukan).prop('readonly', true);
                $("label[for='txtnama_poli_rujukan']").removeClass('disabled').html('<i class="fa fa-trash"></i>');
                $("#txtkode_diagnosa_rujukan").val(res.response.rujukan.diagRujukan);
                $('#txtnama_diagnosa_rujukan').val(res.response.rujukan.namaDiagRujukan).prop('readonly', true);
                $("label[for='txtnama_diagnosa_rujukan']").removeClass('disabled').html('<i class="fa fa-trash"></i>');
                $("#txtcatatan_rujukan").val(res.response.rujukan.catatan);
                $('#rujukan-cari .edit').show();
                $('#rujukan-cari #save').html('<i class="fa fa-save"></i> Edit & Simpan');
                status_input = 'edit';
                rujukan_edit = res.response.rujukan.noRujukan;
                $('#printRujukan').attr(
                    'onclick',
                    `popUp('<?=base_url()?>bpjsvclaim/print_rujukan?rujukan=${res.response.rujukan.noRujukan}')`
                );
            }
        })
        .fail(function(xhr, status, error){
            toastr.error('Terjadi kesalahan saat memuat data. Silakan coba lagi.');
        });
    }
    function editSrb(srb, sep) {
        $.post('<?=base_url()?>bpjsvclaim/get_srb', {srb: srb, sep: sep})
        .done(function(data) {
            let res = JSON.parse(data);
            if(res.code != '200') {
                toastr.error(res.response);
            } else {
                $('#rujukanbalik-tab').tab('show');
                $('#form-srb input, #form-srb textarea, #form-srb select').val('');
                $('#txtsrb').val(res.response.prb.noSRB);
                $('#txtsep_prb').val(res.response.prb.noSEP).prop('readonly', true);
                $("label[for='txtsep_prb']").removeClass('disabled').html('<i class="fa fa-trash"></i>');
                $("#txtkartu_prb").val(res.response.prb.peserta.noKartu);
                $("#txtnama_prb").val(res.response.prb.peserta.nama);
                $("#txtkode_dpjp_prb").val(res.response.prb.DPJP.kode);
                $('#txtnama_dpjp_prb').val(res.response.prb.DPJP.nama).prop('readonly', true);
                $("label[for='txtnama_dpjp_prb']").removeClass('disabled').html('<i class="fa fa-trash"></i>');
                $("#txtalamat_prb").val(res.response.prb.peserta.alamat);
                $("#txtemail_prb").val(res.response.prb.peserta.email);
                $("#txtkode_program_prb").val(res.response.prb.programPRB.kode);
                $("#txtnama_program_prb").val(res.response.prb.programPRB.nama);
                $("#txtketerangan_prb").val(res.response.prb.keterangan);
                $("#txtsaran_prb").val(res.response.prb.saran);
                let obat_res = res.response.prb.obat.obat;
                obat = [];
                obat_res.forEach(list => {
                    obat.push({
                        kode : list.kdObat,
                        nama : list.nmObat,
                        signa1 : list.signa1,
                        signa2 : list.signa2,
                        jumlah : list.jmlObat,
                    });
                });
                listObat();
                $('#rujukanbalik .edit').show();
                $('#rujukanbalik #save').html('<i class="fa fa-save"></i> Edit & Simpan');
                status_input_prb = 'edit';
                srb_edit = res.response.prb.noSRB;
                sep_edit = res.response.prb.noSEP;
                $('#printSrb').attr(
                    'onclick',
                    `popUp('<?=base_url()?>bpjsvclaim/print_srb?no=${res.response.prb.noSRB}&sep=${res.response.prb.noSEP}')`
                );
            }
        })
        .fail(function(xhr, status, error){
            toastr.error('Terjadi kesalahan saat memuat data. Silakan coba lagi.');
        });
    }
    function deleteRk(id, no) {
        if (confirm("Apakah Anda yakin ingin menghapus rujukan dengan nomor: " + no + "?")) {
            $.post('<?=base_url()?>bpjsvclaim/delete_rk', {id: id, no: no})
            .done(function(data){
                let res = JSON.parse(data);
                if(res.code != '200') {
                    toastr.error(res.response);
                } else {
                    location.reload();
                    toastr.success('Data Rujukan Khusus berhasil dihapus');
                }
            })
            .fail(function(xhr, status, error){
                toastr.error('Terjadi kesalahan saat memuat data. Silakan coba lagi.');
            });
        }
    }
</script>
<?= $this->endSection() ?>