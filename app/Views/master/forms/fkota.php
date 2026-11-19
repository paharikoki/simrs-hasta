<?php
$output = '';
if ($this->request->getGet('mod') === 'edit' && $this->request->getGet('id')) {
    $judul = '<i class="fa fa-edit"></i> Edit';
    $collapse = ''; $card_element =  card_element();
    $id = enc_dec(2, $this->request->getGet('id'));
    $q = $this->mapp->qkota($id);
    if (count($q->getResult()) > 0) {
        $row = $q->getResult('array');
        $id = $row[0]['IDKOTA'];
				$idprov = $row[0]['IDPROVINSI'];
				$name = $row[0]['NAMAKOTA'];
    }
} else {
    $judul = '<i class="fa fa-plus"></i> Add';  $card_element =  card_element_1();
    $id = $name = $idprov = '';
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
								
								' . text_('txtname', $name, '100', 'required','[Nama Kabupaten/Kota]') . '	
										  ' . hidden_('txtID', $id) . '
                        		</div>
								<div class="col-lg-4 col-md-4">
								<select name="selprovinsi" id="selprovinsi" class="select2 required form-control form-control-sm" 
										title="[Pilih Provinsi]" style="width:100%;">
										<option value="">[Pilih Provinsi]</option>';
									   $qprov = $this->mapp->qprovinsi(0);
									   foreach ($qprov->getResult('array') as $rprov) {
										 $sel = ($rprov['IDPROVINSI']==$idprov)?' selected':'';  
										 $output.='<option value="'.$rprov['IDPROVINSI'].'"'.$sel.'>'.$rprov['NAMAPROVINSI'].'</option>';
									   }
									  
									   $output.='</select>
								 </div>
								
								  <div class="col-lg-4 col-md-4">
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