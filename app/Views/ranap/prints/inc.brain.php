<table border="1" cellpadding="2" cellspacing="0" class="font11" width="100%">
    <tr>
      <td colspan="4"><strong>Brain (B3)</strong></td>
    </tr>
    <tr>
      <td width="15%">GCS</td>
      <td width="35%"><?=$BRAIN_1?></td>
      <td width="15%">Kesadaran</td>
      <td width="35%"><?php
	 $array_item = [ 'compos mentis' => 'compos mentis', 'apatis' => 'apatis', 'delirium' => 'delirium', 'coma' => 'coma' ];
   echo extract_checkbox_val($BRAIN_2,$array_item);
   
    ?></td>
    </tr>
    <tr>
      <td>Reflek Fisiologis</td>
      <td><?php
     $array_item = [ 'Patella' => '1', 'Tricep' => '2', 'Bicep' => '3'];
     echo extract_checkbox_val($BRAIN_3,$array_item);
    ?></td>
      <td>Reflek Patologis</td>
      <td><?php
    $array_item = [ 'Babinzsky' => '1', 'Budzinsky' => '2', 'Kernig' => '3', 'Tidak Ada' => '4'];
    //  $BRAIN_4 = '1#Lain-lain|Tidak Ada';
    //  $_arr = explode('#',$BRAIN_4);
    //  echo 'hitung '.count($_arr);
     echo extract_checkbox_val($BRAIN_4,$array_item);
     
    ?></td>
    </tr>
    <tr>
      <td>Hemiparase / paraparese</td>
      <td><?php 
        echo str_replace(['0','1|'],['Tidak','Ya, Jelaskan : '],$BRAIN_5);
        ?></td>
      <td>Hemiplegi/paraplegi</td>
      <td><?php 
  
        echo str_replace(['0','1|'],['Tidak','Ya, Jelaskan : '],$BRAIN_6);
        ?></td>
    </tr>
    <tr>
      <td>Gangguan Tidur</td>
      <td><?php 
        echo str_replace(['0','1|'],['Tidak','Ya, Jelaskan : '],$BRAIN_7);
         ?></td>
      <td>Kontak Mata</td>
      <td><?php 
        echo str_replace(['0','1|'],['Tidak','Ya, Jelaskan : '],$BRAIN_8);
        ?></td>
    </tr>
		 <tr>
      <td>Reflek Cahaya</td>
      <td><?php
				 $array_item=['Positif'=>'1','Negatif'=>'2']; 
        echo  extract_radio_single_1($BRAIN_9, $array_item);
				?></td>
      <td>Pupil</td>
      <td><?php
    $array_item = [ 'Isokor' => '1', 'Anisokor' => '2', 'Midriasis' => '3', 'Miosis' => '4' ];
    echo extract_checkbox_val($BRAIN_10,$array_item);
    ?></td>
    </tr>
		 <tr>
      <td>Gangguan Penciuman</td>
      <td><?=yesno($BRAIN_11)?></td>
      <td>Gangguan Pendengaran</td>
      <td><?=yesno($BRAIN_12)?></td>
    </tr>
		 <tr>
      <td>Gangguan Bicara</td>
      <td><?=yesno($BRAIN_13)?></td>
      <td>Gangguan Menelan</td>
      <td><?=yesno($BRAIN_14)?></td>
    </tr>
		 <tr>
      <td>Tremor</td>
      <td><?=yesno($BRAIN_15)?></td>
      <td>Kaku Kuduk</td>
      <td><?=yesno($BRAIN_16)?></td>
    </tr>
		 <tr>
      <td>Kejang</td>
      <td><?php 
        echo str_replace(['0','1|'],['Tidak','Ya, Frekuensi : '],$BRAIN_17); ?></td>
      <td>Kesemutan</td>
      <td><?php 
        echo str_replace(['0','1|'],['Tidak','Ya, Lokasi : '],$BRAIN_18);
         ?></td>
    </tr>
</table>