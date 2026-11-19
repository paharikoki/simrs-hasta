<?php
$output = '';
if ($this->request->getGet('mod') === 'edit' && $this->request->getGet('id')) {
    $judul = '<i class="fa fa-edit"></i> Edit';
    $collapse = ''; $card_element =  card_element();
    $id = enc_dec(2, $this->request->getGet('id'));
    $q = $this->mapp->qkelompoktarif($id);
    if (count($q->getResult()) > 0) {
      $row = $q->getResult('array');
      $id = $row[0]['ID'];
      $kode = $row[0]['KODE'];
      $name = $row[0]['NAMA'];
      $definisi = $row[0]['DEFINISI'];
      $nominal = numformat($row[0]['NOMINAL'],0,'');
      $ispaket = $row[0]['ISPAKET'];
    }
} else {
    $judul = '<i class="fa fa-plus"></i> Add';  $card_element =  card_element_1();
    $id = $name = $kode = $definisi = $nominal = $ispaket = '';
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
    <div class="col-lg-5 col-md-5">
    
    ' . text_('txtname', $name, '100', 'required','[Nama Kelompok]') . '	
          ' . hidden_('txtID', $id) . '
                
      </div>
      <div class="col-lg-5 col-md-5">
      ' . text_('txtdefinisi', $definisi, '150', '','[Keterangan]') . '	
     </div>
     <div class="col-lg-2 col-md-2">
     ' . text_('txtkode', $kode, '150', '','[Kode Kelompok]') . '	
    </div>
     </div>
     <div class="row match-height pt-1">
      <div class="col-lg-3 col-md-3">
      ' . text_('txtnominal', $nominal, '20', '','[Nominal]') . '	
     </div>
      <div class="col-lg-3 col-md-3">';
      $array_item = ['Ya'=>'1','Tidak'=>'0'];
      $output.=select_keyval('selpaket',$ispaket,$array_item,'required','Apakah Tarif Paket?');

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