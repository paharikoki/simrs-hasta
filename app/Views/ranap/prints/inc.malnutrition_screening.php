<table border="1" cellpadding="2" cellspacing="0" class="font11" width="100%">
					<tr>
                <td colspan="3"><strong>Skrining Nutrisional dengan MST ( Malnutrition Screening Tool )</strong></td>
							
          </tr>
		 
                <td>No</td>
							  <td>Parameter</td>
                <td>Skor</td>
            </tr>
            <tr valign="top">
							  <td>1</td>
                <td>Apakah pasien mengalami penurunan berat badan yang tidak diinginkan dalam 6 bulan terakhir ? <br>
								<?php 	
								  echo str_replace('#',' (',$RESIKO_MALNUTRISI_1).' )';
									?>
							  </td>
                <td><span id="skor_malnutrisi_1"><?=get_skor($RESIKO_MALNUTRISI_1)?></span></td>
            </tr>
						<tr valign="top">
							  <td>2</td>
                <td>Apakah asupan makan berkurang karena penurunan nafsu makan/kesulitan menerima makanan ? 
									<?php $array_item=['Ya'=>'1','Tidak'=>'0']; 
										echo extract_radio_single($RESIKO_MALNUTRISI_2, $array_item);
       					
									?>
							  </td>
							<td><span id="skor_malnutrisi_2"><?=$RESIKO_MALNUTRISI_2?></span></td>
            </tr>
						<tr valign="top">
							  <td>&nbsp;</td>
                <td>Total Skor</td>
                <td><div id="total_skor_gizi"><?=$RESIKO_MALNUTRISI_SKOR?></div><input type="hidden" value="<?=$RESIKO_MALNUTRISI_SKOR?>" name="txtgizi_skor" id="txtgizi_skor"></td>
            </tr>
						<tr valign="top">
							  <td>3</td>
                <td>Pasien dengan diagnosa khusus, <?php $array_item=['Ya'=>'1','Tidak'=>'0']; 
								if ($RESIKO_MALNUTRISI_3=='0') {
       						echo  'Tidak (0)';
								} else { 
									echo  'Ya (1), ';
									$array_item = ['DM'=>'1','CKD'=>'2','CVA'=>'3','Jantung'=>'4','Kemoterapi'=>'5','Geriatri'=>'6','Imunitas menurun'=>'7'];
									echo extract_checkbox_val($RESIKO_MALNUTRISI_PENYAKIT,$array_item); 
								}
										?> <br>
								
										<strong class="text-bold">Kesimpulan :
<div id="gizi_kesimpulan">
    <?php
	if ($RESIKO_MALNUTRISI_SKOR<=1 && $RESIKO_MALNUTRISI_SKOR!='') {
	  echo 'Tidak Berisiko Malnutrisi';	
	} else if ($RESIKO_MALNUTRISI_SKOR>=2) {
		 echo 'Berisiko Malnutrisi, rujuk ke ahli gizi mendapatkan terapi gizi lebih lanjut';	
	} else {
		echo '';
	}  

	?>
    </div></strong>
							  </td>
                <td></td>
            </tr>
        

</table>
<script>
	 /* s: skoring malnutrisi */
	<?php if($RESIKO_MALNUTRISI_3=='1') { ?>
	$('#diagkhusus_ya').show();
	 $('#seldiagkhusus').addClass('required');
  <?php } else { ?>
	$('#diagkhusus_ya').hide();
	 $('#seldiagkhusus').prop('checked', false).removeClass('required');
  $('#txtseldiagkhusus').val('').removeClass('required');
	<?php } ?>
  $('input#selgizi_1,input#selgizi_2,input#selgizi_3').on('change',function(){
	<?php 
	for ($i=1;$i<=2;$i++) :  
	
 	echo 'var gizi'.$i.' = $(\'input#selgizi_'.$i.':checked\').attr(\'data-skor\');'; 
		echo  '$(\'span#skor_malnutrisi_'.$i.'\').text(gizi'.$i.');';
	 endfor; 
	 ?>
	var gizi3 = $('input#selgizi_3:checked').attr('data-skor');
	
	if (gizi3==1) {
  $('#diagkhusus_ya').show();
  $('#seldiagkhusus').addClass('required');
	} else  {
  $('#diagkhusus_ya').hide();
  $('#seldiagkhusus').prop('checked', false).removeClass('required');
  $('#txtseldiagkhusus').val('').removeClass('required');
  }	
		

	 var total_gizi = getNum(parseInt(gizi1))+getNum(parseInt(gizi2));
	/* if (total_gizi<=1 && total_gizi=='') {
		 var hasil_gizi ='Tidak Berisiko Malnutrisi';
	 } 
 	 else*/ if (total_gizi>=2 || gizi3==1) { 
	  var hasil_gizi ='Berisiko Malnutrisi, rujuk ke ahli gizi mendapatkan terapi gizi lebih lanjut';
	 } else {
	   var hasil_gizi='Tidak Berisiko Malnutrisi';
	 }
	 $('#gizi_kesimpulan').text(hasil_gizi);	
	 $('#total_skor_gizi').text(total_gizi);	
	 $('input#txtgizi_skor').val(total_gizi);	
	 
	});
 /* e: skoring malnutrisi */
</script>	