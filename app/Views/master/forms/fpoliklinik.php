<?php
$output = '';
if ($this->request->getGet('mod') === 'edit' && $this->request->getGet('id')) {
    $judul = '<i class="fa fa-edit"></i> Edit';
    $collapse = ''; $card_element =  card_element();
    $id = enc_dec(2, $this->request->getGet('id'));
    $q = $this->mapp->qpoly($id);
    if (count($q->getResult()) > 0) {
        $row = $q->getResult('array');
        $id = $row[0]['ID'];
       	$name = $row[0]['NAMA'];
		$jenis = $row[0]['JENISPOLY'];
		$deptid = $row[0]['DEPTID'];
		$kode_bpjs = $row[0]['KODE_BPJS'];
		$eksekutif = $row[0]['EKSEKUTIF'];
		$fingerprint = $row[0]['FINGERPRINT'];
		$waktu_layanan = $row[0]['WAKTU_LAYANAN'];
		$proporsi_jkn = $row[0]['PROPORSI_JKN'];
    }
} else {
    $judul = '<i class="fa fa-plus"></i> Add';  $card_element =  card_element_1();
    $id = $name = $jenis = $deptid = $kode_bpjs = $kuota = $kuota_jkn = $kuota_non_jkn ='';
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
								' . $this->lapp->dep_treeview($addwhere = '', @$deptid) . '	
                 
							 	 </div>
								  <div class="col-lg-4 col-md-4">
								  ' . text_('txtname', @$name, '50', 'required','[Nama Klinik]') . '	
								  ' . hidden_('txtID', @$id) . '
							 	 </div>
								<div class="col-lg-4 col-md-4">';
								$array_item = jenis_klinik();
								$output.=select_keyval('seljenis',@$jenis,$array_item,'required','Jenis Klinik');
								$output.='</div>
								</div>
								<div class="row match-height pt-1">
								<div class="col-lg-3 col-md-3">
								' . text_('txtkode_bpjs', @$kode_bpjs, '10', '','[Kode JKN]') . '	</div>
								  <div class="col-lg-2 col-md-2">';
								  $array_item = ['Klinik Eksekutif'=>'1']; 
								  $output.=checkbox_('seleksekutif',@$eksekutif,$array_item,'').'  
							 	 </div>
								  <div class="col-lg-2 col-md-2">';
								 	  $array_item = ['Ada Fingerprint'=>'1']; 
								  $output.=checkbox_('selfinger',@$fingerprint,$array_item,'').'  
							 	 </div>
								  <div class="col-lg-3 col-md-3">';
								$output.=text_satuan('txtwaktu',@$waktu_layanan,'2','','[Waktu Layanan]','menit / orang').'
							 	 </div>
								  <div class="col-lg-2 col-md-2">';
								$output.=text_satuan('txtproporsi_jkn',@$proporsi_jkn,'3','','[Proporsi JKN]',' % ').'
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