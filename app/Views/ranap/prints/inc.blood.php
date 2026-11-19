<table border="1" cellpadding="2" cellspacing="0" class="font11" width="100%">
    <tr>
      <td colspan="4"><strong>Blood (B2)</strong></td>
    </tr>
    <tr>
      <td width="15%">Nyeri Dada</td>
      <td width="35%"><?=yesno($BLOOD_1)?></td>
      <td width="15%">Bunyi Jantung</td>
      <td width="35%"><?php
			  echo str_replace(['0','1','2','3|'],['Normal','Murmur','Gallop','Lain-lain : '],$BLOOD_2);
			 ?></td>
    </tr>
    <tr>
      <td>Irama Jantung</td>
      <td><?php
				$array_item = ['Reguler'=>'1','Irreguler'=>'0'];
        echo extract_radio_single_1($BLOOD_3, $array_item);
				?></td>
      <td>S1/S2 Tunggal</td>
      <td><?=yesno($BLOOD_4)?></td>
    </tr>
    <tr>
      <td>CRT < 2 detik</td>
      <td><?=yesno($BLOOD_5)?></td>
      <td>Pembesaran Vena Jugularis</td>
      <td><?=yesno($BLOOD_6)?></td>
    </tr>
    <tr>
      <td>Edema</td>
      <td><?=yesno($BLOOD_7)?></td>
      <td>Akral</td>
      <td><?php
				$array_item = ['Hangat'=>'1','Dingin'=>'2'];
        echo extract_radio_single_1($BLOOD_8, $array_item);
				?></td>
    </tr>
		 <tr>
      <td>Diaphoresis</td>
      <td><?=yesno($BLOOD_9)?></td>
      <td>Sclera</td>
      <td><?php
				$array_item = ['Ikterus'=>'1','Anikterus'=>'2'];
        echo extract_radio_single_1($BLOOD_10, $array_item);
				?></td>
    </tr>
		 <tr>
      <td>Konjungtiva</td>
      <td><?php
				$array_item = ['Anemis'=>'1','Ananemis'=>'2'];
        echo extract_radio_single_1($BLOOD_11, $array_item);
				?></td>
      <td>Perdarahan</td>
      <td><?php 
        echo str_replace(['0','1|'],['Tidak','Ya, Jelaskan : '],$BLOOD_12);
       ?></td>
    </tr>
</table>