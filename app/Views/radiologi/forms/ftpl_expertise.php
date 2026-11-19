<?php
$output = '';
if ($this->request->getGet('mod') === 'edit' && $this->request->getGet('id')) {
    $judul = '<i class="fa fa-edit"></i> Edit';
    $collapse = ''; $card_element =  card_element();
    $id = enc_dec(2, $this->request->getGet('id'));
    $q = $this->mpenunjang->qtpl_expertise($id);
    if (count($q->getResult()) > 0) {
        $row = $q->getResult('array');
        $id = $row[0]['ID'];
				$judul_exp = $row[0]['JUDUL'];
        $hasil = $row[0]['KETERANGAN'];
        $kesimpulan = $row[0]['KESIMPULAN'];
    }
} else {
    $judul = '<i class="fa fa-plus"></i> Add';  $card_element =  card_element_1();
    $id = $judul_exp = $hasil = $kesimpulan = '';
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
         Judul  :
          ' . text_('txtjudul1', $judul_exp, '200', 'required','[Judul]') . '	
          ' . hidden_('txtID', $id) . '
                
      </div>
       <div class="col-lg-4 col-md-4"> Hasil : 
          ' . textarea_('txthasil1', @$hasil, '2000', 'required ckeditor','[Hasil]') . '	
        
       </div>
        <div class="col-lg-4 col-md-4">
        Kesimpulan :
          ' . textarea_('txtkesimpulan1', @$kesimpulan, '1000', 'ckeditor','[Kesimpulan]') . '	
        
       </div>
     </div> 
     <div class="row match-height">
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