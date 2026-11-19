<?php
$output = '';
if ($this->request->getGet('mod') === 'edit' && $this->request->getGet('id')) {
    $judul = '<i class="fa fa-edit"></i> Edit';
    $collapse = ''; $card_element =  card_element();
    $id = enc_dec(2, $this->request->getGet('id'));
    $q = $this->mapp->qicd10($id);
    if (count($q->getResult()) > 0) {
        $row = $q->getResult('array');
        $id = $row[0]['ID'];
        $kode = $row[0]['KODE'];
        $jenis_penyakit = $row[0]['JENIS_PENYAKIT'];
        $jenis_penyakit_lokal = $row[0]['JENIS_PENYAKIT_LOKAL'];
        $dtd = $row[0]['DTD'];
        $sebab_penyakit = $row[0]['SEBAB_PENYAKIT'];
    }
} else {
    $judul = '<i class="fa fa-plus"></i> Add';  $card_element =  card_element_1();
    $id = $kode = $jenis_penyakit = $jenis_penyakit_lokal = $dtd = $sebab_penyakit = '';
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
										  ' . text_('txtkode', $kode, '8', 'required','[Kode ICD10]') . '	
										  ' . hidden_('txtID', $id) . '
                        			
							 	 </div>
								  <div class="col-lg-5 col-md-5">
								  ' . text_('txtjenis_penyakit', $jenis_penyakit, '200', 'required','[Jenis Penyakit]') . '	
                          			
							 	 </div>
								  <div class="col-lg-5 col-md-5">
								  ' . text_('txtjenis_penyakit_lokal', $jenis_penyakit_lokal, '150', '','[Jenis Penyakit Lokal]') . '	
								  </div>
								</div>
								<div class="row match-height mt-1">
								<div class="col-lg-2 col-md-2">
										  ' . text_('txtdtd', $dtd, '20', '','[DTD]') . '	
										
                        			
							 	 </div>
								  <div class="col-lg-7 col-md-7">
								  ' . text_('txtsebab_penyakit', $sebab_penyakit, '250', '','[Sebab Penyakit]') . '	
                          			
							 	 </div>
								  <div class="col-lg-3 col-md-3">
								 
								  '.btn_submit_small(). '</div>
								</div>
									
	</form>
        <div id="hasilsimpan" class="mt-1"></div> 
           
    </div>
  </div>
</section>';
echo $output;
?>