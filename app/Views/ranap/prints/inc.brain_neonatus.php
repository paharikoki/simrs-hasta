<table border="1" cellpadding="2" cellspacing="0" class="font11" width="100%">
    <tr>
      <td colspan="4"><strong>Brain (B3)</strong></td>
    </tr>
    <tr>
      <td width="15%">A / S</td>
      <td width="35%"><?=$BRAIN_1?></td>
      <td width="15%">Kesadaran</td>
      <td width="35%"><?php
	 $array_item = [ 'compos mentis' => 'compos mentis', 'apatis' => 'apatis', 'delirium' => 'delirium', 'coma' => 'coma' ];
  	echo extract_checkbox_val($BRAIN_2,$array_item);
    ?></td>
    </tr>
    <tr>
      <td>Reflek Fisiologis Bayi</td>
      <td><?php
     $array_item = [ 'Swalowing' => '1', 'Rooting' => '2', 'Sucking' => '3'];
				echo extract_checkbox_val($BRAIN_3,$array_item);
 
    ?></td>
       <td>Hemiparase / paraparese</td>
      <td><?php 
     	 echo str_replace(['0','1|'],['Tidak','Ya, Jelaskan : '],$BRAIN_5);
       ?></td>
   
    </tr>
    <tr>
       <td>Hemiplegi/paraplegi</td>
      <td><?php 
				 echo str_replace(['0','1|'],['Tidak','Ya, Jelaskan : '],$BRAIN_6);
         ?></td>
			  <td>Reflek Cahaya</td>
      <td><?php
				 $array_item=['Positif'=>'1','Negatif'=>'2']; 
					echo  extract_radio_single_1($BRAIN_9, $array_item);
				
				?></td>
    </tr>
   	 <tr>
      <td>Pupil</td>
      <td><?php
    $array_item = [ 'Isokor' => '1', 'Anisokor' => '2', 'Midriasis' => '3', 'Miosis' => '4' ];
		echo extract_checkbox_val($BRAIN_10,$array_item);
    
    ?></td>
			  <td>Tremor</td>
      <td><?=yesno($BRAIN_15)?></td>
    </tr>
		 <tr>
     
      <td>Kaku Kuduk</td>
      <td><?=yesno($BRAIN_16)?></td>
			  <td>Kejang</td>
      <td><?php 
				echo str_replace(['0','1|'],['Tidak','Ya, Frekuensi : '],$BRAIN_17);
         ?></td>
    </tr>
		 <tr>
     
      <td>Kesemutan</td>
      <td><?php 
				 echo str_replace(['0','1|'],['Tidak','Ya, Lokasi : '],$BRAIN_18);
         ?></td>
    </tr>
</table>