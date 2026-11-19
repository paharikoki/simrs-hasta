<table class="table table-bordered" width="100%">
		<tr class="bg-teal">
			<td width="20%">DIISI OLEH AHLI GIZI</td>
			<td>Tanggal : <?=text_datetime('txttgl_periksa',$jam_mulai,'20','required col-sm-10','[Tanggal & Jam Periksa]') ?></td> 
		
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
      <td width="15%">Diagnosa</td>
      <td width="35%"><?=text_('txtdiag',$DIAGNOSA,'255','','[Diagnosa Dokter]')?>
                  <?=hidden_('txtdiag_code','')?>
      </td>
			 <td width="15%">Dokter</td>
      <td  width="35%"><?php echo $this->simrs->get_alldokter($KDDOKTER,'')?></td>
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
      <td width="15%">BB/U</td>
      <td width="35%"><?=text_simple_size('txtbbu',$BBU,'10','','20')?></td>
    </tr>
    <tr>
      <td width="15%">BBI</td>
      <td width="35%"><?=text_simple_size('txtbbi',$BBI,'10','required','20')?> Kg</td>
      <td width="15%">TB/U</td>
      <td width="35%"><?=text_simple_size('txttbu',$TBU,'10','','20')?></td>
    </tr>
    <tr>
      <td width="15%">TB</td>
      <td width="35%"><?=text_simple_size('txttb',$TB,'10','required','20')?> cm</td>
      <td width="15%">BB/TB</td>
      <td width="35%"><?=text_simple_size('txtbb_tb',$BB_TB,'10','','20')?></td>
    </tr>
    <tr>
      <td width="15%">IMT</td>
      <td width="35%"><?=text_simple_size('txtimt',$IMT,'10','required','20')?> Kg/m<sup>2</sup></td>
      <td width="15%">Status Gizi</td>
      <td width="35%"><?=text_simple_size('txtstatus_gizi',$STATUS_GIZI,'50','required','20')?></td>
    </tr>
    <tr>
      <td width="15%">LLA</td>
      <td width="35%"><?=text_simple_size('txtlla',$LLA,'10','','20')?></td>
      <td width="15%">&nbsp;</td>
      <td width="35%">&nbsp;</td>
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
  <tbody>
    <tr>
      <td colspan="2" align="center" class="bg-teal">Klinis ( Riwayat Penyakit dan Fisik Klinis )</td>
    </tr>
    <tr>
      <td width="15%">Keluhan</td>
      <td><?=textarea_('txtkeluhan_utama',$KELUHAN_UTAMA,'255','ckeditor required','[Keluhan]')?></td>
    </tr>
    <tr>
      <td width="15%">Riwayat Penyakit</td>
      <td><?=textarea_('txtriwayat_penyakit',$RIWAYAT_PENYAKIT,'255','ckeditor required','[Riwayat Penyakit]')?></td>
    </tr>
    <tr>
      <td width="15%">Tensi</td>
      <td><table width="100%" class="table">
  <tbody>
    <tr>
      <td width="50%"><?php
			
          echo 'Sistole : '.text_simple_size( 'txttekanan_darah', $TENSI, '10', 'required', '[Tekanan Darah Sistole]').' mmHg <br>';
					echo 'Diastole : '.text_simple_size( 'txttekanan_darah_diastole',  $TENSI_DIASTOLE, '10', 'required', '[Tekanan Darah Diastole]').' mmHg <br>';	
          ?></td>
      <td width="15%">Suhu</td>
      <td><?=text_simple_size('txtsuhu',$SUHU,'10','required','20')?> <sup>o</sup>C</td>
    </tr>
  </tbody>
</table>
</td>
    </tr>
    <tr>
      <td width="15%">Masalah Saluran Cerna</td>
      <td><?php 
				$array_item = ['Mual/Muntah'=>'1','Diare/ Sembelit'=>'2','Sulit mengunyah'=>'3','Sulit menelan'=>'4','Penurunan nafsu makan'=>'4'];
				echo checkbox_lain('selmasalah_saluran_cerna',$MASALAH_SALURAN_CERNA,$array_item,'100','required','30'); 
				
			?>	</td>
    </tr>
  </tbody>
</table>
<table width="100%" class="table table-bordered table-hover">
  <tbody>
    <tr>
      <td colspan="2" align="center" class="bg-teal">Riwayat Gizi</td>
    </tr>
    <tr>
      <td width="15%">Pola makan sehari</td>
      <td><?=text_('txtpola_makan',$POLA_MAKAN,'255','','[Pola Makan Sehari]')?></td>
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
      <td><?=text_('txtcara_pemasakan',$CARA_PEMASAKAN,'200','','[Cara Pemasakan]')?></td>
    </tr>
    <tr>
      <td>Food suplemen</td>
      <td><?=text_('txtfood_suplemen',$FOOD_SUPLEMEN,'255','','[Food Suplemen]')?></td>
    </tr>
    <tr>
      <td>Food additive</td>
      <td><?=text_('txtfood_additive',$FOOD_ADDITIVE,'255','','[Food Additive]')?></td>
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
      <td>Keterangan lain-lain</td>
      <td><?=text_('txtlainlain',$LAIN_LAIN,'255','','[Keterangan lain-lain]')?></td>
    </tr>
  </tbody>
</table>
<table width="100%" class="table table-bordered table-hover">
  <tbody>
    <tr>
      <td colspan="2" align="center" class="bg-teal">Sosial Ekonomi &amp; Obat-Obatan</td>
    </tr>
    <tr>
      <td width="15%">Sosial Ekonomi</td>
      <td><?=text_('txtsosial_ekonomi',$SOSIAL_EKONOMI,'255','','[Sosial Ekonomi]')?></td>
    </tr>
    <tr>
      <td width="15%">Riwayat Pengobatan</td>
      <td><?=textarea_('txtriwayat_obat',$RIWAYAT_PENGOBATAN,'255','ckeditor','[Riwayat Pengobatan]')?></td>
    </tr>
  </tbody>
</table>
<table width="100%" class="table table-bordered table-hover">
  <tbody>
    <tr>
      <td align="center" class="bg-teal">Diagnosis Gizi</td>
    </tr>
    <tr>
      <td align="center"><?=textarea_('txtdiag_gizi',$DIAGNOSIS_GIZI,'255','ckeditor required','[Diagnosis Gizi]')?></td>
    </tr>
  </tbody>
</table>
<table width="100%" class="table table-bordered table-hover">
  <tbody>
    <tr>
      <td colspan="2" align="center" class="bg-teal">Rencana Intervensi</td>
    </tr>
    <tr>
      <td width="15%">Tujuan Diet</td>
      <td><?=text_('txttujuan_diet',$TUJUAN_DIET,'255','','[Tujuan Diet]')?></td>
    </tr>
    <tr>
      <td>Prinsip Diet</td>
      <td><?=text_('txtprinsip_diet',$PRINSIP_DIET,'255','','[Prinsip Diet]')?></td>
    </tr>
    <tr>
      <td>Rencana Terapi Gizi</td>
      <td><?=textarea_('txtrencana_terapi',$RENCANA_TERAPI,'255','ckeditor required','[Rencana Terapi Gizi]')?></td>
    </tr>
  </tbody>
</table>
<table width="100%" class="table table-bordered table-hover">
  <tbody>
    <tr>
      <td align="center" class="bg-teal">Monitoring dan Evaluasi</td>
    </tr>
    <tr>
      <td>
			<table width="100%" class="table table-bordered table-striped">
  <tbody>
    <tr>
      <td width="5%">No</td>
      <td width="70%">Pertanyaan</td>
      <td width="25%">Jawaban</td>
    </tr>
    <tr>
      <td width="5%">1</td>
      <td width="70%">Tujuan pemberian diet</td>
      <td width="25%"><?php $array_item=['Benar'=>'1','Salah'=>'0']; echo radio_keyval('seljawaban1',@$JAWABAN_1,$array_item,'required'); ?></td>
    </tr>
    <tr>
      <td width="5%">2</td>
      <td width="70%">Pola makan yang dianjurkan</td>
      <td width="25%"><?php $array_item=['Benar'=>'1','Salah'=>'0']; echo radio_keyval('seljawaban2',@$JAWABAN_2,$array_item,'required'); ?></td>
    </tr>
    <tr>
      <td width="5%">3</td>
      <td width="70%">Bahan makanan yang boleh / aman dikonsumsi</td>
      <td width="25%"><?php $array_item=['Benar'=>'1','Salah'=>'0']; echo radio_keyval('seljawaban3',@$JAWABAN_3,$array_item,'required'); ?></td>
    </tr>
    <tr>
      <td width="5%">4</td>
      <td width="70%">Bahan makanan yang dibatasi</td>
      <td width="25%"><?php $array_item=['Benar'=>'1','Salah'=>'0']; echo radio_keyval('seljawaban4',@$JAWABAN_4,$array_item,'required'); ?></td>
    </tr>
    <tr>
      <td width="5%">5</td>
      <td width="70%">Bahan makanan yang dilarang</td>
      <td width="25%"><?php $array_item=['Benar'=>'1','Salah'=>'0']; echo radio_keyval('seljawaban5',@$JAWABAN_5,$array_item,'required'); ?></td>
    </tr>
  </tbody>
</table>
			
			</td>
    
    </tr>
  </tbody>
</table>
<table width="100%" class="table table-bordered table-hover">
  <tbody>
    <tr>
      <td colspan="2" align="center" class="bg-teal">Konsultasi</td>
    </tr>
    <tr>
      <td width="15%">Materi Konsultasi</td>
      <td><?=text_('txtmateri_konsultasi',$MATERI_KONSULTASI,'150','','[Materi Konsultasi]')?></td>
    </tr>
  </tbody>
</table>

