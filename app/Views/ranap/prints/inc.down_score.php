<!-- S: DOWN SCORE -->
<table border="1" cellpadding="2" cellspacing="0" class="font11" width="100%">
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
							
							echo str_replace('#',' (',$DOWNSCORE_1).')';
							?></td>
						<td><span id="skor_down_1"><?=get_skor($DOWNSCORE_1)?></td>
			</tr>
			<tr>
						<td>2</td>
						<td>Retraksi</td>
						<td><?php 
					
							echo str_replace('#',' (',$DOWNSCORE_2).')';
						
							?></td>
						<td><span id="skor_down_2"><?=get_skor($DOWNSCORE_2)?></td>
			</tr>
			<tr>
						<td>3</td>
						<td>Sianosis</td>
						<td><?php 
					
					echo str_replace('#',' (',$DOWNSCORE_3).')';
						
							?></td>
						<td><span id="skor_down_3"><?=get_skor($DOWNSCORE_3)?></td>
			</tr>
			 <tr>
						<td>4</td>
						<td>Air Entry</td>
						<td><?php 
					
								echo str_replace('#',' (',$DOWNSCORE_4).')';
						
					
							?></td>
						<td><span id="skor_down_4"><?=get_skor($DOWNSCORE_4)?></td>
			</tr>
			<tr>
						<td>5</td>
						<td>Merintih</td>
						<td><?php 
							echo str_replace('#',' (',$DOWNSCORE_5).')';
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

<!-- E: DOWN SCORE -->