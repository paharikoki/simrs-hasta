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
    echo textarea_('txtriwayat_penyakit', $RIWAYAT_PENYAKIT, '300', 'ckeditor required', '[Riwayat Penyakit]' );
    ?></td>
  </tr>

  <tr>
    <td width="20%">Riwayat Pengobatan Sebelumnya ( Termasuk konsumsi obat saat ini )</td>
    <td><?php
    echo textarea_( 'txtriwayat_obat', $RIWAYAT_PENGOBATAN, '300', 'ckeditor required', '[Riwayat Pengobatan]' );
    ?></td>
  </tr>
	  <tr>
    <td width="20%">Riwayat Alergi</td>
    <td><?php
    $array_item = [ '0' => 'Tidak', '1' => 'Ya' ];
    echo radio_with_text( 'alergi', $RIWAYAT_ALERGI, $array_item, 'required' );
    ?></td>
  </tr>
	</tr>
	  <tr>
    <td width="20%">Status Psikologi, Sosial, Spiritual, Ekonomi</td>
    <td><?php
   echo text_('txtstatus_sosial',$STATUS_SOSIAL,'200','','[Status Psikologi, Sosial, Spiritual, Ekonomi]');
    ?></td>
  </tr>
  
</table>
<?php include (APPPATH."Views/rajal/forms/inc.ttv.php"); ?>
<table class="table table-bordered table-hover" width="100%">
	 <tr>
    <td width="10%">Kesadaran</td>
    <td width="40%"><?php
    $array_item = [ 'compos mentis' => 'compos mentis', 'apatis' => 'apatis', 'delirium' => 'delirium', 'coma' => 'coma' ];
    echo checkbox_lain( 'selkesadaran', $KESADARAN, $array_item, '255', '', '20' );
    ?></td>
		 <td width="10%">Gait</td>
    <td width="40%"><?php
   	echo text_( 'txtgait', $GAIT, '100', '', '[Gait]' );
    ?></td>
  </tr>
	<tr>
		<td>Ambulasi</td>
			<td><?php
				echo text_( 'txtambulasi', $AMBULASI, '100', '', '[Ambulasi]' );
			?></td>
		<td>Jalan</td>
			<td><?php
			 $_arrcaramasuk = array('Jalan tanpa bantuan','Digendong','Kursi roda','Brankard'); 
		  foreach ($_arrcaramasuk as $val) :
		   $sel = ($CARA_MASUK==$val)?' checked':'';
		  echo '<label class="radio-inline font-weight-normal"><input type="radio" class="required simple" value="'.$val.'" name="selcaramasuk" '.$sel.'>
					'.$val.'</label> &nbsp; &nbsp;'; 
		  
		  endforeach;
		 	?></td>
	</tr>
	<tr>
		<td>Orthosis</td>
			<td><?php
			echo text_( 'txtorthosis', $ORTHOSIS, '100', '', '[Orthosis]' );
			?></td>
			<td>Prothesa</td>
			<td><?php
			echo text_( 'txtprothesa', $PROTHESA, '100', '', '[Prothesa]' );
			?></td>
	</tr>
</table>
<table width="100%" class="table table-bordered table-hover">
  
		<tr>
      <td colspan="4"><strong>Status Generalis</strong></td>
     
    </tr>
    <tr>
      <td width="15%">Kepala dan Leher</td>
      <td  width="35%"><?php
   echo text_('txtkepala',$KEPALA_LEHER,'200','','[Kepala dan Leher]');
    ?></td>
			 <td width="15%">Thoraks</td>
      <td width="35%"><?php
   echo text_('txtthorax',$THORAX,'200','','[Thorax]');
    ?></td>
    </tr>
    <tr>
			 <td>Abdomen</td>
      <td><?php
   echo text_('txtabdomen',$ABDOMEN,'200','','[Abdomen]');
    ?></td>
      <td>Ekstremitas</td>
      <td><?php
   echo text_('txtextremitas',$EXTREMITAS,'200','','[Ekstremitas]');
    ?></td>
    </tr>
</table> 
<table width="100%" class="table table-bordered table-hover">
    <tr>
      <td colspan="2"><strong>Status Muskuloskeletal</strong></td>
     
    </tr>
    <tr>
      <td width="40%"><?php
   echo text_('txtstatus_muskulos',$STATUS_MUSKULOS,'200','','[Status Muskuloskeletal]');
    ?></td>
      <td><table width="100%" class="table table-bordered">
  <tbody>
    <tr>
      <td width="10%">Range Of Motion</td>
      <td width="40%"><?php
   echo textarea_('txtring_movement',$RING_MOVEMENT,'250','','[Range Of Motion]');
    ?></td>
    </tr>
    <tr>
      <td width="10%">Manual Muscle Test</td>
      <td><?php
   echo text_('txtmuscle_test',$MUSCLE_TEST,'200','','[Manual Muscle Test]');
    ?></td>
    </tr>
  </tbody>
</table>
</td>
    </tr>
</table>	
<table width="100%" class="table table-bordered table-hover">
    <tr>
      <td colspan="4"><strong>Status Neurologis</strong></td>
     
    </tr>
    <tr>
      <td width="10%">N. Cranialis</td>
      <td width="40%"><?php
   echo text_('txtnervus',$NERVUS_CRANIALIS,'200','','[N. Cranialis]');
    ?></td>
			  <td width="10%">Spastisitas</td>
      <td width="40%"><?php
   echo text_('txtspastisitas',$SPASTISITAS,'200','','[Spastisitas]');
    ?></td>
    </tr>
		<tr>
      <td>Reflek Fisiologis</td>
      <td><?php
   echo text_('txtfisiologis',$REFLEK_FISIOLOGIS,'200','','[Reflek Fisiologis]');
    ?></td>
			 <td>Reflek Patologis</td>
      <td><?php
   echo text_('txtpatologis',$REFLEK_PATOLOGIS,'200','','[Reflek Patologis]');
    ?></td>
    </tr>
	
		<tr>
      <td>Sensoris</td>
      <td><?php
   echo text_('txtsensoris',$SENSORIS,'200','','[Sensoris]');
    ?></td>
			 <td>Klonus</td>
      <td><?php
   echo text_('txtklonus',$KLONUS,'200','','[Klonus]');
    ?></td>
    </tr>
		
		<tr>
      <td colspan="2"><strong>Status Lokal</strong></td>
     
    </tr>
		<tr>
      <td width="10%">Inspeksi</td>
      <td width="40%"><?php
   echo text_('txtinspeksi',$INSPEKSI,'200','','[Inspeksi]');
    ?></td>
			 <td width="10%">Palpasi</td>
      <td width="40%"><?php
   echo text_('txtpalpasi',$PALPASI,'200','','[Palpasi]');
    ?></td>
    </tr>
		<tr>
      <td>Spesial Tes</td>
      <td><?php
   echo text_('txtspasial_test',$SPESIAL_TEST,'200','','[Spesial Tes]');
    ?></td>
    </tr>
	
  </tbody>
</table>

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