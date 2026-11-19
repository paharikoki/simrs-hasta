<table width="100%" class="table table-bordered table-hover">
    <tr>
      <td colspan="4"><strong>Bone (B6)</strong></td>
    </tr>
    <tr>
      <td width="15%">Gerak Bayi</td>
      <td width="35%"><?php
				$array_item =['Normal/aktif'=>'1','Hanya ada gerakan jika dirangsang'=>'2','Tidak ada gerakan meski dirangsang'=>'3'];
				echo radio_keyval('selbone1',$BONE_1,$array_item,'');
				?></td>
      <td width="15%">Kulit</td>
      <td width="35%"><?php
				$array_item =['Ikterik'=>'1','Hiperpigmen'=>'2','Tidak ada kelainan'=>'3','Sianosis'=>'4','Pucat'=>'5','Kemerahan'=>'6'];
				echo radio_keyval('selbone4',$BONE_4,$array_item,'');
				?></td>
    </tr>
    <tr>
      <td>Integritas Kulit</td>
      <td><?php
				$array_item = ['Baik'=>'1','Kering'=>'2','Lecet'=>'3'];
				echo radio_keyval_simple('selbone5',$BONE_5,$array_item,'');
				?></td>
      <td>Turgor</td>
      <td><?php
					$array_item = ['Baik'=>'1','Sedang'=>'2','Buruk'=>'3'];
				echo radio_keyval_simple('selbone10',$BONE_10,$array_item,'');
				?></td>
    </tr>
	 <tr>
      <td>Lain-lain</td>
      <td>
				<?=text_('txtbone9',$BONE_9,'200','','[Lain-lain]')?> 
			</td>
   
</table>