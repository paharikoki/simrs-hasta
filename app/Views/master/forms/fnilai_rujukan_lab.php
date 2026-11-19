<?php
$output = '';
if ($this->request->getGet('mod') === 'edit' && $this->request->getGet('id')) {
    $judul = '<i class="fa fa-edit"></i> Edit';
    $collapse = ''; $card_element =  card_element();
    $id = enc_dec(2, $this->request->getGet('id'));
    $q = $this->mapp->qnilairujukanlab($id);
    if (count($q->getResult()) > 0) {
        $row = $q->getResult('array');
        $id = $row[0]['ID'];
        $kelompok=$row[0]['IDKELOMPOK'];
        $kodetarif=$row[0]['KODETARIF'];
        $nama_pemeriksaan=$row[0]['NAMA_PEMERIKSAAN'];
        $have_param = $row[0]['IS_HAVE_PARAM'];
        $urutan = $row[0]['URUTAN'];
        $parentid = $row[0]['PARENTID'];
        // $nilai=$row[0]['NILAI_RUJUKAN']; 
        $satuan=$row[0]['SATUAN']; 
        $keterangan=$row[0]['KETERANGAN']; 
        // $jenis_kelamin=$row[0]['JENIS_KELAMIN'];
    }
} else {
    $judul = '<i class="fa fa-plus"></i> Add';  $card_element =  card_element_1();
    $id = $kelompok= $kodetarif = $nama_pemeriksaan = $nilai = $satuan = $keterangan = $have_param = $urutan = $parentid = '';
    $jenis_kelamin = 'L/P';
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
    <div class="row match-height p-2">
    <div class="col-lg-4 col-md-4">
             <select name="seljenis" id="seljenis" class="select2 required form-control form-control-sm"><option value="">[Pilih Kelompok Lab]</option>';

 $qkel = $this->mapp->qkeltariflab(0);
	 foreach ($qkel->getResultArray() as $rkel) {
    $sel1 = ($have_param=='1')?' checked':'';
     $sel = ($kelompok==$rkel['ID'])?' selected':''; 		 
	$output.='<option value="'.$rkel['ID'].'"'.$sel.'>'.$rkel['NAMA'].'</option>';
	 }
              
       $output.='</select></div>'. hidden_('txtID', $id);
      
     $output.=' <div class="col-lg-4 col-md-4">
     <select name="selkodetarif" id="selkodetarif" class="select2 form-control form-control-sm"><option value="">[Pilih Nama Tarif]</option>';
		
	  $qlist = $this->db->query("select * from v_tarif_lab  order by NAMA_TARIF ASC");
	 foreach ($qlist->getResultArray() as $rl) {    
    $sel = ($kodetarif==$rl['ID'])?' selected':''; 		
	$output.='<option value="'.$rl['ID'].'"'.$sel.'>'.$rl['NAMA_TARIF'].'</option>';
	 }
											
											$output.='</select>
          
      </div>
      <div class="col-lg-4 col-md-4">
      ' . text_('txtnama_pemeriksaan', $nama_pemeriksaan, '150', 'required','[Nama Pemeriksaan]') . '	
          
      </div>
      
     
      </div>
      <div class="row match-height p-2">
       <div class="col-lg-2 col-md-2">
      ' . text_('txtsatuan', $satuan, '50', '','[Satuan]') . '	
          
      </div>
        <div class="col-lg-3 col-md-3">
        <label for="cekparam" class="font-weight-normal"><input type="checkbox" value="1" name="cekparam" id="cekparam" class="text" '. $sel1.'> Mempunyai Parameter</label><br>
          
      </div>
      <div class="col-lg-4 col-md-4">
        ' . text_('txtketerangan', $keterangan, '200', '','[Keterangan]') . '	
          
      </div></div>';
    
											
											$output.='  <div class="row match-height p-2">
      <div class="col-lg-3 col-md-3">';
     
      $output.= btn_submit_small() . '</div>
    </div>
        
    </form>
        <div id="hasilsimpan" class="mt-1"></div> 
           
    </div>
  </div>
</section>';
echo $output;
?>