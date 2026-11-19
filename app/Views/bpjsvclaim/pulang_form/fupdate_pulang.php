<?php

use App\Helpers\BpjsHelper;
use App\Libraries\Lapp;
use App\Libraries\Lbpjs_vclaim;
use App\Libraries\Lsimrs;

$this->lapp = new Lapp();
$this->simrs = new Lsimrs();
$this->request = \Config\Services::request();
$this->bpjshelper = new BpjsHelper();
$this->bridgeController = new Lbpjs_vclaim();

if($sep != '') {
    $peserta = $this->bridgeController->sep_peserta($sep);
    if($peserta['code'] == 200) {
        $peserta = $peserta['response'];
    } else {
        $peserta = [];
    }
} else {
    $peserta = [];
}
?>
<div class="row">
    <div class="col-md-12" style="padding: 10px;">
        <div class="row border-bottom">
            <div class="col-md-3">Nama</div>
            <div class="col-md-9"><span id="pulang-nama" style="font-size: larger; font-weight: bold"><?= ($peserta['peserta']['nama'] ?? '') ?></span></div>
        </div>
        <div class="row border-bottom">
            <div class="col-md-3">No. SEP</div>
            <div class="col-md-9"><span id="pulang-sep" style="font-weight: bold"><?= ($peserta['noSep'] ?? '') ?></span></div>
        </div>
        <div class="row border-bottom">
            <div class="col-md-3">No. Kartu</div>
            <div class="col-md-9"><span id="pulang-kartu" style="font-weight: bold"><?= ($peserta['peserta']['noKartu'] ?? '') ?></span></div>
        </div>
        <div class="row border-bottom">
            <div class="col-md-3">No. RM</div>
            <div class="col-md-9"><span id="pulang-rm" style="font-weight: bold"><?= ($peserta['peserta']['noMr'] ?? '') ?></span></div>
        </div>
    </div>
</div>
<form role="form" name="form-updatePulang" id="form-updatePulang" method="post"  enctype="multipart/form-data">
    <?php echo hidden_('sep', ($peserta['noSep'] ?? '')); ?>
    <div class="row">
        <label class="col-sm-3 col-form-label font-weight-normal">Tanggal Pulang</label>
        <div class="col-sm-5">
            <?php echo text_date('txttgl_pulang', date('Y-m-d'), '20', '', '[yyyy-mm-dd]'); ?>
        </div>
    </div>
    <div class="row">
        <label class="col-sm-3 col-form-label font-weight-normal">Status Pulang</label>
        <div class="col-sm-5">
            <?php echo select_keyval('selstatus_pulang', '', $this->bpjshelper->status_pulang(), '', 'Status Pulang'); ?>
        </div>
    </div>
    <div class="row meninggal" style="display: none;">
        <label class="col-sm-3 col-form-label font-weight-normal">No. Surat Meninggal</label>
        <div class="col-sm-8">
            <?php echo text_('txtno_meninggal', '', '50', '', 'Nomor Surat Meninggal'); ?>
        </div>
    </div>
    <div class="row meninggal" style="display: none;">
        <label class="col-sm-3 col-form-label font-weight-normal">Tanggal Meninggal</label>
        <div class="col-sm-5">
            <?php echo text_date('txttgl_meninggal', date('Y-m-d'), '20', '', '[yyyy-mm-dd]'); ?>
        </div>
    </div>
    <?php if($kll != 0) { ?>
    <div class="row">
        <label class="col-sm-3 col-form-label font-weight-normal">No. LP</label>
        <div class="col-sm-8">
            <?php echo text_('txtno_lp', '', '50', '', 'Nomor Surat Meninggal'); ?>
        </div>
    </div>
    <?php } ?>
    <div class="row mt-4">
        <?=btn_submit_small()?>
    </div>
</form>
<script>
    $(document).ready(function() {
        $("#form-updatePulang").validate({
            onkeyup: false,
            submitHandler: async function(form) {
                var $this = $('button#save');
                var options = {
                        "closeButton": true,
                        "positionClass": "toast-bottom-center",
                };
                $this.button('loading');
                try {
                    var res = await postFetch('<?php echo base_url('bpjsvclaim/update_pulang'); ?>', formToParams('#form-updatePulang'));
                    if(String(res.code) !== '200') {
                        toastr.error(res.response || 'Gagal Simpan Data', 'Gagal', options);
                    } else {
                        toastr.success('Simpan Data Sukses', 'Sukses', options);
                    }
                } catch (err) {
                    toastr.error(err?.response || err?.error || err?.message || 'Gagal Simpan Data','Gagal', options);
                } finally {
                    $this.button('reset');
                }
                return false;
            },
            errorElement: 'span',
                errorPlacement: function (error, element) {
                if ( element.is(":radio,:checkbox") ) 
                {
                    error.addClass('invalid-feedback d-block text-bold text-danger text-xs');
                    element.closest('.form-group').append(error);
                } else {    
                error.addClass('invalid-feedback');
                element.closest('.form-group').append(error);
                } 
		    },
		    highlight: function (element, errorClass, validClass) {
                $(element).addClass('is-invalid');
		    },
		    unhighlight: function (element, errorClass, validClass) {
			    $(element).removeClass('is-invalid');
            }
	    });

        $('#myModal').on('hidden.bs.modal', function () {
                location.reload();
        });
        $("#selstatus_pulang").on('change', function() {
            if($(this).val() == '4') {
                $('.meninggal').show();
            } else {
                $('.meninggal').hide();
            }
        });
        initDatepicker({
            selector: '#txttgl_pulang, #txttgl_meninggal',
            dateFormat: 'yy-mm-dd',
            yearRange: '-100:+1'
        });
    });
</script>
