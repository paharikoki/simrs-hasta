<table width="100%" class="table table-bordered table-hover">
    <tr>
      <td colspan="4"><strong>Bowel (B5)</strong></td>
    </tr>
    <tr>
      <td width="15%">Nafsu Makan Sebelum Sakit</td>
      <td width="35%"><?php 
        $array_item=['1'=>'Baik','0'=>'Tidak, Jelaskan']; 
        echo radio_with_text('bowel1',$BOWEL_1,$array_item,''); ?></td>
      <td width="15%">Frekuensi Makan di Rumah</td>
      <td width="35%"><?=text_('txtbowel2',$BOWEL_2,'100','','[Frekuensi Makan di Rumah]')?> x/hari</td>
    </tr>
    <tr>
      <td>Jumlah Minum di rumah</td>
      <td><?=text_('txtbowel3',$BOWEL_3,'100','','[Jumlah Minum di rumah]')?></td>
      <td>Nafsu Makan di RS</td>
      <td><?php
			
    $array_item = [ 'Baik' => '1', 'Mual' => '2', 'Muntah' => '3', 'Habis' => '4', 'Tidak Habis' => '5' ];
    echo checkbox_lain( 'selbowel4', $BOWEL_4, $array_item, '100', '', '30' )
    ?>
			</td>
    </tr>
    <tr>
      <td>Jenis Diet</td>
      <td><?=text_('txtbowel5',$BOWEL_5,'100','','[Jenis Diet]')?></td>
      <td>Alat Bantu Makan minum</td>
      <td><?php 
        $array_item=['0'=>'Tidak','1'=>'Ada, Jelaskan']; 
        echo radio_with_text('bowel6',$BOWEL_6,$array_item,''); ?></td>
    </tr>
	 <tr>
      <td>Kebersihan gigi dan mulut</td>
      <td><?php
			$array_item = [ 'Bersih' => '1', 'Kotor' => '2', 'Bau' => '3' ];
    	echo checkbox_lain( 'selbowel7', $BOWEL_7, $array_item, '100', '', '30' )
  
				?></td>
      <td>Membran Mukosa</td>
      <td><?php
			
    $array_item = [ 'Lembab' => '1', 'Kering' => '2', 'Stomatitis' => '3' ];
    echo checkbox_lain( 'selbowel8', $BOWEL_8, $array_item, '100', '', '30' )
    ?></td>
  </tr>
	 <tr>
      <td>Tenggorokan</td>
      <td><?php
			
    $array_item = [ 'Tidak ada Kelainan' => '1', 'Nyeri Telan' => '2', 'Pembesaran Tonsil' => '3' ];
    echo checkbox_lain( 'selbowel9', $BOWEL_9, $array_item, '100', '', '30' )
    ?></td>
      <td>Abdomen</td>
      <td><?php
			
    $array_item = [ 'Supel' => '1', 'Tegang' => '2', 'Nyeri Tekan' => '3', 'Ascites' => '4', 'Kembung' => '5', 'Distended' => '6' ];
    echo checkbox_lain( 'selbowel10', $BOWEL_10, $array_item, '100', '', '30' )
    ?></td>
  </tr>
	 <tr>
      <td>Peristaltik</td>
      <td><?=text_('txtbowel11',$BOWEL_11,'100','','[Peristaltik]')?> x/menit</td>
      <td>Masalah BAB</td>
      <td><?php 
        $array_item=['0'=>'Tidak','1'=>'Ya, Jelaskan']; 
        echo radio_with_text('bowel12',$BOWEL_12,$array_item,''); ?></td>
  </tr>
	 <tr>
      <td>Warna Feses dan konsistensi</td>
      <td><?=text_('txtbowel13',$BOWEL_13,'100','','[Warna Feses dan konsistensi]')?></td>
      <td>Luka Operasi</td>
      <td><?php 
        $array_item=['0'=>'Tidak','1'=>'Ada, Kondsi']; 
        echo radio_with_text('bowel14',$BOWEL_14,$array_item,''); ?></td>
  </tr>
	 <tr>
      <td>Terpasang Drain</td>
      <td><?php 
        $array_item=['0'=>'Tidak','1'=>'Ya, Jumlah (cc) dan warna']; 
        echo radio_with_text('bowel15',$BOWEL_15,$array_item,''); ?></td>
     <td></td>
      <td>&nbsp;</td>
  </tr>
  
</table>