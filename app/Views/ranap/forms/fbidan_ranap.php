<table class="table table-bordered" width="100%">
	<tr>
		<td width="20%">Jenis Kasus</td>
		<td>
		  <?php 
			$array_item = ['Lama'=>'0','Baru'=>'1'];
			echo radio_keyval_simple('seljenis_kasus',$KASUS_BL_PERAWAT,$array_item,'required');
			?>
		</td>
	</tr>
</table>
<?php include (APPPATH."Views/ranap/forms/inc.header_asbidan.php"); ?>	  
<table class="table table-bordered table-hover" width="100%">

    <tr>
        <td colspan="2" class="bg-teal">SUBYEKTIF</td>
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
        <td width="20%">Riwayat Kehamilan, Persalinan, Nifas yang lalu</td>
        <td><?php
        echo textarea_('txtriwayat_kehamilan_dulu',$RIWAYAT_KEHAMILAN_DULU,'500','required ckeditor','[Riwayat Kehamilan, Persalinan, Nifas yang lalu]');
        ?></td>
    </tr>
	<tr>
        <td width="20%">Riwayat Haid</td>
        <td>
		     <table width="100%" border="0">
  <tbody>
    <tr>
      <td width="10%">Menarche Umur</td>
      <td>&nbsp;
        <?php
        echo text_number_satuan('txthaid_diusia',@$HAID_DIUSIA,'5','col-4','[Menarche Umur]','tahun');
        ?>
        </td>
    </tr>
    <tr>
      <td>HPHT</td>
      <td><?php
        echo text_date('txthpht', @$HPHT, '20', 'col-4', '[Tgl HPHT]');
        ?>&nbsp; Usia Kehamilan <br><?php
        echo text_number_satuan('txtusia_kehamilan',@$USIA_KEHAMILAN,'5','col-4','[Usia Kehamilan]','minggu');
							?> </td>
    </tr>
    <tr>
      <td>Pola</td>
      <td><?php
        echo text_simple_size('txtpola',$POLA,'100','required','20');
        ?></td>
    </tr>
  </tbody>
</table>
		</td>
    </tr>
    <tr>
        <td width="20%">Riwayat Perkawinan</td>
      <td><table width="100%" border="0">
  <tbody>
    <tr>
      <td width="15%">Menikah</td>
      <td width="35%"><?php
        echo text_number_satuan('txtmenikah_usia',@$MENIKAH_USIA,'5','col-3','[Menikah Usia]','tahun');
        ?>
        </td>
      <td width="15%">Umur pertama menikah</td>
      <td width="35%">
        <?php
         echo text_number_satuan('txtmenikah_pertama',@$MENIKAH_PERTAMA,'5','col-3','[Usia Pertama Menikah Usia]','tahun');
        ?>
        </td>
    </tr>
    <tr>
      <td>Nama Suami</td>
      <td><?php
        echo text_simple_size('txtnama_suami',$NAMA_SUAMI,'20','required','20');
        ?></td>
      <td>Tgl Lahir Suami</td>
      <td><?php
        echo text_simple_size('txttgl_lahir_suami',$TGL_LAHIR_SUAMI,'20','','20');
        ?></td>
    </tr>
  </tbody>
</table>
</td>
    </tr>
	 <tr>
        <td width="20%">Riwayat Penggunaan Alat Kontrasepsi</td>
        <td><?php 
      
				$array_item = ['Tidak'=>'0','Suntik'=>'1','Pil'=>'2','IUD'=>'3'];
				echo checkbox_lain('selriwayat_kontrasepsi',$RIWAYAT_KONTRASEPSI,$array_item,'150','required','30'); 
			  ?></td>
  </tr>
	 <tr>
        <td width="20%">Riwayat Kehamilan Saat ini</td>
        <td>
		    <table width="100%" border="0">
  <tbody>
    <tr>
      <td width="15%">ANC</td>
      <td width="35%"> <?php
        echo text_number_satuan('txtanc',@$ANC,'5','col-3','[Menikah Usia]','kali');
        ?>
        </td>
      <td width="15%">Tempat</td>
      <td width="35%"><?php
        echo text_simple_size('txttempat',$TEMPAT,'200','required','20');
        ?></td>
    </tr>
    <tr>
      <td>Masalah</td>
      <td><?php
        echo text_simple_size('txtmasalah_kehamilan',$MASALAH,'200','required','20');
        ?></td>
      <td></td>
      <td>&nbsp;</td>
    </tr>
  </tbody>
</table>
		    </td>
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
 <?php include (APPPATH."Views/rajal/forms/inc.ttv.php"); ?>
	<table class="table table-bordered table-hover" width="100%">
   
							<tr>
                    <td width="20%">Berat Badan Sebelum Hamil</td>
                    <td><?php
         echo text_number_satuan('txtbb_sebelumnya',@$BB_SEBELUM_HAMIL,'5','col-3','[BB Sebelum Hamil]','Kg');
        ?> </td>
                <td></td>
                <td></td>
             
        
    </tr>
    </table>
	<table width="100%" class="table table-bordered table-hover">
	  <tbody>
	    <tr>
	      <td width="20%" valign="top">Pemeriksaan Kehamilan</td>
	      <td width="80%"><table width="100%" border="0">
	        <tbody>
	          <tr>
	            <td width="15%">Leopold I</td>
	            <td width="35%"><?php
        echo text_simple_size('txtleopold1',$LEOPOLD_I,'100','','20');
        ?></td>
	            <td width="15%">Leopold II</td>
	            <td width="35%"><?php
          echo text_simple_size('txtleopold2',$LEOPOLD_II,'100','','20');
        ?></td>
            </tr>
	          <tr>
	            <td>Leopold III</td>
	            <td><?php
         echo text_simple_size('txtleopold3',$LEOPOLD_III,'100','','20');
        ?></td>
	            <td>Leopold IV</td>
	            <td><?php
         echo text_simple_size('txtleopold4',$LEOPOLD_IV,'100','','20');
        ?></td>
            </tr>
	          <tr>
	            <td>HIS</td>
	            <td><?php
         echo text_simple_size('txthis',$HIS,'100','','20');
        ?></td>
	            <td>TBJ</td>
	            <td><?php
        echo text_simple_size('txttbj',$TBJ,'100','','20');
        ?></td>
            </tr>
	          <tr>
	            <td>DJJ</td>
	            <td><?php
        echo text_simple_size('txtdjj',$DJJ,'100','','20');
        ?></td>
	            <td>&nbsp;</td>
	            <td>&nbsp;</td>
            </tr>
          </tbody>
        </table></td>
      </tr>
	    <tr>
	      <td width="20%">Pemeriksaan Dalam</td>
	      <td width="89%"><table width="100%" border="0">
  <tbody>
    <tr>
      <td width="15%">V/V</td>
      <td width="85%"><?php
        echo text_simple_size('txtvv',$VV,'100','','20');
        ?></td>
    </tr>
    <tr>
      <td>VT</td>
      <td><?php
        echo text_simple_size('txtvt',$VT,'100','','20');
        ?></td>
    </tr>
  </tbody>
</table>
</td>
      </tr>
    </tbody>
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
<?php include (APPPATH."Views/rajal/forms/inc.skor_pudji.php"); ?>
<?php include (APPPATH."Views/rajal/forms/inc.perawat_penunjang_new.php"); ?>
<?php include (APPPATH."Views/rajal/forms/inc.askeb_1.php"); ?>
<?php include (APPPATH."Views/ranap/forms/inc.berkas_dibawa.php"); ?>

