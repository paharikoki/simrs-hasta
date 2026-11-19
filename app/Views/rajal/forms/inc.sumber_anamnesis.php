
<tr>
  <td width="15%">Sumber Informasi</td>
  <td><div class="row">
          <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2">
          <label class="checkbox-inline font-weight-normal"><input type="checkbox" class="simple" value="1" name="selauto_anamnesis" id="selauto_anamnesis" <?php if(@$auto_anamnesis==1) echo'checked="checked"';  else echo''; ?>>
      Auto Anamnesis</label>
          </div>

    <div class="col-xs-6 col-sm-6 col-md-6 col-lg-6">
      <label class="checkbox-inline font-weight-normal"><input type="checkbox" class="simple" value="1" name="selhetero_anamnesis" id="selhetero_anamnesis" <?php if(@$hetero_anamnesis==1) echo'checked="checked"';  else echo''; ?>>
      Hetero Anamnesis dari</label>
       <?=text_('txthetero_dari', @$HETERO_ANAMNESIS_DARI, '100', '', '[ Hetero Anamnesis dari ]')?>
     
    </div>
    <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4">
      <label class="font-weight-normal">Hubungan :</label> 
      <?=text_('txthetero_hubungan', @$HETERO_ANAMNESIS_HUBUNGAN, '100', '', '[ Hubungan ]')?>
      </div>
    </div>
    </td>
</tr>
