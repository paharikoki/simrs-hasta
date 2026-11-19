<?php include (APPPATH."Views/rajal/forms/inc.header_asmedis.php"); ?>	
<table class="table table-bordered" width="100%">
  <?php include (APPPATH."Views/rajal/forms/inc.sumber_anamnesis.php"); ?>
  <tr>
    <td colspan="2" class="bg-teal">ANAMNESIS</td>
  </tr>
  <tr>
    <td width="20%">Keluhan Utama</td>
    <td width="80%"><?php
    echo textarea_( 'txtkeluhan_utama', $KELUHAN_UTAMA, '300', 'ckeditor required', '[Keluhan Utama]' );
    ?></td>
  </tr>
  <tr>
    <td width="20%">Riwayat Penyakit (Sekarang, dahulu dan keluarga )</td>
    <td><?php
    echo textarea_('txtriwayat_penyakit', $RIWAYAT_PENYAKIT, '300', 'ckeditor', '[Riwayat Penyakit]' );
    ?></td>
  </tr>

  <tr>
    <td width="20%">Riwayat Pengobatan Sebelumnya ( Termasuk konsumsi obat saat ini )</td>
    <td><?php
    echo textarea_( 'txtriwayat_obat', $RIWAYAT_PENGOBATAN, '300', 'ckeditor', '[Riwayat Pengobatan]' );
    ?></td>
  </tr>
	  <tr>
    <td width="20%">Riwayat Alergi</td>
    <td><?php
    $array_item = [ '0' => 'Tidak', '1' => 'Ya, Bahan Alergen' ];
    echo radio_with_text( 'alergi', $RIWAYAT_ALERGI, $array_item, '' );
    ?></td>
  </tr>
  
</table>
<?php include (APPPATH."Views/rajal/forms/inc.ttv_medis.php"); ?>
<table class="table table-bordered table-hover" width="100%">

 <tr>
    <td width="17%">BB Sebelum Hamil</td>
    <td><?php
   		 echo text_number_satuan('txtbb_sebelum_hamil',@$OB_BB_SEBELUM_HAMIL,'5','col-3','[Berat Badan Sebelum Hamil]','Kg');
    ?> </td>
  </tr>
  <tr>
    <td width="17%">Kondisi Nutrisi</td>
    <td><?php
    $array_item = [ 'Obesitas' => 'Obesitas', 'Overweight' => 'Overweight', 'Normoweight' => 'Normoweight', 'Underweight' => 'Underweight' ];
    echo radio_( 'selkondisi_nutrisi', $KONDISI_NUTRISI, $array_item, '' );
    ?></td>
  </tr>
  <tr>
    <td width="17%">Kesadaran</td>
    <td><?php
    $array_item = [ 'compos mentis' => 'compos mentis', 'apatis' => 'apatis', 'delirium' => 'delirium', 'coma' => 'coma' ];
    echo checkbox_lain( 'selkesadaran', $KESADARAN, $array_item, '255', '', '20' );
    ?></td>
  </tr>
 
</table>
<?php include (APPPATH."Views/rajal/forms/inc.form_reproduksi_wanita.php"); ?>
<div id="dspimgnotes">	
<table width="100%" class="table table-hover table-bordered" id="tblgambar" >
<tr>
    <td colspan="2">Status Lokalis</td>
		</tr>
        <tr>
          <td width="40%"><img src="<?=$this->simrs->dsp_diag_img($id_gambar)?>"  alt="gambar asesmen" width="400" style="margin: auto;" id="tern"></td>
          <td  width="60%"> 
						<?php
             $qnotes = $this->mrajal->get_img_anno($idxpasien,$idxdaftar);

	$jumnotes = $qnotes->getNumRows();
	$z =1;
	foreach ($qnotes->getResultArray() as $rnotes) {
      
	  $dsp_note=trim($rnotes['note']);
	 echo $z.'. '.$dsp_note.'';
	 if (session()->get('idp')==$rnotes['CREATED_BY']): 
	 echo '<a href="#" id="delklik" kode="'.$rnotes['ID'].'" title="Hapus"> <i class="fas fa-times"> </i></a>';
	 endif;
	 echo '<input type="hidden" name="x'.$z.'" value="'.$rnotes['x1'].'" ><input type="hidden" name="y'.$z.'" value="'.$rnotes['y1'].'"><input type="hidden" name="h'.$z.'" value="'.$rnotes['height'].'"><input type="hidden" name="w'.$z.'" value="'.$rnotes['width'].'"><input type="hidden" name="n'.$z.'" value="'.$rnotes['note'].'">';
	 echo '<br><br>';
	 $z++;
     }
     ?><p>Pemeriksaan Fisik : <br><?=textarea_('txtstatus_lokalis',$STATUS_LOKALIS,'700','','[Pemeriksaan Fisik]')?></p> </td>
	</tr>
</table>
</div>		

<?php include (APPPATH."Views/rajal/forms/inc.hasil_penunjang.php"); ?>
<?php include (APPPATH."Views/rajal/forms/inc.diagnosa_new.php"); ?>
<table class="table table-bordered table-hover" width="100%">
  <tr>
    <td width="20%">Permasalahan Medis</td>
    <td width="80%"><?php
    echo textarea_( 'txtmasalah_medis', $MASALAH_MEDIS, '300', '', '[Permasalahan / Daftar masalah Medis]' );
    ?></td>
  </tr>
  <tr>
    <td width="20%">Permasalahan Keperawatan</td>
    <td width="80%"><?php
    echo textarea_( 'txtmasalah_keperawatan', $MASALAH_KEPERAWATAN, '300', '', '[Keperawatan]' );
    ?></td>
  </tr>
</table>
<?php include (APPPATH."Views/rajal/forms/inc.penatalaksanaan_new.php"); ?>
<table class="table table-bordered table-hover" width="100%">
  <tr>
    <td width="20%">Saran / Anjuran / Instruksi</td>
    <td width="80%"><?php
    echo textarea_( 'txtsaran', $SARAN, '300', '', '[Saran/Anjuran]' );
    ?></td>
  </tr>
</table>	
 <?php include (APPPATH."Views/rajal/forms/inc.tindak_lanjut.php"); ?>
<?php include (APPPATH."Views/rajal/forms/inc.imgnotes_script.php"); ?>	