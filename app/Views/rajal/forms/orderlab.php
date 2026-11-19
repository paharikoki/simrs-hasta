
<?php
					echo '<div id="1">';
					
					 $_arrgrup = $this->mapp->qkeltariflab_1();		
					foreach ($_arrgrup->getResultArray() as $rgrup ) :
					echo '<div style="background-color: white;
    width: 18%;padding: 5px;margin:0 5px 10px 10px;float:left;border:1px solid #666;" align="left"><span class="border-bottom text-bold">'.$rgrup['NAMA'].'</span><br>';
	$kode = (trim($rgrup['KODETARIF'])!=='')?' AND  ID IN ('.$rgrup['KODETARIF'].')':'';
	$sql_sub = $this->db->query("select * from v_tarif_lab where STATUSID=1 ".$kode." order by NAMA_TARIF asc");
	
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
  <tbody>
    <tr>
      <td width="15%">Tgl Permintaan</td>
      <td width="35%"><?=text_datetime('txttgl_permintaan',date('Y-m-d H:i'),'20','required col-12','[Tgl Permintaan]')?></td>
	  <td width="15%">Alasan Permintaan</td>
    	<td width="35%">
			 <?=text_('txtcatatan','','255','required col-12','[Alasan Permintaan]')?>
    
      </td>
    </tr>
	
		 <tr>
      <td width="15%">Diagnosa Klinis</td>
      <td> <?=text_('txtdiag','','255','required col-12','[Diagnosa]')?></td>
	  <td width="15%">Jenis</td>
    <td>
			<?php
			$array_item =['Cito'=>'c','Elektif'=>'e'];
			echo radio_keyval('seljenis','',$array_item,'required');
			?>
			</td>
    </tr>
		
    <tr>
      <td>Dokter Pengirim</td>
      <td><?=$this->simrs->get_alldokter(session()->get('idp'),'1')?></td>
	  <td>Tgl Pengambilan Sampel</td>
      <td><?=text_datetime('txttgl_pengambilan',date('Y-m-d H:i'),'20','required','[Tgl Pengambilan]')?></td>
    </tr>
  </tbody>
</table>
