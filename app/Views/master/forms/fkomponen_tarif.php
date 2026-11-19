<?php
$output = '';
if ($this->request->getGet('mod') === 'edit' && $this->request->getGet('id')) {
    $judul = '<i class="fa fa-edit"></i> Edit';
    $collapse = ''; $card_element =  card_element();
    $id = enc_dec(2, $this->request->getGet('id'));
    $q = $this->mapp->qkomponentarif($id);
    if (count($q->getResult()) > 0) {
      $row = $q->getResult('array');
      $id = $row[0]['ID'];
      $name = $row[0]['NAMA_JASA'];
      $singkatan = $row[0]['SINGKATAN'];
      $group = $row[0]['GROUP'];
      
    }
} else {
    $judul = '<i class="fa fa-plus"></i> Add';  $card_element =  card_element_1();
    $id = $name = $singkatan = $group = '';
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
    
    ' . text_('txtname', $name, '100', 'required','[Nama Jasa]') . '	
          ' . hidden_('txtID', $id) . '
                
      </div>
      <div class="col-lg-2 col-md-2">
      ' . text_('txtsingkatan', $singkatan, '150', '','[Singkatan]') . '	
     </div>
   
      <div class="col-lg-3 col-md-3">';
      $array_item = ['Biaya'=>'Biaya','Jasa Pelaksana'=>'Jasa Pelaksana','Jasa RS'=>'Jasa RS','Renumerasi'=>'Renumerasi'];
      $output.=select_keyval('selgroup',$group,$array_item,'required','Pilih Group');

      $output .='</div>';
      $output .=' <div class="col-lg-3 col-md-3">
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