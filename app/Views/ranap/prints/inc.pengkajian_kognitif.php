<table border="1" cellpadding="2" cellspacing="0" class="font11" width="100%">
    <tr>
      <td colspan="4"><strong>Pengkajian Fungsi Kognitif (Short Portable Mental Status Questionnaire/SPMSQ)</strong>
		</tr>
		<tr>
			<td width="5%">No</td>
			<td width="70%">Pertanyaan</td>
			<td width="25%">Jawaban</td>
		</tr>
		<tr>
			<td>1</td>
			<td>Tanggal berapa hari ini?</td>
			<td><?php 
				$array_item=['Benar'=>'0','Salah'=>'1'];
				if ($KOGNITIF_1!=='') {
                echo str_replace('#',' (',$KOGNITIF_1).')';
				}
				
				?>
			</td>
		
		</tr>
		<tr>
				<td>2</td>
				<td>Hari apa sekarang?<br></td>
				<td><?php 
				if ($KOGNITIF_2!=='') {
				   echo str_replace('#',' (',$KOGNITIF_2).')';
				}   
					?>
				</td>
			
		</tr>
		<tr>
					<td>3</td>
					<td>Apa nama tempat ini?</td>
					<td><?php 
					if ($KOGNITIF_3!=='') {
					   echo str_replace('#',' (',$KOGNITIF_3).')';
					}   
									?></td>
					
	</tr>
		<tr>
					<td>4</td>
					<td>Dimana alamat anda?</td>
					<td><?php if ($KOGNITIF_4!=='') {
							   echo str_replace('#',' (',$KOGNITIF_4).')';
					}
									?></td>
				
	</tr>
			<tr>
						<td>5</td>
						<td>Berapa alamat anda?</td>
						<td><?php 
						if ($KOGNITIF_5!=='') {
							   echo str_replace('#',' (',$KOGNITIF_5).')';
						}	   
									?></td>
						
			</tr>
			<tr>
						<td>6</td>
						<td>Berapa anda lahir?</td>
						<td><?php 
						if ($KOGNITIF_6!=='') {
							   echo str_replace('#',' (',$KOGNITIF_6).')';
						}	   
									?></td>
					

			</tr>
			<tr>
						<td>7</td>
						<td>Siapa presiden Indonesia?</td>
						<td><?php 
						if ($KOGNITIF_7!=='') {
						   echo str_replace('#',' (',$KOGNITIF_7).')';
						}   
									?></td>
					

			</tr>
	<tr>
						<td>8</td>
						<td>Siapa presiden Indonesia sebelumnya?</td>
						<td><?php 
						if ($KOGNITIF_8!=='') {
							   echo str_replace('#',' (',$KOGNITIF_8).')';
						}	   
									?></td>
					

			</tr>
	<tr>
						<td>9</td>
						<td>Siapa nama ibu anda?</td>
						<td><?php 
						if ($KOGNITIF_9!=='') {
							   echo str_replace('#',' (',$KOGNITIF_9).')';
						}	   
									?></td>
					

			</tr>
	<tr>
						<td>10</td>
						<td>Kurangi 3 dari 20 dan tetap pengurangan 3 dari setiap angka baru, semua secara menurun?</td>
						<td><?php 
						if ($KOGNITIF_10!=='') {
							   echo str_replace('#',' (',$KOGNITIF_10).')';
						}	   
									?></td>
					

			</tr>
			<tr>
					<td colspan="2">Total Salah<br>
					 <?=hidden_('txtkognitif_skor',$KOGNITIF_SKOR)?>
				Kesimpulan :  <span id="kesimpulan_kognitif" class="text-bold h5 text-info">
				<?php
				if ($KOGNITIF_SKOR!='' && $KOGNITIF_SKOR<=3) {
					echo 'Fungsi Intelektual Utuh';	
				} else if ($KOGNITIF_SKOR>=4 && $KOGNITIF_SKOR<=5) {
					echo 'Fungsi Intelektual Kerusakan Ringan';
				} else if ($KOGNITIF_SKOR>=6 && $KOGNITIF_SKOR<=8) {
					echo 'Fungsi Intelektual Kerusakan Sedang';
				} else if ($KOGNITIF_SKOR>=9 && $KOGNITIF_SKOR<=10) {
					echo 'Fungsi Intelektual Kerusakan Berat';
				} else  if($KOGNITIF_SKOR!=''){
					echo '';
				}  
				?>
				</span> 
					
					</td>
					<td><span id="skor_kognitif_total"><?=get_skor($KOGNITIF_SKOR)?></span></td>
				</tr>
</table>