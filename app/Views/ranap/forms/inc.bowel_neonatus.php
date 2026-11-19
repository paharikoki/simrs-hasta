<table width="100%" class="table table-bordered table-hover">
    <tr>
      <td colspan="4"><strong>Bowel (B5)</strong></td>
    </tr>
    <tr>
      <td width="15%">Diet</td>
      <td width="35%"><?php 
        $array_item=['0'=>'ASI','1'=>'PASI, Jumlah']; 
        echo radio_with_text('bowel1',$BOWEL_1,$array_item,''); ?></td>
      <td width="15%">Alat bantu makan minum</td>
      <td width="35%"><?php 
        $array_item=['0'=>'Tidak','1'=>'Ada, Jelaskan']; 
        echo radio_with_text('bowel2',$BOWEL_2,$array_item,''); ?></td>
    </tr>
    <tr>
      <td>Kebersihan gigi dan mulut</td>
      <td><?php
			$array_item = [ 'Bersih' => '1', 'Kotor' => '2', 'Bau' => '3' ];
    	echo checkbox_lain( 'selbowel3', $BOWEL_3, $array_item, '100', '', '30' )
  
				?></td>
      <td>Membran mukosa</td>
      <td><?php
			
            $array_item = [ 'Lembab' => '1', 'Kering' => '2', 'Stomatitis' => '3' ];
            echo checkbox_lain( 'selbowel4', $BOWEL_4, $array_item, '100', '', '30' )
            ?>
			</td>
    </tr>
    <tr>
      <td>Abdomen</td>
      <td><?php
			
            $array_item = [ 'Supel' => '1', 'Tegang' => '2', 'Nyeri Tekan' => '3', 'Ascites' => '4', 'Kembung' => '5', 'Distended' => '6' ];
            echo checkbox_lain( 'selbowel5', $BOWEL_5, $array_item, '100', '', '30' )
            ?></td>
      <td>Peristaltik</td>
      <td><?=text_('txtbowel6',$BOWEL_6,'100','','[Peristaltik]')?> x/menit</td>
    </tr>
	 <tr>
      <td>Tali Pusat</td>
      <td><?php 
        $array_item=['0'=>'Tidak Ada','1'=>'Ada, kondisi']; 
        echo radio_with_text('bowel7',$BOWEL_7,$array_item,''); ?></td>
      <td>Anus</td>
      <td><?php
       $array_item = [ 'Ada' => '1', 'Tidak' => '0'];
		echo 	radio_keyval('selbowel8',$BOWEL_8,$array_item,'')
  
    ?></td>
  </tr>
	 <tr>
      <td>BAB < 24 jam pertama</td>
      <td><?php
			
       echo radio_ya_tidak_1('selbowel9',$BOWEL_9,'');
  
    ?></td>
      <td>Masalah BAB</td>
      <td><?php 
        $array_item=['0'=>'Tidak','1'=>'Ya, Jelaskan']; 
        echo radio_with_text('bowel10',$BOWEL_10,$array_item,''); ?></td>
  </tr>
	
	 <tr>
      <td>Warna Feses dan konsistensi</td>
      <td><?=text_('txtbowel11',$BOWEL_11,'100','','[Warna Feses dan konsistensi]')?></td>
      <td>Lain-lain</td>
      <td>
       	<?=text_('txtbowel12',$BOWEL_12,'200','','[Lain-lain]')?> </td>
 
  
</table>