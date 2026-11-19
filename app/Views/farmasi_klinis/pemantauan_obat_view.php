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
<?php include(APPPATH.'Views/farmasi_klinis/inc.pasien_bar.php'); ?>
<section class="content">
  <div class="card card-outline card-info">
    <div class="card-header">
      <h3 class="card-title">E-MEDICAL RECORD FARMASI KLINIS</h3>
      <?=card_element()?>
    </div>
    <div class="card-body">
    <?php echo $this->lapp->menu_emr(655,$current); ?> 
    <?php
$koderm = 'RM-7A.3';		
echo 	 '<h5 class="pt-3 border-bottom">Form Rekonsiliasi ('.$koderm.')</h5>';		

?>		
 <?php 
$jenis_layanan = 4;
if ($this->request->getGet('mod') && $this->request->getGet('mod')=='edit_data') {
$sql2 = "SELECT *
		  FROM t_rekonsiliasi_obat
		  WHERE ID='".$this->request->getGet('idt')."' limit 1";

$qry2 =$this->db->query($sql2);

foreach ($qry2->getResultArray() as $rdata2); 
$IDT	= !empty($rdata2['ID']) ? $rdata2['ID'] : '';
$IDRUANG	= !empty($rdata2['IDRUANG']) ? $rdata2['IDRUANG'] : @$idkamar;
$NOTT	= !empty($rdata2['NOTT']) ? $rdata2['NOTT'] : '';
$JENIS	= !empty($rdata2['JENIS']) ? $rdata2['JENIS'] : '';
$TANGGAL_PEMBERIAN	= !empty($rdata2['TANGGAL_PEMBERIAN']) ? $rdata2['TANGGAL_PEMBERIAN'] : '';
$NAMA_OBAT	= !empty($rdata2['NAMA_OBAT']) ? $rdata2['NAMA_OBAT'] : '';
$DOSIS	= !empty($rdata2['DOSIS']) ? $rdata2['DOSIS'] : '';
$FREKUENSI = !empty($rdata2['FREKUENSI']) ? $rdata2['FREKUENSI'] : '';
$CARA_PEMBERIAN = !empty($rdata2['CARA_PEMBERIAN']) ? $rdata2['CARA_PEMBERIAN'] : '';
$TINDAK_LANJUT = !empty($rdata2['TINDAK_LANJUT']) ? $rdata2['TINDAK_LANJUT'] : '';
$KETERANGAN = !empty($rdata2['KETERANGAN']) ? $rdata2['KETERANGAN'] : '';
$CREATED_BY= $rdata2['CREATED_BY'];
 
}  else {
	$TANGGAL_PEMBERIAN=datenow();
	$IDT = $CREATED_BY = '';
	$IDRUANG=$idkamar; $NOTT=$nott;
	$JENIS =  $NAMA_OBAT = $DOSIS = $FREKUENSI = $CARA_PEMBERIAN = $TINDAK_LANJUT = $KETERANGAN ='';
	
 }

if ($this->request->getGet('mod') && $this->request->getGet('mod')=='edit_data') {
 $teks = '<i class="fa fa-minus"> </i> Edit Form Rekonsiliasi'; 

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
<form method="post" name="myform" id="myform" action="<?=base_url()?>farmasiklinis/save_formklinis">
<?=hidden_('txtidt',@$IDT)?>
<?=hidden_('txtidxdaftar',@$idxdaftar)?>
<?=hidden_('txtidxpasien',@$idxpasien)?>
<?=hidden_('txtida',@$ida)?>
<?=hidden_('txtidruang',@$IDRUANG)?>
<?=hidden_('txtnott',@$NOTT)?>
<?=hidden_('txtjenis_layanan',@$jenis_layanan)?>

<?php include(APPPATH.'Views/farmasi_klinis/forms/frekonsiliasi.php'); ?>

<div class="p-2"><?=btn_submit_small()?></div>

</form>
    </div>
  </div>
</section>
<p>&nbsp;</p>
<?php
$i =1;
$qt = $this->db->query("SELECT a.*
		  FROM t_rekonsiliasi_obat a
		  WHERE a.IDXDAFTAR='".$idxdaftar."' and a.IDXPASIEN='".$idxpasien."' and a.STATUSID='1' order by a.CREATED_DATE DESC,a.ID DESC");
if ($qt->getNumRows() > 0 ) {
?>
<h5> Data Rekonsilaisi Obat</h5>
 <div align="right"><a href="<?=base_url()?>farmasiklinis/print_rekonsiliasi_obat?idx=<?=$idxdaftar?>&idp=<?=$idxpasien?>&print=ok" title="Print Data" class="btn btn-sm btn-default" id="print_data" target="_blank"><i class="fa fa-print" ></i> Print </a> </div><br>
<div class="table-responsive">       
<table class="table table-bordered table-striped" id="datalist" width="100%">

  <thead>
    <tr class="bg-gradient-lightblue">
      <th width="3%">No</th>
      <th width="7%">Tgl Memakai</th>
      <th width="10%">Ruang / No TT</th>
      <th width="10%">Rekonsiliasi Pada Saat</th>
      <th width="15%">Nama Obat</th>
      <th width="10%">Dosis</th>
      <th width="10%">Frekuensi</th>
      <th width="10%">Cara Pemberian</th>
      <th width="15%">Tindak Lanjut Dokter</th>
      <th width="15%">Keterangan</th>
      <th width="15%">Post By</th> 
</tr>
  </thead>
<tbody>
<?php foreach ($qt->getResultArray() as $rt) : 

    $qk = $this->mapp->qkamarkelas($rt['IDRUANG']);
    $rk = $qk->getResultArray();
    $nama_ruang =   @$rk[0]['NAMA'].' / '.$rt['NOTT'];
    
?>
<tr valign="top">
    <td><?=$i?></td>
    <td><?=$rt['TANGGAL_PEMBERIAN']?>
    <?php
    if (session()->get('idp')==$rt['CREATED_BY'] OR session()->get('levelid')=='1') :
    ?>
      <a href="<?=base_url('farmasiklinis/formklinis?ida='.$ida.'&mod=edit_data&idt='.$rt['ID'].'')?>" title="Edit Data" class="btn btn-sm btn-info"><i class="fa fa-edit" ></i></a> 
      <a href="#" title="Hapus Data" class="btn btn-sm btn-danger" id="hapus_data" kode="<?=$rt['ID']?>"><i class="fa fa-times" ></i></a> 
      <?php endif; ?>
    </td>
    <td><?=$nama_ruang?></td>
    <td><?php $array_item = ['Admisi ( Awal Masuk Ranap )'=>'1','Transfer'=>'2','Discharge / pulang'=>'3']; 
    echo extract_radio_single_1($rt['JENIS'], $array_item); ?></td>
    <td><?=$rt['NAMA_OBAT']?></td>
    <td><?=$rt['DOSIS']?></td>
    <td><?=$rt['FREKUENSI']?></td>
    <td><?=$rt['CARA_PEMBERIAN']?></td>
    <td><?php $array_item = ['Lanjut dengan aturan pakai sama seperti semula'=>'1','Stop'=>'2','Obat Baru'=>'3'];
    echo extract_checkbox_val($rt['TINDAK_LANJUT'], $array_item); //$rt['TINDAK_LANJUT']?></td>
    <td><?=$rt['KETERANGAN']?></td>
    
      <td><?=$this->simrs->get_nama_karyawan($rt['CREATED_BY'])?>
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


  $( "#txttgl_pemberian" ).datetimepicker({
changeMonth: true,
changeYear: true,
yearRange: "-2:+1",
dateFormat: "yy-mm-dd",
timeFormat: "HH:mm"
});
	
$('form#myform').validate();


$('#datalist td').on('click', 'a#hapus_data', function () {
	 	if(confirm('Apakah kamu ingin menghapus data ini?')){
      var kode 	= $(this).attr('kode');
			$.post('<?=base_url('farmasiklinis/del_formklinis')?>',{kode:kode},function(){
			window.location="<?=base_url('farmasiklinis/formklinis?ida='.$this->request->getGet('ida').'')?>";
		});
	 	} 
    })        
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