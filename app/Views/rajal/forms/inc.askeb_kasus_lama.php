   
<table class="table table-bordered table-hover" width="100%">
    <tr>
      <td colspan="2"><strong>Diagnosis, Intervensi dan Implementasi Kebidanan</strong></td>
    </tr>
			<tr>
        <td width="15%">Diagnosis</td>
			<td width="85%" valign="top">
            <?php $i =1;

$qh = $this->mrajal->get_diagnosakeb();

if ($qh->getNumRows() > 0 ) { 
?>
<table width="100%" class="table table-bordered table-hover table-striped" id="listdata_askep">
  
  <thead>
    <tr class="bg-cyan">
      <th width="5%">No</th>
      <th width="95%">Nama Diagnosis</th>
     
    </tr>
    </thead>
    <tbody>
   <?php foreach ($qh->getResultArray() as $rh) { 
     $_arrk = explode("#",@$id_diagnosis); 
	
     $sel = (in_array($rh['KODE'],$_arrk,true))?' checked':'';
    ?>
    <tr>
      <td><?=$i?></td>
      <td><label class="checkbox-inline font-weight-normal">
      <input type="checkbox" name="askep_diagnosis[]" id="askep_diagnosis" class="text required" value="<?=trim($rh['KODE'])?>" <?=$sel?>> <?=$rh['NAMA_DIAGNOSIS']?></label></td>
     
    </tr>
    <?php $i++; } ?>
   </tbody>
</table> 
<?php } ?>
<?=textarea_('txtdiagnosis_keb',$DIAGNOSIS_KEB,'300','','[Diagnosis Kebidanan]')?>
			</td>
    </tr>
		</table>
