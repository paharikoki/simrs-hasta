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
        <td width="20%">Riwayat Kelahiran</td>
        <td><?php
         $array_item =['Spontan','Sectio Caesaria'];
				 echo 	radio_('selriwayat_kelahiran',$RIWAYAT_KELAHIRAN,$array_item,'');
				 echo '<br> Berat Badan Lahir '.text_simple_size('txtbb_lahir',$BB_LAHIR,'10','','20') .' gram';	
        ?></td>
    </tr>
    <tr>
        <td width="20%">Alergi</td>
        <td><?php 
        $array_item=['0'=>'Tidak','1'=>'Ya']; 
        echo radio_with_text('alergi',$RIWAYAT_ALERGI,$array_item,'required'); ?></td>
    </tr>
	 <tr>
        <td width="20%">Minum ASI</td>
        <td><?php 
        $array_item=['0'=>'Tidak','1'=>'Ya, sampai usia ']; 
        echo radio_with_text('minum_asi',$MINUM_ASI,$array_item,'required'); ?> bln/thn</td>
    </tr>
	<tr>
        <td width="20%">Kelainan Tumbuh Kembang</td>
        <td><?php 
        $array_item=['0'=>'Tidak','1'=>'Ya, Jelaskan']; 
        echo radio_with_text('tumbuh_kembang',$TUMBUH_KEMBANG,$array_item,'required'); ?></td>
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
  <table class="table table-bordered table-hover" width="100%">
    <tr>
    <td valign="top" width="20%">Riwayat Imunisasi</td>
    <td valign="top">	<?php $array_item = ['DPT I'=>'1','DPT II'=>'2','DPT III'=>'3','BCG'=>'4','MMR'=>'5','HIB'=>'6','Influenza'=>'7','Thypus'=>'8','Varicella'=>'9','Polio I'=>'10','Polio II'=>'11','Polio III'=>'12','Campak'=>'13','Hepatitis I'=>'14','Hepatitis II'=>'15','Hepatitis III'=>'16'];
				echo checkbox_lain('selriwayat_imunisasi',$RIWAYAT_IMUNISASI,$array_item,'150','required','30');
			?></td>
  </tr>
		 <tr>
    <td valign="top" width="20%">Vaksin Ulang</td>
    <td valign="top"><?php 
        $array_item=['0'=>'Tidak','1'=>'Ya']; 
        echo radio_with_text('vaksin_ulang',$VAKSIN_ULANG,$array_item,''); ?></td>
  </tr>
    </table>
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
        <td width="20%">Edema</td>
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
    <table class="table table-bordered table-hover" width="100%">
    <tr>
        <td colspan="2" class="bg-teal">Asesmen Nyeri</td>
    </tr>
    <tr>
    <td valign="top" width="20%"><p>Apakah Ada Keluhan Nyeri ?</p>
        <?php
     $array_item=['Tidak'=>'0','Ya'=>'1']; 
    echo radio_keyval('selnyeri',$NYERI,$array_item,'required');
    ?></td>
    <td valign="top">
        <?php
        if ($umur_th_only < 14) {
            echo '<img src="'.UPLOAD_URL.'images/asesmen/wong-baker-faces-scale.png" class="img-fluid text-center">';
        } else {
            echo '<img src="'.UPLOAD_URL.'images/asesmen/Skala-Nyeri-FIX.jpg" class="img-fluid text-center">';
        }
        ?>
        <div id="adanyeri">
					 <?php
        if ($umur_th_only < 3) { ?>
					<p class="text-bold pt-2">Untuk usia < 3 tahun dengan FLACC</p>
					<table width="100%" class="table table-bordered table-hover table-striped">
  <tbody>
    <tr valign="top">
      <td width="5%"><strong>No</strong></td>
      <td width="15%"><strong>Indikator</strong></td>
      <td width="70%"><strong>Deskripsi</strong></td>
      <td width="10%"><strong>Skor</strong></td>
    </tr>
    <tr>
      <td>1</td>
      <td>Face (Wajah)</td>
      <td><?php $array_item=['Tidak ada ekspresi tertentu / tersenyum'=>'0','Sesekali meringis,mengerutkan dahi,tidak tertarik'=>'1','Sering mengerutkan dahi, rahang, terkatup, dagu gemetar'=>'2']; 
       						echo radio_keyval_simple_skoring('selflacc_1',$FLACC_WAJAH,$array_item,'');
					?></td>
      <td><span id="skor_flacc_1"><?=$FLACC_WAJAH?></span></td>
    </tr>
    <tr>
      <td>2</td>
      <td>Legs (Kaki)</td>
      <td><?php $array_item=['Normal / Santai'=>'0','Cemas, gelisah, tegang'=>'1','Menendang, menarik kaki'=>'2']; 
       						echo radio_keyval_simple_skoring('selflacc_2',$FLACC_KAKI,$array_item,'');
					?></td>
      <td><span id="skor_flacc_2"><?=$FLACC_KAKI?></td>
    </tr>
    <tr>
      <td>3</td>
      <td>Activity (Aktifitas)</td>
      <td><?php $array_item=['Berbaring tenang, posisi normal, bergerak mudah'=>'0','Menggeliat, tegang'=>'1','Melengkung, kaku, menyentak'=>'2']; 
       						echo radio_keyval_simple_skoring('selflacc_3',$FLACC_AKTIFITAS,$array_item,'');
					?></td>
      <td><span id="skor_flacc_3"><?=$FLACC_AKTIFITAS?></td>
    </tr>
    <tr>
      <td>4</td>
      <td>Cry (tangis)</td>
      <td><?php $array_item=['Tidak ada teriakan, tenang'=>'0','Mengerang, merintih, mengeluh'=>'1','Menangis terus, terisak, mengeluh terus-terusan'=>'2']; 
       						echo radio_keyval_simple_skoring('selflacc_4',$FLACC_MENANGIS,$array_item,'');
					?></td>
      <td><span id="skor_flacc_4"><?=$FLACC_MENANGIS?></td>
    </tr>
    <tr>
      <td>5</td>
      <td>Consolabilty</td>
      <td><?php $array_item=['Puas, tenang, santai'=>'0','Sesekali dihibur, dialihkan, diyakinkan dengan sentuhan'=>'1','Sulit untuk dihibur dan dibuat nyaman'=>'2']; 
       						echo radio_keyval_simple_skoring('selflacc_5',$FLACC_BERSUARA,$array_item,'');
					?></td>
      <td><span id="skor_flacc_5"><?=$FLACC_BERSUARA?></td>
    </tr>
    <tr>
      <td colspan="3">Total</td>
			<td><span id="total_skor_flacc"><?=$FLACC_SKOR?> </span>
				<?=hidden_('txtskor_flacc',$FLACC_SKOR)?></td>
    </tr>
		 <tr>
      <td colspan="3">Kesimpulan : <strong class="text-sm text-info"><div id="flacc_kesimpulan">
				<?php 
		if ($FLACC_SKOR==0) {
		 	echo 'Tidak Nyeri';	
	  } else  if ($FLACC_SKOR>=1 && $FLACC_SKOR<=3) {
	   	echo 'Byeri Ringan';	
	  } else if ($FLACC_SKOR>=4 && $FLACC_SKOR<=6) {
			echo 'Nyeri Sedang';	
		} else if ($FLACC_SKOR>=7 && $FLACC_SKOR<=9) {
			echo 'Nyeri Berat';	
		} else if ($FLACC_SKOR>=10) {
			echo 'Nyeri Sangat Berat';	
		} ?> </div></strong></td>
      <td></td>
    </tr>
  </tbody>
</table><br>
					<?php } else { ?>
        <table class="table table-bordered table-hover" id="tblnyeri" width="100%">
					<tr>
                <td width="15%">Skor Nyeri</td>
                <td width="35%"><?php
     echo '<select name="selskor_nyeri" id="selskor_nyeri">';
      echo '<option value="">--Pilih Skor--</option>';
     for  ($i=1;$i<=10;$i++) :
			$sel = ($i==$SKOR_NYERI)?' selected':'';
      echo '<option value="'.$i.'"'.$sel.'>'.$i.'</option>';
     endfor;
     echo '</select> &nbsp; &nbsp;';
   
    ?></td>
                <td width="15%">Skala Nyeri</td>
                <td width="35%"><?php  
								$_arr_p1 =array('Ringan','Sedang','Berat');
   							echo radio_simple('selskala_nyeri',$SKALA_NYERI,$_arr_p1,'');
     ?></td>
            </tr>
            <tr>
                <td width="15%">Frekuensi Nyeri</td>
                <td width="35%"><?php
     $array_item=['Jarang'=>'1','Hilang timbul'=>'2','Terus Menerus'=>'3']; 
    echo radio_keyval('selfrekuensi_nyeri',$FREKUENSI_NYERI,$array_item,'');
    ?></td>
                <td width="15%">Lama Nyeri</td>
                <td width="35%"><?php echo text_('txtlama_nyeri',$LAMA_NYERI,'10','','[Lama Nyeri]'); ?></td>
            </tr>
            <tr>
                <td width="15%">Menjalar</td>
                <td width="35%"><?php $array_item=['0'=>'Tidak','1'=>'Ya, ke']; 
        echo radio_with_text('menjalar_nyeri',$MENJALAR_NYERI,$array_item,''); ?></td>
                <td width="15%">Kualitas Nyeri</td>
                <td width="35%"><?php
     $array_item=['Tumpul'=>'1','Tajam'=>'2','Panas/terbakar Faktor'=>'3']; 
    echo radio_keyval('selkualitas_nyeri',$KUALITAS_NYERI,$array_item,'');
    ?></td>
            </tr>
            <tr>
                <td width="15%">Pemicu</td>
                <td width="35%"><?php echo text_('txtpemicu_nyeri',$PEMICU_NYERI,'100','','[Pemicu/yang memperberat]'); ?></td>
                <td width="15%">Faktor pengurang / penghilang nyeri</td>
                <td width="35%"><?php echo text_('txtfaktor_nyeri',$FAKTOR_NYERI,'100','','[Faktor pengurang / penghilang nyeri]'); ?></td>
            </tr>
            <tr>
                <td width="15%">Lokasi Nyeri</td>
                <td width="35%"><?php echo text_('txtlokasi_nyeri',$LOKASI_NYERI,'100','','[Lokasi Nyeri]'); ?></td>
                <td width="15%"></td>
                <td width="35%"></td>
            </tr>
        </table> <?php } ?>
       </div>
		</td>
  </tr>
    </table>
    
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
        <td colspan="2"><strong>Skrining Nutrisional dengan Strong Kid</strong>
<table class="table table-bordered" width="100%">
          <tr>
                <td>No</td>
							  <td>Parameter</td>
                <td>Skor</td>
            </tr>
            <tr>
							  <td>1</td>
                <td>Apakah pasien tampak kurus? <br>
								<?php
       				    $array_item=['Tidak'=>'0','Ya'=>'1']; 
       						echo radio_keyval_simple_skoring('selgizi_1',$RESIKO_MALNUTRISI_1,$array_item,'required');
							
									?>
							  </td>
                <td><span id="skor_malnutrisi_1"><?=$RESIKO_MALNUTRISI_1?></span></td>
            </tr>
						<tr>
							  <td>2</td>
                <td>Apakah terdapat penurunan berat badan selama satu bulan terakhir? (Berdasarkan penilaian obyektif data berat badan bila ada atau penilaian subyektif orang tua pasien atau untuk bayi < 1 tahun berat badan tidak naik selama 3 bulan terakhir) <br>
									<?php  $array_item=['Tidak'=>'0','Ya'=>'1']; 
       						echo radio_keyval_simple_skoring('selgizi_2',$RESIKO_MALNUTRISI_2,$array_item,'required');
									?>
							  </td>
							<td><span id="skor_malnutrisi_2"><?=$RESIKO_MALNUTRISI_2?></span></td>
            </tr>
						<tr>
							  <td>3</td>
                <td>Apakah terdapat salah satu dari kondisi ini? (Diare >= 5 kali/hari dan muntah > 3 kali/hari dalam seminggu terakhir atau asupan makanan berkurang selama 1 minggu terakhir) <br>
									<?php  $array_item=['Tidak'=>'0','Ya'=>'1']; 
       						echo radio_keyval_simple_skoring('selgizi_3',$RESIKO_MALNUTRISI_3,$array_item,'required');
									?>
							  </td>
							<td><span id="skor_malnutrisi_3"><?=$RESIKO_MALNUTRISI_3?></span></td>
            </tr>
						<tr>
							  <td>4</td>
                <td>Apakah terdapat penyakit atau keadaan yang mengakibatkan pasien berisiko mengalami malnutrisi? <br> <?php $array_item=['Ya'=>'1','Tidak'=>'0']; 
       echo radio_keyval_simple_skoring('selgizi_4',$RESIKO_MALNUTRISI_4,$array_item,'required').'<br>';
							echo '<div id="diagkhusus_ya">';		
							$array_item = ['DM'=>'1','CKD'=>'2','CVA'=>'3','Jantung'=>'4','Kemoterapi'=>'5','Geriatri'=>'6','Imunitas menurun'=>'7'];
									echo checkbox_lain('seldiagkhusus',$RESIKO_MALNUTRISI_PENYAKIT,$array_item,'150','','30'); 
									echo '</div>';
										?> <br>
								
										<strong class="text-sm text-info">
<div id="gizi_kesimpulan">
    <?php
	if ($RESIKO_MALNUTRISI_SKOR<=1 && $RESIKO_MALNUTRISI_SKOR!='') {
	  echo 'Tidak Berisiko Malnutrisi';	
	} else if ($RESIKO_MALNUTRISI_SKOR>=2) {
		 echo 'Berisiko Malnutrisi, rujuk ke ahli gizi mendapatkan terapi gizi lebih lanjut';	
	} else {
		echo '';
	}  

	?>
    </div <br>
							  </td>
							<td><span id="skor_malnutrisi_4"><?=$RESIKO_MALNUTRISI_4?></span></td>
            </tr>
						<tr>
							  <td>&nbsp;</td>
                <td>Total Skor</td>
                <td><div id="total_skor_gizi"><?=$RESIKO_MALNUTRISI_SKOR?></div><input type="hidden" value="<?=$RESIKO_MALNUTRISI_SKOR?>" name="txtgizi_skor" id="txtgizi_skor"></td>
            </tr>
						<tr>
							  <td></td>
                <td> Kesimpulan : 
								
										<strong class="text-sm text-info">
<div id="gizi_kesimpulan">
    <?php
	if ($RESIKO_MALNUTRISI_SKOR==0) {
	  echo 'Risiko Rendah';								 
	} else if ($RESIKO_MALNUTRISI_SKOR>=1 && $RESIKO_MALNUTRISI_SKOR<=3) {
	  echo 'Risiko Sedang';	
	} else if ($RESIKO_MALNUTRISI_SKOR>=4 && $RESIKO_MALNUTRISI_SKOR<=5) {
		 echo 'Risiko Tinggi';	
	} else {
		echo '';
	}  

	?>
    </div></strong>
							  </td>
                <td></td>
            </tr>
        </table>

        </td>
    </tr>
    <tr>
        <td colspan="2"><strong>Asesmen Risiko Jatuh (get up and go test)</strong>
<table class="table table-bordered" width="100%">
        <tr>
                <td width="80%">Parameter</td>
              <td width="20%"></td>
                
            </tr>
            <tr>
                <td>a. Cara berjalan pasien tidak seimbang/sempoyongan/limbung/menggunakan alat bantu</td>
                <td><?php $array_item=['Ya'=>'1','Tidak'=>'0']; 
       						echo radio_keyval_simple_skoring('selresiko_jatuh_1',$RESIKO_JATUH_1,$array_item,'required');
									?></td>
                
            </tr>
					  <tr>
                <td>b. Menompang saat akan duduk (memegang pinggiran kursi/tempat tidur/ benda lain saat akan duduk )</td>
                <td><?php $array_item=['Ya'=>'1','Tidak'=>'0']; 
        	echo radio_keyval_simple_skoring('selresiko_jatuh_2',$RESIKO_JATUH_2,$array_item,'required'); ?></td>
                
            </tr>
					<tr>
                <td>Kesimpulan</td>
                <td><strong class="text-sm text-info"><div id="resiko_jatuh_skor">
    <?php
	if ($RESIKO_JATUH_SKOR==1) {
		 echo 'Risiko Rendah';	
	  
	} else  if ($RESIKO_JATUH_SKOR==2) {
	   
		 echo 'Risiko Tinggi';	
	}  else if ($RESIKO_JATUH_SKOR==0 && $RESIKO_JATUH_SKOR!='') {
	  echo 'Tidak Berisiko';	
	}  
	?>
    </div></strong>
    <?=hidden_('txtresiko_jatuh_skor',$RESIKO_JATUH_SKOR)?></td>
                
          </tr>
        </table>

        </td>
    </tr>
    </table>
    <?php include (APPPATH."Views/rajal/forms/inc.perawat_penunjang_new.php"); ?>
<?php include (APPPATH."Views/rajal/forms/inc.askep_1.php"); ?>
<?php include (APPPATH."Views/rajal/forms/inc.berkas_dibawa.php"); ?>

</table>