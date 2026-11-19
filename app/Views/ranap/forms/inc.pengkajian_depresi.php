<table class="table table-bordered" width="100%">
    <tr>
      <td colspan="4"><strong>Pengkajian Depresi (Geriatric Depression Scale)</strong>
	</tr>
	<tr>
	<td width="5%">No</td>
	<td width="55%">Pertanyaan</td>
	<td width="30%">Jawaban</td>
	<td width="10%">Skor</td>
	</tr>
	<tr>
	<td>1</td>
	<td>Apakah anda sebenernya puas dengan kehidupan anda?</td>
	<td><?php 
					$array_item=['Ya'=>'0','Tidak'=>'1'];
					echo radio_keyval_simple_skoring_1('seldepresi_1',$DEPRESI_1,$array_item,'required');
						?></td>
	<td><span id="skor_depresi_1"><?=get_skor($DEPRESI_1)?></td>
	</tr>
	<tr>
	<td>2</td>
	<td>Apakah anda telah meninggalkan banyak kegiatan dan minat/kesenangan anda ?</td>
	<td><?php 
					$array_item=['Ya'=>'1','Tidak'=>'0'];
					echo radio_keyval_simple_skoring_1('seldepresi_2',$DEPRESI_2,$array_item,'required');
						?></td>
	<td><span id="skor_depresi_2"><?=get_skor($DEPRESI_2)?></td>
	</tr>
	<tr>
		<td>3</td>
		<td>Apakah anda merasa kehidupan anda kosong?</td>
		<td><?php 
					$array_item=['Ya'=>'1','Tidak'=>'0'];
					echo radio_keyval_simple_skoring_1('seldepresi_3',$DEPRESI_3,$array_item,'required');
						?></td>
		<td><span id="skor_depresi_3"><?=get_skor($DEPRESI_3)?></td>
	</tr>
	<tr>
		<td>4</td>
		<td>Apakah anda sering merasa bosan?</td>
		<td><?php 
					$array_item=['Ya'=>'1','Tidak'=>'0'];
					echo radio_keyval_simple_skoring_1('seldepresi_4',$DEPRESI_4,$array_item,'required');
						?></td>
		<td><span id="skor_depresi_4"><?=get_skor($DEPRESI_4)?></td>
	</tr>
	<tr>
			<td>5</td>
			<td>Apakah anda mempunyai semangat yang baik setiap saat?</td>
			<td><?php 
					$array_item=['Ya'=>'0','Tidak'=>'1'];
					echo radio_keyval_simple_skoring_1('seldepresi_5',$DEPRESI_5,$array_item,'required');
						?></td>
			<td><span id="skor_depresi_5"><?=get_skor($DEPRESI_5)?></td>
	</tr>
	<tr>
			<td>6</td>
			<td>Apakah anda merasa sesuatu yang buruk akan terjadi pada anda?</td>
			<td><?php 
					$array_item=['Ya'=>'0','Tidak'=>'1'];
					echo radio_keyval_simple_skoring_1('seldepresi_6',$DEPRESI_6,$array_item,'required');
						?></td>
			<td><span id="skor_depresi_6"><?=get_skor($DEPRESI_6)?></td>
	</tr>
	<tr>
			<td>7</td>
			<td>Apakah anda merasa bahagia untuk sebagian besar hidup anda?</td>
			<td><?php 
					$array_item=['Ya'=>'1','Tidak'=>'0'];
					echo radio_keyval_simple_skoring_1('seldepresi_7',$DEPRESI_7,$array_item,'required');
						?></td>
			<td><span id="skor_depresi_7"><?=get_skor($DEPRESI_7)?></td>
	</tr>
	<tr>
			<td>8</td>
			<td>Apakah anda sering merasa tidak berdaya?</td>
			<td><?php 
					$array_item=['Ya'=>'1','Tidak'=>'0'];
					echo radio_keyval_simple_skoring_1('seldepresi_8',$DEPRESI_8,$array_item,'required');
						?></td>
			<td><span id="skor_depresi_8"><?=get_skor($DEPRESI_8)?></td>
	</tr>
	<tr>
			<td>9</td>
			<td>Apakah anda lebih sering di rumah daripada pergi keluar dan mengerjakan sesuatu hal yang baru?</td>
			<td><?php 
					$array_item=['Ya'=>'1','Tidak'=>'0'];
					echo radio_keyval_simple_skoring_1('seldepresi_9',$DEPRESI_9,$array_item,'required');
						?></td>
			<td><span id="skor_depresi_9"><?=get_skor($DEPRESI_9)?></td>
	</tr>
	<tr>
			<td>10</td>
			<td>Apakah anda merasa mempunyai banyak masalah dengan daya ingat anda dibandingkan kebanyakan orang?</td>
			<td><?php 
					$array_item=['Ya'=>'1','Tidak'=>'0'];
					echo radio_keyval_simple_skoring_1('seldepresi_10',$DEPRESI_10,$array_item,'required');
						?></td>
			<td><span id="skor_depresi_10"><?=get_skor($DEPRESI_10)?></td>
	</tr>
	<tr>
			<td>11</td>
			<td>Apakah anda pikir bahwa kehidupan anda sekarang menyenangkan?</td>
			<td><?php 
					$array_item=['Ya'=>'0','Tidak'=>'1'];
					echo radio_keyval_simple_skoring_1('seldepresi_11',$DEPRESI_11,$array_item,'required');
						?></td>
			<td><span id="skor_depresi_11"><?=get_skor($DEPRESI_11)?></td>
	</tr>
	<tr>
			<td>12</td>
			<td>Apakah anda merasa tidak berharga seperti perasaan anda saat ini?</td>
			<td><?php 
					$array_item=['Ya'=>'1','Tidak'=>'0'];
					echo radio_keyval_simple_skoring_1('seldepresi_12',$DEPRESI_12,$array_item,'required');
						?></td>
			<td><span id="skor_depresi_12"><?=get_skor($DEPRESI_12)?></td>
	</tr>
	<tr>
			<td>13</td>
			<td>Apakah anda merasa penuh semangat?</td>
			<td><?php 
					$array_item=['Ya'=>'0','Tidak'=>'1'];
					echo radio_keyval_simple_skoring_1('seldepresi_13',$DEPRESI_13,$array_item,'required');
						?></td>
			<td><span id="skor_depresi_13"><?=get_skor($DEPRESI_13)?></td>
	</tr>
	<tr>
			<td>14</td>
			<td>Apakah anda merasa bahwa keadaan anda tidak ada harapan?</td>
			<td><?php 
					$array_item=['Ya'=>'1','Tidak'=>'0'];
					echo radio_keyval_simple_skoring_1('seldepresi_14',$DEPRESI_14,$array_item,'required');
						?></td>
			<td><span id="skor_depresi_14"><?=get_skor($DEPRESI_14)?></td>
	</tr>
	<tr>
			<td>15</td>
			<td>Apakah anda pikir bahwa orang lain, lebih baik keadaannya daripada anda?</td>
			<td><?php 
					$array_item=['Ya'=>'1','Tidak'=>'0'];
					echo radio_keyval_simple_skoring_1('seldepresi_15',$DEPRESI_15,$array_item,'required');
						?></td>
			<td><span id="skor_depresi_15"><?=get_skor($DEPRESI_15)?></td>
	</tr>
	<tr>
		<td colspan="3">Total Skor<br>
			<?=hidden_('txtdepresi_skor',$DEPRESI_SKOR)?>
	Kesimpulan :  <span id="kesimpulan_depresi" class="text-bold h5 text-info">
	<?php
	if ($DEPRESI_SKOR>=5 && $DEPRESI_SKOR<=9) {
		echo 'Kemungkinan Depresi';	
	} else if ($DEPRESI_SKOR>=10) {
			echo 'Depresi';	
	} else  if($DEPRESI_SKOR!=''){
		echo '';
	}  
	?>
	</span> 
		<br></td>
		<td><span id="skor_depresi_total"><?=get_skor($DEPRESI_SKOR)?></span></td>
	</tr>
</table>
<script>
 /* s: skoring morse fall */
 $('input[id^="seldepresi_"]').on('change', function() { 
	var total  = 0;
	var depresi =0 ;
	$('input[id^="seldepresi_"]:checked').each(function() {
			var depresi = getNum(parseInt($(this).attr('data-skor'))) || 0;
			total += depresi;
			var id = $(this).attr('id').split('_');
			$('span#skor_depresi_' + id[1]).text(depresi);
	});

	$('#skor_depresi_total').text(total);
	if (total>=5 && total<=9){
			var hasil_depresi ='Kemungkinan Depresi';	 
	 } else if (total>=10){
			var hasil_depresi = 'Depresi'; 	 
	 } 

	 $('#kesimpulan_depresi').text(hasil_depresi);	

	 $('input#txtdepresi_skor').val(total);	

});
 /* e: skoring morse fall */
</script>