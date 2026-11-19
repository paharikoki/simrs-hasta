<?php include (APPPATH."Views/rajal/forms/inc.header_asmedis.php"); ?>	
<table class="table table-bordered" width="100%">
  <?php include (APPPATH."Views/rajal/forms/inc.sumber_anamnesis.php"); ?>
  <tr>
    <td colspan="2" class="bg-teal">SUBYEKTIF</td>
  </tr>
  <tr>
    <td width="20%">Keluhan Utama</td>
    <td width="80%"><?php
    echo textarea_( 'txtkeluhan_utama', $KELUHAN_UTAMA, '300', 'ckeditor required', '[Keluhan Utama]' );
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
<?php include (APPPATH."Views/rajal/forms/inc.ttv_kasus_lama_medis.php"); ?>

<?php include (APPPATH."Views/rajal/forms/inc.status_opthalmologis.php"); ?>
<?php include (APPPATH."Views/rajal/forms/inc.hasil_penunjang.php"); ?>
<table class="table table-bordered table-hover" width="100%">
  <tr>
    <td  class="bg-teal">ASESMEN</td>
  </tr>
 </table>
<?php include (APPPATH."Views/rajal/forms/inc.diagnosa_new.php"); ?>

<?php include (APPPATH."Views/rajal/forms/inc.penatalaksanaan_new.php"); ?>
<?php include (APPPATH."Views/rajal/forms/inc.konsul.php"); ?>
	
 <?php include (APPPATH."Views/rajal/forms/inc.tindak_lanjut.php"); ?>