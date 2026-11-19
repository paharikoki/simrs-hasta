<table border="1" cellpadding="2" cellspacing="0" class="font11" width="100%">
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
						if ($HUMTY_1!='') :	
						echo str_replace('#',' (',$HUMTY_1).')';
						endif;
							 
									?></td>
			<td><span id="skor_humty_1"><?=get_skor($HUMTY_1)?></td>
		</tr>
		<tr>
				<td>2</td>
				<td>Jenis Kelamin</td>
				<td><?php 
					if ($HUMTY_2!='') :	
					echo str_replace('#',' (',$HUMTY_2).')';
				endif;		
									?></td>
				<td><span id="skor_humty_2"><?=get_skor($HUMTY_2)?></td>
		</tr>
		<tr>
					<td>3</td>
					<td>Diagnosis</td>
					<td><?php 
					if ($HUMTY_3!='') :			
						echo str_replace('#',' (',$HUMTY_3).')';
					endif;
									?></td>
					<td><span id="skor_humty_3"><?=get_skor($HUMTY_3)?></td>
	</tr>
		<tr>
					<td>4</td>
					<td>Gangguan Kognitif</td>
					<td><?php 
				if ($HUMTY_4!='') :		
					echo str_replace('#',' (',$HUMTY_4).')';
				endif;				 
									?></td>
					<td><span id="skor_humty_4"><?=get_skor($HUMTY_4)?></td>
	</tr>
			<tr>
						<td>5</td>
						<td>Faktor Lingkungan</td>
						<td><?php 
						if ($HUMTY_5!='') :
								echo str_replace('#',' (',$HUMTY_5).')';
						endif;		
									?></td>
						<td><span id="skor_humty_5"><?=get_skor($HUMTY_5)?></td>
			</tr>
			<tr>
						<td>6</td>
						<td>Respon terhadap pembedahan, sedasi dan anestesi</td>
						<td><?php 
								$array_item=['Dalam 24 jam'=>'3','Dalam 48 jam'=>'2','Lebih dari 48 jam/tidak ada respon'=>'1'];
								if ($HUMTY_6!='') :		
						echo str_replace('#',' (',$HUMTY_6).')';
								endif;
									?></td>
						<td><span id="skor_humty_6"><?=get_skor($HUMTY_6)?></td>

			</tr>
			<tr>
						<td>7</td>
						<td>Penggunaan Obat-obatan</td>
						<td><?php 
								$array_item=['Penggunaan bersamaan sedative, barbiturate, anti depresan, diuretik, narkotik'=>'3','Salah satu dari obat diatas'=>'2','Obat-obatan lainnya / tanpa obat'=>'1'];
								if ($HUMTY_7!='') :
								echo str_replace('#',' (',$HUMTY_7).')';
								endif;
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
