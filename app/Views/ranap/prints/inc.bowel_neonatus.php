<table border="1" cellpadding="2" cellspacing="0" class="font11" width="100%">
    <tr>
      <td colspan="4"><strong>Bowel (B5)</strong></td>
    </tr>
    <tr>
      <td width="15%">Diet</td>
      <td width="35%"><?php 
        echo str_replace(['0','1|'],['ASI','PASI, Jumlah : '],$BOWEL_1);
        ?></td>
      <td width="15%">Alat bantu makan minum</td>
      <td width="35%"><?php 
        echo str_replace(['0','1|'],['Tidak','Ada, Jelaskan : '],$BOWEL_2);
        ?></td>
    </tr>
    <tr>
      <td>Kebersihan gigi dan mulut</td>
      <td><?php
			$array_item = [ 'Bersih' => '1', 'Kotor' => '2', 'Bau' => '3' ];
      echo extract_checkbox_val($BOWEL_3,$array_item);
    	
				?></td>
      <td>Membran mukosa</td>
      <td><?php
			
            $array_item = [ 'Lembab' => '1', 'Kering' => '2', 'Stomatitis' => '3' ];
            echo extract_checkbox_val($BOWEL_4,$array_item);
          
            ?>
			</td>
    </tr>
    <tr>
      <td>Abdomen</td>
      <td><?php
			
            $array_item = [ 'Supel' => '1', 'Tegang' => '2', 'Nyeri Tekan' => '3', 'Ascites' => '4', 'Kembung' => '5', 'Distended' => '6' ];
            echo extract_checkbox_val($BOWEL_5,$array_item);
          
            ?></td>
      <td>Peristaltik</td>
      <td><?=$BOWEL_6?> x/menit</td>
    </tr>
	 <tr>
      <td>Tali Pusat</td>
      <td><?php 
        $array_item=['0'=>'Tidak Ada','1'=>'Ada, kondisi']; 
        echo str_replace(['0','1|'],['Tidak Ada','Ada, kondisi : '],$BOWEL_7);
        ?></td>
      <td>Anus</td>
      <td><?php
       $array_item = [ 'Ada' => '1', 'Tidak' => '0'];
       echo str_replace(['0','1'],['Tidak','Ada'],$BOWEL_8);
	
    ?></td>
  </tr>
	 <tr>
      <td>BAB < 24 jam pertama</td>
      <td><?php
			 echo yesno($BOWEL_9);
     
  
    ?></td>
      <td>Masalah BAB</td>
      <td><?php 
        echo str_replace(['0','1|'],['Tidak','Ya, Jelaskan : '],$BOWEL_10);
        ?></td>
  </tr>
	
	 <tr>
      <td>Warna Feses dan konsistensi</td>
      <td><?=$BOWEL_11?></td>
      <td>Lain-lain</td>
      <td>
       	<?=$BOWEL_12?> </td>
 
  
</table>