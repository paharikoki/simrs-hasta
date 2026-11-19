<table border="1" cellpadding="2" cellspacing="0" class="font11" width="100%">
  <tr class="bg-teal">
    <td colspan="2"><strong>Nationan Early Warning System</strong></td>
  </tr>
	 <tr>
    <td width="50%"><table border="1" cellpadding="2" cellspacing="0" class="font11" width="100%">
 
  <tr>
   
    <td width="25%">Parameter</td>
    <td width="55%">&nbsp;</td>
    <td width="15%">Skor</td>
  </tr>
	  <tr>
    <td>Pernafasan</td>
    <td><?=$EWS_1?></td>
    <td><span id="skor_ews_1"> <?php
	   if ($EWS_1>=9 && $EWS_1<=11) {
		 $skor_=1; 
	  } 
	  else if ($EWS_1>=12 && $EWS_1<=20) {
		 $skor_=0; 
	  }
	  else if ($EWS_1>=21 && $EWS_1<=24) {
		 $skor_=2; 
	  }
	  else {
		$skor_ = 3;  
	  }
	  if ($EWS_1!='') {
	  echo $skor_;
	  } else { echo ''; }
	  ?></span></td>
  </tr>
	  <tr>
    <td>Saturasi Oksigen</td>
    <td> <?=$EWS_2?></td>
    <td><span id="skor_ews_2">  <?php
      if ($EWS_2>=92 && $EWS_2<=93) {
		 $skor_=2; 
	  } 
	  else if ($EWS_2>=94 && $EWS_2<=95) {
		 $skor_=1; 
	  } 
	  else  if ($EWS_2>=96) {
		 $skor_=0; 
	  } 
	  else {
		$skor_=3;   
	  }
	  if ($EWS_2!='') {
	  echo $skor_;
	  } else { echo ''; }
      ?>
      </span></td>
  </tr>
	 <tr>
    <td>Penggunaan Alat Bantu O<sub>2</sub></td>
    <td><?php
	  $array_item = array('Tidak'=>'0','Ya'=>'2');
		echo str_replace('#',' (',$EWS_3).')';
	  ?></td>
    <td><span id="skor_ews_3"><?=get_skor($EWS_3)?></span></td>
  </tr>
	 <tr>
    <td>Suhu</td>
    <td><?=$EWS_4?></td>
    <td><span id="skor_ews_4"><?php
	
      if ($EWS_4>35 && $EWS_4<=36) {
		 $skor_=1; 
	  } 
	  else if ($EWS_4>36 && $EWS_4<=38) {
		 $skor_=0; 
	  } 
	  else  if ($EWS_4>38 && $EWS_4<=39) {
		 $skor_=1; 
	  } 
	    else  if ($EWS_4>39) {
		 $skor_=2; 
	  } 
	  else if ($EWS_4>=34 && $EWS_4<=35) {
		$skor_=3;   
	  } else if ($EWS_4=='') {
			$skor_='';
		}
	  echo $skor_;
	  ?></span></td>
  </tr>
	 <tr>
    <td>Tekanan Darah Sistolik</td>
    <td><?=$EWS_5?></td>
    <td><span id="skor_ews_5">  <?php
       if ($EWS_5>=91 && $EWS_5<=100) {
		 $skor_=2; 
	  } 
	  else if ($EWS_5>=101 && $EWS_5<=110) {
		 $skor_=1; 
	  } else if ($EWS_5>=111 && $EWS_5<=219) {
		 $skor_=0; 
	  }  else {
		   $skor_=3; 
	  }
	  if ($EWS_5!='') {
	  echo $skor_;
	  } else { echo ''; }
	  ?></span></td>
  </tr>
	 <tr>
    <td>Denyut Jantung</td>
    <td><?=$EWS_6?></td>
    <td><span id="skor_ews_6"> 
			<?php if ($EWS_6>=41 && $EWS_6<=50) {
		 $skor_=1; 
	  } 
	  else if ($EWS_6>=51 && $EWS_6<=90) {
		 $skor_=0; 
	  } else if ($EWS_6>=91 && $EWS_6<=110) {
		 $skor_=1; 
	  }  
	  else if ($EWS_6>=111 &&$EWS_6<=130) {
		 $skor_=2; 
	  } 
	  else {
		   $skor_=3; 
	  }
	   if ($EWS_6!='') {
	  echo $skor_;
	  } else { echo ''; }
	  ?></span></td>
  </tr>
	 <tr>
    <td>Tingkat Kesadaran</td>
    <td>
			<?php

		echo str_replace('#',' (',$EWS_7).')';
	  ?>
		</td>
    <td><span id="skor_ews_7"><?=get_skor($EWS_7)?></span></td>
  </tr>
	<tr>
		<td colspan="2">Total Skor <?=hidden_('txtews_skor',$EWS_SKOR)?>
		  </td>
		<td><span id="skor_ews_total"><?=get_skor($EWS_SKOR)?></span></td>
	</tr>
</table>	</td>
		<td width="50%" valign="top">Keterangan : <br>
<table border="1" cellpadding="2" cellspacing="0" class="font11" width="100%">
	<tr>
		<td width="20%" bgcolor="#77db7c">Skor 0-1</td>
		<td>Pasien kondisi stabil. monitoring tiap shift</td>
	</tr>
	<tr>
		<td width="20%" bgcolor="#f6ff00">Skor 2-4</td>
		<td>Katim/PJ shift melakukan pengkajian ulang, laporkan kepada dokter jaga jika kondisi masih tetap atau peningkatan skor, observasi setiap 2 jam</td>
	</tr>
	<tr>
		<td width="20%" bgcolor="#ff9103">Skor 5-6</td>
		<td>Katim/PJ shift melakukan pengkajian ulang, kemudian dilaporkan ke DPJP untuk mendapatkan instruksi tatalaksana,pertimbangkan pasien pindah ke ruang intensif, observasi setiap 1 jam</td>
	</tr>
	<tr>
		<td width="20%" bgcolor="#F00A0E">Skor >= 7</td>
		<td>Dokter jaga wajib datang, katim/PJ shift dan dokter jaga melakukan pengkajian ulang kemudian dilaporkan ke DPJP untuk mendapatkan instruksi tatalaksana, pindahkan pasien ke ruang intensif, observasi tiap 15 menit</td>
	</tr>
</table></td>
   </tr>
</table>	