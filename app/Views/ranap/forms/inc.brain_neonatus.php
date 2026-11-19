<table width="100%" class="table table-bordered table-hover">
    <tr>
      <td colspan="4"><strong>Brain (B3)</strong></td>
    </tr>
    <tr>
      <td width="15%">A / S</td>
      <td width="35%"><?=text_('txtbrain1',$BRAIN_1,'100','','[A/S]')?></td>
      <td width="15%">Kesadaran</td>
      <td width="35%"><?php
	 $array_item = [ 'compos mentis' => 'compos mentis', 'apatis' => 'apatis', 'delirium' => 'delirium', 'coma' => 'coma' ];
  
    echo checkbox_lain( 'selbrain2', $BRAIN_2, $array_item, '255', '', '20' );
    ?></td>
    </tr>
    <tr>
      <td>Reflek Fisiologis Bayi</td>
      <td><?php
     $array_item = [ 'Swalowing' => '1', 'Rooting' => '2', 'Sucking' => '3'];
    echo checkbox_lain( 'selbrain3', $BRAIN_3, $array_item, '255', '', '20' );
    ?></td>
       <td>Hemiparase / paraparese</td>
      <td><?php 
        $array_item=['0'=>'Tidak','1'=>'Ya, Jelaskan']; 
        echo radio_with_text('brain5',$BRAIN_5,$array_item,''); ?></td>
   
    </tr>
    <tr>
       <td>Hemiplegi/paraplegi</td>
      <td><?php 
        $array_item=['0'=>'Tidak','1'=>'Ya, Jelaskan']; 
        echo radio_with_text('brain6',$BRAIN_6,$array_item,''); ?></td>
			  <td>Reflek Cahaya</td>
      <td><?php
				 $array_item=['Positif'=>'1','Negatif'=>'2']; 
				echo radio_keyval_simple('selbrain9',$BRAIN_9,$array_item,'');
				?></td>
    </tr>
   	 <tr>
      <td>Pupil</td>
      <td><?php
    $array_item = [ 'Isokor' => '1', 'Anisokor' => '2', 'Midriasis' => '3', 'Miosis' => '4' ];
    echo checkbox_lain( 'selbrain10', $BRAIN_10, $array_item, '255', '', '30' )
    ?></td>
			  <td>Tremor</td>
      <td><?=radio_ya_tidak_1('selbrain15',$BRAIN_15,'')?></td>
    </tr>
		 <tr>
     
      <td>Kaku Kuduk</td>
      <td><?=radio_ya_tidak_1('selbrain16',$BRAIN_16,'')?></td>
			  <td>Kejang</td>
      <td><?php 
        $array_item=['0'=>'Tidak','1'=>'Ya, Frekuensi']; 
        echo radio_with_text('brain17',$BRAIN_17,$array_item,''); ?></td>
    </tr>
		 <tr>
     
      <td>Kesemutan</td>
      <td><?php 
        $array_item=['0'=>'Tidak','1'=>'Ya, Lokasi']; 
        echo radio_with_text('brain18',$BRAIN_18,$array_item,''); ?></td>
    </tr>
</table>