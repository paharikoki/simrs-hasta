<div class="row borders-bottom">
<form id="addform" name="addform" method="post" action="<?=base_url()?>laboratorium/save_addorderlab">
<table class="table table-bordered table-stripped table-hover" id="data_add" width="100%">                                    
<thead>
<tr class="bg-gradient-lightblue">
<th width="5%"><input type="checkbox" name="check_all" id="check_all" class="simple"></th>
<th width="30%">Nama Tindakan</th>
<th width="5%">Qty</th>
<th width="10%">Tarif</th>
<th width="30%">Dokter</th>
<th width="20%">Catatan</th>
</tr>
</thead>

<tbody>
<?php
$qlab = $this->db->query("select * from v_tarif_lab order by NAMA_TARIF asc");
foreach ($qlab->getResultArray() as $rlab) :
?>

<tr>
<td><input type="checkbox" name="check[]" id="check" class="simple required" value="<?=$rlab['ID']?>"></d>
<td><?=$rlab['NAMA_TARIF']?></td>
<td><select name="selqty_<?=$rlab['ID']?>" id="selqty">
<?php
for ($i=1;$i<=10;$i++) :
echo '<option value="'.$i.'">'.$i.'</option>';
endfor;
?></select></td>
<td><?=numformat($this->simrs->get_tarif_nominal($rlab['ID'],$idkelompok_pasien))?>  </td>
<td>
<?php 
    $q = $this->mapp->qdokter(0);
		echo '<select name="seldokter_'.$rlab['ID'].'" id="seldokter_'.$rlab['ID'].'" class="select2 form-control form-control-sm">';
		echo '<option value="">[ Pilih Dokter ]</option>';

		foreach ($q->getResultArray() as $rd) {
			$sel = ($rd['ID'] == @$res_order[0]['KDDOKTER']) ? ' selected="selected"' : '';
			echo '<option value="' . $rd['ID'] . '"' . $sel . '>' . $rd['fullname'] . '</option>';
		}
		echo '</select>'; 
    ?>
</td>
<td>
    <input type="text" name="txtCatatan_add_<?=$rlab['ID']?>" id="txtCatatan_add_<?=$rlab['ID']?>" value="" class="form-control form-control-sm"  maxlength="250"></td>
</tr>
<?php
endforeach;
?>

</tbody>
</table>
  <?php
    echo hidden_('txtidxpasien',$this->request->getGet('idp'));
    echo hidden_('txtidxdaftar',$this->request->getGet('idx'));
    echo hidden_('txtjenis_layanan',$this->request->getGet('s'));
    echo hidden_('txtkdcarabayar',@$kdcarabayar);
    echo hidden_('txtkdpoly',@$kdpoly);
    echo hidden_('txtidruang',@$idkamar);
    echo hidden_('txtnott',@$nott);
    echo hidden_('txtkhash',$this->request->getGet('khash'));
    echo hidden_('txtkelas',@$kelas);

  ?>
  <input type="submit" name="save" value="Simpan" class="btn btn-sm btn-primary" id="btnadd_order">

</form>
</div>