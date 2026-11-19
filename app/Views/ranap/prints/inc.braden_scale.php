<table border="1" cellpadding="2" cellspacing="0" class="font11" width="100%">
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
    if ($RESIKO_DEKUBITUS_1!='') {
		echo str_replace('#',' (',$RESIKO_DEKUBITUS_1).')';
    }
 	?></td>
    <td><span id="skor_dekubitus_1">
      <?=get_skor($RESIKO_DEKUBITUS_1)?></td>
  </tr>
  <tr>
    <td>2</td>
    <td>Kelembaban<br>
      Tingkat paparan kulit terkena cairan</td>
    <td><?php   if ($RESIKO_DEKUBITUS_2!='') { echo str_replace('#',' (',$RESIKO_DEKUBITUS_2).')'; }?></td>
    <td><span id="skor_dekubitus_2">
      <?=get_skor($RESIKO_DEKUBITUS_2)?></td>
  </tr>
  <tr>
    <td>3</td>
    <td>Aktifitas<br>
      Tingkat aktifitas fisik</td>
    <td><?php  if ($RESIKO_DEKUBITUS_3!='') { echo str_replace('#',' (',$RESIKO_DEKUBITUS_3).')'; }
		?></td>
    <td><span id="skor_dekubitus_3">
      <?=get_skor($RESIKO_DEKUBITUS_3)?></td>
  </tr>
  <tr>
    <td>4</td>
    <td>Mobilitas<br>
      Kemampuan untuk mengubah dan mengontrol posisi tubuh</td>
    <td><?php 
      if ($RESIKO_DEKUBITUS_4!='') {
				echo str_replace('#',' (',$RESIKO_DEKUBITUS_4).')';
      }  
									?></td>
    <td><span id="skor_dekubitus_4">
      <?=get_skor($RESIKO_DEKUBITUS_4)?></td>
  </tr>
  <tr>
    <td>5</td>
    <td>Nutrisi<br>
      Pola asupan makanan</td>
    <td><?php 
      if ($RESIKO_DEKUBITUS_5!='') {
						echo str_replace('#',' (',$RESIKO_DEKUBITUS_5).')';
      }      
									?></td>
    <td><span id="skor_dekubitus_5">
      <?=get_skor($RESIKO_DEKUBITUS_5)?></td>
  </tr>
  <tr>
    <td>6</td>
    <td>Gesekan dan pergeseran</td>
    <td><?php 
      if ($RESIKO_DEKUBITUS_6!='') {
						echo str_replace('#',' (',$RESIKO_DEKUBITUS_6).')';
      }      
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
