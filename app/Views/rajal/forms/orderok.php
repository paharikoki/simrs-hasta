<table width="95%" class="table table-bordered table-hover">
  <tr>
    <td width="15%">Tgl Rencana Operasi</td>
    <td width="35%"><?=text_datetime('txttgl_rencana',$tgl,'20','required col-6','[Tgl Rencana Operasi]')?>
     </td>
     <td width="15%">Nama Tindakan / Operasi</td>
    <td width="35%"> <?=text_('txtnama',$NAMA_OPERASI,'255','required','[Nama Tindakan / Operasi]')?>
     </td>
  </tr>
  <tr valign="top">
    <td>Diagnosa</td>
    <td>
      <?=text_('txtdiag',$diag,'255','required','[Diagnosa]')?>
      
      </td>
      <td>Catatan</td>
    <td>
			 <?=text_('txtcatatan',$catatan,'255','required','[Catatan]')?>
    
      </td>
  </tr>
  <tr>
    <td>Jenis Operasi</td>
    <td>
			<?php
			$array_item =['Cito'=>'c','Elektif'=>'e'];
			echo radio_keyval('seljenis',$jenis,$array_item,'required');
			?>
			</td>
      <td>Dokter Pengirim</td>
      <td><?=$this->simrs->get_alldokter($drpengirim,'1')?> 
    </td>
    
  </tr>
  <tr>
    <td>Dokter Operator I </td>
    <td>
		
		  <?=$this->simrs->get_alldokter_1(@$ID_OPERATOR,'1','seloperator')?>
		
			</td>
      <td>Dokter Anastesi</td>
      <td>
      <?=$this->simrs->get_alldokter_spesifik(@$ID_ANESTESI, '', 'selanastesi',"AND GELAR_BELAKANG LIKE '%Sp.An%'")?>
    </td>
    
</table>
