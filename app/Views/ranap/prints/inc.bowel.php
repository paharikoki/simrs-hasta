<table border="1" cellpadding="2" cellspacing="0" class="font11" width="100%">
    <tr>
      <td colspan="4"><strong>Bowel (B5)</strong></td>
    </tr>
    <tr>
      <td width="15%">Nafsu Makan Sebelum Sakit</td>
      <td width="35%"><?php 
        echo str_replace(['1','0|'],['Baik','Tidak, Jelaskan : '],$BOWEL_1);
        ?></td>
      <td width="15%">Frekuensi Makan di Rumah</td>
      <td width="35%"><?=$BOWEL_2?> x/hari</td>
    </tr>
    <tr>
      <td>Jumlah Minum di rumah</td>
      <td><?=$BOWEL_3?></td>
      <td>Nafsu Makan di RS</td>
      <td><?php
			
    $array_item = [ 'Baik' => '1', 'Mual' => '2', 'Muntah' => '3', 'Habis' => '4', 'Tidak Habis' => '5' ];
    echo extract_checkbox_val($BOWEL_4,$array_item);

    ?>
			</td>
    </tr>
    <tr>
      <td>Jenis Diet</td>
      <td><?=$BOWEL_5?></td>
      <td>Alat Bantu Makan minum</td>
      <td><?php 
        echo str_replace(['0','1|'],['Tidak','Ada, Jelaskan : '],$BOWEL_6);
         ?></td>
    </tr>
	 <tr>
      <td>Kebersihan gigi dan mulut</td>
      <td><?php
			$array_item = [ 'Bersih' => '1', 'Kotor' => '2', 'Bau' => '3' ];
      echo extract_checkbox_val($BOWEL_7,$array_item);
    		?></td>
      <td>Membran Mukosa</td>
      <td><?php
			
    $array_item = [ 'Lembab' => '1', 'Kering' => '2', 'Stomatitis' => '3' ];
    echo extract_checkbox_val($BOWEL_8,$array_item);
    ?></td>
  </tr>
	 <tr>
      <td>Tenggorokan</td>
      <td><?php
			
    $array_item = [ 'Tidak ada Kelainan' => '1', 'Nyeri Telan' => '2', 'Pembesaran Tonsil' => '3' ];
    echo extract_checkbox_val($BOWEL_9,$array_item);
    ?></td>
      <td>Abdomen</td>
      <td><?php
			
    $array_item = [ 'Supel' => '1', 'Tegang' => '2', 'Nyeri Tekan' => '3', 'Ascites' => '4', 'Kembung' => '5', 'Distended' => '6' ];
    echo extract_checkbox_val($BOWEL_10,$array_item);
    ?></td>
  </tr>
	 <tr>
      <td>Peristaltik</td>
      <td><?=$BOWEL_11?> x/menit</td>
      <td>Masalah BAB</td>
      <td><?php 
        $array_item=['0'=>'Tidak','1'=>'Ya, Jelaskan']; 
        echo str_replace(['0','1|'],['Tidak','Ya, Jelaskan : '],$BOWEL_12);
      ?></td>
  </tr>
	 <tr>
      <td>Warna Feses dan konsistensi</td>
      <td><?=$BOWEL_13?></td>
      <td>Luka Operasi</td>
      <td><?php 
        echo str_replace(['0','1|'],['Tidak','Ada, Kondisi : '],$BOWEL_14);
        ?></td>
  </tr>
	 <tr>
      <td>Terpasang Drain</td>
      <td><?php 
        echo str_replace(['0','1|'],['Tidak','Ya, Jumlah (cc) dan warna : '],$BOWEL_15);
        ?></td>
     <td></td>
      <td>&nbsp;</td>
  </tr>
  
</table>