<table border="1" cellpadding="2" cellspacing="0" class="font11" width="100%">

  <tr>
    <td colspan="2" class="bold">PEMERIKSAAN FISIK</td>
  </tr>
 
  <tr>
    <td colspan="2"><table border="1" cellpadding="2" cellspacing="0" class="font11" width="100%">
      <tr class="border-bottom">
        <td width="15%">Tekanan Darah</td>
        <td width="35%"><?php
       
            echo 'Sistole :'.$TEKANAN_DARAH.' mmHg <br>';
					echo 'Diastole :'.$TEKANAN_DARAH_DIASTOLE.'  mmHg';
          ?></td>
        <td>Nadi</td>
        <td><?php
            echo $NADI.'  x/menit';
					 echo ' ('; 
					 echo $NADI_NOTE=='1'?'Reguler':'Ireguler'; 
					 echo ')';
          ?></td>
      </tr>
     
      <tr>
        <td>Suhu</td>
        <td><?php
          echo $SUHU;
          ?>
          <sup>&deg;</sup>C</td>
        <td></td>
        <td></td>
      </tr>
      
    </table></td>
  </tr>
<tr></tr>
</table>