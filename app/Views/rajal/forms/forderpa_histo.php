 
<?php
	
  echo '<div id="1">';
  
   $_arrgrup = $this->mpenunjang->jenistarifpa();		
  foreach ($_arrgrup->getResultArray() as $rgrup ) :
  echo '<div style="background-color: white;
width: 50%;padding: 5px;margin:0 5px 10px 10px;float:left;border:1px solid #666;" align="left"><span class="border-bottom text-bold">'.$rgrup['NAMA'].'</span><br>';

$sql_sub = $this->db->query("select ID,NAMA_TARIF,ID_KELOMPOK from  m_tarif where ID_KELOMPOK='".$rgrup['ID']."' and STATUSID='1' order by NAMA_TARIF asc");

       if($sql_sub->getNumRows() > 0){
        
         foreach($sql_sub->getResultArray() as $dsub ){

            echo '<label class="checkbox-inline font-weight-normal" style="margin-left:5px;"><input type="checkbox" name="kodetarif[]" value="'.$dsub['ID'].'" id="'.$dsub['ID'].'" class="required checkbox_lab"> '.$dsub['NAMA_TARIF'].' &nbsp; </label><br>';

  }
  } 
  echo '</div>';
  endforeach;		 
  echo '</div>';
?>	
	<div class="clearfix"></div>
	<table width="100%" class="table table-bordered table-hover pt-2">

    <tr>
      <td width="15%">Tgl Permintaan</td>
      <td width="35%"><?=text_datetime('txttgl_permintaan',date('Y-m-d H:i'),'20','required ','[Tgl Permintaan]')?></td>
			<td width="15%">Alasan Permintaan</td>
    	<td width="35%">
			 <?=text_('txtcatatan','','255','required','[Alasan Permintaan]')?>
    
      </td>
    </tr>
		
		<tr valign="top">
    	<td width="15%">Lokasi Pengambilan Spesimen</td>
    	<td>
			 <?=text_('txtlokasi','','255','required','[Lokasi Pengambilan Spesimen]')?>
    
      </td>
			 <td width="15%">Jenis Operasi</td>
    <td>
		 <?=text_('txtjenis_tindakan','','255','required','[Jenis Operasi]')?>
			</td>
  </tr>
			
		 <tr>
      <td width="15%">Diagnosa Klinis</td>
      <td> <?=text_('txtdiag','','100','required','[Diagnosa]')?></td>
			 <td width="15%">Pemeriksaan PA Sebelumnya</td>
    <td>
			<?=text_('txtpa_sebelumnya','','255','','[Pemeriksaan PA Sebelumnya]')?>
			</td>
    
    </tr>
</table>
<table width="100%" class="table table-bordered table-hover">
			<tr>
    <td class="text-center"><img src="<?=$this->simrs->dsp_diag_img(1)?>"  alt="gambar asesmen" width="400" style="margin: auto;" id="tern"></td>
				
	</tr>
</table>	
		<table width="100%" class="table table-bordered table-hover">
			<tr>
    <td width="15%">Fiksasi</td>
    <td width="85%">
			<?php
			$array_item =['Formalin 10% / Netral buﬀer formalin (NBF) 10% (Keseluruhan jaringan masuk kedalam formalin)'=>'1'];
			echo checkbox_('selfiksasi','',$array_item,'required');
			?>
			</td>
    
  </tr>
    <tr>
      <td>Dokter Pengirim</td>
      <td><?=$this->simrs->get_alldokter(session()->get('idp'),'1')?></td>
    </tr>
    <tr>
      <td width="15%">Tgl Pengambilan Sampel</td>
      <td><?=text_datetime('txttgl_pengambilan',date('Y-m-d H:i'),'20','required ','[Tgl Pengambilan]')?></td>
		
    </tr>
</table>
