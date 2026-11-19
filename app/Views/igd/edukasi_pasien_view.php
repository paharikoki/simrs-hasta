<?php
use App\Models\Mapp;
use App\Models\Mrajal;
use App\Libraries\Lsimrs;
use App\Libraries\Lapp;
$this->request = \Config\Services::request();
$this->mapp = new Mapp();
$this->mrajal = new Mrajal();
$this->simrs = new Lsimrs();
$this->lapp = new Lapp();
$this->db = db_connect();
?>
<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<?php include(APPPATH.'Views/igd/inc.pasien_bar.php'); ?>
<section class="content">
  <div class="card card-outline card-info">
    <div class="card-header">
      <h3 class="card-title">E-MEDICAL RECORD GAWAT DARURAT</h3>
      <?=card_element()?>
    </div>
    <div class="card-body">
    <?php echo $this->lapp->menu_emr($menuid,$current); ?> 
    <h5 class="pt-3 border-bottom">Catatan Edukasi Pasien Terintegrasi</h5>
             <?php 
		 $sql2 = "SELECT *
		  FROM t_edukasi_pasien
		  WHERE IDXDAFTAR='".$idxdaftar."' and RAJAL='1' and STATUSID='1'";

$qry2 =$this->db->query($sql2);
$total_row = $qry2->getNumRows();
foreach ($qry2->getResultArray() as $rdata2);
$IDT	= !empty($rdata2['ID']) ? $rdata2['ID'] : '';
$TANGGAL	= !empty($rdata2['TANGGAL']) ? $rdata2['TANGGAL'] : datenow();
$TGL_JAM = !empty($rdata2['TGL_JAM']) ? $rdata2['TGL_JAM'] : datenow();
$TGL_RE_EDUKASI = !empty($rdata2['TGL_RE_EDUKASI']) ? $rdata2['TGL_RE_EDUKASI'] : datenow();
$PENERIMA_EDUKASI= !empty($rdata2['PENERIMA_EDUKASI']) ? $rdata2['PENERIMA_EDUKASI'] : '';

$CREATED_BY	= !empty($rdata2['CREATED_BY']) ? $rdata2['CREATED_BY'] : '';

$_arrvar_perawat = array('TINGGAL_BERSAMA','HAMBATAN_EDUKASI','HAMBATAN_EDUKASI_ADA','EDUKASI_KEPADA','BAHASA','BAHASA_DAERAH','BAHASA_LAIN','MENERIMA_EDUKASI','PENERJEMAH','BACA_TULIS','KEPERCAYAAN','MENERIMA_EDUKASI','CARA_EDUKASI','KEBUTUHAN_EDUKASI','KEBUTUHAN_EDUKASI_LAIN');
  foreach ( $_arrvar_perawat as $val) :  
		 ${$val} = (!empty($rdata2[''.$val.'']) OR @$rdata2[''.$val.'']!='')?@$rdata2[''.$val.'']:'';
  endforeach;

		
		if ($total_row > 0 ) {
    ?>
    <div class="text-left pb-1 pr-2"><a href="<?=base_url()?>rawatjalan/print_edukasi?idx=<?=$idxdaftar?>&idp=<?=$idxpasien?>&print=ok" target="_blank">
      <?=btn_print_small('btncetak','Cetak Edukasi')?>
      </a> </div>
    <?php } ?>
    <form method="post" name="myform" id="myform" action="<?=base_url()?>igd/save_edukasi">
    <?=hidden_('txtidxdaftar',$idxdaftar)?>
    <?=hidden_('txtidxpasien',$idxpasien)?>
    <?=hidden_('txtidkamar',$idkamar)?>
    <?=hidden_('baru',$this->request->getGet('baru'))?>
    <?=hidden_('txtID',$IDT)?>
    <?=hidden_('txtrajal','1')?>
     
      <div class="text-right pb-2 pt-2">
       
         <?php if ($CREATED_BY=='' OR session()->get('idp')==$CREATED_BY) echo btn_submit(); ?>
     
      </div>
     <?php include (APPPATH."Views/rajal/forms/fedukasi.php"); ?>
      <div class="text-left pb-2 pt-2">
         <?php if ($CREATED_BY=='' OR session()->get('idp')==$CREATED_BY) echo btn_submit(); ?>
      </div>
    </form>
            
    </div>
  </div>
</section>
<?= $this->endSection() ?>
<?= $this->section('add_script') ?>
<link href="<?=PLUGIN_URL?>jquery-ui/jquery-ui-timepicker-addon.min.css" rel="stylesheet" type="text/css">
<script src="<?=PLUGIN_URL?>jquery-ui/jquery-ui-timepicker-addon.min.js"></script> 
<script type="text/javascript">
$(document).ready( function () {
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
}); /* e: doc ready */
</script>
<?= $this->endSection() ?>