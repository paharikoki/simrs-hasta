<table class="table table-bordered" width="100%">
    <tr>
      <td colspan="4"><strong>Asesmen Risiko Jatuh (Morse Fall Scale)</strong>
		</tr>
		<tr>
				<td width="5%">No</td>
			<td width="20%">Faktor Risiko</td>
			<td width="65%">Skala</td>
			<td width="10%">Skor</td>
		</tr>
		<tr>
			<td>1</td>
			<td>Riwayat Jatuh</td>
			<td><?php 
								$array_item=['Ya'=>'25','Tidak'=>'0'];
							  echo radio_keyval_simple_skoring_1('selmorse_1',$MORSEFALL_1,$array_item,'required');
									?></td>
			<td><span id="skor_morse_1"><?=get_skor($MORSEFALL_1)?></td>
		</tr>
		<tr>
				<td>2</td>
				<td>Diagnosis Sekunder (>= 2 Diagnosis Medis)</td>
				<td><?php 
								$array_item=['Ya'=>'15','Tidak'=>'0'];
							  echo radio_keyval_simple_skoring_1('selmorse_2',$MORSEFALL_2,$array_item,'required');
									?></td>
				<td><span id="skor_morse_2"><?=get_skor($MORSEFALL_2)?></td>
		</tr>
		<tr>
					<td>3</td>
					<td>Alat Bantu</td>
					<td><?php 
								$array_item=['Berpegangan pada perabot'=>'30','Tongkat/alat penopang'=>'15','tidak ada/kursi roda/perawat/tirah baring'=>'0'];
							  echo radio_keyval_simple_skoring_1('selmorse_3',$MORSEFALL_3,$array_item,'required');
									?></td>
					<td><span id="skor_morse_3"><?=get_skor($MORSEFALL_3)?></td>
	</tr>
		<tr>
					<td>4</td>
					<td>Terpasang Infus</td>
					<td><?php 
								$array_item=['Ya'=>'20','Tidak'=>'0'];
							  echo radio_keyval_simple_skoring_1('selmorse_4',$MORSEFALL_4,$array_item,'required');
									?></td>
					<td><span id="skor_morse_4"><?=get_skor($MORSEFALL_4)?></td>
	</tr>
			<tr>
						<td>5</td>
						<td>Gaya Berjalan</td>
						<td><?php 
								$array_item=['Terganggu'=>'20','Lemah'=>'10','Normal/tirah baring/imobilisasi'=>'0'];
							  echo radio_keyval_simple_skoring_1('selmorse_5',$MORSEFALL_5,$array_item,'required');
									?></td>
						<td><span id="skor_morse_5"><?=get_skor($MORSEFALL_5)?></td>
			</tr>
			<tr>
						<td>6</td>
						<td>Status Mental</td>
						<td><?php 
								$array_item=['Sering lupa akan keterbatasan yang dimiliki'=>'15','Sadar akan kemampuan sendiri'=>'0'];
							  echo radio_keyval_simple_skoring_1('selmorse_6',$MORSEFALL_6,$array_item,'required');
									?></td>
						<td><span id="skor_morse_6"><?=get_skor($MORSEFALL_6)?></td>
	</tr>
				<tr>
					<td colspan="3">Total Skor<br>
					 <?=hidden_('txtmorse_skor',$MORSEFALL_SKOR)?>
				Kesimpulan :  <span id="kesimpulan_morsefall" class="text-bold h5 text-info">
				<?php
				if ($MORSEFALL_SKOR!='' && $MORSEFALL_SKOR<=24) {
					echo 'Risiko Rendah';	
				} else if ($MORSEFALL_SKOR>=25 && $MORSEFALL_SKOR<=44) {
					 echo 'Risiko Sedang';	
				} else if ($MORSEFALL_SKOR>=45) {
					 echo 'Risiko Tinggi';	
				} else  if($MORSEFALL_SKOR!=''){
					echo '';
				}  
				?>
				</span> 
					<br>*) jika ditemukan risiko sedang atau tinggi, pasang gelang penanda risiko jatuh dan lakukan pencegahan risiko jatuh
					</td>
					<td><span id="skor_morse_total"><?=get_skor($MORSEFALL_SKOR)?></span></td>
				</tr>
</table>
<script>
 /* s: skoring morse fall */
 $('input[id^="selmorse_"]').on('change', function() { 
	var total  = 0;
	var morsefall =0 ;
	$('input[id^="selmorse_"]:checked').each(function() {
			var morsefall = getNum(parseInt($(this).attr('data-skor'))) || 0;
			total += morsefall;
			var id = $(this).attr('id').split('_');
			$('span#skor_morse_' + id[1]).text(morsefall);
	});

	$('#skor_morse_total').text(total);
	if (total<=24) {
		 var hasil_morse ='Risiko Rendah';
	 } else if (total>=25 && total<=44){
			var hasil_morse ='Risiko Sedang';	 
	 } else if (total>=45){
			var hasil_morse = 'Risiko Tinggi'; 	 
	 } 

	 $('#kesimpulan_morsefall').text(hasil_morse);	

	 $('input#txtmorse_skor').val(total);	

});
 /* e: skoring morse fall */
</script>