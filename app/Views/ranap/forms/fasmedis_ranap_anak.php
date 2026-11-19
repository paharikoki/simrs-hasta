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
    echo textarea_( 'txtkeluhan_utama', $KELUHAN_UTAMA, '500', 'ckeditor required', '[Keluhan Utama]' );
    ?></td>
  </tr>
  <tr>
    <td width="20%">Riwayat Penyakit (Sekarang, dahulu dan keluarga )</td>
    <td><?php
    echo textarea_('txtriwayat_penyakit', $RIWAYAT_PENYAKIT, '500', 'ckeditor required', '[Riwayat Penyakit]' );
    ?></td>
  </tr>

  <tr>
    <td width="20%">Riwayat Pengobatan Sebelumnya ( Termasuk konsumsi obat saat ini )</td>
    <td><?php
    echo textarea_( 'txtriwayat_obat', $RIWAYAT_PENGOBATAN, '500', 'ckeditor required', '[Riwayat Pengobatan]' );
    ?></td>
  </tr>
	  <tr>
    <td width="20%">Riwayat Alergi</td>
    <td><?php
    $array_item = [ '0' => 'Tidak', '1' => 'Ya, Bahan Alergen' ];
    echo radio_with_text( 'alergi', $RIWAYAT_ALERGI, $array_item, 'required' );
    ?></td>
  </tr>
  <tr>
    <td width="20%">Riwayat kelahiran, tumbuh kembang dan imunisasi</td>
    <td><?php
    echo textarea_( 'txtriwayat_kelahiran', $RIWAYAT_KELAHIRAN, '500', 'ckeditor required', '[Riwayat kelahiran, tumbuh kembang dan imunisasi]' );
    ?></td>
  </tr>
  
</table>
<?php include (APPPATH."Views/rajal/forms/inc.ttv.anak.php"); ?>
<table  class="table table-bordered" width="100%">
  <tr>
    <td width="20%">Kondisi Nutrisi</td>
    <td><?php
    $array_item = [ 'Obesitas' => 'Obesitas', 'Overweight' => 'Overweight', 'Normoweight' => 'Normoweight', 'Underweight' => 'Underweight' ];
    echo radio_( 'selkondisi_nutrisi', $KONDISI_NUTRISI, $array_item, '' );
    ?></td>
  </tr>
  <tr>
    <td width="20%">Kesadaran</td>
    <td><?php
    $array_item = [ 'compos mentis' => 'compos mentis', 'apatis' => 'apatis', 'delirium' => 'delirium', 'coma' => 'coma' ];
    echo checkbox_lain( 'selkesadaran', $KESADARAN, $array_item, '255', '', '20' );
    ?></td>
  </tr>
</table>
<div id="dspimgnotes">	
<table width="100%" class="table table-hover table-bordered" id="tblgambar" >
<tr>
    <td colspan="2">Status Lokalis</td>
				</tr>
        <tr>
          <td width="40%"><img src="<?=$this->simrs->dsp_diag_img($id_gambar)?>"  alt="gambar asesmen" width="400" style="margin: auto;" id="tern"></td>
          <td  width="60%" valign="top"> 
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
     ?>
    <p>Pemeriksaan Fisik : <br><?=textarea_('txtstatus_lokalis',$STATUS_LOKALIS,'700','','[Pemeriksaan Fisik]')?></p> 
    </td>
	</tr>
</table>
</div>		

<?php include (APPPATH."Views/rajal/forms/inc.hasil_penunjang.php"); ?>
<?php include (APPPATH."Views/rajal/forms/inc.diagnosa_new.php"); ?>
<table class="table table-bordered table-hover" width="100%">
  <tr>
    <td width="20%">Permasalahan Medis</td>
    <td width="80%"><?php
    echo textarea_( 'txtmasalah_medis',$MASALAH_MEDIS, '300', '', '[Permasalahan / Daftar masalah Medis]' );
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
    echo textarea_( 'txtsaran', $SARAN, '300', '', '[Instruksi]' );
    ?></td>
  </tr>
</table>	
<?php include (APPPATH."Views/ranap/forms/inc.imgnotes_script.php"); ?>	