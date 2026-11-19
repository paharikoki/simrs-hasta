 <?php include (APPPATH."Views/rajal/forms/inc.header_asperawat.php"); ?>
<table class="table table-bordered table-hover" width="100%">
  <tr>
        <td colspan="2" class="bg-teal">Anamnesis</td>
    </tr>
    <tr>
			<td>Informasi di dapat dari</td>
			<td><div class="row">
			       <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2">
			       	<label class="checkbox-inline font-weight-normal"><input type="checkbox" class="simple" value="1" name="selauto_anamnesis" <? if($AUTO_ANAMNESIS==1) echo'checked="checked"';  else echo''; ?>>
					Auto Anamnesis</label>
			       </div>
					
				<div class="col-xs-6 col-sm-6 col-md-6 col-lg-6">
					<label class="checkbox-inline font-weight-normal"><input type="checkbox" class="simple" value="1" name="selhetero_anamnesis" <? if($HETERO_ANAMNESIS==1) echo'checked="checked"';  else echo''; ?>>
					Hetero Anamnesis dari</label> 
				
					<input type="text" maxlength="100" name="txthetero_dari" id="txthetero_dari" class="form-control-sm form-control" value="<?=$HETERO_ANAMNESIS_DARI?>">
				</div>
				<div class="col-xs-4 col-sm-4 col-md-4 col-lg-4">	
					<label class="font-weight-normal">Hubungan :</label> <input type="text" maxlength="100" name="txthetero_hubungan" id="txthetero_hubungan" class="form-control-sm form-control" value="<?=$HETERO_ANAMNESIS_HUBUNGAN?>">
				</div>
				</div>
		  </td>
		</tr>
		<tr>
		  <td>Cara Masuk</td>
		  <td><? $_arrcaramasuk = array('Jalan tanpa bantuan','Digendong','Kursi roda','Brankard'); 
		  foreach ($_arrcaramasuk as $val) :
		   $sel = ($CARA_MASUK==$val)?' checked':'';
		  echo '<label class="radio-inline font-weight-normal"><input type="radio" class="required simple" value="'.$val.'" name="selcaramasuk" '.$sel.'>
					'.$val.'</label> &nbsp; &nbsp;'; 
		  
		  endforeach;
		  
		  ?></td>
	  </tr>
    <tr>
        <td width="20%">Keluhan Utama</td>
        <td width="80%"><?php
        echo textarea_('txtkeluhan_utama',$ANAMNESIS,'500','required ckeditor','[Keluhan Utama]');
        ?>
       </td>
    </tr>
    <tr>
        <td width="20%">Riwayat Penyakit (Sekarang, dahulu dan keluarga )</td>
        <td><?php
        echo textarea_('txtriwayat_penyakit',$RIWAYAT_PENYAKIT,'500','required ckeditor','[Riwayat Penyakit]');
        ?></td>
    </tr>
    <tr>
        <td width="20%">Riwayat Pengobatan Sebelumnya ( Termasuk konsumsi obat saat ini )</td>
        <td><?php
        echo textarea_('txtriwayat_obat',$RIWAYAT_PENGOBATAN,'500','required ckeditor','[Riwayat Pengobatan]');
        ?></td>
    </tr>
    <tr>
        <td width="20%">Alergi</td>
        <td><?php 
        $array_item=['0'=>'Tidak','1'=>'Ya']; 
        echo radio_with_text('alergi',$RIWAYAT_ALERGI,$array_item,'required'); ?></td>
    </tr>
</table>
	<table class="table table-bordered table-hover" width="100%">
    <tr>
        <td width="20%">Masalah Psikologis</td>
        <td width="30%"><?php 
        $array_item=['0'=>'Tidak','1'=>'Ya']; 
        echo radio_with_text('psikologis',$MASALAH_PSIKOLOGI,$array_item,'required'); ?></td>
			  <td width="20%">Masalah Ekonomi</td>
        <td width="30%"><?php 
        $array_item=['0'=>'Tidak','1'=>'Ya']; 
        echo radio_with_text('ekonomi',$MASALAH_EKONOMI,$array_item,'required'); ?></td>
    </tr>
    <tr>
        <td width="20%">Masalah Sosial</td>
        <td><?php 
        $array_item=['0'=>'Tidak','1'=>'Ya']; 
        echo radio_with_text('sosial',$MASALAH_SOSIAL,$array_item,'required'); ?></td>
			 <td width="20%">Masalah Bahasa</td>
        <td><?php 
        $array_item=['0'=>'Tidak','1'=>'Ya']; 
        echo radio_with_text('bahasa',$MASALAH_BAHASA,$array_item,'required'); ?></td>
    </tr>
    <tr>
        <td width="20%">Masalah Spiritual</td>
        <td><?php 
        $array_item=['0'=>'Tidak','1'=>'Ya']; 
        echo radio_with_text('spiritual',$MASALAH_SPIRITUAL,$array_item,'required'); ?></td>
			 <td width="20%">Hal Yang Bertentangan dengan Keyakinan</td>
        <td><?php 
        $array_item=['0'=>'Tidak','1'=>'Ada']; 
        echo radio_with_text('keyakinan',$MASALAH_KEYAKINAN,$array_item,'required'); ?></td>
    </tr>
    
	
	</table>
<?php if ($rpx[0]['JENISKELAMIN']=='P') : include (APPPATH."Views/rajal/forms/inc.status_kehamilan.php");  endif; ?>

  <?php include (APPPATH."Views/rajal/forms/inc.ttv.php"); ?>
    <table class="table table-bordered table-hover" width="100%">
    <tr>
        <td width="20%">Pola Nafas</td>
        <td><?php
        $array_item =['Teratur','Takipneu','Bradipneu','Apneu','Kusmaul','Cheyne Stoke','Biot'];
        echo radio_('selpolanafas',$POLA_NAFAS,$array_item,'');
        ?></td>
    </tr>
    <tr>
        <td width="20%">Akral</td>
        <td><?php
        $array_item =['Hangat','Dingin'];
        echo radio_('selakral',$AKRAL,$array_item,'');
        ?></td>
    </tr>
    <tr>
        <td width="20%">Konjungtiva</td>
        <td><?php
        $array_item =['Anemis','Ananemis'];
        echo radio_('selkonjungtiva',$KONJUNGTIVA,$array_item,'');
        ?></td>
    </tr>
    <tr>
        <td width="20%">Batuk</td>
        <td><?php 
        $array_item=['0'=>'Tidak','1'=>'Ya, Tidak Produktif','2'=>'Ya, Produktif, warna dahak']; 
        echo radio_with_text('batuk',$BATUK,$array_item,''); ?></td>
    </tr>
    <tr>
        <td width="20%">Endema</td>
        <td><?php 
        $array_item=['0'=>'Tidak','1'=>'Ya, Lokasi']; 
        echo radio_with_text('endema',$ENDEMA,$array_item,''); ?></td>
    </tr>
    <tr>
        <td width="20%">Luka Operasi</td>
        <td><?php 
        $array_item=['0'=>'Tidak','1'=>'Ada, Lokasi']; 
        echo radio_with_text('lukaoperasi',$LUKA_OPERASI,$array_item,''); ?></td>
    </tr>
    <tr>
        <td width="20%">Luka Kronis</td>
        <td><?php 
        $array_item=['0'=>'Tidak','1'=>'Ya, Lokasi, Kondisi ( Bau, Infeksi )']; 
        echo radio_with_text('lukakronis',$LUKA_KRONIS,$array_item,''); ?></td>
    </tr>
    <tr>
        <td width="20%">Kulit</td>
        <td><?php
        $array_item =['Tidak Ada Kelainan','Ikterik','Hiperpigmen','Sianosis','Pucat','Kemerahan'];
        echo radio_('selkulit',$KULIT,$array_item,'');
        ?></td>
    </tr>
    <tr>
        <td width="20%">Integritas Kulit</td>
        <td><?php
        $array_item =['Baik','Kering','Lecet'];
        echo radio_('selintegritas_kulit',$INTEGRITAS_KULIT,$array_item,'');
        ?></td>
    </tr>
    <tr>
        <td width="20%">Turgor</td>
        <td><?php
        $array_item =['Baik','Sedang','Buruk'];
        echo radio_('selturgor',$TURGOR,$array_item,'');
        ?></td>
    </tr>
    </table>
    <?php include (APPPATH."Views/rajal/forms/inc.nyeri.php"); ?>
    <table class="table table-bordered table-hover" width="100%">
    <tr>
        <td colspan="2" class="bg-teal">Asesmen Fungsional, Nutrisi, dan Risiko Jatuh</td>
    </tr>
    <tr>
        <td width="20%"><strong>Asesmen Fungsional</strong></td>
        <td> Ketergantungan  &nbsp;&nbsp;&nbsp; <?php
        $array_item =['Mandiri','Partial','Total'];
        echo radio_('selketergantungan',$KETERGANTUNGAN,$array_item,'required');
        ?></td>
    </tr>
    <tr>
        <td colspan="2"><?php include (APPPATH.'Views/rajal/forms/inc.malnutrisi.php'); ?>
        </td>
    </tr>
    <tr>
        <td colspan="2"><?php include (APPPATH.'Views/rajal/forms/inc.risiko_jatuh.php'); ?>
        </td>
    </tr>
    </table>
<?php include (APPPATH."Views/rajal/forms/inc.perawat_penunjang_new.php"); ?>
<?php include (APPPATH."Views/rajal/forms/inc.askep_1.php"); ?>
<?php include (APPPATH."Views/rajal/forms/inc.berkas_dibawa.php"); ?>