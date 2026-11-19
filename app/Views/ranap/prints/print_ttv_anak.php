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
if (strlen($this->request->getGet('ida'))>'9' OR ctype_digit($this->request->getGet('ida'))==FALSE) {
  return redirect()->to(base_url('rawatinap'));
  exit();

} else {

$ida=trim($this->request->getGet('ida'));
$qpx = $this->mranap->get_pasien_ranap($ida);
if (count($qpx->getResult()) > 0 ) {
  $rpx = $qpx->getResult('array');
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
 
 $this->db->query("update t_pemeriksaan_ttv set PRINT_COUNTER=PRINT_COUNTER+1,PRINT_BY='".session()->get('idp')."',PRINT_DATE='".datenow()."' where IDXDAFTAR='".$idxdaftar."'"); 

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
        
    </td>
 </tr>
  <tr>
    <td align="center">
           <span class="font14" align="center"><strong><u>DATA PEMERIKSAAN TTV ANAK (PEWS)<u></strong></span> 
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
				
<?php
$qh = $this->db->query("select a.*,b.NAMA nama_ruang from t_pemeriksaan_ttv a 
left join m_ruang b on a.IDRUANG=b.ID
where a.IDXDAFTAR='".$idxdaftar."' and a.STATUSID=1 AND a.RETRAKSI_DADA!='' ORDER BY a.TANGGAL DESC");
?>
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
				
				
 <table width="100%" border="1" cellpadding="2" cellspacing="0" class="font11">
  <tbody>
  <thead>
    <tr>
    <th width="3%">No</th>
    <th width="7%">Tgl Input</th>
    <th width="7%">Interpretasi Skor</th>
    <th>Ruang/Nott</th>
      <th>Pernafasan (/menit)</th>
	    <th>Retraksi Dada</th>
      <th>Saturasi Oksigen</th>
      <th>Alat Bantu O<sub>2</sub></th>
      <th>Suhu(°C)</th>
      <th>Tekanan Sistolik (mmHg)</th>
      <th>Denyut Jantung (/menit)</th>
	    <th>Kapilla Reffil</th>
      <th>Tingkat Kesadaran</th>
      <th>Total Score</th>
      <th>Pemeriksa</th>
    </tr>
    </thead>
    <?php
	$i =1;
	foreach ($qh->getResultArray() as $rh) :
	$int_score='';
	if($rh['TOTAL_SCORE']<='1') {
		 $int_score ='LOW (RENDAH) ';
		 $bgcolor='#77db7c';     
	 }
	else if($rh['TOTAL_SCORE'] > '1' && $rh['TOTAL_SCORE'] <= '4') {
		 $int_score ='LOW (RENDAH) ';
		 $bgcolor='#f6ff00';     
	 } else if($rh['TOTAL_SCORE'] >= '5' && $rh['TOTAL_SCORE'] <='6') {
		 $int_score ='MEDIUM (SEDANG) ';
		 $bgcolor='#ff9103';     
	        }
	else if($rh['TOTAL_SCORE'] >= '7') {
		 $int_score ='HIGH (TINGGI) ';
		 $bgcolor='#ff0000';     
	        }		
	?>
    <tr>
      <td><?=$i?></td>
      <td><?=$rh['TANGGAL']?></td>
       <td bgcolor="<?=$bgcolor?>"><?
	   echo '<strong>'.$int_score.'</strong>'; 
		   ?></td>
       <td><?=$rh['nama_ruang']?>/<?=$rh['NOTT']?></td>
      <td><?=$rh['RESP_RATE']?></td>
      <td><?php $array_item = array('Normal'=>'0','Ringan'=>'1','Sedang'=>'2','Parah'=>'3');
      foreach (  $array_item as $key => $val) :
        if ($rh['RETRAKSI_DADA']==$val):
        echo $key;
        endif;
        endforeach;
      ?></td>
      <td><?=$rh['SPO2']?></td>
      <td>
	  <?php  
	 $array_item = array('Tidak'=>'0','<=2 L'=>'1','>2 L'=>'2');
	 foreach (  $array_item as $key => $val) :
    if ($rh['INSPIRED_O2']==$val):
    echo $key;
    endif;
    endforeach;
	  
	  ?>
	  </td>
      <td><?=$rh['TEMPERATUR']?></td>
      <td><?=$rh['BLOOD_PRESSURE']?></td>
      <td><?=$rh['HEART_RATE']?></td>
      <td> <?php
	 $array_item = array('<=2 detik'=>'0','> 2 detik'=>'3');
		foreach (  $array_item as $key => $val) :
		if ($rh['KAPILLA_REFFIL']==$val):
		echo $key;
		endif;
		endforeach;
		?></td>
      <td>
	  <?php
	    $array_item = array('Alert/sadar penuh'=>0,'V (respon terhadap verbal)'=>1, 'P/U (respon terhadap pain (nyeri), unrespon (tidak respon))'=>3);
		foreach (  $array_item as $key => $val) :
		if ($rh['KESADARAN']==$val):
		echo $key;
		endif;
		endforeach;
		?>
	</td>
      <td><?=$rh['TOTAL_SCORE']?></td>
    
       <td><?=$this->simrs->dsp_ttd_small($rh['CREATED_BY'])?><?=$this->simrs->get_nama_karyawan($rh['CREATED_BY'])?>
      
       </td>
    </tr>
   <?php $i++; endforeach; ?>
  </tbody>
</table><br>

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