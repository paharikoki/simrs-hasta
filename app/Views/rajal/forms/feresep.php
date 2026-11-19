
<table class="table table-bordered table-hover">
	<tr>
		<td><strong><u>PEMBERIAN OBAT / INFUS</u></strong> &nbsp;
<a href="javascript:;" id="add_button" onclick="return add_obat(15);" class="btn btn-info btn-sm">Add</a>
<a href="javascript:;" id="remove_button" onclick="return removeElement_new('obatDiv','jumlah_item_3','add_item_3');" class="btn btn-info btn-sm">Remove</a> &nbsp;
		</td>
	</tr>
	<tr>
	<td>
		<table width="100%" class="table table-bordered table-hover">
			<tr>
				<td width="5%">&nbsp;</td>
				<td width="35%">Nama Obat / Cairan</td>
				<td width="10%">Jumlah</td>
				<td width="10%">Signa</td>
				<td width="10%">Rute</td>
        		<td width="10%">Waktu / Jam</td>
			</tr>
			</table>
			<?php
			$btn_minus = $open_div=$closed_div=''; $table_div=''; $noresep='';
			$arr_rute = rute_obat();
				$qtot = $this->mrajal->terapi_obat1($idxpasien,$idxdaftar,$khash);
                $total = $qtot->getNumRows();
                 $btn_minus =1;
                if ($total > 0 && $this->request->getGet('mod') && $this->request->getGet('mod')=='edit_resep') {
				  $i=0;
				foreach ($qtot->getResultArray() as $row ) {
				  $j = $i+1;
                 $noresep = $row['NORESEP'];
					if ($j >= 1) {
						$btn_minus = $j;
				        $open_div = ' <div id="add_item_3">';
				        $closed_div =  '</div>';
						$table_div = 'id="obatDiv"';
					} 
					//echo $open_div;
					
			?>
			<table width="100%" class="table table-bordered table-hover" <?=$table_div?>>

			<tr>
			    <td width="5%"><?=$btn_minus?>.</td>
				
				<td width="35%"><input type="text" name="txtobat_nama_<?=$j?>" id="txtobat_nama_<?=$j?>" class="form-control-sm form-control" value="<?=$row['NAMA_OBAT']?>">
				<input type="hidden" name="txtobat_kode_<?=$j?>" id="txtobat_kode_<?=$j?>" class="form-control-sm form-control" value="<?=$row['KODE_OBAT']?>"></td>
               <td width="10%"><input type="text" name="txtobat_jumlah_<?=$j?>" id="txtobat_jumlah_<?=$j?>" class="form-control-sm form-control" value="<?=$row['JUMLAH']?>"></td>
				<td width="10%"><input type="text" name="txtobat_signa_<?=$j?>" id="txtobat_signa_<?=$j?>" class="form-control-sm form-control" value="<?=$row['SIGNA']?>"></td>
				<td width="10%">
                <!-- <input type="text" name="txtobat_rute_<?=$j?>" id="txtobat_rute_<?=$j?>" class="form-control-sm form-control" value="<?=$row['RUTE']?>">--> 
                <select name="txtobat_rute_<?=$j?>" id="txtobat_rute_<?=$j?>" class="form-control-sm form-control">
                <option value="">-Pilih-</option>
				<?php
				foreach($arr_rute as $val) :
				$sel = ($val==@$row['RUTE'])?' selected':'';
				echo '<option value="'.$val.'"'.$sel.'>'.$val.'</option>';
				endforeach;
				?>
                </select>
                </td>
               <td width="10%"><input type="text" name="txtobat_waktu_<?=$j?>" id="txtobat_waktu_<?=$j?>" class="form-control-sm form-control" value="<?=@$row['WAKTU']?>"></td>
			</tr>

		</table>
      
		 <?php  $i++; }  echo $open_div.$closed_div; }
         else { ?>
         <table width="100%" class="table table-bordered table-hover">

			<tr>
			    <td width="5%">1.</td>
				
				<td width="35%"><input type="text" name="txtobat_nama_1" id="txtobat_nama_1" class="form-control-sm form-control" value="">
                 <input type="hidden" name="txtobat_kode_1" id="txtobat_kode_1" class="form-control-sm form-control" value="">
				</td>
              	<td width="10%"><input type="text" name="txtobat_jumlah_1" id="txtobat_jumlah_1" class="form-control-sm form-control" value=""></td>
				<td width="10%"><input type="text" name="txtobat_signa_1" id="txtobat_signa_1" class="form-control-sm form-control" value=""></td>
				<td width="10%">
                <!-- <input type="text" name="txtobat_rute_1" id="txtobat_rute_1" class="form-control-sm form-control" value="">-->
                <select name="txtobat_rute_1" id="txtobat_rute_1" class="form-control-sm form-control">
                 <option value="">-Pilih-</option>
				<?php
				
				foreach($arr_rute as $val) :
				$sel = ($val==@$row['RUTE'])?' selected':'';
				echo '<option value="'.$val.'"'.$sel.'>'.$val.'</option>';
				endforeach;
				?>
                </select>
                </td>
                <td width="10%"><input type="text" name="txtobat_waktu_1" id="txtobat_waktu_1" class="form-control-sm form-control" value=""></td>
			</tr>

		</table>
		<div id="add_item_3"></div>
		 <?php  }

		  if ($total > 0 && $this->request->getGet('mod') && $this->request->getGet('mod')=='edit_resep') {
		  ?>

           <input type="hidden"  id="jumlah_item_3" name="jumlah_item_3" value="<?=$total?>"/>
            <input type="hidden" name="txtnoresep" value="<?=$noresep?>">
          <?
			}else{
		    ?>
            <input type="hidden"  id="jumlah_item_3" name="jumlah_item_3" value="1"/>
            <?
			}
		   ?>

	</td>
	</tr>
    <tr>
		<td><strong><u>PEMBERIAN OBAT RACIKAN</u></strong> &nbsp;
<a href="javascript:;" id="add_button" onclick="return add_obat_racikan(10);" class="btn btn-info btn-sm">Add</a>
<a href="javascript:;" id="remove_button" onclick="return removeElement_new('obatracikanDiv','jumlah_item_4','add_item_4');" class="btn btn-info btn-sm">Remove</a> &nbsp;

		</td>

	</tr>

	<tr>
	<td>
   <table width="100%" class="table table-bordered table-hover">
			<tr>
			<td width="5%">&nbsp;</td>
			<td width="45%">Nama Racikan</td>
			<td width="20%">Bentuk Racikan</td>
			<td width="10%">Jumlah</td>
			<td width="20%">Signa</td>
			</tr>
			</table>
			<?php
			$btn_minus = $open_div=$closed_div=''; $table_div='';
			
				$qtot = $this->mrajal->terapi_obat_racikan1($idxpasien,$idxdaftar,$khash);
                $total1 = $qtot->getNumRows();
                 $btn_minus =1;
                if ($total1 > 0 && $this->request->getGet('mod') && $this->request->getGet('mod')=='edit_resep') {
				  $i=0;
				foreach ($qtot->getResultArray() as $row ) {
				  $j = $i+1;

					if ($j >= 1) {
						$btn_minus = $j;
				        $open_div = ' <div id="add_item_4">';
				        $closed_div =  '</div>';
						$table_div = 'id="obatracikanDiv_'.$j.'"';
					} 
					//echo $open_div;
					
			?>
			<table width="100%" class="table table-bordered table-hover" <?=$table_div?>>

			<tr>
			    <td width="5%"><?=$btn_minus?>.</td>
				
				<td width="45%">
				<?=text_('txtobat1_nama_'.$j.'',$row['NAMA_RACIKAN'],'255','form-control form-control-sm','[Nama Racikan]')?>
					<table class="table table-bordered" id="obatitemDiv_<?=$j?>">
					<tr class="bg-info">
					<th width="75%">Item Obat </th>
					<th width="25%">&nbsp;</th>
					</tr>
					<?php 
					
					$_nama_item_obat = explode('#',$row['NAMA_OBAT']);
					$_kode_item_obat = explode('#',$row['KODE_OBAT']);
					$_jumlahobat_item = count($_nama_item_obat);
					for ($k=0; $k<$_jumlahobat_item; $k++) {
						$_noitem = $k+1; 
						if ($_noitem==1) {
						$button = '<a href="javascript:;" id="add_item_button" onclick="return  add_item_obat(10,'.$j.');" class="btn btn-info btn-sm"> <i class="fa fa-plus"></i> </a>
					<a href="javascript:;" id="remove_item_button" onclick="return removeElement_new_item1(\'obatitemDiv_'.$j.'\',\'jumlah_item_5_'.$j.'\',\'add_item_5_'.$j.'\');" class="btn btn-info btn-sm"> <i class="fa fa-minus"></i> </a>';
						} else {
							$button='';
						}
					?>
					<tr>
					<td><input type="text" name="txtobat_item_<?=$j?>_<?=$_noitem?>" id="txtobat_item_<?=$j?>_<?=$_noitem?>" class="form-control-sm form-control"  value="<?=$_nama_item_obat[$k]?>"/> 
					<input type="hidden" name="txtobat_itemkode_<?=$j?>_<?=$_noitem?>" id="txtobat_itemkode_<?=$j?>_<?=$_noitem?>" value="<?=$_kode_item_obat[$k]?>"/></td>
					<td><?=$button?></td>
					</tr>
					<?php } ?>
					</table>
					<div id="add_item_5_<?=$j?>"></div> 
					<input type="hidden"  id="jumlah_item_5_<?=$j?>" name="jumlah_item_5_<?=$j?>" value="<?=$j?>"/>
				

				</td>
                <td width="20%"><input type="text" name="txtobat1_bentukracikan_<?=$j?>" id="txtobat1_bentukracikan_<?=$j?>" class="form-control-sm form-control" value="<?=$row['BENTUK_RACIKAN']?>"></td>
            	<td width="10%"><input type="text" name="txtobat1_jumlah_<?=$j?>" id="txtobat1_jumlah_<?=$j?>" class="form-control-sm form-control" value="<?=$row['JUMLAH']?>" maxlength="6"></td>
				<td width="20%"><input type="text" name="txtobat1_signa_<?=$j?>" id="txtobat1_signa_<?=$j?>" class="form-control-sm form-control" value="<?=$row['SIGNA']?>"></td>
				
			</tr>

		</table>
		 <?php  $i++; }  echo $open_div.$closed_div; 
		
		 }
         else { ?>
         <table width="100%" class="table table-bordered table-hover">

			<tr>
			    <td width="5%">1.</td>
				
				<td width="45%"> 
					<?=text_('txtobat1_nama_1','R1','255','form-control form-control-sm','[Nama Racikan]')?>
					<table class="table table-bordered" id="obatitemDiv_1">
					<tr class="bg-info">
					<th width="75%">Item Obat </th>
					<th width="25%">&nbsp;</th>
					</tr>
					
					<tr>
					<td><input type="text" name="txtobat_item_1_1" id="txtobat_item_1_1" class="form-control-sm form-control"  value=""/> 
					<input type="hidden" name="txtobat_itemkode_1_1" id="txtobat_itemkode_1_1" value=""/></td>
					<td><a href="javascript:;" id="add_item_button" onclick="return  add_item_obat(10,1);" class="btn btn-info btn-sm"> <i class="fa fa-plus"></i> </a>
					<a href="javascript:;" id="remove_item_button" onclick="return removeElement_new_item1('obatitemDiv_1','jumlah_item_5_1','add_item_5_1');" class="btn btn-info btn-sm"> <i class="fa fa-minus"></i> </a></td>
					</tr>
					</table>
					<div id="add_item_5_1"></div> 
					<input type="hidden"  id="jumlah_item_5_1" name="jumlah_item_5_1" value="1"/>
				</td>
				<td width="20%"><input type="text" name="txtobat1_bentukracikan_1" id="txtobat1_bentukracikan_1" class="form-control-sm form-control" value=""></td>
               <td width="10%"><input type="text" name="txtobat1_jumlah_1" id="txtobat1_jumlah_1" class="form-control-sm form-control" value="" maxlength="6"></td>
				<td width="20%"><input type="text" name="txtobat1_signa_1" id="txtobat1_signa_1" class="form-control-sm form-control" value=""></td>
				
			</tr>

		</table>
        
		<div id="add_item_4"></div>
		 <?php  }
		
		  if ($total1 > 0 && $this->request->getGet('mod') && $this->request->getGet('mod')=='edit_resep') {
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
	<td width="15%">Tgl Permintaaan</td>
	<td width="35%"><?php echo text_datetime('tglpermintaan',datenow(),'20','required','[Tgl Permintaaan]'); ?></td>
	 <td width="15%">Dokter Peresep</td>
	 <td width="35%"><?php echo $this->simrs->get_alldokter(session()->get('idp'),'1'); ?></td>
	</tr>
	<tr>
	<td width="15%">Depo / Apotek</td>
	<td width="35%"><?php echo $this->lfarmasi->list_depo_farmasi($id='',1); ?></td>
	 <td width="15%"></td>
	 <td width="35%"></td>
	</tr>
</table>
<br> 