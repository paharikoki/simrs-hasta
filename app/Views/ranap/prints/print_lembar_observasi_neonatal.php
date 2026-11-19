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
$this->db = db_connect();
?>
<html>
<link rel="stylesheet" type="text/css" href="<?=STATIC_PATH?>css/print.css">
<style>

.page-header, .page-header-space {
  height: 170px;
}

.page-footer, .page-footer-space {
  height: 20px;

}

.page-footer {
  position: fixed;
  bottom: 0;
  width: 100%;
  border-top: 1px solid black; 
  
}

.page-header {
  position: fixed;
  top: 0mm;
  width: 100%;
   
}

.page {
  page-break-after: always;
}

@page {
    margin-top:7px;
    margin-left: 5px;
	margin-right: 7px;
}

@media print {
   thead {display: table-header-group;} 
   tfoot {display: table-footer-group;}
   
   button {display: none;}
   
   body {margin: 0;}
   
   
}
</style>
<?php 
if (strlen($this->request->getGet('idx'))>'9' OR ctype_digit($this->request->getGet('idx'))==FALSE) {
    return redirect()->to(base_url('rawatinap'));
    exit();
} 
else if (ctype_digit($this->request->getGet('idp'))==FALSE) {
        return redirect()->to(base_url('rawatinap'));
        exit();
} else {

    $idx=trim($this->request->getGet('idx'));
	  $idp=trim($this->request->getGet('idp'));
	  $qpx = $this->mranap->get_pasien_ranap_1($idx,$idp);
    if ($qpx->getNumRows() > 0 ) {
      $rpx = $qpx->getResultArray();
     $namapx = $rpx[0]['NAMA'];
		  $ida = $rpx[0]['ID_ADMISSION'];
		  $idxdaftar = $idx =  $rpx[0]['IDXDAFTAR'];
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
if ($this->request->getGet('print') && $this->request->getGet('print')=='ok') {
 
 $this->db->query("update t_lembar_observasi set PRINT_COUNTER=PRINT_COUNTER+1,PRINT_BY='".session()->get('idp')."',PRINT_DATE='".datenow()."' where IDXDAFTAR='".trim($this->request->getGet('idx'))."'"); 

?> 
<script type="text/javascript">
var lama = 1000000;
t = null;
function Tutup(){
window.print();
t = setTimeout("self.close()",lama);
}

</script>
<body OnLoad="Tutup()">
<?php
} else {
echo '<body>';
}
?>
<div class="page-header">

<?php
$data=array(); 
//echo strlen($this->request->getGet('idx'));
 $qry2 = $this->mrajal->qlembar_observasi($id=0,$idxpasien,$idxdaftar);


$total_row = $qry2->getNumRows();
foreach ($qry2->getResultArray() as $rdata2);
$IDT	= !empty($rdata2['ID']) ? $rdata2['ID'] : '';
$TANGGAL	= !empty($rdata2['TANGGAL']) ? $rdata2['TANGGAL'] : datenow();
$_arrvar_obs = ['TENSI','NADI',
'RR',
'SUHU',
'SPO2',
'GCS',
'CAIRAN',
'DARAH',
'NGT',
'URINE',
'MUNTAH',
'FESES',
'IWL',
'KEADAAN_UMUM',
'DEXTRA_SINISTRA','TINDAKAN','KETERANGAN','PLANNING','PETUGAS_MEDIS','CREATED_BY'];		
foreach ( $_arrvar_obs as $val) :  
				${$val} = (!empty($rdata2[''.$val.'']) OR @$rdata2[''.$val.'']!='')?@$rdata2[''.$val.'']:'';
endforeach;	

 
           include APPPATH.'Views/inc.header_label.php'; ?>
 <table width="100%" border="0" cellpadding="2" cellspacing="0" class="font11">
 <tr> 
    <td align="right">
         RM-7N &nbsp; &nbsp;
    </td>
 </tr>
  <tr>
    <td align="center">
           <span class="font14" align="center"><strong><u>LEMBAR OVSERVASI NEONATAL<u></strong></span> 
    </td>
  </tr>
</table>   
<p>&nbsp;</p>  
  
</div>
	<table width="100%">
<thead>
		<tr>
			<td>
				<!--place holder for the fixed-position header-->
				<div class="page-header-space"></div>
			</td>
		</tr>
	</thead>

	<tbody>
		<tr>
			<td>  
			<div class="page">  
				
<table width="100%" border="0">
  <tbody>
    <tr>
      <td width="10%">Ruang</td>
      <td width="40%">: <?=$namakamar?> / <?=$nott?></td>
			<td width="10%">Tgl MRS Awal</td>
      <td>: <?=dateformatindo($tgl_masukrs_awal,92)?></td>
      <td width="10%">Cara Bayar</td>
      <td>: <?=$carabayar?></td>
    </tr>
  </tbody>
</table>
	 <table width="100%" border="1" cellpadding="2" cellspacing="0" class="font11">
  <thead>
  <tr valign="middle" class="bold">
       <td width="10%" rowspan="2">Tanggal dan Jam</td>
      <td colspan="5" align="center">Vital Sign</td>
			<td width="10%" rowspan="2" align="center">K/U Bayi</td>
			<td width="5%" rowspan="2" align="center">D/S</td>
			<td width="10%" rowspan="2" align="center">Tindakan</td>
			<td colspan="3" align="center">InTake</td>
			<td colspan="4" align="center">Output</td>
			<td width="10%" rowspan="2" align="center">Keterangan</td>
			<td width="10%" rowspan="2" align="center">Planning</td>
      <td width="10%" rowspan="2" align="center">Petugas</td>
     
     
    </tr>
		<tr valign="top" class="bold">
      <td width="5%">Tensi</td>
			 <td width="5%">Nadi</td>
			 <td width="5%">RR</td>
				 <td width="5%">Suhu</td>
				 <td width="5%">SPO2</td>
				 				

				 <td width="5%">Cairan</td>
				 <td width="5%">Darah</td>
				 <td width="5%">NGT/dll</td>
		
				 <td width="5%">Urine</td>
				 <td width="5%">Muntah</td>
				 <td width="5%">Fases</td>
				 <td width="5%">IWL</td>
			</tr>
	</thead>	
	 <tbody>
		 <?php
	 
		 foreach ($qry2->getResultArray() as $rlist) :
		 ?>
    <tr valign="top">
       <td><?php echo $rlist['TANGGAL'];
				
				 ?></td>
    
			<td><?=$rlist['TENSI']?></td>
			<td><?=$rlist['NADI']?></td>
			<td><?=$rlist['RR']?></td>
			<td><?=$rlist['SUHU']?></td>
			<td><?=$rlist['SPO2']?></td>
			<td><?=$rlist['KEADAAN_UMUM']?></td>
			<td><?=$rlist['DEXTRA_SINISTRA']?></td>
			<td><?=$rlist['TINDAKAN']?></td>
			<td><?=$rlist['CAIRAN']?></td>  
			<td><?=$rlist['DARAH']?></td>
			<td><?=$rlist['NGT']?></td>
			<td><?=$rlist['URINE']?></td>
			<td><?=$rlist['MUNTAH']?></td>
			<td><?=$rlist['FESES']?></td>
			<td><?=$rlist['IWL']?></td>
		  <td><?=$rlist['KETERANGAN']?></td>	
			<td><?=$rlist['PLANNING']?></td>
      <td align="center"><?php	echo '<p>'.$this->simrs->dsp_ttd_large($rlist['PETUGAS_MEDIS']).'</p>';			 
            echo '('.$this->simrs->get_nama_karyawan($rlist['PETUGAS_MEDIS']).')'; ?></td>
     
    </tr>
		 <?php endforeach; ?>
  </tbody>
</table> 
 
<table width="100%" border="0" cellpadding="2" cellspacing="0" class="font11">
    <tr>
        <td align="center">
        ID PASIEN <br><img alt="<?=$idxpasien?>" src="<?=base_url()?>cetak/cetak_barcode?codetype=Code39&size=50&text=<?=$idxpasien?>" width="150"/>
        </td>
        <td width="30%" align="center">
         Kepanjen, <?=date('d-m-Y')?><br>
         Petugas Observasi,<br>
         <?php
            if ($CREATED_BY!='') :
				    echo '<p>'.$this->simrs->dsp_ttd_large($CREATED_BY).'</p>';			 
             echo '('.$this->simrs->get_nama_karyawan($CREATED_BY).')';
            endif; 
			?>
        </td>
    </tr>
</table><br>
				<div class="font9"><em>dicetak oleh:<?=session()->get('nama')?> tgl. <?=datenow()?> </em></div>
</div>
	 </td>
	</tr>
</tbody>



</table>				

</body>
	</html>	