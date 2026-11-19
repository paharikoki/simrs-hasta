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
						 <h5 class="pt-3 border-bottom">Order Diet Khusus</h5>
 <?php 
$jenis_layanan = 4;
if ($this->request->getGet('mod') && $this->request->getGet('mod')=='edit_gizi') {
$sql2 = "SELECT *
		  FROM t_diet_khusus
		  WHERE ID='".$this->request->getGet('idt')."' limit 1";

$qry2 =$this->db->query($sql2);

foreach ($qry2->getResultArray() as $rdata2); 
$IDT	= !empty($rdata2['ID']) ? $rdata2['ID'] : '';
$IDRUANG	= !empty($rdata2['IDRUANG']) ? $rdata2['IDRUANG'] : $idkamar;
$NOTT	= !empty($rdata2['NOTT']) ? $rdata2['NOTT'] : $nott;
$WAKTU_MAKAN	= !empty($rdata2['WAKTU_MAKAN']) ? $rdata2['WAKTU_MAKAN'] : '';
$BENTUK_MAKAN	= !empty($rdata2['BENTUK_MAKAN']) ? $rdata2['BENTUK_MAKAN'] : '';
$DIET	= !empty($rdata2['DIET']) ? $rdata2['DIET'] : '';
$SHIFT	= !empty($rdata2['SHIFT']) ? $rdata2['SHIFT'] : '';
$CREATED_BY= $rdata2['CREATED_BY'];
$TGL_INPUT=!empty($rdata2['TANGGAL']) ? $rdata2['TANGGAL'] : '';

 
 }  else {
	$TGL_INPUT=datenow();
	$IDT = $CREATED_BY = '';
	$IDRUANG=$idkamar; $NOTT=$nott;
	$WAKTU_MAKAN = $BENTUK_MAKAN = $DIET = $SHIFT ='';
	
 }

if ($this->request->getGet('mod') && $this->request->getGet('mod')=='edit_gizi') {
 $teks = '<i class="fa fa-minus"> </i> Edit Diet Khusus'; 

    $coll	='';
} else {
   $teks =  '<i class="fa fa-plus"> </i> Tulis Data';
  $coll	='collapsed-card';
}

?> 
	<section id="adddata" class="content pt-4">
    <div class="card <?=$coll?> card-outline card-secondary">
    <div class="card-header">
      <h3 class="card-title font-weight-bold"><a data-card-widget="collapse" style="cursor:pointer;"><?=$teks?></a></h3>
     
    </div>
     
    
    <div class="card-body">
<form method="post" name="form_gizi" id="form_gizi" action="<?=base_url()?>rawatinap/save_order_diet">
<?=hidden_('txtidt',@$IDT)?>
<?=hidden_('txtidxdaftar',@$idxdaftar)?>
<?=hidden_('txtidxpasien',@$idxpasien)?>
<?=hidden_('txtidruang',@$IDRUANG)?>
<?=hidden_('txtnott',@$NOTT)?>
<?=hidden_('txtida',@$ida)?>  
<?=hidden_('txtjenis_layanan',@$jenis_layanan)?>

<?php include(APPPATH.'Views/ranap/forms/forder_diet.php'); ?>

<div class="p-2"><?=btn_submit_small()?></div>

</form>
    </div>
  </div>
</section>
<p>&nbsp;</p>


<?php
$i =1;
$qt = $this->db->query("SELECT a.*
		  FROM t_diet_khusus a
		  WHERE a.IDXDAFTAR='".$idxdaftar."' and a.IDXPASIEN='".$idxpasien."' and a.STATUSID='1' order by a.CREATED_DATE DESC,a.ID DESC");
if ($qt->getNumRows() > 0 ) {
?>
<h5> Data Order Diet Khusus</h5>
 <div align="right"><a href="<?=base_url()?>rawatinap/print_order_diet?idx=<?=$idxdaftar?>&idp=<?=$idxpasien?>&print=ok" title="Print Data" class="btn btn-sm btn-default" id="print_data" target="_blank"><i class="fa fa-print" ></i> Print </a> </div><br>
<div class="table-responsive">       
<table class="table table-bordered table-striped" id="data" width="100%">

  <thead>
    <tr class="bg-gradient-lightblue">
     <th width="3%">No</th>
      <th width="7%">Tgl Diet</th>
     <th width="10%">Ruang / No TT</th>
     <th width="15%">Waktu Makan</th>
     <th width="20%">Diet</th>
     <th width="15%">Bentuk Makan</th>
     <th width="5%">Shift</th>
     <th width="15%">Post By</th> 
</tr>
  </thead>
<tbody>
<?php foreach ($qt->getResultArray() as $rt) : 
if ($rt['JENIS_RAWAT']=='4'){
    $qk = $this->mapp->qkamarkelas($rt['IDRUANG']);
    $rk = $qk->getResultArray();
    $nama_ruang =   @$rk[0]['NAMA'].' / '.$rt['NOTT'];
} else {
    $qk = $this->mapp->qpoly($rt['IDRUANG']);
     $rk = $qk->getResultArray();
    $nama_ruang = @$rk[0]['NAMA'];

}    
?>
<tr valign="top">
 
      <td><?=$i?></td>
      <td><?=$rt['TANGGAL']?></td>
       <td><?=$nama_ruang?></td>
     <td><?=$rt['WAKTU_MAKAN']?></td>
     <td><?=$rt['DIET']?></td>
     <td><?=$rt['BENTUK_MAKAN']?></td>
     <td><?
     $_arr_shift = $this->simrs->shift_jaga();
	 foreach ( $_arr_shift as $key => $val) :
	 if ($val==$rt['SHIFT']) {
	 echo $key;
	 }
	 endforeach;
	 ?>
     </td>
      <td><?=$this->simrs->get_nama_karyawan($rt['CREATED_BY'])?><br>
           
	   <?php
	   if (session()->get('idp')==$rt['CREATED_BY'] OR session()->get('levelid')=='1') :
	   ?>
       <a href="<?=base_url('rawatinap/order_diet?ida='.$ida.'&mod=edit_gizi&idt='.$rt['ID'].'')?>" title="Edit Data" class="btn btn-sm btn-info"><i class="fa fa-edit" ></i></a> 
       <a href="#" title="Hapus Data" class="btn btn-sm btn-danger" id="hapus_data" kode="<?=$rt['ID']?>"><i class="fa fa-times" ></i></a> 
       <?php endif; ?>
		 
      </td> 
</tr>
<? $i++; endforeach; ?>
</tbody>

</table>
</div>
        
<?php } ?>
            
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

$('#form_gizi').validate();

$( "#txttgl1" ).datetimepicker({
changeMonth: true,
changeYear: true,
yearRange: "-2:+1",
dateFormat: "yy-mm-dd",
timeFormat: "HH:mm"
});

 $('#data tbody').on('click', '#hapus_data', function () {
	 if(confirm('Apakah Mau Menghapus data ini?')){
		var kode 	= $(this).attr('kode');
		$.post('<?=base_url('rawatinap/del_diet_khusus')?>',{kode:kode},function(data){
		window.location="<?=base_url('rawatinap/order_diet?ida='.$ida.'')?>";
		});
	 } 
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