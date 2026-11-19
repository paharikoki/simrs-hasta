<table class="table table-bordered" width="100%">
  <tr class="bg-teal">
    <td colspan="4"><strong>Discharge Planning dan Kebutuhan Edukasi</strong></td>
  </tr>
	 <tr>
    <td colspan="4"><strong>Kriteria Discharge Planning</strong></td>
  </tr>
	<tr>
    <td width="15%">Usia > 60 tahun</td>
    <td width="35%"><?=radio_ya_tidak_1('seldisc1',$DISCPLAN_1,'')?></td>
    <td width="15%">Keterbatasan mobilisasi/gerak</td>
    <td width="35%"><?=radio_ya_tidak_1('seldisc2',$DISCPLAN_2,'')?></td>
  </tr>
		<tr>
    <td width="15%">Perawatan atau pengobatan lanjutan</td>
    <td width="35%"><?=radio_ya_tidak_1('seldisc3',$DISCPLAN_3,'')?></td>
    <td width="15%">Bantuan untuk melakukan aktivitas sehari-hari</td>
    <td width="35%"><?=radio_ya_tidak_1('seldisc4',$DISCPLAN_4,'')?></td>
  </tr>
	 <tr>
    <td colspan="4">Bila salah satu jawaban "Ya" dari kriteria diatas, maka lanjutkan dengan perencanaan pulang sebagai berikut : </td>
  </tr>
	 <tr>
    <td colspan="4">
	   <?php
	$array_item= ['Perawatan luka'=>'1','Pemantauan pemberian obat'=>'2','Pemantauan Diet'=>'3','Perawatan diri (BAB,BAK,mandi)'=>'4','Latihan fisik lanjutan'=>'5','Pendampingan tenaga khusus di rumah'=>'6','Kebutuhan transportasi saat pulang'=>'7','Kebutuhan edukasi'=>'8','Proses Penyakit'=>'9','Pengobatan/tindakan'=>'10','Terapi/obat'=>'11','Nutrisi'=>'12','Bantuan medis/perawatan di rumah (homecare)'=>'13','Bantuan untuk melakukan aktivitas fisik (kursi roda, alat bantu jalan)'=>'14'];
		echo checkbox_lain('seldisc5',$DISCPLAN_5,$array_item,'100','','30');
				?></td>
  </tr>
	</tr>
		<tr>
    <td width="15%">Bicara</td>
    <td width="35%"><?php 
        $array_item=['0'=>'Normal','1'=>'Serangan awal gangguan bicara, kapan']; 
        echo radio_with_text('edukasi1',$EDUKASI_1,$array_item,''); ?></td>
    <td width="15%">Bahasa sehari-hari</td>
    <td width="35%">
      <?php

$_arredu_bahasa = array ('Indonesia pasif','Indonesia aktif','Inggris pasif','Inggris aktif');
 $_arr = explode('#',$EDUKASI_2);
foreach ($_arredu_bahasa as $val) :
if ($EDUKASI_2!='') {
$sel = (in_array($val,$_arr,true))?' checked':'';	
} else {
$sel = ($val=='Indonesia aktif')?' checked':'';
}
?> 
 <label class="checkbox-inline font-weight-normal"><input type="checkbox" name="seledukasi2[]" id="seledukasi" value="<?=$val?>" class="required simple" <?=$sel?>> <?=$val?> &nbsp;</label>
<?php endforeach; ?>

<label class="checkbox-inline font-weight-normal"><input type="checkbox" name="seledukasi2[]" id="seledukasi" value="Daerah" class="required simple selbahasa_daerah" <?php if(trim($BAHASA_DAERAH)!='') echo 'checked'; else echo ''; ?>> Daerah, jelaskan</label> 
<select name="txtbahasa_daerah" id="txtbahasa_daerah">
<option value="">--Pilih--</option>
<?php
$_arrbahasa = array('Jawa','Ngapak','Sunda','Madura','Melayu','Batak','Minangkabau','Bugis','Aceh','Bali','Banjar','Nusa Tenggara','Ambon','Papua','Mandarin','Arab');
foreach ($_arrbahasa as $val):
   $sel = ($val==$BAHASA_DAERAH)?' selected':'';
  echo '<option value="'.$val.'"'.$sel.'>'.$val.'</option>';
endforeach;
?>
</select> &nbsp;


<label class="checkbox-inline font-weight-normal"><input type="checkbox" name="selbahasa[]" id="selbahasa" value="Lain-lain" class="requred simple selbahasa_lain" <?php if(trim($BAHASA_LAIN)!='') echo 'checked'; else echo ''; ?>> Lain-lain, jelaskan</label>
<input type="text" name="txtbahasa_lain" id="txtbahasa_lain" class="text" maxlength="200" size="20" value="<?=$BAHASA_LAIN?>"> </td>
  </tr>
<tr>
    <td width="15%">Baca Tulis</td>
    <td width="35%"><?php 
        $array_item=['Baik'=>'1','Kurang'=>'2']; 
        echo radio_keyval('seledukasi3',$EDUKASI_3,$array_item,''); ?></td>
    <td width="15%">Perlu penerjemah</td>
    <td width="35%"><?php 
        echo radio_ya_tidak_1('seledukasi4',$EDUKASI_4,''); ?></td>
  </tr>
<tr>
    <td width="15%">Bahasa isyarat</td>
    <td width="35%"><?php 
     echo radio_ya_tidak_1('seledukasi5',$EDUKASI_5,''); ?></td>
    <td width="15%">Hambatan belajar</td>
    <td width="35%"><?php
	$array_item= ['Tidak Ada'=>'1','Motivasi'=>'2','Agama dan Budaya'=>'3','Kesediaan menerima informasi/edukasi'=>'4','Pendidikan'=>'5','Keterbatasan Fisik'=>'6','Bahasa'=>'7','Keterbatasan Kognitif'=>'8','Emosi'=>'9'];
		echo checkbox_lain('seledukasi6',$EDUKASI_6,$array_item,'100','','30');
				?></td>
  </tr>
<tr>
    <td width="15%">Cara belajar yang dikuasai</td>
    <td width="35%"><?php
		$array_item= ['Audio Visual'=>'1','Diskusi'=>'2'];
		echo checkbox_lain('seledukasi7',$EDUKASI_7,$array_item,'100','','30');
				?></td>
    <td width="15%">Tingkat pendidikan</td>
    <td width="35%"><?php 
       	$array_item= ['1'=>'TK','2'=>'SD','3'=>'SMP','4'=>'SMA','5'=>'Akademi','6'=>'Sarjana','7'=>'Lain-lain'];
        echo radio_with_text('edukasi8',$EDUKASI_8,$array_item,''); ?></td>
  </tr>
<tr>
    <td width="15%">Kebutuhan Edukasi</td>
    <td width="35%"><?php
		$array_item= ['Proses Penyakit'=>'1','Pengobatan/tindakan'=>'2','Terapi/obat'=>'3','Nutrisi'=>'4'];
		echo checkbox_lain('seledukasi9',$EDUKASI_9,$array_item,'100','','30');
				?></td>
    <td width="15%">Penerima Edukasi</td>
    <td width="35%"><?php 
	$_arrp1 = array('Pasien','Ayah Pasien','Ibu Pasien','Suami/Istri','Kakak','Adik','Anak Pasien','Teman','Saudara/Keluarga'); 
	$array_item = array('Pasien'=>'1','Ayah Pasien'=>'2','Ibu Pasien'=>'3','Suami/Istri'=>'4','Kakak'=>'5','Adik'=>'6'); 
	 
	 echo checkbox_lain('seledukasi10',$EDUKASI_10,$array_item,'100','','30');
	  
	  ?></td>
  </tr>
<tr>
  
    <td width="15%">Nama Penerima Edukasi</td>
    <td width="35%"><?=text_('txtnama_penerima_edukasi',$NAMA_PENERIMA_EDUKASI,'100','required','[Nama Penerima Edukasi]')?></td>
  </tr>
</table>	