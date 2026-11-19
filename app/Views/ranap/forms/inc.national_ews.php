<table class="table table-bordered" width="100%">
  <tr class="bg-teal">
    <td colspan="2"><strong>National Early Warning System</strong></td>
  </tr>
	 <tr>
    <td width="50%"><table class="table table-bordered" width="100%">
 
  <tr>
   
    <td width="25%">Parameter</td>
    <td width="55%">&nbsp;</td>
    <td width="15%">Skor</td>
  </tr>
	  <tr>
    <td>Pernafasan</td>
    <td><input type="number" name="txtews_1" id="txtews_1" min="1" max="60" minlength="0" maxlength="5" class="required form-control form-control-sm" value="<?=$EWS_1?>" placeholder="1-60"></td>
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
    <td> <input type="number" name="txtews_2" id="txtews_2" min="1" max="100" minlength="0" maxlength="5" class="required form-control form-control-sm" value="<?=$EWS_2?>" placeholder="1-100"></td>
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
		echo radio_keyval_simple_skoring_1('txtews_3',$EWS_3,$array_item,'required');
		
	  ?></td>
    <td><span id="skor_ews_3"><?=get_skor($EWS_3)?></span></td>
  </tr>
	 <tr>
    <td>Suhu</td>
    <td><input type="number" name="txtews_4" id="txtews_4" min="20" max="45" minlength="0" maxlength="5" class="required form-control form-control-sm" value="<?=$EWS_4?>" placeholder="20-45"> </td>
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
    <td><input type="number" name="txtews_5" id="txtews_5" min="0" max="280" minlength="0" maxlength="5" class="required form-control form-control-sm" value="<?=$EWS_5?>" placeholder="0-280"></td>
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
    <td><input type="number" name="txtews_6" id="txtews_6" min="1" max="200" minlength="0" maxlength="5" class="required form-control form-control-sm" value="<?=$EWS_6?>" placeholder="1-200"> </td>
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
	 $array_item = array('Alert/sadar penuh'=>0,'V/P/U (respon terhadap verbal, pain (nyeri)  unrespon (tidak respon))'=>3);
		echo radio_keyval_simple_skoring_1('txtews_7',$EWS_7,$array_item,'required');
		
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
		<td width="50%">Keterangan : <br>
<table class="table table-bordered" width="100%">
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
<script>
$('input[id^="txtews_"]').on('keyup change  blur',function(event){
 	event.preventDefault();
 	var resp = $('input#txtews_1').val(); 
	var spo2 = $('input#txtews_2').val(); 
	var inso2 = $('input#txtews_3:checked').attr('data-skor'); 
	var skor = sk_resp = sk_spo2 = sk_bp = sk_hr = '';
	var temp = $('input#txtews_4').val(); 
	var bp = $('input#txtews_5').val(); 
	var hr = $('input#txtews_6').val(); 
	var lc = $('input#txtews_7:checked').attr('data-skor');
	
	if (resp>=9 && resp<=11) {
		 var sk_resp=1; 
	  } 
	  else if (resp>=12 && resp<=20) {
		 var sk_resp=0; 
	  }
	  else if (resp>=21 && resp<=24) {
		 var sk_resp=2; 
	  }
	  else {
		 var sk_resp = 3;  
	  }
	
		
	 if (temp>35 && temp<=36) {
		 var skor=1; 
	  } 
	  else if (temp>36 && temp<=38) {
		 var skor=0; 
	  } 
	  else  if (temp>38 && temp<=39) {
		 var skor=1; 
	  } 
	    else  if (temp>39) {
		 var skor=2; 
	  } 
	  else {
		var skor=3;   
	  }
	
	 
	
	if (spo2>=92 && spo2<=93) {
		 var sk_spo2=2; 
	  } 
	  else if (spo2>=94 && spo2<=95) {
		 var sk_spo2=1; 
	  } 
	  else  if (spo2>=96) {
		 var sk_spo2=0; 
	  } 
	  else {
		 var sk_spo2=3;   
	  }
	
	if (bp>=91 && bp<=100) {
		 var sk_bp=2; 
	  } 
	  else if (bp>=101 && bp<=110) {
		var sk_bp=1; 
	  } else if (bp>=111 && bp<=219) {
		 var sk_bp=0; 
	  }  else {
		   var sk_bp=3; 
	  }
	
	 if (hr>=41 && hr<=50) {
		 var sk_hr=1; 
	  } 
	  else if (hr>=51 && hr<=90) {
		 var sk_hr=0; 
	  } else if (hr>=91 && hr<=110) {
		 var sk_hr=1; 
	  }  
	  else if (hr>=111 && hr<=130) {
		 var sk_hr=2; 
	  } 
	  else {
		 var sk_hr=3; 
	  }
	
	
	/*alert (resp);*/
	skor_resp = $('span#skor_ews_1').text(sk_resp);
	skor_spo2 = $('span#skor_ews_2').text(sk_spo2);
	skor_inso2 = $('span#skor_ews_3').text(inso2);
	skor_temp = $('span#skor_ews_4').text(skor);
	skor_bp = $('span#skor_ews_5').text(sk_bp);
	skor_hr = $('span#skor_ews_6').text(sk_hr);
	skor_lc = $('span#skor_ews_7').text(lc);
	
	 var total = getNum(parseInt(skor_resp.text()))+getNum(parseInt(skor_spo2.text()))+getNum(parseInt(skor_inso2.text()))+getNum(parseInt(skor_temp.text()))+getNum(parseInt(skor_bp.text()))+getNum(parseInt(skor_hr.text()))+getNum(parseInt(skor_lc.text()));
	 $('span#skor_ews_total').text(total);	
	 $('input#txtews_skor').val(total);	

	});
</script>
