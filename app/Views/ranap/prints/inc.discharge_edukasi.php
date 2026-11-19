<table border="1" cellpadding="2" cellspacing="0" class="font11" width="100%">
  <tr class="bg-teal">
    <td colspan="4"><strong>Discharge Planning dan Kebutuhan Edukasi</strong></td>
  </tr>
	 <tr>
    <td colspan="4"><strong>Kriteria Discharge Planning</strong></td>
  </tr>
	<tr>
    <td width="15%">Usia > 60 tahun</td>
    <td width="35%"><?=yesno($DISCPLAN_1)?></td>
    <td width="15%">Keterbatasan mobilisasi/gerak</td>
    <td width="35%"><?=yesno($DISCPLAN_2)?></td>
  </tr>
		<tr>
    <td width="15%">Perawatan atau pengobatan lanjutan</td>
    <td width="35%"><?=yesno($DISCPLAN_3)?></td>
    <td width="15%">Bantuan untuk melakukan aktivitas sehari-hari</td>
    <td width="35%"><?=yesno($DISCPLAN_4)?></td>
  </tr>
	 <tr>
    <td colspan="4">Bila salah satu jawaban "Ya" dari kriteria diatas, maka lanjutkan dengan perencanaan pulang sebagai berikut : </td>
  </tr>
	 <tr>
    <td colspan="4">
	   <?php
	$array_item= ['Perawatan luka'=>'1','Pemantauan pemberian obat'=>'2','Pemantauan Diet'=>'3','Perawatan diri (BAB,BAK,mandi)'=>'4','Latihan fisik lanjutan'=>'5','Pendampingan tenaga khusus di rumah'=>'6','Kebutuhan transportasi saat pulang'=>'7','Kebutuhan edukasi'=>'8','Proses Penyakit'=>'9','Pengobatan/tindakan'=>'10','Terapi/obat'=>'11','Nutrisi'=>'12','Bantuan medis/perawatan di rumah (homecare)'=>'13','Bantuan untuk melakukan aktivitas fisik (kursi roda, alat bantu jalan)'=>'14'];
		echo extract_checkbox_val($DISCPLAN_5,$array_item);
				?></td>
  </tr>
	</tr>
		<tr>
    <td width="15%">Bicara</td>
    <td width="35%"><?php 
        $array_item=['0'=>'Normal','1'=>'Serangan awal gangguan bicara, kapan']; 
        echo str_replace(['0','1|'],['Normal','Serangan awal gangguan bicara, kapan : '],$EDUKASI_1);
         ?></td>
    <td width="15%">Bahasa sehari-hari</td>
    <td width="35%">
      <?php

$_arredu_bahasa = array ('Indonesia pasif','Indonesia aktif','Inggris pasif','Inggris aktif');
echo str_replace('#',', ',$EDUKASI_2);

if(trim($BAHASA_DAERAH)!='') echo ' : '.$BAHASA_DAERAH; ?>
 &nbsp;


 <?php if(trim($BAHASA_LAIN)!='') echo ' Lain-lain :'.$BAHASA_LAIN; ?></td>
  </tr>
<tr>
    <td width="15%">Baca Tulis</td>
    <td width="35%"><?php 
        $array_item=['Baik'=>'1','Kurang'=>'2']; 
        echo extract_radio_single_1($EDUKASI_3, $array_item);
       ?></td>
    <td width="15%">Perlu penerjemah</td>
    <td width="35%"><?php 
        echo yesno($EDUKASI_4); ?></td>
  </tr>
<tr>
    <td width="15%">Bahasa isyarat</td>
    <td width="35%"><?php 
     echo yesno($EDUKASI_5); ?></td>
    <td width="15%">Hambatan belajar</td>
    <td width="35%"><?php
	$array_item= ['Tidak Ada'=>'1','Motivasi'=>'2','Agama dan Budaya'=>'3','Kesediaan menerima informasi/edukasi'=>'4','Pendidikan'=>'5','Keterbatasan Fisik'=>'6','Bahasa'=>'7','Keterbatasan Kognitif'=>'8','Emosi'=>'9'];
  echo extract_checkbox_val($EDUKASI_6,$array_item);
				?></td>
  </tr>
<tr>
    <td width="15%">Cara belajar yang dikuasai</td>
    <td width="35%"><?php
		$array_item= ['Audio Visual'=>'1','Diskusi'=>'2'];
	  echo extract_checkbox_val($EDUKASI_7,$array_item);
				?></td>
    <td width="15%">Tingkat pendidikan</td>
    <td width="35%"><?php 
       	$array_item= ['1'=>'TK','2'=>'SD','3'=>'SMP','4'=>'SMA','5'=>'Akademi','6'=>'Sarjana','7'=>'Lain-lain'];
         echo str_replace(['1','2','3','4','5','6','7|'],['TK','SD','SMP','SMA','Akademi','Sarjana','Lain-lain : '],$EDUKASI_8);
        //echo extract_radio_single_1($EDUKASI_8, $array_item);
         ?></td>
  </tr>
<tr>
    <td width="15%">Kebutuhan Edukasi</td>
    <td width="35%"><?php
		$array_item= ['Proses Penyakit'=>'1','Pengobatan/tindakan'=>'2','Terapi/obat'=>'3','Nutrisi'=>'4'];
		echo extract_checkbox_val($EDUKASI_9,$array_item);
				?></td>
    <td width="15%">Penerima Edukasi</td>
    <td width="35%"><?php 
	$_arrp1 = array('Pasien','Ayah Pasien','Ibu Pasien','Suami/Istri','Kakak','Adik','Anak Pasien','Teman','Saudara/Keluarga'); 
	$array_item = array('Pasien'=>'1','Ayah Pasien'=>'2','Ibu Pasien'=>'3','Suami/Istri'=>'4','Kakak'=>'5','Adik'=>'6'); 
  echo extract_checkbox_val($EDUKASI_10,$array_item);
	
	  
	  ?></td>
  </tr>
<tr>
  
    <td width="15%">Nama Penerima Edukasi</td>
    <td width="35%"><?=$NAMA_PENERIMA_EDUKASI?></td>
  </tr>
</table>	