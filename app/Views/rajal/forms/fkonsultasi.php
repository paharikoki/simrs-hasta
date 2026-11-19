
<table class="table table-bordered table-hover">
  <tr>
    <td width="50%"><strong><u>KONSULTASI (BILA ADA)</u></strong></td>
    <td width="50%"><strong><u>JAWABAN KONSULTASI (Catat-Baca-Konfirmasi)</u></strong></td>
  </tr>
  <tr>
    <td>Kepada :
			<?=$this->simrs->get_alldokter($KONSULTASI_KEPADA,'1')?> <br>
      <p>Jam : <?=text_datetime('txtkonsultasi_jam',$KONSULTASI_TANGGAL,'20','required','[Tanggal Konsultasi]')?>
    
      </p>
      <p>S-B-A-R :
				<?=textarea_( 'txtsituation', $KONSULTASI_SITUATION, '500', 'required', '[S-B-A-R]' );?></p>
     
      </td>
    <td valign="top">
				<?=textarea_( 'txtjawaban_konsultasi',$KONSULTASI_JAWABAN, '500', '', '[Jawaban Konsultasi]' );?>
		
      <?php
      include( APPPATH . "Views/rajal/forms/jawaban_konsul.php" );
      ?></td>
  </tr>
</table>
