<table width="100%" border="0" class="table table-hover table-bordered">
  <tbody>
    <tr>
      <td width="20%">Tanggal Diet</td>
      <td>  <?=text_datetime('txttgl1',date_empty_1970($TGL_INPUT),'20','col-4','[Tanggal Input]')?>
    
        </td>
    </tr>
    
    <tr>
      <td width="20%">Diet</td>
      <td><?=textarea_('txtdiet',$DIET,'200','required','[Diet]')?></td>
    </tr>
    <tr>
      <td width="20%">Bentuk Makan</td>
      <td><?=textarea_('txtbentuk',$BENTUK_MAKAN,'100','required','[Bentuk Makan]')?></td> 
    </tr>
   <?php if ($this->request->getGet('mod') && $this->request->getGet('mod')=='edit_gizi') { ?>
 <tr><td width="20%">Shift</td><td> <select name="selshift" id="selshift" class="required form-control form-control-sm col-4">
                <option value=""> [ Pilih ]</option>
 <?php
 $qshift = $this->simrs->shift_jaga();
 foreach($qshift as $key=>$val):
 $sel = ($SHIFT==$val)?' selected':'';
 echo '<option value="'.$val.'"'.$sel.'>'.$key.'</option>';
 endforeach;
 ?>
 </select></td></tr>
 
 <?php } else { ?>
 <tr><td width="20%">Shift</td><td> 
 <?php
 $qshift = $this->simrs->shift_jaga();
 foreach($qshift as $key=>$val):
 $sel = ($SHIFT==$val)?' selected':'';
 echo '<label class="checkbox-inline font-weight-normal"> <input name="selshift[]" class="required " type="checkbox" value="'.$val.'"'.$sel.'> '.$key.'</label> &nbsp;';
 endforeach;
 ?>
 </td></tr>
 <?php } ?>
    
    </tr>
  </tbody>
</table>