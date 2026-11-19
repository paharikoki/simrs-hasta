<h5 class="pt-3 border-bottom">Asesmen Kebidanan Rawat Jalan</h5>
<table class="table table-bordered" width="100%">
		<tr class="bg-teal">
			<td width="20%">DIISI OLEH BIDAN</td>
			<td>Tanggal : <input name="txttgl_periksa" type="text" id="txttgl_periksa" value="<?=$tanggal_diag?>" size="10" maxlength="10" /> 
			Jam : <input name="start_daftar" type="text" id="start_daftar" value="<?=$jam_mulai?>" size="10" maxlength="10" />
			Pemeriksa : <!-- <input name="idperawat" type="text" id="idperawat" value="" size="20" maxlength="100" /> -->
			<select name="perawat" id="perawat" class="required">
                  <?php
								 $qd = $this->mrajal->perawat_x_diagnosis($idxdaftar);
								
								 $cekrow = $qd->getNumRows();
								 foreach ($qd->getResultArray() as $rd);
								 if ($cekrow > 0 ) {
								     if (trim($rd['created_by'])=='0' && $this->session->userdata('jenis_user')=='Perawat') {
									    echo '<option value="'.session()->get('idp').'">'.$this->session->userdata('user_fullname').'</option>';
									 } else if (trim($rd['created_by'])!='0') {
											$qk = $this->mrajal->get_user_id($rd['created_by']);
											$rk = $qk->getResultArray(); 
											$titel = ($rk[0]['titel']!='')?$rk[0]['titel']:'';
											$gelar = ($rk[0]['gelar']!='')?$rk[0]['gelar']:'';
									  echo '<option value="'.$rd['created_by'].'">'.$titel.' '.$rk[0]['nama'].' '.$gelar.'</option>'; 
									 } /*else if (trim($rd['NIP_PERAWAT'])=='0' && $this->session->userdata('jenis_user')!='2') {
									  echo '<option value="0">Belum Ada Perawat Yang Menangani</option>';
									 } else if (trim($rd['NIP_PERAWAT'])!='0' && $this->session->userdata('jenis_user')=='2') {
									  echo '<option value="'.$rd['NIP_PERAWAT'].'">'.$rd['nama'].' </option>'; 
									 } */
									 
								  } else if ($cekrow==0 ) {
								    if ($this->session->userdata('jenis_user')=='Perawat') { 
								    echo '<option value="'.session()->get('idp').'">'.$this->session->userdata('user_fullname').'</option>';
									  } else {
									   echo '<option value="0">Belum Ada Perawat Yang Menangani</option>';
									  }
								  }
								 ?>
                            </select>
            
			</td>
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
  <table class="table table-bordered table-hover" width="100%">
    <tr>
    <td valign="top" width="20%">Status Kehamilan </td>
    <td valign="top"><?php
	  $_arryes = array('0'=>'Tidak Hamil','1'=>'Hamil');
	  foreach ($_arryes as $key=>$val) :
	  
	 echo '<label class="radio-inline font-weight-normal"><input type="radio" name="selstatus_hamil" id="selstatus_hamil" value="'.$key.'" class="simple" data-skor="'.$key.'"'.get_checked(@$STATUS_HAMIL,$key).'>'.$val.' &nbsp;</label>';
	  endforeach;
	  ?>
    <div id="hamil_ya">
        G. <?php
        echo text_simple_size('txtgravida',$HAMIL_G,'200','','30');
        ?> &nbsp;   &nbsp;
        P. <?php
        echo text_simple_size('txtpenanda',$HAMIL_P,'200','','30');
        ?>  &nbsp;  &nbsp;
        Ab. <?php
        echo text_simple_size('txtabortus',$HAMIL_AB,'200','','30');
        ?>  &nbsp;  &nbsp; <br><br>
Usia Kehamilan <?php
        echo text_simple_size('txtusia_kehamilan',$USIA_KEHAMILAN,'5','','10');
        ?> 
mgg, &nbsp; &nbsp; 
HPHT <?php
        echo text_simple_size('txthpht',$HPHT,'200','','30');
        ?>  &nbsp;  
    </div></td>
  </tr>
    </table>
    <table class="table table-bordered table-hover" width="100%">
    <tr>
        <td colspan="2" class="bg-teal">Pemeriksaan Fisik</td>
    </tr>
    <tr>
        <td colspan="2">Tanda-tanda Vital</td>
      
    </tr>
    <tr>
        <td width="20%">GCS</td>
        <td><?php
        echo text_simple_size('txtgcs',$GCS,'20','required','20');
        ?></td>
    </tr>
    <tr>
        <td colspan="2">
            <table width="100%">
                <tr class="border-bottom">
                    <td width="15%">Tekanan Darah</td>
                    <td width="30%"><?php
        echo text_simple_size('txttekanan_darah',$TEKANAN_DARAH,'20','','[Tekanan Darah]');
        ?> mmHg</td>
                    <td width="15%">Berat Badan</td>
                    <td width="30%"><?php
											
        echo text_number('txtbb',$BERAT_BADAN,'20','','[Berat Badan]');
        ?> kg</td>
                </tr>
                <tr>
                    <td>Nadi</td>
                    <td><?php
        echo text_simple_size('txtnadi',$NADI,'20','required','[Nadi]');
        ?> x/menit</td>
                    <td>Tinggi Badan</td>
                    <td><?php
        echo text_number('txttb',$TINGGI_BADAN,'20','','[Tinggi Badan]');
        ?> cm</td>
                </tr>
                <tr>
                    <td>Suhu</td>
                    <td><?php
        echo text_simple_size('txtsuhu',$SUHU,'20','required','[Suhu]');
        ?> <sup>&deg;</sup>C</td>
                    <td>IMT</td>
                    <td><?php
        echo text_number('txtimt',$IMT,'20','','[IMT]');
        ?></td>
                </tr>
                <tr>
                    <td>RR</td>
                    <td><?php
        echo text_simple_size('txtrr',$PERNAFASAN,'20','','[RR]');
        ?> x/menit</td>
                    <td>SpO2</td>
                    <td><?php
        echo text_simple_size('txtspo2',$SPO2,'20','required','[SpO2]');
        ?> %</td>
                </tr>
            </table>
        </td>
        
    </tr>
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
        </table>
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
    <table class="table table-bordered table-hover" width="100%">
    <tr>
        <td class="bg-teal" width="50%">Lain-lain</td>
			<td class="bg-teal"  width="50%">Pemeriksaan Penunjang</td>
    </tr>
    <tr>
        <td ><?php
        echo textarea_('txtlainlain',$LAIN_LAIN,'500','','[Lain-lain]');
        ?></td>
			 <td><?php
        echo textarea_('txtpenunjang',$PEMERIKSAAN_PENUNJANG,'500','','[Pemeriksaan Penunjang]');
        ?></td>
    </tr>
    </table>

<?php include (APPPATH."Views/rajal/forms/inc.askep_1.php"); ?>
<table width="100%" class="table table-bordered table-hover">
  <tbody>
    <tr>
      <td width="20%">Pendidikan kesehatan pasien pulang</td>
      <td width="80%">
		 <?php 
				$array_item = ['Pola makan/minum dan diet'=>'1','Cara konsumsi obat oral'=>'2','Obat non oral'=>'3','Personal hygiene dan perawatan luka'=>'4'];
				echo checkbox_lain('seledukasi',$EDUKASI_PASIEN,$array_item,'150','required','30'); 
			?>		
</td>
    </tr>
    <tr>
      <td>Berkas yang dibawakan saat pulang / pindah</td>
      <td>
			<?php 
				$array_item = ['Hasil Laboratorium'=>'1','Rontgen/USG/CT Scan/MRI'=>'2','Surat Kontrol'=>'3','Surat Ket. Sakit'=>'4'];
				echo checkbox_lain('selberkas',$BERKAS_DIBAWA,$array_item,'150','required','30'); 
				echo '<br><p>Keterangan Berkas : &nbsp; ';
				echo text_simple_size('txtketberkas',$BERKAS_KETERANGAN,'255','','50');
				echo '</p>';
			?>	
			</td>
    </tr>
  </tbody>
</table>
