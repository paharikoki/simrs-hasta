<?php
$output = '';
if ($this->request->getGet('mod') === 'edit' && $this->request->getGet('id')) {
    $judul = '<i class="fa fa-edit"></i> Edit';
    $collapse = ''; $card_element =  card_element();
    $id = enc_dec(2, $this->request->getGet('id'));
    $q = $this->mapp->qlinkasesmen($id);
    if ($q->getNumRows() > 0) {
        $row = $q->getResultArray();
        $id = $row[0]['ID'];
        $idkamar= $row[0]['IDKAMAR'];
        $nama = $row[0]['NAMA_KAMAR'];
        $jenis_layanan = $row[0]['JENIS_LAYANAN'];
        $asdokter = $row[0]['LINK_AS_DOKTER'];
        $asperawat = $row[0]['LINK_AS_PERAWAT'];
        $print_asdokter_baru = $row[0]['PRINT_AS_MEDIS_BARU'];
        $print_asdokter_lama = $row[0]['PRINT_AS_MEDIS_LAMA'];
        $print_asperawat_baru = $row[0]['PRINT_AS_PERAWAT_BARU'];
        $print_asperawat_lama = $row[0]['PRINT_AS_PERAWAT_LAMA'];
    }
} else {
    $judul = '<i class="fa fa-plus"></i> Add';  $card_element =  card_element_1();
    $id = $idkamar = $nama = $asdokter = $asperawat = $print_asdokter_baru = ''; 
    $print_asdokter_lama = $print_asperawat_baru = $print_asperawat_lama = '';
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
            <div class="col-lg-3 col-md-3">';
              $_array_item = ['IGD'=>'2','Rawat Jalan'=>'3','Rawat Inap'=>'4']; 
              $output.=select_keyval('seljenis_layanan', @$jenis_layanan, $_array_item,'required','Jenis Layanan'); 
            $output.='' . hidden_('txtID', $id) . '
            </div>
            <div class="col-lg-3 col-md-3">';
             $output.='<select name="selkamar" id="selkamar" class="select2 form-control form-control-sm required">
                  ';
            if ($this->request->getGet('mod') === 'edit' && $this->request->getGet('id')) {
                if ($jenis_layanan=='4') {
                        $qk = $this->mapp->qkamarkelas(0);
                        $output.='  <option value="">[Pilih Kamar]</option>';
                        foreach ($qk->getResultArray() as $rowk) {
                            $selected = ($idkamar==$rowk['ID'])?'selected':'';
                            $output.='<option value="'.$rowk['ID'].'" '.$selected.'>'.$rowk['NAMA'].'</option>';
                        }
                } else {
                    $qk = $this->mapp->qpoly(0);
                    $output.='  <option value="">[Pilih Klinik]</option>';
                    foreach ($qk->getResultArray() as $rowk) {
                        $selected = ($idkamar==$rowk['ID'])?'selected':'';
                        $output.='<option value="'.$rowk['ID'].'" '.$selected.'>'.$rowk['NAMA'].'</option>';
                    }
                }    
            } 
                
            $output.='</select> 
            </div>
            <div class="col-lg-3 col-md-3">
                ' . text_('txtasdokter', $asdokter, '100', 'required','[Link Asesmen Dokter]') . '	
            </div>
            <div class="col-lg-3 col-md-3">
                ' . text_('txtasperawat', $asperawat, '100', 'required','[Link Asesmen Perawat]') . '	
            </div>
            </div>
            <div class="row match-height pt-2">
            <div class="col-lg-3 col-md-3">
                ' . text_('txtprint_asdokter_baru', $print_asdokter_baru, '100', 'required','[Print As Dokter Baru]') . '	
              
            </div>
            <div class="col-lg-3 col-md-3">
                ' . text_('txtprint_asdokter_lama', $print_asdokter_lama, '100', 'required','[Print As Dokter Lama]') . '	
            </div>
            <div class="col-lg-3 col-md-3">
                ' . text_('txtprint_asperawat_baru', $print_asperawat_baru, '100', 'required','[Print As Perawat Baru]') . '	
            </div>
            <div class="col-lg-3 col-md-3">
                ' . text_('txtprint_asperawat_lama', $print_asperawat_lama, '100', 'required','[Print As Perawat Lama]') . '	
            </div>
            </div>
            <div class="row match-height pt-2">
            <div class="col-lg-3 col-md-3">'.btn_submit_small().'</div>
            </div>
                            
        </form>
        <div id="hasilsimpan" class="mt-1"></div> 
           
    </div>
  </div>
</section>';
echo $output;
?>