<?php
$output = '';
if ($this->request->getGet('mod') == 'edit' && $this->request->getGet('id')) {
    $judul = '<i class="fa fa-edit"></i> Edit'; $card_element =  card_element();
    $collapse = '';
    $id = enc_dec(2, $this->request->getGet('id'));
    $q = $this->mfarmasi->qgolonganobat($id);
    //echo count($q->getResult());
    if (count($q->getResult()) > 0) {
        $row = $q->getResult('array');
        $id = $row[0]['ID'];
        $nama = $row[0]['NAMA_GOLONGAN'];
        $deskripsi = $row[0]['DESKRIPSI'];
        $status = $row[0]['STATUSID'];
    }
} else {
    $judul = '<i class="fa fa-plus"></i> Add'; $card_element =  card_element_1();
    $id = $nama = $status = $deskripsi = '';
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
        ' . text_('txtdeskripsi', $deskripsi, '250', 'required','[Deskripsi]') . '	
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