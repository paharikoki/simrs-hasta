<table border="1" cellpadding="2" cellspacing="0" class="font11" width="100%">
    <tr>
      <td colspan="4"><strong>Pengkajian Depresi (Geriatric Depression Scale)</strong>
	</tr>
	<tr>
	<td width="5%">No</td>
	<td width="55%">Pertanyaan</td>
	<td width="30%">Jawaban</td>
	<td width="10%">Skor</td>
	</tr>
	<tr>
	<td>1</td>
	<td>Apakah anda sebenernya puas dengan kehidupan anda?</td>
	<td><?php 
					$array_item=['Ya'=>'0','Tidak'=>'1'];
					if ($DEPRESI_1!=='') {
                    echo str_replace('#',' (',$DEPRESI_1).')';
					}
						?></td>
	<td><span id="skor_depresi_1"><?=get_skor($DEPRESI_1)?></td>
	</tr>
	<tr>
	<td>2</td>
	<td>Apakah anda telah meninggalkan banyak kegiatan dan minat/kesenangan anda ?</td>
	<td><?php 
					$array_item=['Ya'=>'1','Tidak'=>'0'];
					if ($DEPRESI_2!=='') {
                    echo str_replace('#',' (',$DEPRESI_2).')';
					}
						?></td>
	<td><span id="skor_depresi_2"><?=get_skor($DEPRESI_2)?></td>
	</tr>
	<tr>
		<td>3</td>
		<td>Apakah anda merasa kehidupan anda kosong?</td>
		<td><?php 
					$array_item=['Ya'=>'1','Tidak'=>'0'];
					if ($DEPRESI_3!=='') {
                    echo str_replace('#',' (',$DEPRESI_3).')';
					}
						?></td>
		<td><span id="skor_depresi_3"><?=get_skor($DEPRESI_3)?></td>
	</tr>
	<tr>
		<td>4</td>
		<td>Apakah anda sering merasa bosan?</td>
		<td><?php 
					$array_item=['Ya'=>'1','Tidak'=>'0'];
					if ($DEPRESI_4!=='') {
                    echo str_replace('#',' (',$DEPRESI_4).')';
					}
						?></td>
		<td><span id="skor_depresi_4"><?=get_skor($DEPRESI_4)?></td>
	</tr>
	<tr>
			<td>5</td>
			<td>Apakah anda mempunyai semangat yang baik setiap saat?</td>
			<td><?php 
					$array_item=['Ya'=>'0','Tidak'=>'1'];
					if ($DEPRESI_5!=='') {
                    echo str_replace('#',' (',$DEPRESI_5).')';
					}
						?></td>
			<td><span id="skor_depresi_5"><?=get_skor($DEPRESI_5)?></td>
	</tr>
	<tr>
			<td>6</td>
			<td>Apakah anda merasa sesuatu yang buruk akan terjadi pada anda?</td>
			<td><?php 
					$array_item=['Ya'=>'0','Tidak'=>'1'];
					if ($DEPRESI_6!=='') {
                    echo str_replace('#',' (',$DEPRESI_6).')';
					}
						?></td>
			<td><span id="skor_depresi_6"><?=get_skor($DEPRESI_6)?></td>
	</tr>
	<tr>
			<td>7</td>
			<td>Apakah anda merasa bahagia untuk sebagian besar hidup anda?</td>
			<td><?php 
					$array_item=['Ya'=>'1','Tidak'=>'0'];
					if ($DEPRESI_7!=='') {
                    echo str_replace('#',' (',$DEPRESI_7).')';
					}
						?></td>
			<td><span id="skor_depresi_7"><?=get_skor($DEPRESI_7)?></td>
	</tr>
	<tr>
			<td>8</td>
			<td>Apakah anda sering merasa tidak berdaya?</td>
			<td><?php 
					$array_item=['Ya'=>'1','Tidak'=>'0'];
					if ($DEPRESI_8!=='') {
                    echo str_replace('#',' (',$DEPRESI_8).')';
					}
						?></td>
			<td><span id="skor_depresi_8"><?=get_skor($DEPRESI_8)?></td>
	</tr>
	<tr>
			<td>9</td>
			<td>Apakah anda lebih sering di rumah daripada pergi keluar dan mengerjakan sesuatu hal yang baru?</td>
			<td><?php 
					$array_item=['Ya'=>'1','Tidak'=>'0'];
					if ($DEPRESI_9!=='') {
                    echo str_replace('#',' (',$DEPRESI_9).')';
					}
						?></td>
			<td><span id="skor_depresi_9"><?=get_skor($DEPRESI_9)?></td>
	</tr>
	<tr>
			<td>10</td>
			<td>Apakah anda merasa mempunyai banyak masalah dengan daya ingat anda dibandingkan kebanyakan orang?</td>
			<td><?php 
					$array_item=['Ya'=>'1','Tidak'=>'0'];
					if ($DEPRESI_10!=='') {
                    echo str_replace('#',' (',$DEPRESI_10).')';
					}
						?></td>
			<td><span id="skor_depresi_10"><?=get_skor($DEPRESI_10)?></td>
	</tr>
	<tr>
			<td>11</td>
			<td>Apakah anda pikir bahwa kehidupan anda sekarang menyenangkan?</td>
			<td><?php 
					$array_item=['Ya'=>'0','Tidak'=>'1'];
					if ($DEPRESI_11!=='') {
                    echo str_replace('#',' (',$DEPRESI_11).')';
					}
						?></td>
			<td><span id="skor_depresi_11"><?=get_skor($DEPRESI_11)?></td>
	</tr>
	<tr>
			<td>12</td>
			<td>Apakah anda merasa tidak berharga seperti perasaan anda saat ini?</td>
			<td><?php 
					$array_item=['Ya'=>'1','Tidak'=>'0'];
					if ($DEPRESI_12!=='') {
                    echo str_replace('#',' (',$DEPRESI_12).')';
					}
						?></td>
			<td><span id="skor_depresi_12"><?=get_skor($DEPRESI_12)?></td>
	</tr>
	<tr>
			<td>13</td>
			<td>Apakah anda merasa penuh semangat?</td>
			<td><?php 
					$array_item=['Ya'=>'0','Tidak'=>'1'];
					if ($DEPRESI_13!=='') {
                    echo str_replace('#',' (',$DEPRESI_13).')';
					}
						?></td>
			<td><span id="skor_depresi_13"><?=get_skor($DEPRESI_13)?></td>
	</tr>
	<tr>
			<td>14</td>
			<td>Apakah anda merasa bahwa keadaan anda tidak ada harapan?</td>
			<td><?php 
					$array_item=['Ya'=>'1','Tidak'=>'0'];
					if ($DEPRESI_14!=='') {
                    echo str_replace('#',' (',$DEPRESI_14).')';
					}
						?></td>
			<td><span id="skor_depresi_14"><?=get_skor($DEPRESI_14)?></td>
	</tr>
	<tr>
			<td>15</td>
			<td>Apakah anda pikir bahwa orang lain, lebih baik keadaannya daripada anda?</td>
			<td><?php 
					$array_item=['Ya'=>'1','Tidak'=>'0'];
					if ($DEPRESI_15!=='') {
                    echo str_replace('#',' (',$DEPRESI_15).')';
					}
						?></td>
			<td><span id="skor_depresi_15"><?=get_skor($DEPRESI_15)?></td>
	</tr>
	<tr>
		<td colspan="3">Total Skor<br>
			<?=hidden_('txtdepresi_skor',$DEPRESI_SKOR)?>
	Kesimpulan :  <span id="kesimpulan_depresi" class="text-bold h5 text-info">
	<?php
	if ($DEPRESI_SKOR>=5 && $DEPRESI_SKOR<=9) {
		echo 'Kemungkinan Depresi';	
	} else if ($DEPRESI_SKOR>=10) {
			echo 'Depresi';	
	} else  if($DEPRESI_SKOR!=''){
		echo '';
	}  
	?>
	</span> 
		<br></td>
		<td><span id="skor_depresi_total"><?=get_skor($DEPRESI_SKOR)?></span></td>
	</tr>
</table>