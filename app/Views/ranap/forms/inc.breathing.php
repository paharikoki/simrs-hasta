<table width="100%" class="table table-bordered table-hover">
    <tr>
      <td colspan="4"><strong>Breathing (B1)</strong></td>
    </tr>
    <tr>
      <td width="15%">Pola Nafas</td>
      <td width="35%"><?php
	$array_item= ['Teratur'=>'1','Takipneu'=>'2','Bradipneu'=>'3','Apneu'=>'4','Kusmaul'=>'5','Cheyne Stoke'=>'6','Biot'=>'7'];
		echo checkbox_lain('selbreathing1',$BREATHING_1,$array_item,'100','','30');
				?></td>
      <td width="15%">Bunyi Nafas</td>
      <td width="35%"><?php
	$array_item= ['Vesikular'=>'1','Rales'=>'2','Wheezing'=>'3','Ronkhi'=>'4'];
		echo checkbox_lain('selbreathing2',$BREATHING_2,$array_item,'100','','30');
				?></td>
    </tr>
    <tr>
      <td>Alat Bantu Nafas</td>
      <td><?php
				$array_item =['0'=>'Tidak','1'=>'Ya, Jelaskan'];
			  echo radio_with_text('breathing3',$BREATHING_3,$array_item,''); ?></td>
      <td>Retraksi Dada</td>
      <td><?php
				$array_item =['0'=>'Tidak','1'=>'Ya, Jelaskan'];
			  echo radio_with_text('breathing4',$BREATHING_4,$array_item,''); ?></td>
    </tr>
    <tr>
      <td>Bentuk Dada</td>
      <td><?php
	$array_item= ['Normal'=>'1','Barrel Chest'=>'2','Pigeon'=>'3','Lordosis'=>'4','Kiposis'=>'5','Skoliosis'=>'6'];
		echo checkbox_lain('selbreathing5',$BREATHING_5,$array_item,'100','','30');
				?></td>
      <td>Batuk</td>
      <td><?php
				$array_item =['0'=>'Tidak','1'=>'Ya, Tidak Produktif','2'=>'Ya, Produktif, Warna Dahak'];
			  echo radio_with_text('breathing6',$BREATHING_6,$array_item,''); ?></td>
    </tr>
    <tr>
      <td>Deviasi Trachea</td>
      <td><?php
				$array_item =['0'=>'Tidak','1'=>'Ya, Keterangan'];
			  echo radio_with_text('breathing7',$BREATHING_7,$array_item,''); ?></td>
      <td>Pernafasan Cuping Hidung</td>
      <td><?=radio_ya_tidak_1('selbreathing8',$BREATHING_8,'')?></td>
    </tr>
</table>