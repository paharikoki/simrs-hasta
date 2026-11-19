<?php
$output = '';
if ($this->request->getGet('mod') === 'edit' && $this->request->getGet('id')) {
    $judul = '<i class="fa fa-edit"></i> Edit';
    $collapse = ''; $card_element =  card_element();
    $id = enc_dec(2, $this->request->getGet('id'));
    $q = $this->mapp->qsktarif($id);
    if (count($q->getResult()) > 0) {
      $row = $q->getResult('array');
      $id = $row[0]['ID'];
      $no = $row[0]['NO'];
      $judul_sk = $row[0]['JUDUL'];
      $instansi =  $row[0]['INSTANSI'];
      $catatan =  $row[0]['CATATAN'];
    }
} else {
    $judul = '<i class="fa fa-plus"></i> Add';  $card_element =  card_element_1();
    $id = $no = $judul_sk = $instansi = $catatan = '';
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
      ' . text_('txtno', $no, '100', 'required','[Nomor SK]') . '	
      ' . hidden_('txtID', $id) . '
                
      </div>
      <div class="col-lg-4 col-md-4">
      ' . text_('txtjudul', $judul_sk, '255', 'required','[Judul SK]') . '	
     </div>
      <div class="col-lg-2 col-md-2">
      ' . text_('txtinstansi', $instansi, '100', 'required','[Instansi]') . '	
     </div>
      <div class="col-lg-2 col-md-2">' 
        . text_('txtcatatan', $catatan, '100', '','[Catatan]') . '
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