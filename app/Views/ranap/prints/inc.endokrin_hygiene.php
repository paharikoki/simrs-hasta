<table border="1" cellpadding="2" cellspacing="0" class="font11" width="100%">
    <tr>
      <td colspan="4"><strong>Endokrin</strong></td>
    </tr>
    <tr>
      <td width="15%">Pembesaran Tiroid</td>
      <td width="35%"><?=yesno($ENDOKRIN_1)?></td>
      <td width="15%">Hipoglikemi</td>
      <td width="35%"><?=yesno($ENDOKRIN_2)?></td>
    </tr>
	  <tr>
      <td width="15%">Pembesaran Limfe</td>
      <td width="35%"><?=yesno($ENDOKRIN_3)?></td>
      <td width="15%">Hiperglikemi</td>
      <td width="35%"><?=yesno($ENDOKRIN_4)?></td>
    </tr>
  
  
</table>
<table border="1" cellpadding="2" cellspacing="0" class="font11" width="100%">
    <tr>
      <td colspan="4"><strong>Personal Hygiene di Rumah</strong></td>
    </tr>
    <tr>
      <td width="15%">Mandi</td>
      <td width="35%"><?=$HYGIENE_1?> x/hari</td>
      <td width="15%">Ganti Pakaian</td>
      <td width="35%"><?=$HYGIENE_2?> x/hari</td>
    </tr>
	 <tr>
     <td>Sikat Gigi</td>
     <td><?=$HYGIENE_3?> x/hari</td>
     <td>Memotong Kuku</td>
     <td><?=$HYGIENE_4?> x/minggu</td>
  </tr>
	 <tr>
      <td>Keramas</td>
      <td><?=$HYGIENE_5?> x/minggu</td>
      <td>Genetelia</td>
      <td><?php
				$array_item = ['Bersih'=>'1','Kotor'=>'2'];
        echo extract_radio_single_1($HYGIENE_6, $array_item);
			
				?></td>
  </tr>
  
  
</table>