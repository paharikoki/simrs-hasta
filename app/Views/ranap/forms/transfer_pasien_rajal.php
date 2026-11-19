<table width="100%" class="table table-bordered table-hover">
  <tbody>
    <tr>
      <td width="15%">Tanggal Transfer</td>
      <td width="85%"><?=dateformatindo($TGL_TRANSFER)?></td>
    </tr>
	</tbody>
</table>
<table width="100%" class="table table-hover table-bordered table-striped">
  <tbody>
    <tr>
			<td width="15%">Dari Ruang / Kamar</td>
      <td width="35%"><?php 
				echo $namakamar_asal;
				echo  hidden_('txtidkamar_asal',$IDRUANG_ASAL);
				echo  hidden_('txtnott_asal',$NOTT_ASAL);
			
				?></td>
      <td width="15%">Ruang / Kamar Tujuan</td>
      <td width="35%"><?php 
					echo  $namakamar_tujuan.' / '.$NOTT_TUJUAN;
					echo  hidden_('txtidkamar_tujuan',$IDRUANG_TUJUAN);
					echo  hidden_('txtnott_tujuan',$NOTT_TUJUAN);
				
				?></td>
    </tr>
    <tr>
			<td>Kelas Asal</td>
      <td> <?php echo  $this->mapp->get_kelas($KELAS_RAWAT_ASAL); ?></td>
      <td>Kelas Tujuan</td>
      <td ><?php echo $this->mapp->get_kelas($KELAS_RAWAT_TUJUAN); ?> 
   
     <!-- <button type="button" name="btnload" id="btnload" class="btn btn-sm btn-primary"> Load </button> &nbsp; -->
     
     </td>
    </tr>
  </tbody>
</table>
   
	<table width="100%" class="table table-hover table-bordered table-striped">
    <tr>
      <td width="15%">Dokter PJ</td>
      <td><?=$this->simrs->get_nama_karyawan($KDDOKTER_PJ)?></td>
    </tr>
		<tr>
      <td>Dokter Rawat Bersama</td>
      <td><?php if ($KDDOKTER_RAWAT_BERSAMA_1!=''): echo $this->simrs->get_nama_karyawan(@$KDDOKTER_RAWAT_BERSAMA_1); endif;?> <br> 
				<?php if ($KDDOKTER_RAWAT_BERSAMA_2!=''): echo $this->simrs->get_nama_karyawan(@$KDDOKTER_RAWAT_BERSAMA_2); endif;?></td>
    </tr>
		<tr>
      <td>Keluhan Utama</td>
      <td><?php
        echo $KELUHAN_UTAMA;
        ?></td>
    </tr>
    <tr>
      <td>Riwayat Penyakit</td>
      <td><?php
        echo $RIWAYAT_PENYAKIT;
        ?></td>
    </tr>
    <tr>
      <td>Alergi</td>
      <td><?php 
        $array_item=['0'=>'Tidak','1'=>'Ya']; 
        echo extract_radio_val($RIWAYAT_ALERGI,$addteks=''); ?></td>
    </tr>
		 <tr>
      <td>Diagnosa</td>
      <td><?=$ICD_10DOK?></td>
    </tr>
    <tr>
      <td>Alasan Admisi</td>
      <td><?=$ALASAN_MASUK?></td>
    </tr>
    
    <tr>
      <td>Kondisi saat akan ditransfer</td>
      <td><table width="100%" class="table table-bordered table-hover">
    <tr>
      <td width="10%">Pernafasan</td>
      <td width="25%"><?=$PERNAFASAN?> x/menit</td>
      <td width="10%">Tensi</td>
      <td width="25%"><?php
			    echo 'Sistole : '.$TENSI.' mmHg <br>';
					echo 'Diastole : '.$TENSI_DIASTOLE.' mmHg <br>';	
          ?></td>
      <td width="10%">Nadi</td>
      <td width="20%"><?php
          echo $NADI.' x/menit <br>';
					$array_item = [ 'Reguler' => '1', 'Ireguler' => '0' ];
          echo extract_radio_single_1($NADI_NOTE, $array_item);
    
          ?></td>
    </tr>
    <tr>
      <td>SPO2</td>
      <td><?=$SPO2?> %</td>
      <td>Suhu</td>
      <td><?=$SUHU?> <sup>o</sup>C</td>
      <td>GCS</td>
      <td><?=$GCS?></td>
    </tr>
    <tr>
      <td>Pupil</td>
      <td><?=$PUPIL?></td>
      <td>Reflek Cahaya</td>
      <td><?=$REFLEK_CAHAYA?></td>
      <td>Skala Nyeri</td>
      <td><?=$NYERI?></td>
    </tr>
</table></td>
    </tr>
		<tr>
      <td>Diet</td>
      <td><?=$DIET?> 
			<span class="pl-5">&nbsp; Makan &nbsp; &nbsp;  
			   <?php $array_item = ['Oral'=>'1','Sonde'=>'2']; 
         echo extract_radio_single_1($MAKAN, $array_item);
			 ?>
				</span>
			</td>
    </tr>
		<tr>
      <td>BAK</td>
      <td><?php $array_item =['Tidak'=>'0','Spontan'=>'1','Inkontinen'=>'2','Dower Kateter'=>'3','Kondom Kateter'=>'4'];
      echo extract_radio_single_1($BAK, $array_item);
 ?></td>
    </tr>
		<tr>
      <td>BAB</td>
      <td><?php $array_item =['Tidak'=>'0','Rutin'=>'1','Inkontinen'=>'2','Anuspreter'=>'3'];
        echo extract_radio_single_1($BAB, $array_item);
	 ?></td>
    </tr>
		<tr>
      <td>Mobilisasi</td>
      <td><?php $array_item =['Jalan'=>'1','Duduk'=>'2','Tirah Baring'=>'3'];
        echo extract_radio_single_1($MOBILISASI, $array_item);
	 ?></td>
    </tr>
		<tr>
      <td>Saat ini menggunakan</td>
      <td><?php 
				if ($DRAIN!=''):
				echo 'Drain, Jenis / Di bagian / Tekanan :'.$DRAIN.'<br>'; endif;
				if ($IVFD!=''):
				echo 'IVFD, P / D / VIP Score / Lokasi : '.$IVFD.'<br>'; endif;
				if ($O2!=''):
				echo 'O2, Metode Pemberian : '.$O2.'<br>'; endif;
				if ($PENGGUNAAN_ALAT!=''):
				$array_item = ['Pipa Lambung'=>'1'];
				echo extract_checkbox_val($PENGGUNAAN_ALAT,$array_item); endif; ?></td>
    </tr>
		<tr>
      <td colspan="2">Terapi</td>
     
    </tr>
		<tr>
      <td>Infus (dalam 24 jam)</td>
      <td><?=$INFUS?></td>
    </tr>
		<tr>
      <td>Obat Injeksi</td>
      <td><?php
        echo $INJEKSI;
        ?></td>
    </tr>
	<tr>
      <td>Obat Oral</td>
      <td><?php
        echo $TERAPI_OBAT;
        ?></td>
    </tr>
		
  </tbody>
</table>
			<table width="100%" class="table table-bordered table-hover">
  <tbody>
    <tr>
      <td width="25%">Prosedur Medis yang telah dilakukan (jelaskan : jenis, tanggal pelaksaan, hasil, komplikasi, dll) </td>
      <td width="75%"><?php
        echo $PROSEDUR_MEDIS;
        ?></td>
    </tr>
    <tr>
      <td>Pemeriksaan Penunjang </td>
      <td><?php
        echo $PEMERIKSAAN_PENUNJANG;
        ?></td>
    </tr>
    <tr>
      <td>Rencana Operasi / Tindakan Medis / Pemeriksaan Penunjang Medis (kapan, dimana, persiapan yang telah dilakukan) </td>
      <td><?php
        echo $RENCANA_OPERASI;
        ?></td>
    </tr>
    <tr>
      <td>Perawatan lain yang diterima oleh pasien</td>
      <td><?php
        echo $PERAWATAN_LAIN;
        ?></td>
    </tr>
    <tr>
      <td>Temuan signifikan dan hal-hal yang berhubungan dengan kondisi pasien (Dekubitus, Rendam, dll) </td>
      <td><?php
        echo $TEMUAN_SIGNIFIKAN;
        ?></td>
    </tr>
    <tr>
      <td>Hasil Penunjang Medis yang disertakan</td>
      <td><?php
        echo $HASIL_PENUNJANG_MEDIS;
        ?></td>
    </tr>
    <tr>
      <td>Alasan transfer</td>
      <td><?php $array_item = ['Indikasi Medis'=>'1','Permintaan Pasien/keluarga'=>'2','Penyesuaian Kelas'=>'3'];
     echo  extract_checkbox_val($ALASAN_TRANSFER,$array_item);
	   ?></td>
    </tr>
    <tr>
      <td>Kategori Pasien Transfer</td>
      <td>Derajat Pasien
      <br>        <?php $array_item =['Derajat 0'=>'0','Derajat 1'=>'1','Derajat 2'=>'2','Derajat 3'=>'3'];
	echo $KATEGORI_TRANSFER; ?></td>
    </tr>
  </tbody>
</table>
			<table width="100%" class="table table-bordered table-hover">
  <tbody>
  <tr>
      <td width="20%">Perawat yang memindahkan</td>
      <td width="80%"><?=$this->simrs->get_nama_karyawan(@$PETUGAS_PEMINDAH,'1')?></td>
    </tr>
    <tr>
      <td width="20%">Nama Petugas Pendamping</td>
      <td><?php echo ($PETUGAS_PENDAMPING!='')?$this->simrs->get_nama_karyawan(@$PETUGAS_PENDAMPING):''; ?></td>
    </tr>
  </tbody>
</table>
<?php
if (@$PENERIMA_FORMBY!='') {
?>  
  <table width="100%" class="table table-bordered table-hover">
  <tbody>
    <tr>
      <td width="15%">Kondisi Setelah Transfer</td>
      <td>Tanggal & Jam Terima : <br> 
      <?=dateformatindo($TGL_TERIMA)?></td>
    </tr>
    <tr>
      <td>&nbsp;</td>
      <td><table width="100%" border="0">
    <tr>
      <td width="10%">Pernafasan</td>
      <td width="25%"><?=$PERNAFASAN_AFTER?> x/menit</td>
      <td width="10%">Tensi</td>
      <td width="25%"><?php
			
          echo 'Sistole : '.$TENSI_AFTER.' mmHg <br>';
					echo 'Diastole : '.$TENSI_DIASTOLE_AFTER.' mmHg <br>';	
          ?></td>
      <td width="10%">Nadi</td>
      <td width="20%"><?php
          echo $NADI_AFTER.' x/menit <br>';
					$array_item = [ 'Reguler' => '1', 'Ireguler' => '0' ];
          echo extract_radio_single_1($NADI_NOTE_AFTER, $array_item);
          ?></td>
    </tr>
    <tr>
      <td>SPO2</td>
      <td><?=$SPO2_AFTER?> %</td>
      <td>Suhu</td>
      <td><?=$SUHU_AFTER?> <sup>o</sup>C</td>
      <td>GCS</td>
      <td><?=$GCS_AFTER?></td>
    </tr>
    <tr>
      <td>Pupil</td>
      <td><?=$PUPIL_AFTER?></td>
      <td>Reflek Cahaya</td>
      <td><?=$REFLEK_CAHAYA_AFTER?></td>
      <td>Skala Nyeri</td>
      <td><?=$NYERI_AFTER?></td>
    </tr>
</table></td>
    </tr>
  </tbody>
</table>
			<table width="100%" class="table table-bordered table-hover">

    <tr>
      <td width="20%">Perawat yang menerima</td>
      <td><?=$this->simrs->get_nama_karyawan($PETUGAS_PENERIMA)?></td>
    </tr>

</table>

<?php }
?>

