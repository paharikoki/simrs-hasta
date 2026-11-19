 <?php include (APPPATH."Views/ranap/forms/inc.asfisio_head.php"); ?> 
<table class="table table-bordered table-hover" width="100%">

    <tr>
        <td colspan="2" class="bg-teal">Anamnesis</td>
    </tr>
    <tr>
			<td>Informasi di dapat dari</td>
			<td><div class="row">
			       <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2">
			       	<label class="checkbox-inline font-weight-normal"><input type="checkbox" class="simple" value="1" name="selauto_anamnesis" <? if($AUTO_ANAMNESIS==1) echo'checked="checked"';  else echo''; ?>>
					Auto Anamnesis</label>
			       </div>
					
				<div class="col-xs-6 col-sm-6 col-md-6 col-lg-6">
					<label class="checkbox-inline font-weight-normal"><input type="checkbox" class="simple" value="1" name="selhetero_anamnesis" <? if($HETERO_ANAMNESIS==1) echo'checked="checked"';  else echo''; ?>>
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
</table>

  <?php include (APPPATH."Views/rajal/forms/inc.ttv.fisio.php"); ?>
<table class="table table-bordered table-hover" width="100%">
 
	 <tr>
		  <td>Jalan</td>
		  <td><?php $_arrcaramasuk = array('Jalan tanpa bantuan','Digendong','Kursi roda','Brankard'); 
		  foreach ($_arrcaramasuk as $val) :
		   $sel = ($CARA_MASUK==$val)?' checked':'';
		  echo '<label class="radio-inline font-weight-normal"><input type="radio" class="required simple" value="'.$val.'" name="selcaramasuk" '.$sel.'>
					'.$val.'</label> &nbsp; &nbsp;'; 
		  
		  endforeach;
		  
		  ?></td>
  </tr>
  
    <tr>
        <td width="20%">Oedem</td>
        <td><?php 
        $array_item=['0'=>'Tidak','1'=>'Ya, di']; 
        echo radio_with_text('oedem',$OEDEM,$array_item,''); ?></td>
    </tr>
    <tr>
        <td width="20%">Atropi</td>
        <td><?php 
        $array_item=['0'=>'Tidak','1'=>'Ya, di']; 
        echo radio_with_text('atropi',$ATROPI,$array_item,''); ?></td>
    </tr>
    <tr>
        <td width="20%">Dekubitus</td>
        <td><?php 
        $array_item=['0'=>'Tidak','1'=>'Ya, di']; 
        echo radio_with_text('dekubitus',$DEKUBITUS,$array_item,''); ?></td>
    </tr>
    <tr>
        <td width="20%">Tonus</td>
        <td><?php
        $array_item =['Spastic','Flaccid','Normal'];
        echo radio_('seltonus',$TONUS,$array_item,'required');
        ?></td>
    </tr>
    <tr>
        <td width="20%">Aphasia</td>
        <td><?php
        $array_item =['Motorik','Sensorik','GLobal','Tidak'];
        echo radio_('selaphasia',$APHASIA,$array_item,'');
        ?></td>
    </tr>
	 <tr>
        <td width="20%">Nervus Cranialis</td>
        <td><?php
        echo text_('txtnervus',$NERVUS_CRANIALIS,'200','required','[Nervus Cranialis]');
        ?></td>
  </tr>
    <tr>
        <td width="20%">Auskultasi</td>
        <td><?php
        $array_item =['Wheezing','Ronkhi','Tidak'];
        echo radio_('selaus',$AUSKULTASI,$array_item,'');
        ?></td>
    </tr>
    </table>
<table class="table table-bordered table-hover" width="100%">
  <tr>
        
		<td class="bg-teal"  width="50%">Pemeriksaan Penunjang</td>
    </tr>
    <tr>
       
		  <td>
				  <?=$this->simrs->button_hasil_lab($idxpasien,$idxdaftar,'0')?> &nbsp;
			<?=$this->simrs->button_hasilpa($idxpasien,$idxdaftar,'0')?> &nbsp;
		
				<?=$this->simrs->button_hasil_rad($idxpasien,$idxdaftar,'0')?> &nbsp;
				<?=$this->simrs->button_hasil_penunjang_lain($idxpasien,$idxdaftar,'0')?> <br>
				
				<?php
        echo textarea_('txtpenunjang',$PEMERIKSAAN_PENUNJANG,'500','','[Pemeriksaan Penunjang]');
        ?></td>
    </tr>
	  <tr>
        
			<td class="bg-teal"  width="50%">Pemeriksaan Khusus</td>
    </tr>
    <tr>
       
			 <td><?php
        echo textarea_('txtpemeriksaan_khusus',$PEMERIKSAAN_KHUSUS,'500','','[Pemeriksaan Khusus]');
        ?></td>
    </tr>

    </table>
<table class="table table-bordered table-hover" width="100%">
  <tr>
        
		<td colspan="2" class="bg-teal"  width="50%">Diagnosa Fisioterapi</td>
  </tr>
    <tr>
       
		  <td width="10%">Impartement</td>
			 <td><?php
        echo textarea_('txtimpartement',$IMPARTEMENT,'500','required','[Impartement]');
        ?></td>
    </tr>
	   <tr>
       
			 <td width="10%">Functional Limitation</td>
			 <td><?php
        echo textarea_('txtfunctional',$FUNCTIONAL_LIMITATION,'500','required','[Functional Limitation]');
        ?></td>
    </tr>
</table>

<table class="table table-bordered table-hover" width="100%">
  <tr>
        
		<td class="bg-teal">Rencana Intervensi Fisioterapi</td>
  </tr>
    <tr>
       
			 <td><?php
        echo textarea_('txtrencana_intervensi',$RENCANA_INTERVENSI,'500','required','[Rencana Intervensi Fisioterapi]');
        ?></td>
    </tr>
	  <tr>
        
			<td class="bg-teal">Intervensi Fisioterapi</td>
    </tr>
    <tr>
       
			 <td><?php
        echo textarea_('txtintervensi',$INTERVENSI,'500','required','[Intervensi Fisioterapi]');
        ?></td>
    </tr>
		<!-- <tr>
			  <td>Tanggal Kontrol 
			<div class="col-4"><?=text_date('txttgl_kontrol', date_empty_1970(@$TGL_KONTROL), '20', '', '[Tgl Kontrol]')?></div>
			</td>
		</tr> -->
</table>
