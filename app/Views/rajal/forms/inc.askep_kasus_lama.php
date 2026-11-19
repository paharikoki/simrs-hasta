   
<table class="table table-bordered table-hover" width="100%">
<tr>
      <td  class="bg-teal"><strong>ASESMEN</strong></td>
    </tr>
    <tr>
      <td ><strong>Diagnosis Keperawatan</strong></td>
    </tr>
			<tr>
       
			<td  valign="top">
            <?php $i =1;

$qh = $this->mrajal->get_diagnosakep();

if ($qh->getNumRows() > 0 ) { 
?>
<table width="100%" class="display sortable table-bordered table-hover table-striped" id="listdata_askep">
  
  <thead class="bg-cyan">
    <tr>
      <th width="5%">No</th>
      <th width="50%">Nama Diagnosis</th>
      <th width="35%">Kategori</th>
	
    </tr>
    </thead>
    <tbody>
   <?php foreach ($qh->getResultArray() as $rh) { 
     $_arrk = explode("#",@$id_diagnosis); 
	
     $sel = (in_array($rh['KODE'],$_arrk,true))?' checked':'';
    ?>
    <tr>
      <td width="5%"><?=$i?></td>
      <td  width="50%"> <label class="checkbox-inline font-weight-normal">
      <input type="checkbox" name="askep_diagnosis[]" id="askep_diagnosis" class="text required" value="<?=trim($rh['KODE'])?>" <?=$sel?>> <?=$rh['NAMA_DIAGNOSIS']?></label></td>
      <td><?=$rh['NAMAKATEGORI']?></td>
	
    </tr>
    <?php $i++; } ?>
   </tbody>
</table> 
<?php } ?>
			</td>
    </tr>
		</table>
