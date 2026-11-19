<table width="100%" class="table table-bordered table-striped table-hover">
  <tbody>
    <tr>
      <td width="20%">&nbsp;</td>
      <td>&nbsp;</td>
      <td width="10%" align="center">SKOR</td>
    </tr>
    <tr>
      <td width="20%">Tgl Input</td>
      <td>
				<?=text_datetime('txttgl',$TGL_INPUT,'20','required col-4','[Tanggal Input]')?>
			</td>
      <td width="10%">&nbsp;</td>
    </tr>
    <tr>
      <td width="20%">Resp. Rate (laju pernafasan/menit)</td>
      <td>
      <input type="number" name="txtresp" id="txtresp" min="1" max="60" minlength="0" maxlength="5" class="required form-control form-control-sm col-4" value="<?=$RESP_RATE?>" placeholder="1-60">
      </td>
      <td width="10%"><span id="skor1">
      <?php
	   if ($RESP_RATE>=9 && $RESP_RATE<=11) {
		 $skor_=1; 
	  } 
	  else if ($RESP_RATE>=12 && $RESP_RATE<=20) {
		 $skor_=0; 
	  }
	  else if ($RESP_RATE>=21 && $RESP_RATE<=24) {
		 $skor_=2; 
	  }
	  else {
		$skor_ = 3;  
	  }
	  if ($RESP_RATE!='') {
	  echo $skor_;
	  } else { echo ''; }
	  ?>
      </span></td>
    </tr>
    <tr>
      <td width="20%">SpO<sub>2 </sub>/ saturasi oksigen(%)</td>
      <td>
	  <input type="number" name="txtspo2" id="txtspo2" min="1" max="100" minlength="0" maxlength="5" class="required form-control form-control-sm col-4" value="<?=$SPO2?>" placeholder="1-100"></td>
      <td width="10%"><span id="skor2">
      <?php
      if ($SPO2>=92 && $SPO2<=93) {
		 $skor_=2; 
	  } 
	  else if ($SPO2>=94 && $SPO2<=95) {
		 $skor_=1; 
	  } 
	  else  if ($SPO2>=96) {
		 $skor_=0; 
	  } 
	  else {
		$skor_=3;   
	  }
	  if ($SPO2!='') {
	  echo $skor_;
	  } else { echo ''; }
      ?>
      </span></td>
    </tr>
    <tr>
      <td width="20%">Inspired O<sub>2</sub> /  (suplemen O<sub>2</sub>) </td>
      <td><?php
	  $_arryes = array('0'=>'Tidak','2'=>'Ya');
	  foreach ($_arryes as $key=>$val) :
	  $sel = ($INSPIRED_O2==$key)?' checked':'';
	 echo '<label class="radio-inline font-weight-normal"><input type="radio" name="txtinso2" id="txtinso2" value="'.$key.'" class="simple required" data-skor="'.$key.'"'.$sel.'> '.$val.'  &nbsp; </label>';
	  endforeach;
	  ?></td>
      <td width="10%"><span id="skor3"><?=$INSPIRED_O2?></span></td>
    </tr>
    <tr>
      <td width="20%">Temperatur / Suhu (°C)</td>
      <td>  <input type="number" name="txttemp" id="txttemp" min="20" max="45" minlength="0" maxlength="5" class="col-4 required form-control form-control-sm" value="<?=$TEMPERATUR?>" placeholder="20-45"> 
      </td>
      <td width="10%"><span id="skor4">
      <?php
	
      if ($TEMPERATUR>35 && $TEMPERATUR<=36) {
		 $skor_=1; 
	  } 
	  else if ($TEMPERATUR>36 && $TEMPERATUR<=38) {
		 $skor_=0; 
	  } 
	  else  if ($TEMPERATUR>38 && $TEMPERATUR<=39) {
		 $skor_=1; 
	  } 
	    else  if ($TEMPERATUR>39) {
		 $skor_=2; 
	  } 
	  else if ($TEMPERATUR>=34 && $TEMPERATUR<=35) {
		$skor_=3;   
	  } else if ($TEMPERATUR=='') {
			$skor_='';
		}
	  echo $skor_;
	  ?>
      </span> </td>
    </tr>
    <tr>
      <td width="20%"> Blood pressure use sistolic BP/ tekanan darah sistolik (mmHg)</td>
      <td>
			<input type="number" name="txtbp" id="txtbp" min="0" max="280" minlength="0" maxlength="5" class="col-4 required form-control form-control-sm" value="<?=$BLOOD_PRESSURE?>" placeholder="0-280"> 
      
			</td>
      <td width="10%"><span id="skor5">
      <?php
       if ($BLOOD_PRESSURE>=91 && $BLOOD_PRESSURE<=100) {
		 $skor_=2; 
	  } 
	  else if ($BLOOD_PRESSURE>=101 && $BLOOD_PRESSURE<=110) {
		 $skor_=1; 
	  } else if ($BLOOD_PRESSURE>=111 && $BLOOD_PRESSURE<=219) {
		 $skor_=0; 
	  }  else {
		   $skor_=3; 
	  }
	  if ($BLOOD_PRESSURE!='') {
	  echo $skor_;
	  } else { echo ''; }
	  ?>
      </span></td>
    </tr>
     <tr>
      <td width="20%"> Blood pressure use diastolik BP/ tekanan darah diastolik (mmHg)</td>
      <td>
			 <input type="number" name="txtbp1" id="txtbp1" min="0" max="150" minlength="0" maxlength="5" class="col-4 required form-control form-control-sm" value="<?=$BLOOD_PRESSURE_DIAS?>" placeholder="0-150"> 
			 </td>
      <td width="10%">&nbsp;</td>
    </tr>
    <tr>
      <td width="20%">Heart Rate (laju jantung/menit)</td>
      <td>
			 <input type="number" name="txthr" id="txthr" min="1" max="200" minlength="0" maxlength="5" class="col-4 required form-control form-control-sm" value="<?=$HEART_RATE?>" placeholder="1-200"> 
			</td>
      <td width="10%"><span id="skor6">
      <?php if ($HEART_RATE>=41 && $HEART_RATE<=50) {
		 $skor_=1; 
	  } 
	  else if ($HEART_RATE>=51 && $HEART_RATE<=90) {
		 $skor_=0; 
	  } else if ($HEART_RATE>=91 && $HEART_RATE<=110) {
		 $skor_=1; 
	  }  
	  else if ($HEART_RATE>=111 && $HEART_RATE<=130) {
		 $skor_=2; 
	  } 
	  else {
		   $skor_=3; 
	  }
	   if ($HEART_RATE!='') {
	  echo $skor_;
	  } else { echo ''; }
	  ?>
      </span></td>
    </tr>
    <tr>
      <td width="20%">Level of Consciousness/kesadaran </td>
      <td><select name="txtlc" id="txtlc" class="col-4 required form-control form-control-sm">
      <option value="">--Pilih--</option><?php
	  $_arrhr = array('Alert/sadar penuh'=>0,'V/P/U (respon terhadap verbal, pain (nyeri)  unrespon (tidak respon))'=>3);
	  foreach ($_arrhr  as $key=>$val) :
	   $sel = ($KESADARAN==$val)?' selected':'';
	  echo '<option value="'.$val.'" data-skor="'.$val.'"'.$sel.'>'.$key.'</option>';
	  endforeach;
	  ?></select>   </td>
      <td width="10%"><span id="skor7"><?=$KESADARAN?></span></td>
    </tr>
    <tr>
      <td colspan="2" align="right">Total Score </td>
      <td width="10%"><strong><div id="totalskor"><?=$TOTAL_SCORE?></div></strong>
      <input type="hidden" name="txttotalskor" id="txttotalskor" value="<?=$TOTAL_SCORE?>">
      </td>
    </tr>
   
     
  </tbody>
</table>