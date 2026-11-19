
<table class="table table-bordered" width="100%">
  <?php include (APPPATH."Views/rajal/forms/inc.sumber_anamnesis.php"); ?>
  <tr>
    <td colspan="2" class="bg-teal">ANAMNESIS</td>
  </tr>
  <tr>
    <td width="50%">Keluhan Utama
    <?php
    echo textarea_( 'txtkeluhan_utama', $KELUHAN_UTAMA, '300', 'required ckeditor', '[Keluhan Utama]' );
    ?></td>
     <td width="50%">Riwayat Penyakit (Sekarang, dahulu dan keluarga )
    <?php
    echo textarea_('txtriwayat_penyakit', $RIWAYAT_PENYAKIT, '300', 'ckeditor', '[Riwayat Penyakit]' );
    ?></td>
  </tr>

  <tr>
    <td width="50%">Riwayat Pengobatan Sebelumnya ( Termasuk konsumsi obat saat ini )<?php
    echo textarea_( 'txtriwayat_obat', $RIWAYAT_PENGOBATAN, '300', 'ckeditor', '[Riwayat Pengobatan]' );
    ?></td>
 
    <td width="50%">Riwayat Alergi<br>
   <?php
    $array_item = [ '0' => 'Tidak', '1' => 'Ya, Bahan Alergen' ];
    echo radio_with_text( 'alergi', $RIWAYAT_ALERGI, $array_item, '' );
    ?></td>
  </tr>
  
</table>