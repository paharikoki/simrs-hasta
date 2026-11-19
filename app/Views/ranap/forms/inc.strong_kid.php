<table class="table table-bordered table-hover" width="100%">
					<tr>
                <td colspan="3"><strong>Skrining Nutrisional dengan Strong Kid</strong></td>
							
          </tr>
          <tr>
                <td width="5%">No</td>
				<td>Parameter</td>
                <td width="10%">Skor</td>
            </tr>
            <tr>
							  <td>1</td>
                <td>Apakah pasien tampak kurus? <br>
								<?php
       				    $array_item=['Tidak'=>'0','Ya'=>'1']; 
       						echo radio_keyval_simple_skoring('selgizi_1',$RESIKO_MALNUTRISI_1,$array_item,'required');
							// echo $RESIKO_MALNUTRISI_1;
									?>
							  </td>
                <td><span id="skor_malnutrisi_1"><?=$RESIKO_MALNUTRISI_1?></span></td>
            </tr>
						<tr>
							  <td>2</td>
                <td>Apakah terdapat penurunan berat badan selama satu bulan terakhir? (Berdasarkan penilaian obyektif data berat badan bila ada atau penilaian subyektif orang tua pasien atau untuk bayi < 1 tahun berat badan tidak naik selama 3 bulan terakhir) <br>
									<?php  $array_item=['Tidak'=>'0','Ya'=>'1']; 
       						echo radio_keyval_simple_skoring('selgizi_2',$RESIKO_MALNUTRISI_2,$array_item,'required');
									?>
							  </td>
							<td><span id="skor_malnutrisi_2"><?=$RESIKO_MALNUTRISI_2?></span></td>
            </tr>
						<tr>
							  <td>3</td>
                <td>Apakah terdapat salah satu dari kondisi ini? (Diare >= 5 kali/hari dan muntah > 3 kali/hari dalam seminggu terakhir atau asupan makanan berkurang selama 1 minggu terakhir) <br>
									<?php  $array_item=['Tidak'=>'0','Ya'=>'1']; 
       						echo radio_keyval_simple_skoring('selgizi_3',$RESIKO_MALNUTRISI_3,$array_item,'required');
									?>
							  </td>
							<td><span id="skor_malnutrisi_3"><?=$RESIKO_MALNUTRISI_3?></span></td>
            </tr>
						<tr>
							  <td>4</td>
                <td>Apakah terdapat penyakit atau keadaan yang mengakibatkan pasien berisiko mengalami malnutrisi? <br> <?php $array_item=['Ya'=>'1','Tidak'=>'0']; 
       echo radio_keyval_simple_skoring('selgizi_4',$RESIKO_MALNUTRISI_4,$array_item,'required').'<br>';
							echo '<div id="diagkhusus_ya">';		
							$array_item = ['DM'=>'1','CKD'=>'2','CVA'=>'3','Jantung'=>'4','Kemoterapi'=>'5','Geriatri'=>'6','Imunitas menurun'=>'7'];
									echo checkbox_lain('seldiagkhusus',$RESIKO_MALNUTRISI_PENYAKIT,$array_item,'150','','30'); 
									echo '</div>';
										?> <br>
								
										<strong class="text-bold text-info h5">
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
    </div <br>
							  </td>
							<td><span id="skor_malnutrisi_4"><?=$RESIKO_MALNUTRISI_4?></span></td>
            </tr>
						<tr>
							  <td>&nbsp;</td>
                <td>Total Skor</td>
                <td><div id="total_skor_gizi"><?=$RESIKO_MALNUTRISI_SKOR?></div><input type="hidden" value="<?=$RESIKO_MALNUTRISI_SKOR?>" name="txtgizi_skor" id="txtgizi_skor"></td>
            </tr>
						<tr>
							  <td></td>
                <td> Kesimpulan : 
								
										<span id="gizi_kesimpulan" class="text-bold text-info h5">

    <?php
	if ($RESIKO_MALNUTRISI_SKOR!='' &&  $RESIKO_MALNUTRISI_SKOR==0) {
	  echo 'Risiko Rendah';								 
	} else if ($RESIKO_MALNUTRISI_SKOR>=1 && $RESIKO_MALNUTRISI_SKOR<=3) {
	  echo 'Risiko Sedang';	
	} else if ($RESIKO_MALNUTRISI_SKOR>=4 && $RESIKO_MALNUTRISI_SKOR<=5) {
		 echo 'Risiko Tinggi';	
	} else {
		echo '';
	}  

	?>
   </span>
   <br>*) Bila risiko sedang dan tinggi atau pasien dengan diagnosis/kondisi khusus,pasien beresiko malnutrisi, konsulkan ke ahli gizi		 
 </td>
                <td></td>
            </tr>
</table>

<script>
	 /* s: skoring malnutrisi */
     <?php if($RESIKO_MALNUTRISI_4=='1') { ?>
	$('#diagkhusus_ya').show();
  <?php } else { ?>
	$('#diagkhusus_ya').hide();
	<?php } ?>
  $('input#selgizi_1,input#selgizi_2,input#selgizi_3,input#selgizi_4').change(function(event){
 	event.preventDefault();
	<?php 
	for ($i=1;$i<=4;$i++) :  
	
 	echo 'var gizi'.$i.' = $(\'input#selgizi_'.$i.':checked\').attr(\'data-skor\');'; 
		echo  '$(\'span#skor_malnutrisi_'.$i.'\').text(gizi'.$i.');';
	 endfor; 
	 ?>

var gizi4 = $('input#selgizi_4:checked').attr('data-skor');
	
	if (gizi4==1) {
  $('#diagkhusus_ya').show();
  $('#seldiagkhusus').addClass('required');
	} else  {
  $('#diagkhusus_ya').hide();
  $('#seldiagkhusus').prop('checked', false).removeClass('required');
  $('#txtseldiagkhusus').val('').removeClass('required');
  }		 

		var total_gizi = getNum(parseInt(gizi1))+getNum(parseInt(gizi2))+getNum(parseInt(gizi3))+getNum(parseInt(gizi4));
   if (total_gizi==0) { 
	  var hasil_gizi ='Risiko Rendah';
	 } else if (total_gizi>=1 && total_gizi<=3) {
	   var hasil_gizi='Risiko Sedang';
	 } else if (total_gizi>=4 && total_gizi<=5) {
	   var hasil_gizi='Risiko Tinggi';
	 } else {
	   var hasil_gizi='';
	 }
	 $('span#gizi_kesimpulan').text(hasil_gizi);	
	 $('#total_skor_gizi').text(total_gizi);	
	 $('input#txtgizi_skor').val(total_gizi);	
	 
	});
 /* e: skoring malnutrisi */
</script>	