<table class="table table-bordered" width="100%">
  <tr class="bg-teal">
    <td colspan="2"><strong>Neonatus Early Warning System</strong></td>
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
	   if ($EWS_1>=80) {
		 $skor_=2; 
	  } 
	  else if ($EWS_1>=61 && $EWS_1<=80) {
		 $skor_=1; 
	  }
	  else if ($EWS_1>=30 && $EWS_1<=60) {
		 $skor_=0; 
	  }  else if ($EWS_1>=25 && $EWS_1<=29) {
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
    <td>SPO<sub>2</sub></td>
    <td> <input type="number" name="txtews_2" id="txtews_2" min="1" max="100" minlength="0" maxlength="5" class="required form-control form-control-sm" value="<?=$EWS_2?>" placeholder="1-100"></td>
    <td><span id="skor_ews_2">  <?php
  	if ($EWS_2>=90 && $EWS_2<=94) {
		 $skor_=1; 
	  } 
	  else  if ($EWS_2 > 94) {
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
    <td>Oksigen</td>
    <td><?php
	  $array_item = array('Tanpa O<sub>2</sub>'=>'0','1 - 3 lpm'=>'1','4 - 8 lpm (Jackson Rees)'=>'2','>  8 (C-PAP)'=>'3');
		echo radio_keyval_simple_skoring('txtews_3',$EWS_3,$array_item,'required');
		
	  ?></td>
    <td><span id="skor_ews_3"><?=get_skor($EWS_3)?></span></td>
  </tr>
  <tr>
    <td>Suhu / Temp</td>
    <td><input type="number" name="txtews_4" id="txtews_4" min="20" max="45" minlength="0" maxlength="5" class="required form-control form-control-sm" value="<?=$EWS_4?>" placeholder="20-45"> </td>
    <td><span id="skor_ews_4"><?php
	
    if ($EWS_4>=36.5 && $EWS_4<=37.5) {
		 $skor_=0; 
	  } 
		else if ($EWS_4>=36 && $EWS_4<=36.4) {
		 $skor_=1; 
	  } 
		else if ($EWS_4>=37.6 && $EWS_4<=38) {
		 $skor_=1; 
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
    <td>Nadi</td>
    <td><input type="number" name="txtews_6" id="txtews_6" min="1" max="200" minlength="0" maxlength="5" class="required form-control form-control-sm" value="<?=$EWS_6?>" placeholder="1-200"> </td>
    <td><span id="skor_ews_6"> 
			<?php if ($EWS_6>=181 && $EWS_6<=190) {
		 $skor_=2; 
	  } 
	  else if ($EWS_6>=161 && $EWS_6<=180) {
		 $skor_=1; 
	  } else if ($EWS_6>=100 && $EWS_6<=160) {
		 $skor_=0; 
	  }  
	  else if ($EWS_6>=80 &&$EWS_6<=99) {
		 $skor_=1; 
	  } 
		else if ($EWS_6>70 &&$EWS_6<=79) {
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
	 $array_item = array('Biasa'=>0,'Mengantuk'=>1, 'Iritabel'=>2, 'Mengantuk'=>3);
		echo radio_keyval_simple_skoring('txtews_7',$EWS_7,$array_item,'required');
		
	  ?>
		</td>
    <td><span id="skor_ews_7"><?=get_skor($EWS_7)?></span></td>
  </tr>
  <tr>
    <td>Kapilla Reffil / CRT</td>
    <td><?php
		$array_item = array('< 3 detik'=>'0','3 detik'=>'1','4 detik'=>'2','> 4 detik'=>'3');
		echo radio_keyval_simple_skoring('txtews_9',@$EWS_9,$array_item,'required');
	?> </td>
    <td><span id="skor_ews_9"> 
	<?=get_skor($EWS_9)?></span></td>
  </tr>
	<tr>
		<td colspan="2">Total Skor <?=hidden_('txtews_skor',@$EWS_SKOR)?>
		  </td>
		<td><span id="skor_ews_total"><?=get_skor(@$EWS_SKOR)?></span></td>
	</tr>
</table>
<table class="table table-bordered" width="100%">
	<tr>
		<td width="25%">Pupil
		</td>
	
		<td>
				<?php
    $array_item = [ 'Isokor' => '1', 'Anisokor' => '2', 'Midriasis' => '3', 'Miosis' => '4' ];
    echo checkbox_lain( 'selpupil', @$PUPIL, $array_item, '255', '', '30' );
    ?>
		</td>
	</tr>
	<tr>
		<td width="25%">Alat Infasif
		</td>
	
		<td>
				<?php
    $array_item = [ 'NGT' => '1', 'Kateter' => '2' ];
    echo checkbox_lain( 'selalat', @$ALAT_INFASIF, $array_item, '255', '', '30' );
    ?>
		</td>
	</tr>
</table>	
</td>
		<td width="50%">Keterangan : <br>
<table class="table table-bordered" width="100%">
		<tr>
		<td width="20%" bgcolor="#ffffff">Skor 0</td>
		<td>Monitor Rutin tiap 8 jam</td>
	</tr>
	<tr>
		<td width="20%" bgcolor="#77db7c">Skor 1-4</td>
		<td>Asesmen segera oleh perawat senior, eskalasi perawatan dan monitoring per 6-4 jam jika di perlukan konsultasi ke dokter jaga</td>
	</tr>
	<tr>
		<td width="20%" bgcolor="#f6ff00">Skor 5-6 atau 1 parameter SKOR 3</td>
		<td>Asesmen segera oleh dokter jaga (respon segera, maks 5 menit) konsultasi DPJP dan spesialis terkait eskalasai perawatan dan monitoring tiap jam dipertimbangkan perawatan ICU</td>
	</tr>

	<tr>
		<td width="20%" bgcolor="#F00A0E">Skor 6-7</td>
		<td>Monitoring segera kontinyu oleh dokter jaga dan perawat senior, Konsultasikan DPJP, Panggil tim code blue jika kondisi memburuk</td>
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
	var skor = sk_resp = sk_spo2 =  sk_hr = sk_kr =  '';
	var temp = $('input#txtews_4').val(); 
	var hr = $('input#txtews_6').val(); 
	var lc = $('input#txtews_7:checked').attr('data-skor');
	var kr = $('input#txtews_9:checked').attr('data-skor');

	
	if (resp>=80) {
		 var sk_resp=2; 
	  } 
	  else if (resp>=61 && resp<=80) {
		 var sk_resp=1; 
	  }
	  else if (resp>=30 && resp<=60) {
		 var sk_resp=0; 
	  }  else if (resp>=25 && resp<=29) {
		 var sk_resp=1; 
	  }
	  else {
		 var sk_resp = 3;  
	  }
	
		
	 if (temp>=36.5 && temp<=37.5) {
		 var skor=0; 
	  }  
		else if (temp>=36 && temp<=36.4) {
		 var skor=1; 
	  } 	else if (temp>=37.6 && temp<=38) {
		 var skor=1; 
	  } 
	  else {
		var skor=3;   
	  }
	
	 
	if (spo2>=90 && spo2<=94) {
		 var sk_spo2=1; 
	  } 
	  else  if (spo2 > 94) {
		 var sk_spo2=0; 
	  } 
	  else {
		 var sk_spo2=3;   
	  }
	

	
	 if (hr>=181 && hr<=190) {
		 var sk_hr=2; 
	  } 
	  else if (hr>=161 && hr<=180) {
		 var sk_hr=1; 
	  } else if (hr>=100 && hr<=160) {
		 var sk_hr=0; 
	  }  
	  else if (hr>=80 && hr<=99) {
		 var sk_hr=1; 
	  }  else if (hr>=70 && hr<=79) {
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
	skor_hr = $('span#skor_ews_6').text(sk_hr);
	skor_lc = $('span#skor_ews_7').text(lc);
	skor_kr = $('span#skor_ews_9').text(kr);
	
	 var total = getNum(parseInt(skor_resp.text()))+getNum(parseInt(skor_spo2.text()))+getNum(parseInt(skor_inso2.text()))+getNum(parseInt(skor_temp.text()))+getNum(parseInt(skor_hr.text()))+getNum(parseInt(skor_lc.text()))+getNum(parseInt(skor_kr.text()));
	 $('span#skor_ews_total').text(total);	
	 $('input#txtews_skor').val(total);	

	});
</script>
