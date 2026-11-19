<table width="100%" class="table table-bordered table-hover">
    <tr>
      <td colspan="4"><strong>Endokrin</strong></td>
    </tr>
    <tr>
      <td width="15%">Pembesaran Tiroid</td>
      <td width="35%"><?=radio_ya_tidak_1('selendokrin1',$ENDOKRIN_1,'')?></td>
      <td width="15%">Hipoglikemi</td>
      <td width="35%"><?=radio_ya_tidak_1('selendokrin2',$ENDOKRIN_2,'')?></td>
    </tr>
	  <tr>
      <td width="15%">Pembesaran Limfe</td>
      <td width="35%"><?=radio_ya_tidak_1('selendokrin3',$ENDOKRIN_3,'')?></td>
      <td width="15%">Hiperglikemi</td>
      <td width="35%"><?=radio_ya_tidak_1('selendokrin4',$ENDOKRIN_4,'')?></td>
    </tr>
  
  
</table>
<table width="100%" class="table table-bordered table-hover">
    <tr>
      <td colspan="4"><strong>Personal Hygiene di Rumah</strong></td>
    </tr>
    <tr>
      <td width="15%">Mandi</td>
      <td width="35%"><?=text_('txthygiene1',$HYGIENE_1,'5','','[Mandi]')?> x/hari</td>
      <td width="15%">Ganti Pakaian</td>
      <td width="35%"><?=text_('txthygiene2',$HYGIENE_2,'5','','[Ganti Pakaian]')?> x/hari</td>
    </tr>
	 <tr>
     <td>Sikat Gigi</td>
     <td><?=text_('txthygiene3',$HYGIENE_3,'5','','[Sikat Gigi]')?> x/hari</td>
     <td>Memotong Kuku</td>
     <td><?=text_('txthygiene4',$HYGIENE_4,'5','','[Memotong Kuku]')?> x/minggu</td>
  </tr>
	 <tr>
      <td>Keramas</td>
      <td><?=text_('txthygiene5',$HYGIENE_5,'5','','[Keramas]')?> x/minggu</td>
      <td>Genetelia</td>
      <td><?php
				$array_item = ['Bersih'=>'1','Kotor'=>'2'];
				echo radio_keyval_simple('selhygiene6',$HYGIENE_6,$array_item,'');
				?></td>
  </tr>
  
  
</table>