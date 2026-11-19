<table class="table table-bordered" width="100%">
  <tr>
    <td colspan="4"><strong>Risiko Dekubitus (Braden Scale)</strong></td>
  </tr>
  <tr>
    <td width="5%">No</td>
    <td width="20%">Faktor Risiko</td>
    <td width="65%">&nbsp;</td>
    <td width="10%">Skor</td>
  </tr>
  <tr>
    <td>1</td>
    <td>Persepsi Sensori<br>
      Kemampuan untuk merespon rasa tidak nyaman yang berhubungan dengan tekanan</td>
    <td><?php 
								$array_item=['Keterbatasan penuh/total'=>'1','Sangat terbatas'=>'2','Keterbatasan ringan'=>'3','Tidak ada gangguan'=>'4'];
							  echo radio_keyval_simple_skoring_1('seldekubitus_1',$RESIKO_DEKUBITUS_1,$array_item,'required');
									?></td>
    <td><span id="skor_dekubitus_1">
      <?=get_skor($RESIKO_DEKUBITUS_1)?></td>
  </tr>
  <tr>
    <td>2</td>
    <td>Kelembaban<br>
      Tingkat paparan kulit terkena cairan</td>
    <td><?php 
								$array_item=['Selalu lembab'=>'1','Sangat lembab'=>'2','Kadang-kadang lembab'=>'3','Jarang lembab'=>'4'];
							  echo radio_keyval_simple_skoring_1('seldekubitus_2',$RESIKO_DEKUBITUS_2,$array_item,'required');
									?></td>
    <td><span id="skor_dekubitus_2">
      <?=get_skor($RESIKO_DEKUBITUS_2)?></td>
  </tr>
  <tr>
    <td>3</td>
    <td>Aktifitas<br>
      Tingkat aktifitas fisik</td>
    <td><?php 
									$array_item=['Total di tempat tidur/tirah baring'=>'1','Dapat duduk dengan keterbatasan tinggi, tidak mampu berjalan'=>'2','Dapat berjalan sendiri pada siang hari,tapi hanya dalam jarak pendek/dekat, dengan atau tanpa bantuan'=>'3','Sering berjalan ke luar kamar sedikitnya 2x sehari dan di dalam kamar sedikitnya 1x tiap 2 jam selama terjaga'=>'4'];
							  echo radio_keyval_simple_skoring_1('seldekubitus_3',$RESIKO_DEKUBITUS_3,$array_item,'required');
									?></td>
    <td><span id="skor_dekubitus_3">
      <?=get_skor($RESIKO_DEKUBITUS_3)?></td>
  </tr>
  <tr>
    <td>4</td>
    <td>Mobilitas<br>
      Kemampuan untuk mengubah dan mengontrol posisi tubuh</td>
    <td><?php 
								$array_item=['Tidak mampu bergerak sama sekali/imobilisasi total'=>'1','Sangat terbatas'=>'2','Agak terbatas'=>'3','Tanpa keterbatasan'=>'4'];
							  echo radio_keyval_simple_skoring_1('seldekubitus_4',$RESIKO_DEKUBITUS_4,$array_item,'required');
									?></td>
    <td><span id="skor_dekubitus_4">
      <?=get_skor($RESIKO_DEKUBITUS_4)?></td>
  </tr>
  <tr>
    <td>5</td>
    <td>Nutrisi<br>
      Pola asupan makanan</td>
    <td><?php 
							$array_item=['Sangat buruk, jarang makan > 1/3 porsi makan yang diberikan '=>'1','Kurang mencukupi, makan hanya 1/2 porsi makanan yang di berikan'=>'2','Mencukupi, makan makanan > 1/2 porsi makanan yang di berikan'=>'3','Sangat baik'=>'4'];
							  echo radio_keyval_simple_skoring_1('seldekubitus_5',$RESIKO_DEKUBITUS_5,$array_item,'required');
									?></td>
    <td><span id="skor_dekubitus_5">
      <?=get_skor($RESIKO_DEKUBITUS_5)?></td>
  </tr>
  <tr>
    <td>6</td>
    <td>Gesekan dan pergeseran</td>
    <td><?php 
							$array_item=['Masalah'=>'1','Potensial bermasalah'=>'2','Tidak ada masalah'=>'3'];
							  echo radio_keyval_simple_skoring_1('seldekubitus_6',$RESIKO_DEKUBITUS_6,$array_item,'required');
									?></td>
    <td><span id="skor_dekubitus_6">
      <?=get_skor($RESIKO_DEKUBITUS_6)?></td>
  </tr>
	<tr>
					<td colspan="3">Total Skor<br>
						<?=hidden_('txtdekubitus_skor',$RESIKO_DEKUBITUS_SKOR)?>
							Kesimpulan :  <span id="kesimpulan_dekubitus" class="text-bold h5 text-info">
		
				<?php
				if ($RESIKO_DEKUBITUS_SKOR!=0 && $RESIKO_DEKUBITUS_SKOR<=10) {
					echo 'Risiko Sangat Tinggi';	
				} else if ($RESIKO_DEKUBITUS_SKOR>=11 && $RESIKO_DEKUBITUS_SKOR<=14) {
					 echo 'Risiko Tinggi';	
				} else if ($RESIKO_DEKUBITUS_SKOR>=15 && $RESIKO_DEKUBITUS_SKOR<=19)  {
					 echo 'Risiko Sedang';	
				} else if ($RESIKO_DEKUBITUS_SKOR>=20 && $RESIKO_DEKUBITUS_SKOR<=23)  {
					 echo 'Risiko Rendah';	
				} else if ($RESIKO_DEKUBITUS_SKOR!='') {
					echo '';
				}  
				?>
				</span>
			<br>*) jika ditemukan risiko sedang dampai tinggi, lakukan pencegahan risiko dekubitus
		</td>
		<td><span id="skor_dekubitus_total"><?=get_skor($RESIKO_DEKUBITUS_SKOR)?></span></td>
	</tr>
</table>
<script>
 /* s: skoring Dekubitus Braden Scale*/
  $('input[id^="seldekubitus_"]').on('change', function() { 
	var total  = 0;
	var dekubitus =0 ;
	$('input[id^="seldekubitus_"]:checked').each(function() {
			var dekubitus = getNum(parseInt($(this).attr('data-skor'))) || 0;
			total += dekubitus;
			var id = $(this).attr('id').split('_');
			$('span#skor_dekubitus_' + id[1]).text(dekubitus);
	});

	$('#skor_dekubitus_total').text(total);
	if (total<=10) {
		 var hasil_dekubitus='Risiko Sangat Tinggi';
	 } else if (total>=11 && total<=14){
			var hasil_dekubitus ='Risiko Tinggi';	 
	 } else if (total>=15 && total<=19){
			var hasil_dekubitus ='Risiko Sedang';	 
	 } else if (total>=20 && total<=23){
			var hasil_dekubitus = 'Risiko Rendah'; 	 
	 } 

	 $('#kesimpulan_dekubitus').text(hasil_dekubitus);	

	 $('input#txtdekubitus_skor').val(total);	

});
 /* e: skoring Dekubitus Braden Scale */
</script>