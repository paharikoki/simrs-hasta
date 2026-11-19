<?php include(APPPATH.'Views/rajal/forms/inc.header_asbidan.php')?> 	 
<table class="table table-bordered" width="100%">
  <tr>
    <td width="20%">Jenis Pelayanan</td>
    <td width="80%"><?php
          $array_item = [ 'Bedah' => '1', 'Non Bedah' => '2', 'Kebidanan' => '3', 'Anak' => '4', 'Psikiatrik' => '5' ];
          echo radio_keyval( 'seljenis_pelayanan', $SPESIALIS_IGD, $array_item, 'required' );

          ?></td>
  </tr>
</table>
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
 <?php include (APPPATH."Views/rajal/forms/inc.status_kehamilan.php"); ?>
 <?php include (APPPATH."Views/rajal/forms/inc.ttv.php"); ?>
    <table class="table table-bordered table-hover" width="100%">
 <tr>
        <td width="20%">GDS</td>
        <td>
        <?=text_number_satuan('txtgds',@$GDS,'5','col-3','[GDS]','mg/dl')?>
       </td>
    </tr>
    <tr>
        <td width="20%">Jalan Nafas</td>
        <td><?php
        $array_item =['Paten','Snoring','Gurgling','Stridor'];
        echo radio_('seljalan_nafas',$JALAN_NAFAS,$array_item,'');
        ?></td>
    </tr>
    <tr>
        <td width="20%">Pernafasan</td>
        <td><?php
        $array_item =['Normal','Sesak cepat dan dangkal','Gasping','Tidak bernafas'];
        echo radio_('selpolanafas',$POLA_NAFAS,$array_item,'');
        ?></td>
    </tr>
    <tr>
        <td width="20%">Sirkulasi</td>
        <td><?php
        $array_item =['Nadi kuat dan regular','Nadi tidak teraba','Nadi cepat dan lemah'];
        echo radio_('selsirkulasi',$SIRKULASI,$array_item,'');
        ?></td>
    </tr>
			  <tr>
        <td width="20%">Akral</td>
        <td><?php
        $array_item =['Hangat','Dingin'];
        echo radio_('selakral',$AKRAL,$array_item,'');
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
      <td colspan="3">Kesimpulan : <strong class="text-sm text-red"><div id="flacc_kesimpulan">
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
    
  <table class="table table-bordered table-hover" width="100%" id="nyeri_cpot">
    <tr>
        <td colspan="2">Untuk pasien tidak sadar (GCS<15) lakukan skrining dan asesmen menggunakan CPOT (Critical Care Observation Tool)</td>
				
    </tr>
		  <tr>
        <td width="20%">Skor CPOT</td>
				 <td><?php
     echo '<select name="selskor_cpot" id="selskor_cpot">';
      echo '<option value="">--Pilih Skor--</option>';
     for  ($i=0;$i<=10;$i++) :
			$sel = ($SKOR_CPOT!='' && $i==$SKOR_CPOT)?' selected':'';
      echo '<option value="'.$i.'"'.$sel.'>'.$i.'</option>';
     endfor;
     echo '</select> &nbsp; &nbsp; 0 = tidak nyeri; 1-3 = nyeri ringan; 4-6 = nyeri sedang; 7-9 = nyeri berat; 10 = nyeri sangat berat';
   
    ?></td>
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
        <td colspan="2"><strong>Skrining Nutrisional dengan MST (Malnutrition Screening Tool)</strong>
<table class="table table-bordered" width="100%">
          <tr>
                <td>No</td>
							  <td>Parameter</td>
                <td>Skor</td>
            </tr>
            <tr>
							  <td>1</td>
                <td>Apakah pasien mengalami penurunan berat badan yang tidak diinginkan dalam 6 bulan terakhir ? <br>
								<?php 
									
								$array_item=['Tidak ada penurunan berat badan'=>'0','Tidak yakin / tidak tahu / terasa baju lebih longgar'=>'2']; 
       					echo radio_keyval_simple_skoring_1('selgizi_1',$RESIKO_MALNUTRISI_1,$array_item,'required');
								echo '<br>Jika Ya, berapa penurunan berat badan tersebut<br>';
								
								
								$array_item=['1-5 Kg'=>'1','6-10 Kg'=>'2','11-15 Kg'=>'3','> 15 Kg'=>'4'];
							  echo radio_keyval_simple_skoring_1('selgizi_1',$RESIKO_MALNUTRISI_1,$array_item,'required');
							
									?>
							  </td>
                <td><span id="skor_malnutrisi_1"><?=get_skor($RESIKO_MALNUTRISI_1)?></span></td>
            </tr>
						<tr>
							  <td>2</td>
                <td>Apakah asupan makan berkurang karena penurunan nafsu makan/kesulitan menerima makanan ? 
									<?php $array_item=['Ya'=>'1','Tidak'=>'0']; 
       						echo radio_keyval_simple_skoring('selgizi_2',$RESIKO_MALNUTRISI_2,$array_item,'required');
									?>
							  </td>
							<td><span id="skor_malnutrisi_2"><?=$RESIKO_MALNUTRISI_2?></span></td>
            </tr>
						<tr>
							  <td>&nbsp;</td>
                <td>Total Skor</td>
                <td> <div id="total_skor_gizi"><?=$RESIKO_MALNUTRISI_SKOR?></div><input type="hidden" value="<?=$RESIKO_MALNUTRISI_SKOR?>" name="txtgizi_skor" id="txtgizi_skor"></td>
            </tr>
						<tr>
							  <td>3</td>
                <td>Pasien dengan diagnosa khusus, <?php $array_item=['Ya'=>'1','Tidak'=>'0']; 
       echo radio_keyval_simple_skoring('selgizi_3',$RESIKO_MALNUTRISI_3,$array_item,'required').'<br>';
							echo '<div id="diagkhusus_ya">';		
							$array_item = ['DM'=>'1','CKD'=>'2','CVA'=>'3','Jantung'=>'4','Kemoterapi'=>'5','Geriatri'=>'6','Imunitas menurun'=>'7'];
									echo checkbox_lain('seldiagkhusus',$RESIKO_MALNUTRISI_PENYAKIT,$array_item,'150','required','30'); 
									echo '</div>';
										?> <br>
								
										<strong class="text-sm text-red">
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
									$sel = get_skor($RESIKO_JATUH_1);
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
                <td><strong class="text-sm text-red"><div id="resiko_jatuh_skor">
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
<table class="table table-bordered table-hover" width="100%">
  <tbody>
		 <tr>
      <td colspan="4"><strong>Asesmen Risiko Dekubitus</strong></td>
    </tr>
    <tr>
      <td width="20%">Pasien menggunakan Kursi roda / bantuan</td>
      <td width="30%"> <?php
     $array_item=['Tidak'=>'0','Ya'=>'1']; 
    echo radio_keyval('seldekubitus_1',$RESIKO_DEKUBITUS_1,$array_item,'');
    ?></td>
      <td width="20%">Inkontinensia uri / alvi</td>
      <td width="30%"><?php
     $array_item=['Tidak'=>'0','Ya'=>'1']; 
    echo radio_keyval('seldekubitus_2',$RESIKO_DEKUBITUS_2,$array_item,'');
    ?></td>
    </tr>
    <tr>
      <td>Riwayat Luka dekubitus / saat ini ada dekubitus</td>
      <td><?php
     $array_item=['Tidak'=>'0','Ya'=>'1']; 
    echo radio_keyval('seldekubitus_3',$RESIKO_DEKUBITUS_3,$array_item,'');
    ?></td>
      <td>Usia >= 60 tahun</td>
      <td><?php
     $array_item=['Tidak'=>'0','Ya'=>'1']; 
    echo radio_keyval('seldekubitus_4',$RESIKO_DEKUBITUS_4,$array_item,'');
    ?></td>
    </tr>
		 <tr>
      <td>Ekstremitas dan badan tidak sesuai usia perkembangan (khusus pasien anak)</td>
      <td><?php
     $array_item=['Tidak'=>'0','Ya'=>'1']; 
    echo radio_keyval('seldekubitus_5',$RESIKO_DEKUBITUS_5,$array_item,'');
    ?></td>
      <td>Lokasi dekubitus saat ini</td>
      <td><?=text_('txtlokasi_dekubitus',$LOKASI_DEKUBITUS,'100','','[Lokasi Dekubitus]')?></td>
    </tr>
		 <tr>
      <td colspan="4">Jika salah satu jawaban "Ya" lakukan pencegahan risiko dekubitus </td>
    </tr>
  </tbody>
</table>
<table width="100%" class="table table-bordered table-hover">
  
    <tr>
      <td width="15%">Gelang Identitas dipasang oleh</td>
      <td width="35%"><?=text_('txtpemasang_gelang_identitas',@$PEMASANG_GELANG_IDENTITAS,'100','','[Gelang Identitas dipasang oleh]')?></td>
      <td width="15%">Warna Gelang</td>
      <td width="35%"><?php $array_item=['Biru Muda'=>'Biru Muda','Merah Muda'=>'Merah Muda']; 
    echo radio_keyval('selwarna_gelang_identitas',@$WARNA_GELANG_IDENTITAS,$array_item,''); ?></td>
    </tr>
    <tr>
      <td>Gelang penanda dipasang oleh</td>
      <td><?=text_('txtpemasang_gelang_penanda',@$PEMASANG_GELANG_PENANDA,'100','','[Gelang Penanda dipasang oleh]')?></td>
      <td>Warna Gelang</td>
      <td><?php $array_item=['Merah'=>'Merah','Kuning'=>'Kuning','Ungu'=>'Ungu']; 
    echo checkbox_('selwarna_gelang_penanda',@$WARNA_GELANG_PENANDA,$array_item,''); ?></td>
    </tr>
  
</table>	
<?php include (APPPATH."Views/rajal/forms/inc.perawat_penunjang_new.php"); ?>
<?php include (APPPATH."Views/rajal/forms/inc.askeb_1.php"); ?>
<table class="table table-bordered table-hover" width="100%">
  <tr>
    <td colspan="2" class="bg-teal">Evaluasi Tindakan Keperawatan saat pindah / pulang</td>
  </tr>
  <tr>
    <td width="20%">Tanggal dan Jam</td>
    <td><?php
  
    if (trim($TGL_EVALUASI)!='' AND $TGL_EVALUASI!='1970-01-01 07:00:00'){  $TGL_EVALUASI = $TGL_EVALUASI; } else { $TGL_EVALUASI = ''; }
     
       echo text_datetime('txttgl_evaluasi',$TGL_EVALUASI,'20','col-4','[Tanggal dan Jam]')
        ?></td>
  </tr>
	 <tr>
    <td colspan="2">Kondisi Pasien Sebelunm Pulang / Pindah dari IGD</td>
   
  </tr>
	<tr>
    <td width="20%"><strong>Subyektif</strong></td>
    <td><?=text_('txtkondisi_pasien',$KONDISI_PASIEN,'100','','[Kondisi Pasien]')?></td>
  </tr>
	 <tr>
    <td colspan="2"><strong>Obyektif</strong></td>
   
  </tr>
  <tr>
    <td width="20%">GCS</td>
    <td><?php
        echo text_simple_size('txtgcs_after',$GCS_AFTER,'20','','20');
        ?></td>
  </tr>
	 <tr>
        <td width="20%">Jalan Nafas</td>
        <td><?php
        $array_item =['Paten','Snoring','Gurgling','Stridor'];
        echo radio_('seljalan_nafas_after',$JALAN_NAFAS_AFTER,$array_item,'');
        ?></td>
    </tr>
    <tr>
        <td width="20%">Pernafasan</td>
        <td><?php
        $array_item =['Normal','Sesak cepat dan dangkal','Gasping','Tidak bernafas'];
        echo radio_('selpolanafas_after',$POLA_NAFAS_AFTER,$array_item,'');
        ?></td>
    </tr>
    <tr>
        <td width="20%">Sirkulasi</td>
        <td><?php
        $array_item =['Nadi kuat dan regular','Nadi tidak teraba','Nadi cepat dan lemah'];
        echo radio_('selsirkulasi_after',$SIRKULASI_AFTER,$array_item,'');
        ?></td>
    </tr>
			  <tr>
        <td width="20%">Akral</td>
        <td><?php
        $array_item =['Hangat','Dingin'];
        echo radio_('selakral_after',$AKRAL_AFTER,$array_item,'');
        ?></td>
    </tr>
	 </tr>
			  <tr>
        <td width="20%">Alat</td>
        <td><?php
        echo text_simple_size('txtalat_periksa',$ALAT_PERIKSA,'100','','20');
        ?></td>
    </tr>
<tr>
<td colspan="2">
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
	</td>
</tr>
  <tr>
    <td colspan="2"><table width="100%">
      <tr class="border-bottom">
        <td width="15%">Tekanan Darah</td>
        <td width="30%"><?php
				   echo text_awalan_satuan('txttekanan_darah_after',@$TEKANAN_DARAH_AFTER,'5','col-3','[Tekanan Darah Sistole]','Sistole','mmHg');
           echo text_awalan_satuan('txttekanan_darah_diastole_after',$TEKANAN_DARAH_DIASTOLE_AFTER,'5','col-3','[Tekanan Darah Diastole]','Diastole','mmHg');
       
          ?></td>
        <td width="15%">Suhu</td>
        <td width="30%"><?php
         echo text_number_satuan('txtsuhu_after',@$SUH_AFTER,'5','col-3','[Suhu]','<sup style="margin-top:0.7em">o</sup>C');
        ?>
         </td>
      </tr>
      <tr>
        <td>Nadi</td>
        <td><?php
         echo text_number_satuan('txtnadi_after',@$NADI_AFTER,'5','col-3','[Nadi]','x/menit');
     			$array_item = [ 'Reguler' => '1', 'Ireguler' => '0' ];
          echo radio_keyval( 'selnadi_note_after', $NADI_NOTE_AFTER, $array_item, '');
    
          ?></td>
        <td>SpO2</td>
        <td><?php
         echo text_number_satuan('txtspo2_after',@$SPO2_AFTER,'5','col-3','[SpO2]',' % ');
        ?></td>
      </tr>
      <tr>
        <td>RR</td>
        <td><?php
         echo text_number_satuan('txtrr_after',@$RR_AFTER,'5','col-3','[RR]','x/menit');
   
        ?></td>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
      </tr>
    </table>
		</td>	
	</tr>
</table>	
      <table width="100%" class="table table-bordered table-hover">
        <tbody>
          <tr>
            <td colspan="3">Early Warning System</td>
           
  </tr>
  <tr>
	<td>National EWS Score <?php
        echo text_simple_size('txtnational_ews_score',$NATIONAL_EWS_SCORE,'20','','[National EWS Score]');
        ?></td>
	<td>Pedriatic EWS Score <?php
        echo text_simple_size('txtpedriatic_ews_score',$PEDRIATIC_EWS_SCORE,'20','','[Pedriatic EWS Score]');
        ?></td>
	<td>Down Score <?php
        echo text_simple_size('txtdown_score',$DOWN_SCORE,'20','','[Down Score]');
        ?></td>	
	</tr>
	
</table>
<table width="100%" class="table table-bordered table-hover">
    <tr>
      <td width="50%"><strong>Asesmen</strong></td>
			  <td width="50%"><strong>Planning</strong></td>
      
    </tr>
    <tr>
    <td><?php
        echo textarea_('txtasesmen_after',$EVALUASI_A_AFTER,'500','ckeditor','[Asesmen]');
        ?></td>
      <td><?php
        echo textarea_('txtplanning_after',$EVALUASI_P_AFTER,'500','ckeditor','[Planning]');
        ?></td>
    </tr>

</table>
  <table class="table table-bordered table-hover" width="100%">
  <tbody>
    <tr>
      <td width="20%">Transportasi Pulang</td>
      <td><?php 
				$array_item = ['Kendaraan Pribadi'=>'Kendaraan Pribadi','Ambulance'=>'Ambulance','Kendaraan Jenazah'=>'Kendaraan Jenazah','Lainnya'=>'Lainnya'];
				echo radio_with_text('transportasi_pulang',$TRANSPORTASI_PULANG,$array_item,'')?></td>
    </tr>
  </tbody>
</table>
<table width="100%" class="table table-bordered table-hover">
  <tbody>
    <tr>
      <td width="20%">Pendidikan kesehatan pasien pulang</td>
      <td width="80%">
		 <?php 
				$array_item = ['Pola makan/minum dan diet'=>'1','Cara konsumsi obat oral'=>'2','Obat non oral'=>'3','Personal hygiene dan perawatan luka'=>'4'];
				echo checkbox_lain('seledukasi',$EDUKASI_PASIEN,$array_item,'150','','30'); 
			?>		
</td>
    </tr>
    <tr>
      <td>Berkas yang dibawakan saat pulang / pindah</td>
      <td>
			<?php 
				$array_item = ['Hasil Laboratorium'=>'1','Rontgen/USG/CT Scan/MRI'=>'2','Surat Kontrol'=>'3','Surat Ket. Sakit'=>'4'];
				echo checkbox_lain('selberkas',$BERKAS_DIBAWA,$array_item,'150','','30'); 
				
			?>	
			</td>
    </tr>
	
  </tbody>
</table>
