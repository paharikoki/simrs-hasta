<?php
use App\Models\Mapp;
use App\Models\Mranap;
use App\Libraries\Lsimrs;
use App\Libraries\Lapp;
$this->request = \Config\Services::request();
$this->mapp = new Mapp();
$this->mranap = new Mranap();
$this->simrs = new Lsimrs();
$this->db = db_connect();

//echo strlen($this->request->getGet('idx'));

if (ctype_digit($this->request->getGet('ida'))==FALSE) {
    return redirect()->to(base_url('rawatinap'));
    exit();
} else {

   $ida = trim($this->request->getGet('ida'));
    $qpx = $this->mranap->get_pasien_ranap($ida);
    if (count($qpx->getResult()) > 0 ) {
      //if ($qpx->getResult()) {
        $rpx = $qpx->getResult('array');
        $ida = $rpx[0]['ID_ADMISSION'];
        $idxdaftar = $rpx[0]['IDXDAFTAR'];
        $idxpasien =  $rpx[0]['IDXPASIEN'];
        $namapx = $rpx[0]['namapasien'];
        $norawat = $rpx[0]['NORAWAT'];
        $nomr= $rpx[0]['NOMR'];
        $umur_th = $rpx[0]['UMUR'];
        $umur_th_only = trim(substr($umur_th, 0, 3));
        $kdrujuk = $rpx[0]['KDRUJUK'];
		$kdpoly = $idkamar  = $rpx[0]['IDRUANG'];
        $dpjp =  $rpx[0]['DOKTERPJ'];
		$namakamar =  $rpx[0]['namakamar'];
        $nott = $rpx[0]['NOTT'];
        $kelaskamar = $rpx[0]['kelaskamar'];
        $idcarabayar = $rpx[0]['KDCARABAYAR'];
        $carabayar =  $rpx[0]['carabayar'];
        $kunjungan = ($rpx[0]['PASIENBARU']=='1')?'Baru':'Lama';
        $idkelompok_pasien =  $rpx[0]['IDKELOMPOK_PASIEN'];
        $cara_masuk = $rpx[0]['KDRUJUK'];
        $kelas = $rpx[0]['KELAS_RAWAT'];
        $tgl_masukrs_awal = $rpx[0]['TGL_MASUKRS_AWAL'];
        $tgl_masukrs = $rpx[0]['TGL_MASUKRS'];
        $titipan = $rpx[0]['IS_TITIPAN'];
        $kelas_asal = $rpx[0]['KELAS_ASAL'];
        $alamat = $rpx[0]['ALAMAT'];
        $idkecamatan = $rpx[0]['IDKECAMATAN'];
        $status_masuk = $rpx[0]['statusmasuk'];
        $status_keluar = $rpx[0]['statuskeluar'];
    } else {
        return redirect()->to(base_url('rawatinap'));
        exit();
    }
}  
?>
<?=$this->include('tpl/header')?>
</head>
<body class="text-sm">
<!-- Site wrapper -->
<div class="wrapper">
 
    <section class="content">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Form A. Evaluasi Awal MPP </h3>
            
            </div>
            <div class="card-body">
            <div align="right">&nbsp; <input type="button" name="back" id="close" value="Close" class="btn btn-warning btn-sm" onClick="javascript:window.close();">
</div><br>

<table width="100%" class="table table-bordered">
    <tr><td width="10%" valign="top">No RM</td>
        <td width="40%" valign="top"><?=$nomr?></td>
        <td width="10%" valign="top">TGL MRS AWAL</td>
        <td valign="top"><?php echo dateformatindo($tgl_masukrs_awal); ?></td>
    </tr>
    <tr><td valign="top">Nama</td>
        <td width="40%" valign="top"><?=$namapx?></td>
        <td width="10%" valign="top">Kamar / NOTT</td>
        <td valign="top"> <?=$namakamar?> / <?=$nott?> </td>
    </tr>
</table>
<?php
if ($this->request->getGet('mod') && $this->request->getGet('mod')=='edit_mpp') {
$sql2 = "SELECT *
		  FROM t_evaluasi_mpp
		  WHERE ID='".$this->request->getGet('id')."' limit 1";

$qry2 =$this->db->query($sql2);
if ($qry2->getNumRows() > 0) {
  $judul = '<i class="fa fa-edit"></i> Edit';
  $collapse = '';
foreach ($qry2->getResultArray() as $rdata2);
  $IDT	= !empty($rdata2['ID']) ? $rdata2['ID'] : '';
  $TGL_INPUT	= !empty($rdata2['TGL_INPUT']) ? $rdata2['TGL_INPUT'] : '';
  $ASESMEN_MPP	= !empty($rdata2['ASESMEN_MPP']) ? $rdata2['ASESMEN_MPP'] : '';
  $IDENTIFIKASI_MASALAH	= !empty($rdata2['IDENTIFIKASI_MASALAH']) ? $rdata2['IDENTIFIKASI_MASALAH'] : '';
  $PERENCANAAN_MPP	= !empty($rdata2['PERENCANAAN_MPP']) ? $rdata2['PERENCANAAN_MPP'] : '';
  $NIP	= !empty($rdata2['CREATED_BY']) ? $rdata2['CREATED_BY'] : '';
}

}  else {
  $judul = '<i class="fa fa-plus"></i> Tambah Data';
  $collapse = 'collapsed-card';
  $TGL_INPUT =datenow();
  $IDT = $NIP = '';
  $ASESMEN_MPP = $IDENTIFIKASI_MASALAH = $PERENCANAAN_MPP ='';
 }
 ?>
<section id="adddata" class="content pt-4">
    <div class="card <?=$collapse?> card-outline card-secondary">
    <div class="card-header">
      <h3 class="card-title font-weight-bold"><a data-card-widget="collapse" style="cursor:pointer;"><?=$judul?></a></h3>
     
    </div>
    <div class="card-body">   
    <form method="post" name="form_cppt" id="form_cppt" action="<?=base_url('rawatinap/save_forma_mpp')?>"> 
      <?=hidden_('txtidxpasien',$idxpasien)?>
      <?=hidden_('txtidxdaftar',$idxdaftar)?>
      <?=hidden_('txtida',$ida)?>
      <?=hidden_('txtidt',$IDT)?>

<table class="table table-hover table-bordered" width="100%">
	<tr>
    <td width="15%">Tanggal Input</td>
    <td><?=text_date('txttgl',$TGL_INPUT,'20','required col-6','[yyyy-mm-dd hh:mm]')?></td>
  </tr>
  <tr>
    <td>Asesmen MPP</td>
    <td><?=textarea_('txtas_mpp',@$ASESMEN_MPP,'500','required','[Asesmen MPP]')?></td>
  </tr>
    <tr>
    <td>Identifikasi Masalah & Kesempatan</td>
    <td><?=textarea_('txtidentifikasi_masalah',@$IDENTIFIKASI_MASALAH,'500','required','[Identifikasi Masalah & Kesempatan]')?></td>
    </tr>
    <tr>
    <td>Perencanaan MPP</td>
    <td><?=textarea_('txtperencenaan_mpp',@$PERENCANAAN_MPP,'500','required','[Perencanaan MPP]')?></td>
    </tr>
</table>              

<div class="p-2">
  
  
  <?php $button=btn_submit_small();
		   
		      if ($NIP!='') {
			   if ($NIP==session()->get('idp')) {
			    echo $button;
			   } else {
				   echo '';
			   }
			  } else {
				echo $button;  
			  }
			 ?>
  
</div>	
</form>
    </div>
    </div>
</section>     

<p>&nbsp;</p>
<?php

$i =1;
$qt = $this->mranap->get_evaluasi_mpp($idxdaftar," and CATATAN IS NULL");
		  
if ($qt->getNumRows() > 0 ) {
?>
<h5> Data Evaluasi Awal MPP</h5>

<div align="right"><a href="<?=base_url()?>rawatinap/print_forma_mpp?ida=<?php echo $ida; ?>&print=ok" class="btn btn-sm btn-default" target="_blank"><i class="fa fa-print"></i> Print</a> </div><br>

<table class="table table-bordered table-striped" id="data" width="100%">
  <thead>
  <tr class="bg-teal">
     <th width="3%">No</th>
      <th width="5%">Tanggal</th>
     <th width="30%">Asesmen MPP</th>
      <th width="30%">Identifikasi Masalah & Kesempatan</th>
     <th width="22%">Perencanaan MPP</th>
    <th width="10%">Post By</th>
    </tr>
  </thead>

<tbody>
<?php foreach ($qt->getResultArray() as $rt) : ?>
<tr valign="top">
 
    <td><?=$i?></td>
    <td><?=$rt['TGL_INPUT']?></td>
    <td><?=$rt['ASESMEN_MPP']?></td>
    <td><?=$rt['IDENTIFIKASI_MASALAH']?></td>
    <td><?=$rt['PERENCANAAN_MPP']?></td>
    <td><?php echo $this->simrs->get_nama_karyawan($rt['CREATED_BY']);
	if (session()->get('idp')==$rt['CREATED_BY']) :
	   ?>
       <a href="<?=base_url()?>rawatinap/form_a_mpp?ida=<?php echo $ida; ?>&mod=edit_mpp&id=<?=$rt['ID']?>" title="Edit Data" class="btn btn-sm btn-info"><i class="fas fa-pen" ></i></a> 
        <a href="#" title="Hapus Data" class="btn btn-sm btn-danger" id="hapus_data" kode="<?=$rt['ID']?>"><i class="fa fa-times" ></i></a> 
    
       <? endif; ?>
	
	</td>
</tr>
<?php $i++; endforeach; ?>
</tbody>

</table>
<?php } ?>

            </div>
        </div> 
    </section>
 
    <?=$this->include('tpl/footer_popup')?>
<link href="<?=PLUGIN_URL?>jquery-ui/jquery-ui-timepicker-addon.min.css" rel="stylesheet" type="text/css">
<script src="<?=PLUGIN_URL?>jquery-ui/jquery-ui-timepicker-addon.min.js"></script> 

<script type="text/javascript">
$(document).ready(function(){
    <?=$add_js?>
$('#form_cppt').validate();
$("#txttgl").datetimepicker({
changeMonth: true,
changeYear: true,
yearRange: "-2:+0",
dateFormat: "yy-mm-dd",
timeFormat: "HH:mm"
});

  $('#data tbody').on('click', 'a#hapus_data', function () {  
	 if(confirm('Apakah Mau Menghapus Data Ini?')){
		var kode 	= $(this).attr('kode');
		$.post('<?=base_url()?>rawatinap/forma_mpp_hapus',{kode:kode},function(data){
		window.location="<?=base_url()?>rawatinap/form_a_mpp?ida=<?=$this->request->getGet('ida')?>";
		});
	 } 
	});

  <?php
if ($IDT=='') {
   echo '$(\'textarea\').val(\'\');';
}
?>
<?php
$message=session()->get('message');
if ($message!='') { ?>
  toastr.options.positionClass = 'toast-bottom-full-width'; 
  toastr.success('<?=$message?>');
<?php }
?> 
}) 
</script>
</body>
</html>