<!-- S: INDEX BARTHEL -->
<table class="table table-bordered" width="100%">
			<tr>
				<td colspan="4"><strong>Fungsional (Barthel Index)</strong></td>

			</tr>
			<tr>
				<td width="5%">No</td>
				<td width="20%">Fungsi</td>
				<td width="65%">&nbsp;</td>
				<td width="10%">Skor</td>
			</tr>
			<tr>
						<td>1</td>
						<td>Mengontrol BAB</td>
						<td><?php 
						$array_item=['Inkontinen/tidak teratur(perlu enema)'=>'0','Kadang inkontinen(1x seminggu)'=>'5','Kontinen teratur'=>'10'];
						echo radio_keyval_simple_skoring_1('selbarthel_1',$BARTHEL_1,$array_item,'required');
							?></td>
						<td><span id="skor_barthel_1"><?=get_skor($BARTHEL_1)?></td>
			</tr>
			<tr>
						<td>2</td>
						<td>Mengontrol BAK</td>
						<td><?php 
						$array_item=['Inkontinen/pakai kateter dan tidak terkontrol'=>'0','Kadang inkontinen (max 1x24jam)'=>'5','Mandiri'=>'10'];
						echo radio_keyval_simple_skoring_1('selbarthel_2',$BARTHEL_2,$array_item,'required');
							?></td>
						<td><span id="skor_barthel_2"><?=get_skor($BARTHEL_2)?></td>
			</tr>
			<tr>
						<td>3</td>
						<td>Membersihkan diri (lap muka,sisir rambut,sikat gigi)</td>
						<td><?php 
						$array_item=['Butuh pertolongan orang lain'=>'0','Mandiri'=>'5'];
						echo radio_keyval_simple_skoring_1('selbarthel_3',$BARTHEL_3,$array_item,'required');
							?></td>
						<td><span id="skor_barthel_3"><?=get_skor($BARTHEL_3)?></td>
			</tr>
			 <tr>
						<td>4</td>
						<td>Penggunaan toilet, pergi ke dalam WC (melepas, memakai celana, menyeka, menyiram)</td>
						<td><?php 
						$array_item=['Tidak bisa ke toilet, terbaring ditempat tidur'=>'0','Perlu pertolongan pada beberapa aktivitas terapi, dapat mengerjakan sendiri beberapa aktivtas lain'=>'5','Dapat pergi ke toilet'=>'10'];
						echo radio_keyval_simple_skoring_1('selbarthel_4',$BARTHEL_4,$array_item,'required');
							?></td>
						<td><span id="skor_barthel_4"><?=get_skor($BARTHEL_4)?></td>
			</tr>
			<tr>
						<td>5</td>
						<td>Makan</td>
						<td><?php 
						$array_item=['Tidak mampu'=>'0','Perlu seseorang menolong memotong makanan'=>'5','Mandiri'=>'10'];
						echo radio_keyval_simple_skoring_1('selbarthel_5',$BARTHEL_5,$array_item,'required');
							?></td>
						<td><span id="skor_barthel_5"><?=get_skor($BARTHEL_5)?></td>
			</tr>
			<tr>
						<td>6</td>
						<td>Berpindah tempat dari tidur ke duduk</td>
						<td><?php 
						$array_item=['Tidak mampu'=>'0','Perlu banyak bantuan untuk bisa duduk (2 orang)'=>'5','Bantuan 1 orang'=>'10','Mandiri'=>'15'];
						echo radio_keyval_simple_skoring_1('selbarthel_6',$BARTHEL_6,$array_item,'required');
							?></td>
						<td><span id="skor_barthel_6"><?=get_skor($BARTHEL_6)?></td>
			</tr>
			<tr>
						<td>7</td>
						<td>Mobilisasi/berjalan</td>
						<td><?php 
						$array_item=['Tidak mampu'=>'0','Dengan kursi roda'=>'5','Bantuan 1 orang'=>'10','Mandiri'=>'15'];
						echo radio_keyval_simple_skoring_1('selbarthel_7',$BARTHEL_7,$array_item,'required');
							?></td>
						<td><span id="skor_barthel_7"><?=get_skor($BARTHEL_7)?></td>
			</tr>
			<tr>
						<td>8</td>
						<td>Memakai baju</td>
						<td><?php 
						$array_item=['Tergantung pada orang lain'=>'0','Sebagian dibantu ( misal mengancing baju)'=>'5','Mandiri'=>'10'];
						echo radio_keyval_simple_skoring_1('selbarthel_8',$BARTHEL_8,$array_item,'required');
							?></td>
						<td><span id="skor_barthel_8"><?=get_skor($BARTHEL_8)?></td>
			</tr>
			<tr>
						<td>9</td>
						<td>Naik turun tangga</td>
						<td><?php 
						$array_item=['Tidak mampu'=>'0','Butuh pertolongan'=>'5','Mandiri'=>'10'];
						echo radio_keyval_simple_skoring_1('selbarthel_9',$BARTHEL_9,$array_item,'required');
							?></td>
						<td><span id="skor_barthel_9"><?=get_skor($BARTHEL_9)?></td>
			</tr>
			<tr>
						<td>10</td>
						<td>Mandi</td>
						<td><?php 
						$array_item=['Tergantung pada orang lain'=>'0','Mandiri'=>'5'];
						echo radio_keyval_simple_skoring_1('selbarthel_10',$BARTHEL_10,$array_item,'required');
							?></td>
						<td><span id="skor_barthel_10"><?=get_skor($BARTHEL_10)?></td>
			</tr>
		<tr>
			<td colspan="3">Total Skor<br>
				
				<?=hidden_('txtbarthel_skor',$BARTHEL_SKOR)?>
				Kesimpulan :  <span id="kesimpulan_barthel" class="text-bold h5 text-info">
					
				<?php
				if ($BARTHEL_SKOR!='' && $BARTHEL_SKOR<=60) {
					echo 'Ketergantungan Total';	
				} else if ($BARTHEL_SKOR>=61 && $BARTHEL_SKOR<=89) {
					 echo 'Ketergantungan Partial';	
				} else if ($BARTHEL_SKOR>=90 && $BARTHEL_SKOR<=94) {
					 echo 'Ketergantungan Minimal';	
				} else if ($BARTHEL_SKOR>=95 && $BARTHEL_SKOR<=100) {
					 echo 'Mandiri';	
				} else if($BARTHEL_SKOR!='') {
					echo '';
				}  
				?>
				</span> 
			</td>
				<td><span id="skor_barthel_total"><?=get_skor($BARTHEL_SKOR)?></td>
		</tr>
</table>
<script>
/* s: skoring index barthel */
$('input[id^="selbarthel_"]').on('change', function() { 
	var total  = 0;
	var barthel =0 ;
	$('input[id^="selbarthel_"]:checked').each(function() {
			var barthel = getNum(parseInt($(this).attr('data-skor'))) || 0;
			total += barthel;
			var id = $(this).attr('id').split('_');
			$('span#skor_barthel_' + id[1]).text(barthel);
	});

	$('#skor_barthel_total').text(total);
	if (total<=60) {
		 var hasil_barthel ='Ketergantungan Total';
	 } else if (total>=61 && total<=89){
			var hasil_barthel ='Ketergantungan Partial';	 
	 } else if (total>=90 && total<=94){
			var hasil_barthel = 'Ketergantungan Minimal'; 	 
	 } else if (total>=95 && total<=100){
			var hasil_barthel = 'Mandiri'; 	 
	 }

	 $('#kesimpulan_barthel').text(hasil_barthel);	

	 $('input#txtbarthel_skor').val(total);	

});
/* e: skoring index barthel */
</script>
<!-- E: INDEX BARTHEL -->