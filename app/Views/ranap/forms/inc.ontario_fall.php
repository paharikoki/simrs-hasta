<table class="table table-bordered" width="100%">
    <tr>
      <td colspan="5"><strong>Asesmen Jatuh (Ontario Fall Scale)</strong>
		</tr>
		<tr>
			<td width="5%">No</td>
			<td width="20%">Parameter</td>
			<td width="45%">Skrining</td>
			<td width="20%">Jawaban</td>
			<td width="10%">Skor</td>
		</tr>
		<tr>
			<td rowspan="2">1</td>
			<td rowspan="2">Riwayat Jatuh</td>
			<td>Apakah pasien kerumah sakit karena jatuh?</td>
			<td><?php 
								$array_item=['Ya'=>'6','Tidak'=>'0'];
							  echo radio_keyval_simple_skoring_1('seljatuh_ontario_1',$ONTARIOFALL_1,$array_item,'required');
									?></td>
			
			<td rowspan="2"><span id="skorjatuh_ontario_total"><?=get_skor(@$ONTARIOFALL_JATUH_SKOR)?></span>
			<?=hidden_('txtontario_skor_jatuh',@$$ONTARIOFALL_JATUH_SKOR)?>
		</td>
		</tr>
		<tr>
				<td>Jika tidak, apakah pasien mengalami jatuh dalam 2 bulan terakhir?</td>
		  <td><?php 
					$array_item=['Ya'=>'6','Tidak'=>'0'];
					echo radio_keyval_simple_skoring_1('seljatuh_ontario_2',$ONTARIOFALL_2,$array_item,'required');
				?></td>
			
		
		</tr>
		<tr>
					<td rowspan="3">2</td>
					<td rowspan="3">Status Mental</td>
			<td>Apakah pasien delirium? ( tidak dapat membuat keputusan, pola pikir tidak terorganisisr, gangguan daya ingat)</td>
					<td><?php 
							$array_item=['Ya'=>'14','Tidak'=>'0'];
							  echo radio_keyval_simple_skoring_1('selmental_ontario_3',$ONTARIOFALL_3,$array_item,'required');
									?></td>
					<td rowspan="3"><span id="skormental_ontario_total"><?=get_skor($ONTARIOFALL_MENTAL_SKOR)?></span>
					<?=hidden_('txtontario_skor_mental',$ONTARIOFALL_MENTAL_SKOR)?></td>
	</tr>
		<tr>
			<td>Apakah pasien disorientasi? (salah menyebutkan waktu, tempat, atau orang )</td>
					<td><?php 
							$array_item=['Ya'=>'14','Tidak'=>'0'];
							  echo radio_keyval_simple_skoring_1('selmental_ontario_4',$ONTARIOFALL_4,$array_item,'required');
									?></td>
				
	</tr>
			<tr>
				<td>Apakah pasien mengalami agitasi? ( ketakutan, gelisah, dan cemas )</td>
						<td><?php 
							$array_item=['Ya'=>'14','Tidak'=>'0'];
							  echo radio_keyval_simple_skoring_1('selmental_ontario_5',$ONTARIOFALL_5,$array_item,'required');
									?></td>
						
			</tr>
			<tr>
						<td rowspan="3">3</td>
						<td rowspan="3">Penglihatan</td>
				<td>Apakah pasien memakai kacamata?</td>
						<td><?php 
								$array_item=['Ya'=>'1','Tidak'=>'0'];
							  echo radio_keyval_simple_skoring_1('selontario_6',$ONTARIOFALL_6,$array_item,'required');
									?></td>
						<td><span id="skor_ontario_6"><?=get_skor($ONTARIOFALL_6)?></span></td>
	</tr>
	<tr>
				<td>Apakah pasien mengeluh adanya penglihatan buram?</td>
						<td><?php 
							$array_item=['Ya'=>'1','Tidak'=>'0'];
							  echo radio_keyval_simple_skoring_1('selontario_7',$ONTARIOFALL_7,$array_item,'required');
									?></td>
						<td><span id="skor_ontario_7"><?=get_skor($ONTARIOFALL_7)?></span></td>
	</tr>
	<tr>
				<td>Apakah pasien mempunyai glukoma/katarak/degenerasi makula?</td>
						<td><?php 
								$array_item=['Ya'=>'1','Tidak'=>'0'];
							  echo radio_keyval_simple_skoring_1('selontario_8',$ONTARIOFALL_8,$array_item,'required');
									?></td>
						<td><span id="skor_ontario_8"><?=get_skor($ONTARIOFALL_8)?></span></td>
	</tr>
	<tr>
						<td>4</td>
						<td>Kebiasaan berkemih</td>
				<td>Apakah terdapat perubahan perilaku berkemih? (frekuensi, urgensi, inkontinensia, nokturia)</td>
						<td><?php 
								$array_item=['Ya'=>'2','Tidak'=>'0'];
							  echo radio_keyval_simple_skoring_1('selontario_9',$ONTARIOFALL_9,$array_item,'required');
									?></td>
						<td><span id="skor_ontario_9"><?=get_skor($ONTARIOFALL_9)?></span></td>
	</tr><tr>
						<td>5</td>
						<td>Transfer (dari tempat tidur ke kursi dan kembali lagi ke tempat tidur)</td>
				<td><?php 
								$array_item=['Mandiri (boleh memakai alat bantu jalan)'=>'0','Memerlukan sedikit bantuan (1 orang) / dalam pengawasan'=>'1',
								'Memerlukan bantuan yang nyata (2 orang)'=>'2','Tidak dapat duduk seimbang, perlu bantuan total'=>'3'];
							  echo radio_keyval_simple_skoring_1('selmob_ontario_10',$ONTARIOFALL_10,$array_item,'required');
									?>
			    </td>
						<td><span id="skormob_ontario_10"><?=get_skor(@$ONTARIOFALL_10)?></span></td>
						<td rowspan="2"><span id="skormob_ontario_total"><?=get_skor(@$ONTARIOFALL_MOB_SKOR)?></span>
						<?=hidden_('txtontario_skor_mob',$ONTARIOFALL_MOB_SKOR)?></td>
	</tr><tr>
		    <td>6</td>
		    <td>Mobilitas</td>
      <td>
      <?php 
					$array_item=['Mandiri (boleh memakai alat bantu jalan)'=>'0','Berjalan dengan bantuan 1 orang (verbal/fisik)'=>'1','Menggunakan kursi roda'=>'2','Imobilisasi'=>'3'];
					echo radio_keyval_simple_skoring_1('selmob_ontario_11',@$ONTARIOFALL_11,$array_item,'required');
				?></td>
		    <td> <span id="skormob_ontario_11"><?=get_skor(@$ONTARIOFALL_11)?> </span>
		 <br><br>Jumlah nilai transfer dan mobilitas;<br>
		jika nilai total 0-3 maka skor =0; jika nilai total 4-6 maka skor=7</td>
		    </tr>
		<tr>
		<td colspan="4">Total Skor<br>
		
		  <?=hidden_('txtontario_skor',@$ONTARIOFALL_SKOR)?>
		  Kesimpulan :  <span id="kesimpulan_ontariofall" class="text-bold h5 text-info">
		  <?php
				if ($ONTARIOFALL_SKOR!='' && $ONTARIOFALL_SKOR<=5) {
					echo 'Risiko Rendah';	
				} else if ($ONTARIOFALL_SKOR>=6 && $ONTARIOFALL_SKOR<=16) {
					 echo 'Risiko Sedang';	
				} else if ($ONTARIOFALL_SKOR>=17 && $ONTARIOFALL_SKOR<=30) {
					 echo 'Risiko Tinggi';	
				} else  if($ONTARIOFALL_SKOR!=''){
					echo '';
				}  
				?>
		  </span> 
		  <br>*) jika ditemukan risiko sedang atau tinggi, pasang gelang penanda risiko jatuh dan lakukan pencegahan risiko jatuh
		</td>
		<td><span id="skor_ontario_total"><?=get_skor($ONTARIOFALL_SKOR)?></span></td>
	  </tr>
</table>
<script>
 /* s: skoring ontario fall */

 $('input[id^="selontario_"],input[id^="seljatuh_ontario_"],input[id^="selmental_ontario_"],input[id^="selmob_ontario_"]').on('change', function() { 
	var total  = total_all = 0;
	var ontariofall =0 ;
	var total_mob  = total_mob1 = skor_mob_kriteria = 0;
	var mob_ontariofall =0 ;
	$('input[id^="selontario_"]:checked').each(function() {
			var ontariofall = getNum(parseInt($(this).attr('data-skor'))) || 0;
			total += ontariofall;
			var id = $(this).attr('id').split('_');
			$('span#skor_ontario_' + id[1]).text(ontariofall);
	});

	var jatuh1 = $('input[id="seljatuh_ontario_1"]:checked').attr('data-skor');
	var jatuh2 = $('input[id="seljatuh_ontario_2"]:checked').attr('data-skor');
	var total_ontario_1_2 = getNum(parseInt(jatuh1)) + getNum(parseInt(jatuh2));
	if (total_ontario_1_2>=6) {
		var skor_ontariofall_1_2 = 6;
	} else {
		var skor_ontariofall_1_2 = 0;
	}
	$('#skorjatuh_ontario_total').text(skor_ontariofall_1_2);
	$('input#txtontario_skor_jatuh').val(skor_ontariofall_1_2);

	var mental1 = $('input[id="selmental_ontario_3"]:checked').attr('data-skor');
	var mental2 = $('input[id="selmental_ontario_4"]:checked').attr('data-skor');
	var mental3 = $('input[id="selmental_ontario_5"]:checked').attr('data-skor');
	var total_ontario_3_5 = getNum(parseInt(mental1)) + getNum(parseInt(mental2)) + getNum(parseInt(mental3));
	if (total_ontario_3_5>=14) {
		var skor_ontariofall_3_5 = 14;
	} else {
		var skor_ontariofall_3_5 = 0;
	}
	$('#skormental_ontario_total').text(skor_ontariofall_3_5);
	$('input#txtontario_skor_mental').val(skor_ontariofall_3_5);


 	var mob1 = $('input[id="selmob_ontario_10"]:checked').attr('data-skor');
	 $('span#skormob_ontario_10').text(mob1);
	var mob2 = $('input[id="selmob_ontario_11"]:checked').attr('data-skor');
	$('span#skormob_ontario_11').text(mob2);
	var total_mob = getNum(parseInt(mob1)) + getNum(parseInt(mob2));
	console.log(total_mob);

	if (total_mob<=3) {
		var skor_mob_kriteria = 0;
	} else {
		var skor_mob_kriteria = 7;
	}	

	$('#skormob_ontario_total').text(skor_mob_kriteria);
	$('input#txtontario_skor_mob').val(skor_mob_kriteria);
	total_all = getNum(parseInt(total)) + getNum(parseInt(skor_ontariofall_1_2)) + getNum(parseInt(skor_ontariofall_3_5)) + getNum(parseInt(skor_mob_kriteria));

	$('#skor_ontario_total').text(total_all);
	
	if (total_all<=5) {
		 var hasil_ontario ='Risiko Rendah';
	 } else if (total_all>=6 && total_all<=16){
			var hasil_ontario ='Risiko Sedang';	 
	 } else if (total_all>=17 && total_all<=30){
			var hasil_ontario = 'Risiko Tinggi'; 	 
	 } 

	 $('#kesimpulan_ontariofall').text(hasil_ontario);	
	 $('input#txtontario_skor').val(total_all);	

});
 /* e: skoring morse fall */
</script>