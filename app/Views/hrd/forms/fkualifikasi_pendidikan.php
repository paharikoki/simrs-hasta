<?php
$output = '';
if ($this->request->getGet('mod') == 'edit' && $this->request->getGet('id')) {
    $judul = '<i class="fa fa-edit"></i> Edit'; $card_element =  card_element();
    $collapse = '';
    $id = enc_dec(2, $this->request->getGet('id'));
    $q = $this->mapp->qkualifikasi_pendidikan($id);
    //echo count($q->getResult());
    if (count($q->getResult()) > 0) {
        $row = $q->getResult('array');
        $id = $row[0]['ID'];
        $name = $row[0]['NAME'];
        $idketenagaan = $row[0]['IDKETENAGAAN'];
        $kualifikasi_rl = $row[0]['KUALIFIKASI_RL'];
        $is_drsp = $row[0]['DR_SPESIALIS'];
    }
} else {
    $judul = '<i class="fa fa-plus"></i> Add'; $card_element =  card_element_1();
    $id = $name = $idketenagaan = $kualifikasi_rl = '';$is_drsp = '0';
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
        ' . text_('txtname', $name, '50', 'required','[Nama Kualifikasi Pendidikan]') . '	
        ' . hidden_('txtID', $id) . '
            </div>
            <div class="col-lg-3 col-md-4">
            <select name="selketenagaan" id="selketenagaan" class="form-control form-control-sm select2 required" data-toggle="tooltip" title="[Pilih Ketenagaan]" style="width:100%;">
            <option value="">[Pilih Ketenagaan]</option>
            ';

            $qk = $this->mapp->qketenagaan();
            foreach ($qk->getResultArray() as $rk) {
                $sel = ($rk['ID'] == $idketenagaan) ? 'selected' : '';
                $output.='<option value="'.$rk['ID'].'" '.$sel.'>'.$rk['KETERANGAN'].'</option>';
            }    
            $output.='</select></div>
            <div class="col-lg-3 col-md-3">
        ' . text_('txtkualifikasi', $kualifikasi_rl, '100', '','[Kulalifikasi RL]') . '	
            </div>
            <div class="col-lg-2 col-md-2"> Dokter Spesialis?<br>
        ' .radio_ya_tidak_1('seldrsp',$is_drsp,1)  . '	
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