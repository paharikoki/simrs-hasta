<?php
$output = '';
if ($this->request->getGet('mod') == 'edit' && $this->request->getGet('id')) {
    $judul = '<i class="fa fa-edit"></i> Edit'; $card_element =  card_element();
    $collapse = '';
    $id = enc_dec(2, $this->request->getGet('id'));
    $q = $this->mfarmasi->qdepo($id);
    //echo count($q->getResult());
    if (count($q->getResult()) > 0) {
        $row = $q->getResult('array');
        $id = $row[0]['ID'];
        $nama = $row[0]['NAMA'];
        $jenis = $row[0]['JENIS'];
        $this->unit = $row[0]['UNIT'];
        $deskripsi = $row[0]['DESKRIPSI'];
        $iddept = $row[0]['IDDEPT'];
    }
} else {
    $judul = '<i class="fa fa-plus"></i> Add'; $card_element =  card_element_1();
    $id = $nama = $jenis =  $deskripsi = $iddept = '';
    $collapse = 'collapsed-card';
}
$selunit = ($jenis == '3' || $jenis == '4') ?
        ($jenis == '3' ? $this->helper->select_keyval('selunit', $this->unit, $this->lib->get_allpoli_array(), 'required', 'Klinik')
        : $this->helper->select_keyval('selunit', $this->unit, $this->lib->get_allruangunit_array(), 'required', 'Ruangan'))
    : '';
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
                    ' .$this->helper->select_keyval('seljenis', $jenis, $this->simrs->jenis_depo(), 'required', 'Jenis'). '
                </div>
                <div class="col-lg-2 col-md-2 selunit" style="display:none;">
                '. $selunit .'
                </div>
                <div class="col-lg-3 col-md-3">
                    ' . text_('txtnama', $nama, '50', 'required','[Nama]') . '	
                    ' . hidden_('txtID', $id) . '
                </div>
                <div class="col-lg-4 col-md-4">
                    ' .$this->simrs->dep_treeview('', $iddept) . '	
                </div>
            </div>
            <div class="row match-height pt-2">
                <div class="col-lg-5 col-md-5">
                    ' . text_('txtdeskripsi', $deskripsi, '100', '','[Deskripsi]') . '	
                </div>
            </div>
            <div class="row match-height pt-2">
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