<!-- S: INDEX BARTHEL -->
<table border="1" cellpadding="2" cellspacing="0" class="font11" width="100%">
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
						if ($BARTHEL_1!=''){
						echo str_replace('#',' (',$BARTHEL_1).')';
						}	
						?></td>
						<td><span id="skor_barthel_1"><?=get_skor($BARTHEL_1)?></td>
			</tr>
			<tr>
						<td>2</td>
						<td>Mengontrol BAK</td>
						<td><?php 
						if ($BARTHEL_2!=''){
						echo str_replace('#',' (',$BARTHEL_2).')';
						}
							?></td>
						<td><span id="skor_barthel_2"><?=get_skor($BARTHEL_2)?></td>
			</tr>
			<tr>
						<td>3</td>
						<td>Membersihkan diri (lap muka,sisir rambut,sikat gigi)</td>
						<td><?php 
						if ($BARTHEL_3!=''){
						echo str_replace('#',' (',$BARTHEL_3).')';
						}
							?></td>
						<td><span id="skor_barthel_3"><?=get_skor($BARTHEL_3)?></td>
			</tr>
			 <tr>
						<td>4</td>
						<td>Penggunaan toilet, pergi ke dalam WC (melepas, memakai celana, menyeka, menyiram)</td>
						<td><?php 
						if ($BARTHEL_4!=''){
						echo str_replace('#',' (',$BARTHEL_4).')';
						}
							?></td>
						<td><span id="skor_barthel_4"><?=get_skor($BARTHEL_4)?></td>
			</tr>
			<tr>
						<td>5</td>
						<td>Makan</td>
						<td><?php 
						if ($BARTHEL_5!=''){
						echo str_replace('#',' (',$BARTHEL_5).')';
						}
							?></td>
						<td><span id="skor_barthel_5"><?=get_skor($BARTHEL_5)?></td>
			</tr>
			<tr>
						<td>6</td>
						<td>Berpindah tempat dari tidur ke duduk</td>
						<td><?php 
						if ($BARTHEL_6!=''){
						echo str_replace('#',' (',$BARTHEL_6).')';
						}
							?></td>
						<td><span id="skor_barthel_6"><?=get_skor($BARTHEL_6)?></td>
			</tr>
			<tr>
						<td>7</td>
						<td>Mobilisasi/berjalan</td>
						<td><?php 
						if ($BARTHEL_7!=''){
						echo str_replace('#',' (',$BARTHEL_7).')';
						}
							?></td>
						<td><span id="skor_barthel_7"><?=get_skor($BARTHEL_7)?></td>
			</tr>
			<tr>
						<td>8</td>
						<td>Memakai baju</td>
						<td><?php 
						if ($BARTHEL_8!=''){
						echo str_replace('#',' (',$BARTHEL_8).')';
						}
							?></td>
						<td><span id="skor_barthel_8"><?=get_skor($BARTHEL_8)?></td>
			</tr>
			<tr>
						<td>9</td>
						<td>Naik turun tangga</td>
						<td><?php 
						if ($BARTHEL_9!=''){
						echo str_replace('#',' (',$BARTHEL_9).')';
						}
							?></td>
						<td><span id="skor_barthel_9"><?=get_skor($BARTHEL_9)?></td>
			</tr>
			<tr>
						<td>10</td>
						<td>Mandi</td>
						<td><?php 
						if ($BARTHEL_10!=''){
						echo str_replace('#',' (',$BARTHEL_10).')';
						}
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
