<table class="table table-bordered" width="100%">
	<tr>
		<td width="20%">Jenis Kasus</td>
		<td>
		  <?php 
			$array_item = ['Lama'=>'0','Baru'=>'1'];
			echo radio_keyval_simple('seljenis_kasus',$kasus_bl,$array_item,'required');
			?>
		</td>
	</tr>
</table>
<?php
	include (APPPATH.'Views/ranap/forms/inc.header_asmedis.php');
?>
<table class="table table-bordered" width="100%">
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
    echo radio_with_text( 'alergi', @$RIWAYAT_ALERGI, $array_item, '' );
    ?></td>
  </tr>
  
</table>
<?php include (APPPATH."Views/rajal/forms/inc.ttv.php"); ?>
<table class="table table-bordered table-hover" width="100%">

 <tr>
    <td width="20%">BB Sebelum Hamil</td>
    <td><?php
   		  echo text_number_satuan('txtbb_sebelum_hamil',@$OB_BB_SEBELUM_HAMIL,'5','col-4','[Berat Badan Sebelum Hamil]','Kg');
    ?> </td>
  </tr>
  <tr>
    <td width="20%">Kondisi Nutrisi</td>
    <td><?php
    $array_item = [ 'Obesitas' => 'Obesitas', 'Overweight' => 'Overweight', 'Normoweight' => 'Normoweight', 'Underweight' => 'Underweight' ];
    echo radio_( 'selkondisi_nutrisi', @$KONDISI_NUTRISI, $array_item, '' );
    ?></td>
  </tr>
  <tr>
    <td width="20%">Kesadaran</td>
    <td><?php
    $array_item = [ 'compos mentis' => 'compos mentis', 'apatis' => 'apatis', 'delirium' => 'delirium', 'coma' => 'coma' ];
    echo checkbox_lain( 'selkesadaran', @$KESADARAN, $array_item, '255', '', '20' );
    ?></td>
  </tr>
 
</table>
<table class="table table-bordered table-hover" width="100%">
  <tbody>
		  <tr>
      <td colspan="4"><strong>Riwayat Reproduksi Wanita</strong></td>
    </tr>
    <tr>
      <td width="15%">Haid pertama usia</td>
      <td width="35%"><?php
          //echo text_simple_size( 'txthaid_diusia', @$OB_HAID_DIUSIA, '5', '', '20' );
          echo text_number_satuan('txthaid_diusia',@$OB_HAID_DIUSIA,'5','col-4','[Haid pertama usia]','tahun');
          ?>
      </td>
      <td width="15%">Siklus Haid</td>
      <td width="35%"><?php
          //echo text_simple_size( 'txtsiklus_haid', @$OB_SIKLUS_HAID, '5', '', '20' ).' hari';
          echo text_number_satuan('txtsiklus_haid',@$OB_SIKLUS_HAID,'5','col-4','[Siklus Haid]','hari');
				  $array_item = ['Teratur'=>'1','Tidak Teratur'=>'0'];
				  echo '<br>'.radio_keyval_simple('selhaid_teratur',$OB_HAID_TERATUR,$array_item,'');
          ?></td>
    </tr>
    <tr>
      <td>HPHT</td>
      <td><?php
         
				   echo text_date('txthpht', @$OB_HPHT, '20', 'col-4', '[Tgl HPHT]');
          ?></td>
      <td>Usia Kehamilan</td>
      <td><?php
          //echo text_simple_size( 'txtusia_kehamilan', $OB_USIA_KEHAMILAN, '5', '', '' );
           echo text_number_satuan('txtusia_kehamilan',@$OB_USIA_KEHAMILAN,'5','col-4','[Usia Kehamilan]','minggu');
          ?> </td>
    </tr>
    <tr>
      <td>Menikah usia</td>
      <td><?php
          //echo text_simple_size( 'txtmenikah_diusia', $OB_MENIKAH_DIUSIA, '5', '', '20' );
          echo text_number_satuan('txtmenikah_diusia',@$OB_MENIKAH_DIUSIA,'5','col-4','[Menikah usia]','tahun');
          ?> </td>
      <td>Saat in menikah dengan suami ke</td>
      <td><?php
          echo text_simple_size( 'txtsuami_ke', $OB_SUAMI_KE, '5', '', '20' );
          ?></td>
    </tr>
    <tr>
      <td>Kontrasepsi</td>
      <td><?php
          echo text_simple_size( 'txtkontrasepsi', $OB_KONTRASEPSI, '100', '', '30' );
          ?></td>
      <td>Kontrasepsi lainnya</td>
      <td><?php
          echo text_simple_size( 'txtkontrasepsi_lain', $OB_KONTRASEPSI_LAIN, '100', '', '30' );
          ?></td>
    </tr>
    <tr>
      <td>Hamil Saat Ini</td>
      <td>
        <?php
          //echo text_simple_size( 'txthamil_g', $OB_HAMIL_G, '100', '', '30' );
          echo text_awalan_satuan('txthamil_g',@$OB_HAMIL_G,'100','col-3','[Gravida (G)]','Gravida (G)','');
        ?>

<?php
          //echo text_simple_size( 'txthamil_p', $OB_HAMIL_P, '100', '', '30' );
           echo text_awalan_satuan('txthamil_p',@$OB_HAMIL_P,'100','col-3','[Partus (P)]','Partus (P)','');
          ?>

<?php
          //echo text_simple_size( 'txthamil_ab',$OB_HAMIL_AB, '100', '', '30' );
          echo text_awalan_satuan('txthamil_ab',@$OB_HAMIL_AB,'100','col-3','[Abortus (A)]','Abortus (A)','');
          ?></td>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
    </tr>
  </tbody>
</table>
<div id="dspimgnotes">	
<table width="100%" class="table table-hover table-bordered" id="tblgambar" >
<tr>
    <td colspan="2">Status Lokalis</td>
		</tr>
        <tr>
          <td width="40%"><img src="<?=$this->simrs->dsp_diag_img($id_gambar)?>"  alt="gambar asesmen" width="400" style="margin: auto;" id="tern"></td>
          <td  width="60%"> 
						<?php
           $qnotes = $this->mranap->get_img_anno($idxpasien,$idxdaftar,$id_gambar);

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
     ?><p>Pemeriksaan Fisik : <br><?=textarea_('txtstatus_lokalis',$STATUS_LOKALIS,'255','','[Pemeriksaan Fisik]')?></p> </td>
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
<?php include (APPPATH."Views/ranap/forms/inc.penatalaksanaan_new.php"); ?>
<table class="table table-bordered table-hover" width="100%">
  <tr>
    <td width="20%">Instruksi</td>
    <td width="80%"><?php
    echo textarea_( 'txtsaran', $SARAN, '300', '', '[Saran/Anjuran]' );
    ?></td>
  </tr>
</table>	
<?php include (APPPATH."Views/ranap/forms/inc.imgnotes_script.php"); ?>	