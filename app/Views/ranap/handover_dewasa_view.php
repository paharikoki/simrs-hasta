<?php 
use App\Models\Mapp;
use App\Models\Mrajal;
use App\Models\Mranap;
use App\Libraries\Lsimrs;
use App\Libraries\Lapp;
$this->request = \Config\Services::request();
$this->mapp = new Mapp();
$this->mrajal = new Mrajal();
$this->mranap = new Mranap();
$this->simrs = new Lsimrs();
$this->lapp = new Lapp();
$this->db = db_connect();
?>
<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<?php include(APPPATH.'Views/ranap/inc.pasien_bar.php'); ?>
<section class="content">
  <div class="card card-outline card-info">
    <div class="card-header">
      <h3 class="card-title">E-MEDICAL RECORD RAWAT INAP</h3>
      <?=card_element()?>
    </div>
    <div class="card-body">
    <?php echo $this->lapp->menu_emr($menuid,$current); ?> 
    <h5 class="pt-3 border-bottom">Handover Dewasa / Operan Dinas</h5>
<?php
//$koderm = 'RM-43';						
$i =1;
$qt = $this->db->query("SELECT * FROM v_cppt_operan
		  WHERE IDXDAFTAR='".$idxdaftar."' order by TGLOPERAN ASC,SHIFT ASC");
		  
if ($qt->getNumRows() > 0 ) {
?>

<div align="right">

<a href="<?=base_url()?>cetak/print_operan_dinas?idp=<?=$idxpasien?>&idx=<?=$idxdaftar?>&print=ok" class="btn btn-sm btn-default" target="_blank"><i class="fa fa-print"></i> Print Operan Dinas</a> </div><br>
 <table id="datalist" class="table table-bordered table-hover nowrap table-responsive" cellspacing="0" width="100%">
    <thead>
    <tr class="bg-cyan">
      <th width="10%">TANGGAL OPERAN</th>
      <th width="10%">SHIFT</th>
      <th width="10%">PPA</th>
      <th width="70%">HASIL ASESMEN PASIEN DAN PEMBERIAN LAYANAN</th>
    </tr>
    </thead>

<tbody>
<?php  foreach ($qt->getResultArray() as $rt) : ?>
<tr valign="top">
      <td><?=$rt['TGLOPERAN']?>
      </td>
      <td><?=$rt['SHIFT']?>
      </td>
      <td>
      <?=$this->mapp->getprofesi($rt['PROFESI'])?>
      </td>
     <td>
     <?php 
	  if (trim($rt['CATATAN_DPJP'])!='') {
		 echo '<strong>CATATAN / NOTASI DPJP :</strong><br>'. $rt['CATATAN_DPJP'].' <br>';   
		 
		echo  '<div class="text-right">	'.$this->simrs->dsp_ttd_small($rt['CATATAN_DPJP_ID']).'
		</div>';
	   if ($session()>get('idp')==$rt['CATATAN_DPJP_ID']) :
	   ?>
       <a href="<?=base_url('rawatinap/handover_dewasa?ida='.$this->request->getGet('ida').'&mod=edit_catatan&idt='.$rt['ID'].'')?>" title="Edit Data Catatan" class="btn btn-sm btn-info"><i class="fa fa-edit" ></i></a> 
       <a href="#" title="Hapus Data Catatan" class="btn btn-sm btn-danger" id="hapus_data_catatan" kode="<?=$rt['ID']?>"><i class="fa fa-times" ></i></a> 
       <? endif; 
	  } else {
      if (trim($rt['PROFESI'])==9) {
        echo '<strong>A :</strong> '.str_replace(array('<p>','</p>'),array('','<br>'),$rt['EVALUASI_S']).'<br>'; 
        echo '<strong>D :</strong> '.str_replace(array('<p>','</p>'),array('','<br>'),$rt['EVALUASI_O']).'<br>'; 
        echo '<strong>I :</strong> '.str_replace(array('<p>','</p>'),array('','<br>'),$rt['EVALUASI_A']).'<br>'; 
        echo '<strong>ME :</strong> '.str_replace(array('<p>','</p>'),array('','<br>'),$rt['EVALUASI_P']).'<br>'; 
        } else {
        echo '<strong>S :</strong> '.str_replace(array('<p>','</p>'),array('','<br>'),$rt['EVALUASI_S']).'<br>'; 
        echo '<strong>O :</strong> '.str_replace(array('<p>','</p>'),array('','<br>'),$rt['EVALUASI_O']).'<br>'; 
        echo '<strong>A :</strong> '.str_replace(array('<p>','</p>'),array('','<br>'),$rt['EVALUASI_A']).'<br>'; 
        echo '<strong>P :</strong> '.str_replace(array('<p>','</p>'),array('','<br>'),$rt['EVALUASI_P']).'<br>'; 
       } 
	 ?>
     <div class="text-right">	<?php echo $this->simrs->dsp_ttd_small($rt['CREATED_BY']);
		?></div>
       <? } ?> 
     </td>
      
     
      </tr>
<?php $i++; endforeach; ?>
</tbody>

</table>
<?php } else { echo 'Belum ada data operan'; } ?>
             
            
    </div>
  </div>
</section>
<?= $this->endSection() ?>
<?= $this->section('add_script') ?>
<link href="<?=PLUGIN_URL?>jquery-ui/jquery-ui-timepicker-addon.min.css" rel="stylesheet" type="text/css">
		<script src="<?=PLUGIN_URL?>jquery-ui/jquery-ui-timepicker-addon.min.js"></script> 
		<script type="text/javascript" src="<?=PLUGIN_URL?>moment/moment-timezone-with-data.min.js"></script>
<script>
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