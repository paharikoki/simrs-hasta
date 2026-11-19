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
 
 $this->db->query("update t_cppt_ranap set PRINT_COUNTER=PRINT_COUNTER+1,PRINT_BY='".session()->get('idp')."',PRINT_DATE='".datenow()."' where IDXDAFTAR='".trim($this->request->getGet('idx'))."'"); 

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


        
<?php include APPPATH.'Views/inc.header_label.php'; ?>
 <table width="100%" border="0" cellpadding="2" cellspacing="0" class="font11">
 <tr> 
    <td align="right">
    RM-6 &nbsp; &nbsp; 
    </td>
 </tr>
  <tr>
    <td align="center">
           <span class="font14" align="center"><strong><u>CATATAN PERKEMBANGAN PASIEN TERINTEGRASI<u></strong></span> 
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
				

<table width="100%" border="0" cellpadding="2" cellspacing="0" class="font11">
  <tbody>
    <tr>
      <td width="15%">Ruang / NO TT </td>
      <td width="35%"><?=$namakamar?> / <?=$nott?></td>
			 <td width="15%">Tgl MRS</td>
      <td><?=dateformatindo($tgl_masukrs_awal)?></td>
    </tr>
  </tbody>
</table>
				
				
<?php
 $i=1;
  $qt = $this->db->query("SELECT *
		  FROM t_cppt_ranap
		  WHERE IDXDAFTAR='".$idxdaftar."' and IDXPASIEN='".$idxpasien."' and STATUSID='1' order by CREATED_DATE DESC,ID DESC");
		  ?>
  <table width="100%" border="1" cellspacing="0" cellpadding="2" class="font11">
<thead>
    <tr>
      <th width="5%">TANGGAL</th>
      <th width="5%">PROFESIONAL PEMBERI ASUHAN (PPA)</th>
     <th width="50%">HASIL ASESMEN DAN PEMBERIAN PELAYANAN</th>
     <th width="20%">INSTRUKSI PPA
(TERMASUK PASCA BEDAH)</th>
       <th width="20%">REVIEW DAN VERIFIKASI DPJP</th>  
    </tr>
    </thead>
      <tbody>
    <? foreach ($qt->getResultArray() as $rt) : ?>
    <tr valign="top" bgcolor="<? if (trim($rt['CATATAN_DPJP_DATE'])!='') { echo '#eaeaea'; }?>">
    
      <td><?=$rt['CREATED_DATE']?></td>
        <td><?=$this->mapp->getprofesi($rt['PROFESI'])?></td>
     <td>
   <?php 
	  if (trim($rt['CATATAN_DPJP'])!='') {
		 echo '<strong>CATATAN / NOTASI DPJP :</strong><br>'. $rt['CATATAN_DPJP'].'<br>';   
		 
		echo  '<div align="right">	'.$this->simrs->dsp_ttd_small($rt['CATATAN_DPJP_ID']).'<br> '.$this->simrs->get_nama_karyawan($rt['CATATAN_DPJP_ID']).'
		</div>';
	  
    
	  } else {
      if (trim($rt['PROFESI'])=='9') {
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
     <div align="right">	<?php echo $this->simrs->dsp_ttd_small($rt['CREATED_BY']).'<br>';
     echo $this->simrs->get_nama_karyawan($rt['CREATED_BY']);
		?></div>
       <?php } ?> 
     </td>
   
      <td>   <? echo $rt['INSTRUKSI']; ?>
	 </td> 
        <td>
           <?php
	  
		if ($rt['VERIFIKASI']=='1') {
        echo 'Telah dibaca dan diperiksa kebenarannya oleh <br>';
		echo $this->simrs->dsp_ttd_small($rt['VERIFIKASI_ID']).'<br>';
    echo '('.$this->simrs->get_nama_karyawan($rt['VERIFIKASI_ID']).')<br>';
		echo dateformatindo($rt['VERIFIKASI_DATE']); 
		
		} else { 
		
		echo 'Belum Diverifikasi'; 
		
		} 
		
		
		?>
        </td>
    </tr>
      <? $i++; endforeach; ?>
  </tbody>

</table>

<br><br>
<table width="100%" border="0" cellpadding="2" cellspacing="0" class="font11">
    <tr>
        <td align="center">
        ID PASIEN <br><img alt="<?=$idxpasien?>" src="<?=base_url()?>cetak/cetak_barcode?codetype=Code39&size=50&text=<?=$idxpasien?>" width="150"/>
        </td>
        <td width="30%" align="center">
         Kepanjen, <?=date('d-m-Y')?><br>
       
       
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