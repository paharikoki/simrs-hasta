<!-- S: DOWN SCORE -->
<table class="table table-bordered" width="100%">
			<tr>
				<td colspan="4"><strong>Down Score</strong></td>

			</tr>
			<tr>
				<td width="5%">No</td>
				<td width="20%">Indikator</td>
				<td width="65%">Skala</td>
				<td width="10%">Skor</td>
			</tr>
			<tr>
						<td>1</td>
						<td>Frekuensi Napas</td>
						<td><?php 
						$array_item=['< 60x/menit'=>'0','60-80x/menit'=>'1','>80x/menit'=>'2'];
						echo radio_keyval_simple_skoring_1('seldown_1',$DOWNSCORE_1,$array_item,'required');
							?></td>
						<td><span id="skor_down_1"><?=get_skor($DOWNSCORE_1)?></td>
			</tr>
			<tr>
						<td>2</td>
						<td>Retraksi</td>
						<td><?php 
						$array_item=['Tidak ada retraksi'=>'0','Retraksi ringan'=>'1','Retraksi berat'=>'2'];
						echo radio_keyval_simple_skoring_1('seldown_2',$DOWNSCORE_2,$array_item,'required');
							?></td>
						<td><span id="skor_down_2"><?=get_skor($DOWNSCORE_2)?></td>
			</tr>
			<tr>
						<td>3</td>
						<td>Sianosis</td>
						<td><?php 
						$array_item=['Tidak sianosis'=>'0','Sianosis hilang dengan O2'=>'1','Sianosis menetap walaupun diberi O2'=>'2'];
						echo radio_keyval_simple_skoring_1('seldown_3',$DOWNSCORE_3,$array_item,'required');
							?></td>
						<td><span id="skor_down_3"><?=get_skor($DOWNSCORE_3)?></td>
			</tr>
			 <tr>
						<td>4</td>
						<td>Air Entry</td>
						<td><?php 
						$array_item=['Udara masuk bilateral balik'=>'0','Penurunan ringan udara masuk'=>'1','Tidak ada udara masuk'=>'2'];
						echo radio_keyval_simple_skoring_1('seldown_4',$DOWNSCORE_4,$array_item,'required');
							?></td>
						<td><span id="skor_down_4"><?=get_skor($DOWNSCORE_4)?></td>
			</tr>
			<tr>
						<td>5</td>
						<td>Merintih</td>
						<td><?php 
						$array_item=['Tidak merintih'=>'0','Dapat didengar dengan stetoskop'=>'1','Dapat didengar tanpa alat bantu'=>'2'];
						echo radio_keyval_simple_skoring_1('seldown_5',$DOWNSCORE_5,$array_item,'required');
							?></td>
						<td><span id="skor_down_5"><?=get_skor($DOWNSCORE_5)?></td>
			</tr>
			
		<tr>
			<td colspan="3">Total Skor<br>
				
				<?=hidden_('txtdown_skor',$DOWNSCORE_SKOR)?>
				Kesimpulan :  <span id="kesimpulan_down" class="text-bold h5 text-info">
					
				<?php
				if ($DOWNSCORE_SKOR!='' && $DOWNSCORE_SKOR<4) {
					echo 'Tidak ada gawat napas';	
				} else if ($DOWNSCORE_SKOR>=4 && $DOWNSCORE_SKOR<=7) {
					 echo 'Gawat napas';	
				} else if ($DOWNSCORE_SKOR>7) {
					 echo 'Ancaman gagal napas (pemeriksaan gas darah harus dilakukan)';	
				} else if($DOWNSCORE_SKOR!='') {
					echo '';
				}  
				?>
				</span> 
			</td>
				<td><span id="skor_down_total"><?=get_skor($DOWNSCORE_SKOR)?></td>
		</tr>
</table>
<script>
/* s: skoring index barthel */
$('input[id^="seldown_"]').on('change', function() { 
	var total  = 0;
	var down =0 ;
	$('input[id^="seldown_"]:checked').each(function() {
			var down = getNum(parseInt($(this).attr('data-skor'))) || 0;
			total += down;
			var id = $(this).attr('id').split('_');
			$('span#skor_down_' + id[1]).text(down);
	});

	$('#skor_down_total').text(total);
	if (total<4) {
		var hasil_down ='Tidak ada gawat napas';
	 } else if (total>=4 && total<=7){
		var hasil_down ='Gawat napas';	 
	 } else if (total>7){
		var hasil_down = 'Ancaman gagal napas (pemeriksaan gas darah harus dilakukan)'; 	 
	 } 

	 $('#kesimpulan_down').text(hasil_down);	

	 $('input#txtdown_skor').val(total);	

});
/* e: skoring down score */
</script>
<!-- E: DOWN SCORE -->