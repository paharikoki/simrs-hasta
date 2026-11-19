<?php
$output = '';
if ($this->request->getGet('mod') === 'edit' && $this->request->getGet('id')) {
    $judul = '<i class="fa fa-edit"></i> Edit';
    $collapse = ''; $card_element =  card_element();
    $id = enc_dec(2, $this->request->getGet('id'));
    $q = $this->mapp->qjadwaldokter($id);
    if (count($q->getResult()) > 0) {
        $row = $q->getResult('array');
        $id = $row[0]['ID'];
       	$iddokter = $row[0]['IDDOKTER'];
		$kdpoly = $row[0]['KDPOLY'];
		$hari = $row[0]['HARI'];
		$jam_mulai = $row[0]['JAM_MULAI'];
		$jam_selesai = $row[0]['JAM_SELESAI'];
		$kuota_pengunjung =  $row[0]['KUOTA_PENGUNJUNG'];
		$kuota_jkn =  $row[0]['KUOTA_JKN'];
		$kuota_nonjkn =  $row[0]['KUOTA_NONJKN'];
		$status_praktik =  $row[0]['STATUS_PRAKTIK'];
		$catatan = $row[0]['CATATAN'];
	}
} else {
    $judul = '<i class="fa fa-plus"></i> Add';  $card_element =  card_element_1();
    $id = $iddokter =''; $status_praktik =1; $kuota_pengunjung = 80;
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
								<div class="col-lg-3 col-md-3">
								' .$this->simrs->get_alldokter(@$iddokter,1) . '	
                 
							 	 </div>
								  <div class="col-lg-3 col-md-3">
								  ' . $this->simrs->poliklinik(@$kdpoly,1) . '	
								  ' . hidden_('txtID', @$id) . '
							 	 </div>
								
								<div class="col-lg-2 col-md-2">
								  ' . text_number('txtkuota',@$kuota_pengunjung,'3','required','[Kuota Pengunjung]') . '	
								
							 	 </div>
								 	<div class="col-lg-2 col-md-2">
								   ' . text_number('txtkuota_jkn',@$kuota_jkn,'3','required','[Kuota JKN]') . '	<br>
								    ' . text_number('txtkuota_nonjkn',@$kuota_nonjkn,'3','required ','[Kuota NON JKN]') . '	
								
							 	 </div>
								<div class="col-lg-2 col-md-2"><label class="text-left">Status Praktik</label>';
								$array_item = ['Ada'=>1,'Tidak Praktik'=>0];
								$output.=radio_keyval('selstatus_praktik',@$status_praktik,$array_item,'');
								$output.='</div>
								</div>
								<div class="row match-height pt-1">
								<div class="col-lg-4 col-md-4">';
								
							
									$array_item = nama_hari();
									$nama_hari = select_keyval('selnama_hari',@$hari,$array_item,'required','Hari');
								
								$output.=$nama_hari. '	  &nbsp; </div>
								  <div class="col-lg-2 col-md-2">';
								 
								  $output.=text_time('txtjam_mulai',@$jam_mulai,'6','required','[Jam Mulai]').'  
							 	 </div>
								  <div class="col-lg-2 col-md-2">';
								 
								 $output.=text_time('txtjam_selesai',@$jam_selesai,'6','required','[Jam Selesai]').'  
							 	 </div>
								
								  <div class="col-lg-4 col-md-4">';
								$output.=textarea_('txtcatatan',@$catatan,'300','','[Catatan, bisa digunakan jika dokter tidak praktik]').'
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