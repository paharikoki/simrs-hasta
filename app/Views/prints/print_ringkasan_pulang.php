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
  $kdpoly = $idkamar  = $rpx[0]['KDPOLY'];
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
 
 $this->db->query("update t_resumemedis_ranap set PRINT_COUNTER=PRINT_COUNTER+1,PRINT_BY='".session()->get('idp')."',PRINT_DATE='".datenow()."' where IDXDAFTAR='".$idxdaftar."'"); 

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
       RM-19 &nbsp; &nbsp; &nbsp;
    </td>
 </tr>
  <tr>
    <td align="center">
           <span class="font14" align="center"><strong><u>RINGKASAN PULANG</u> <br> <i>RESUME MEDIS</i></strong></span> 
    </td>
  </tr>
</table>   
<p>&nbsp;</p> 
<?php
 $diag_sql = "SELECT *
 FROM t_resumemedis_ranap 
 WHERE IDXDAFTAR='".$idxdaftar."' and IDXPASIEN='".$idxpasien."' and STATUSID=1 order by ID DESC limit 1";
$diag_qry =$this->db->query($diag_sql);
foreach ($diag_qry->getResultArray() as $dvd);
$cekrow =$diag_qry->getNumRows();
$ID_RESUME = !empty($dvd['ID']) ? $dvd['ID'] : '';
$TGL_KRS = (!empty($dvd['TGL_KRS']) && $dvd['TGL_KRS']!='0000-00-00 00:00:00')? $dvd['TGL_KRS'] : '';
$INDIKASI_DIRAWAT= !empty($dvd['INDIKASI_DIRAWAT']) ? $dvd['INDIKASI_DIRAWAT'] : '';	
$IS_PERSALINAN= !empty($dvd['IS_PERSALINAN']) ? $dvd['IS_PERSALINAN'] : '';	
$PEMERIKSAAN_FISIK= !empty($dvd['PEMERIKSAAN_FISIK']) ? $dvd['PEMERIKSAAN_FISIK'] : '';	
$KDPOLY= !empty($dvd['KDPOLY']) ? $dvd['KDPOLY'] : '';
$TGL_KONTROL= (!empty($dvd['TGL_KONTROL']) && $dvd['TGL_KONTROL']!='0000-00-00') ? $dvd['TGL_KONTROL'] : '';	
$KDDOKTER_PJ= (!empty($dvd['KDDOKTER_PJ']) && $dvd['KDDOKTER_PJ']!='') ? $dvd['KDDOKTER_PJ'] : session()->get('idp');	
$KDDOKTER_RUANGAN= (!empty($dvd['KDDOKTER_RUANGAN']) && $dvd['KDDOKTER_RUANGAN']!='') ? $dvd['KDDOKTER_RUANGAN'] : '';	
$KDDOKTER_RUANGAN1= (!empty($dvd['KDDOKTER_RUANGAN1']) && $dvd['KDDOKTER_RUANGAN1']!='') ? $dvd['KDDOKTER_RUANGAN1'] : '';	
$JENIS_KASUS= !empty($dvd['JENIS_KASUS']) ? $dvd['JENIS_KASUS'] : '';	
$IDRESEP	= !empty($dvd['IDRESEP']) ? $dvd['IDRESEP'] : '';
$IDRESEP_RACIKAN	= !empty($dvd['IDRESEP_RACIKAN']) ? $dvd['IDRESEP_RACIKAN'] : '';
$icd_code1= !empty($dvd['ICD_CODE1']) ? $dvd['ICD_CODE1'] : '';	
$diagnosa_medis1 = !empty($dvd['DIAGNOSA_MEDIS']) ? $dvd['DIAGNOSA_MEDIS'] : '';
for ($a=2;$a<=10;$a++) {
 ${"icd_code".$a}= !empty($dvd['ICD_CODE'.$a.'']) ? $dvd['ICD_CODE'.$a.''] : '';
 ${"diagnosa_medis".$a}= !empty($dvd['DIAGNOSA_MEDIS'.$a.'']) ? $dvd['DIAGNOSA_MEDIS'.$a.''] : '';
}


$icdcm_code1 = !empty($dvd['ICD_91']) ? $dvd['ICD_91'] : '';
$nama_icd91 = !empty($dvd['NAMA_ICD9']) ? $dvd['NAMA_ICD9'] : '';
for ($j=2;$j<=10;$j++) :
${"icdcm_code".$j} = !empty($dvd['ICD_9'.$j.'']) ? $dvd['ICD_9'.$j.''] : '';
${"nama_icd9".$j} = !empty($dvd['NAMA_ICD9'.$j.'']) ? $dvd['NAMA_ICD9'.$j.''] : '';
endfor;

$KESADARAN_UMUM= !empty($dvd['KESADARAN_UMUM']) ? $dvd['KESADARAN_UMUM'] : '';	
$SKOR_NYERI= !empty($dvd['SKOR_NYERI']) ? $dvd['SKOR_NYERI'] : '';	
$TENSI= !empty($dvd['TENSI']) ? $dvd['TENSI'] : '';	
$TENSI_DIASTOLE= !empty($dvd['TENSI_DIASTOLE']) ? $dvd['TENSI_DIASTOLE'] : '';	
$NADI= !empty($dvd['NADI']) ? $dvd['NADI'] : '';	
$NADI_NOTE= !empty($dvd['NADI_NOTE']) ? $dvd['NADI_NOTE'] : '';	
$PERNAFASAN	= !empty($dvd['PERNAFASAN']) ? $dvd['PERNAFASAN'] : '';
$SUHU= !empty($dvd['SUHU']) ? $dvd['SUHU'] : '';	
$PENUNJANG_LAIN= !empty($dvd['PENUNJANG_LAIN']) ? $dvd['PENUNJANG_LAIN'] : '';	

$INSTRUKSI_TINDAK_LANJUT = !empty($dvd['INSTRUKSI_TINDAK_LANJUT']) ? $dvd['INSTRUKSI_TINDAK_LANJUT'] : '';
$CATATAN = !empty($dvd['CATATAN']) ? $dvd['CATATAN'] : '';
$OBAT_PULANG = !empty($dvd['OBAT_PULANG']) ? $dvd['OBAT_PULANG'] : '';
$ANJURAN_PULANG	= !empty($dvd['ANJURAN_PULANG']) ? $dvd['ANJURAN_PULANG'] : '';
$TGL_KONTROL= (!empty($dvd['TGL_KONTROL']) && $dvd['TGL_KONTROL']!='0000-00-00') ? $dvd['TGL_KONTROL'] : '';	
$KDPOLY	= !empty($dvd['KDPOLY']) ? $dvd['KDPOLY'] : '';
$TGL_KONTROL_2= (!empty($dvd['TGL_KONTROL_2']) && $dvd['TGL_KONTROL_2']!='0000-00-00') ? $dvd['TGL_KONTROL_2'] : '';	
$KDPOLY_2	= !empty($dvd['KDPOLY_2']) ? $dvd['KDPOLY_2'] : '';

$CARA_KELUAR	= !empty($dvd['CARA_KELUAR']) ? $dvd['CARA_KELUAR'] : '';
$NAMA_RS	= !empty($dvd['NAMA_RS']) ? $dvd['NAMA_RS'] : '';
$JAM_MULAI	= !empty($dvd['JAM_MULAI']) ? $dvd['JAM_MULAI'] : '';
$JAM_SELESAI= !empty($dvd['JAM_SELESAI']) ? $dvd['JAM_SELESAI'] : '';	
?>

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
				
<br>
<table width="100%" border="0" cellpadding="2" cellspacing="0" class="font11">
  <tbody>
    <tr>
      <td width="15%">Ruang / NO TT </td>
      <td width="35%"> <?=$namakamar?> / <?=$nott?></td>
			 <td width="15%"></td>
      <td></td>
    </tr>
  </tbody>
</table>
<table width="100%" cellpadding="2" cellspacing="0" border="1">
  <tbody>
    <tr>
      <td width="15%">Tgl. MRS</td>
      <td width="35%"> <?=dateformatindo($tgl_masukrs_awal)?> </td>
      <td width="15%">Tgl. KRS </td>
      <td> <?php echo dateformatindo($TGL_KRS); ?> </td>
    </tr>
  </tbody>
</table>
<table width="100%" cellpadding="2" cellspacing="0" border="1">
  <tbody>
    <tr valign="top">
      <td width="15%">Indikasi Dirawat</td>
      <td> <?php echo $INDIKASI_DIRAWAT; ?></td>
     
    </tr>
  </tbody>
</table>
<?php if ($IS_PERSALINAN=='1') : include (APPPATH."Views/ranap/prints/inc.print_form_resume_obsgyn.php"); endif; ?>
<?php include (APPPATH."Views/rajal/prints/inc.print_diagnosa_new.php"); ?>
<table width="100%" cellpadding="2" cellspacing="2" border="1">
  <tbody>
    <tr>
      <td width="15%">Temuan Fisik dan Temuan Lain</td>
      <td> <?php echo $PEMERIKSAAN_FISIK; ?></td>
     
    </tr>
		  <tr>
      <td width="15%">Pemeriksaan Penunjang & Tindakan Diagnostik</td>
      <td> <?php echo $PENUNJANG_LAIN; ?></td>
     
    </tr>
  </tbody>
</table>
<table width="100%" cellpadding="2" cellspacing="0" border="1">
                <tbody>
                  <tr>
                
                    <td width="50%"><strong><u>PROSEDUR/TINDAKAN (SESUAI ICD-9-CM)</u></strong> &nbsp; </td>
                  </tr>
                  <tr>
                    <td><?php 
        for ($l=1;$l<=10;$l++) {
         ${"icdcm_name".$l} ='';
        if ( ${"nama_icd9".$l}!='' OR ${"icdcm_code".$l}!='') :
          $qicdcm_1 = $this->mapp->get_icd9_1(${"icdcm_code".$l});
       
         foreach ($qicdcm_1->getResultArray() as $ricdcm_1);
           if ($qicdcm_1->getNumRows() > 0 ) {
           ${"icdcm_name".$l}= ${"icdcm_code".$l}.' - '.$ricdcm_1['DESKRIPSI_PANJANG'];
           } 
          ?>  
    <table  cellpadding="2" cellspacing="0" width="100%">
			<tr>
				<td width="5%"><?=$l?>.</td>
			  <td width="30%"><?=${"nama_icd9".$l}?></td>
        <td><?=@${"icdcm_name".$l}?></td>
				
			</tr>
		</table>
     <?php  endif; } ?></td>
                  </tr>
                </tbody>
              </table>
<table width="100%" class="font11" border="1" cellpadding="2" cellspacing="0">
   <tbody>
     <tr>
       <td width="15%">Terapi Pengobatan</td>
       <td>
       <table width="100%"  border="1" cellpadding="2" cellspacing="0" class="font11">
        <tr> 
          <td width="50%">Obat selama dirawat</td>
          <td>Obat yang dibawa pulang</td>
          </tr>   
          <tr valign="top"> 
          <td> <table width="100%"  border="1" cellpadding="2" cellspacing="0" class="font11">
                <tr>
                  <td>Nama Obat</td>
                </tr>  
                <tr>
                <td>  
                   <?php
                $qgobat = $this->mrajal->terapi_obat($idxpasien, $idxdaftar);
                $obat[] = '';
                foreach ($qgobat->getResultArray() as $rg) :
                  $obat[] = $rg['NAMA_OBAT'];
                //echo $rg['NAMA_OBAT'].', ';
             
                endforeach;
                //echo implode(', ', $obat).'<br>';
                echo ltrim(implode(', ', $obat), ', ') . '<br>';
                ?>
                </td>
                </tr>
                   <?php
                $qgobat1 = $this->mrajal->terapi_obat_racikan($idxpasien, $idxdaftar);
                foreach ($qgobat1->getResultArray() as $rg1) :
                ?>
                <tr>
                <td><?=str_replace('#',' + ',$rg1['NAMA_OBAT'])?></td>
                </tr>
                <?php
                endforeach;
                ?>
               
    </table>   </td>
          <td> <?php
       if ($IDRESEP!='') {
 echo '<p> Obat Non Racikan </p>';
  //   $qgobat = $this->db->query("select a.CREATED_DATE,a.KHASH,a.CREATED_BY from t_terapi_obat a
  //   where a.IDXPASIEN='".$idxpasien."' and a.IDXDAFTAR='".$idxdaftar."'  group by a.KHASH,a.CREATED_DATE,a.CREATED_BY 
  //   order by a.CREATED_DATE DESC");
	$g = 1;
	// foreach ($qgobat->getResultArray() as $rg) :
	// echo  'R/ Tgl '.$rg['CREATED_DATE'].' oleh '.$this->simrs->get_nama_karyawan($rg['CREATED_BY']).'<br>';
	  $qlist = $this->db->query("select * from t_terapi_obat where ID IN ($IDRESEP) order by CREATED_DATE DESC");
	 foreach ($qlist->getResultArray() as $rl) {
	echo '- '.$rl['NAMA_OBAT'].' NO. '.number2roman($rl['JUMLAH']).' 
  &nbsp; S. '.$rl['SIGNA'].' '.$rl['RUTE'].' '.$rl['WAKTU'].'<br>';
	 }
	echo '<br>';
	$g++;
	//endforeach;
}
?>	
<?php
if ($IDRESEP_RACIKAN!='') {
  echo '<p> Obat Racikan </p>';
  //  $qgobat = $this->db->query("select a.CREATED_DATE,a.KHASH,a.CREATED_BY from t_terapi_obat_racikan a
  //   where a.IDXPASIEN='".$idxpasien."' and a.IDXDAFTAR='".$idxdaftar."' group by a.KHASH,a.CREATED_DATE,a.CREATED_BY 
  //   order by a.CREATED_DATE DESC");
	$g = 1;
	// foreach ($qgobat->getResultArray() as $rg) :
	// echo  'R/ Tgl '.$rg['CREATED_DATE'].' oleh '.$this->simrs->get_nama_karyawan($rg['CREATED_BY']).'<br>';
	  $qlist = $this->db->query("select * from t_terapi_obat_racikan where ID IN ($IDRESEP_RACIKAN) order by CREATED_DATE DESC");
	 foreach ($qlist->getResultArray() as $rl) {
		  
	echo '- '.$rl['NAMA_OBAT'].' NO. '.number2roman($rl['JUMLAH']).' 
  &nbsp; S. '.$rl['SIGNA'].' '.$rl['RUTE'].' '.$rl['WAKTU'].'<br>';
	 }
     echo '<br>';
	$g++;
	//endforeach; 
}  
?>	<br><br>
<?php
if ($OBAT_PULANG!='') {
  echo $OBAT_PULANG;
}
?>
</td>
          </tr>   
       </table>
        </td>
     </tr>
</table> 
     <table width="100%"  border="1" cellpadding="2" cellspacing="0">    
     <tr>
       <td width="15%">Instruksi Tindak Lanjut </td>
       <td>
       <?php echo $INSTRUKSI_TINDAK_LANJUT; ?> 
      </td>
     </tr>
   </tbody>
 </table>
 <table width="100%"  border="1" cellpadding="2" cellspacing="0">
   <tbody>
     <tr>
       <td width="15%">Tanggal Kontrol </td>
       <td width="85%"> 
       <?php if ($TGL_KONTROL!='') : echo dateformatindo($TGL_KONTROL,71); endif; ?> 
    </td>
     </tr>
     <tr>
       <td width="15%">Di Klinik</td>
       <td width="35%"><?php 
       if ($KDPOLY!='') :
       $qk = $this->mapp->qpoly($KDPOLY);
       foreach ($qk->getResultArray() as $rk); 
       echo $rk['NAMA'];
       endif;
       ?></td>
     </tr>
   </tbody>
</table>
 <table width="100%"  border="1" cellpadding="2" cellspacing="0">
   <tbody>
     <tr>
       <td width="15%">Cara keluar rumah sakit</td>
       <td><?php
     if ($CARA_KELUAR!='') :
  	$q = $this->mranap->qstatuskeluarranap($CARA_KELUAR);
  	foreach ($q->getResultArray() as $row); 
  		echo $row['NAMASTATUS'];
    endif; 
    if ($NAMA_RS!='') :
    ?>

    <div id="nama_rs"><br>Nama RS : <?=$NAMA_RS?></div>
    <?php endif; ?>
    </td>
     </tr>
     <tr>
       <td width="15%">Kondisi Waktu Keluar ( Status Present )</td>
       <td width="35%">
        <table width="100%"  border="1" cellpadding="2" cellspacing="0">
          <tr>
            <td width="15%">Kesadaran Umum</td>
            <td width="35%"><?php
          echo $KESADARAN_UMUM;
          ?></td>
            <td width="15%">Skala Nyeri</td>
            <td width="35%"><?php
     echo $SKOR_NYERI;
   
    ?></td>
          </tr>
          <tr>
            <td width="15%">Tensi</td>
            <td width="35%"><?php
			
      echo 'Sistole : '.$TENSI.' mmHg <br>';
      echo 'Diastole : '.$TENSI_DIASTOLE.' mmHg <br>';	
      ?></td>
            <td width="15%">Nadi</td>
            <td width="35%"><?php
            echo $NADI.'  x/menit';
					 echo ' ('; 
					 echo $NADI_NOTE=='1'?'Reguler':'Ireguler'; 
					 echo ')';
          ?></td>
          </tr>
          <tr>
            <td width="15%">Suhu</td>
            <td width="35%"><?php
          echo $SUHU;
          ?>   <sup>&deg;</sup>C</td>
            <td width="15%">Rr</td>
            <td width="35%"><?php
          echo $PERNAFASAN;
          ?> x/menit</td>
          </tr>
        </table>  
       </td>
     </tr>
		   <tr>
       <td width="15%">Catatan / Lain-lain</td>
       <td width="35%"> <?php echo $CATATAN?> </td>
     </tr>
   </tbody>
 </table>				
 <table width="100%" border="1" cellpadding="2" cellspacing="0" class="font11">
    <tr valign="top">
      <td width="50%">Dokter Penanggung Jawab Pasien : <br>
      <?=$this->simrs->get_nama_karyawan(@$KDDOKTER_PJ)?></td>
      <td width="50%">Dokter Rawat Bersama : <br>
        <?php
        if (@$KDDOKTER_RUANGAN!='') {
          echo '1. '.$this->simrs->get_nama_karyawan(@$KDDOKTER_RUANGAN).'<br>';
        }
        if (@$KDDOKTER_RUANGAN1!='') {
          echo '2. '.$this->simrs->get_nama_karyawan(@$KDDOKTER_RUANGAN1).'<br>';
        } 
        ?>
     </td>
    </tr>
</table>		

<br><br>
<table width="100%" border="0" cellpadding="2" cellspacing="0" class="font11">
    <tr>
        <td align="center">
        ID PASIEN <br><img alt="<?=$idxpasien?>" src="<?=base_url()?>cetak/cetak_barcode?codetype=Code39&size=50&text=<?=$idxpasien?>" width="150"/>
        </td>
        <td width="30%" align="center">
         Kepanjen, <?=dateformatindo($TGL_KRS,71)?><br>
         Dokter PJ,<br>
         <?php
            if ($KDDOKTER_PJ!='') :
				    echo '<p>'.$this->simrs->dsp_ttd_large($KDDOKTER_PJ).'</p>';			 
           echo '('.$this->simrs->get_nama_karyawan($KDDOKTER_PJ).')<br>';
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