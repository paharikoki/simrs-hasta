<?php
use App\Models\Mapp;
use App\Models\Mrajal;
use App\Models\Mranap;
use App\Models\Mok;
use App\Libraries\Lsimrs;
use App\Libraries\Lapp;
$this->request = \Config\Services::request();
$this->mapp = new Mapp();
$this->mrajal = new Mrajal();
$this->mranap = new Mranap();
$this->mok = new Mok();
$this->simrs = new Lsimrs();
$this->lapp = new Lapp();
$this->db = db_connect();
?>
<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<?php include(APPPATH.'Views/kamaroperasi/inc.pasien_bar.php'); ?>
<section class="content">
  <div class="card card-outline card-info">
    <div class="card-header">
      <h3 class="card-title">E-MEDICAL RECORD OK RANAP</h3>
      <?=card_element()?>
    </div>
    <div class="card-body">
      <?php echo $this->lapp->menu_emr($menuid,$current); $koderm = 'RM-9D';  ?> 
      <h5 class="pt-3 border-bottom">Asesmen Medis Pra Induksi (<?=$koderm?>)</h5>
      <?php
      $induksi = $this->mok->qasmedis_by_daftarxpasien('t_medis_prainduksi' ,$idxdaftar,$idxpasien);
      ?>      
      <form role="form" name="formPraInduksi" id="formPraInduksi" method="post">
        <?=hidden_('txtidxdaftar',$idxdaftar)?>
        <?=hidden_('txtidxpasien',$idxpasien)?>
        <?=hidden_('txtid',$data['ID'] ?? '')?>
        <?php include (APPPATH."Views/kamaroperasi/forms/fasmedis_prainduksi.php"); ?> 
        <div class=" p-2 sticky-save-button">
          <?php
            $button = btn_submit_small();
            echo $button;
          ?>
        </div>  
      </form>
    </div>
  </div>
</section>
<?= $this->endSection() ?>
<?= $this->section('add_script') ?>
<script src="<?=PLUGIN_URL?>ckeditor/ckeditor.js"></script>
<link href="<?=PLUGIN_URL?>jquery-ui/jquery-ui-timepicker-addon.min.css" rel="stylesheet" type="text/css">
<script src="<?=PLUGIN_URL?>jquery-ui/jquery-ui-timepicker-addon.min.js"></script> 
<script type="text/javascript" src="<?=PLUGIN_URL?>moment/moment-timezone-with-data.min.js"></script>
<script>
function toTimeZone(time, zone) {
  var format = 'HH:mm:ss';
  return moment(time, format).tz(zone).format(format);
}

$(document).ready(function(){
  <?=$add_js?>
  $.ajaxSetup({
      async: true,
      cache: true 
  });
	
  $('a.dropdown-toggle').each(function() {
    if (!$(this).siblings('.dropdown-menu').length) {
      $(this).removeClass('dropdown-toggle');
      $(this).removeAttr('data-toggle');
    }
  });
  $('#formPraInduksi').validate({
    onkeyup:false,
    submitHandler: function(form) {
      var $this = $('button#save');
      $this.button('loading');
      toastr.options.positionClass = 'toast-bottom-full-width'; 
      $.ajax({
        url: '<?= base_url('kamaroperasi/simpan_asmedis_prainduksi') ?>',
        type: 'POST',
        data: $('form').serializeArray(),
        success:function(response) {
            toastr.success('Berhasil Simpan Data');
        },
        error: function() {
            toastr.error('Gagal Simpan Data');
        },
      })
      return false;
    },
    errorElement: 'span',
    errorPlacement: function (error, element) {
      error.addClass('invalid-feedback');
      element.closest('.form-group').append(error);
    },
    highlight: function (element, errorClass, validClass) {
      $(element).addClass('is-invalid');
    },
    unhighlight: function (element, errorClass, validClass) {
      $(element).removeClass('is-invalid');
    }
  });
	
});
</script>
<?= $this->endSection() ?>