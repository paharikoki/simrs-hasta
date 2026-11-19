<table width="100%" class="table table-bordered table-hover">
    <tr>
      <td colspan="4"><strong>Bone (B6)</strong></td>
    </tr>
    <tr>
      <td width="15%">Gerak Sendi</td>
      <td width="35%"><?php
				$array_item =['Bebas'=>'1','Terbatas'=>'0'];
				echo radio_keyval('selbone1',$BONE_1,$array_item,'');
				?></td>
      <td width="15%">Otot</td>
      <td width="35%"><?php
				$array_item =['Atropi'=>'1','Nyeri'=>'2','Tidak ada kelainan'=>'3'];
				echo radio_keyval('selbone2',$BONE_2,$array_item,'required');
				?></td>
    </tr>
    <tr>
      <td>Kekuatan Otot</td>
      <td>
        <table class="table table-bordered table-hover" width="100%">
          <tr>
            <td width="50%">Kiri Atas : <?=text_('txtbone3',$BONE_3,'100','','[Kiri Atas]')?></td>
            <td width="50%">Kanan Atas : <?=text_('txtbone3_1',$BONE_3_1,'100','','[Kanan Atas]')?></td>
          </tr>
          <tr>
            <td>Kiri Bawah : <?=text_('txtbone3_2',$BONE_3_2,'100','','[Kiri Bawah]')?></td>
            <td>Kanan Bawah : <?=text_('txtbone3_3',$BONE_3_3,'100','','[Kanan Bawah]')?> </td>
          </tr>
        </table>  
       </td>
      <td>Kulit</td>
      <td><?php
				$array_item =['Ikterik'=>'1','Hiperpigmen'=>'2','Tidak ada kelainan'=>'3','Sianosis'=>'4','Pucat'=>'5','Kemerahan'=>'6'];
				echo radio_keyval('selbone4',$BONE_4,$array_item,'required');
				?></td>
    </tr>
    <tr>
      <td>Integritas Kulit</td>
      <td><?php
				$array_item = ['Baik'=>'1','Kering'=>'2','Lecet'=>'3'];
				echo radio_keyval_simple('selbone5',$BONE_5,$array_item,'');
				?></td>
      <td>Luka Kronis</td>
      <td><?php 
        $array_item=['0'=>'Tidak','1'=>'Ya, Jelaskan']; 
        echo radio_with_text('bone6',$BONE_6,$array_item,''); ?></td>
    </tr>
	 <tr>
      <td>Riwayat Luka Dekubitus</td>
      <td><?php 
        $array_item=['0'=>'Tidak','1'=>'Ya, Jelaskan']; 
        echo radio_with_text('bone7',$BONE_7,$array_item,''); ?></td>
      <td>Luka Operasi</td>
      <td><?php 
        $array_item=['0'=>'Tidak','1'=>'Ya, Jelaskan']; 
        echo radio_with_text('bone8',$BONE_8,$array_item,''); ?></td>
  </tr>
	 <tr>
      <td>Terpasang Drain</td>
      <td><?php 
        $array_item=['0'=>'Tidak','1'=>'Ya, Jelaskan']; 
        echo radio_with_text('bone9',$BONE_9,$array_item,''); ?></td>
      <td>Turgor</td>
      <td><?php
					$array_item = ['Baik'=>'1','Sedang'=>'2','Buruk'=>'3'];
				echo radio_keyval_simple('selbone10',$BONE_10,$array_item,'');
				?></td>
  </tr>
	
  
</table>