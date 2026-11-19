<?php
$output = '';
if ($this->request->getGet('mod') == 'edit' && $this->request->getGet('id')) {
    $judul = '<i class="fa fa-edit"></i> Edit'; $card_element =  card_element();
    $collapse = '';
    $id = enc_dec(2, $this->request->getGet('id'));
    $q = $this->mfarmasi->qsupplier($id);
    //echo count($q->getResult());
    if (count($q->getResult()) > 0) {
        $row = $q->getResult('array');
        $id = $row[0]['ID'];
        $nama = $row[0]['NAMA'];
        $kontak = $row[0]['KONTAK'];
        $alamat = $row[0]['ALAMAT'];
        $notelp1 = $row[0]['NOTELP1'];
        $notelp2 = $row[0]['NOTELP2'];
        $fax = $row[0]['FAX'];
        $norek = $row[0]['NOREK'];
        $nama_bank = $row[0]['NAMA_BANK'];
        $npwp = $row[0]['NPWP'];
        $jenis = $row[0]['TYPE'];
        $includeppn = $row[0]['INCLUDEPPN'];
    }
} else {
    $judul = '<i class="fa fa-plus"></i> Add'; $card_element =  card_element_1();
    $id = $nama = $kontak = $alamat = $notelp1 = $notelp2 = $fax = $norek = $nama_bank = $npwp = $jenis = $includeppn = '';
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
            <div class="col-lg-4 col-md-4 pb-2">
            ' . text_('txtnama', $nama, '100', 'required','[Nama Supplier]') . '	
            ' . hidden_('txtID', $id) . '
                </div>
                <div class="col-lg-3 col-md-3">
            ' . text_('txtkontak', $kontak, '100', 'required','[Kontak Staff]') . '	
                </div>
                <div class="col-lg-5 col-md-5">
            ' . text_('txtalamat', $alamat, '100', 'required','[Alamat]') . '	
                </div>
           
        </div>
        <div class="row match-height  pb-2"> 
            <div class="col-lg-3 col-md-3">
            ' . text_('txtnotelp1', $notelp1, '50', 'required','[No Telp 1]') . '	
            </div>
            <div class="col-lg-2 col-md-2">
            ' . text_('txtnotelp2', $notelp2, '50', '','[No Telp 2]') . '	
        
                </div>
                <div class="col-lg-2 col-md-2">
            ' . text_('txtfax', $fax, '50', '','[No Faximile]') . '	
                </div>
                <div class="col-lg-5 col-md-5">
            ' . $this->helper->select_keyval('seljenis_supplier', $jenis, $this->simrs->jenis_supplier(), '', 'Kategori Supplier') . '
            </div>
             
        </div>
        <div class="row match-height pb-2">
            <div class="col-lg-3 col-md-3">
            ' . text_('txtnorek', $norek, '50', '','[Nomer Rekening]') . '	
            </div>
            <div class="col-lg-3 col-md-3">
            ' . text_('txtnama_bank', $nama_bank, '100', '','[Nama Bank]') . '	
            </div>
            <div class="col-lg-3 col-md-3">
            ' . text_('txtnpwp', $npwp, '50', '','[NPWP]') . '	
            </div>
            <div class="col-lg-3 col-md-3">
            ' . checkbox_('selincludeppn', $includeppn, array('Include PPN'=>'1'), '') . '	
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