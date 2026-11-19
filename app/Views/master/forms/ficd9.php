<?php
$output = '';
if ($this->request->getGet('mod') === 'edit' && $this->request->getGet('id')) {
    $judul = '<i class="fa fa-edit"></i> Edit';
    $collapse = ''; $card_element =  card_element();
    $id = enc_dec(2, $this->request->getGet('id'));
    $q = $this->mapp->qicd9($id);
    if (count($q->getResult()) > 0) {
        $row = $q->getResult('array');
        $id = $row[0]['ID'];
        $code = $row[0]['KODE'];
		$deskripsi_panjang = $row[0]['DESKRIPSI_PANJANG'];
		$deskripsi_pendek = $row[0]['DESKRIPSI_PENDEK'];
    }
} else {
    $judul = '<i class="fa fa-plus"></i> Add';  $card_element =  card_element_1();
    $id = $code = $deskripsi_panjang = $deskripsi_pendek = '';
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
    <div class="col-lg-2 col-md-2">
              ' . text_('txtkode', $code, '8', 'required','[Kode ICD9]') . '	
              ' . hidden_('txtID', $id) . '
        
      </div>
      <div class="col-lg-4 col-md-4">
      ' . text_('txtpanjang', $deskripsi_panjang, '250', 'required','[Deskripsi Panjang]') . '	
          
      </div>
      <div class="col-lg-4 col-md-4">
      ' . text_('txtpendek', $deskripsi_pendek, '150', 'required','[Deskripsi Pendek]') . '	
          
      </div>
      <div class="col-lg-2 col-md-2">';
     
      $output.= btn_submit_small() . '</div>
    </div>
        
    </form>
        <div id="hasilsimpan" class="mt-1"></div> 
           
    </div>
  </div>
</section>';
echo $output;
?>