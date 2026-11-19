<table class="table table-bordered table-hover" width="100%">
  <tr>
        <td colspan="2" class="bg-teal">Anamnesis</td>
    </tr>
    <tr>
			<td>Informasi di dapat dari</td>
			<td><div class="row">
			       <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2">
			       	<label class="checkbox-inline font-weight-normal"><input type="checkbox" class="simple" value="1" name="selauto_anamnesis" <?php if($AUTO_ANAMNESIS==1) echo'checked="checked"';  else echo''; ?>>
					Auto Anamnesis</label>
			       </div>
					
				<div class="col-xs-6 col-sm-6 col-md-6 col-lg-6">
					<label class="checkbox-inline font-weight-normal"><input type="checkbox" class="simple" value="1" name="selhetero_anamnesis" <?php if($HETERO_ANAMNESIS==1) echo'checked="checked"';  else echo''; ?>>
					Hetero Anamnesis dari</label> 
				
					<input type="text" maxlength="100" name="txthetero_dari" id="txthetero_dari" class="form-control-sm form-control" value="<?=$HETERO_ANAMNESIS_DARI?>">
				</div>
				<div class="col-xs-4 col-sm-4 col-md-4 col-lg-4">	
					<label class="font-weight-normal">Hubungan :</label> <input type="text" maxlength="100" name="txthetero_hubungan" id="txthetero_hubungan" class="form-control-sm form-control" value="<?=$HETERO_ANAMNESIS_HUBUNGAN?>">
				</div>
				</div>
		  </td>
		</tr>
	
  <tr>
        <td width="20%">Keluhan Utama</td>
        <td width="80%"><?php
        echo textarea_('txtkeluhan_utama',$ANAMNESIS,'500','required ckeditor','[Keluhan Utama]');
        ?>
       </td>
    </tr>
    <tr>
        <td width="20%">Riwayat Penyakit (Sekarang, dahulu dan keluarga )</td>
        <td><?php
        echo textarea_('txtriwayat_penyakit',$RIWAYAT_PENYAKIT,'500','required ckeditor','[Riwayat Penyakit]');
        ?></td>
    </tr>
    <tr>
        <td width="20%">Riwayat Pengobatan Sebelumnya ( Termasuk konsumsi obat saat ini )</td>
        <td><?php
        echo textarea_('txtriwayat_obat',$RIWAYAT_PENGOBATAN,'500','required ckeditor','[Riwayat Pengobatan]');
        ?></td>
    </tr>
	 <tr>
        <td width="20%">Apakah pasien termasuk korban kekerasan atau kesewenangan?</td>
        <td><?php 
        $array_item=['Tidak'=>'0','Ya'=>'1']; 
        echo radio_keyval('selkorban_kekerasan',$KORBAN_KEKERASAN,$array_item,''); ?>
		<strong> ( Jika Ya, lanjutkan asesmen korban kekerasan RM-140)</strong>
		 </td>
  </tr>
		<tr>
        <td width="20%">Apakah Pernah Rawat Inap?</td>
        <td><?php 
        $array_item=['0'=>'Tidak','1'=>'Ya, Kapan dan Sebutkan Diagnosa']; 
        echo radio_with_text('pernah_ranap',$PERNAH_RANAP,$array_item,'required'); ?></td>
    </tr>
		<tr>
        <td width="20%">Riwayat Operasi</td>
        <td><?php 
        $array_item=['0'=>'Tidak','1'=>'Ya, Kapan dan Sebutkan Jenis Operasi']; 
        echo radio_with_text('riwayat_operasi',$RIWAYAT_OPERASI,$array_item,''); ?></td>
    </tr>
    <tr>
        <td width="20%">Riwayat Alergi</td>
        <td><?php 
        $array_item=['0'=>'Tidak','1'=>'Ya, Bahan Alergen']; 
        echo radio_with_text('alergi',$RIWAYAT_ALERGI,$array_item,'required'); ?></td>
    </tr>
</table>