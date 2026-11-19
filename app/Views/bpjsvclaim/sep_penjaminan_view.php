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
?>
<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<section class="content">
    <div class="card card-outline card-info">
        <div class="card-header">
            <h3 class="card-title"><i class="fa fa-credit-card"></i> Penjaminan SEP (Surat Eligibilitas Peserta)</h3>
            <?=card_element()?>
        </div>
        <div class="card-body">
            <form id="form-penjamin" method="POST">
                <div class="row">
                    <label class="col-sm-3 col-form-label font-weight-bold">Tanggal SEP</label>
                    <div class="col-sm-2">
                        <?php echo text_date('txttgl_sep',date('Y-m-d'),'20','required','[yyyy-mm-dd]'); ?>
                    </div>
                </div>
                <div class="row">
                    <label class="col-sm-3 col-form-label font-weight-bold">No. Kartu</label>
                    <div class="col-sm-5">
                        <?php echo text_('txtno_kartu','','100','required','[Nomor SEP]'); ?>
                    </div>
                </div>
                <div class="row">
                    <label class="col-sm-3 col-form-label font-weight-bold">Jenis Pelayanan</label>
                    <div class="col-sm-5">
                        <?php echo select_keyval('selpelayanan','1',$this->bpjshelper->pelayanan(),'','Pelayanan') ?>
                    </div>
                </div>
                <div class="row">
                    <label class="col-sm-3 col-form-label font-weight-bold">Jenis Pengajuan</label>
                    <div class="col-sm-5">
                        <?php echo select_keyval('selpengajuan','1',['Pengajuan Backdate' => '1', 'Pengajuan Fingerprint' => '2'],'','Pengajuan') ?>
                    </div>
                </div>
                <div class="row">
                    <label class="col-sm-3 col-form-label font-weight-bold">Keterangan</label>
                    <div class="col-sm-5">
                        <?php echo textarea_('txtketerangan', '', 255, 'required', '[Keterangan]') ?>
                    </div>
                </div>
            <div class="row mt-3">
                <div class="col-sm-6">
                    <?php echo btn_submit();?>
                </div>
                <div class="col-sm-6 text-right">
                    <button type="button" id="btnapprove" class="btn btn-info btn-md"><i class="fa fa-thumbs-up"></i> Approve Penjaminan</button>
                </div>
            </div>
            </form>
        </div>
    </div>
</section>
<!------ Modal Approval ----->
<div class="modal fade" id="modal-print" tabindex="-1" role="dialog" aria-labelledby="print-modal" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header" style="padding-top:5px; padding-bottom:5px">
                <h5 class="modal-title"><i class="fas fa fa-check"></i> Approve Penjaminan</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-5">
                        <div class="form-group">
                            <?php echo select_keyval('selbulan_approve', date('m'), $this->bpjshelper->bulan(), '', '[Bulan]'); ?>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                        <?php echo select_keyval('seltahun_approve', date('Y'), $this->bpjshelper->tahun(), '', '[Tahun]'); ?>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <button class="btn btn-primary btn-sm" id="btn-list-approve"><i class="fa fa-search"></i> Tampilkan</button>
                        </div>
                    </div>
                </div>
                <hr>
                <table id="tb-approve" style="width:100%"></table>
            </div>
            <div class="modal-footer">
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
    $(document).ready(function(){
        initDatepicker({
            selector: '#txttgl_sep',
            yearRange: '-100:+1',
            dateFormat: 'yy-mm-dd'
        });

        $('#btnapprove').click(function(){
            $('#modal-print').modal({backdrop: 'static',keyboard: false});
        });

        $('#form-penjamin').on('submit', async function(e){
            e.preventDefault();
            const $btn = $('#form-penjamin #save');
            if ($btn.prop('disabled')) return;
            $btn.prop('disabled', true);

            try {
                let res = await postFetch('<?=base_url()?>bpjsvclaim/buatsep_penjaminan', formToParams('#form-penjamin'));
                if(String(res.code) !== '200') {
                    toastr.error(res.response);
                } else {
                    location.reload();
                    toastr.success('Pengajuan penjamin SEP berhasil');
                }
            } catch (err) {
                toastr.error(err?.response || err?.error || err?.message || 'Terjadi kesalahan saat memuat data. Silakan coba lagi.');
            } finally {
                $btn.prop('disabled', false);
            }
        });

        $("#btn-list-approve").click(async function(){
            $("#btn-list-approve").prop("disabled", true).html('<i class="fas fa-spinner fa-spin"></i> Tunggu sebentar...');
            $("#tb-approve").html('');

            try {
                let res = await postFetch('<?=base_url()?>bpjsvclaim/listsep_penjaminan', new URLSearchParams({
                    bulan: $('#selbulan_approve').val(),
                    tahun: $('#seltahun_approve').val()
                }));
                $("#btn-list-approve").prop("disabled", false).html('<i class="fas fa-search"></i> Tampilkan');
                if(String(res.code) !== '200') {
                    $("#tb-approve").removeClass();
                } else {
                    $("#tb-approve").addClass('table table-bordered table-striped table-hover');
                }
                $("#tb-approve").html(res.response);
            } catch (err) {
                $("#btn-list-approve").prop("disabled", false).html('<i class="fas fa-search"></i> Tampilkan');
                toastr.error(err?.response || err?.error || err?.message || 'Terjadi kesalahan saat memuat data. Silakan coba lagi.');
            }
        });
    });
</script>
<?= $this->endSection() ?>
