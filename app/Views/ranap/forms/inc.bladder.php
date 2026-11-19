<table width="100%" class="table table-bordered table-hover">
    <tr>
      <td colspan="4"><strong>Bladder (B4)</strong></td>
    </tr>
    <tr>
      <td width="15%">Kesulitan BAK</td>
      <td width="35%"><?php 
        $array_item=['0'=>'Tidak','1'=>'Ya, Jelaskan']; 
        echo radio_with_text('bladder1',$BLADDER_1,$array_item,''); ?></td>
      <td width="15%">Alat Bantu BAK</td>
      <td width="35%"><?php 
        $array_item=['0'=>'Tidak','1'=>'Ya, Jelaskan']; 
        echo radio_with_text('bladder2',$BLADDER_2,$array_item,''); ?></td>
    </tr>
    <tr>
      <td>Kandung Kemih</td>
      <td><?php
				 $array_item=['Tidak Ada Kelainan'=>'0','Dilatasi'=>'1','Nyeri Tekan'=>'2']; 
				echo radio_keyval_simple('selbladder3',$BLADDER_3,$array_item,'');
			
				?></td>
      <td>Produksi Urin</td>
      <td><?=text_('txtbladder4',$BLADDER_4,'100','','[Produksi Urin]')?> cc/hari</td>
    </tr>
    <tr>
      <td>Warna Urin</td>
      <td><?=text_('txtbladder5',$BLADDER_5,'100','','[Warna Urin]')?></td>
      <td></td>
      <td>&nbsp;</td>
    </tr>
  
</table>