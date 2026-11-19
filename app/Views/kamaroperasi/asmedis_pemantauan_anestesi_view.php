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
    <?php echo $this->lapp->menu_emr($menuid,$current); $koderm = 'RM-28';  ?> 
    <?php
             echo  '<h5 class="pt-3 border-bottom">Asesmen Medis Pemantauan Anestesi dan Instruksi Lokal</h5>';
             $diag_qry = $this->mok->qlaporan_operasi($idxdaftar,$idxpasien,$koderm); 
     ?>      
     <form name="myform1" id="myform1" method="post" action="<?=base_url('kamaroperasi/save_laporan_operasi')?>"> 
					<?=hidden_('txtidxdaftar',$idxdaftar)?>
					<?=hidden_('txtidxpasien',$idxpasien)?>
					<?=hidden_('txtidkamar', $idkamar)?>
          <?=hidden_('txtnott', $nott)?>
					<?=hidden_('txtjenis_layanan', '4')?>
					<?=hidden_('txtkelas',$kelas)?>	
			 		<?=hidden_('txtkode_rm',$koderm)?> 
      
           <div class="text-right p-2">
        <?php
					$button = btn_submit_small();
			 
    
      ?>
      </div>
        <?php //include (APPPATH."Views/okrajal/forms/flaporan_operasi.php"); ?> 
        <div class="text-left p-2">
        <?php
					$button = btn_submit_small();
			 
    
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
	


	
<?php
$message=session()->get('message');
if ($message!='') { ?>
  toastr.options.positionClass = 'toast-bottom-full-width'; 
  toastr.success('<?=$message?>');
<?php }
?>
	
});
</script>
<?= $this->endSection() ?>