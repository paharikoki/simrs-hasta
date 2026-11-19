<table class="table table-bordered" width="100%">
    <tr>
      <td colspan="4"><strong>Asesmen Risiko Jatuh (Humty Dumty)</strong>
		</tr>
		<tr>
			<td width="5%">No</td>
			<td width="20%">Faktor Risiko</td>
			<td width="65%">Skala</td>
			<td width="10%">Skor</td>
		</tr>
		<tr>
			<td>1</td>
			<td>Umur</td>
			<td><?php 
				$array_item=['< 3 tahun'=>'4','>= 3 - < 7 tahun'=>'3','>=7 - < 13 tahun'=>'2','>= 13 tahun'=>'1'];
				echo radio_keyval_simple_skoring_1('selhumty_1',@$HUMTY_1,$array_item,'');
				?>
			</td>
			<td><span id="skor_humty_1"><?=get_skor($HUMTY_1)?></td>
		</tr>
		<tr>
				<td>2</td>
				<td>Jenis Kelamin</td>
				<td><?php 
					$array_item=['Laki-laki'=>'2','Wanita'=>'1'];
					echo radio_keyval_simple_skoring_1('selhumty_2',$HUMTY_2,$array_item,'');
					?>
				</td>
				<td><span id="skor_humty_2"><?=get_skor($HUMTY_2)?></td>
		</tr>
		<tr>
					<td>3</td>
					<td>Diagnosis</td>
					<td><?php 
								$array_item=['Neurologi'=>'4','Respiratori, dehidrasi, anemia, anorexia, syncope'=>'3','Perilaku'=>'2','Lain-lain'=>'1'];
							  echo radio_keyval_simple_skoring_1('selhumty_3',$HUMTY_3,$array_item,'');
									?></td>
					<td><span id="skor_humty_3"><?=get_skor($HUMTY_3)?></td>
	</tr>
		<tr>
					<td>4</td>
					<td>Gangguan Kognitif</td>
					<td><?php 
								$array_item=['Keterbatasan daya pikir'=>'3','Pelupa, berkurangnya orientasi sekitar'=>'1','Dapat menggunakan daya pikir tanpa hambatan'=>'1'];
							  echo radio_keyval_simple_skoring_1('selhumty_4',$HUMTY_4,$array_item,'');
									?></td>
					<td><span id="skor_humty_4"><?=get_skor($HUMTY_4)?></td>
	</tr>
			<tr>
						<td>5</td>
						<td>Faktor Lingkungan</td>
						<td><?php 
								$array_item=['Riwayat jatuh atau bayi/balita yang ditempatkan di tempat tidur'=>'4','Pasien yang menggunakan alat bantu/bayi balita dalam ayunan'=>'3','Pasien di tempat tidur standar'=>'2','Area pasien rawat jalan'=>'1'];
							  echo radio_keyval_simple_skoring_1('selhumty_5',$HUMTY_5,$array_item,'');
									?></td>
						<td><span id="skor_humty_5"><?=get_skor($HUMTY_5)?></td>
			</tr>
			<tr>
						<td>6</td>
						<td>Respon terhadap pembedahan, sedasi dan anestesi</td>
						<td><?php 
								$array_item=['Dalam 24 jam'=>'3','Dalam 48 jam'=>'2','Lebih dari 48 jam/tidak ada respon'=>'1'];
							  echo radio_keyval_simple_skoring_1('selhumty_6',$HUMTY_6,$array_item,'');
									?></td>
						<td><span id="skor_humty_6"><?=get_skor($HUMTY_6)?></td>

			</tr>
			<tr>
						<td>7</td>
						<td>Penggunaan Obat-obatan</td>
						<td><?php 
								$array_item=['Penggunaan bersamaan sedative, barbiturate, anti depresan, diuretik, narkotik'=>'3','Salah satu dari obat diatas'=>'2','Obat-obatan lainnya / tanpa obat'=>'1'];
							  echo radio_keyval_simple_skoring_1('selhumty_7',$HUMTY_7,$array_item,'');
									?></td>
						<td><span id="skor_humty_6"><?=get_skor($HUMTY_7)?></td>

			</tr>
			<tr>
					<td colspan="3">Total Skor<br>
					 <?=hidden_('txthumty_skor',$HUMTY_SKOR)?>
				Kesimpulan :  <span id="kesimpulan_humty" class="text-bold h5 text-info">
				<?php
				if ($HUMTY_SKOR!='' && $HUMTY_SKOR>=12) {
					echo 'Risiko Tinggi';	
				} else if ($HUMTY_SKOR>=7 && $HUMTY_SKOR<12) {
					echo 'Risiko Rendah';
				} else  if($HUMTY_SKOR!=''){
					echo '';
				}  
				?>
				</span> 
					<br>*) jika ditemukan risiko sedang atau tinggi, pasang gelang penanda risiko jatuh dan lakukan pencegahan risiko jatuh
					</td>
					<td><span id="skor_humty_total"><?=get_skor($HUMTY_SKOR)?></span></td>
				</tr>
</table>
<script>
 /* s: skoring morse fall */
 $('input[id^="selhumty_"]').on('change', function() { 
	var total  = 0;
	var humty =0 ;
	$('input[id^="selhumty_"]:checked').each(function() {
			var humty = getNum(parseInt($(this).attr('data-skor'))) || 0;
			total += humty;
			var id = $(this).attr('id').split('_');
			$('span#skor_humty_' + id[1]).text(humty);
	});

	$('#skor_humty_total').text(total);
	if (total>=7 && total<12) {
		var hasil_humty ='Risiko Rendah';
	 } else if (total>=12){
		var hasil_humty ='Risiko Tinggi';	 
	 } 

	 $('span#kesimpulan_humty').text(hasil_humty);	

	 $('input#txthumty_skor').val(total);	

});
 /* e: skoring morse fall */
</script>