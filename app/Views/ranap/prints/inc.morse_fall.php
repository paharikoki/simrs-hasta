<table border="1" cellpadding="2" cellspacing="0" class="font11" width="100%">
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
			     if ($MORSEFALL_1!='') {
					echo str_replace('#',' (',$MORSEFALL_1).')';
				 	}	
				?></td>
			<td><span id="skor_morse_1"><?=get_skor($MORSEFALL_1)?></td>
		</tr>
		<tr>
				<td>2</td>
				<td>Diagnosis Sekunder (>= 2 Diagnosis Medis)</td>
				<td><?php 
				 if ($MORSEFALL_2!='') {
						echo str_replace('#',' (',$MORSEFALL_2).')';
				 }	
									?></td>
				<td><span id="skor_morse_2"><?=get_skor($MORSEFALL_2)?></td>
		</tr>
		<tr>
					<td>3</td>
					<td>Alat Bantu</td>
					<td><?php 
					if ($MORSEFALL_3!='') {
								echo str_replace('#',' (',$MORSEFALL_3).')';
					}			
									?></td>
					<td><span id="skor_morse_3"><?=get_skor($MORSEFALL_3)?></td>
	</tr>
		<tr>
					<td>4</td>
					<td>Terpasang Infus</td>
					<td><?php 
					if ($MORSEFALL_4!='') {
								echo str_replace('#',' (',$MORSEFALL_4).')';
					}		
									?></td>
					<td><span id="skor_morse_4"><?=get_skor($MORSEFALL_4)?></td>
	</tr>
			<tr>
						<td>5</td>
						<td>Gaya Berjalan</td>
						<td><?php 
						if ($MORSEFALL_5!='') {
								echo str_replace('#',' (',$MORSEFALL_5).')';
						}		
									?></td>
						<td><span id="skor_morse_5"><?=get_skor($MORSEFALL_5)?></td>
			</tr>
			<tr>
						<td>6</td>
						<td>Status Mental</td>
						<td><?php 
						if ($MORSEFALL_6!='') {
							echo str_replace('#',' (',$MORSEFALL_6).')';
						}	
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