<table width="100%" class="table table-bordered table-hover">
    <tr>
      <td colspan="4"><strong>Blood (B2)</strong></td>
    </tr>
    <tr>
      <td width="15%">Nyeri Dada</td>
      <td width="35%"><?=radio_ya_tidak_1('selblood1',$BLOOD_1,'')?></td>
      <td width="15%">Bunyi Jantung</td>
      <td width="35%"><?php
				$array_item =['0'=>'Normal','1'=>'Murmur','2'=>'Gallop','3'=>'Lain-lain'];
			  echo radio_with_text('blood2',$BLOOD_2,$array_item,''); ?></td>
    </tr>
    <tr>
      <td>Irama Jantung</td>
      <td><?php
				$array_item = ['Reguler'=>'1','Irreguler'=>'0'];
				echo radio_keyval_simple('selblood3',$BLOOD_3,$array_item,'');
				?></td>
      <td>S1/S2 Tunggal</td>
      <td><?=radio_ya_tidak_1('selblood4',$BLOOD_4,'')?></td>
    </tr>
    <tr>
      <td>CRT < 2 detik</td>
      <td><?=radio_ya_tidak_1('selblood5',$BLOOD_5,'')?></td>
      <td>Pembesaran Vena Jugularis</td>
      <td><?=radio_ya_tidak_1('selblood6',$BLOOD_6,'')?></td>
    </tr>
    <tr>
      <td>Edema</td>
      <td><?=radio_ya_tidak_1('selblood7',$BLOOD_7,'')?></td>
      <td>Akral</td>
      <td><?php
				$array_item = ['Hangat'=>'1','Dingin'=>'2'];
				echo radio_keyval_simple('selblood8',$BLOOD_8,$array_item,'');
				?></td>
    </tr>
		 <tr>
      <td>Diaphoresis</td>
      <td><?=radio_ya_tidak_1('selblood9',$BLOOD_9,'')?></td>
      <td>Sclera</td>
      <td><?php
				$array_item = ['Ikterus'=>'1','Anikterus'=>'2'];
				echo radio_keyval_simple('selblood10',$BLOOD_10,$array_item,'');
				?></td>
    </tr>
		 <tr>
      <td>Konjungtiva</td>
      <td><?php
				$array_item = ['Anemis'=>'1','Ananemis'=>'2'];
				echo radio_keyval_simple('selblood11',$BLOOD_11,$array_item,'');
				?></td>
      <td>Perdarahan</td>
      <td><?php 
        $array_item=['0'=>'Tidak','1'=>'Ya, Jelaskan']; 
        echo radio_with_text('blood12',$BLOOD_12,$array_item,''); ?></td>
    </tr>
</table>