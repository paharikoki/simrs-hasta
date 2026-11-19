<table class="table table-bordered" width="100%">
					<tr>
                <td colspan="3"><strong>Skrining Nutrisional dengan MST ( Malnutrition Screening Tool )</strong></td>
							
          </tr>
          <tr >
                <td width="5%">No</td>
							  <td width="85%">Parameter</td>
                <td width="10%">Skor</td>
          </tr>
            <tr>
							  <td>1</td>
                <td>Apakah pasien mengalami penurunan berat badan yang tidak diinginkan dalam 6 bulan terakhir ? <br>
								<?php 
									
								$array_item=['Tidak ada penurunan berat badan'=>'0','Tidak yakin / tidak tahu / terasa baju lebih longgar'=>'2']; 
       					echo radio_keyval_simple_skoring_1('selgizi_1',$RESIKO_MALNUTRISI_1,$array_item,'required');
								echo '<br>Jika Ya, berapa penurunan berat badan tersebut<br>';
								
								
								$array_item=['1-5 Kg'=>'1','6-10 Kg'=>'2','11-15 Kg'=>'3','> 15 Kg'=>'4'];
							  echo radio_keyval_simple_skoring_1('selgizi_1',$RESIKO_MALNUTRISI_1,$array_item,'required');
							
									?>
							  </td>
                <td><span id="skor_malnutrisi_1"><?=get_skor($RESIKO_MALNUTRISI_1)?></span></td>
            </tr>
						<tr>
							  <td>2</td>
                <td>Apakah asupan makan berkurang karena penurunan nafsu makan/kesulitan menerima makanan ? 
									<?php $array_item=['Ya'=>'1','Tidak'=>'0']; 
       						echo radio_keyval_simple_skoring('selgizi_2',$RESIKO_MALNUTRISI_2,$array_item,'required');
									?>
							  </td>
							<td><span id="skor_malnutrisi_2"><?=$RESIKO_MALNUTRISI_2?></span></td>
            </tr>
						<tr>
							  <td>&nbsp;</td>
                <td>Total Skor</td>
                <td> <div id="total_skor_gizi"><?=$RESIKO_MALNUTRISI_SKOR?></div>
									<?=hidden_('txtgizi_skor',$RESIKO_MALNUTRISI_SKOR)?></td>
            </tr>
						<tr>
							  <td>3</td>
                <td>Pasien dengan diagnosa khusus, <?php $array_item=['Ya'=>'1','Tidak'=>'0']; 
       echo radio_keyval_simple_skoring('selgizi_3',$RESIKO_MALNUTRISI_3,$array_item,'required').'<br>';
							echo '<div id="diagkhusus_ya">';		
							$array_item = ['DM'=>'1','CKD'=>'2','CVA'=>'3','Jantung'=>'4','Kemoterapi'=>'5','Geriatri'=>'6','Imunitas menurun'=>'7'];
									echo checkbox_lain('seldiagkhusus',$RESIKO_MALNUTRISI_PENYAKIT,$array_item,'150','','30'); 
									echo '</div>';
										?> <br>
								
									
<span id="gizi_kesimpulan" class="text-bold text-info h5">
    <?php
	if ($RESIKO_MALNUTRISI_SKOR<=1 && $RESIKO_MALNUTRISI_SKOR!='') {
	  echo 'Tidak Berisiko Malnutrisi';	
	} else if ($RESIKO_MALNUTRISI_SKOR>=2) {
		 echo 'Berisiko Malnutrisi, rujuk ke ahli gizi mendapatkan terapi gizi lebih lanjut';	
	} else {
		echo '';
	}  

	?>
    </span>
							  </td>
                <td></td>
          
      </td>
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