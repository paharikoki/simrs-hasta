<table border="1" cellpadding="2" cellspacing="0" class="font11" width="100%">
    <tr>
      <td colspan="4"><strong>Breathing (B1)</strong></td>
    </tr>
    <tr>
      <td width="15%">Pola Nafas</td>
      <td width="35%"><?php
	$array_item= ['Teratur'=>'1','Takipneu'=>'2','Bradipneu'=>'3','Apneu'=>'4','Kusmaul'=>'5','Cheyne Stoke'=>'6','Biot'=>'7'];
	echo extract_checkbox_val($BREATHING_1,$array_item);

				?></td>
      <td width="15%">Bunyi Nafas</td>
      <td width="35%"><?php
	$array_item= ['Vesikular'=>'1','Rales'=>'2','Wheezing'=>'3','Ronkhi'=>'4'];
    echo extract_checkbox_val($BREATHING_2,$array_item);
				?></td>
    </tr>
    <tr>
      <td>Alat Bantu Nafas</td>
      <td><?php
				echo str_replace(['0','1|'],['Tidak','Ya, Jelaskan : '],$BREATHING_3);
			 ?></td>
      <td>Retraksi Dada</td>
      <td><?php
			  echo str_replace(['0','1|'],['Tidak','Ya, Jelaskan : '],$BREATHING_4);
			 ?></td>
    </tr>
    <tr>
      <td>Bentuk Dada</td>
      <td><?php
	$array_item= ['Normal'=>'1','Barrel Chest'=>'2','Pigeon'=>'3','Lordosis'=>'4','Kiposis'=>'5','Skoliosis'=>'6'];
  echo extract_checkbox_val($BREATHING_5,$array_item);
				?></td>
      <td>Batuk</td>
      <td><?php
		    echo str_replace(['0','1','2|'],['Tidak','Ya, Tidak Produktif','Ya, Produktif, Warna Dahak : '],$BREATHING_6);
			 ?></td>
    </tr>
    <tr>
      <td>Deviasi Trachea</td>
      <td><?php
		    echo str_replace(['0','1'],['Tidak','Ya, Keterangan : '],$BREATHING_7);
			   ?></td>
      <td>Pernafasan Cuping Hidung</td>
      <td><?=yesno($BREATHING_8)?></td>
    </tr>
</table>