<?php
$output = '';
if ($this->request->getGet('mod') === 'edit' && $this->request->getGet('id')) {
    $judul = '<i class="fa fa-edit"></i> Edit';
    $collapse = ''; $card_element =  card_element();
    $id = enc_dec(2, $this->request->getGet('id'));
    $q = $this->mapp->qkamarkelas($id);
    if (count($q->getResult()) > 0) {
      $row = $q->getResult('array');
      $id = $row[0]['ID'];
      $name = $row[0]['NAMA'];
      $kelas = $row[0]['KELAS'];
      $deptid = $row[0]['DEPTID'];
      $jumlah_tt = $row[0]['JUMLAH_TT'];
      $extra_bed = $row[0]['EXTRA_BED'];
      $fasilitas = $row[0]['FASILITAS'];
      $keterangan = $row[0]['KETERANGAN'];
      $no_ruang = $row[0]['NO_RUANG'];
      $kelompoktarif = $row[0]['KELOMPOKTARIF'];
      $kodetarif = $row[0]['KODETARIF'];
    }
} else {
    $judul = '<i class="fa fa-plus"></i> Add';  $card_element =  card_element_1();
    $id = $name = $kelas = $deptid = $jumlah_tt = $extra_bed = $fasilitas = $keterangan ='';
    $no_ruang = $kodetarif = $kelompoktarif = '';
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
    <div class="col-lg-5 col-md-5">
      ' . text_('txtname', $name, '100', 'required','[Nama Kamar]') . '	
      ' . hidden_('txtID', $id) . '
                </div>
    <div class="col-lg-3 col-md-3">
    <select name="selkelas" id="selkelas" class="form-control-sm form-control required" data-toggle="tooltip"
    data-placement="top" title="[Pilih Kelas]">
                 <option value="">[Pilih Kelas]</option>';
                
       $qkelas = $this->mapp->qkelas($id = 0);
       foreach ($qkelas->getResult('array') as $rkelas ):
       $sel = ($kelas==$rkelas['ID'])?' selected':'';
       $output.= '<option value="'.$rkelas['ID'].'"'.$sel.'>'.$rkelas['KELAS'].'</option>';
       endforeach;
     $output.='</select>
     </div>
     <div class="col-lg-4 col-md-4">
      ' . $this->lapp->dep_treeview($addwhere = '', $deptid) . '	
        </div>
     </div>  
      <div class="row match-height mt-1">
       <div class="col-lg-4 col-md-4">
        ' . text_('txtfasilitas', $fasilitas, '100', '','[Fasilitas]') . '
        </div>
        <div class="col-lg-4 col-md-4">
        ' . text_('txtketerangan', $keterangan, '100', '','[Keterangan]') . '
        </div>
        <div class="col-lg-2 col-md-2">
    ' . text_('txtno_ruang', $no_ruang, '10', '','[No Ruang]') . '
      </div>
    </div>
    <div class="row match-height mt-1">
    
      <div class="col-lg-3 col-md-3">';
      $qkel = $this->mapp->qkelompoktarif(0);
          $output.= '<select name="selkelompok_tarif" id="selkelompok_tarif" class="select2 form-control form-control-sm required" data-toggle="tooltip"
           data-placement="top"  style="width:100%;">';
           $output.= '<option value="">[Pilih Kelompok Tarif]</option>';
           foreach ( $qkel->getResult('array') as $rkel) {
             $sel = ($rkel['ID'] == $kelompoktarif)?' selected':'';
             $output.= '<option value="'.$rkel['ID'].'"'.$sel.'>'.$rkel['KODE'].'. '.$rkel['NAMA'].'</option>';

           }
           $output.= '</select>';
      $output.='</div>
      <div class="col-lg-4 col-md-4">
     <div id="tarifpilih">
      <select name="seltarif" id="seltarif" class="select2-size-sm form-control form-control-sm" 
      title="[Pilih Tarif & Tindakan]" style="width:100%;">
        <option value="0">[Pilih Tarif & Tindakan]</option>';
        if ($this->request->getGet('mod') == 'edit' && $this->request->getGet('id')) :
        $addwhere=" AND ID_KELOMPOK='4'";
        $sql = $this->mapp->qtarif_1($addwhere);
        foreach ($sql->getResult('array') as $row) {
            $sel = ($kodetarif==$row['ID'])?' selected':'';
            $output.='<option value="'.$row['ID'].'"'.$sel.'>'.$row['NAMA_TARIF'].'</option>';
          }
         endif;
      $output.='</select>
      </div>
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