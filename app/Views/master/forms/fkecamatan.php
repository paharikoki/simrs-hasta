<?php
$output = '';
if ($this->request->getGet('mod') === 'edit' && $this->request->getGet('id')) {
    $judul = '<i class="fa fa-edit"></i> Edit';
    $collapse = ''; $card_element =  card_element();
    $id = enc_dec(2, $this->request->getGet('id'));
    $q = $this->mapp->qkecamatan($id);
    if (count($q->getResult()) > 0) {
        $row = $q->getResult('array');
        $id = $row[0]['IDKECAMATAN'];
				$name = $row[0]['NAMAKECAMATAN'];
				$idkota = $row[0]['IDKOTA'];
    }
} else {
    $judul = '<i class="fa fa-plus"></i> Add';  $card_element =  card_element_1();
    $id = $name = $idkota = '';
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
    
    ' . text_('txtname', $name, '100', 'required','[Nama Kecamatan]') . '	
    ' . hidden_('txtID', $id) . '
    </div>
    <div class="col-lg-4 col-md-4">';
    $output.='<select style="width:100%;" name="selkota" id="selkota" class="select2 required form-control form-control-sm" title="[Pilih Kab/Kota]">
    <option value="">[Pilih Kab/Kota]</option>';
     
     $qprop = $this->mapp->qprovinsi(0);
      foreach ($qprop ->getResult('array') as $rprop) {
       $qkab = $this->mapp->qkota_x_propinsi($rprop['IDPROVINSI']);
      $output.='<optgroup label="'.$rprop['NAMAPROVINSI'].'">'; 
     foreach ($qkab ->getResult('array') as $rkab) {
       
       $sel = ($idkota && $rkab['IDKOTA']==$idkota)?' selected':'';
       $output.='<option value="'.$rkab['IDKOTA'].'"'.$sel.'>'.$rkab['NAMAKOTA'].'</option>';
     }
      $output.='</optgroup>';
      }
    
    $output.='</select>';	
    $output.='</div>
    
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