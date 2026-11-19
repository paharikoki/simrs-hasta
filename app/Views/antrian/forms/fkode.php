<?php
$output = '';
if ($this->request->getGet('mod') === 'edit' && $this->request->getGet('id')) {
    $judul = '<i class="fa fa-edit"></i> Edit';
    $collapse = ''; $card_element =  card_element();
    $id = enc_dec(2, $this->request->getGet('id'));
    $q = $this->mdt->qkodeantrian($id);
    if (count($q->getResult()) > 0) {
        $row = $q->getResult('array');
        $id = $row[0]['ID'];
        $kode = $row[0]['KODE'];
        $poli = $row[0]['IDPOLY'];
        $dpjp = $row[0]['DPJP'];
    }
} else {
    $judul = '<i class="fa fa-plus"></i> Add';  $card_element =  card_element_1();
    $id = $kode = $poli = $dpjp = '';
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
            ' . text_('txtkode', $kode, '100', 'required','[Kode Antrian]') . '	
            ' . hidden_('txtID', $id) . '
        </div>
        <div class="col-lg-3 col-md-3">
            ' . $this->helper->select_keyval('selpoli', $poli, $this->lib->get_allpoli_array(), 'required', 'Poli/Klinik', $poli == '' ? '' : 'disabled="disabled"') . '
        </div>
        <div class="col-lg-3 col-md-3">
            ' . $this->helper->select_keyval('seldpjp', $dpjp, $dpjp != '' ? $this->lib->get_alldpjp_array() : [], 'required', 'Dokter', $dpjp == '' ? '' : 'disabled="disabled"') . '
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