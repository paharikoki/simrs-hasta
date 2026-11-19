<table border="1" cellpadding="2" cellspacing="0" class="font11" width="100%">
  <tr>
    <td width="25%">Konsultasi</td>
    <td><?php
    $sel = ( $KONSULTASI_KEPADA != '' && $KONSULTASI_JAM != '' ) ? ' Ada' : 'Tidak Ada';
    echo $sel;
    ?>
      </td>
  </tr>
</table>
<?php if ($KONSULTASI_KEPADA != '' && $KONSULTASI_JAM != '') : ?>
<table border="1" cellpadding="2" cellspacing="0" class="font11" width="100%">
  <tr>
    <td width="50%"><strong><u>KONSULTASI (BILA ADA)</u></strong></td>
    <td width="50%"><strong><u>JAWABAN KONSULTASI (Catat-Baca-Konfirmasi)</u></strong></td>
  </tr>
  <tr>
    <td>Kepada :
		 <?php echo $this->simrs->get_nama_karyawan($KONSULTASI_KEPADA); ?> <br>
      <p>Jam : <?=$KONSULTASI_JAM?>
      </p>
      <p>S-B-A-R :
				<?=$KONSULTASI_SITUATION?></p>
      
      </td>
    <td valign="top">
				<?=$KONSULTASI_JAWABAN?>
		
      <?php
      include( APPPATH . "Views/rajal/jawaban_konsul_print.php" );
      ?></td>
  </tr>
</table>
<?php endif; ?>	