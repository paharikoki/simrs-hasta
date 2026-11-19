<?php
$output = '';
if ($this->request->getGet('mod') === 'edit' && $this->request->getGet('id')) {
    $judul = '<i class="fa fa-edit"></i> Edit';
    $collapse = ''; $card_element =  card_element();
    $id = enc_dec(2,$this->request->getGet('id'));
    $q =  $this->mreg->qhutangpasien($id);
    if (count($q->getResult()) > 0) {
      $rdata2 = $q->getResultArray();
      $IDT	=  $rdata2[0]['ID']; 
      $IDPASIEN	=  $rdata2[0]['IDXPASIEN'];
      $NOMR	= $rdata2[0]['NOMR'];
      $NAMA	= $rdata2[0]['NAMA'];
      $HUTANG	= $rdata2[0]['HUTANG'];
      $KETERANGAN	= $rdata2[0]['KETERANGAN'];
      $TGL_INPUT	= $rdata2[0]['TANGGAL'];
      
    }
} else {
    $judul = '<i class="fa fa-plus"></i> Add Data';  $card_element =  card_element_1();
    $TGL_INPUT=datenow();
    $IDT = $IDPASIEN = $NOMR = $NAMA = $HUTANG = $KETERANGAN = '';
    $collapse = 'collapsed-card';
}
if(session()->getFlashdata('msg')):
    echo '<div class="alert alert-success">'.session()->getFlashdata('msg').'</div>';
endif;
$output.='<section id="adddata" class="content">
    <div class="card '.$collapse.' card-outline card-secondary">
    <div class="card-header">
      <h3 class="card-title font-weight-bold"><a data-card-widget="collapse" style="cursor:pointer;">'.$judul.'</a></h3>
      '.$card_element.'
    </div>
    <div class="card-body">';
$output.='   <form role="form" name="myform1" id="myform1" method="post">
      '.hidden_('txtID', $IDT).'
      '.hidden_('txtidp', $IDPASIEN).'
    <div class="row match-height pb-2">
        <div class="col-lg-2 col-md-2">'.text_datetime('txttgl', $TGL_INPUT, 'required','[Tanggal Input]').'</div>
        <div class="col-lg-2 col-md-2">'.text_('txtnorm', $NOMR, '8', 'required','[NO RM]').'</div>
        <div class="col-lg-3 col-md-3">'.text_('txtnama', $NAMA, '100', 'required','[Nama Pasien]').'</div>
        <div class="col-lg-2 col-md-2">'.text_number('txthutang', $HUTANG, '100', 'required','[Hutang Pasien]').'</div>
        <div class="col-lg-3 col-md-3">'.textarea_('txtketerangan', $KETERANGAN, '255','required','[Keterangan]').'</div>
    </div>
    <div class="row match-height pb-2">
        <div class="col-lg-4 col-md-4">'.btn_submit_small().'</div>
    </div>
</form>';         
        $output.='<div id="hasilsimpan" class="mt-1"></div> 
    </div>
  </div>
</section>';
echo $output;
?>