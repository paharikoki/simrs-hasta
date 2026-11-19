<tr valign="top">
  <td>Sumber Informasi</td>
  <td><input type="checkbox" class="simple" value="1" name="selauto_anamnesis" id="selauto_anamnesis" <?php if(@$auto_anamnesis==1) echo'checked="checked"';  else echo''; ?>>
      Auto Anamnesis <br>
      <input type="checkbox" class="simple" value="1" name="selhetero_anamnesis" id="selhetero_anamnesis" <?php if(@$hetero_anamnesis==1) echo'checked="checked"';  else echo''; ?>>
      Hetero Anamnesis dari : 
      <?=@$HETERO_ANAMNESIS_DARI?> <br>
      Hubungan : 
      <?=@$HETERO_ANAMNESIS_HUBUNGAN?>
  </td>
</tr>