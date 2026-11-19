<table border="1" cellpadding="2" cellspacing="0" class="font11" width="100%">
    <tr>
      <td colspan="4"><strong>Bone (B6)</strong></td>
    </tr>
    <tr>
      <td width="15%">Gerak Bayi</td>
      <td width="35%"><?php
				$array_item =['Normal/aktif'=>'1','Hanya ada gerakan jika dirangsang'=>'2','Tidak ada gerakan meski dirangsang'=>'3'];
					echo  extract_radio_single_1($BONE_1, $array_item);
				
				?></td>
      <td width="15%">Kulit</td>
      <td width="35%"><?php
				$array_item =['Ikterik'=>'1','Hiperpigmen'=>'2','Tidak ada kelainan'=>'3','Sianosis'=>'4','Pucat'=>'5','Kemerahan'=>'6'];
				echo  extract_radio_single_1($BONE_4, $array_item);
			
				?></td>
    </tr>
    <tr>
      <td>Integritas Kulit</td>
      <td><?php
				$array_item = ['Baik'=>'1','Kering'=>'2','Lecet'=>'3'];
				echo  extract_radio_single_1($BONE_5, $array_item);
				
				?></td>
      <td>Turgor</td>
      <td><?php
					$array_item = ['Baik'=>'1','Sedang'=>'2','Buruk'=>'3'];
				echo  extract_radio_single_1($BONE_10, $array_item);
				
				?></td>
    </tr>
	 <tr>
      <td>Lain-lain</td>
      <td>
				<?=$BONE_9?> 
			</td>
   
</table>