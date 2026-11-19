<table width="100%" border="1" cellpadding="2" cellspacing="0" class="font11">
  <tr>
    <td colspan="2" class="bg-teal">PEMERIKSAAN FISIK</td>
  </tr>
	 <tr>
        <td colspan="2">Tanda-tanda Vital</td>
      
    </tr>
	 
  <tr>
    <td colspan="2"><table width="100%">
        <tr class="border-bottom">
          <td width="15%">Tekanan Darah</td>
          <td width="30%"><?php
			
          echo 'Sistole : '.@$TEKANAN_DARAH.' mmHg <br>';
					echo 'Diastole : '.@$TEKANAN_DARAH_DIASTOLE.' mmHg <br>';	
          ?>
        </td>
          <td width="15%">Nadi</td>
          <td width="30%"><?php
          echo $NADI.'  x/menit';
                   echo ' ('; 
                   echo $NADI_NOTE=='1'?'Reguler':'Ireguler'; 
                   echo ')';
      
          ?>
           </td>
        </tr>
        <tr>
          <td>RR</td>
          <td><?php
          echo @$PERNAFASAN;
          ?>
            x/menit
            </td>
          <td>Berat Badan </td>
          <td><?php
          echo @$BERAT_BADAN;
          ?> Kg</td>
        </tr>
        <tr>
          <td>Tinggi Badan </td>
          <td><?php
          echo @$TINGGI_BADAN;
          ?>
            cm
          </td>
          <td>IMT </td>
          <td><?php
          echo @$IMT;
          ?></td>
        </tr>
        <tr>
          <td>Suhu</td>
          <td><?php
          echo @$SUHU;
          ?>   <sup>&deg;</sup>C</td>
          <td>SpO2</td>
          <td><?php
          echo @$SPO2;
          ?>
            %</td>
        </tr>
        <tr>
          <td>Skor ASA</td>
          <td><?php
          $array_item = ['1'=>'1','2'=>'2','3'=>'3','4'=>'4','SE'=>'SE'];
          
          echo extract_checkbox_val(@$SKOR_ASA,$array_item);
          
          ?> </td>
          <td></td>
          <td></td>
        </tr>
      </table></td>
  </tr>


</table>