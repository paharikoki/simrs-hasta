   <br>
        <?php if (trim($KONSULTASI_TAMBAHAN_JAWABAN)!='') : ?>
<strong>Tambahan Catatan :</strong><br>
<?=$KONSULTASI_TAMBAHAN_JAWABAN?>
<?php endif; 

	 if (session()->get('idp')==$KONSULTASI_JAWABAN_NIP) : ?>
      <a href="#" title="Beri Jawaban Konsul" class="btn btn-sm btn-primary" id="beri_jawaban" OnCLick="popUp('<?=base_url()?>rawatjalan/form_jawaban_konsul_rajal?idx=<?=$idxdaftar?>&idt=<?=$idxterapi?>');" ><i class="fa fa-reply" ></i></a> 
	 <?php endif; 
	 echo '<br><br>';
if ($KONSULTASI_JAWABAN_DATE!=''):

		echo 'Telah dijawab dan diperiksa kebenarannya oleh';
		echo $this->simrs->dsp_ttd_large($KONSULTASI_JAWABAN_NIP);
		echo dateformatindo($KONSULTASI_JAWABAN_DATE);
	endif;
?>