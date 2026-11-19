<table border="1" cellpadding="2" cellspacing="0" class="font11" width="100%">
  <tr class="bg-teal">
    <td colspan="2"><strong>Pedriatic Early Warning System</strong></td>
  </tr>
	 <tr valign="top">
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
	  if ($EWS_1>=11 && $EWS_1<=15) {
		$skor_=1; 
	 } 
	 else if ($EWS_1>=16 && $EWS_1<=29) {
		$skor_=0; 
	 }
	 else if ($EWS_1>=30 && $EWS_1<=39) {
		$skor_=1; 
	 }  else if ($EWS_1>=40 && $EWS_1<=49) {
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
   <td><?=$EWS_2?></td>
   <td><span id="skor_ews_2">  <?php
	 if ($EWS_2>=86 && $EWS_2<=89) {
		$skor_=2; 
	 } 
	 else if ($EWS_2>=90 && $EWS_2<=93) {
		$skor_=1; 
	 } 
	 else  if ($EWS_2>=94) {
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
	 $array_item = array('Tidak'=>'0','<=2 L'=>'1','>2 L'=>'2');
	 if ($EWS_3!='') :
	 echo str_replace('#',' (',$EWS_3).')';
	 endif;
	  
	   
	 ?></td>
   <td><span id="skor_ews_3"><?=get_skor($EWS_3)?></span></td>
 </tr>
 <tr>
   <td>Suhu</td>
   <td><?=$EWS_4?> </td>
   <td><span id="skor_ews_4"><?php
   
	 if ($EWS_4>=36 && $EWS_4<=38) {
		$skor_=0; 
	 } 
	 else {
	   $skor_=3;   
	 } 
	 
	 if ($EWS_4!='') {
		   echo $skor_;
   } else { echo ''; }
   
	 ?></span></td>
 </tr>
 <tr>
   <td>Tekanan Sistolik</td>
   <td><?=$EWS_5?></td>
   <td><span id="skor_ews_5">  <?php
	  if ($EWS_5>=80 && $EWS_5<=89) {
		$skor_=1; 
	 } 
	 else if ($EWS_5>=90 && $EWS_5<=119) {
		$skor_=0; 
	 } else if ($EWS_5>=120 && $EWS_5<=129) {
		$skor_=1; 
	 }  else if ($EWS_5>=130 && $EWS_5<=139) {
	   $skor_=2; 
	}   else {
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
		   <?php if ($EWS_6>=50 && $EWS_6<=69) {
		$skor_=1; 
	 } 
	 else if ($EWS_6>=70 && $EWS_6<=110) {
		$skor_=0; 
	 } else if ($EWS_6>=110 && $EWS_6<=129) {
		$skor_=1; 
	 }  
	 else if ($EWS_6>=130 &&$EWS_6<=139) {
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
	$array_item = array('Alert/sadar penuh'=>0,'V (respon terhadap verbal)'=>1, 'P/U (respon terhadap pain (nyeri), unrespon (tidak respon))'=>3);
	if ($EWS_3!='') :
	   echo str_replace('#',' (',$EWS_7).')';
	endif;
	 ?>
	   </td>
   <td><span id="skor_ews_7"><?=get_skor($EWS_7)?></span></td>
 </tr>
 
 <tr>
   <td>Retraksi Dinding Dada</td>
   <td>
   <?php
	   $array_item = array('Normal'=>'0','Ringan'=>'1','Sedang'=>'2','Parah'=>'3');
	    if ($EWS_8!='') :
	  	 echo str_replace('#',' (',$EWS_8).')';
		endif;
   ?>
   </td>
   <td><span id="skor_ews_8">
   <?=get_skor($EWS_8)?>
   </span></td>
 </tr>
 <tr>
   <td>Kapilla Reffil</td>
   <td><?php
	   $array_item = array('<=2 detik'=>'0','> 2 detik'=>'3');
	   if ($EWS_9!='') :
	   echo str_replace('#',' (',$EWS_9).')';
	   endif;

   ?> </td>
   <td><span id="skor_ews_9"> 
   <?=get_skor($EWS_9)?></span></td>
 </tr>
   <tr>
	   <td colspan="2">Total Skor <?=hidden_('txtews_skor',$EWS_SKOR)?>
		 </td>
	   <td><span id="skor_ews_total"><?=get_skor($EWS_SKOR)?></span></td>
   </tr>
</table>	</td>
	   <td width="50%">Keterangan : <br>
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
