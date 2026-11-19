<table class="table table-bordered" width="100%">
  <tr class="bg-teal">
    <td colspan="2"><strong>Pedriatic Early Warning System</strong></td>
  </tr>
	 <tr>
    <td width="50%"><table class="table table-bordered" width="100%">
	<tr>
   
   <td width="25%">Tgl Input</td>
   <td colspan="2" width="75%"><?=text_datetime('txttgl',$TGL_INPUT,'20','required','[Tanggal Input]')?></td>

  <tr>
   
    <td width="25%">Parameter</td>
    <td width="55%">&nbsp;</td>
    <td width="15%">Skor</td>
  </tr>
	  <tr>
    <td>Pernafasan</td>
    <td><input type="number" name="txtews_1" id="txtews_1" min="1" max="100" minlength="0" maxlength="5" class="required form-control form-control-sm" value="<?=$EWS_1?>" placeholder="1-100"></td>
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
    <td> <input type="number" name="txtews_2" id="txtews_2" min="1" max="100" minlength="0" maxlength="5" class="required form-control form-control-sm" value="<?=$EWS_2?>" placeholder="1-100"></td>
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
		echo radio_keyval_simple_skoring('txtews_3',$EWS_3,$array_item,'required');
		
	  ?></td>
    <td><span id="skor_ews_3"><?=get_skor($EWS_3)?></span></td>
  </tr>
  <tr>
    <td>Suhu</td>
    <td><input type="number" name="txtews_4" id="txtews_4" min="20" max="45" minlength="0" maxlength="5" class="required form-control form-control-sm" value="<?=$EWS_4?>" placeholder="20-45"> </td>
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
    <td><input type="number" name="txtews_5" id="txtews_5" min="0" max="280" minlength="0" maxlength="5" class="form-control form-control-sm" value="<?=$EWS_5?>" placeholder="0-280"></td>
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
	 }   else if ($EWS_5!='' && $EWS_5<=80) {
		$skor_=3; 
	  } else {
		$skor_=0; 
	  }

	
	  if ($EWS_5!='') {
	  echo $skor_;
	  } else { echo '0'; }
	  ?></span></td>
  </tr>
  <tr>
    <td>Denyut Jantung</td>
    <td><input type="number" name="txtews_6" id="txtews_6" min="1" max="200" minlength="0" maxlength="5" class="required form-control form-control-sm" value="<?=$EWS_6?>" placeholder="1-200"> </td>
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
		echo radio_keyval_simple_skoring('txtews_7',$EWS_7,$array_item,'required');
		
	  ?>
		</td>
    <td><span id="skor_ews_7"><?=get_skor($EWS_7)?></span></td>
  </tr>
  
  <tr>
    <td>Retraksi Dinding Dada</td>
    <td>
	<?php
		$array_item = array('Normal'=>'0','Ringan'=>'1','Sedang'=>'2','Parah'=>'3');
		echo radio_keyval_simple_skoring('txtews_8',$EWS_8,$array_item,'required');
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
		echo radio_keyval_simple_skoring('txtews_9',$EWS_9,$array_item,'required');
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
	var skor = sk_resp = sk_spo2 =  sk_hr = sk_kr = sk_bp = '';
	var temp = $('input#txtews_4').val(); 
	var bp = $('input#txtews_5').val(); 
	var hr = $('input#txtews_6').val(); 
	var lc = $('input#txtews_7:checked').attr('data-skor');
	var rd = $('input#txtews_8:checked').attr('data-skor');
	var kr = $('input#txtews_9:checked').attr('data-skor');

	
	if (resp>=11 && resp<=15) {
		 var sk_resp=1; 
	  } 
	  else if (resp>=16 && resp<=29) {
		 var sk_resp=0; 
	  }
	  else if (resp>=30 && resp<=39) {
		 var sk_resp=1; 
	  }  else if (resp>=40 && resp<=49) {
		 var sk_resp=2; 
	  }
	  else {
		 var sk_resp = 3;  
	  }
	
		
	 if (temp>=36 && temp<=38) {
		 var skor=0; 
	  } 
	  else {
		var skor=3;   
	  }
	
	 if (spo2>=86 && spo2<=89) {
		 var sk_spo2=2; 
	  } 
	  else if (spo2>=90 && spo2<=93) {
		 var sk_spo2=1; 
	  } 
	  else  if (spo2>=94) {
		 var sk_spo2=0; 
	  } 
	  else {
		 var sk_spo2=3;   
	  }
	
	if (bp>=80 && bp<=89) {
		 var sk_bp=1; 
	  } 
	  else if (bp>=90 && bp<=119) {
		var sk_bp=0; 
	  } else if (bp>=120 && bp<=129) {
		 var sk_bp=1; 
	  } else if (bp>=130 && bp<=139) {
		 var sk_bp=2; 
	  }  else if (bp!='' && bp<=80) {
		   var sk_bp=3; 
	  } else {
		  var sk_bp=0;
	  }
	
	 if (hr>=50 && hr<=69) {
		 var sk_hr=1; 
	  } 
	  else if (hr>=70 && hr<=110) {
		 var sk_hr=0; 
	  } else if (hr>=110 && hr<=129) {
		 var sk_hr=1; 
	  }  
	  else if (hr>=130 && hr<=139) {
		 var sk_hr=2; 
	  } 
	  else {
		 var sk_hr=3; 
	  }

	  if (kr <= 2 ) {
		sk_kr = 0;
	  } else {
		sk_kr = 3;
	  }
	
	
	/*alert (resp);*/
	skor_resp = $('span#skor_ews_1').text(sk_resp);
	skor_spo2 = $('span#skor_ews_2').text(sk_spo2);
	skor_inso2 = $('span#skor_ews_3').text(inso2);
	skor_temp = $('span#skor_ews_4').text(skor);
	skor_bp = $('span#skor_ews_5').text(sk_bp);
	skor_hr = $('span#skor_ews_6').text(sk_hr);
	skor_lc = $('span#skor_ews_7').text(lc);
	skor_rd = $('span#skor_ews_8').text(rd);
	skor_kr = $('span#skor_ews_9').text(sk_kr);
	
	 var total = getNum(parseInt(skor_resp.text()))+getNum(parseInt(skor_spo2.text()))+getNum(parseInt(skor_inso2.text()))+getNum(parseInt(skor_temp.text()))+getNum(parseInt(skor_bp.text()))+getNum(parseInt(skor_hr.text()))+getNum(parseInt(skor_lc.text()))+getNum(parseInt(skor_rd.text()))+getNum(parseInt(skor_kr.text()));
	 $('span#skor_ews_total').text(total);	
	 $('input#txtews_skor').val(total);	

	});
</script>
