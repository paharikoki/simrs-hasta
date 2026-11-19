<table class="table table-bordered" width="100%">
		<tr class="bg-teal">
			<td width="20%">DIISI OLEH AHLI GIZI</td>
			<td width="20%">Tanggal : <?=text_datetime('txttgl_periksa',$jam_mulai,'20','required col-sm-10','[Tanggal & Jam Periksa]') ?></td>
			<td>Pemeriksa : <br><!-- <input name="idperawat" type="text" id="idperawat" value="" size="20" maxlength="100" /> -->
			<select name="perawat" id="perawat" class="required">
                 <?php
								 $qd = $this->mpenunjang->ahligizi_x_diagnosis($idxdaftar,$koderm);
								
								 $cekrow = $qd->getNumRows();
								 foreach ($qd->getResultArray() as $rd);
								 if ($cekrow > 0 ) {
								     if (trim($rd['CREATED_BY'])=='0' && session()->get('idprofesi')=='9') {
									    echo '<option value="'.session()->get('idp').'">'.session()->get('nama').'</option>';
									 } else if (trim($rd['CREATED_BY'])!='0') {
										 	echo '<option value="'.$rd['CREATED_BY'].'">'.$this->simrs->get_nama_karyawan($rd['CREATED_BY']).'</option>'; 
									 } 
									 
								  } else if ($cekrow==0 ) {
								    if (session()->get('idprofesi')=='9' OR session()->get('levelid')=='1') { 
								    echo '<option value="'.session()->get('idp').'">'.session()->get('nama').'</option>';
									  } else {
									   echo '<option value="0">Belum Ada Ahli Gizi Yang Menangani</option>';
									  }
								  }
								 ?>
     </select>
            
			</td>
		</tr>	 
</table>	
<table width="100%" class="table table-bordered table-hover">
  <tbody>
   <tr>
      <td class="bg-teal" colspan="4">Skrining Lanjutan</td>
     
    </tr>
		<tr>
      <td colspan="4">Diagnosis Medis</td>
     
    </tr>
    <tr>
      <td width="20%">Risiko Malnutrisi berdasarkan hasil skrining gizi oleh perawat, kondisi pasien termasuk kategori</td>
      <td><?php 
        $array_item=['Risiko Ringan (Nilai MST 0-1)'=>'1','Risiko Ringan (Nilai MST >= 2-3)'=>'2','Risiko Ringan (Nilai MST 4-5)'=>'3']; 
        echo radio_keyval('selrisiko_malnutri',$RESIKO_MALNUTRISI,$array_item,''); ?></td>
		</tr>
		   <tr>
      <td width="20%">Pasien mempunyai diagnosis khusus</td>
      <td><?=radio_ya_tidak_1('seldiag',$DIAGNOSA,'')?></td>
		</tr>
		   <tr>
      <td width="20%">Alergi Makanan</td>
      <td><?php 
        $array_item=['0'=>'Tidak','1'=>'Ya']; 
        echo radio_with_text('alergi_makanan',$ALERGI_MAKANAN,$array_item,'required'); ?></td>
		</tr>
		   <tr>
      <td width="20%">Perkripsi Diet</td>
      <td><?php 
        $array_item=['Makanan biasa'=>'1','Diet Khusus'=>'2']; 
        echo radio_keyval('selperkripsi',$PERKRIPSI_DIET,$array_item,''); ?></td>
		</tr>
    
  </tbody>
</table>
<table width="100%" class="table table-bordered table-hover">
  <tbody>
    <tr>
      <td align="center" class="bg-teal">Antropometri</td>
    </tr>
    <tr>
      <td>
			<table width="100%" class="table table-bordered table-hover">
  <tbody>
    <tr>
      <td width="15%">BB saat ini</td>
      <td width="35%"><?=text_simple_size('txtbb',$BB,'10','required','20')?> Kg</td>
      <td width="15%">LLA/U</td>
      <td width="35%"><?=text_simple_size('txtbbu',$BBU,'10','','20')?></td>
    </tr>
    <tr>
      <td width="15%">BBI</td>
      <td width="35%"><?=text_simple_size('txtbbi',$BBI,'10','required','20')?> Kg</td>
      <td width="15%">IMT/U</td>
      <td width="35%"><?=text_simple_size('txttbu',$TBU,'10','','20')?></td>
    </tr>
    <tr>
      <td width="15%">TB/PB</td>
      <td width="35%"><?=text_simple_size('txttb',$TB,'10','required','20')?> cm</td>
      <td width="15%">BB/TB</td>
      <td width="35%"><?=text_simple_size('txtbb_tb',$BB_TB,'10','','20')?></td>
    </tr>
    <tr>
      <td width="15%">IMT</td>
      <td width="35%"><?=text_simple_size('txtimt',$IMT,'10','required','20')?> Kg/m<sup>2</sup></td>
      <td width="15%">Tinggi Lutut</td>
      <td width="35%"><?=text_simple_size('txttinggi_lutut',$TINGGI_LUTUT,'10','','20')?></td>
    </tr>
    <tr>
      <td width="15%">LLA</td>
      <td width="35%"><?=text_simple_size('txtlla',$LLA,'10','','20')?></td>
      <td width="15%">Status Gizi</td>
      <td width="35%"><?=text_simple_size('txtstatus_gizi',$STATUS_GIZI,'50','required','20')?></td>
    </tr>
  </tbody>
</table>
			</td>
    </tr>
    <tr>
      <td align="center" class="bg-teal">Biokimia / Laboratorium</td>
    </tr>
    <tr>
      <td align="center"><?=textarea_('txtlab',$LABORATORIUM,'255','ckeditor','[Biokimia/Laboratorium]')?></td>
    </tr>
  </tbody>
</table>
<table width="100%" class="table table-bordered table-hover">
    <tr>
      <td colspan="2" align="center" class="bg-teal">Klinis ( Riwayat Penyakit dan Fisik Klinis )</td>
    </tr>
    <tr>
      <td width="15%">Keluhan</td>
      <td><?=textarea_('txtkeluhan_utama',$KELUHAN_UTAMA,'500','ckeditor required','[Keluhan]')?></td>
    </tr>
    <tr>
      <td width="15%">Riwayat Penyakit</td>
      <td><?=textarea_('txtriwayat_penyakit',$RIWAYAT_PENYAKIT,'500','ckeditor required','[Riwayat Penyakit]')?></td>
    </tr>
		 <tr>
      <td width="15%">Kondisi Umum</td>
      <td><?=textarea_('txtkondisi_umum',$KONDISI_UMUM,'500','ckeditor','[Kondisi Umum]')?></td>
    </tr>
 </table>
<table width="100%" class="table table-bordered table-hover">
    <tr>
			<td width="15%">Nadi</td>
      <td width="35%"><?=text_simple_size('txtnadi',$NADI,'10','required','20')?> x/menit </td>
      
      <td width="15%">Tensi</td>
			<td width="35%"><?php
			
          echo 'Sistole : '.text_simple_size( 'txttekanan_darah', $TENSI, '10', 'required', '[Tekanan Darah Sistole]').' mmHg <br>';
					echo 'Diastole : '.text_simple_size( 'txttekanan_darah_diastole',  $TENSI_DIASTOLE, '10', 'required', '[Tekanan Darah Diastole]').' mmHg <br>';	
          ?>
			</td>
    </tr>
		<tr>
		<td>Suhu</td>
     	<td><?=text_simple_size('txtsuhu',$SUHU,'10','','20')?> <sup>o</sup>C</td>
      <td>Pernafasan</td>
			<td><?=text_simple_size('txtpernafasan',$PERNAFASAN,'10','required','20')?> </td>
		</tr>
	<tr>
		<td width="15%">Masalah Saluran Cerna</td>
      <td colspan="3">
				<?php
	$array_item=['Mual / Muntah'=>'1','Sulit Menelan'=>'2','Diare / Sembelit'=>'3','Penurunan nafsu makan'=>'4','Sulit Mengunyah'=>'5']; 
	echo checkbox_lain('selmasalah_cerna',$MASALAH_SALURAN_CERNA,$array_item,'100','','30');
				?>
			</td>
		
		</tr>
</table>	
<table width="100%" class="table table-bordered table-hover">
  <tbody>
    <tr>
      <td colspan="2" align="center" class="bg-teal">Riwayat Gizi</td>
    </tr>
    <tr>
      <td width="15%">Pola makan sehari</td>
      <td><?=text_('txtpola_makan',$POLA_MAKAN,'100','','[Pola Makan Sehari]')?></td>
    </tr>
    <tr>
      <td width="15%">Konsumsi</td>
      <td><table width="100%" class="table">
  <tbody>
    <tr>
      <td width="15%">Lauk Hewani</td>
      <td width="35%"><?php 
				$array_item = ['TP'=>'TP','J'=>'J','S'=>'S','Lainnya'=>'Lainnya'];
				echo radio_with_text('konsumsi_hewani',$KONSUMSI_HEWANI,$array_item,''); ?></td>
      <td width="15%">Lauk Nabati</td>
      <td width="35%"><?php 
					$array_item = ['TP'=>'TP','J'=>'J','S'=>'S','Lainnya'=>'Lainnya'];
				echo radio_with_text('konsumsi_nabati',$KONSUMSI_NABATI,$array_item,''); ?></td>
			
    </tr>
    <tr>
      <td>Sayur</td>
      <td><?php 
				$array_item = ['TP'=>'TP','J'=>'J','S'=>'S','Lainnya'=>'Lainnya'];
				echo radio_with_text('konsumsi_sayur',$KONSUMSI_SAYUR,$array_item,''); ?></td>
      <td>Buah</td>
      <td><?php 
					$array_item = ['TP'=>'TP','J'=>'J','S'=>'S','Lainnya'=>'Lainnya'];
				echo radio_with_text('konsumsi_buah',$KONSUMSI_BUAH,$array_item,''); ?></td>
    </tr>
		 <tr>
      <td>Makanan Pokok</td>
      <td><?php 
				$array_item = ['TP'=>'TP','J'=>'J','S'=>'S','Lainnya'=>'Lainnya'];
				echo radio_with_text('konsumsi_makanan_pokok',$KONSUMSI_MAKANAN_POKOK,$array_item,''); ?></td>
      <td>Camilan</td>
      <td><?=text_('txtkonsumsi_camilan',$KONSUMSI_CAMILAN,'255','','[Konsumsi Camilan]')?></td>
    </tr>
  </tbody>
</table>
</td>
    </tr>
   
    <tr>
      <td>Cara pemasakan</td>
      <td><?php
            $array_item = ['Tumis'=>'1','Goreng'=>'2','Santan'=>'3','Kukus'=>'4','Sayur bening/asam'=>'4'];
            echo checkbox_1('selcara_pemasakan',$CARA_PEMASAKAN,$array_item,'');
      ?></td>
    </tr>
    <tr>
      <td>Food suplemen</td>
      <td><?=text_('txtfood_suplemen',$FOOD_SUPLEMEN,'200','','[Food Suplemen ]')?></td>
    </tr>
    <tr>
      <td>Food additive</td>
      <td><?php
      $array_item = ['Penyedap rasa'=>'1','Pewarna Makanan'=>'2','Pemanis Buatan'=>'3'];
      echo checkbox_1('selfood_additive',$FOOD_ADDITIVE,$array_item,'');
      
      ?></td>
    </tr>
    <tr>
      <td>Alergi</td>
      <td><?php 
        $array_item=['0'=>'Tidak','1'=>'Ya, Bahan Allergen']; 
        echo radio_with_text('alergi',$RIWAYAT_ALERGI,$array_item,'required'); ?></td>
    </tr>
    <tr>
      <td>Kebiasaan olah raga</td>
      <td><?=text_('txtkebiasaan_olahraga',$KEBIASAAN_OLAHRAGA,'255','','[Kebiasaan olah raga]')?> Berapa kali / minggu, jelaskan juga lama waktunya ( berapa menit / jam )</td>
    </tr>
		<tr>
      <td>Riwayat Konsultasi Gizi</td>
      <td> <?php
		$array_item=['Belum Pernah'=>'0','Pernah'=>'1']; 
        echo radio_keyval('selriwayat_gizi',$DIAGNOSA,$array_item,''); ?></td>
    </tr>
    <tr>
      <td>Keterangan lain-lain</td>
      <td><?=text_('txtlainlain',$LAIN_LAIN,'255','','[Keterangan lain-lain]')?></td>
    </tr>
  </tbody>
</table>
<table width="100%" class="table table-bordered table-hover">
  <tbody>
    <tr>
      <td colspan="2" align="center" class="bg-teal">Sosial Ekonomi</td>
    </tr>
    <tr>
      <td width="15%">Tinggal Bersama</td>
      <td><?php 
							$array_item = ['Anak'=>'1','Orang Tua'=>'2','Sendiri'=>'3','Suami/Istri'=>'4','Saudara'=>'5'];
							echo radio_keyval('selmasalah_ekonomi1',$SOSIAL_EKONOMI_1,$array_item,'required');
							?></td>
    </tr>
    <tr>
      <td width="15%">Pekerjaan</td>
      <td><?php
	$array_item= ['Petani'=>'1','PNS/ASN'=>'2','TNI/POLRI'=>'3','Pegawai Swasta'=>'4','Wiraswasta'=>'5','Buruh'=>'6','Pensiunan'=>'7','Tidak/Belum Bekerja'=>'8'];
		echo checkbox_lain('selmasalah_ekonomi2',$SOSIAL_EKONOMI_2,$array_item,'100','','30');
				?></td>
    </tr>
  </tbody>
</table>
<?php include (APPPATH."Views/ranap/forms/inc.diag_gizi.php");?>
<table width="100%" class="table table-bordered table-hover">

    <tr>
      <td colspan="2" align="center" class="bg-teal">Rencana Intervensi</td>
    </tr>
    <tr>
      <td width="15%">Tujuan Diet</td>
      <td><?php
      $array_item = ['Memberikan asupan makanan yang adekuat sesuai kondisi dan kemampuan pasien untuk mendukung proses penyembuhan'=>'1',
      'Meningkatkan intake makan pasien per oral untuk memenuhi kebutuhan nutrisi harian'=>'2'];
      echo checkbox_lain_br('seltujuan_diet',$TUJUAN_DIET,$array_item,'200','required','30'); 
      ?></td>
    </tr>
    <tr>
      <td>Prinsip Diet</td>
      <td>
        <table class="table table-bordered table-hover" width="100%">
          <tr>  
            <td width="15%">Diet</td>
            <td width="35%"><?=text_('txtprinsip1',$PRINSIP_DIET_1,'200','','[Diet]')?></td>
            <td width="15%">Karbohidrat</td>
            <td width="35%"><?php
            $array_item = ['Rendah'=>'1','Cukup'=>'2','Tinggi'=>'3'];
            echo radio_keyval('selprinsip2',$PRINSIP_DIET_2,$array_item,''); 
            ?></td>
          </tr>
          <tr>  
            <td>Protein</td>
            <td><?php
            $array_item = ['Rendah'=>'1','Cukup'=>'2','Tinggi'=>'3'];
            echo radio_keyval('selprinsip3',$PRINSIP_DIET_3,$array_item,''); 
            ?></td>
            <td>Lemak</td>
            <td><?php
            $array_item = ['Rendah'=>'1','Cukup'=>'2','Tinggi'=>'3'];
            echo radio_keyval('selprinsip4',$PRINSIP_DIET_4,$array_item,''); 
            ?></td>
          </tr>
          <tr>  
            <td>Natrium</td>
            <td><?php
            $array_item = ['Rendah'=>'1','Cukup'=>'2','Tinggi'=>'3'];
            echo radio_keyval('selprinsip5',$PRINSIP_DIET_5,$array_item,''); 
            ?></td>
            <td >Vitamin & Mineral</td>
            <td><?php
            $array_item = ['Cukup'=>'Cukup','Dibatasi'=>'Dibatasi'];
            echo radio_with_text('prinsip6',$PRINSIP_DIET_6,$array_item,''); 
            ?></td>
          </tr>
          <tr>  
            <td>Cairan</td>
            <td><?php
           $array_item = ['Cukup'=>'Cukup','Dibatasi'=>'Dibatasi'];
            echo radio_with_text('prinsip7',$PRINSIP_DIET_7,$array_item,''); 
            ?></td>
            <td></td>
            <td></td>
          </tr>
        </table>    
      </td>
    </tr>
    
		 <tr>
      <td>Rencana Terapi Gizi</td>
      <td>
        <table class="table table-bordered table-hover" width="100%">
          <tr>
            <td width="15%">Total Energi Expediture</td>
            <td width="35%"><?=text_simple_size('txtterapi_diet1',$TERAPI_DIET_1,'20','','20')?> kkal/hari</td>
          </tr>
          <tr>
            <td colspan="2">
                  <table class="table table-bordered table-hover" width="100%">
                    <tr class="text-bold">
                      <td width="20%">Zat Gizi</td>
                      <td width="30%">Kebutuhan (%)</td>
                      <td width="20%">gr/hari</td>
                    </tr>
                    <tr>
                      <td>Karbohidrat</td>
                      <td><?=text_('txtterapi_diet2_1',@$_terapi_diet2[0],'255','','[Kebutuhan (%)]')?></td>
                      <td><?=text_('txtterapi_diet2_2',@$_terapi_diet2[1],'255','','[gr/hari]')?></td>
                    </tr>
                    <tr>
                      <td>Protein</td>
                      <td><?=text_('txtterapi_diet3_1',@$_terapi_diet3[0],'255','','[Kebutuhan (%)]')?></td>
                      <td><?=text_('txtterapi_diet3_2',@$_terapi_diet3[1],'255','','[gr/hari]')?></td>
                    </tr>
                    <tr>
                      <td>Lemak</td>
                      <td><?=text_('txtterapi_diet4_1',@$_terapi_diet4[0],'255','','[Kebutuhan (%)]')?></td>
                      <td><?=text_('txtterapi_diet4_2',@$_terapi_diet4[1],'255','','[gr/hari]')?></td>
                    </tr>
                  </table>
            </td>
           
          </tr>
          <tr>
            <td width="15%">Natrium</td>
            <td width="35%"><?=text_simple_size('txtterapi_diet5',$TERAPI_DIET_5,'20','','20')?> mg/hr</td>
          </tr>
          <tr>
            <td width="15%">Cairan</td>
            <td width="35%"><?=text_simple_size('txtterapi_diet6',$TERAPI_DIET_6,'20','','20')?> L/hr</td>
          </tr>
          <tr>
            <td width="15%">Serat</td>
            <td width="35%"><?=text_simple_size('txtterapi_diet7',$TERAPI_DIET_7,'20','','20')?> g/hr</td>
          </tr>
        </table>
      </td>
    </tr>
		<tr>
      <td>Perubahan Diet</td>
      <td><?=textarea_('txtperubahan_diet',$PERUBAHAN_DIET,'255','ckeditor','[Perubahan Diet]')?></td>
    </tr>

</table>
<table width="100%" class="table table-bordered table-hover">
  <tbody>
    <tr>
      <td align="center" class="bg-teal" colspan="2">Rencana Monitoring dan Evaluasi</td>
    </tr>
    <tr>
      <td width="20%">Rencana Tindak Lanjut</td>
      <td width="80%"><?php
      $array_item = ['Pasien mampu mengasup > 80% diet yang diberikan dari rumah sakit'=>'1'];
      echo checkbox_lain_br('seltindak_lanjut',$RENCANA_TINDAK_LANJUT,$array_item,'200','required','30');
      
      ?></td>
    </tr>
    <tr>
      <td>Konsultasi</td>
      <td><?php
      $array_item = ['t Jantung'=>'1','Diabetes Melitius'=>'2','Rendah Protein'=>'3','Rendah Purin'=>'4','Rendah Garam'=>'5','Rendah Lemak'=>'6'];
      echo checkbox_lain('selkonsultasi',$MATERI_KONSULTASI,$array_item,'200','','30');
      
      ?></td>
    </tr>
    <tr>
    <td>Monitoring dan Evaluasi</td>
    <td>
    <table width="100%" class="table table-bordered table-striped">
         <tr class="text-bold">
          <td width="20%">Ket</td>
          <td width="15%">Monev 1 </td>
          <td width="15%">Monev 2</td>
          <td width="15%">Monev 3 </td>
          <td width="15%">Monev 4</td>
          <td width="15%">Monev 5</td>
         </tr>
          <tr>
            <td width="20%">Intake Diet</td>
            <td><?=text_('txtmonev1_1',@$_monev1[0],'255','','[Monev 1]')?></td>
            <td><?=text_('txtmonev1_2',@$_monev1[1],'255','','[Monev 2]')?></td>
            <td><?=text_('txtmonev1_3',@$_monev1[2],'255','','[Monev 3]')?></td>
            <td><?=text_('txtmonev1_4',@$_monev1[3],'255','','[Monev 4]')?></td>
            <td><?=text_('txtmonev1_5',@$_monev1[4],'255','','[Monev 5]')?></td>
          </tr>
          <tr>
            <td width="20%">Karbohidrat</td>
            <td><?=text_('txtmonev2_1',@$_monev2[0],'255','','[Monev 1]')?></td>
            <td><?=text_('txtmonev2_2',@$_monev2[1],'50','','[Monev 2]')?></td>
            <td><?=text_('txtmonev2_3',@$_monev2[2],'50','','[Monev 3]')?></td>
            <td><?=text_('txtmonev2_4',@$_monev2[3],'50','','[Monev 4]')?></td>
            <td><?=text_('txtmonev2_5',@$_monev2[4],'50','','[Monev 5]')?></td>
          
          </tr>
          <tr>
            <td width="20%">Protein</td>
            <td><?=text_('txtmonev3_1',@$_monev3[0],'50','','[Monev 1]')?></td>
            <td><?=text_('txtmonev3_2',@$_monev3[1],'50','','[Monev 2]')?></td>
            <td><?=text_('txtmonev3_3',@$_monev3[2],'50','','[Monev 3]')?></td>
            <td><?=text_('txtmonev3_4',@$_monev3[3],'50','','[Monev 4]')?></td>
            <td><?=text_('txtmonev3_5',@$_monev3[4],'50','','[Monev 5]')?></td>
          
          </tr>
          <tr>
            <td width="20%">Lemak</td>
            <td><?=text_('txtmonev4_1',@$_monev4[0],'50','','[Monev 1]')?></td>
            <td><?=text_('txtmonev4_2',@$_monev4[1],'50','','[Monev 2]')?></td>
            <td><?=text_('txtmonev4_3',@$_monev4[2],'50','','[Monev 3]')?></td>
            <td><?=text_('txtmonev4_4',@$_monev4[3],'50','','[Monev 4]')?></td>
            <td><?=text_('txtmonev4_5',@$_monev4[4],'50','','[Monev 5]')?></td>
          
          </tr>
          <tr>
            <td width="20%">GD</td>
            <td><?=text_('txtmonev5_1',@$_monev5[0],'50','','[Monev 1]')?></td>
            <td><?=text_('txtmonev5_2',@$_monev5[1],'50','','[Monev 2]')?></td>
            <td><?=text_('txtmonev5_3',@$_monev5[2],'50','','[Monev 3]')?></td>
            <td><?=text_('txtmonev5_4',@$_monev5[3],'50','','[Monev 4]')?></td>
            <td><?=text_('txtmonev5_5',@$_monev5[4],'50','','[Monev 5]')?></td>
          </tr>
          <tr>
            <td width="20%">Tekanan Darah</td>
            <td><?=text_('txtmonev6_1',@$_monev6[0],'50','','[Monev 1]')?></td>
            <td><?=text_('txtmonev6_2',@$_monev6[1],'50','','[Monev 2]')?></td>
            <td><?=text_('txtmonev6_3',@$_monev6[2],'50','','[Monev 3]')?></td>
            <td><?=text_('txtmonev6_4',@$_monev6[3],'50','','[Monev 4]')?></td>
            <td><?=text_('txtmonev6_5',@$_monev6[4],'50','','[Monev 5]')?></td>
          
          </tr>
          <tr>
            <td width="20%">Lain-lain 
              <?=text_simple_size('txtmonev_lain',$MONEV_LAIN,'100','','20')?>
            </td>
            <td><?=text_('txtmonevlain_1',@$_monevlain1[0],'50','','[Monev 1]')?></td>
            <td><?=text_('txtmonevlain_2',@$_monevlain1[1],'50','','[Monev 2]')?></td>
            <td><?=text_('txtmonevlain_3',@$_monevlain1[2],'50','','[Monev 3]')?></td>
            <td><?=text_('txtmonevlain_4',@$_monevlain1[3],'50','','[Monev 4]')?></td>
            <td><?=text_('txtmonevlain_5',@$_monevlain1[4],'50','','[Monev 5]')?></td>
          
          </tr>
    

        </table>
			
		</td>
    
    </tr>
  </tbody>
</table>
