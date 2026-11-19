<?php
$output = '';
if ($this->request->getGet('mod') == 'edit' && $this->request->getGet('id')) {
    $judul = '<i class="fa fa-edit"></i> Edit'; $card_element =  card_element();
    $collapse = '';
    $id = enc_dec(2, $this->request->getGet('id'));
    $q = $this->mfarmasi->qsigna($id);
    //echo count($q->getResult());
    if (count($q->getResult()) > 0) {
        $row = $q->getResult('array');
        $id = $row[0]['ID'];
        $nama = $row[0]['NAMA'];
        $jumlah = $row[0]['JUMLAH'];
        $keterangan = $row[0]['KETERANGAN'];
    }
} else {
    $judul = '<i class="fa fa-plus"></i> Add'; $card_element =  card_element_1();
    $id = $nama = $jumlah = $keterangan = '';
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
        <div class="row match-height pb-2">
            <div class="col-lg-4 col-md-4">
            ' . text_('txtnama', $nama, '100', 'required','[SIGNA]') . '	
            ' . hidden_('txtID', $id) . '
                </div>
                <div class="col-lg-3 col-md-3">
            ' . text_number('txtjumlah', $jumlah, '100', 'required', '[Jumlah Obat Perhari]') . '	
                </div>
        </div>
        <div class="row match-height pb-2">
                <div class="col-lg-7 col-md-7">
            ' . textarea_('txtketerangan', $keterangan, '255', 'required','[KETERANGAN]') . '	
                </div>
        </div>
        <div class="row match-height pb-2">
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