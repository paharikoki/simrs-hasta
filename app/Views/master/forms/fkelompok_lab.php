<?php
$output = '';
if ($this->request->getGet('mod') === 'edit' && $this->request->getGet('id')) {
    $judul = '<i class="fa fa-edit"></i> Edit';
    $collapse = ''; $card_element =  card_element();
    $id = enc_dec(2, $this->request->getGet('id'));
    $q = $this->mapp->qkeltariflab($id);
    if ($q->getNumRows() > 0 ) {
     $row = $q->getResultArray();
  
      $id=$row[0]['ID'];
      $nama=$row[0]['NAMA'];
      $kelas=$row[0]['KELAS'];
      $kodetarif=$row[0]['KODETARIF'];
        
    }
   
} else {
    $judul = '<i class="fa fa-plus"></i> Add';  $card_element =  card_element_1();
    $id=$nama=$kelas='';
    $kodetarif='';
    $collapse = 'collapsed-card';
}
$output.='<section id="adddata" class="content">
    <div class="card '.$collapse.' card-outline card-secondary">
    <div class="card-header">
      <h3 class="card-title font-weight-bold"><a data-card-widget="collapse" style="cursor:pointer;">'.$judul.'</a></h3>
      '.$card_element.'
    </div>
    <div class="card-body">
    <form role="form" name="myform1" id="myform1" method="post">
    <div class="row match-height">
     <div class="col-lg-4 col-md-4">
      '.text_('txtname',$nama,'255','required','[Nama Kelompok Tarif Lab]').'
      ' . hidden_('txtID', $id) . '
                
      </div>
      <div class="col-lg-8 col-md-8"> 
    <select name="selkodetarif[]" id="selkodetarif" class="required" multiple="multiple">
';
		
	  $qlist = $this->db->query("select * from v_tarif_lab  where STATUSID='1' order by NAMA_TARIF ASC");
	 foreach ($qlist->getResultArray() as $rl) {

	$output.='<option value="'.$rl['ID'].'">'.$rl['NAMA_TARIF'].'</option>';
	 }
	
	
	
											
	$output.='</select>
     </div>
     
    </div>
    <div class="row match-height pt-1">
        <div class="col-lg-3 col-md-3">
        ' . btn_submit_small() . '
        </div>
      
    </div>
      
  </form>
        <div id="hasilsimpan" class="mt-1"></div> 
           
    </div>
  </div>
</section>';
echo $output;
?>