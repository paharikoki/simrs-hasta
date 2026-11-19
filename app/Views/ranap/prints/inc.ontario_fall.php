<table border="1" cellpadding="2" cellspacing="0" class="font11" width="100%">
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
				if ($ONTARIOFALL_1!=='') {
				echo str_replace('#',' (',$ONTARIOFALL_1).')';
				}	
					?></td>
			
			<td rowspan="2"><span id="skor_ontario_1"><?=get_skor($ONTARIOFALL_JATUH_SKOR)?></span></td>
		</tr>
		<tr>
				<td>Jika tidak, apakah pasien mengalami jatuh dalam 2 bulan terakhir?</td>
		  <td><?php 
								$array_item=['Ya'=>'6','Tidak'=>'0'];
								if ($ONTARIOFALL_2!=='') {
								echo str_replace('#',' (',$ONTARIOFALL_2).')';
								}
									?></td>
			
		 
		</tr>
		<tr>
					<td rowspan="3">2</td>
					<td rowspan="3">Status Mental</td>
			<td>Apakah pasien delirium? ( tidak dapat membuat keputusan, pola pikir tidak terorganisisr, gangguan daya ingat)</td>
					<td><?php 
							$array_item=['Ya'=>'14','Tidak'=>'0'];
							if ($ONTARIOFALL_3!=='') {
							echo str_replace('#',' (',$ONTARIOFALL_3).')';
							}
									?></td>
					<td rowspan="3"><span id="skor_ontario_3"><?=get_skor($ONTARIOFALL_MENTAL_SKOR)?></span></td>
	</tr>
		<tr>
			<td>Apakah pasien disorientasi? (salah menyebutkan waktu, tempat, atau orang )</td>
					<td><?php 
							$array_item=['Ya'=>'14','Tidak'=>'0'];
							if ($ONTARIOFALL_4!=='') {
							echo str_replace('#',' (',$ONTARIOFALL_4).')';
							}
									?></td>
					
	</tr>
			<tr>
				<td>Apakah pasien mengalami agitasi? ( ketakutan, gelisah, dan cemas )</td>
						<td><?php 
							$array_item=['Ya'=>'14','Tidak'=>'0'];
							if ($ONTARIOFALL_5!=='') {
							echo str_replace('#',' (',$ONTARIOFALL_5).')';
							}
									?></td>
						
			</tr>
			<tr>
						<td rowspan="3">3</td>
						<td rowspan="3">Penglihatan</td>
				<td>Apakah pasien memakai kacamata?</td>
						<td><?php 
								$array_item=['Ya'=>'1','Tidak'=>'0'];
								if ($ONTARIOFALL_6!=='') {
								echo str_replace('#',' (',$ONTARIOFALL_6).')';
								}
									?></td>
						<td><span id="skor_ontario_6"><?=get_skor($ONTARIOFALL_6)?></span></td>
	</tr>
	<tr>
				<td>Apakah pasien mengeluh adanya penglihatan buram?</td>
						<td><?php 
							$array_item=['Ya'=>'1','Tidak'=>'0'];
							if ($ONTARIOFALL_7!=='') {
							echo str_replace('#',' (',$ONTARIOFALL_7).')';
							}
									?></td>
						<td><span id="skor_ontario_7"><?=get_skor($ONTARIOFALL_7)?></span></td>
	</tr>
	<tr>
				<td>Apakah pasien mempunyai glukoma/katarak/degenerasi makula?</td>
						<td><?php 
								$array_item=['Ya'=>'1','Tidak'=>'0'];
								if ($ONTARIOFALL_8!=='') {
								echo str_replace('#',' (',$ONTARIOFALL_8).')';
								}
									?></td>
						<td><span id="skor_ontario_8"><?=get_skor($ONTARIOFALL_8)?></span></td>
	</tr>
	<tr>
						<td>4</td>
						<td>Kebiasaan berkemih</td>
				<td>Apakah terdapat perubahan perilaku berkemih? (frekuensi, urgensi, inkontinensia, nokturia)</td>
						<td><?php 
								$array_item=['Ya'=>'2','Tidak'=>'0'];
								if ($ONTARIOFALL_9!=='') {
								echo str_replace('#',' (',$ONTARIOFALL_9).')';
								}
									?></td>
						<td><span id="skor_ontario_9"><?=get_skor($ONTARIOFALL_9)?></span></td>
	</tr><tr>
						<td>5</td>
						<td>Transfer (dari tempat tidur ke kursi dan kembali lagi ke tempat tidur)</td>
				<td><?php 
								$array_item=['Mandiri (boleh memakai alat bantu jalan)'=>'0','Memerlukan sedikit bantuan (1 orang) / dalam pengawasan'=>'1',
								'Memerlukan bantuan yang nyata (2 orang)'=>'2','Tidak dapat duduk seimbang, perlu bantuan total'=>'3'];
								if ($ONTARIOFALL_10!=='') {
								echo str_replace('#',' (',$ONTARIOFALL_10).')';
								}
									?>
			    </td>
						<td><span id="skormob_ontario_10"><?=get_skor($ONTARIOFALL_10)?></span></td>
						<td rowspan="2"><span id="skormob_ontario_total"><?=get_skor($ONTARIOFALL_MOB_SKOR)?></span></td>
	</tr><tr>
		    <td>6</td>
		    <td>Mobilitas</td>
      <td>
      <?php 
					$array_item=['Mandiri (boleh memakai alat bantu jalan)'=>'0','Berjalan dengan bantuan 1 orang (verbal/fisik)'=>'1','Menggunakan kursi roda'=>'2','Imobilisasi'=>'3'];
					if ($ONTARIOFALL_11!=='') {
					echo str_replace('#',' (',$ONTARIOFALL_11).')';
					}
				?></td>
		    <td> <span id="skormob_ontario_11"><?=get_skor($ONTARIOFALL_11)?> </span>
		 <br><br>Jumlah nilai transfer dan mobilitas;<br>
		jika nilai total 0-3 maka skor =0; jika nilai total 4-6 maka skor=7</td>
		    </tr>
		<tr>
		<td colspan="4">Total Skor<br>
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