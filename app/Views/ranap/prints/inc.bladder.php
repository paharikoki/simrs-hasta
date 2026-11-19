<table border="1" cellpadding="2" cellspacing="0" class="font11" width="100%">
    <tr>
      <td colspan="4"><strong>Bladder (B4)</strong></td>
    </tr>
    <tr>
      <td width="15%">Kesulitan BAK</td>
      <td width="35%"><?php 
       
        echo str_replace(['0','1|'],['Tidak','Ya, Jelaskan : '],$BLADDER_1);
       ?></td>
      <td width="15%">Alat Bantu BAK</td>
      <td width="35%"><?php 
        echo str_replace(['0','1|'],['Tidak','Ya, Jelaskan : '],$BLADDER_2);
         ?></td>
    </tr>
    <tr>
      <td>Kandung Kemih</td>
      <td><?php
				 $array_item=['Tidak Ada Kelainan'=>'0','Dilatasi'=>'1','Nyeri Tekan'=>'2']; 
         echo extract_radio_single_1($BLADDER_3, $array_item);
			
				?></td>
      <td>Produksi Urin</td>
      <td><?=$BLADDER_4?> cc/hari</td>
    </tr>
    <tr>
      <td>Warna Urin</td>
      <td><?=$BLADDER_5?></td>
      <td></td>
      <td>&nbsp;</td>
    </tr>
  
</table>