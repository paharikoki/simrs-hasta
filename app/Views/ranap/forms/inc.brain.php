<table width="100%" class="table table-bordered table-hover">
    <tr>
      <td colspan="4"><strong>Brain (B3)</strong></td>
    </tr>
    <tr>
      <td width="15%">GCS</td>
      <td width="35%"><?=text_('txtbrain1',$BRAIN_1,'10','','[GCS]')?></td>
      <td width="15%">Kesadaran</td>
      <td width="35%"><?php
	 $array_item = [ 'compos mentis' => 'compos mentis', 'apatis' => 'apatis', 'delirium' => 'delirium', 'coma' => 'coma' ];
  
    echo checkbox_lain( 'selbrain2', $BRAIN_2, $array_item, '255', '', '20' );
    ?></td>
    </tr>
    <tr>
      <td>Reflek Fisiologis</td>
      <td><?php
     $array_item = [ 'Patella' => '1', 'Tricep' => '2', 'Bicep' => '3'];
    echo checkbox_lain( 'selbrain3', $BRAIN_3, $array_item, '255', '', '20' );
    ?></td>
      <td>Reflek Patologis</td>
      <td><?php
     $array_item = [ 'Babinzsky' => '1', 'Budzinsky' => '2', 'Kernig' => '3', 'Tidak Ada' => '4'];
    echo checkbox_lain( 'selbrain4', $BRAIN_4, $array_item, '255', '', '20' );
    ?></td>
    </tr>
    <tr>
      <td>Hemiparase / paraparese</td>
      <td><?php 
        $array_item=['0'=>'Tidak','1'=>'Ya, Jelaskan']; 
        echo radio_with_text('brain5',$BRAIN_5,$array_item,''); ?></td>
      <td>Hemiplegi/paraplegi</td>
      <td><?php 
        $array_item=['0'=>'Tidak','1'=>'Ya, Jelaskan']; 
        echo radio_with_text('brain6',$BRAIN_6,$array_item,''); ?></td>
    </tr>
    <tr>
      <td>Gangguan Tidur</td>
      <td><?php 
        $array_item=['0'=>'Tidak','1'=>'Ya, Jelaskan']; 
        echo radio_with_text('brain7',$BRAIN_7,$array_item,''); ?></td>
      <td>Kontak Mata</td>
      <td><?php 
        $array_item=['0'=>'Tidak','1'=>'Ya, Jelaskan']; 
        echo radio_with_text('brain8',$BRAIN_8,$array_item,''); ?></td>
    </tr>
		 <tr>
      <td>Reflek Cahaya</td>
      <td><?php
				 $array_item=['Positif'=>'1','Negatif'=>'2']; 
				echo radio_keyval_simple('selbrain9',$BRAIN_9,$array_item,'');
				?></td>
      <td>Pupil</td>
      <td><?php
    $array_item = [ 'Isokor' => '1', 'Anisokor' => '2', 'Midriasis' => '3', 'Miosis' => '4' ];
    echo checkbox_lain( 'selbrain10', $BRAIN_10, $array_item, '255', '', '30' )
    ?></td>
    </tr>
		 <tr>
      <td>Gangguan Penciuman</td>
      <td><?=radio_ya_tidak_1('selbrain11',$BRAIN_11,'')?></td>
      <td>Gangguan Pendengaran</td>
      <td><?=radio_ya_tidak_1('selbrain12',$BRAIN_12,'')?></td>
    </tr>
		 <tr>
      <td>Gangguan Bicara</td>
      <td><?=radio_ya_tidak_1('selbrain13',$BRAIN_13,'')?></td>
      <td>Gangguan Menelan</td>
      <td><?=radio_ya_tidak_1('selbrain14',$BRAIN_14,'')?></td>
    </tr>
		 <tr>
      <td>Tremor</td>
      <td><?=radio_ya_tidak_1('selbrain15',$BRAIN_15,'')?></td>
      <td>Kaku Kuduk</td>
      <td><?=radio_ya_tidak_1('selbrain16',$BRAIN_16,'')?></td>
    </tr>
		 <tr>
      <td>Kejang</td>
      <td><?php 
        $array_item=['0'=>'Tidak','1'=>'Ya, Frekuensi']; 
        echo radio_with_text('brain17',$BRAIN_17,$array_item,''); ?></td>
      <td>Kesemutan</td>
      <td><?php 
        $array_item=['0'=>'Tidak','1'=>'Ya, Lokasi']; 
        echo radio_with_text('brain18',$BRAIN_18,$array_item,''); ?></td>
    </tr>
</table>