<?php
$output = '';
if ($this->request->getGet('mod') == 'edit' && $this->request->getGet('id')) {
    $judul = '<i class="fa fa-edit"></i> Edit'; $card_element =  card_element();
    $collapse = '';
    $id = enc_dec(2, $this->request->getGet('id'));
    $q = $this->mfarmasi->qkategoribarang($id);
    //echo count($q->getResult());
    if (count($q->getResult()) > 0) {
        $row = $q->getResult('array');
        $id = $row[0]['ID'];
        $nama = $row[0]['NAMA'];
        $singkatan = $row[0]['SINGKATAN'];
        $status = $row[0]['STATUSID'];
    }
} else {
    $judul = '<i class="fa fa-plus"></i> Add'; $card_element =  card_element_1();
    $id = $nama = $singkatan = $status = '';
    $jenis = 1;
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
        <div class="col-lg-3 col-md-3">
        ' . text_('txtnama', $nama, '100', 'required','[Nama]') . '	
        ' . hidden_('txtID', $id) . '
            </div>
            <div class="col-lg-3 col-md-3">
            ' . text_('txtsingkatan', $singkatan, '50', '','[Singkatan]') . '	
            </div>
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