<table border="1" cellpadding="2" cellspacing="0" class="font11" width="100%">
    <tr>
      <td colspan="4"><strong>Bone (B6)</strong></td>
    </tr>
    <tr>
      <td width="15%">Gerak Sendi</td>
      <td width="35%"><?php
				$array_item =['Bebas'=>'1','Terbatas'=>'0'];
        echo extract_radio_single_1($BONE_1, $array_item);
				
				?></td>
      <td width="15%">Otot</td>
      <td width="35%"><?php
				$array_item =['Atropi'=>'1','Nyeri'=>'2','Tidak ada kelainan'=>'3'];
        echo extract_radio_single_1($BONE_2, $array_item);
			
				?></td>
    </tr>
    <tr>
      <td>Kekuatan Otot</td>
      <td>  <table border="1" cellpadding="2" cellspacing="0" class="font11" width="100%">
          <tr>
            <td width="50%">Kiri Atas : <?=$BONE_3?></td>
            <td width="50%">Kanan Atas : <?=$BONE_3_1?></td>
          </tr>
          <tr>
            <td>Kiri Bawah : <?=$BONE_3_2?></td>
            <td>Kanan Bawah : <?=$BONE_3_3?> </td>
          </tr>
        </table></td>
      <td>Kulit</td>
      <td><?php
				$array_item =['Ikterik'=>'1','Hiperpigmen'=>'2','Tidak ada kelainan'=>'3','Sianosis'=>'4','Pucat'=>'5','Kemerahan'=>'6'];
        echo extract_radio_single_1($BONE_4, $array_item);
				?></td>
    </tr>
    <tr>
      <td>Integritas Kulit</td>
      <td><?php
				$array_item = ['Baik'=>'1','Kering'=>'2','Lecet'=>'3'];
        echo extract_radio_single_1($BONE_5, $array_item);
			
				?></td>
      <td>Luka Kronis</td>
      <td><?php 
        echo str_replace(['0','1|'],['Tidak','Ya, Jelaskan : '],$BONE_6);
        ?></td>
    </tr>
	 <tr>
      <td>Riwayat Luka Dekubitus</td>
      <td><?php 
    
        echo str_replace(['0','1|'],['Tidak','Ya, Jelaskan : '],$BONE_7);
        ?></td>
      <td>Luka Operasi</td>
      <td><?php 
        
        echo str_replace(['0','1|'],['Tidak','Ya, Jelaskan : '],$BONE_8);
        ?></td>
  </tr>
	 <tr>
      <td>Terpasang Drain</td>
      <td><?php 
     
        echo str_replace(['0','1|'],['Tidak','Ya, Jelaskan : '],$BONE_9);
        ?></td>
      <td>Turgor</td>
      <td><?php
					$array_item = ['Baik'=>'1','Sedang'=>'2','Buruk'=>'3'];
          echo extract_radio_single_1($BONE_10, $array_item);
			
				?></td>
  </tr>
	
  
</table>