
<table class="table table-bordered table-hover">
	<tr>
		<td><strong><u>PEMBERIAN OBAT / INFUS</u></strong> &nbsp;
<?=btn_custom_small('btnadd_row','Add','btn btn-info btn-sm mt-2 mb-2','<i class="fa fa-plus"></i>')?>		

		</td>
	</tr>
	<tr>
	<td>
		<table width="100%" class="table table-bordered table-hover"  id="obatTable">
			<tr>
				<td width="4%">&nbsp;</td>
				<td width="46%">Nama Obat / Cairan</td>
				<td width="10%">Jumlah</td>
				<td width="10%">Signa</td>
				<td width="10%">Rute</td>
        <td width="10%">Waktu / Jam</td>
				<td width="10%">Subtotal</td>
			</tr>
				<tbody id="add_new_row">
			<?php
			$btn_minus = $open_div=$closed_div=''; $btn_del=''; $total_harga = 0;
			$arr_rute = rute_obat();
			$arr_rute = rute_obat();
				$qtot = $this->mrajal->terapi_obat1($idp,$idx,$khash);
                $total = $qtot->getNumRows();
                 $btn_minus =1;   $i=0;
            if ($total > 0 && $this->request->getGet('mod') && $this->request->getGet('mod')=='edit_resep') {
				
				foreach ($qtot->getResultArray() as $row ) {
				  $j = $i+1;
					$TGL_RESEP = datenow();
					$IDDEPO = $row['IDDEPO'];
					$ITERASI = $row['ITERASI'];
					$total_harga = $total_harga + parseEuropeanNumber($row['SUBTOTAL']);
					$KETERANGAN = $row['KETERANGAN'];
					$CREATED_BY = session()->get('idp');
					$noresep_1 = $row['NORESEP'];
				if ($j > 1) {
						$btn_del = '<button type="button" class="btn btn-danger btn-xs btnhapus_el" data-id="' . $j . '">
          <i class="fa fa-times"></i>
        </button>';
					} else {
						$btn_del = '';
					}
					if ($j >= 1) {
						$btn_minus = $j;
					
					} 
					//echo $open_div;
					
			?>
			<tr>
			  <td width="4%"><?=$btn_minus?>. <?=$btn_del?> </td>
				<td width="46%"><input type="text" name="txtobat_nama_<?=$j?>" id="txtobat_nama_<?=$j?>" class="form-control-sm form-control" value="<?=$row['NAMA_OBAT']?>" placeholder="[Input Min 3 Char]">
				<input type="hidden" name="txtobat_kode_<?=$j?>" id="txtobat_kode_<?=$j?>" class="form-control-sm form-control" value="<?=$row['KODE_OBAT']?>">
					<div class="form-row mt-2">
						<div class="col-4">
						
							<input type="text" name="txtprodusen_<?=$j?>" id="txtprodusen_<?=$j?>" class="form-control-sm form-control" value="<?=$row['PRODUSEN']?>" placeholder="Produsen" readonly>
						</div>
						<div class="col-4">
							<input type="text" name="txtstok_<?=$j?>" id="txtstok_<?=$j?>" class="form-control-sm form-control" value="<?=$row['STOK']?>" placeholder="Stok" readonly>
						</div>
						<div class="col-4">
							<input type="text" name="txtharga_<?=$j?>" id="txtharga_<?=$j?>" class="form-control-sm form-control" value="<?=$row['HARGA']?>" placeholder="Harga" readonly>
						</div>
					</div>
				</td>
        <td width="10%"><input type="number" min="0" max="200" name="txtobat_jumlah_<?=$j?>" id="txtobat_jumlah_<?=$j?>" class="form-control-sm form-control" value="<?=$row['JUMLAH']?>"></td>
				<td width="10%"><input type="text" name="txtobat_signa_<?=$j?>" id="txtobat_signa_<?=$j?>" class="form-control-sm form-control" value="<?=$row['SIGNA']?>"></td>
				<td width="10%">
                <!-- <input type="text" name="txtobat_rute_<?=$j?>" id="txtobat_rute_<?=$j?>" class="form-control-sm form-control" value="<?=$row['RUTE']?>">--> 
                <select name="txtobat_rute_<?=$j?>" id="txtobat_rute_<?=$j?>" class="select2 form-control-sm form-control">
                <option value="">[ Pilih ]</option>
				<?php
				foreach($arr_rute as $val) :
				$sel = ($val==@$row['RUTE'])?' selected':'';
				echo '<option value="'.$val.'"'.$sel.'>'.$val.'</option>';
				endforeach;
				?>
                </select>
                </td>
               <td width="10%"><input type="text" name="txtobat_waktu_<?=$j?>" id="txtobat_waktu_<?=$j?>" class="form-control-sm form-control" value="<?=@$row['WAKTU']?>"></td>
							<td width="10%"><input type="text" name="txtsubtotal_<?=$j?>" id="txtsubtotal_<?=$j?>" class="form-control-sm form-control" value="<?=$row['SUBTOTAL'] ?>" readonly></td>
			</tr>

	
      
		<?php  $i++; }  ?>
		</tbody>
			<tr>
		    <td colspan="6" align="right" class="text-bold">Total</td>
				<td width="10%"><input type="text" name="txttotal_harga" id="txttotal_harga" class="form-control-sm form-control" value="<?=number_format($total_harga, 2, ',', '.') ?>"  readonly></td>
			</tr>	
		
			</table>
			<?php
		 } else { 
			$j = $i+1;
			$TGL_RESEP = datenow();
			$IDDEPO = 2;
			$CREATED_BY = session()->get('idp');
			$KETERANGAN = '';
			$ITERASI = '';
		  $noresep_1 = '';
			?>
      <tr>
			  <td width="4%">1.</td>
				<td width="46%"><input type="text" name="txtobat_nama_1" id="txtobat_nama_1" class="form-control-sm form-control" value="" placeholder="[Input Min 3 Char]">
        	<input type="hidden" name="txtobat_kode_1" id="txtobat_kode_1" class="form-control-sm form-control" value="">
					<div class="form-row mt-2">
						<div class="col-4">
							<input type="text" name="txtprodusen_1" id="txtprodusen_1" class="form-control-sm form-control" value="" placeholder="Produsen" readonly>
						</div>
						<div class="col-4">
							<input type="text" name="txtstok_1" id="txtstok_1" class="form-control-sm form-control" value="" placeholder="Stok" readonly>
						</div>
						<div class="col-4">
							<input type="text" name="txtharga_1" id="txtharga_1" class="form-control-sm form-control" value="" placeholder="Harga" readonly>
						</div>
					</div>
				</td>
        <td width="10%"><input type="number" min="0" max="200" name="txtobat_jumlah_1" id="txtobat_jumlah_1" class="form-control-sm form-control" value="1"></td>
				<td width="10%"><input type="text" name="txtobat_signa_1" id="txtobat_signa_1" class="form-control-sm form-control" value=""></td>
				<td width="10%">
					<!-- <input type="text" name="txtobat_rute_1" id="txtobat_rute_1" class="form-control-sm form-control" value="">-->
					<select name="txtobat_rute_1" id="txtobat_rute_1" class="select2 form-control-sm form-control">
						<option value="">[ Pilih ]</option>
						<?php
						
						foreach($arr_rute as $val) :
						$sel = ($val==@$row['RUTE'])?' selected':'';
						echo '<option value="'.$val.'"'.$sel.'>'.$val.'</option>';
						endforeach;
						?>
          </select>
        </td>
        <td width="10%"><input type="text" name="txtobat_waktu_1" id="txtobat_waktu_1" class="form-control-sm form-control" value=""></td>
				<td width="10%"><input type="text" name="txtsubtotal_1" id="txtsubtotal_1" class="form-control-sm form-control" value="" readonly></td>
			</tr>

		
		</tbody>
			<tr>
		    <td colspan="6" align="right" class="text-bold">Total</td>
				<td width="10%"><input type="text" name="txttotal_harga" id="txttotal_harga" class="form-control-sm form-control" value="" readonly></td>
			</tr>	
		
			</table>
			<?php  }
		  if ($total > 0 && $this->request->getGet('mod') && $this->request->getGet('mod')=='edit_resep') {
		?>

		<input type="hidden"  id="jumlah_item_3" name="jumlah_item_3" value="<?=$total?>"/>
    <?php
			}else{
		?>
    <input type="hidden"  id="jumlah_item_3" name="jumlah_item_3" value="1"/>
    <?php
			}
		?>
	</td>
	</tr>
    <tr>
		<td><strong><u>PEMBERIAN OBAT RACIKAN</u></strong> &nbsp;
<a href="javascript:;" id="add_button" onclick="return add_obat_racikan(10);" class="btn btn-info btn-sm">Add</a>
<a href="javascript:;" id="remove_button" onclick="return removeElement_new('obatracikanDiv','jumlah_item_4','add_item_4');" class="btn btn-danger btn-sm">Remove</a> &nbsp;

		</td>
	</tr>	
	<?php if (session()->get('idprofesi')==4) { ?>
	<tr>
		<td>
		<div class="row match-height">
		<div class="col-md-2">Template Obat Racikan :</div>
	
		<div class="col-md-2"><?=btn_custom_small('btntpl_buat','Buat Template','btn-info','')?></div>
		
		<?php $qtpl = $this->mrajal->tpl_obat_racikan_dokter(session()->get('idp')); 
		if ($qtpl->getNumRows() > 0) { ?>
		<div class="col-md-4"><?php echo $this->simrs->seltpl_obat_dokter(session()->get('idp'), $fsel=''); ?>
		</div>
		
		<div class="col-md-2"><?=btn_custom_small('btntpl_insert','Insert','btn-info','')?></div>
		<?php } ?>
		</div>	
		
		</td>

	</tr>
	<?php } ?>


  <table width="100%" class="table table-bordered table-hover">
		<tr>
			<td width="5%">&nbsp;</td>
			<td width="60%">Nama Racikan</td>
			<td width="15%">Bentuk Racikan</td>
			<td width="10%">Jumlah</td>
			<td width="10%">Signa</td>
		</tr>
	</table>
			<?php
			$btn_minus = $open_div=$closed_div=''; $table_div='';
			
				$qtot = $this->mrajal->terapi_obat_racikan1($idxpasien,$idxdaftar,$khash);
				$total1 = $qtot->getNumRows();
					$btn_minus =1;  $i=0; 
				if ($total1 > 0  && $this->request->getGet('mod')=='edit_resep') {
				foreach ($qtot->getResultArray() as $row ) {
					$TGL_RESEP = $row['TGL_RESEP'];
					$CREATED_BY = $row['CREATED_BY'];
					$IDDEPO = $row['IDDEPO'];
					$ITERASI = $row['ITERASI'];
					$KETERANGAN = $row['KETERANGAN'];
				  $noresep_2 = $row['NORESEP'];	
				  $j = $i+1;
				  if ($j > 1) {
					$table_div = 'id="obatracikanDiv"';
				} else {
					$table_div = '';
				}
					if ($j >= 1) {
						$btn_minus = $j;
						$open_div = ' <div id="add_item_4">';
						$closed_div =  '</div>';
						
						//$table_div = 'id="obatracikanDiv"';
					} 
			?>
			<table width="100%" class="table table-bordered table-hover" <?=$table_div?>>
			<tr>
			  <td width="5%"><?=$btn_minus?>.</td>
				<td width="55%">
				<?=text_('txtobat1_nama_'.$j.'',$row['NAMA_RACIKAN'],'255','form-control form-control-sm','[Nama Racikan]')?>
					<table class="table table-bordered" id="obatitemDiv_<?=$j?>">
						<thead>	
					<tr class="bg-info">
					<th width="55%">Item Obat </th>
					<th width="15%">Dosis </th>
					<th width="20%">Satuan/Catatan</th>
					<th width="10%">&nbsp;</th>
					</tr>
					</thead>	
					<tbody id="addrow_item_racikan_<?=$j?>">
					<?php 
					
					$_nama_item_obat = explode('#',$row['NAMA_OBAT']);
					$_kode_item_obat = explode('#',$row['KODE_OBAT']);
					$_dosis_item_obat = explode('#',$row['JUMLAH_DOSIS']);
					$_satuan_item_obat = explode('#',$row['CATATAN']);
					$_harga_item_obat = explode('#',$row['HARGA']);
					$_produsen_item_obat = explode('#',$row['PRODUSEN']);
					$_stok_item_obat = explode('#',$row['STOK']);
					$_jumlahobat_item = count($_nama_item_obat);
					for ($k=0; $k<$_jumlahobat_item; $k++) {
						$_noitem = $k+1; 
						if ($_noitem==1) {
						$button = '<button type="button" name="btnadd_row_item_racikan_'.$j.'" id="btnadd_row_item_racikan_'.$j.'" class="btn btn-info btn-sm"> <i class="fa fa-plus"></i> </button>';
						} else {
							$button='<button type="button" class="btn btn-danger btn-xs btnhapus_el_item_racikan"
                    data-idracikan="'.$j.'" data-row="'.$_noitem.'">
                <i class="fa fa-times"></i>
            </button>';
						}
					?>
					<tr>
					<td><input type="text" name="txtobat_item_<?=$j?>_<?=$_noitem?>" id="txtobat_item_<?=$j?>_<?=$_noitem?>" class="form-control-sm form-control"  value="<?=@$_nama_item_obat[$k]?>"/> 
					<input type="hidden" name="txtobat_itemkode_<?=$j?>_<?=$_noitem?>" id="txtobat_itemkode_<?=$j?>_<?=$_noitem?>" value="<?=@$_kode_item_obat[$k]?>"/>
						<div class="form-row mt-2">
							<div class="col-4">
								<input type="text" name="txtprodusen_item_<?=$j?>_<?=$_noitem?>" id="txtprodusen_item_<?=$j?>_<?=$_noitem?>" class="form-control-sm form-control" value="<?=@$_produsen_item_obat[$k]?>" placeholder="Produsen" readonly>
							</div>
							<div class="col-4">
								<input type="text" name="txtstok_item_<?=$j?>_<?=$_noitem?>" id="txtstok_item_<?=$j?>_<?=$_noitem?>" class="form-control-sm form-control" value="<?=@$_stok_item_obat[$k]?>" placeholder="Stok" readonly>
							</div>
							<div class="col-4">
								<input type="text" name="txtharga_item_<?=$j?>_<?=$_noitem?>" id="txtharga_item_<?=$j?>_<?=$_noitem?>" class="form-control-sm form-control" value="<?=@$_harga_item_obat[$k]?>" placeholder="Harga" readonly>
							</div>
						</div>
					</td>
					<td><input type="text" name="txtobat_item_dosis_<?=$j?>_<?=$_noitem?>" id="txtobat_item_dosis_<?=$j?>_<?=$_noitem?>" maxlength="6" class="form-control-sm form-control"  value="<?=@$_dosis_item_obat[$k]?>"/></td>
					<td><input type="text" name="txtobat_item_catatan_<?=$j?>_<?=$_noitem?>" id="txtobat_item_catatan_<?=$j?>_<?=$_noitem?>" maxlength="100" class="form-control-sm form-control"  value="<?=@$_satuan_item_obat[$k]?>"/></td>
					<td><?=$button?></td>
					</tr>
					<?php } ?>
					</tbody>
					</table>
					<div id="add_item_5_<?=$j?>"></div> 
					<input type="hidden"  id="jumlah_item_5_<?=$j?>" name="jumlah_item_5_<?=$j?>" value="<?=$_jumlahobat_item?>"/>
				

				</td>
        <td width="20%"><input type="text" name="txtobat1_bentukracikan_<?=$j?>" id="txtobat1_bentukracikan_<?=$j?>" class="form-control-sm form-control" value="<?=$row['BENTUK_RACIKAN']?>"></td>
        <td width="10%"><input type="number" min="0" max="200" name="txtobat1_jumlah_<?=$j?>" id="txtobat1_jumlah_<?=$j?>" class="form-control-sm form-control" value="<?=$row['JUMLAH']?>" maxlength="6"></td>
				<td width="10%"><input type="text" name="txtobat1_signa_<?=$j?>" id="txtobat1_signa_<?=$j?>" class="form-control-sm form-control" value="<?=$row['SIGNA']?>"></td>
				
			</tr>

		</table>
		<?php  $i++; }  echo $open_div.$closed_div; 
		
		}
    else { $TGL_RESEP = datenow();
			$CREATED_BY = session()->get('idp');  $IDDEPO = 2;
		  $noresep_2 = ''; ?>
      <table width="100%" class="table table-bordered table-hover">
				<tr>
			  <td width="5%">1.</td>
				<td width="60%"> 
					<?=text_('txtobat1_nama_1','R1','255','form-control form-control-sm','[Nama Racikan]')?>
					<table class="table table-bordered" id="obatitemDiv_1">
					<thead>	
					<tr class="bg-info">
					<th width="55%">Item Obat </th>
					<th width="15%">Dosis </th>
					<th width="20%">Satuan/Catatan</th>
					<th width="10%">&nbsp;</th>
					</tr>
					</thead>
					<tbody id="addrow_item_racikan_1">
					<tr id="row_item_racikan_1_1">
					<td><input type="text" name="txtobat_item_1_1" id="txtobat_item_1_1" class="form-control-sm form-control"  value=""/> 
					<input type="hidden" name="txtobat_itemkode_1_1" id="txtobat_itemkode_1_1" value=""/>
						<div class="form-row mt-2">
							<div class="col-4">
								<input type="text" name="txtprodusen_item_1_1" id="txtprodusen_item_1_1" class="form-control-sm form-control" value="" placeholder="Produsen" readonly>
							</div>
							<div class="col-4">
								<input type="text" name="txtstok_item_1_1" id="txtstok_item_1_1" class="form-control-sm form-control" value="" placeholder="Stok" readonly>
							</div>
							<div class="col-4">
								<input type="text" name="txtharga_item_1_1" id="txtharga_item_1_1" class="form-control-sm form-control" value="" placeholder="Harga" readonly>
							</div>
						</div>
					</td>
					<td><input type="text" name="txtobat_item_dosis_1_1" id="txtobat_item_dosis_1_1" maxlength="6" class="form-control-sm form-control"  value=""/> </td>
					<td><input type="text" name="txtobat_item_catatan_1_1" id="txtobat_item_catatan_1_1" maxlength="100" class="form-control-sm form-control"  value=""/> </td>
				<td align="center"><button type="button" name="btnadd_row_item_racikan_1" id="btnadd_row_item_racikan_1" class="btn btn-info btn-sm"> <i class="fa fa-plus"></i> </button>
				</td>
					</tr>
					</tbody>
					</table>
					
					<input type="hidden"  id="jumlah_item_5_1" name="jumlah_item_5_1" value="1"/>
				</td>
				<td width="15%"><input type="text" name="txtobat1_bentukracikan_1" id="txtobat1_bentukracikan_1" class="form-control-sm form-control" value=""></td>
        <td width="10%"><input type="number" min="0" max="200" name="txtobat1_jumlah_1" id="txtobat1_jumlah_1" class="form-control-sm form-control" value="" maxlength="6"></td>
				<td width="10%"><input type="text" name="txtobat1_signa_1" id="txtobat1_signa_1" class="form-control-sm form-control" value=""></td>
				
			</tr>

		</table>
        
		<div id="add_item_4"></div>
		<?php  }
		
		if ($total1 > 0 &&  $this->request->getGet('mod')=='edit_resep') {
		?>

      <input type="hidden"  id="jumlah_item_4" name="jumlah_item_4" value="<?=$total1?>"/>
    <?php
			}else{
		?>
      <input type="hidden"  id="jumlah_item_4" name="jumlah_item_4" value="1"/>
		
			
    <?php
			}
		?>
    </td>
    </tr>
</table>
<table width="100%" class="table table-bordered table-hover">
	<tr>
	<td width="10%">Tgl Resep</td>
	<td width="20%"><?php echo  text_datetime('txttgl_resep',@$TGL_RESEP,'20','required','[yyyy-mm-dd HH:ii]'); ?></td>
	<td width="10%">Dokter Peresep</td>
	<td width="25%"><?php echo $this->simrs->get_alldokter_1(@$CREATED_BY,'1','seldokter_resep'); ?>  
	<?php 
		if ($noresep_1!='') { 
			$noresep = $noresep_1;
		} else {
			$noresep = $noresep_2;
		}
	?>
	<input type="hidden" name="txtnoresep" value="<?=$noresep?>"></td>
	<td width="10%">Depo / Apotek Tujuan</td> 
	<td width="25%"><?php echo  $this->lfarmasi->list_depo_farmasi(@$IDDEPO,1); ?></td>
	</tr>

	<tr>
		<td width="10%">Iterasi</td>
		<td width="25%"><?php $_arr = iterasi_obat(); echo select_keyval('seliterasi',@$ITERASI,$_arr,'','Iterasi') ?></td>
		<td width="10%">Keterangan</td>
		<td width="25%"><?=text_('txtketerangan',@$KETERANGAN,'200','','[Keterangan]')?></td>
	
	</tr>
</table>
<br>