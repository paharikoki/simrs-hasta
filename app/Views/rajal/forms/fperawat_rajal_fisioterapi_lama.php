 <?php include (APPPATH."Views/rajal/forms/inc.asfisio_head.php"); ?> 
<table class="table table-bordered table-hover" width="100%">

<tr>
  <td colspan="2" class="bg-teal">SUBYEKTIF</td>
</tr>
    <tr>
        <td width="20%">Keluhan Utama</td>
        <td width="80%"><?php
        echo textarea_('txtkeluhan_utama',$ANAMNESIS,'500','required ckeditor','[Keluhan Utama]');
        ?>
       </td>
    </tr>
   
</table>
<table class="table table-bordered table-hover" width="100%">
<tr>
  <td colspan="2" class="bg-teal">OBYEKTIF</td>
</tr>
</table>   
<?php include (APPPATH."Views/rajal/forms/inc.ttv.fisio.php"); ?>

<table class="table table-bordered table-hover" width="100%">
  <tr>
        
		<td  width="50%">Pemeriksaan Penunjang</td>
    <td  width="50%">Pemeriksaan Khusus</td>
    </tr>
    <tr>
       
		  <td width="50%">
				  <?=$this->simrs->button_hasil_lab($idxpasien,$idxdaftar,'0')?> &nbsp;
			<?=$this->simrs->button_hasilpa($idxpasien,$idxdaftar,'0')?> &nbsp;
				<?=$this->simrs->button_hasil_rad($idxpasien,$idxdaftar,'0')?> &nbsp;
				<?=$this->simrs->button_hasil_penunjang_lain($idxpasien,$idxdaftar,'0')?> 
				<?php
        echo textarea_('txtpenunjang',$PEMERIKSAAN_PENUNJANG,'500','','[Pemeriksaan Penunjang]');
        ?></td>
     
       <td><?php
        echo textarea_('txtpemeriksaan_khusus',$PEMERIKSAAN_KHUSUS,'500','','[Pemeriksaan Khusus]');
        ?></td>
    </tr>
	  
</table>
<table class="table table-bordered table-hover" width="100%">
  <tr>
    <td colspan="2" class="bg-teal">ASESMEN</td>
  </tr>
    <tr>
        
		<td colspan="2">Diagnosa Fisioterapi</td>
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
  <td colspan="2" class="bg-teal">PLANNING</td>
</tr>
  <tr>
        
		<td >Rencana Intervensi Fisioterapi</td>
  </tr>
    <tr>
       
			 <td><?php
        echo textarea_('txtrencana_intervensi',$RENCANA_INTERVENSI,'500','','[Rencana Intervensi Fisioterapi]');
        ?></td>
    </tr>
	  <tr>
        
			<td>Intervensi Fisioterapi</td>
    </tr>
    <tr>
       
			 <td><?php
        echo textarea_('txtintervensi',$INTERVENSI,'500','','[Intervensi Fisioterapi]');
        ?></td>
    </tr>
		<tr>
			  <td>Tanggal Kontrol 
			<div class="col-4"><?=text_date('txttgl_kontrol', @$TGL_KONTROL, '20', '', '[Tgl Kontrol]')?></div>
			</td>
		</tr>
</table>
