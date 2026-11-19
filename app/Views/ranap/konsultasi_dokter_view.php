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
						 <h5 class="pt-3 border-bottom">Konsultasi Dokter</h5>
             <?php 
if ($this->request->getGet('mod') && $this->request->getGet('mod')=='edit_konsul') {
$sql2 = "SELECT *
		  FROM t_konsul_ranap
		  WHERE ID='".$this->request->getGet('idt')."' limit 1";

$qry2 =$this->db->query($sql2);

foreach ($qry2->getResultArray() as $rdata2); 
$IDT	= !empty($rdata2['ID']) ? $rdata2['ID'] : '';
$IDRUANG	= !empty($rdata2['IDRUANG']) ? $rdata2['IDRUANG'] : '';
$NOTT	= !empty($rdata2['NOTT']) ? $rdata2['NOTT'] : '';
$KONSULTASI_TANGGAL	= !empty($rdata2['TANGGAL']) ? $rdata2['TANGGAL'] : '';
$KONSULTASI_KEPADA= !empty($rdata2['KDDOKTER']) ? $rdata2['KDDOKTER'] : '';
$KONSULTASI_SITUATION	= !empty($rdata2['SITUATION']) ? $rdata2['SITUATION'] : '';
$KONSULTASI_BACKGROUND= !empty($rdata2['BACKGROUND']) ? $rdata2['BACKGROUND'] : '';
$KONSULTASI_ASSESSMENT	= !empty($rdata2['ASSESSMENT']) ? $rdata2['ASSESSMENT'] : '';
$KONSULTASI_RECOMMENDATION	= !empty($rdata2['RECOMMENDATION']) ? $rdata2['RECOMMENDATION'] : '';
$KONSULTASI_JAWABAN	= !empty($rdata2['JAWABAN']) ? $rdata2['JAWABAN'] : '';
$KONSULTASI_JAWABAN_NIP	= !empty($rdata2['JAWAB_NIP']) ? $rdata2['JAWAB_NIP'] : '';	
$KONSULTASI_TAMBAHAN_JAWABAN	= !empty($rdata2['TAMBAHAN_JAWABAN']) ? $rdata2['TAMBAHAN_JAWABAN'] : '';
$KONSULTASI_JAWABAN_DATE	= !empty($rdata2['TGL_JAWAB']) ? $rdata2['TGL_JAWAB'] : '';	
$CREATED_BY= $rdata2['CREATED_BY'];
$CREATED_DATE=$rdata2['CREATED_DATE'];
$jenis_layanan = $rdata2['JENIS_LAYANAN'];

 }  else {
$KONSULTASI_TANGGAL=datenow();
$IDT = $CREATED_BY = '';
$TGL=datenow();
$IDRUANG = @$kdpoly;
$NOTT = @$nott;
$KONSULTASI_KEPADA = $KONSULTASI_SITUATION = $KONSULTASI_BACKGROUND = $KONSULTASI_ASSESSMENT =$KONSULTASI_RECOMMENDATION=$KONSULTASI_JAWABAN=$KONSULTASI_TAMBAHAN_JAWABAN	= $KONSULTASI_JAWABAN_NIP = $KONSULTASI_JAWABAN_DATE = '';
$jenis_layanan = 4;
 }

if ($this->request->getGet('mod') && $this->request->getGet('mod')=='edit_konsul') {
   $judul = '<i class="fa fa-pencil"> </i> Edit Data'; 

  $collapse	='';
 
} else {
   $judul =  '<i class="fa fa-plus"> </i> Tulis Data';
  $collapse	='collapsed-card';
}

?> 
					
  	<section id="adddata" class="content pt-4">
    <div class="card <?=$collapse?> card-outline card-secondary">
    <div class="card-header">
      <h3 class="card-title font-weight-bold"><a data-card-widget="collapse" style="cursor:pointer;"><?=$judul?></a></h3>
     
    </div>
    <div class="card-body">
           <form method="post" name="form_konsul" id="form_konsul" action="<?=base_url()?>rawatinap/save_konsultasi">
	        <?=hidden_('txtidxdaftar',$idxdaftar)?>
					<?=hidden_('txtidxpasien',$idxpasien)?>
					<?=hidden_('txtidkamar',$idkamar)?>
					<?=hidden_('txtnott',$nott)?>
					<?=hidden_('txtjenis_layanan', $jenis_layanan)?>
					<?=hidden_('txtID', $IDT)?>		
          <?=hidden_('txtida', $ida)?>		
				
 <?php include (APPPATH."Views/rajal/forms/fkonsultasi.php"); ?> 
<div class="pt-2 pb-2">
<?php $button = btn_submit_small(); 
	
	echo $button;
	?>
</div>
</form>
<br>
  </div>
  </section>	
			
<?php
$q= $this->mranap->konsul_dokter($idxdaftar);
if ($q->getNumRows() > 0 ) {
?>
<h5>Data Konsultasi Rawat Inap</h5>
 <div align="right"><a href="<?=base_url()?>rawatinap/print_konsul_ranap?ida=<?=$ida?>&print=ok" class="btn btn-sm btn-default" title="Cetak Konsul" target="_blank"><i class="fa fa-print"></i> Print </a></div><br>
<table id="data" class="table table-bordered table-striped table-hover" >
<thead class="bg-teal">
<tr>

<th width="3%"> No </th>
<th width="10%"> Tgl Konsul </th>
<th width="10%">Klinik / Kamar</th>
<th width="10%">PPA  </th>
<th width="10%">Kepada</th>
<th width="30%">S-B-A-R </th>
<th width="20%"> Jawaban</th>
<th width="17%"> Verif Jawaban</th>

</tr>
</thead>
<tbody>
<?php
$no =1;
foreach ($q->getResultArray() as $row) :
?>
<tr>
<td> <?=$no?></td>
<td> <?=$row['TANGGAL']?></td>
<td> <?=$row['nama_kamar']?> / <?=$row['NOTT']?>  </td>
<td> 
<?php 
echo $this->simrs->get_nama_karyawan($row['CREATED_BY']);
if (session()->get('idp')==$row['CREATED_BY']) : ?>
  <a href="<?=base_url('rawatinap/konsultasi_dokter?ida='.$ida.'&mod=edit_konsul&idt='.$row['ID'].'')?>" title="Edit Data" class="btn btn-sm btn-info"><i class="fa fa-edit" ></i></a> 
  <a href="#" title="Hapus Data" class="btn btn-sm btn-danger" id="hapus_data" kode="<?=$row['ID']?>"><i class="fa fa-times" ></i></a> 
<?php endif; ?>
     
  </td>
<td>
  
 <?php
//  $qd = $this->mapp->qdokter($row['KDDOKTER']);
//  if ($qd->getNumRows() > 0 ) :
//    $rd = $qd->getResultArray();
//    echo $rd[0]['fullname'];
//  endif; 
echo $this->simrs->get_nama_karyawan($row['KDDOKTER']);
	 if (session()->get('idp')==$row['KDDOKTER']) : ?>
      <a href="#" title="Beri Jawaban Konsul" class="btn btn-sm btn-primary" id="beri_jawaban" OnCLick="popUp('<?=base_url()?>rawatinap/form_jawaban_konsul?ida=<?=$ida?>&idt=<?=$row['ID']?>');" ><i class="fa fa-reply" ></i></a> 
	 <? endif; ?> 
</td>
<td><?=$row['SITUATION']?>
</td>
<td>
<?=$row['JAWABAN']?><br>
<?php if (trim($row['TAMBAHAN_JAWABAN'])!='') : ?>
<strong>Tambahan Catatan :</strong><br>
<?=$row['TAMBAHAN_JAWABAN']?>
<?php endif; ?>
</td>
<td>
<?php
if ($row['TGL_JAWAB']!=''):
    echo 'Telah dijawab dan diperiksa kebenarannya oleh';
		echo $this->simrs->dsp_ttd_large($row['JAWAB_NIP']);
    echo '<br>'.$this->simrs->get_nama_karyawan($row['JAWAB_NIP']);
		echo '<br>'.dateformatindo($row['TGL_JAWAB']);
	endif;
?>
</td>
</tr>
<?php 
$no++;
endforeach;
?>
</tbody>
</table>
<br>
<?php } ?>

<?php
$q= $this->mrajal->konsul_dokter($idxdaftar);
if ($q->getNumRows() > 0 ) {
?>
<h5>Data Konsultasi IGD/Rawat Jalan</h5>
 <div align="right"><a href="<?=base_url()?>rawatjalan/print_konsul_dokter?idx=<?=$idxdaftar?>&idp=<?=$idxpasien?>&print=ok" class="btn btn-sm btn-default" title="Cetak Konsul" target="_blank"><i class="fa fa-print"></i> Print </a></div><br>
<table id="data" class="table table-bordered table-striped table-hover" >
<thead class="bg-teal">
<tr>

<th width="3%"> No </th>
<th width="10%"> Tgl Konsul </th>
<th width="10%">Klinik / Kamar</th>
<th width="10%">PPA  </th>
<th width="10%">Kepada</th>
<th width="30%">S-B-A-R </th>
<th width="20%"> Jawaban</th>
<th width="17%"> Verif Jawaban</th>

</tr>
</thead>
<tbody>
<?php
$no =1;
foreach ($q->getResultArray() as $row) :
?>
<tr>
<td> <?=$no?></td>
<td> <?=$row['TANGGAL']?></td>
<td> <?=$row['namapoly']?>  </td>
<td> 
<?php 
echo $this->simrs->get_nama_karyawan($row['CREATED_BY']);
if (session()->get('idp')==$row['CREATED_BY']) : ?>
  <a href="<?=base_url('rawatjalan/konsultasi_dokter?idx='.$row['IDXDAFTAR'].'&idp='.$row['IDXPASIEN'].'&mod=edit_konsul&idt='.$row['ID'].'')?>" title="Edit Data" class="btn btn-sm btn-info"><i class="fa fa-edit" ></i></a> 
  <a href="#" title="Hapus Data" class="btn btn-sm btn-danger" id="hapus_data" kode="<?=$row['ID']?>"><i class="fa fa-times" ></i></a> 
<?php endif; ?>
     
  </td>
<td>
  
 <?php
 echo $this->simrs->get_nama_karyawan($row['KDDOKTER']);
	 if (session()->get('idp')==$row['KDDOKTER']) : ?>
      <a href="#" title="Beri Jawaban Konsul" class="btn btn-sm btn-primary" id="beri_jawaban" OnCLick="popUp('<?=base_url()?>rawatjalan/form_jawaban_konsul?idx=<?=$idxdaftar?>&idp=<?=$idxpasien?>&idt=<?=$row['ID']?>');" ><i class="fa fa-reply" ></i></a> 
	 <? endif; ?> 
</td>
<td><?=$row['SITUATION']?>
</td>
<td>
<?=$row['JAWABAN']?><br>
<?php if (trim($row['TAMBAHAN_JAWABAN'])!='') : ?>
<strong>Tambahan Catatan :</strong><br>
<?=$row['TAMBAHAN_JAWABAN']?>
<?php endif; ?>
</td>
<td>
<?php
if ($row['TGL_JAWAB']!=''):
    echo 'Telah dijawab dan diperiksa kebenarannya oleh';
		echo $this->simrs->dsp_ttd_large($row['JAWAB_NIP']);
		echo dateformatindo($row['TGL_JAWAB']);
	endif;
?>
</td>
</tr>
<?php 
$no++;
endforeach;
?>
</tbody>
</table>
<br>
<?php } ?>
            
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

  $('#form_konsul').validate(); 
$("#txtkonsultasi_dokter").select2();
  $('#data tbody').on('click', '#hapus_data', function () {
	 if(confirm('Apakah Mau Menghapus data ini?')){
		var kode 	= $(this).attr('kode');
		$.post('<?=base_url('rawatinap/del_konsultasi')?>',{kode:kode},function(data){
		window.location="<?=base_url('rawatinap/konsultasi_dokter?ida='.$this->request->getGet('ida').'')?>";
		});
	 } 
	});
	
$('#txtkonsultasi_jam').datetimepicker({
changeMonth: true,
changeYear: true,
yearRange: "-2:+1",
dateFormat: "yy-mm-dd",
timeFormat: "HH:mm"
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