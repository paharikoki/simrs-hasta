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
if (strlen($this->input->get('idx'))>'9' OR ctype_digit($this->input->get('idx'))==FALSE) {
    redirect(base_url('rawatinap'), 'refresh');
    exit();
} 
else if (ctype_digit($this->input->get('idp'))==FALSE) {
        redirect(base_url('rawatinap'), 'refresh');
        exit();
} else {

    $idx=trim($this->input->get('idx'));
    $idp=trim($this->input->get('idp'));
    $qpx = $this->mranap->get_pasien_bykunjungan_ranap($idx,$idp);
    if ($qpx->getNumRows() > 0 ) {
      $rpx = $qpx->getResultArray();
        $namapx = $rpx[0]['nama_lengkap'];
        $idxdaftar = $rpx[0]['id_mrs'];
        $idxpasien =  $rpx[0]['id_mr'];
        $nomr= $rpx[0]['no_mr'];
        $cara_masuk= $rpx[0]['cara_masuk'];
        $perujuk = $rpx[0]['perujuk'];
        $nama_perujuk = $rpx[0]['nama_perujuk'];
		$umur_th = $rpx[0]['umur_thn'];
			  $idkamar = $rpx[0]['id_kamar'];
        $namakamar = $rpx[0]['nama_kamar'];
			 	$kelas= $rpx[0]['kelas'];
				$idunit = $rpx[0]['id_unit'];
        $namaunit = $rpx[0]['nama_unit'];
        
    } else {
        redirect(base_url('rawatinap'), 'refresh');
        exit();
    }
} 
if ($this->input->get('print',true) && $this->input->get('print')=='ok') {
 
 $this->db->query("update rme.t_resumemedis_ranap set \"PRINT_COUNTER\"=\"PRINT_COUNTER\"+1,\"PRINT_BY\"='".session()->get('idp')."',\"PRINT_DATE\"='".date('Y-m-d H:i:s')."' where \"IDXDAFTAR\"='".trim($this->input->get('idx'))."'"); 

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
       RM-19 
    </td>
 </tr>
  <tr>
    <td align="center">
           <span class="font14" align="center"><strong><u>RINGKASAN PULANG<u></strong></span> 
    </td>
  </tr>
</table>   
<p>&nbsp;</p> 
<?php
 $diag_sql = "SELECT *
 FROM rme.t_resumemedis_ranap 
 WHERE \"IDXDAFTAR\"='".$idxdaftar."' and \"IDXPASIEN\"='".$idxpasien."' and \"STATUSID\"=1 order by \"ID\" DESC limit 1";
$diag_qry =$this->db->query($diag_sql);
foreach ($diag_qry->getResultArray() as $dvd);
$cekrow =$diag_qry->getNumRows();
$ID_RESUME = !empty($dvd['ID']) ? $dvd['ID'] : '';
$TGL_KRS = (!empty($dvd['TGL_KRS']) && $dvd['TGL_KRS']!='0000-00-00 00:00:00')? $dvd['TGL_KRS'] : '';
$INDIKASI_DIRAWAT= !empty($dvd['INDIKASI_DIRAWAT']) ? $dvd['INDIKASI_DIRAWAT'] : '';	
$PEMERIKSAAN_FISIK= !empty($dvd['PEMERIKSAAN_FISIK']) ? $dvd['PEMERIKSAAN_FISIK'] : '';	
$KDPOLY= !empty($dvd['KDPOLY']) ? $dvd['KDPOLY'] : '';
$TGL_KONTROL= (!empty($dvd['TGL_KONTROL']) && $dvd['TGL_KONTROL']!='0000-00-00') ? $dvd['TGL_KONTROL'] : '';	
$KDDOKTER_PJ= !empty($dvd['KDDOKTER_PJ']) ? $dvd['KDDOKTER_PJ'] : '';	

$JENIS_KASUS= !empty($dvd['JENIS_KASUS']) ? $dvd['JENIS_KASUS'] : '';	
$IDRESEP	= !empty($dvd['IDRESEP']) ? $dvd['IDRESEP'] : '';
$IDRESEP_RACIKAN	= !empty($dvd['IDRESEP_RACIKAN']) ? $dvd['IDRESEP_RACIKAN'] : '';
$icd_code1= !empty($dvd['ICD_CODE1']) ? $dvd['ICD_CODE1'] : '';	

for ($a=2;$a<=10;$a++) {
 ${"icd_code".$a}= !empty($dvd['ICD_CODE'.$a.'']) ? $dvd['ICD_CODE'.$a.''] : '';
}

$icdcm_code1 = !empty($dvd['ICD_91']) ? $dvd['ICD_91'] : '';
for ($j=2;$j<=10;$j++) :
${"icdcm_code".$j} = !empty($dvd['ICD_9'.$j.'']) ? $dvd['ICD_9'.$j.''] : '';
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
				

<table width="100%" border="0" cellpadding="2" cellspacing="0" class="font11">
  <tbody>
    <tr>
      <td width="15%">Ruang / NO TT </td>
      <td width="35%"><?=$namaunit?> / <?=$namakamar?></td>
			 <td width="15%">Tgl MRS</td>
      <td><?=dateformatindo($rpx[0]['tgl_mrs'])?></td>
    </tr>
  </tbody>
</table>
<table width="100%" cellpadding="2" cellspacing="0" border="1">
  <tbody>
    <tr>
      <td width="15%">Tgl. MRS</td>
      <td width="35%"> <?=dateformatindo($rpx[0]['tgl_mrs'])?> </td>
      <td width="15%">Tgl. KRS </td>
      <td> <?php echo dateformatindo($TGL_KRS); ?> </td>
    </tr>
  </tbody>
</table>
<table width="100%" cellpadding="2" cellspacing="0" border="1">
  <tbody>
    <tr>
      <td width="15%">Indikasi Dirawat</td>
      <td> <?php echo $INDIKASI_DIRAWAT; ?></td>
     
    </tr>
  </tbody>
</table>
<table width="100%" cellpadding="2" cellspacing="0" border="1">
  <tbody>
    <tr>
      <td width="50%"><strong><u>DIAGNOSA SESUAI ICD-10</u></strong> &nbsp; 
		</td>
    </tr>
    <tr>
      <td width="50%" valign="top"><?php for ($k=1;$k<=10;$k++) {
         ${"icd10_name".$k} ='';
        if ( ${"icd_code".$k}!='') :
          $qicd10_1 = $this->mrajal->get_icd10_1(${"icd_code".$k});
       
         foreach ($qicd10_1->getResultArray() as $ricd10_1);
           if ($qicd10_1->getNumRows() > 0 ) {
           ${"icd10_name".$k}= $k.'. &nbsp; &nbsp; '.${"icd_code".$k}.' - '.$ricd10_1['nama_icd'];
           } 
          ?>
    <table width="100%" cellpadding="2" cellspacing="0">
			<tr>
				
				<td width="100%"><?=${"icd10_name".$k}?></td>
			</tr>
		</table>
    <?  endif; }  ?>
			
		</td>
    </tr>
  </tbody>
</table>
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
        if ( ${"icdcm_code".$l}!='') :
          $qicdcm_1 = $this->mrajal->get_icd9_1(${"icdcm_code".$l});
       
         foreach ($qicdcm_1->getResultArray() as $ricdcm_1);
           if ($qicdcm_1->getNumRows() > 0 ) {
           ${"icdcm_name".$l}= $l.'. &nbsp; &nbsp; '.${"icdcm_code".$l}.' - '.$ricdcm_1['deskripsi_panjang'];
           } 
          ?>  
    <table  cellpadding="2" cellspacing="0" width="100%">
			<tr>
				
			  <td width="100%"><?=${"icdcm_name".$l}?></td>
				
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
       <?php
       if ($IDRESEP!='') {
        echo '<p> Obat Non Racikan </p>';
    $qgobat = $this->db->query("select a.\"CREATED_DATE\",a.\"KHASH\",a.\"CREATED_BY\" from rme.t_terapi_obat a
    where a.\"IDXPASIEN\"='".$idxpasien."' and a.\"IDXDAFTAR\"='".$idxdaftar."'  group by a.\"KHASH\",a.\"CREATED_DATE\",a.\"CREATED_BY\" 
    order by a.\"CREATED_DATE\" DESC");
	$g = 1;
	foreach ($qgobat->getResultArray() as $rg) :
	echo  'R/ Tgl '.$rg['CREATED_DATE'].' oleh '.$this->lapp->get_nama_karyawan($rg['CREATED_BY']).'<br>';
	  $qlist = $this->db->query("select * from rme.t_terapi_obat where \"ID\" IN ($IDRESEP) order by \"CREATED_DATE\" DESC");
	 foreach ($qlist->getResultArray() as $rl);
	echo '- '.$rl['NAMA_OBAT'].' NO. '.number2roman($rl['JUMLAH']).' 
  &nbsp; S. '.$rl['SIGNA'].' '.$rl['RUTE'].' '.$rl['WAKTU'].'<br>';
	
	echo '<br>';
	$g++;
	endforeach;
}
?>	
<?php
if ($IDRESEP_RACIKAN!='') {
  echo '<p> Obat Racikan </p>';
   $qgobat = $this->db->query("select a.\"CREATED_DATE\",a.\"KHASH\",a.\"CREATED_BY\" from rme.t_terapi_obat_racikan a
    where a.\"IDXPASIEN\"='".$idxpasien."' and a.\"IDXDAFTAR\"='".$idxdaftar."' group by a.\"KHASH\",a.\"CREATED_DATE\",a.\"CREATED_BY\" 
    order by a.\"CREATED_DATE\" DESC");
	$g = 1;
	foreach ($qgobat->getResultArray() as $rg) :
	echo  'R/ Tgl '.$rg['CREATED_DATE'].' oleh '.$this->lapp->get_nama_karyawan($rg['CREATED_BY']).'<br>';
	  $qlist = $this->db->query("select * from rme.t_terapi_obat_racikan where \"KHASH\"='".$rg['KHASH']."' order by \"CREATED_DATE\" DESC");
	 foreach ($qlist->getResultArray() as $rl) {
		  
	echo '- '.$rl['NAMA_OBAT'].' NO. '.number2roman($rl['JUMLAH']).' 
  &nbsp; S. '.$rl['SIGNA'].' '.$rl['RUTE'].' '.$rl['WAKTU'].'<br>';
	 }
     echo '<br>';
	$g++;
	endforeach; 
}  
?>	


        
                          </td>
     </tr>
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
       <?php echo dateformatindo($TGL_KONTROL,71); ?> 
    </td>
     </tr>
     <tr>
       <td width="15%">Di Klinik</td>
       <td width="35%"><?php 
       if ($KDPOLY!='') :
       $qk = $this->mrajal->qkamar($KDPOLY);
       foreach ($qk->getResultArray() as $rk); 
       echo $rk['nama_kamar'];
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
          echo $NADI.' x/menit <br>';
		  $array_item = [ 'Reguler' => '1', 'Ireguler' => '0' ];
          echo $NADI_NOTE;
    
          ?></td>
          </tr>
          <tr>
            <td width="15%">Suhu</td>
            <td width="35%"><?php
          echo $SUHU;
          ?></td>
            <td width="15%">Rr</td>
            <td width="35%"><?php
          echo $PERNAFASAN;
          ?></td>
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
				

<br><br>
<table width="100%" border="0" cellpadding="2" cellspacing="0" class="font11">
    <tr>
        <td align="center">
        ID PASIEN <br><img alt="<?=$idxpasien?>" src="<?=base_url()?>cetak/cetak_barcode?codetype=Code39&size=50&text=<?=$idxpasien?>" width="150"/>
        </td>
        <td width="30%" align="center">
         Kepanjen, <?=date('d-m-Y')?><br>
         Dokter PJ,<br>
         <?php
            if ($KDDOKTER_PJ!='') :
				    echo '<p>'.$this->lapp->dsp_ttd_large($KDDOKTER_PJ).'</p>';			 
            $qu = $this->mrajal->get_user_id($KDDOKTER_PJ);
            $ru = $qu->getResultArray();
            $title = (@$ru[0]['titel']!='')?$ru[0]['titel']:'';
            $gelar = (@$ru[0]['gelar']!='')?$ru[0]['gelar']:'';
            echo '('.$title.''.@$ru[0]['nama'].''.$gelar.')<br>';
            endif; 
			?>

       
        </td>
    </tr>
</table><br>
				<div class="font9"><em>dicetak oleh:<?=$this->session->userdata('user_fullname')?> tgl. <?=date('Y-m-d H:i:s')?> </em></div>
</div>
	 </td>
	</tr>
</tbody>



</table>				

</body>
	</html>	